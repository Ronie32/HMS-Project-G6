<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Payment.php';

class BookingController {
    private $bookingModel;
    private $roomModel;
    private $serviceModel;
    private $paymentModel;

    public function __construct() {
        $this->bookingModel = new Booking();
        $this->roomModel = new Room();
        $this->serviceModel = new Service();
        $this->paymentModel = new Payment();
    }

    public function create() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = $_SESSION['user_id'];
            $room_id = $_POST['room_id'];
            $check_in = formatDate($_POST['check_in']);
            $check_out = formatDate($_POST['check_out']);
            $services = isset($_POST['services']) ? $_POST['services'] : [];
            $payment_method = isset($_POST['payment_method']) ? sanitizeInput($_POST['payment_method']) : 'cash';

            // Validate payment method
            $valid_methods = ['cash', 'gcash', 'maya', 'bank_transfer', 'credit_card'];
            if (!in_array($payment_method, $valid_methods)) {
                $payment_method = 'cash';
            }

            $room = $this->roomModel->getById($room_id);
            if (!$room) {
                $_SESSION['error'] = 'Room not found';
                header('Location: ' . BASE_URL . '/guest/rooms.php');
                exit;
            }

            if (!$this->bookingModel->isRoomAvailable($room_id, $check_in, $check_out)) {
                $_SESSION['error'] = 'Room is not available for the selected dates';
                header('Location: ' . BASE_URL . '/guest/rooms.php');
                exit;
            }

            $days = calculateDays($check_in, $check_out);
            if ($days <= 0) {
                $_SESSION['error'] = 'Invalid date range';
                header('Location: ' . BASE_URL . '/guest/rooms.php');
                exit;
            }

            $room_total = $room['price'] * $days;
            $services_total = 0;

            if (!empty($services)) {
                $service_details = $this->serviceModel->getByIds($services);
                foreach ($service_details as $service) {
                    $services_total += $service['service_price'] * $days;
                }
            }

            $total_amount = $room_total + $services_total;

            $booking_id = $this->bookingModel->create($user_id, $room_id, $check_in, $check_out, $total_amount, $services);
            
            if ($booking_id) {
                // Create payment record with the selected payment method
                $this->paymentModel->create($booking_id, $total_amount, $payment_method);
                $_SESSION['success'] = 'Booking created successfully';
                header('Location: ' . BASE_URL . '/guest/bookings.php');
            } else {
                $_SESSION['error'] = 'Failed to create booking';
                header('Location: ' . BASE_URL . '/guest/rooms.php');
            }
            exit;
        }
    }

    public function createWalkIn() {
        requireAnyRole(['admin', 'receptionist']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $room_id = $_POST['room_id'];
            $check_in = formatDate($_POST['check_in']);
            $check_out = formatDate($_POST['check_out']);
            $guest_name = sanitizeInput($_POST['guest_name']);
            $services = isset($_POST['services']) ? $_POST['services'] : [];
            $payment_method = isset($_POST['payment_method']) ? sanitizeInput($_POST['payment_method']) : 'cash';

            // Validate payment method
            $valid_methods = ['cash', 'gcash', 'maya', 'bank_transfer', 'credit_card'];
            if (!in_array($payment_method, $valid_methods)) {
                $payment_method = 'cash';
            }

            $room = $this->roomModel->getById($room_id);
            if (!$room) {
                $_SESSION['error'] = 'Room not found';
                header('Location: ' . BASE_URL . '/receptionist/walkin.php');
                exit;
            }

            if (!$this->bookingModel->isRoomAvailable($room_id, $check_in, $check_out)) {
                $_SESSION['error'] = 'Room is not available for the selected dates';
                header('Location: ' . BASE_URL . '/receptionist/walkin.php');
                exit;
            }

            $days = calculateDays($check_in, $check_out);
            if ($days <= 0) {
                $_SESSION['error'] = 'Invalid date range';
                header('Location: ' . BASE_URL . '/receptionist/walkin.php');
                exit;
            }

            $room_total = $room['price'] * $days;
            $services_total = 0;

            if (!empty($services)) {
                $service_details = $this->serviceModel->getByIds($services);
                foreach ($service_details as $service) {
                    $services_total += $service['service_price'] * $days;
                }
            }

            $total_amount = $room_total + $services_total;

            global $pdo;
            $pdo->beginTransaction();
            try {
                // Create temporary guest user
                $sql = "INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'guest')";
                $stmt = $pdo->prepare($sql);
                $temp_email = 'walkin_' . time() . '@temp.com';
                $temp_password = password_hash(uniqid(), PASSWORD_DEFAULT);
                $stmt->execute([$guest_name, $temp_email, $temp_password]);
                $user_id = $pdo->lastInsertId();

                // Create booking directly (avoid calling model->create which starts its own transaction)
                $sql = "INSERT INTO bookings (user_id, room_id, check_in, check_out, total_amount, booking_status) VALUES (?, ?, ?, ?, ?, 'confirmed')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$user_id, $room_id, $check_in, $check_out, $total_amount]);
                $booking_id = $pdo->lastInsertId();

                // Add services if any
                if (!empty($services)) {
                    $sql = "INSERT INTO booking_services (booking_id, service_id) VALUES (?, ?)";
                    $stmt = $pdo->prepare($sql);
                    foreach ($services as $service_id) {
                        $stmt->execute([$booking_id, $service_id]);
                    }
                }

                // Create payment record
                $sql = "INSERT INTO payments (booking_id, amount, payment_method, payment_status) VALUES (?, ?, ?, 'paid')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$booking_id, $total_amount, $payment_method]);

                // Update room status to occupied
                $sql = "UPDATE rooms SET status = 'occupied' WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$room_id]);

                $pdo->commit();
                $_SESSION['success'] = 'Walk-in booking created successfully';
            } catch (Exception $e) {
                try {
                    $pdo->rollBack();
                } catch (Exception $e2) {
                    // Connection lost, rollback not possible
                }
                $_SESSION['error'] = 'Failed to create booking: ' . $e->getMessage();
            }
            
            header('Location: ' . BASE_URL . '/receptionist/bookings.php');
            exit;
        }
    }

    public function updateStatus() {
        requireAnyRole(['admin', 'receptionist']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $status = $_POST['status'];
            
            if ($this->bookingModel->updateStatus($id, $status)) {
                jsonResponse(true, 'Booking status updated');
            } else {
                jsonResponse(false, 'Failed to update booking status');
            }
        }
    }

    public function assignRoom() {
        requireAnyRole(['admin', 'receptionist']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $booking_id = $_POST['booking_id'];
            $room_id = $_POST['room_id'];
            
            $booking = $this->bookingModel->getById($booking_id);
            if (!$booking) {
                jsonResponse(false, 'Booking not found');
            }

            if (!$this->bookingModel->isRoomAvailable($room_id, $booking['check_in'], $booking['check_out'])) {
                jsonResponse(false, 'Room is not available for the selected dates');
            }

            if ($this->bookingModel->assignRoom($booking_id, $room_id)) {
                jsonResponse(true, 'Room assigned successfully');
            } else {
                jsonResponse(false, 'Failed to assign room');
            }
        }
    }

    public function cancel() {
        requireLogin();
        
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $booking = $this->bookingModel->getById($id);
            
            if (!$booking) {
                $_SESSION['error'] = 'Booking not found';
            } elseif ($booking['user_id'] != $_SESSION['user_id'] && !hasRole('admin')) {
                $_SESSION['error'] = 'You cannot cancel this booking';
            } elseif (in_array($booking['booking_status'], ['checked_in', 'checked_out'])) {
                $_SESSION['error'] = 'Cannot cancel checked-in or checked-out bookings';
            } else {
                if ($this->bookingModel->cancel($id)) {
                    $_SESSION['success'] = 'Booking cancelled successfully';
                } else {
                    $_SESSION['error'] = 'Failed to cancel booking';
                }
            }
        }
        
        if (hasRole('admin') || hasRole('receptionist')) {
            header('Location: ' . BASE_URL . '/admin/bookings.php');
        } else {
            header('Location: ' . BASE_URL . '/guest/bookings.php');
        }
        exit;
    }
}

if (isset($_GET['action'])) {
    $controller = new BookingController();
    if ($_GET['action'] === 'create') {
        $controller->create();
    } elseif ($_GET['action'] === 'create_walkin') {
        $controller->createWalkIn();
    } elseif ($_GET['action'] === 'update_status') {
        $controller->updateStatus();
    } elseif ($_GET['action'] === 'assign_room') {
        $controller->assignRoom();
    } elseif ($_GET['action'] === 'cancel') {
        $controller->cancel();
    }
}
?>

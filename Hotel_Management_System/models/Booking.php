<?php
require_once __DIR__ . '/../config/database.php';

class Booking {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function create($user_id, $room_id, $check_in, $check_out, $total_amount, $services = []) {
        $this->pdo->beginTransaction();
        try {
            $sql = "INSERT INTO bookings (user_id, room_id, check_in, check_out, total_amount, booking_status) VALUES (?, ?, ?, ?, ?, 'pending')";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$user_id, $room_id, $check_in, $check_out, $total_amount]);
            $booking_id = $this->pdo->lastInsertId();

            if (!empty($services)) {
                $sql = "INSERT INTO booking_services (booking_id, service_id) VALUES (?, ?)";
                $stmt = $this->pdo->prepare($sql);
                foreach ($services as $service_id) {
                    $stmt->execute([$booking_id, $service_id]);
                }
            }

            $this->pdo->commit();
            return $booking_id;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function getAll() {
        $sql = "SELECT b.*, u.fullname, u.email, r.room_number, rt.name as room_type_name,
                p.payment_method, p.payment_status 
                FROM bookings b 
                LEFT JOIN users u ON b.user_id = u.id 
                LEFT JOIN rooms r ON b.room_id = r.id 
                LEFT JOIN room_types rt ON r.room_type_id = rt.id 
                LEFT JOIN payments p ON p.booking_id = b.id 
                ORDER BY b.created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT b.*, u.fullname, u.email, r.room_number, rt.name as room_type_name,
                p.payment_method, p.payment_status 
                FROM bookings b 
                LEFT JOIN users u ON b.user_id = u.id 
                LEFT JOIN rooms r ON b.room_id = r.id 
                LEFT JOIN room_types rt ON r.room_type_id = rt.id 
                LEFT JOIN payments p ON p.booking_id = b.id 
                WHERE b.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByUserId($user_id) {
        $sql = "SELECT b.*, r.room_number, rt.name as room_type_name,
                p.payment_method, p.payment_status 
                FROM bookings b 
                LEFT JOIN rooms r ON b.room_id = r.id 
                LEFT JOIN room_types rt ON r.room_type_id = rt.id 
                LEFT JOIN payments p ON p.booking_id = b.id 
                WHERE b.user_id = ? 
                ORDER BY b.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getServices($booking_id) {
        $sql = "SELECT s.* FROM services s 
                INNER JOIN booking_services bs ON s.id = bs.service_id 
                WHERE bs.booking_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$booking_id]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $this->pdo->beginTransaction();
        try {
            $sql = "UPDATE bookings SET booking_status = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$status, $id]);

            $booking = $this->getById($id);
            if ($booking && $booking['room_id']) {
                $room_status = 'available';
                if ($status === 'confirmed' || $status === 'checked_in') {
                    $room_status = 'occupied';
                } elseif ($status === 'checked_out' || $status === 'cancelled') {
                    $room_status = 'available';
                }

                $sql = "UPDATE rooms SET status = ? WHERE id = ?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$room_status, $booking['room_id']]);
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function assignRoom($booking_id, $room_id) {
        $sql = "UPDATE bookings SET room_id = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$room_id, $booking_id]);
    }

    public function cancel($id) {
        return $this->updateStatus($id, 'cancelled');
    }

    public function isRoomAvailable($room_id, $check_in, $check_out, $exclude_booking_id = null) {
        if ($exclude_booking_id) {
            $sql = "SELECT id FROM bookings 
                    WHERE room_id = ? 
                    AND id != ? 
                    AND booking_status IN ('confirmed', 'checked_in')
                    AND ((check_in <= ? AND check_out >= ?) 
                    OR (check_in <= ? AND check_out >= ?)
                    OR (check_in >= ? AND check_out <= ?))";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$room_id, $exclude_booking_id, $check_in, $check_in, $check_out, $check_out, $check_in, $check_out]);
        } else {
            $sql = "SELECT id FROM bookings 
                    WHERE room_id = ? 
                    AND booking_status IN ('confirmed', 'checked_in')
                    AND ((check_in <= ? AND check_out >= ?) 
                    OR (check_in <= ? AND check_out >= ?)
                    OR (check_in >= ? AND check_out <= ?))";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$room_id, $check_in, $check_in, $check_out, $check_out, $check_in, $check_out]);
        }
        return $stmt->fetch() === false;
    }

    public function getStats() {
        $stats = [];
        $stats['total'] = $this->pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
        $stats['pending'] = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'pending'")->fetchColumn();
        $stats['confirmed'] = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'confirmed'")->fetchColumn();
        $stats['checked_in'] = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'checked_in'")->fetchColumn();
        $stats['checked_out'] = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'checked_out'")->fetchColumn();
        $stats['cancelled'] = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'cancelled'")->fetchColumn();
        return $stats;
    }

    public function getRevenue($start_date = null, $end_date = null) {
        if ($start_date && $end_date) {
            $sql = "SELECT COALESCE(SUM(total_amount), 0) as revenue FROM bookings 
                    WHERE booking_status IN ('checked_out', 'confirmed') 
                    AND created_at BETWEEN ? AND ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$start_date, $end_date]);
        } else {
            $sql = "SELECT COALESCE(SUM(total_amount), 0) as revenue FROM bookings 
                    WHERE booking_status IN ('checked_out', 'confirmed')";
            $stmt = $this->pdo->query($sql);
        }
        return $stmt->fetch()['revenue'];
    }
}
?>

<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/RoomType.php';

class RoomController {
    private $roomModel;
    private $roomTypeModel;

    public function __construct() {
        $this->roomModel = new Room();
        $this->roomTypeModel = new RoomType();
    }

    public function create() {
        requireAnyRole(['admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $room_number = sanitizeInput($_POST['room_number']);
            $room_type_id = $_POST['room_type_id'];
            $beds = $_POST['beds'];
            $price = $_POST['price'];

            if ($this->roomModel->roomNumberExists($room_number)) {
                $_SESSION['error'] = 'Room number already exists';
                header('Location: ' . BASE_URL . '/admin/rooms.php');
                exit;
            }

            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], UPLOAD_PATH);
                if ($upload['success']) {
                    $image = $upload['filename'];
                }
            } elseif (!empty($_POST['online_image_url'])) {
                $image = sanitizeInput($_POST['online_image_url']);
            }

            if ($this->roomModel->create($room_number, $room_type_id, $beds, $price, $image)) {
                $_SESSION['success'] = 'Room created successfully';
            } else {
                $_SESSION['error'] = 'Failed to create room';
            }
            header('Location: ' . BASE_URL . '/admin/rooms.php');
            exit;
        }
    }

    public function update() {
        requireAnyRole(['admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $room_number = sanitizeInput($_POST['room_number']);
            $room_type_id = $_POST['room_type_id'];
            $beds = $_POST['beds'];
            $price = $_POST['price'];
            $status = isset($_POST['status']) ? sanitizeInput($_POST['status']) : null;

            // Validate status
            $valid_statuses = ['available', 'maintenance'];
            if ($status && !in_array($status, $valid_statuses)) {
                $status = null;
            }

            if ($this->roomModel->roomNumberExists($room_number, $id)) {
                $_SESSION['error'] = 'Room number already exists';
                header('Location: ' . BASE_URL . '/admin/rooms.php');
                exit;
            }

            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], UPLOAD_PATH);
                if ($upload['success']) {
                    $image = $upload['filename'];
                }
            } elseif (!empty($_POST['online_image_url'])) {
                $image = sanitizeInput($_POST['online_image_url']);
            }

            if ($this->roomModel->update($id, $room_number, $room_type_id, $beds, $price, $image)) {
                // Update status if provided
                if ($status) {
                    $this->roomModel->updateStatus($id, $status);
                }
                $_SESSION['success'] = 'Room updated successfully';
            } else {
                $_SESSION['error'] = 'Failed to update room';
            }
            header('Location: ' . BASE_URL . '/admin/rooms.php');
            exit;
        }
    }

    public function delete() {
        requireAnyRole(['admin']);
        
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if ($this->roomModel->delete($id)) {
                $_SESSION['success'] = 'Room deleted successfully';
            } else {
                $_SESSION['error'] = 'Failed to delete room';
            }
        }
        header('Location: ' . BASE_URL . '/admin/rooms.php');
        exit;
    }

    public function updateStatus() {
        requireAnyRole(['admin', 'receptionist']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $status = $_POST['status'];
            
            if ($this->roomModel->updateStatus($id, $status)) {
                jsonResponse(true, 'Room status updated');
            } else {
                jsonResponse(false, 'Failed to update room status');
            }
        }
    }
}

if (isset($_GET['action'])) {
    $controller = new RoomController();
    if ($_GET['action'] === 'create') {
        $controller->create();
    } elseif ($_GET['action'] === 'update') {
        $controller->update();
    } elseif ($_GET['action'] === 'delete') {
        $controller->delete();
    } elseif ($_GET['action'] === 'update_status') {
        $controller->updateStatus();
    }
}
?>

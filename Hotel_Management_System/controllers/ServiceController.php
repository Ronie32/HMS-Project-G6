<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Service.php';

class ServiceController {
    private $serviceModel;

    public function __construct() {
        $this->serviceModel = new Service();
    }

    public function create() {
        requireAnyRole(['admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $service_name = sanitizeInput($_POST['service_name']);
            $service_price = $_POST['service_price'];

            if ($this->serviceModel->create($service_name, $service_price)) {
                $_SESSION['success'] = 'Service created successfully';
            } else {
                $_SESSION['error'] = 'Failed to create service';
            }
            header('Location: ' . BASE_URL . '/admin/services.php');
            exit;
        }
    }

    public function update() {
        requireAnyRole(['admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $service_name = sanitizeInput($_POST['service_name']);
            $service_price = $_POST['service_price'];

            if ($this->serviceModel->update($id, $service_name, $service_price)) {
                $_SESSION['success'] = 'Service updated successfully';
            } else {
                $_SESSION['error'] = 'Failed to update service';
            }
            header('Location: ' . BASE_URL . '/admin/services.php');
            exit;
        }
    }

    public function delete() {
        requireAnyRole(['admin']);
        
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if ($this->serviceModel->delete($id)) {
                $_SESSION['success'] = 'Service deleted successfully';
            } else {
                $_SESSION['error'] = 'Failed to delete service';
            }
        }
        header('Location: ' . BASE_URL . '/admin/services.php');
        exit;
    }
}

if (isset($_GET['action'])) {
    $controller = new ServiceController();
    if ($_GET['action'] === 'create') {
        $controller->create();
    } elseif ($_GET['action'] === 'update') {
        $controller->update();
    } elseif ($_GET['action'] === 'delete') {
        $controller->delete();
    }
}
?>

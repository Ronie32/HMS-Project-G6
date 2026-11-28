<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = sanitizeInput($_POST['fullname']);
            $email = sanitizeInput($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($password !== $confirm_password) {
                $_SESSION['error'] = 'Passwords do not match';
                header('Location: ' . BASE_URL . '/register.php');
                exit;
            }

            if ($this->userModel->emailExists($email)) {
                $_SESSION['error'] = 'Email already exists';
                header('Location: ' . BASE_URL . '/register.php');
                exit;
            }

            if ($this->userModel->register($fullname, $email, $password)) {
                $_SESSION['success'] = 'Registration successful! Please login.';
                header('Location: ' . BASE_URL . '/login.php');
                exit;
            } else {
                $_SESSION['error'] = 'Registration failed';
                header('Location: ' . BASE_URL . '/register.php');
                exit;
            }
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitizeInput($_POST['email']);
            $password = $_POST['password'];

            $user = $this->userModel->login($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header('Location: ' . BASE_URL . '/admin/dashboard.php');
                } elseif ($user['role'] === 'receptionist') {
                    header('Location: ' . BASE_URL . '/receptionist/dashboard.php');
                } else {
                    header('Location: ' . BASE_URL . '/guest/dashboard.php');
                }
                exit;
            } else {
                $_SESSION['error'] = 'Invalid email or password';
                header('Location: ' . BASE_URL . '/login.php');
                exit;
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

if (isset($_GET['action'])) {
    $auth = new AuthController();
    if ($_GET['action'] === 'register') {
        $auth->register();
    } elseif ($_GET['action'] === 'login') {
        $auth->login();
    } elseif ($_GET['action'] === 'logout') {
        $auth->logout();
    }
}
?>

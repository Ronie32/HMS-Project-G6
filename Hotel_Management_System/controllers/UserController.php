<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function update() {
        requireAnyRole(['admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $fullname = sanitizeInput($_POST['fullname']);
            $email = sanitizeInput($_POST['email']);
            $role = $_POST['role'];

            if ($this->userModel->emailExists($email, $id)) {
                $_SESSION['error'] = 'Email already exists';
                header('Location: ' . BASE_URL . '/admin/users.php');
                exit;
            }

            if ($this->userModel->update($id, $fullname, $email, $role)) {
                $_SESSION['success'] = 'User updated successfully';
            } else {
                $_SESSION['error'] = 'Failed to update user';
            }
            header('Location: ' . BASE_URL . '/admin/users.php');
            exit;
        }
    }

    public function delete() {
        requireAnyRole(['admin']);
        
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if ($id == $_SESSION['user_id']) {
                $_SESSION['error'] = 'You cannot delete yourself';
            } else {
                if ($this->userModel->delete($id)) {
                    $_SESSION['success'] = 'User deleted successfully';
                } else {
                    $_SESSION['error'] = 'Failed to delete user';
                }
            }
        }
        header('Location: ' . BASE_URL . '/admin/users.php');
        exit;
    }

    public function updateProfile() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $fullname = sanitizeInput($_POST['fullname']);
            $email = sanitizeInput($_POST['email']);

            if ($this->userModel->emailExists($email, $id)) {
                $_SESSION['error'] = 'Email already exists';
                header('Location: ' . BASE_URL . '/profile.php');
                exit;
            }

            if ($this->userModel->update($id, $fullname, $email, $_SESSION['role'])) {
                $_SESSION['fullname'] = $fullname;
                $_SESSION['email'] = $email;
                $_SESSION['success'] = 'Profile updated successfully';
            } else {
                $_SESSION['error'] = 'Failed to update profile';
            }
            header('Location: ' . BASE_URL . '/profile.php');
            exit;
        }
    }

    public function changePassword() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if ($new_password !== $confirm_password) {
                $_SESSION['error'] = 'New passwords do not match';
                header('Location: ' . BASE_URL . '/profile.php');
                exit;
            }

            $user = $this->userModel->getById($id);
            if (!password_verify($current_password, $user['password'])) {
                $_SESSION['error'] = 'Current password is incorrect';
                header('Location: ' . BASE_URL . '/profile.php');
                exit;
            }

            if ($this->userModel->updatePassword($id, $new_password)) {
                $_SESSION['success'] = 'Password changed successfully';
            } else {
                $_SESSION['error'] = 'Failed to change password';
            }
            header('Location: ' . BASE_URL . '/profile.php');
            exit;
        }
    }
}

if (isset($_GET['action'])) {
    $controller = new UserController();
    if ($_GET['action'] === 'update') {
        $controller->update();
    } elseif ($_GET['action'] === 'delete') {
        $controller->delete();
    } elseif ($_GET['action'] === 'update_profile') {
        $controller->updateProfile();
    } elseif ($_GET['action'] === 'change_password') {
        $controller->changePassword();
    }
}
?>

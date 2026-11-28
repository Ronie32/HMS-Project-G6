<?php
require_once 'includes/session.php';
require_once 'config/config.php';
header('Location: ' . BASE_URL . '/controllers/AuthController.php?action=logout');
exit;
?>

<?php
require_once 'includes/session.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    if (hasRole('admin')) {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
    } elseif (hasRole('receptionist')) {
        header('Location: ' . BASE_URL . '/receptionist/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . '/guest/dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Luxury Black & Gold Theme CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, rgba(18, 18, 18, 0.88) 0%, rgba(10, 10, 10, 0.94) 100%),
                        url('<?php echo BASE_URL; ?>/assets/img/admin_bg.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding: 1.5rem;
            position: relative;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            background: rgba(30, 30, 30, 0.88) !important;
            backdrop-filter: blur(20px);
            border: 1.5px solid var(--border-color) !important;
            border-radius: 24px !important;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.75), 0 0 30px rgba(212, 175, 55, 0.15) !important;
        }

        .login-brand-icon {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            background: var(--gold-gradient);
            color: #000;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            box-shadow: var(--gold-glow);
            margin-bottom: 1.25rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="login-brand-icon">
                <i class="bi bi-building"></i>
            </div>
            <h2 class="text-white fw-bold mb-1 font-outfit">Grand Luxe Hotel</h2>
            <span class="text-gold-light small text-uppercase fw-bold letter-spacing-1">Access your hotel management portal</span>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>/controllers/AuthController.php?action=login" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="name@example.com" autocomplete="email">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••" style="border-right: none;" autocomplete="current-password">
                    <button class="btn btn-secondary eye-toggle" type="button" onclick="togglePassword('password', this)" style="border-left: none; border-radius: 0 12px 12px 0;">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-6">
                <i class="bi bi-box-arrow-in-right me-2"></i> Sign In 
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted mb-2 small">Don't have an account? <a href="<?php echo BASE_URL; ?>/register.php" class="text-gold fw-bold">Register Here</a></p>
            <a href="<?php echo BASE_URL; ?>/index.php" class="text-muted small"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
    </script>
</body>
</html>

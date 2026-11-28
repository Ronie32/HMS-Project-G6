<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../config/config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Guest Dashboard'; ?> - <?php echo SITE_NAME; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Luxury Black & Gold Theme CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <style>
        /* Guest Layout Dedicated Styles */
        body.guest-theme {
            background-color: var(--main-bg);
            color: var(--white-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .guest-navbar {
            background: rgba(10, 10, 10, 0.95) !important;
            backdrop-filter: blur(16px);
            border-bottom: 1.5px solid var(--border-color);
            padding: 0.9rem 1.5rem;
            z-index: 1040;
        }

        .guest-main-wrapper {
            flex: 1;
            padding: 2.5rem 1.5rem 4rem;
            background: linear-gradient(135deg, rgba(18, 18, 18, 0.90) 0%, rgba(10, 10, 10, 0.95) 100%),
                        url('<?php echo BASE_URL; ?>/assets/img/guest_bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .guest-nav-link {
            color: #D1D5DB !important;
            font-weight: 500;
            padding: 0.55rem 1rem !important;
            border-radius: 10px;
            transition: var(--transition-bounce);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .guest-nav-link i {
            color: var(--primary-gold);
            font-size: 1.1rem;
            transition: var(--transition-bounce);
        }

        .guest-nav-link:hover {
            color: var(--white-text) !important;
            background: rgba(212, 175, 55, 0.1);
        }

        .guest-nav-link:hover i {
            transform: scale(1.15);
            color: var(--light-gold);
        }

        .guest-nav-link.active {
            background: var(--gold-gradient) !important;
            color: var(--black) !important;
            font-weight: 700;
            box-shadow: var(--gold-glow);
        }

        .guest-nav-link.active i {
            color: var(--black) !important;
        }

        .guest-footer {
            background: #080808;
            border-top: 1px solid var(--border-color);
            padding: 1.5rem 0;
            color: #888888;
        }

        @media (max-width: 991px) {
            .guest-navbar .navbar-collapse {
                background: #141414;
                border: 1px solid var(--border-color);
                border-radius: 16px;
                padding: 1.25rem;
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body class="guest-theme">
    <!-- Luxury Guest Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark guest-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>/guest/dashboard.php">
                <span class="brand-icon" style="width: 40px; height: 40px; font-size: 1.2rem; border-radius: 10px;">
                    <i class="bi bi-gem"></i>
                </span>
                <div class="d-flex flex-column">
                    <span class="text-white fw-bold font-outfit" style="font-size: 1.2rem; line-height: 1.2;">Grand Luxe</span>
                    <span class="text-gold-light small text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.1em; font-weight: 600;">Guest Portal</span>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#guestNav" aria-controls="guestNav" aria-expanded="false" aria-label="Toggle navigation" style="border-color: var(--border-color);">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="guestNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link guest-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/guest/dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link guest-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'rooms.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/guest/rooms.php">
                            <i class="bi bi-door-open"></i> Browse Rooms
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link guest-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/guest/bookings.php">
                            <i class="bi bi-calendar-check"></i> My Reservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link guest-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/profile.php">
                            <i class="bi bi-person-circle"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-outline-primary btn-sm px-3" href="<?php echo BASE_URL; ?>/logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Guest Page Main Wrapper -->
    <div class="guest-main-wrapper">
        <div class="container">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $content ?? ''; ?>
        </div>
    </div>

    <!-- Luxury Guest Footer -->
    <footer class="guest-footer text-center">
        <div class="container">
            <p class="mb-0 small">
                &copy; <?php echo date('Y'); ?> <strong class="text-white"><?php echo SITE_NAME; ?></strong>. Handcrafted five-star luxury hospitality experience.
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php echo $scripts ?? ''; ?>
</body>
</html>

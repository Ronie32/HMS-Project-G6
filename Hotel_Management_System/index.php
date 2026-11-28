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
    <title><?php echo SITE_NAME; ?> - Experience Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <style>
        body {
            background: linear-gradient(rgba(9, 13, 22, 0.5), rgba(9, 13, 22, 0.5)),
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            position: relative;
            overflow-x: hidden;
        }
        .luxury-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.6) 0%, rgba(30, 27, 75, 0.6) 100%);
            z-index: 1;
        }
        .hero-container {
            z-index: 2;
            max-width: 750px;
            padding: 3.5rem;
            text-align: center;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeIn 1s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .brand-icon {
            font-size: 4rem;
            background: linear-gradient(135deg, #a5b4fc 0%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            display: inline-block;
            filter: drop-shadow(0 0 15px rgba(99, 102, 241, 0.4));
        }
        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            margin-bottom: 1.25rem;
            background: linear-gradient(to right, #ffffff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-subtitle {
            font-size: 1.25rem;
            color: #94a3b8;
            font-weight: 400;
            margin-bottom: 2.5rem;
            line-height: 1.7;
        }
        .btn-luxury-group {
            display: flex;
            gap: 1.25rem;
            justify-content: center;
        }
        .btn-luxury {
            padding: 0.9rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: var(--transition-bounce);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .btn-luxury-primary {
            background: var(--gradient-primary);
            border: none;
            color: #fff;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
        }
        .btn-luxury-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.6);
            color: #fff;
        }
        .btn-luxury-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: #fff;
        }
        .btn-luxury-outline:hover {
            border-color: #fff;
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-3px);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="luxury-overlay"></div>
    <div class="hero-container">
        <div class="brand-icon">
            <i class="bi bi-building-fill"></i>
        </div>
        <h1 class="hero-title"><?php echo SITE_NAME; ?></h1>
        <p class="hero-subtitle">Welcome to a realm of exquisite sophistication and grand hospitality. Experience seamless management and bespoke luxury at its absolute finest.</p>
        <div class="btn-luxury-group">
            <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-luxury btn-luxury-primary">
                <i class="bi bi-box-arrow-in-right"></i> Enter Portal
            </a>
            <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-luxury btn-luxury-outline">
                <i class="bi bi-person-plus"></i> Register
            </a>
        </div>
    </div>
</body>
</html>

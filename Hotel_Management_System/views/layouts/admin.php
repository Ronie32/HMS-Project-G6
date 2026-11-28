<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../config/config.php';
requireAnyRole(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Admin Dashboard'; ?> - <?php echo SITE_NAME; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Luxury Black & Gold Theme CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body class="admin-layout">
    <div class="app-wrapper">
        <!-- Collapsible Luxury Sidebar -->
        <aside id="sidebar" class="app-sidebar">
            <!-- Sidebar Header / Brand -->
            <div class="sidebar-header">
                <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="brand-wrapper">
                    <div class="brand-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">Grand Luxe</span>
                        <span class="brand-subtitle">Admin Portal</span>
                    </div>
                </a>
                <!-- Toggle Arrow Button -->
                <button type="button" id="sidebarToggle" class="sidebar-toggle-btn" aria-label="Toggle Sidebar" title="Collapse Sidebar">
                    <i class="bi bi-chevron-left" id="sidebarToggleIcon"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="sidebar-nav">
                <span class="sidebar-nav-label">Core Management</span>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>/admin/dashboard.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'rooms.php' ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>/admin/rooms.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Rooms">
                    <i class="bi bi-door-open"></i>
                    <span class="nav-text">Rooms</span>
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>/admin/services.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Services">
                    <i class="bi bi-cone-striped"></i>
                    <span class="nav-text">Services</span>
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>/admin/users.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Users">
                    <i class="bi bi-people"></i>
                    <span class="nav-text">Users</span>
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>/admin/bookings.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Bookings">
                    <i class="bi bi-calendar-check"></i>
                    <span class="nav-text">Bookings</span>
                </a>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>/admin/reports.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Reports">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span class="nav-text">Reports</span>
                </a>

                <div class="sidebar-divider"></div>

                <span class="sidebar-nav-label">Account</span>
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>/profile.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Profile">
                    <i class="bi bi-person-circle"></i>
                    <span class="nav-text">Profile</span>
                </a>
                <a class="nav-link" 
                   href="<?php echo BASE_URL; ?>/logout.php" 
                   data-bs-toggle="tooltip" data-bs-placement="right" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </nav>

            <!-- Sidebar User Profile Footer -->
            <div class="sidebar-footer">
                <div class="sidebar-user-card">
                    <div class="sidebar-user-avatar">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div class="sidebar-user-info">
                        <span class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['fullname'] ?? 'Administrator'); ?></span>
                        <span class="sidebar-user-role">Super Admin</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area with Background Image & Dark Overlay -->
        <main class="app-main">
            <div class="app-content">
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
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTables
            $('.datatable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search records...",
                    lengthMenu: "Show _MENU_ entries"
                }
            });

            // Initialize Bootstrap Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Collapsible Sidebar Handler
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const toggleIcon = document.getElementById('sidebarToggleIcon');

            // Restore saved preference
            const savedState = localStorage.getItem('hotel_sidebar_collapsed');
            if (savedState === 'true') {
                sidebar.classList.add('collapsed');
                toggleIcon.classList.remove('bi-chevron-left');
                toggleIcon.classList.add('bi-chevron-right');
                sidebarToggle.setAttribute('title', 'Expand Sidebar');
            }

            // Toggle click event
            sidebarToggle.addEventListener('click', function() {
                const isCollapsed = sidebar.classList.toggle('collapsed');
                if (isCollapsed) {
                    toggleIcon.classList.remove('bi-chevron-left');
                    toggleIcon.classList.add('bi-chevron-right');
                    sidebarToggle.setAttribute('title', 'Expand Sidebar');
                    localStorage.setItem('hotel_sidebar_collapsed', 'true');
                } else {
                    toggleIcon.classList.remove('bi-chevron-right');
                    toggleIcon.classList.add('bi-chevron-left');
                    sidebarToggle.setAttribute('title', 'Collapse Sidebar');
                    localStorage.setItem('hotel_sidebar_collapsed', 'false');
                }
            });
        });
    </script>
    <?php echo $scripts ?? ''; ?>
</body>
</html>

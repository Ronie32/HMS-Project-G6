<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Booking.php';
requireAnyRole(['admin', 'receptionist']);

$roomModel = new Room();
$bookingModel = new Booking();

$roomStats = $roomModel->getStats();
$bookingStats = $bookingModel->getStats();

$title = 'Front Desk Dashboard';
ob_start();
?>
<!-- Welcome Header -->
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">
            <i class="bi bi-bell-fill"></i> Reception Dashboard
        </h1>
        <p class="dashboard-subtitle">
            Welcome back, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>. Receptionist User - here's today's operational overview.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="dashboard-badge-date">
            <i class="bi bi-clock-history"></i> <?php echo date('l, M d, Y'); ?>
        </span>
        <a href="<?php echo BASE_URL; ?>/receptionist/walkin.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> New Walk-In
        </a>
    </div>
</div>

<!-- Operational Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card accent-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Rooms Available</div>
                    <h3 class="stat-value text-white"><?php echo $roomStats['available']; ?></h3>
                    <small class="text-success"><i class="bi bi-check2-circle me-1"></i>Vacant & inspected</small>
                </div>
                <div class="stat-icon" style="color: #10B981; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.12);">
                    <i class="bi bi-door-open"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card accent-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Rooms Occupied</div>
                    <h3 class="stat-value text-white"><?php echo $roomStats['occupied']; ?></h3>
                    <small class="text-warning"><i class="bi bi-person-fill-check me-1"></i>Currently checked in</small>
                </div>
                <div class="stat-icon" style="color: #F59E0B; border-color: rgba(245, 158, 11, 0.3); background: rgba(245, 158, 11, 0.12);">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Pending Bookings</div>
                    <h3 class="stat-value text-gold"><?php echo $bookingStats['pending']; ?></h3>
                    <small class="text-gold-light"><i class="bi bi-hourglass-split me-1"></i>Requires room assign</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card accent-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Checked-In Guests</div>
                    <h3 class="stat-value text-white"><?php echo $bookingStats['checked_in']; ?></h3>
                    <small class="text-info"><i class="bi bi-box-arrow-in-right me-1"></i>Active in-house</small>
                </div>
                <div class="stat-icon" style="color: #0EA5E9; border-color: rgba(14, 165, 233, 0.3); background: rgba(14, 165, 233, 0.12);">
                    <i class="bi bi-key-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Front Desk Express Operations -->
<div class="card table-card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-lightning-charge text-gold me-2"></i> Front Desk Operations</h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo BASE_URL; ?>/receptionist/walkin.php" class="frontdesk-action-card">
                    <div class="action-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div class="action-title">Walk-In Booking</div>
                    <p class="action-desc">Register walk-in guests</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo BASE_URL; ?>/receptionist/checkin.php" class="frontdesk-action-card">
                    <div class="action-icon">
                        <i class="bi bi-box-arrow-in-right"></i>
                    </div>
                    <div class="action-title">Guest Check-In</div>
                    <p class="action-desc">Process arrivals</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo BASE_URL; ?>/receptionist/checkout.php" class="frontdesk-action-card">
                    <div class="action-icon">
                        <i class="bi bi-box-arrow-right"></i>
                    </div>
                    <div class="action-title">Guest Check-Out</div>
                    <p class="action-desc">Process departures & billing</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="<?php echo BASE_URL; ?>/receptionist/bookings.php" class="frontdesk-action-card">
                    <div class="action-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="action-title">All Bookings</div>
                    <p class="action-desc">View & manage reservations</p>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings Activity -->
<div class="card table-card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="bi bi-journal-text text-gold me-2"></i> Recent Booking Activity</h5>
        <a href="<?php echo BASE_URL; ?>/receptionist/bookings.php" class="btn btn-outline-primary btn-sm">
            View All Bookings <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <?php
        $recentBookings = array_slice($bookingModel->getAll(), 0, 6);
        if (empty($recentBookings)):
        ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted mb-2 d-block"></i>
                <h6 class="text-muted">No reservations recorded yet</h6>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Guest Name</th>
                            <th>Room Allocation</th>
                            <th>Check In Date</th>
                            <th>Check Out Date</th>
                            <th>Total Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentBookings as $booking): ?>
                        <tr>
                            <td>
                                <span class="badge bg-dark text-gold font-monospace">#<?php echo $booking['id']; ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #222; border: 1px solid #D4AF37; display: flex; align-items: center; justify-content: center; color: #F5D76E; font-size: 0.85rem;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span class="fw-semibold text-white"><?php echo htmlspecialchars($booking['fullname'] ?? 'Walk-in Guest'); ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($booking['room_number'])): ?>
                                    <span class="badge bg-primary">
                                        <i class="bi bi-door-closed me-1"></i> Room <?php echo htmlspecialchars($booking['room_number']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-white">
                                <i class="bi bi-calendar-event me-1 text-gold"></i>
                                <?php echo date('M d, Y', strtotime($booking['check_in'])); ?>
                            </td>
                            <td class="text-white">
                                <i class="bi bi-calendar-event me-1 text-gold"></i>
                                <?php echo date('M d, Y', strtotime($booking['check_out'])); ?>
                            </td>
                            <td class="fw-bold text-gold-light">
                                ₱<?php echo number_format($booking['total_amount'], 2); ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $booking['booking_status'] == 'confirmed' ? 'primary' : 
                                    ($booking['booking_status'] == 'checked_in' ? 'success' : 
                                    ($booking['booking_status'] == 'checked_out' ? 'info' : 
                                    ($booking['booking_status'] == 'cancelled' ? 'danger' : 'warning'))); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $booking['booking_status'])); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/receptionist.php';
?>

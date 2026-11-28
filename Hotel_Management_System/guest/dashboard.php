<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Booking.php';
requireLogin();

$bookingModel = new Booking();
$bookings = $bookingModel->getByUserId($_SESSION['user_id']);

$confirmedCount = count(array_filter($bookings, fn($b) => $b['booking_status'] == 'confirmed'));
$pendingCount = count(array_filter($bookings, fn($b) => $b['booking_status'] == 'pending'));
$totalCount = count($bookings);

$title = 'Guest Experience Dashboard';
ob_start();
?>
<!-- Luxury Welcome Hero Banner -->
<div class="row mb-4">
    <div class="col-12">
        <div class="p-5 rounded-4 position-relative overflow-hidden" style="
            background: linear-gradient(135deg, rgba(30, 30, 30, 0.92) 0%, rgba(18, 18, 18, 0.95) 100%);
            border: 1.5px solid var(--border-color);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5), 0 0 25px rgba(212, 175, 55, 0.1);
        ">
            <div style="position: relative; z-index: 2; max-width: 680px;">
                <span class="badge bg-primary mb-3 px-3 py-2">
                    <i class="bi bi-star-fill me-1"></i> VIP Guest Portal
                </span>
                <h1 class="display-5 fw-bold text-white mb-2 font-outfit">
                    Welcome Back, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!
                </h1>
                <p class="lead mb-4 text-white-50" style="font-size: 1.05rem; line-height: 1.6;">
                    Indulge in bespoke hospitality, signature hotel amenities, and seamless room reservation management. Find your perfect suite and manage your booking effortlessly.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo BASE_URL; ?>/guest/rooms.php" class="btn btn-primary px-4 py-2.5">
                        <i class="bi bi-door-open-fill me-1"></i> Browse Available Suites
                    </a>
                    <a href="<?php echo BASE_URL; ?>/guest/bookings.php" class="btn btn-outline-primary px-4 py-2.5">
                        <i class="bi bi-journal-bookmark me-1"></i> View Itinerary
                    </a>
                </div>
            </div>
            <!-- Subtle Gold Atmospheric Glow -->
            <div style="position: absolute; right: -40px; bottom: -40px; width: 320px; height: 320px; background: radial-gradient(circle, rgba(212, 175, 55, 0.15) 0%, transparent 70%); pointer-events: none; z-index: 1;"></div>
        </div>
    </div>
</div>

<!-- Guest Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Bookings</div>
                    <h3 class="stat-value"><?php echo $totalCount; ?></h3>
                    <small class="text-muted"><i class="bi bi-journal-text me-1"></i>All historical stays</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card accent-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Confirmed Stays</div>
                    <h3 class="stat-value text-white"><?php echo $confirmedCount; ?></h3>
                    <small class="text-success"><i class="bi bi-shield-check me-1"></i>Ready for your arrival</small>
                </div>
                <div class="stat-icon" style="color: #10B981; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.12);">
                    <i class="bi bi-patch-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card accent-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Pending Requests</div>
                    <h3 class="stat-value text-gold"><?php echo $pendingCount; ?></h3>
                    <small class="text-warning"><i class="bi bi-clock-history me-1"></i>Awaiting front desk review</small>
                </div>
                <div class="stat-icon" style="color: #F59E0B; border-color: rgba(245, 158, 11, 0.3); background: rgba(245, 158, 11, 0.12);">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action Services -->
<div class="card table-card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-stars text-gold me-2"></i>Quick Services</h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <a href="<?php echo BASE_URL; ?>/guest/rooms.php" class="frontdesk-action-card">
                    <div class="action-icon">
                        <i class="bi bi-door-open"></i>
                    </div>
                    <div class="action-title">Browse Luxury Rooms</div>
                    <p class="action-desc">Explore our curated catalog of rooms</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?php echo BASE_URL; ?>/guest/bookings.php" class="frontdesk-action-card">
                    <div class="action-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="action-title">Manage Reservations</div>
                    <p class="action-desc">View itinerary & check active stays</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?php echo BASE_URL; ?>/profile.php" class="frontdesk-action-card">
                    <div class="action-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="action-title">My Personal Profile</div>
                    <p class="action-desc">Edit peronal settings & details</p>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Booking Activity -->
<?php if (!empty($bookings)): ?>
<div class="card table-card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="bi bi-clock-history text-gold me-2"></i> Recent Reservation History</h5>
        <a href="<?php echo BASE_URL; ?>/guest/bookings.php" class="btn btn-outline-primary btn-sm">
            View All Stays <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Room Allocated</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($bookings, 0, 5) as $booking): ?>
                    <tr>
                        <td>
                            <span class="badge bg-dark text-gold font-monospace">#<?php echo $booking['id']; ?></span>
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
                                echo $booking['booking_status'] == 'confirmed' ? 'success' : 
                                ($booking['booking_status'] == 'checked_in' ? 'primary' : 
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
    </div>
</div>
<?php else: ?>
<div class="card table-card text-center py-5">
    <div class="card-body">
        <i class="bi bi-gem fs-1 text-gold mb-3 d-block"></i>
        <h4 class="text-white fw-bold mb-2">No Scheduled Stays Yet</h4>
        <p class="text-muted mb-4" style="max-width: 500px; margin: 0 auto;">
            You have not booked any reservations with us yet. Explore our curated selection of luxury hotel suites and book your stay today.
        </p>
        <a href="<?php echo BASE_URL; ?>/guest/rooms.php" class="btn btn-primary px-4 py-2.5">
            <i class="bi bi-compass me-1"></i> Explore Available Rooms
        </a>
    </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/guest.php';
?>

<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Booking.php';
requireLogin();

$bookingModel = new Booking();
$bookings = $bookingModel->getByUserId($_SESSION['user_id']);

$title = 'My Hotel Stays & Reservations';
ob_start();
?>
<!-- Page Header -->
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title"><i class="bi bi-calendar-check"></i> My Reservations</h1>
        <p class="dashboard-subtitle">Track your stays, manage upcoming booking, and view history.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>/guest/rooms.php" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> New Reservation
    </a>
</div>

<?php if (empty($bookings)): ?>
<div class="card table-card text-center py-5">
    <div class="card-body">
        <div class="stat-icon mx-auto mb-3" style="width: 64px; height: 64px; border-radius: 50%; background: rgba(212, 175, 55, 0.15); border: 1.5px solid var(--primary-gold); color: var(--primary-gold); display: flex; align-items: center; justify-content: center; font-size: 2rem; box-shadow: var(--gold-glow);">
            <i class="bi bi-calendar-x"></i>
        </div>
        <h4 class="text-white fw-bold mb-2 font-outfit">No Active Reservations Found</h4>
        <p class="text-muted mb-4" style="max-width: 480px; margin: 0 auto;">
            You have not booked any suites yet. Experience the royal treatment by choosing one of our signature luxury rooms today.
        </p>
        <a href="<?php echo BASE_URL; ?>/guest/rooms.php" class="btn btn-primary px-4 py-2.5 fw-bold">
            <i class="bi bi-compass me-1"></i> Explore Available Rooms
        </a>
    </div>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($bookings as $booking): ?>
    <div class="col-lg-6 mb-2">
        <div class="card table-card h-100 position-relative" style="border-left: 4px solid var(--primary-gold) !important;">
            <div class="card-body p-4">
                <!-- Header with ID and Status -->
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-dark text-gold font-monospace mb-1">Booking #<?php echo $booking['id']; ?></span>
                        <h4 class="text-white fw-bold mb-0 font-outfit">
                            Room <?php echo htmlspecialchars($booking['room_number'] ?? 'Unassigned'); ?>
                            <?php if (!empty($booking['room_type_name'])): ?>
                                <span class="text-gold-light fs-6 fw-normal ms-1">— <?php echo htmlspecialchars($booking['room_type_name']); ?></span>
                            <?php endif; ?>
                        </h4>
                    </div>
                    <span class="badge bg-<?php 
                        echo $booking['booking_status'] == 'confirmed' ? 'success' : 
                        ($booking['booking_status'] == 'checked_in' ? 'primary' : 
                        ($booking['booking_status'] == 'checked_out' ? 'info' : 
                        ($booking['booking_status'] == 'cancelled' ? 'danger' : 'warning'))); ?>">
                        <i class="bi bi-<?php 
                            echo $booking['booking_status'] == 'confirmed' ? 'check-circle' : 
                            ($booking['booking_status'] == 'checked_in' ? 'box-arrow-in-right' : 
                            ($booking['booking_status'] == 'checked_out' ? 'box-arrow-right' : 
                            ($booking['booking_status'] == 'cancelled' ? 'x-circle' : 'hourglass-split'))); ?> me-1"></i>
                        <?php echo ucfirst(str_replace('_', ' ', $booking['booking_status'])); ?>
                    </span>
                </div>

                <!-- Schedule & Payment Information Grid -->
                <div class="row g-3 mb-4 p-3 rounded" style="background: rgba(0, 0, 0, 0.45); border: 1px solid var(--border-color);">
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Check-In</span>
                        <span class="text-white fw-semibold">
                            <i class="bi bi-calendar-event me-1 text-gold"></i>
                            <?php echo date('M d, Y', strtotime($booking['check_in'])); ?>
                        </span>
                    </div>
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Check-Out</span>
                        <span class="text-white fw-semibold">
                            <i class="bi bi-calendar-event me-1 text-gold"></i>
                            <?php echo date('M d, Y', strtotime($booking['check_out'])); ?>
                        </span>
                    </div>
                    
                    <?php if (!empty($booking['payment_method'])): ?>
                    <div class="col-6 pt-2" style="border-top: 1px solid rgba(255, 255, 255, 0.08);">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Payment Method</span>
                        <span class="text-white small fw-medium">
                            <i class="bi bi-<?php 
                                echo $booking['payment_method'] == 'cash' ? 'cash-stack' : 
                                ($booking['payment_method'] == 'gcash' || $booking['payment_method'] == 'maya' ? 'phone' : 
                                ($booking['payment_method'] == 'bank_transfer' ? 'bank' : 'credit-card')); ?> me-1 text-gold"></i>
                            <?php echo ucwords(str_replace('_', ' ', $booking['payment_method'])); ?>
                        </span>
                    </div>
                    <div class="col-6 pt-2" style="border-top: 1px solid rgba(255, 255, 255, 0.08);">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Payment Status</span>
                        <span class="badge bg-<?php echo ($booking['payment_status'] ?? 'pending') == 'paid' ? 'success' : (($booking['payment_status'] ?? 'pending') == 'refunded' ? 'danger' : 'warning'); ?>">
                            <?php echo ucfirst($booking['payment_status'] ?? 'pending'); ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Footer with Amount & Actions -->
                <div class="d-flex justify-content-between align-items-center pt-2" style="border-top: 1px solid var(--border-color);">
                    <div>
                        <span class="text-muted small text-uppercase d-block" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Amount</span>
                        <h3 class="mb-0 text-gold fw-bold font-outfit">₱<?php echo number_format($booking['total_amount'], 2); ?></h3>
                    </div>
                    <?php if (!in_array($booking['booking_status'], ['checked_in', 'checked_out', 'cancelled'])): ?>
                        <a href="<?php echo BASE_URL; ?>/controllers/BookingController.php?action=cancel&id=<?php echo $booking['id']; ?>" 
                           class="btn btn-sm btn-danger px-3 py-2" 
                           onclick="return confirm('Are you sure you want to cancel this reservation?')">
                            <i class="bi bi-x-circle me-1"></i> Cancel Booking
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/guest.php';
?>

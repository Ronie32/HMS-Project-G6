<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Booking.php';
requireAnyRole(['admin', 'receptionist']);

$bookingModel = new Booking();
$bookings = $bookingModel->getAll();

$checkedInBookings = array_filter($bookings, fn($b) => $b['booking_status'] == 'checked_in');

$title = 'Check-Out Guests';
ob_start();
?>
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title"><i class="bi bi-box-arrow-right"></i>Check-Out Guests</h1>
        <!-- <p class="dashboard-subtitle">Process guest departures, settle final bills, and release hotel rooms.</p> -->
    </div>
    <span class="badge bg-warning text-dark fs-6 px-3 py-2 fw-bold">
        <i class="bi bi-person-walking me-1"></i> <?php echo count($checkedInBookings); ?> In-House Guests
    </span>
</div>

<?php if (empty($checkedInBookings)): ?>
<div class="card table-card text-center py-5">
    <div class="card-body">
        <i class="bi bi-door-closed fs-1 text-gold mb-3 d-block"></i>
        <h5 class="text-white">No In-House Guests Checked In</h5>
        <p class="text-muted">There are currently no active in-house guests ready for departure.</p>
        <a href="<?php echo BASE_URL; ?>/receptionist/dashboard.php" class="btn btn-outline-primary btn-sm mt-2">
            <i class="bi bi-arrow-left"></i> Return to Dashboard
        </a>
    </div>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($checkedInBookings as $booking): ?>
    <div class="col-md-6 mb-2">
        <div class="card table-card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-dark text-gold font-monospace mb-1">Booking #<?php echo $booking['id']; ?></span>
                        <h4 class="text-white mb-0 mt-1 fw-bold">
                            <i class="bi bi-person-circle text-gold me-2"></i><?php echo htmlspecialchars($booking['fullname'] ?? 'Walk-in Guest'); ?>
                        </h4>
                    </div>
                    <span class="badge bg-success">Checked In</span>
                </div>
                
                <div class="row g-3 mb-4 p-3 rounded" style="background: rgba(0, 0, 0, 0.45); border: 1px solid var(--border-color);">
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Room:</span>
                        <span class="badge bg-dark text-white fs-6 px-2 py-1">
                            <i class="bi bi-key-fill text-gold me-1"></i>
                            Room <?php echo htmlspecialchars($booking['room_number'] ?? 'Unassigned'); ?>
                        </span>
                    </div>
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Total Bill:</span>
                        <span class="text-gold fw-bold fs-5">₱<?php echo number_format($booking['total_amount'], 2); ?></span>
                    </div>
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Check-In:</span>
                        <span class="text-white"><i class="bi bi-calendar-check me-1 text-gold"></i><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></span>
                    </div>
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Check-Out:</span>
                        <span class="text-white"><i class="bi bi-calendar-x me-1 text-gold"></i><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></span>
                    </div>
                </div>

                <button class="btn btn-warning w-100 py-2 fw-bold" onclick="checkOut(<?php echo $booking['id']; ?>)">
                    <i class="bi bi-box-arrow-right me-2"></i>Check-Out
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
function checkOut(id) {
    Swal.fire({
        title: 'Confirm Check-Out',
        text: 'Finalize bill settlement, release room key, and mark as Checked Out?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Check Out',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#F59E0B'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('status', 'checked_out');
            
            fetch('<?php echo BASE_URL; ?>/controllers/BookingController.php?action=update_status', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Completed', 'Guest checked out successfully! Room status released.', 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        }
    });
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/receptionist.php';
?>

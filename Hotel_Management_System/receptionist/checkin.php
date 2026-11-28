<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Booking.php';
requireAnyRole(['admin', 'receptionist']);

$bookingModel = new Booking();
$bookings = $bookingModel->getAll();

$confirmedBookings = array_filter($bookings, fn($b) => $b['booking_status'] == 'confirmed');

$title = 'Check-In Guests';
ob_start();
?>
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title"><i class="bi bi-box-arrow-in-right"></i>Check-In Guests</h1>
        <!-- <p class="dashboard-subtitle">Process confirmed guest arrivals and issue room keys.</p> -->
    </div>
    <span class="badge bg-primary fs-6 px-3 py-2">
        <i class="bi bi-person-check me-1"></i> <?php echo count($confirmedBookings); ?> Ready for Check-In
    </span>
</div>

<?php if (empty($confirmedBookings)): ?>
<div class="card table-card text-center py-5">
    <div class="card-body">
        <i class="bi bi-person-check fs-1 text-gold mb-3 d-block"></i>
        <h5 class="text-white">All Clear! No Pending Check-Ins</h5>
        <p class="text-muted">There are currently no confirmed reservations awaiting arrival.</p>
        <a href="<?php echo BASE_URL; ?>/receptionist/dashboard.php" class="btn btn-outline-primary btn-sm mt-2">
            <i class="bi bi-arrow-left"></i> Return to Dashboard
        </a>
    </div>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($confirmedBookings as $booking): ?>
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
                    <span class="badge bg-primary">Confirmed</span>
                </div>
                
                <div class="row g-3 mb-4 p-3 rounded" style="background: rgba(0, 0, 0, 0.45); border: 1px solid var(--border-color);">
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Room:</span>
                        <span class="badge bg-dark text-white fs-6 px-2 py-1">
                            <i class="bi bi-door-closed text-gold me-1"></i>
                            Room <?php echo htmlspecialchars($booking['room_number'] ?? 'Unassigned'); ?>
                        </span>
                    </div>
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Total Bill:</span>
                        <span class="text-gold fw-bold fs-5">₱<?php echo number_format($booking['total_amount'], 2); ?></span>
                    </div>
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Check-In:</span>
                        <span class="text-white"><i class="bi bi-calendar-event me-1 text-gold"></i><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></span>
                    </div>
                    <div class="col-6">
                        <span class="text-gold-light small text-uppercase d-block fw-bold mb-1">Check-Out:</span>
                        <span class="text-white"><i class="bi bi-calendar-event me-1 text-gold"></i><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></span>
                    </div>
                </div>

                <button class="btn btn-success w-100 py-2 fw-bold" onclick="checkIn(<?php echo $booking['id']; ?>)">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Confirm Check-In
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
function checkIn(id) {
    Swal.fire({
        title: 'Confirm Check-In',
        text: 'Issue room key and mark this reservation as Checked In?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Check In',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('status', 'checked_in');
            
            fetch('<?php echo BASE_URL; ?>/controllers/BookingController.php?action=update_status', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Success', 'Guest successfully checked in!', 'success').then(() => location.reload());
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

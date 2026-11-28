<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Room.php';
requireAnyRole(['admin']);

$bookingModel = new Booking();
$roomModel = new Room();

$bookings = $bookingModel->getAll();
$rooms = $roomModel->getAll();

$title = 'Manage Bookings';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-check"></i> Manage Bookings</h2>
</div>

<div class="card table-card">
    <div class="card-body">
        <table class="table datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?php echo $booking['id']; ?></td>
                    <td><?php echo htmlspecialchars($booking['fullname'] ?? 'Walk-in'); ?></td>
                    <td><?php echo htmlspecialchars($booking['room_number'] ?? 'Not assigned'); ?></td>
                    <td><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></td>
                    <td><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></td>
                    <td>₱<?php echo number_format($booking['total_amount'], 2); ?></td>
                    <td>
                        <?php if (!empty($booking['payment_method'])): ?>
                            <span class="badge bg-<?php 
                                echo $booking['payment_method'] == 'cash' ? 'secondary' : 
                                ($booking['payment_method'] == 'gcash' ? 'primary' : 
                                ($booking['payment_method'] == 'maya' ? 'success' : 
                                ($booking['payment_method'] == 'bank_transfer' ? 'info' : 'warning'))); ?>">
                                <i class="bi bi-<?php 
                                    echo $booking['payment_method'] == 'cash' ? 'cash-stack' : 
                                    ($booking['payment_method'] == 'gcash' || $booking['payment_method'] == 'maya' ? 'phone' : 
                                    ($booking['payment_method'] == 'bank_transfer' ? 'bank' : 'credit-card')); ?> me-1"></i>
                                <?php echo ucwords(str_replace('_', ' ', $booking['payment_method'])); ?>
                            </span>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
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
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="updateStatus(<?php echo $booking['id']; ?>)">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <?php if (!$booking['room_id']): ?>
                            <button class="btn btn-sm btn-success" onclick="assignRoom(<?php echo $booking['id']; ?>)">
                                <i class="bi bi-door-open"></i>
                            </button>
                        <?php endif; ?>
                        <?php if (!in_array($booking['booking_status'], ['checked_in', 'checked_out'])): ?>
                            <a href="<?php echo BASE_URL; ?>/controllers/BookingController.php?action=cancel&id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="bi bi-x"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Booking Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/controllers/BookingController.php?action=update_status" method="POST" onsubmit="return updateStatusSubmit(event)">
                <div class="modal-body">
                    <input type="hidden" name="id" id="status_id">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="checked_in">Checked In</option>
                            <option value="checked_out">Checked Out</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Assign Room Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/controllers/BookingController.php?action=assign_room" method="POST" onsubmit="return assignRoomSubmit(event)">
                <div class="modal-body">
                    <input type="hidden" name="booking_id" id="assign_booking_id">
                    <div class="mb-3">
                        <label class="form-label">Select Room</label>
                        <select class="form-select" name="room_id" required>
                            <?php foreach ($rooms as $room): ?>
                                <?php if ($room['status'] == 'available'): ?>
                                    <option value="<?php echo $room['id']; ?>">
                                        <?php echo htmlspecialchars($room['room_number']); ?> - <?php echo htmlspecialchars($room['room_type_name']); ?> - ₱<?php echo number_format($room['price'], 2); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateStatus(id) {
    document.getElementById('status_id').value = id;
    new bootstrap.Modal(document.getElementById('statusModal')).show();
}

function updateStatusSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', data.message, 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    });
    return false;
}

function assignRoom(id) {
    document.getElementById('assign_booking_id').value = id;
    new bootstrap.Modal(document.getElementById('assignModal')).show();
}

function assignRoomSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', data.message, 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    });
    return false;
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/admin.php';
?>

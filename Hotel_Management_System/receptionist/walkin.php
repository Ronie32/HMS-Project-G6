<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/RoomType.php';
require_once __DIR__ . '/../models/Service.php';
requireAnyRole(['admin', 'receptionist']);

$roomModel = new Room();
$roomTypeModel = new RoomType();
$serviceModel = new Service();

$roomTypes = $roomTypeModel->getAll();
$services = $serviceModel->getAll();
$rooms = $roomModel->getAvailable();

$title = 'Walk-In Booking';
ob_start();
?>
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title"><i class="bi bi-person-plus"></i> Walk-In Booking</h1>
        <!-- <p class="dashboard-subtitle">Quickly assign rooms and register arriving walk-in guests directly at the front desk.</p> -->
    </div>
    <a href="<?php echo BASE_URL; ?>/receptionist/bookings.php" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-list-check"></i> View All Bookings
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header">
                <h5><i class="bi bi-pencil-square text-gold me-2"></i> Guest & Reservation Details</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?php echo BASE_URL; ?>/controllers/BookingController.php?action=create_walkin" method="POST">
                    <div class="mb-4">
                        <label class="form-label">Guest Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" name="guest_name" placeholder="Enter guest's complete legal name" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Select Room</label>
                        <select class="form-select" name="room_id" id="room_select" required onchange="updatePrice()">
                            <option value="">-- Select a room --</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?php echo $room['id']; ?>" data-price="<?php echo $room['price']; ?>">
                                    Room <?php echo htmlspecialchars($room['room_number']); ?> — <?php echo htmlspecialchars($room['room_type_name']); ?> (<?php echo $room['beds']; ?> <?php echo $room['beds'] == 1 ? 'bed' : 'beds'; ?>) — ₱<?php echo number_format($room['price'], 2); ?>/night
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Check-In Date</label>
                            <input type="date" class="form-control" name="check_in" value="<?php echo date('Y-m-d'); ?>" required onchange="calculateTotal()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Check-Out Date</label>
                            <input type="date" class="form-control" name="check_out" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required onchange="calculateTotal()">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Additional Services</label>
                        <div class="p-3 rounded" style="background: rgba(0, 0, 0, 0.35); border: 1.5px solid var(--border-color);">
                            <div class="row g-2">
                                <?php foreach ($services as $service): ?>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input service-checkbox" type="checkbox" name="services[]" value="<?php echo $service['id']; ?>" data-price="<?php echo $service['service_price']; ?>" id="srv_<?php echo $service['id']; ?>" onchange="calculateTotal()">
                                            <label class="form-check-label text-white" for="srv_<?php echo $service['id']; ?>">
                                                <?php echo htmlspecialchars($service['service_name']); ?> 
                                                <span class="text-gold-light small">(+₱<?php echo number_format($service['service_price'], 2); ?>/day)</span>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" name="payment_method" required>
                            <option value="cash" selected>Cash Payment</option>
                            <option value="gcash">GCash</option>
                            <option value="maya">Maya</option>
                            <option value="credit_card">Credit / Debit Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Total Amount Display -->
                    <div class="p-3 rounded mb-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, rgba(212, 175, 55, 0.15) 0%, rgba(184, 134, 11, 0.1) 100%); border: 1.5px solid var(--primary-gold);">
                        <div>
                            <span class="text-gold-light text-uppercase small fw-bold d-block">Total Amount:</span>
                            <!-- <small class="text-muted">Calculated per night + requested amenities</small> -->
                        </div>
                        <div class="text-end">
                            <span class="fs-3 fw-bold text-gold">₱<span id="total_amount">0.00</span></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-6">
                        <i class="bi bi-check-circle-fill me-2"></i> Confirm Walk-In Reservation
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Available Rooms Sidebar List -->
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-door-open text-gold me-2"></i> Ready Vacant Rooms</h5>
                <span class="badge bg-success"><?php echo count($rooms); ?> Available</span>
            </div>
            <div class="card-body p-3" style="max-height: 520px; overflow-y: auto;">
                <?php if (empty($rooms)): ?>
                    <p class="text-muted text-center py-4 mb-0">No vacant rooms ready at this moment.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($rooms as $room): ?>
                            <div class="p-3 rounded" style="background: rgba(0, 0, 0, 0.35); border: 1px solid var(--border-color);">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-white fs-6">Room <?php echo htmlspecialchars($room['room_number']); ?></span>
                                    <span class="badge bg-primary"><?php echo htmlspecialchars($room['room_type_name']); ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small">
                                    <span><i class="bi bi-person me-1"></i><?php echo $room['beds']; ?> <?php echo $room['beds'] == 1 ? 'bed' : 'beds'; ?></span>
                                    <span class="text-gold fw-bold">₱<?php echo number_format($room['price'], 2); ?>/night</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
let roomPrice = 0;

function updatePrice() {
    const select = document.getElementById('room_select');
    const selectedOption = select.options[select.selectedIndex];
    roomPrice = parseFloat(selectedOption.dataset.price) || 0;
    calculateTotal();
}

function calculateTotal() {
    const checkInVal = document.querySelector('input[name="check_in"]').value;
    const checkOutVal = document.querySelector('input[name="check_out"]').value;
    
    if (!checkInVal || !checkOutVal) return;

    const checkIn = new Date(checkInVal);
    const checkOut = new Date(checkOutVal);
    const days = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
    
    if (days <= 0) {
        document.getElementById('total_amount').textContent = '0.00';
        return;
    }
    
    let total = roomPrice * days;
    
    document.querySelectorAll('.service-checkbox:checked').forEach(checkbox => {
        total += parseFloat(checkbox.dataset.price) * days;
    });
    
    document.getElementById('total_amount').textContent = total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/receptionist.php';
?>

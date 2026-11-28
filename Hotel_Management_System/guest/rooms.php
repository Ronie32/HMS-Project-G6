<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/RoomType.php';
require_once __DIR__ . '/../models/Service.php';
requireLogin();

$roomModel = new Room();
$roomTypeModel = new RoomType();
$serviceModel = new Service();

$roomTypes = $roomTypeModel->getAll();
$services = $serviceModel->getAll();

$check_in = isset($_GET['check_in']) ? $_GET['check_in'] : date('Y-m-d');
$check_out = isset($_GET['check_out']) ? $_GET['check_out'] : date('Y-m-d', strtotime('+1 day'));
$room_type_id = isset($_GET['room_type_id']) ? $_GET['room_type_id'] : '';
$beds = isset($_GET['beds']) ? $_GET['beds'] : '';

$rooms = $roomModel->getAvailable($check_in, $check_out);

if ($room_type_id) {
    $rooms = array_filter($rooms, fn($r) => $r['room_type_id'] == $room_type_id);
}

if ($beds) {
    $rooms = array_filter($rooms, fn($r) => $r['beds'] >= $beds);
}

$title = 'Browse Luxury Suites';
ob_start();
?>
<!-- Page Header -->
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title"><i class="bi bi-door-open"></i> Available Rooms</h1>
        <!-- <p class="dashboard-subtitle">Select your preferred suite, dates, and bespoke hotel services for an unforgettable stay.</p> -->
    </div>
    <span class="badge bg-primary px-3 py-2 fs-6">
        <i class="bi bi-check2-circle me-1"></i> <?php echo count($rooms); ?> Available Suites
    </span>
</div>

<!-- Search & Filtering Bar -->
<div class="card table-card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-sliders text-gold me-2"></i> Refine Your Search</h5>
    </div>
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Check-In Date</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                    <input type="date" class="form-control" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>" required>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Check-Out Date</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                    <input type="date" class="form-control" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>" required>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Room Type</label>
                <select class="form-select" name="room_type_id">
                    <option value="">All Types</option>
                    <?php foreach ($roomTypes as $type): ?>
                        <option value="<?php echo $type['id']; ?>" <?php echo $room_type_id == $type['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($type['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Minimum Beds</label>
                <select class="form-select" name="beds">
                    <option value="">Any</option>
                    <option value="1" <?php echo $beds == '1' ? 'selected' : ''; ?>>1+ Bed</option>
                    <option value="2" <?php echo $beds == '2' ? 'selected' : ''; ?>>2+ Beds</option>
                    <option value="3" <?php echo $beds == '3' ? 'selected' : ''; ?>>3+ Beds</option>
                    <option value="4" <?php echo $beds == '4' ? 'selected' : ''; ?>>4+ Beds</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-12">
                <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold">
                    <i class="bi bi-search me-1"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Rooms Catalog Grid -->
<?php if (empty($rooms)): ?>
<div class="card table-card text-center py-5">
    <div class="card-body">
        <i class="bi bi-calendar-x fs-1 text-gold mb-3 d-block"></i>
        <h4 class="text-white fw-bold mb-2">No Rooms Available for These Dates</h4>
        <p class="text-muted mb-4" style="max-width: 500px; margin: 0 auto;">
            All rooms in the selected category are occupied or reserved for the chosen timeframe. Please adjust your check-in dates or room type.
        </p>
        <a href="<?php echo BASE_URL; ?>/guest/rooms.php" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-arrow-clockwise me-1"></i> Reset Filters
        </a>
    </div>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($rooms as $room): ?>
    <div class="col-lg-4 col-md-6">
        <div class="room-card h-100 d-flex flex-column">
            <div class="room-img-container">
                <?php if (!empty($room['image'])): ?>
                    <?php 
                    $img_src = (strpos($room['image'], 'http://') === 0 || strpos($room['image'], 'https://') === 0) 
                        ? $room['image'] 
                        : BASE_URL . '/uploads/' . $room['image']; 
                    ?>
                    <img src="<?php echo $img_src; ?>" alt="Room <?php echo htmlspecialchars($room['room_number']); ?>">
                <?php else: ?>
                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80" alt="Room">
                <?php endif; ?>
                
                <span class="badge bg-primary room-badge" style="position: absolute; top: 12px; right: 12px;">
                    <?php echo htmlspecialchars($room['room_type_name'] ?? 'Luxury Suite'); ?>
                </span>
            </div>

            <div class="card-body d-flex flex-column flex-grow-1 p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="text-white fw-bold mb-0 font-outfit">
                        Room <?php echo htmlspecialchars($room['room_number']); ?>
                    </h4>
                    <span class="badge bg-dark text-gold">
                        <i class="bi bi-people me-1"></i> <?php echo $room['beds']; ?> <?php echo $room['beds'] == 1 ? 'Bed' : 'Beds'; ?>
                    </span>
                </div>

                <p class="text-muted small mb-3">
                    <?php echo htmlspecialchars($room['room_type_name'] ?? 'Premium Suite'); ?> with luxury bedding, designer en-suite bathroom, and premium amenities.
                </p>

                <div class="mt-auto pt-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid var(--border-color);">
                    <div>
                        <span class="text-muted small text-uppercase d-block" style="font-size: 0.72rem; letter-spacing: 0.05em;">Rate per night</span>
                        <span class="room-price">₱<?php echo number_format($room['price'], 2); ?></span>
                    </div>
                    <button class="btn btn-primary px-3 py-2 fw-bold" onclick="bookRoom(<?php echo $room['id']; ?>, '<?php echo htmlspecialchars($room['room_number']); ?>', <?php echo $room['price']; ?>, '<?php echo htmlspecialchars($room['room_type_name'] ?? 'Suite'); ?>')">
                        <i class="bi bi-calendar-plus me-1"></i> Book Suite
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-outfit" id="bookingModalLabel">
                    <i class="bi bi-gem text-gold me-2"></i> Reserve Your Stay
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/controllers/BookingController.php?action=create" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="room_id" id="book_room_id">

                    <!-- Room Summary Chip -->
                    <div class="p-3 rounded mb-3 d-flex justify-content-between align-items-center" style="background: rgba(0, 0, 0, 0.45); border: 1.5px solid var(--border-color);">
                        <div>
                            <span class="text-gold-light small text-uppercase fw-bold d-block" id="book_room_type">Luxury Suite</span>
                            <h4 class="text-white fw-bold mb-0">Room <span id="book_room_number"></span></h4>
                        </div>
                        <div class="text-end">
                            <span class="text-muted small d-block">Base Price</span>
                            <span class="text-gold fw-bold fs-5">₱<span id="book_price">0.00</span><small class="text-muted fs-6">/night</small></span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Check-In Date</label>
                            <input type="date" class="form-control" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>" required onchange="calculateTotal()">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Check-Out Date</label>
                            <input type="date" class="form-control" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>" required onchange="calculateTotal()">
                        </div>
                    </div>

                    <!-- Additional Services -->
                    <div class="mb-3">
                        <label class="form-label">Select Tailored Hotel Services</label>
                        <div class="p-3 rounded" style="background: rgba(0, 0, 0, 0.35); border: 1px solid var(--border-color); max-height: 180px; overflow-y: auto;">
                            <?php foreach ($services as $service): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input service-checkbox" type="checkbox" name="services[]" value="<?php echo $service['id']; ?>" data-price="<?php echo $service['service_price']; ?>" id="srv_modal_<?php echo $service['id']; ?>" onchange="calculateTotal()">
                                    <label class="form-check-label text-white small" for="srv_modal_<?php echo $service['id']; ?>">
                                        <?php echo htmlspecialchars($service['service_name']); ?> 
                                        <span class="text-gold-light fw-bold">(+₱<?php echo number_format($service['service_price'], 2); ?>/day)</span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-3">
                        <label class="form-label">Preferred Payment Method</label>
                        <select class="form-select" name="payment_method" id="payment_method" required>
                            <option value="cash">Cash Payment Upon Arrival</option>
                            <option value="gcash">GCash E-Wallet</option>
                            <option value="maya">Maya E-Wallet</option>
                            <option value="credit_card">Credit / Debit Card</option>
                            <option value="bank_transfer">Direct Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Estimated Total Calculation Box -->
                    <div class="p-3 rounded d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, rgba(212, 175, 55, 0.15) 0%, rgba(184, 134, 11, 0.1) 100%); border: 1.5px solid var(--primary-gold);">
                        <div>
                            <span class="text-gold-light small text-uppercase fw-bold d-block">Estimated Total</span>
                            <small class="text-muted">Includes nights + selected services</small>
                        </div>
                        <div class="text-end">
                            <span class="fs-4 fw-bold text-gold">₱<span id="total_amount">0.00</span></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        <i class="bi bi-check-circle me-1"></i> Confirm Reservation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let roomPrice = 0;

function bookRoom(id, roomNumber, price, roomType = 'Luxury Suite') {
    document.getElementById('book_room_id').value = id;
    document.getElementById('book_room_number').textContent = roomNumber;
    document.getElementById('book_room_type').textContent = roomType;
    document.getElementById('book_price').textContent = Number(price).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    roomPrice = parseFloat(price) || 0;
    calculateTotal();
    new bootstrap.Modal(document.getElementById('bookingModal')).show();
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
require __DIR__ . '/../views/layouts/guest.php';
?>

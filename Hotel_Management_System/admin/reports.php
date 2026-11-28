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
$roomStats = $roomModel->getStats();
$bookingStats = $bookingModel->getStats();
$revenue = $bookingModel->getRevenue();

$title = 'Audit & Analytics Reports';
ob_start();
?>
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title"><i class="bi bi-file-earmark-bar-graph"></i> Operational & Financial Reports</h1>
        <!-- <p class="dashboard-subtitle">Executive summary of hotel bookings, room yields, and realized revenue.</p> -->
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Print / Export Report
        </button>
    </div>
</div>

<!-- Booking Summary KPIs -->
<div class="card table-card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-graph-up text-gold me-2"></i> Reservation Breakdown</h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="p-3 rounded text-center" style="background: rgba(0, 0, 0, 0.4); border: 1px solid var(--border-color);">
                    <h2 class="text-white fw-bold mb-1"><?php echo $bookingStats['total']; ?></h2>
                    <span class="text-gold-light small text-uppercase fw-bold">Total Reservations</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 rounded text-center" style="background: rgba(0, 0, 0, 0.4); border: 1px solid var(--border-color);">
                    <h2 class="text-gold fw-bold mb-1"><?php echo $bookingStats['confirmed']; ?></h2>
                    <span class="text-gold-light small text-uppercase fw-bold">Confirmed</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 rounded text-center" style="background: rgba(0, 0, 0, 0.4); border: 1px solid var(--border-color);">
                    <h2 class="text-success fw-bold mb-1"><?php echo $bookingStats['checked_in']; ?></h2>
                    <span class="text-gold-light small text-uppercase fw-bold">Checked In</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 rounded text-center" style="background: rgba(0, 0, 0, 0.4); border: 1px solid var(--border-color);">
                    <h2 class="text-info fw-bold mb-1"><?php echo $bookingStats['checked_out']; ?></h2>
                    <span class="text-gold-light small text-uppercase fw-bold">Checked Out</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Room Statistics -->
    <div class="col-lg-6">
        <div class="card table-card h-100">
            <div class="card-header">
                <h5><i class="bi bi-door-open text-gold me-2"></i> Room Inventory Statistics</h5>
            </div>
            <div class="card-body p-4">
                <table class="table">
                    <tbody>
                        <tr>
                            <td class="text-white-50"><i class="bi bi-buildings text-gold me-2"></i>Total Inventory</td>
                            <td class="text-end fw-bold fs-5 text-white"><?php echo $roomStats['total']; ?> Rooms</td>
                        </tr>
                        <tr>
                            <td class="text-white-50"><i class="bi bi-check-circle text-success me-2"></i>Available / Vacant</td>
                            <td class="text-end fw-bold fs-5 text-success"><?php echo $roomStats['available']; ?></td>
                        </tr>
                        <tr>
                            <td class="text-white-50"><i class="bi bi-person-fill-check text-warning me-2"></i>Occupied</td>
                            <td class="text-end fw-bold fs-5 text-warning"><?php echo $roomStats['occupied']; ?></td>
                        </tr>
                        <tr>
                            <td class="text-white-50"><i class="bi bi-tools text-danger me-2"></i>Under Maintenance</td>
                            <td class="text-end fw-bold fs-5 text-danger"><?php echo $roomStats['maintenance']; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Revenue Summary -->
    <div class="col-lg-6">
        <div class="card table-card h-100">
            <div class="card-header">
                <h5><i class="bi bi-cash-coin text-gold me-2"></i> Financial Performance</h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4 text-center">
                <div class="p-4 rounded w-100" style="background: linear-gradient(135deg, rgba(212, 175, 55, 0.12) 0%, rgba(184, 134, 11, 0.05) 100%); border: 1.5px solid var(--primary-gold);">
                    <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; border-radius: 50%; background: var(--gold-gradient); color: #000; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; box-shadow: var(--gold-glow);">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <span class="text-gold-light small text-uppercase fw-bold letter-spacing-1 d-block mb-1">Total Realized Revenue</span>
                    <h1 class="display-5 fw-bold text-gold mb-2">₱<?php echo number_format($revenue, 2); ?></h1>
                    <small class="text-muted"><i class="bi bi-shield-check text-gold me-1"></i>Verified booking transactions</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Reservations -->
<div class="card table-card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-clock-history text-gold me-2"></i> Recent Booking Transactions</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Total Paid</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($bookings, 0, 10) as $booking): ?>
                    <tr>
                        <td><span class="badge bg-dark text-gold font-monospace">#<?php echo $booking['id']; ?></span></td>
                        <td class="text-white fw-semibold">
                            <i class="bi bi-person me-1 text-gold"></i>
                            <?php echo htmlspecialchars($booking['fullname'] ?? 'Walk-in Guest'); ?>
                        </td>
                        <td>
                            <?php if (!empty($booking['room_number'])): ?>
                                <span class="badge bg-primary">Room <?php echo htmlspecialchars($booking['room_number']); ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Unassigned</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-white"><?php echo date('M d, Y', strtotime($booking['check_in'])); ?></td>
                        <td class="text-white"><?php echo date('M d, Y', strtotime($booking['check_out'])); ?></td>
                        <td class="fw-bold text-gold-light">₱<?php echo number_format($booking['total_amount'], 2); ?></td>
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
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/admin.php';
?>

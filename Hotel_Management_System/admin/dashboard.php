<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/User.php';
requireAnyRole(['admin']);

$roomModel = new Room();
$bookingModel = new Booking();
$userModel = new User();

$roomStats = $roomModel->getStats();
$bookingStats = $bookingModel->getStats();
$totalUsers = count($userModel->getAll());
$revenue = $bookingModel->getRevenue();

$title = 'Executive Dashboard';
ob_start();
?>
<!-- Executive Dashboard Header -->
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">
            <i class="bi bi-shield-check"></i> Executive Dashboard
        </h1>
        <!-- <p class="dashboard-subtitle">
            Welcome back, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>. Overview of hotel operations, revenue, and guest metrics.
        </p> -->
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="dashboard-badge-date">
            <i class="bi bi-calendar3"></i> <?php echo date('l, F j, Y'); ?>
        </span>
        <a href="<?php echo BASE_URL; ?>/admin/reports.php" class="btn btn-primary btn-sm">
            <i class="bi bi-file-earmark-bar-graph"></i> View Reports
        </a>
    </div>
</div>

<!-- Key Performance Indicators - Row 1 -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Hotel Rooms</div>
                    <h3 class="stat-value"><?php echo $roomStats['total']; ?></h3>
                    <small class="text-muted"><i class="bi bi-buildings me-1"></i>All room categories</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-door-open"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card accent-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Available for Booking</div>
                    <h3 class="stat-value text-white"><?php echo $roomStats['available']; ?></h3>
                    <small class="text-success"><i class="bi bi-check-circle me-1"></i>Ready for check-in</small>
                </div>
                <div class="stat-icon" style="color: #10B981; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.12);">
                    <i class="bi bi-key"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card accent-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Currently Occupied</div>
                    <h3 class="stat-value text-white"><?php echo $roomStats['occupied']; ?></h3>
                    <small class="text-warning"><i class="bi bi-person-fill me-1"></i>Active in-house guests</small>
                </div>
                <div class="stat-icon" style="color: #F59E0B; border-color: rgba(245, 158, 11, 0.3); background: rgba(245, 158, 11, 0.12);">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card accent-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Total Reservations</div>
                    <h3 class="stat-value text-white"><?php echo $bookingStats['total']; ?></h3>
                    <small class="text-info"><i class="bi bi-graph-up-arrow me-1"></i>Cumulative bookings</small>
                </div>
                <div class="stat-icon" style="color: #0EA5E9; border-color: rgba(14, 165, 233, 0.3); background: rgba(14, 165, 233, 0.12);">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Performance Indicators - Row 2 -->
<div class="row g-4 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Registered Accounts</div>
                    <h3 class="stat-value"><?php echo $totalUsers; ?></h3>
                    <small class="text-muted"><i class="bi bi-people me-1"></i>Admins, staff & guests</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-person-lines-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="stat-card accent-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Pending Approvals</div>
                    <h3 class="stat-value text-white"><?php echo $bookingStats['pending']; ?></h3>
                    <small class="text-danger"><i class="bi bi-hourglass-split me-1"></i>Awaiting confirmation</small>
                </div>
                <div class="stat-icon" style="color: #EF4444; border-color: rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.12);">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-12">
        <div class="stat-card" style="border-color: rgba(212, 175, 55, 0.4) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label text-gold-light">Total Revenue Generated</div>
                    <h3 class="stat-value text-gold" style="font-size: 2.1rem;">₱<?php echo number_format($revenue, 2); ?></h3>
                    <small class="text-gold-light"><i class="bi bi-gem me-1"></i>Gross confirmed earnings</small>
                </div>
                <div class="stat-icon" style="background: var(--gold-gradient); color: #000000; box-shadow: var(--gold-glow);">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Visual Analytics Section -->
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card table-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-pie-chart text-gold me-2"></i> Room Capacity Distribution</h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                <div style="position: relative; width: 100%; max-width: 320px; height: 280px;">
                    <canvas id="roomChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card table-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-bar-chart-line text-gold me-2"></i> Booking Pipeline Status</h5>
            </div>
            <div class="card-body p-4">
                <div style="position: relative; width: 100%; height: 280px;">
                    <canvas id="bookingChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$scripts = '
<script>
    // Room Doughnut Chart
    const roomCtx = document.getElementById("roomChart").getContext("2d");
    new Chart(roomCtx, {
        type: "doughnut",
        data: {
            labels: ["Available", "Occupied", "Maintenance"],
            datasets: [{
                data: [' . (int)$roomStats['available'] . ', ' . (int)$roomStats['occupied'] . ', ' . (int)$roomStats['maintenance'] . '],
                backgroundColor: ["#10B981", "#D4AF37", "#EF4444"],
                borderColor: "#1E1E1E",
                borderWidth: 3,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        color: "#E2E8F0",
                        padding: 16,
                        font: {
                            family: "\'Plus Jakarta Sans\', sans-serif",
                            size: 12,
                            weight: "600"
                        }
                    }
                },
                tooltip: {
                    backgroundColor: "#0A0A0A",
                    titleColor: "#F5D76E",
                    bodyColor: "#FFFFFF",
                    borderColor: "#3A3A3A",
                    borderWidth: 1,
                    padding: 10
                }
            },
            cutout: "70%"
        }
    });

    // Booking Pipeline Bar Chart
    const bookingCtx = document.getElementById("bookingChart").getContext("2d");
    new Chart(bookingCtx, {
        type: "bar",
        data: {
            labels: ["Pending", "Confirmed", "Checked In", "Checked Out", "Cancelled"],
            datasets: [{
                label: "Reservations",
                data: [' . (int)$bookingStats['pending'] . ', ' . (int)$bookingStats['confirmed'] . ', ' . (int)$bookingStats['checked_in'] . ', ' . (int)$bookingStats['checked_out'] . ', ' . (int)$bookingStats['cancelled'] . '],
                backgroundColor: [
                    "#F5D76E",
                    "#D4AF37",
                    "#10B981",
                    "#0EA5E9",
                    "#EF4444"
                ],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: "#0A0A0A",
                    titleColor: "#F5D76E",
                    bodyColor: "#FFFFFF",
                    borderColor: "#3A3A3A",
                    borderWidth: 1,
                    padding: 10
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: "#CCCCCC",
                        font: {
                            family: "\'Plus Jakarta Sans\', sans-serif",
                            size: 11,
                            weight: "500"
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: "rgba(255, 255, 255, 0.06)"
                    },
                    ticks: {
                        color: "#9E9E9E",
                        stepSize: 1,
                        font: {
                            family: "\'Plus Jakarta Sans\', sans-serif"
                        }
                    }
                }
            }
        }
    });
</script>
';
require __DIR__ . '/../views/layouts/admin.php';
?>

<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/config.php';
require_once 'models/User.php';
requireLogin();

$userModel = new User();
$user = $userModel->getById($_SESSION['user_id']);

$layout = hasRole('admin') ? 'admin' : (hasRole('receptionist') ? 'receptionist' : 'guest');
$title = 'My Profile';
ob_start();
?>
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title"><i class="bi bi-person-circle"></i> Account Settings & Profile</h1>
        <!-- <p class="dashboard-subtitle">Manage your personal credentials, contact email, and security settings.</p> -->
    </div>
</div>

<div class="row g-4">
    <!-- Profile Information -->
    <div class="col-lg-6 mb-3">
        <div class="card table-card h-100">
            <div class="card-header">
                <h5><i class="bi bi-person-badge text-gold me-2"></i> Profile Information</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?php echo BASE_URL; ?>/controllers/UserController.php?action=update_profile" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="<?php echo ucfirst($user['role']); ?>" disabled>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Member Since</label>
                        <input type="text" class="form-control" value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" disabled>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary w-100">
                        <i class="bi bi-check2-circle"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-lg-6 mb-3">
        <div class="card table-card h-100">
            <div class="card-header">
                <h5><i class="bi bi-shield-lock text-gold me-2"></i> Security & Password</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?php echo BASE_URL; ?>/controllers/UserController.php?action=change_password" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="current_password" name="current_password" required style="border-right: none;">
                            <button class="btn btn-secondary eye-toggle" type="button" onclick="togglePassword('current_password', this)" style="border-left: none; border-radius: 0 12px 12px 0;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" required style="border-right: none;">
                            <button class="btn btn-secondary eye-toggle" type="button" onclick="togglePassword('new_password', this)" style="border-left: none; border-radius: 0 12px 12px 0;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required style="border-right: none;">
                            <button class="btn btn-secondary eye-toggle" type="button" onclick="togglePassword('confirm_password', this)" style="border-left: none; border-radius: 0 12px 12px 0;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-outline-primary w-100">
                        <i class="bi bi-key-fill"></i> Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$scripts = '
<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector("i");
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>
';
require __DIR__ . "/views/layouts/{$layout}.php";
?>

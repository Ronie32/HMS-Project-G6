<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Service.php';
requireAnyRole(['admin']);

$serviceModel = new Service();
$services = $serviceModel->getAll();

$title = 'Manage Services';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cone-striped"></i> Manage Services</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
        <i class="bi bi-plus"></i> Add Service
    </button>
</div>

<div class="card table-card">
    <div class="card-body">
        <table class="table datatable">
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                    <td>₱<?php echo number_format($service['service_price'], 2); ?></td>
                    <td>
                        <button class="btn btn-sm btn-info" onclick="editService(<?php echo $service['id']; ?>, '<?php echo $service['service_name']; ?>', <?php echo $service['service_price']; ?>)">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="<?php echo BASE_URL; ?>/controllers/ServiceController.php?action=delete&id=<?php echo $service['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/controllers/ServiceController.php?action=create" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Service Name</label>
                        <input type="text" class="form-control" name="service_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service Price</label>
                        <input type="number" class="form-control" name="service_price" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Service Modal -->
<div class="modal fade" id="editServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/controllers/ServiceController.php?action=update" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Service Name</label>
                        <input type="text" class="form-control" name="service_name" id="edit_service_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service Price</label>
                        <input type="number" class="form-control" name="service_price" id="edit_service_price" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editService(id, serviceName, servicePrice) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_service_name').value = serviceName;
    document.getElementById('edit_service_price').value = servicePrice;
    new bootstrap.Modal(document.getElementById('editServiceModal')).show();
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/admin.php';
?>

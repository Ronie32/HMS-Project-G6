<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/RoomType.php';
requireAnyRole(['admin']);

$roomModel = new Room();
$roomTypeModel = new RoomType();

$rooms = $roomModel->getAll();
$roomTypes = $roomTypeModel->getAll();

$title = 'Manage Rooms';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-door-open"></i> Manage Rooms</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
        <i class="bi bi-plus"></i> Add Room
    </button>
</div>

<div class="card table-card">
    <div class="card-body">
        <table class="table datatable">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Type</th>
                    <th>Beds</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                    <td><?php echo htmlspecialchars($room['room_type_name'] ?? 'N/A'); ?></td>
                    <td><?php echo $room['beds']; ?></td>
                    <td>₱<?php echo number_format($room['price'], 2); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $room['status'] == 'available' ? 'success' : ($room['status'] == 'occupied' ? 'warning' : 'danger'); ?>">
                            <?php echo ucfirst($room['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($room['image']): ?>
                            <?php 
                            $img_src = (strpos($room['image'], 'http://') === 0 || strpos($room['image'], 'https://') === 0) 
                                ? $room['image'] 
                                : BASE_URL . '/uploads/' . $room['image']; 
                            ?>
                            <img src="<?php echo $img_src; ?>" alt="Room" width="50" height="50" class="rounded">
                        <?php else: ?>
                            <span class="text-muted">No image</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info" onclick="editRoom(<?php echo $room['id']; ?>, '<?php echo $room['room_number']; ?>', <?php echo $room['room_type_id']; ?>, <?php echo $room['beds']; ?>, <?php echo $room['price']; ?>, '<?php echo htmlspecialchars($room['image'] ?? ''); ?>', '<?php echo $room['status']; ?>')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="<?php echo BASE_URL; ?>/controllers/RoomController.php?action=delete&id=<?php echo $room['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/controllers/RoomController.php?action=create" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Room Number</label>
                        <input type="text" class="form-control" name="room_number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room Type</label>
                        <select class="form-select" name="room_type_id" required>
                            <?php foreach ($roomTypes as $type): ?>
                                <option value="<?php echo $type['id']; ?>"><?php echo htmlspecialchars($type['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Number of Beds</label>
                        <input type="number" class="form-control" name="beds" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price per Night</label>
                        <input type="number" class="form-control" name="price" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room Image File</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <div class="form-text">Choose a local file from your device.</div>
                    </div>
                    <div class="mb-3 text-center">
                        <span class="text-muted small">-- OR --</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Online Image URL</label>
                        <input type="url" class="form-control" name="online_image_url" placeholder="https://images.unsplash.com/photo-...">
                        <div class="form-text">Or paste a direct URL link from online.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Room Modal -->
<div class="modal fade" id="editRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/controllers/RoomController.php?action=update" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Room Number</label>
                        <input type="text" class="form-control" name="room_number" id="edit_room_number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room Type</label>
                        <select class="form-select" name="room_type_id" id="edit_room_type_id" required>
                            <?php foreach ($roomTypes as $type): ?>
                                <option value="<?php echo $type['id']; ?>"><?php echo htmlspecialchars($type['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Number of Beds</label>
                        <input type="number" class="form-control" name="beds" id="edit_beds" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price per Night</label>
                        <input type="number" class="form-control" name="price" id="edit_price" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="edit_status">
                            <option value="available">Available</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                        <div class="form-text">Set to Maintenance to make this room unavailable for booking.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room Image File</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <div class="form-text">Choose a local file from your device to replace it.</div>
                    </div>
                    <div class="mb-3 text-center">
                        <span class="text-muted small">-- OR --</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Online Image URL</label>
                        <input type="url" class="form-control" name="online_image_url" id="edit_online_image_url" placeholder="https://images.unsplash.com/photo-...">
                        <div class="form-text">Or paste a direct online image URL.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editRoom(id, roomNumber, roomTypeId, beds, price, imageUrl = '', status = 'available') {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_room_number').value = roomNumber;
    document.getElementById('edit_room_type_id').value = roomTypeId;
    document.getElementById('edit_beds').value = beds;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_status').value = status;
    
    const onlineInput = document.getElementById('edit_online_image_url');
    if (imageUrl.startsWith('http://') || imageUrl.startsWith('https://')) {
        onlineInput.value = imageUrl;
    } else {
        onlineInput.value = '';
    }
    
    new bootstrap.Modal(document.getElementById('editRoomModal')).show();
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../views/layouts/admin.php';
?>

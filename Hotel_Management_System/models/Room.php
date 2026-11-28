<?php
require_once __DIR__ . '/../config/database.php';

class Room {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function create($room_number, $room_type_id, $beds, $price, $image = null) {
        $sql = "INSERT INTO rooms (room_number, room_type_id, beds, price, image) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$room_number, $room_type_id, $beds, $price, $image]);
    }

    public function getAll() {
        $sql = "SELECT r.*, rt.name as room_type_name FROM rooms r LEFT JOIN room_types rt ON r.room_type_id = rt.id ORDER BY r.room_number";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT r.*, rt.name as room_type_name FROM rooms r LEFT JOIN room_types rt ON r.room_type_id = rt.id WHERE r.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAvailable($check_in = null, $check_out = null) {
        if ($check_in && $check_out) {
            $sql = "SELECT r.*, rt.name as room_type_name FROM rooms r 
                    LEFT JOIN room_types rt ON r.room_type_id = rt.id 
                    WHERE r.status = 'available' 
                    AND r.id NOT IN (
                        SELECT room_id FROM bookings 
                        WHERE booking_status IN ('confirmed', 'checked_in')
                        AND ((check_in <= ? AND check_out >= ?) 
                        OR (check_in <= ? AND check_out >= ?)
                        OR (check_in >= ? AND check_out <= ?))
                    )
                    ORDER BY r.room_number";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$check_in, $check_in, $check_out, $check_out, $check_in, $check_out]);
        } else {
            $sql = "SELECT r.*, rt.name as room_type_name FROM rooms r LEFT JOIN room_types rt ON r.room_type_id = rt.id WHERE r.status = 'available' ORDER BY r.room_number";
            $stmt = $this->pdo->query($sql);
        }
        return $stmt->fetchAll();
    }

    public function update($id, $room_number, $room_type_id, $beds, $price, $image = null) {
        if ($image) {
            $sql = "UPDATE rooms SET room_number = ?, room_type_id = ?, beds = ?, price = ?, image = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$room_number, $room_type_id, $beds, $price, $image, $id]);
        } else {
            $sql = "UPDATE rooms SET room_number = ?, room_type_id = ?, beds = ?, price = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$room_number, $room_type_id, $beds, $price, $id]);
        }
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE rooms SET status = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$status, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM rooms WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function roomNumberExists($room_number, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT id FROM rooms WHERE room_number = ? AND id != ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$room_number, $exclude_id]);
        } else {
            $sql = "SELECT id FROM rooms WHERE room_number = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$room_number]);
        }
        return $stmt->fetch() !== false;
    }

    public function getStats() {
        $stats = [];
        $stats['total'] = $this->pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
        $stats['available'] = $this->pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'available'")->fetchColumn();
        $stats['occupied'] = $this->pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'occupied'")->fetchColumn();
        $stats['maintenance'] = $this->pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'maintenance'")->fetchColumn();
        return $stats;
    }
}
?>

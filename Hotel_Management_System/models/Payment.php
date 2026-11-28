<?php
require_once __DIR__ . '/../config/database.php';

class Payment {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function create($booking_id, $amount, $payment_method) {
        $sql = "INSERT INTO payments (booking_id, amount, payment_method, payment_status) VALUES (?, ?, ?, 'paid')";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$booking_id, $amount, $payment_method]);
    }

    public function getByBookingId($booking_id) {
        $sql = "SELECT * FROM payments WHERE booking_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$booking_id]);
        return $stmt->fetchAll();
    }

    public function getAll() {
        $sql = "SELECT p.*, b.id as booking_id, u.fullname, r.room_number 
                FROM payments p 
                LEFT JOIN bookings b ON p.booking_id = b.id 
                LEFT JOIN users u ON b.user_id = u.id 
                LEFT JOIN rooms r ON b.room_id = r.id 
                ORDER BY p.payment_date DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE payments SET payment_status = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$status, $id]);
    }
}
?>

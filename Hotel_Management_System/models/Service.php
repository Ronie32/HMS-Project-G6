<?php
require_once __DIR__ . '/../config/database.php';

class Service {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function create($service_name, $service_price) {
        $sql = "INSERT INTO services (service_name, service_price) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$service_name, $service_price]);
    }

    public function getAll() {
        $sql = "SELECT * FROM services ORDER BY service_name";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT * FROM services WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByIds($ids) {
        if (empty($ids)) return [];
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $sql = "SELECT * FROM services WHERE id IN ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    public function update($id, $service_name, $service_price) {
        $sql = "UPDATE services SET service_name = ?, service_price = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$service_name, $service_price, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM services WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>

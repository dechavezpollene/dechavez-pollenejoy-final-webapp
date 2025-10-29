<?php
require_once '../../includes/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id   = $_POST['service_id'] ?? '';
    $service_name = $_POST['service_name'] ?? '';
    $description  = $_POST['description'] ?? '';
    $price        = $_POST['price'] ?? '';

    if (empty($service_id) || empty($service_name) || empty($price)) {
        echo json_encode(['message' => 'Please fill in all required fields.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("UPDATE services SET service_name = ?, description = ?, price = ? WHERE service_id = ?");
        $stmt->execute([$service_name, $description, $price, $service_id]);
        echo json_encode(['message' => 'Service updated successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
    }
}
?>

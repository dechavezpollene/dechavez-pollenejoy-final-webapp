<?php
require_once '../../includes/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_name = $_POST['service_name'] ?? '';
    $description  = $_POST['description'] ?? '';
    $price        = $_POST['price'] ?? '';

    if (empty($service_name) || empty($price)) {
        echo json_encode(['message' => 'Please fill in all required fields.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO services (service_name, description, price) VALUES (?, ?, ?)");
        $stmt->execute([$service_name, $description, $price]);
        echo json_encode(['message' => 'Service added successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
    }
}
?>

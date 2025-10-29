<?php
require_once '../../includes/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $_POST['service_id'] ?? '';

    if (empty($service_id)) {
        echo json_encode(['message' => 'Missing service ID.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("DELETE FROM services WHERE service_id = ?");
        $stmt->execute([$service_id]);
        echo json_encode(['message' => 'Service deleted successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
    }
}
?>

<?php
require_once '../../includes/dbconn.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

if (empty($_POST['appointment_id'])) {
    echo json_encode(['error' => 'Appointment ID is required']);
    exit;
}

try {
    $appointment_id = $_POST['appointment_id'];

    $stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_id = :id");
    $stmt->execute([':id' => $appointment_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['message' => 'Appointment and related payment deleted successfully!']);
    } else {
        echo json_encode(['error' => 'Appointment not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

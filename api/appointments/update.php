<?php
require_once '../../includes/dbconn.php';

try {
    if (!isset($_POST['appointment_id'])) {
        echo json_encode(['error' => 'Missing appointment_id']);
        exit;
    }
    $stmt = $conn->prepare("
        UPDATE appointments SET
            service_id = COALESCE(:service_id, service_id),
            appointment_date = COALESCE(:appointment_date, appointment_date),
            appointment_time = COALESCE(:appointment_time, appointment_time),
            status = COALESCE(:status, status),
            remarks = COALESCE(:remarks, remarks),
            payment_id = COALESCE(:payment_id, payment_id)
        WHERE appointment_id = :appointment_id
    ");

    // Execute the update
    $stmt->execute([
        ':appointment_id' => $_POST['appointment_id'],
        ':service_id' => $_POST['service_id'] ?? null,
        ':appointment_date' => $_POST['appointment_date'] ?? null,
        ':appointment_time' => $_POST['appointment_time'] ?? null,
        ':status' => $_POST['status'] ?? null,
        ':remarks' => $_POST['remarks'] ?? null,
        ':payment_id' => $_POST['payment_id'] ?? null
    ]);

    echo json_encode(['message' => 'Appointment updated successfully!']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

<?php
require_once '../../includes/dbconn.php';

try {
    if (empty($_POST['appointment_id']) || empty($_POST['amount']) || empty($_POST['payment_status'])) {
        throw new Exception("All fields are required.");
    }

    $appointment_id = $_POST['appointment_id'];
    $amount = $_POST['amount'];
    $payment_status = $_POST['payment_status'];
    $staff_id = $_POST['staff_id'] ?? null;

    // 1 Insert into payments table
    $stmt = $conn->prepare("
        INSERT INTO payments (appointment_id, amount, payment_status, payment_date, recorded_by)
        VALUES (:appointment_id, :amount, :payment_status, NOW(), :recorded_by)
    ");
    $stmt->execute([
        ':appointment_id' => $appointment_id,
        ':amount' => $amount,
        ':payment_status' => $payment_status,
        ':recorded_by' => $staff_id
    ]);

    $payment_id = $conn->lastInsertId();

    // Update the linked appointment record with payment_id
    $update = $conn->prepare("
        UPDATE appointments
        SET payment_id = :payment_id
        WHERE appointment_id = :appointment_id
    ");
    $update->execute([
        ':payment_id' => $payment_id,
        ':appointment_id' => $appointment_id
    ]);

    echo json_encode(['message' => 'Payment recorded successfully!']);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

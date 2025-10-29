<?php
require_once '../../includes/dbconn.php';

try {
    // Insert appointment
    $stmt = $conn->prepare("
        INSERT INTO appointments (pet_id, service_id, staff_id, appointment_date, appointment_time, status)
        VALUES (:pet_id, :service_id, :staff_id, :appointment_date, :appointment_time, 'Pending')
    ");
    $stmt->execute([
        ':pet_id' => $_POST['pet_id'],
        ':service_id' => $_POST['service_id'],
        ':staff_id' => $_POST['staff_id'],
        ':appointment_date' => $_POST['appointment_date'],
        ':appointment_time' => $_POST['appointment_time']
    ]);
    $appointment_id = $conn->lastInsertId();

    //  Get service price
    $price_stmt = $conn->prepare("SELECT price FROM services WHERE service_id = :sid");
    $price_stmt->execute([':sid' => $_POST['service_id']]);
    $price = $price_stmt->fetchColumn() ?? 0;

    // Insert an unpaid payment automatically
    $pay_stmt = $conn->prepare("
        INSERT INTO payments (appointment_id, amount, payment_status, payment_date)
        VALUES (:appointment_id, :amount, 'Unpaid', NOW())
    ");
    $pay_stmt->execute([
        ':appointment_id' => $appointment_id,
        ':amount' => $price
    ]);

    echo json_encode(['message' => 'Appointment and payment record created successfully!']);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

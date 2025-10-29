<?php
require_once '../../includes/dbconn.php';

header("Content-Type: application/json; charset=UTF-8");

try {
    $stmt = $conn->prepare("
        SELECT 
            p.payment_id,
            p.appointment_id,
            CONCAT(u.first_name, ' ', u.last_name) AS customer_name,
            s.service_name,
            p.amount,
            p.payment_status,
            p.payment_date
        FROM payments p
        JOIN appointments a ON p.appointment_id = a.appointment_id
        JOIN pets pet ON a.pet_id = pet.pet_id
        JOIN users u ON pet.owner_id = u.user_id
        JOIN services s ON a.service_id = s.service_id
        ORDER BY payment_id ASC
    ");

    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($data ?: []);
} 
catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

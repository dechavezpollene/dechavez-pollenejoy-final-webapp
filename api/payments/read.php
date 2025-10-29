<?php
require_once '../../includes/dbconn.php';

$stmt = $conn->prepare("
  SELECT p.payment_id, p.appointment_id, p.amount, p.payment_status, p.payment_date,
         s.service_name, 
         CONCAT(u.first_name, ' ', u.last_name) AS customer_name
  FROM payments p
  JOIN appointments a ON p.appointment_id = a.appointment_id
  JOIN pets pet ON a.pet_id = pet.pet_id
  JOIN users u ON pet.owner_id = u.user_id
  JOIN services s ON a.service_id = s.service_id
  ORDER BY p.payment_id ASC
");
$stmt->execute();
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>

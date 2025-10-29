<?php
require_once '../../includes/dbconn.php';

//  Total Users (excluding admin)
$users = $conn->query("SELECT COUNT(*) FROM users WHERE role != 'Admin'")->fetchColumn();

// Total Pets
$pets = $conn->query("SELECT COUNT(*) FROM pets")->fetchColumn();

//  Total Appointments
$appointments = $conn->query("SELECT COUNT(*) FROM appointments")->fetchColumn();

//  Total Revenue (only paid payments)
$revenue = $conn->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payment_status = 'Paid'")->fetchColumn();

echo json_encode([
  "users" => (int)$users,
  "pets" => (int)$pets,
  "appointments" => (int)$appointments,
  "revenue" => (float)$revenue
]);
?>

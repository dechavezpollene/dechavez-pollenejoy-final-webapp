<?php
require_once '../../includes/dbconn.php';

$payment_id = $_POST['payment_id'];
$status = $_POST['payment_status'];

if($status == "Paid"){
    $stmt = $conn->prepare("UPDATE payments SET payment_status=?, payment_date=NOW() WHERE payment_id=?");
} else {
    $stmt = $conn->prepare("UPDATE payments SET payment_status=?, payment_date=NULL WHERE payment_id=?");
}
$stmt->execute([$status, $payment_id]);
$get = $conn->prepare("SELECT payment_status, COALESCE(payment_date, '-') AS payment_date FROM payments WHERE payment_id=?");
$get->execute([$payment_id]);
$row = $get->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "payment_id" => $payment_id,
    "new_status" => $row['payment_status'],
    "new_date" => $row['payment_date']
]);

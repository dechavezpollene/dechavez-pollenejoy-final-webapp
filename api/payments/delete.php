<?php
require_once '../../includes/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM payments WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(["status" => "success", "message" => "Payment record deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Payment ID is required."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}

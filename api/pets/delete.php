<?php
require_once '../../includes/dbconn.php';

try {
    $stmt = $conn->prepare("DELETE FROM pets WHERE pet_id = :pet_id");
    $stmt->bindParam(':pet_id', $_POST['pet_id']);
    $stmt->execute();

    echo json_encode(['message' => 'Pet deleted successfully!']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

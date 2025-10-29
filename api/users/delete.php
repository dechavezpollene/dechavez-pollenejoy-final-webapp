<?php
require_once '../../includes/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['user_id'])) {
        echo json_encode(['error' => 'User ID is required.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $_POST['user_id']]);
        echo json_encode(['message' => '✅ User deleted successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>

<?php
require_once '../../includes/dbconn.php';

try {
    $stmt = $conn->prepare("
        SELECT 
            user_id,
            username,
            first_name,
            middle_name,
            last_name,
            email,
            contact_number,
            house_no,
            street,
            barangay,
            city,
            province,
            role,
            status,
            created_at
        FROM users
        ORDER BY user_id ASC
    ");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

<?php
require_once '../../includes/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("
            UPDATE users SET
                first_name = :first_name,
                middle_name = :middle_name,
                last_name = :last_name,
                email = :email,
                contact_number = :contact_number,
                house_no = :house_no,
                street = :street,
                barangay = :barangay,
                city = :city,
                province = :province,
                role = :role
            WHERE user_id = :user_id
        ");

        $stmt->execute([
            ':first_name' => $_POST['first_name'],
            ':middle_name' => $_POST['middle_name'] ?? null,
            ':last_name' => $_POST['last_name'],
            ':email' => $_POST['email'],
            ':contact_number' => $_POST['contact_number'] ?? null,
            ':house_no' => $_POST['house_no'] ?? null,
            ':street' => $_POST['street'] ?? null,
            ':barangay' => $_POST['barangay'] ?? null,
            ':city' => $_POST['city'] ?? null,
            ':province' => $_POST['province'] ?? null,
            ':role' => $_POST['role'],
            ':user_id' => $_POST['user_id']
        ]);

        echo json_encode(['message' => '✅ User updated successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>

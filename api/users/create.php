<?php
require_once '../../includes/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("
            INSERT INTO users 
            (username, password, first_name, middle_name, last_name, email, contact_number, house_no, street, barangay, city, province, role, status) 
            VALUES 
            (:username, :password, :first_name, :middle_name, :last_name, :email, :contact_number, :house_no, :street, :barangay, :city, :province, :role, 'Active')
        ");

        $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt->execute([
            ':username' => $_POST['email'],
            ':password' => $hashed,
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
            ':role' => $_POST['role']
        ]);

        echo json_encode(['message' => '✅ User added successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>

<?php
require_once '../../includes/dbconn.php';
session_start();

try {
    $data = $_POST;
    $owner_id = $data['owner_id'];
    $stmt = $conn->prepare("
        INSERT INTO pets (owner_id, pet_name, species, breed, age, gender, notes, date_added)
        VALUES (:owner_id, :pet_name, :species, :breed, :age, :gender, :notes, NOW())
    ");
    $stmt->execute([
        ':owner_id' => $owner_id,
        ':pet_name' => $data['pet_name'],
        ':species' => $data['species'],
        ':breed' => $data['breed'],
        ':age' => $data['age'],
        ':gender' => $data['gender'],
        ':notes' => $data['notes']
    ]);

    echo json_encode(['message' => 'Pet added successfully!']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

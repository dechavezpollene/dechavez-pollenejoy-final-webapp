<?php
require_once '../../includes/dbconn.php';

try {
    $stmt = $conn->prepare("
        UPDATE pets 
        SET 
            owner_id = :owner_id,
            pet_name = :pet_name, 
            species = :species, 
            breed = :breed, 
            age = :age, 
            gender = :gender, 
            notes = :notes
        WHERE pet_id = :pet_id
    ");

    $stmt->execute([
        ':owner_id' => $_POST['owner_id'],
        ':pet_id' => $_POST['pet_id'],
        ':pet_name' => $_POST['pet_name'],
        ':species' => $_POST['species'],
        ':breed' => $_POST['breed'],
        ':age' => $_POST['age'],
        ':gender' => $_POST['gender'],
        ':notes' => $_POST['notes']
    ]);

    echo json_encode(['message' => 'Pet updated successfully!']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

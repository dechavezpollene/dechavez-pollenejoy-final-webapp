<?php
require_once '../../includes/dbconn.php';

try {
    $stmt = $conn->query("
        SELECT 
            p.pet_id,
            p.owner_id,  
            p.pet_name,
            p.species,
            p.breed,
            p.age,
            p.gender,
            p.notes,
            CONCAT(u.first_name, ' ', IFNULL(u.middle_name, ''), ' ', u.last_name) AS owner_name
        FROM pets p
        INNER JOIN users u ON p.owner_id = u.user_id
        ORDER BY p.pet_id ASC
    ");

    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($pets);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

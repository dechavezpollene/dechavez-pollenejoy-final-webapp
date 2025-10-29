<?php
require_once '../../includes/dbconn.php';

try {
    $stmt = $conn->prepare("
        SELECT 
            a.appointment_id,
            a.pet_id,
            a.service_id,
            a.staff_id,
            a.appointment_date,
            a.appointment_time,
            a.status,
            p.pet_name,
            CONCAT(u.first_name, ' ', COALESCE(u.middle_name, ''), ' ', u.last_name) AS owner_name,
            CONCAT(st.first_name, ' ', COALESCE(st.middle_name, ''), ' ', st.last_name) AS staff_name,
            s.service_name
        FROM appointments a
        INNER JOIN pets p ON a.pet_id = p.pet_id
        INNER JOIN users u ON p.owner_id = u.user_id
        INNER JOIN services s ON a.service_id = s.service_id
        LEFT JOIN users st ON a.staff_id = st.user_id
        ORDER BY pet_id ASC
    ");
    $stmt->execute();

    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($appointments);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

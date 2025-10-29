<?php
require_once '../../includes/dbconn.php';

try {
    $stmt = $conn->query("SELECT * FROM services ORDER BY service_id ASC");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($services);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

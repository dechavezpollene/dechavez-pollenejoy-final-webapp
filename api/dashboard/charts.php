<?php
require_once '../../includes/dbconn.php';

// Monthly appointments (past 6 months)
$appointmentsQuery = $conn->query("
    SELECT DATE_FORMAT(appointment_date, '%b %Y') AS month, COUNT(*) AS total
    FROM appointments
    WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY appointment_date ASC
");
$appointmentMonths = [];
$appointmentCounts = [];
foreach ($appointmentsQuery as $row) {
    $appointmentMonths[] = $row['month'];
    $appointmentCounts[] = (int)$row['total'];
}

//  Service popularity (top 5)
$serviceQuery = $conn->query("
    SELECT s.service_name, COUNT(a.appointment_id) AS total
    FROM services s
    LEFT JOIN appointments a ON s.service_id = a.service_id
    GROUP BY s.service_name
    ORDER BY total DESC
    LIMIT 5
");
$serviceNames = [];
$serviceCounts = [];
foreach ($serviceQuery as $row) {
    $serviceNames[] = $row['service_name'];
    $serviceCounts[] = (int)$row['total'];
}

// Monthly revenue (past 6 months)
$revenueQuery = $conn->query("
    SELECT DATE_FORMAT(payment_date, '%b %Y') AS month, COALESCE(SUM(amount), 0) AS total
    FROM payments
    WHERE payment_status = 'Paid' AND payment_date IS NOT NULL
      AND payment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY payment_date ASC
");
$revenueMonths = [];
$revenueValues = [];
foreach ($revenueQuery as $row) {
    $revenueMonths[] = $row['month'];
    $revenueValues[] = (float)$row['total'];
}

echo json_encode([
    "appointmentMonths" => $appointmentMonths,
    "appointmentCounts" => $appointmentCounts,
    "serviceNames" => $serviceNames,
    "serviceCounts" => $serviceCounts,
    "revenueMonths" => $revenueMonths,
    "revenueValues" => $revenueValues
]);
?>

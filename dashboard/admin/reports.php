<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['Admin']);

// Customers registered this month
$customers = $conn->query("
    SELECT user_id, first_name, last_name, email, contact_number, created_at
    FROM users WHERE role = 'Customer' 
      AND MONTH(created_at) = MONTH(CURRENT_DATE())
      AND YEAR(created_at) = YEAR(CURRENT_DATE())
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

//  Appointments this month
$appointments = $conn->query("
    SELECT a.appointment_id, CONCAT(u.first_name, ' ', u.last_name) AS customer, 
           p.pet_name, s.service_name, a.appointment_date, a.status
    FROM appointments a
    JOIN pets p ON a.pet_id = p.pet_id
    JOIN users u ON p.owner_id = u.user_id
    JOIN services s ON a.service_id = s.service_id
    WHERE MONTH(a.appointment_date) = MONTH(CURRENT_DATE())
      AND YEAR(a.appointment_date) = YEAR(CURRENT_DATE())
    ORDER BY a.appointment_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Payments this month
$payments = $conn->query("
    SELECT pay.payment_id, CONCAT(u.first_name, ' ', u.last_name) AS customer, 
           pay.amount, pay.payment_status, pay.payment_date
    FROM payments pay
    JOIN appointments a ON pay.appointment_id = a.appointment_id
    JOIN pets p ON a.pet_id = p.pet_id
    JOIN users u ON p.owner_id = u.user_id
    WHERE MONTH(pay.payment_date) = MONTH(CURRENT_DATE())
      AND YEAR(pay.payment_date) = YEAR(CURRENT_DATE())
    ORDER BY pay.payment_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

//  Top services
$topServices = $conn->query("
    SELECT s.service_name, COUNT(a.appointment_id) AS total_used
    FROM services s
    LEFT JOIN appointments a ON s.service_id = a.service_id
    GROUP BY s.service_id
    ORDER BY total_used DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fff7fa; font-family: 'Poppins', sans-serif; }
    .table thead { background-color: #ff4d88; color: white; }
  </style>
</head>
<body>
  <?php include '../../includes/sidebar_admin.php'; ?>
  <?php include '../../includes/header.php'; ?>

  <div class="container mt-4" style="margin-left:260px;">
    <div class="text-center mb-4">
      <h3 class="fw-bold text-pink">📊 Monthly Reports</h3>
      <p class="text-muted">Summary of system data for <?= date('F Y') ?>.</p>
    </div>

    <div class="row text-center mb-4">
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <h5>👤 Customers</h5>
          <h3><?= count($customers) ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <h5>📅 Appointments</h5>
          <h3><?= count($appointments) ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <h5>💰 Payments</h5>
          <h3><?= count($payments) ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <h5>🏆 Top Services</h5>
          <h3><?= count($topServices) ?></h3>
        </div>
      </div>
    </div>

    <!-- Customers -->
    <div class="card mb-4">
      <div class="card-header fw-bold bg-light">👤 Customers Registered This Month</div>
      <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
          <thead>
            <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Contact</th><th>Registered</th></tr>
          </thead>
          <tbody>
            <?php if ($customers): foreach ($customers as $c): ?>
              <tr>
                <td><?= $c['user_id'] ?></td>
                <td><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['contact_number']) ?></td>
                <td><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="5">No customers registered this month.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Appointments -->
    <div class="card mb-4">
      <div class="card-header fw-bold bg-light">📅 Appointments This Month</div>
      <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
          <thead>
            <tr><th>ID</th><th>Customer</th><th>Pet</th><th>Service</th><th>Date</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php if ($appointments): foreach ($appointments as $a): ?>
              <tr>
                <td><?= $a['appointment_id'] ?></td>
                <td><?= htmlspecialchars($a['customer']) ?></td>
                <td><?= htmlspecialchars($a['pet_name']) ?></td>
                <td><?= htmlspecialchars($a['service_name']) ?></td>
                <td><?= date('M d, Y', strtotime($a['appointment_date'])) ?></td>
                <td><?= htmlspecialchars($a['status']) ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="6">No appointments this month.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Payments -->
    <div class="card mb-4">
      <div class="card-header fw-bold bg-light">💸 Payments This Month</div>
      <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
          <thead>
            <tr><th>ID</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th></tr>
          </thead>
          <tbody>
            <?php if ($payments): foreach ($payments as $p): ?>
              <tr>
                <td><?= $p['payment_id'] ?></td>
                <td><?= htmlspecialchars($p['customer']) ?></td>
                <td>₱<?= number_format($p['amount'], 2) ?></td>
                <td><?= htmlspecialchars($p['payment_status']) ?></td>
                <td><?= $p['payment_date'] ? date('M d, Y', strtotime($p['payment_date'])) : '-' ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="5">No payments recorded this month.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Top Services -->
    <div class="card mb-4">
      <div class="card-header fw-bold bg-light">🏆 Top 5 Most Availed Services</div>
      <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
          <thead>
            <tr><th>Service Name</th><th>Total Appointments</th></tr>
          </thead>
          <tbody>
            <?php if ($topServices): foreach ($topServices as $s): ?>
              <tr>
                <td><?= htmlspecialchars($s['service_name']) ?></td>
                <td><?= htmlspecialchars($s['total_used']) ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="2">No services recorded yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</body>
</html>

<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['staff']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Staff Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body{font-family:Poppins;background:#fff7fa} .container{margin-left:260px;padding:20px;} .card h5{color:#ff4d88;} </style>
</head>
<body>
<?php include '../../includes/sidebar_staff.php'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
  <h3 class="mb-3">📊 Staff Dashboard</h3>

  <div class="row g-3">
    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Today's Appointments</h5>
        <?php
          $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date)=CURDATE() AND staff_id = ?");
          $stmt->execute([$_SESSION['user_id']]);
          $count = $stmt->fetchColumn();
        ?>
        <h2><?= $count ?></h2>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Pending Appointments</h5>
        <?php
          $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE status = 'Pending' AND staff_id = ?");
          $stmt->execute([$_SESSION['user_id']]);
          $count = $stmt->fetchColumn();
        ?>
        <h2><?= $count ?></h2>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Completed</h5>
        <?php
          $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE status = 'Completed' AND staff_id = ?");
          $stmt->execute([$_SESSION['user_id']]);
          $count = $stmt->fetchColumn();
        ?>
        <h2><?= $count ?></h2>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card p-3 text-center">
        <h5>Payments (Paid)</h5>
        <?php
          $stmt = $conn->prepare("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='Paid' AND staff_id = ?");
          $stmt->execute([$_SESSION['user_id']]);
          $sum = $stmt->fetchColumn();
        ?>
        <h2>₱<?= number_format($sum,2) ?></h2>
      </div>
    </div>
  </div>
</div>
</body>
</html>

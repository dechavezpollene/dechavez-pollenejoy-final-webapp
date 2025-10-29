<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['staff']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard | Pet Grooming</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff7fa;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      margin: 0;
    }
    .main-content {
      margin-left: 260px;
      padding: 20px;
      max-width: calc(100vw - 260px);
      min-height: 100vh;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background: white;
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h5 { 
      color: #ff4d88; 
      font-weight: bold; 
    }
    .icon-circle {
      width: 60px; height: 60px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      background-color: #ff4d88;
      color: white;
      font-size: 1.6rem;
      margin-bottom: 10px;
    }
    .text-pink { color: #ff4d88; }
    @media (max-width: 992px) {
      .main-content { margin-left: 0; max-width: 100vw; }
    }
  </style>
</head>
<body>
  <?php include '../../includes/sidebar_staff.php'; ?>
  <?php include '../../includes/header_staff.php'; ?>

  <div class="main-content">
    
    <h2 class="fw-bold mb-4 text-pink">
      👋 Welcome, Staff <?= htmlspecialchars($_SESSION['first_name']); ?>!
    </h2>

    <div class="row g-4 mb-4">
      <!-- Today's Appointments -->
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto"><i class="bi bi-calendar2-day-fill"></i></div>
          <h5>Today's Appointments</h5>
          <?php
            $todayStmt = $conn->query("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date)=CURDATE()");
            $todayCount = $todayStmt->fetchColumn();
          ?>
          <h3><?= $todayCount ?></h3>
        </div>
      </div>

      <!-- Pending -->
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto"><i class="bi bi-hourglass-split"></i></div>
          <h5>Pending</h5>
          <?php
            $pendingStmt = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Pending'");
            $pendingCount = $pendingStmt->fetchColumn();
          ?>
          <h3><?= $pendingCount ?></h3>
        </div>
      </div>

      <!-- Completed -->
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto"><i class="bi bi-check2-circle"></i></div>
          <h5>Completed</h5>
          <?php
            $completeStmt = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Completed'");
            $completeCount = $completeStmt->fetchColumn();
          ?>
          <h3><?= $completeCount ?></h3>
        </div>
      </div>

      <!-- Total Revenue -->
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto"><i class="bi bi-cash-stack"></i></div>
          <h5>Total Revenue (Paid)</h5>
          <?php
            $revenueStmt = $conn->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='Paid'");
            $revenue = $revenueStmt->fetchColumn();
          ?>
          <h3>₱<?= number_format($revenue, 2) ?></h3>
        </div>
      </div>
    </div>

    <!-- Recent Completed Appointments -->
    <div class="card mt-4">
      <div class="card-header bg-white border-0">
        <h5 class="mb-0 text-pink"><i class="bi bi-list-check"></i> Recent Completed Appointments</h5>
      </div>
      <div class="card-body">
        <?php
          $recent = $conn->query("
            SELECT a.appointment_date, a.appointment_time, p.pet_name, s.service_name
            FROM appointments a
            JOIN pets p ON a.pet_id = p.pet_id
            JOIN services s ON a.service_id = s.service_id
            WHERE a.status = 'Completed'
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
            LIMIT 5
          ")->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if ($recent): ?>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Pet</th>
                  <th>Service</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recent as $row): ?>
                  <tr>
                    <td><?= date('M d, Y', strtotime($row['appointment_date'])) ?></td>
                    <td><?= date('h:i A', strtotime($row['appointment_time'])) ?></td>
                    <td><?= htmlspecialchars($row['pet_name']) ?></td>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">No completed appointments yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>

<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['customer']);

$customer_id = $_SESSION['user_id'];

// Fetch Pets
$petStmt = $conn->prepare("SELECT pet_name, species, breed, age, gender FROM pets WHERE owner_id = ?");
$petStmt->execute([$customer_id]);
$pets = $petStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Appointments
$appStmt = $conn->prepare("
  SELECT a.appointment_date, a.appointment_time, a.status, s.service_name, p.pet_name
  FROM appointments a
  JOIN pets p ON a.pet_id = p.pet_id
  JOIN services s ON a.service_id = s.service_id
  WHERE p.owner_id = ?
  ORDER BY a.appointment_date ASC, a.appointment_time ASC
  LIMIT 5
");
$appStmt->execute([$customer_id]);
$appointments = $appStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars(ucfirst($_SESSION['first_name'])) ?> Dashboard | Customer </title>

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
      overflow-x: hidden;
      min-height: 100vh;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background: white;
    }

    .card h5 {
      color: #ff4d88;
      font-weight: bold;
    }
    .icon-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #ff4d88;
      color: white;
      font-size: 1.7rem;
      box-shadow: 0 3px 8px rgba(255, 77, 136, 0.3);
    }

    .text-pink { color: #ff4d88; }

    .subtext {
      color: #888;
      font-size: 0.95rem;
      margin-top: -10px;
      margin-bottom: 20px;
    }

    @media (max-width: 992px) {
      .main-content {
        margin-left: 0;
        max-width: 100vw;
      }
    }
  </style>
</head>

<body>
  <!-- Sidebar & Header -->
  <?php include '../../includes/sidebar_customer.php'; ?>
  <?php include '../../includes/header_customer.php'; ?>

  <!-- Main Content -->
  <div class="main-content">
    <h2 class="fw-bold mb-2 text-pink">
      👋 Welcome, <?= htmlspecialchars($_SESSION['first_name']); ?>!
    </h2>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
      <!--  My Pets Card -->
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto mb-2">
            <i class="bi bi-heart-fill"></i>
          </div>
          <h5>My Pets</h5>
          <h3><?= count($pets) ?></h3>
        </div>
      </div>

      <!-- Appointments Card -->
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto mb-2">
            <i class="bi bi-calendar2-check-fill"></i>
          </div>
          <h5>Appointments</h5>
          <h3><?= count($appointments) ?></h3>
        </div>
      </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="card mb-4">
      <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Upcoming Appointments</h5>
      </div>
      <div class="card-body">
        <?php if ($appointments): ?>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Pet</th>
                  <th>Service</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($appointments as $app): ?>
                  <tr>
                    <td><?= date('M d, Y', strtotime($app['appointment_date'])) ?></td>
                    <td><?= date('h:i A', strtotime($app['appointment_time'])) ?></td>
                    <td><?= htmlspecialchars($app['pet_name']) ?></td>
                    <td><?= htmlspecialchars($app['service_name']) ?></td>
                    <td>
                      <span class="badge bg-<?= 
                        $app['status'] == 'Pending' ? 'warning' :
                        ($app['status'] == 'Ongoing' ? 'info' :
                        ($app['status'] == 'Completed' ? 'success' : 'danger')) ?>">
                        <?= htmlspecialchars($app['status']) ?>
                      </span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">No upcoming appointments yet.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- My Pets Summary -->
    <div class="card">
      <div class="card-header bg-white border-0">
        <h5 class="mb-0">My Pets</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <?php if ($pets): foreach ($pets as $pet): ?>
            <div class="col-md-4 mb-3">
              <div class="border rounded p-3 h-100">
                <h6 class="fw-bold text-pink">
                  <i class="bi bi-heart-fill me-1"></i> <?= htmlspecialchars($pet['pet_name']) ?>
                </h6>
                <p class="mb-1"><strong>Species:</strong> <?= htmlspecialchars($pet['species']) ?></p>
                <p class="mb-1"><strong>Breed:</strong> <?= htmlspecialchars($pet['breed']) ?></p>
                <p class="mb-1"><strong>Age:</strong> <?= htmlspecialchars($pet['age']) ?> years</p>
                <p class="mb-0"><strong>Gender:</strong> <?= htmlspecialchars($pet['gender']) ?></p>
              </div>
            </div>
          <?php endforeach; else: ?>
            <p class="text-muted">You haven’t added any pets yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

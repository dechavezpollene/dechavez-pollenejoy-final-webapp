<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['customer']);

$customer_id = $_SESSION['user_id'];
$alert = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // BOOK APPOINTMENT
    if (isset($_POST['add'])) {
        $pet_id = $_POST['pet_id'];
        $service_id = $_POST['service_id'];
        $date = $_POST['appointment_date'];
        $time = $_POST['appointment_time'];
        $remarks = $_POST['remarks'];

        $staffQuery = $conn->query("SELECT user_id FROM users WHERE role='staff' ORDER BY RAND() LIMIT 1");
        $staff_id = $staffQuery->fetchColumn();

        $priceStmt = $conn->prepare("SELECT price FROM services WHERE service_id=?");
        $priceStmt->execute([$service_id]);
        $price = $priceStmt->fetchColumn();

        $stmt = $conn->prepare("
            INSERT INTO appointments (pet_id, service_id, staff_id, appointment_date, appointment_time, status, remarks)
            VALUES (?, ?, ?, ?, ?, 'Pending', ?)
        ");
        $stmt->execute([$pet_id, $service_id, $staff_id, $date, $time, $remarks]);
        $appointment_id = $conn->lastInsertId();

        // Create payment record

$insertPay = $conn->prepare("
    INSERT INTO payments (appointment_id, amount, payment_status, payment_date, recorded_by)
    VALUES (?, ?, 'Unpaid', NULL, ?)
");
$insertPay->execute([$appointment_id, $price, $staff_id]);


        //  Update appointment with payment ID
        $payment_id = $conn->lastInsertId();
        $updateAppt = $conn->prepare("UPDATE appointments SET payment_id=? WHERE appointment_id=?");
        $updateAppt->execute([$payment_id, $appointment_id]);

        $alert = "Appointment booked successfully!";
    }

    // UPDATE APPOINTMENT
    if (isset($_POST['update'])) {
        $id = $_POST['appointment_id'];
        $date = $_POST['appointment_date'];
        $time = $_POST['appointment_time'];
        $remarks = $_POST['remarks'];

        $check = $conn->prepare("SELECT status FROM appointments a JOIN pets p ON a.pet_id=p.pet_id WHERE a.appointment_id=? AND p.owner_id=?");
        $check->execute([$id, $customer_id]);
        $status = $check->fetchColumn();

        if ($status === 'Pending') {
            $update = $conn->prepare("UPDATE appointments SET appointment_date=?, appointment_time=?, remarks=? WHERE appointment_id=?");
            $update->execute([$date, $time, $remarks, $id]);
            $alert = "Appointment updated successfully!";
        } else {
            $alert = "Only pending appointments can be updated!";
        }
    }

    // CANCEL
    if (isset($_POST['cancel'])) {
        $id = $_POST['appointment_id'];
        $cancel = $conn->prepare("
            UPDATE appointments a
            JOIN pets p ON a.pet_id=p.pet_id
            SET a.status='Cancelled'
            WHERE a.appointment_id=? AND p.owner_id=?");
        $cancel->execute([$id, $customer_id]);
        $alert = "Appointment cancelled successfully!";
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?alert=" . urlencode($alert));
    exit;
}

$appointments = $conn->prepare("
    SELECT 
        a.appointment_id,
        a.appointment_date,
        a.appointment_time,
        a.status,
        a.remarks,
        p.pet_name,
        s.service_name
    FROM appointments a
    JOIN pets p ON a.pet_id = p.pet_id
    JOIN services s ON a.service_id = s.service_id
    WHERE p.owner_id = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$appointments->execute([$customer_id]);
$appointments = $appointments->fetchAll(PDO::FETCH_ASSOC);

// Load pets and services
$pets = $conn->prepare("SELECT pet_id, pet_name FROM pets WHERE owner_id=?");
$pets->execute([$customer_id]);
$pets = $pets->fetchAll(PDO::FETCH_ASSOC);

$services = $conn->query("SELECT service_id, service_name FROM services")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['alert'])) {
    $alert = $_GET['alert'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Appointments | Customer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff7fa;
      font-family: 'Poppins', sans-serif;
    }
    .main-content { margin-left: 260px; padding: 20px; }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      background: white;
    }
    .text-pink { color: #ff4d88; font-weight: bold; }

    .btn-pink {
      background-color: #ff4d88;
      color: white;
      border: none;
    }
    .btn-pink:hover {
      background-color: #ff6fa9;
      color: white;
    }
    .btn-edit {
      background-color: #4CAF50;
      color: white;
      border: none;
    }
    .btn-edit:hover {
      background-color: #45a049;
      color: white;
    }
    .btn-delete {
      background-color: #f44336;
      color: white;
      border: none;
    }
    .btn-delete:hover {
      background-color: #d32f2f;
      color: white;
    }

    @media (max-width: 992px) {
      .main-content { margin-left: 0; }
    }
  </style>
</head>
<body>
  <?php include '../../includes/sidebar_customer.php'; ?>
  <?php include '../../includes/header_customer.php'; ?>

  <div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-pink">🐾 My Appointments</h2>
      <button class="btn btn-pink btn-sm" data-bs-toggle="modal" data-bs-target="#bookModal">
        + Book Appointment
      </button>
    </div>

    <?php if ($alert): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($alert) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card p-4">
      <div class="table-responsive">
        <table class="table table-striped align-middle text-center">
          <thead class="table-light">
            <tr>
              <th>Pet</th>
              <th>Service</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
              <th>Remarks</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($appointments): foreach ($appointments as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['pet_name']) ?></td>
                <td><?= htmlspecialchars($row['service_name']) ?></td>
                <td><?= date('M d, Y', strtotime($row['appointment_date'])) ?></td>
                <td><?= date('h:i A', strtotime($row['appointment_time'])) ?></td>
                <td>
                  <span class="badge 
                    <?= $row['status'] == 'Pending' ? 'bg-warning' : 
                        ($row['status'] == 'Ongoing' ? 'bg-info' :
                        ($row['status'] == 'Completed' ? 'bg-success' : 'bg-danger')) ?>">
                    <?= htmlspecialchars($row['status']) ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($row['remarks']) ?></td>
                <td>
                  <?php if ($row['status'] === 'Pending'): ?>
                    <!-- EDIT BUTTON -->
                    <button class="btn btn-edit btn-sm"
                      data-bs-toggle="modal"
                      data-bs-target="#editModal"
                      data-id="<?= $row['appointment_id'] ?>"
                      data-date="<?= $row['appointment_date'] ?>"
                      data-time="<?= $row['appointment_time'] ?>"
                      data-remarks="<?= htmlspecialchars($row['remarks']) ?>">
                      ✏ Edit
                    </button>

                    <!-- DELETE (CANCEL) BUTTON -->
                    <form method="POST" class="d-inline">
                      <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
                      <button type="submit" name="cancel" class="btn btn-delete btn-sm" onclick="return confirm('Cancel this appointment?')">
                        🗑 Cancel
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="text-muted">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="7" class="text-center text-muted">No appointments found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- BOOK APPOINTMENT -->
  <div class="modal fade" id="bookModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="POST">
          <div class="modal-header" style="background-color:#ff4d88; color:white;">
            <h5 class="modal-title">Book Appointment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Select Pet</label>
                <select name="pet_id" class="form-select" required>
                  <option value="">-- Choose Pet --</option>
                  <?php foreach ($pets as $p): ?>
                    <option value="<?= $p['pet_id'] ?>"><?= htmlspecialchars($p['pet_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Select Service</label>
                <select name="service_id" class="form-select" required>
                  <option value="">-- Choose Service --</option>
                  <?php foreach ($services as $s): ?>
                    <option value="<?= $s['service_id'] ?>"><?= htmlspecialchars($s['service_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Appointment Date</label>
                <input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Appointment Time</label>
                <input type="time" name="appointment_time" class="form-control" required>
              </div>
              <div class="col-12">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="3" placeholder="(optional)"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="add" class="btn btn-pink w-100">Book Now</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- EDIT APPOINTMENT -->
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST">
          <input type="hidden" name="appointment_id" id="edit_id">
          <div class="modal-header" style="background-color:#ff4d88; color:white;">
            <h5 class="modal-title">Edit Appointment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Date</label>
              <input type="date" name="appointment_date" id="edit_date" class="form-control" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Time</label>
              <input type="time" name="appointment_time" id="edit_time" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea name="remarks" id="edit_remarks" class="form-control" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="update" class="btn btn-pink w-100">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', event => {
      const btn = event.relatedTarget;
      document.getElementById('edit_id').value = btn.getAttribute('data-id');
      document.getElementById('edit_date').value = btn.getAttribute('data-date');
      document.getElementById('edit_time').value = btn.getAttribute('data-time');
      document.getElementById('edit_remarks').value = btn.getAttribute('data-remarks');
    });
  </script>
</body>
</html>

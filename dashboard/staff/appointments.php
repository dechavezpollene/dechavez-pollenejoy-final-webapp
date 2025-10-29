<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['staff']);

$staff_id = $_SESSION['user_id'];
$alert = '';

if (isset($_GET['ajax']) && $_GET['ajax'] === 'pets' && isset($_GET['customer_id'])) {
    $stmt = $conn->prepare("SELECT pet_id, pet_name FROM pets WHERE owner_id = ?");
    $stmt->execute([$_GET['customer_id']]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //  ADD APPOINTMENT
    if (isset($_POST['add'])) {
        $customer_id = $_POST['customer_id'];
        $pet_id = $_POST['pet_id'];
        $service_id = $_POST['service_id'];
        $date = $_POST['appointment_date'];
        $time = $_POST['appointment_time'];
        $remarks = $_POST['remarks'];

        //  Get service price
        $priceStmt = $conn->prepare("SELECT price FROM services WHERE service_id=?");
        $priceStmt->execute([$service_id]);
        $price = $priceStmt->fetchColumn();

        // Create appointment
        $stmt = $conn->prepare("
            INSERT INTO appointments (pet_id, service_id, staff_id, appointment_date, appointment_time, status, remarks)
            VALUES (?, ?, ?, ?, ?, 'Pending', ?)
        ");
        $stmt->execute([$pet_id, $service_id, $staff_id, $date, $time, $remarks]);
        $appointment_id = $conn->lastInsertId();

        // Create unpaid payment
       
    $insertPay = $conn->prepare("
    INSERT INTO payments (appointment_id, amount, payment_status, payment_date)
    VALUES (?, ?, 'Unpaid', NULL)
      ");
    $insertPay->execute([$appointment_id, $price]);

        $payment_id = $conn->lastInsertId();

        // Link payment to appointment
        $updateAppt = $conn->prepare("UPDATE appointments SET payment_id=? WHERE appointment_id=?");
        $updateAppt->execute([$payment_id, $appointment_id]);

        $alert = "New appointment added successfully and payment record created!";
    }

    // UPDATE APPOINTMENT
    if (isset($_POST['update'])) {
        $id = $_POST['appointment_id'];
        $pet_id = $_POST['pet_id'];
        $service_id = $_POST['service_id'];
        $date = $_POST['appointment_date'];
        $time = $_POST['appointment_time'];
        $status = $_POST['status'];
        $remarks = $_POST['remarks'];

        $update = $conn->prepare("
            UPDATE appointments 
            SET pet_id=?, service_id=?, appointment_date=?, appointment_time=?, status=?, remarks=? 
            WHERE appointment_id=?
        ");
        $update->execute([$pet_id, $service_id, $date, $time, $status, $remarks, $id]);
        $alert = "Appointment updated successfully!";
    }

    // DELETE APPOINTMENT
    if (isset($_POST['delete'])) {
        $id = $_POST['appointment_id'];
        $del = $conn->prepare("DELETE FROM appointments WHERE appointment_id=?");
        $del->execute([$id]);
        $alert = "Appointment deleted successfully!";
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?alert=" . urlencode($alert));
    exit;
}

$appointments = $conn->query("
  SELECT 
    a.appointment_id,
    a.appointment_date,
    a.appointment_time,
    a.status,
    a.remarks,
    p.pet_id,
    p.pet_name,
    s.service_id,
    s.service_name,
    u.first_name AS customer_name
  FROM appointments a
  JOIN pets p ON a.pet_id = p.pet_id
  JOIN users u ON p.owner_id = u.user_id
  JOIN services s ON a.service_id = s.service_id
  ORDER BY a.appointment_date DESC, a.appointment_time DESC
")->fetchAll(PDO::FETCH_ASSOC);

$customers = $conn->query("SELECT user_id, first_name FROM users WHERE role='customer' OR role='Customer'")->fetchAll(PDO::FETCH_ASSOC);
$pets = $conn->query("SELECT pet_id, pet_name, owner_id FROM pets")->fetchAll(PDO::FETCH_ASSOC);
$services = $conn->query("SELECT service_id, service_name FROM services")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['alert'])) $alert = $_GET['alert'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Appointments | Staff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color:#fff7fa; font-family:'Poppins',sans-serif; }
    .main-content { margin-left:260px; padding:20px; }
    .card { border:none; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1); background:white; }
    .text-pink { color:#ff4d88; }
    .btn-pink { background-color:#ff4d88; border:none; color:white; }
    .btn-pink:hover { background-color:#ff6fa9; color:white; }
    .btn-edit { background-color:#4CAF50; color:white; border:none; }
    .btn-edit:hover { background-color:#45a049; color:white; }
    .btn-delete { background-color:#f44336; color:white; border:none; }
    .btn-delete:hover { background-color:#d32f2f; color:white; }
    @media (max-width:992px){ .main-content{ margin-left:0; } }
  </style>
</head>
<body>
  <?php include '../../includes/sidebar_staff.php'; ?>
  <?php include '../../includes/header_staff.php'; ?>

  <div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-pink">📅 Manage Appointments</h2>
      <button class="btn btn-pink btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Appointment</button>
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
              <th>Customer</th>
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
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['pet_name']) ?></td>
                <td><?= htmlspecialchars($row['service_name']) ?></td>
                <td><?= date('M d, Y', strtotime($row['appointment_date'])) ?></td>
                <td><?= date('h:i A', strtotime($row['appointment_time'])) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['remarks']) ?></td>
                <td>
                  <button class="btn btn-edit btn-sm"
                    data-bs-toggle="modal" 
                    data-bs-target="#editModal"
                    data-id="<?= $row['appointment_id'] ?>"
                    data-pet="<?= $row['pet_id'] ?>"
                    data-service="<?= $row['service_id'] ?>"
                    data-date="<?= $row['appointment_date'] ?>"
                    data-time="<?= $row['appointment_time'] ?>"
                    data-status="<?= $row['status'] ?>"
                    data-remarks="<?= htmlspecialchars($row['remarks']) ?>">
                    ✏ Edit
                  </button>
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
                    <button type="submit" name="delete" class="btn btn-delete btn-sm" onclick="return confirm('Delete this appointment?')">
                      🗑 Delete
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="8" class="text-center text-muted">No appointments found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ADD APPOINTMENT-->
  <div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="POST">
          <div class="modal-header" style="background-color:#ff4d88; color:white;">
            <h5 class="modal-title">Add Appointment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Customer</label>
                <select name="customer_id" id="customerSelect" class="form-select" required>
                  <option value="">-- Choose Customer --</option>
                  <?php foreach ($customers as $c): ?>
                    <option value="<?= $c['user_id'] ?>"><?= htmlspecialchars($c['first_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Pet</label>
                <select name="pet_id" id="petSelect" class="form-select" required>
                  <option value="">-- Select a customer first --</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Service</label>
                <select name="service_id" class="form-select" required>
                  <option value="">-- Choose Service --</option>
                  <?php foreach ($services as $s): ?>
                    <option value="<?= $s['service_id'] ?>"><?= htmlspecialchars($s['service_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Date</label>
                <input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label">Time</label>
                <input type="time" name="appointment_time" class="form-control" required>
              </div>

              <div class="col-12">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="3" placeholder="(optional)"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="add" class="btn btn-pink w-100">Add Appointment</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!--EDIT APPOINTMENT -->
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="POST">
          <input type="hidden" name="appointment_id" id="edit_id">
          <div class="modal-header" style="background-color:#ff4d88; color:white;">
            <h5 class="modal-title">Edit Appointment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Pet</label>
                <select name="pet_id" id="edit_pet" class="form-select" required>
                  <?php foreach ($pets as $p): ?>
                    <option value="<?= $p['pet_id'] ?>"><?= htmlspecialchars($p['pet_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Service</label>
                <select name="service_id" id="edit_service" class="form-select" required>
                  <?php foreach ($services as $s): ?>
                    <option value="<?= $s['service_id'] ?>"><?= htmlspecialchars($s['service_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Date</label>
                <input type="date" name="appointment_date" id="edit_date" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Time</label>
                <input type="time" name="appointment_time" id="edit_time" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" id="edit_status" class="form-select">
                  <option>Pending</option>
                  <option>Ongoing</option>
                  <option>Completed</option>
                  <option>Cancelled</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" id="edit_remarks" class="form-control" rows="3"></textarea>
              </div>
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
    // Populate edit modal
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', event => {
      const button = event.relatedTarget;
      document.getElementById('edit_id').value = button.getAttribute('data-id');
      document.getElementById('edit_pet').value = button.getAttribute('data-pet');
      document.getElementById('edit_service').value = button.getAttribute('data-service');
      document.getElementById('edit_date').value = button.getAttribute('data-date');
      document.getElementById('edit_time').value = button.getAttribute('data-time');
      document.getElementById('edit_status').value = button.getAttribute('data-status');
      document.getElementById('edit_remarks').value = button.getAttribute('data-remarks');
    });

    // Dynamic Pet Dropdown on Customer change
    document.getElementById('customerSelect').addEventListener('change', function() {
      const customerId = this.value;
      const petSelect = document.getElementById('petSelect');
      petSelect.innerHTML = '<option>Loading pets...</option>';

      if (customerId) {
        fetch('?ajax=pets&customer_id=' + customerId)
          .then(res => res.json())
          .then(data => {
            petSelect.innerHTML = '<option value="">-- Choose Pet --</option>';
            if (data.length) {
              data.forEach(pet => {
                const opt = document.createElement('option');
                opt.value = pet.pet_id;
                opt.textContent = pet.pet_name;
                petSelect.appendChild(opt);
              });
            } else {
              petSelect.innerHTML = '<option value="">No pets for this customer</option>';
            }
          })
          .catch(() => {
            petSelect.innerHTML = '<option value="">Error loading pets</option>';
          });
      } else {
        petSelect.innerHTML = '<option value="">-- Select a customer first --</option>';
      }
    });
  </script>
</body>
</html>

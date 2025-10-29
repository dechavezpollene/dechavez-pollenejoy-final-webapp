<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['admin']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Appointments - Admin (Monitoring)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    .container { margin-left:260px; padding:20px; }
    .btn-pink { background:#ff4d88; color:#fff; border:none; }
    body { background-color:#fff7fa; }
  </style>
</head>
<body>
<?php include '../../includes/sidebar_admin.php'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-pink">📅 Appointment Records</h3>
  </div>

  <table class="table table-bordered text-center align-middle">
    <thead class="table-pink text-white" style="background:#ff4d88;">
      <tr>
        <th>ID</th>
        <th>Pet</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Remarks</th>
      </tr>
    </thead>
    <tbody id="appTable"></tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function loadAppointments() {
  $.getJSON("/petGroomingMS/api/appointments/read_admin.php", function(data) {
    let html = '';
    data.forEach(a => {
      html += `
        <tr>
          <td>${a.appointment_id}</td>
          <td>${a.pet_name}</td>
          <td>${a.owner_name}</td>
          <td>${a.service_name}</td>
          <td>${a.appointment_date}</td>
          <td>${a.appointment_time}</td>
          <td>${a.status}</td>
          <td>${a.remarks || '-'}</td>
        </tr>`;
    });
    $("#appTable").html(html);
  }).fail(err => console.error("Failed to load appointments:", err));
}
$(document).ready(loadAppointments);
</script>
</body>
</html>

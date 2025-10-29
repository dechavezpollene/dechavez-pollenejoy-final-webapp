<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['staff']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Payments - Staff</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body { background:#fff7fa; font-family: 'Poppins', sans-serif; }
    .container { margin-left:260px; padding:20px }
    .btn-pink { background:#ff4d88; color:#fff; border:none; }
    .btn-pink:hover { background:#ff80aa; }
    .table thead { background-color:#ff4d88; color:white; border-radius:10px; }
    .modal-header { background-color:#ff4d88; color:white; }
    .btn-edit { background-color:#4CAF50; color:white; border:none; }
    .btn-edit:hover { background-color:#45a049; }
    .btn-delete { background-color:#f44336; color:white; border:none; }
    .btn-delete:hover { background-color:#d32f2f; }
  </style>
</head>

<body>
<?php include '../../includes/sidebar_staff.php'; ?>
<?php include '../../includes/header_staff.php'; ?>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-pink">💰 Payments</h3>
  </div>

  <div class="card p-3 shadow-sm">
    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Appointment</th>
          <th>Customer</th>
          <th>Service</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Payment Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="payTable"></tbody>
    </table>
  </div>
</div>

<!--  Edit Payment  -->
<div class="modal fade" id="editPayModal">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h5>Edit Payment</h5>
      <button class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
      <form id="editPayForm">
        <input type="hidden" name="payment_id" id="edit_payment_id">

        <div class="mb-2">
          <label>Appointment ID</label>
          <input type="text" id="edit_appointment_id" class="form-control" readonly>
        </div>

        <div class="mb-2">
          <label>Customer</label>
          <input type="text" id="edit_customer" class="form-control" readonly>
        </div>

        <div class="mb-2">
          <label>Service</label>
          <input type="text" id="edit_service" class="form-control" readonly>
        </div>

        <div class="mb-2">
          <label>Amount</label>
          <input type="text" id="edit_amount" class="form-control" readonly>
        </div>

        <div class="mb-2">
          <label>Status</label>
          <select name="payment_status" id="edit_status" class="form-select" required>
            <option value="Paid">Paid</option>
            <option value="Unpaid">Unpaid</option>
          </select>
        </div>

        <button class="btn btn-pink w-100 mt-3">Update Payment</button>
      </form>
    </div>
  </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$.ajaxSetup({ cache: false });

// Load table
function loadPayments() {
  $.get("/petGroomingMS/api/payments/read.php", function(data) {
    let payments = JSON.parse(data);
    let html = '';
    payments.forEach(p => {
      html += `
        <tr id="row-${p.payment_id}">
          <td>${p.payment_id}</td>
          <td>#${p.appointment_id}</td>
          <td>${p.customer_name}</td>
          <td>${p.service_name}</td>
          <td>₱${parseFloat(p.amount).toFixed(2)}</td>
          <td class="status-${p.payment_id}">${p.payment_status}</td>
          <td class="date-${p.payment_id}">${p.payment_date || '-'}</td>
          <td>
            <button class="btn btn-edit btn-sm" onclick="openEdit(${p.payment_id})">✏ Edit</button>
          </td>
        </tr>`;
    });
    $("#payTable").html(html);
  });
}


function openEdit(id) {
  $.post("/petGroomingMS/api/payments/read_single.php", { payment_id:id }, function(res) {
    const p = JSON.parse(res);
    $("#edit_payment_id").val(p.payment_id);
    $("#edit_appointment_id").val("#" + p.appointment_id);
    $("#edit_customer").val(p.customer_name);
    $("#edit_service").val(p.service_name);
    $("#edit_amount").val("₱" + parseFloat(p.amount).toFixed(2));
    $("#edit_status").val(p.payment_status);
    $("#editPayModal").modal('show');
  });
}

$("#editPayForm").submit(function(e) {
  e.preventDefault();
  $.post("/petGroomingMS/api/payments/update.php", $(this).serialize(), function(res) {
    const r = JSON.parse(res);

    $(".status-" + r.payment_id).text(r.new_status);
    $(".date-" + r.payment_id).text(r.new_date);

    $("#row-" + r.payment_id).css("background","#fff2cc");
    setTimeout(() => { $("#row-" + r.payment_id).css("background",""); }, 1000);

    $("#editPayModal").modal('hide');
    showMessage("✅ Payment updated successfully!");
  });
});

function showMessage(msg) {
  $("body").append(`
    <div id="notif" class="alert alert-success shadow"
         style="position:fixed;top:20px;right:20px;z-index:9999;">
      ${msg}
    </div>
  `);
  setTimeout(() => { $("#notif").fadeOut(400, () => { $("#notif").remove(); }); }, 1500);
}

$(function(){ loadPayments(); });
window.openEdit = openEdit;
</script>

</body>
</html>

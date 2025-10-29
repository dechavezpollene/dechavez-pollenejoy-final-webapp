<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['Admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Records | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body { background-color: #fff7fa; font-family: 'Poppins', sans-serif; }
    .table thead { background-color: #ff4d88; color: white; }
    .badge {
      font-size: 0.9em;
      border-radius: 50px;
      padding: 0.5em 1em;
    }
    .bg-paid { background-color: #4CAF50 !important; color: white; }
    .bg-unpaid { background-color: #dc3545 !important; color: white; }
  </style>
</head>
<body>
  <?php include '../../includes/sidebar_admin.php'; ?>
  <?php include '../../includes/header.php'; ?>

  <div class="container mt-4" style="margin-left:260px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h3 class="fw-bold text-pink">💰 Payment Records</h3>
      </div>
    </div>

    <table class="table table-bordered table-hover align-middle text-center">
      <thead>
        <tr>
          <th>ID</th>
          <th>Appointment</th>
          <th>Customer</th>
          <th>Service</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody id="paymentTable">
        <tr><td colspan="7" class="text-muted">Loading...</td></tr>
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  function loadPayments() {
    $.getJSON("../../api/payments/read.php", function(data) {
      let html = '';
      if (!data.length) {
        html = `<tr><td colspan="7" class="text-muted">No payment records found.</td></tr>`;
      } else {
        data.forEach(p => {
          html += `
            <tr>
              <td>${p.payment_id ?? '-'}</td>
              <td>#${p.appointment_id ?? '-'}</td>
              <td>${p.customer_name ?? 'Unknown'}</td>
              <td>${p.service_name ?? 'N/A'}</td>
              <td>₱${p.amount ? parseFloat(p.amount).toFixed(2) : '0.00'}</td>
              <td><span class="badge ${p.payment_status === 'Paid' ? 'bg-paid' : 'bg-unpaid'}">${p.payment_status ?? 'Unpaid'}</span></td>
              <td>${p.payment_date ?? '-'}</td>
            </tr>`;
        });
      }
      $("#paymentTable").html(html);
    }).fail(xhr => {
      console.error("Error loading payments:", xhr.responseText);
      $("#paymentTable").html(`<tr><td colspan="7" class="text-danger">Error loading data.</td></tr>`);
    });
  }

  $(document).ready(loadPayments);
  </script>
</body>
</html>

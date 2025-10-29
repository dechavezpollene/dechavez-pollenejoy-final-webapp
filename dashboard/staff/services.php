<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['staff']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Services | Staff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body { background-color: #fff7fa; font-family: 'Poppins', sans-serif; }
    .btn-pink { background-color: #ff4d88; color: white; border: none; }
    .btn-pink:hover { background-color: #ff80aa; }
    .table thead { background-color: #ff4d88; color: white; border-radius: 10px; }
    .modal-header { background-color: #ff4d88; color: white; }
    .btn-edit { background-color: #4CAF50; color: white; border: none; }
    .btn-delete { background-color: #f44336; color: white; border: none; }
    .btn-edit:hover { background-color: #45a049; }
    .btn-delete:hover { background-color: #d32f2f; }
  </style>
</head>
<body>
  <?php include '../../includes/sidebar_staff.php'; ?>
  <?php include '../../includes/header_staff.php'; ?>

  <div class="container mt-4" style="margin-left:260px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold text-pink">🛁 Manage Services</h3>
      <button class="btn btn-pink" data-bs-toggle="modal" data-bs-target="#addServiceModal">+ Add Service</button>
    </div>

    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Service Name</th>
          <th>Description</th>
          <th>Price</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="serviceTable"></tbody>
    </table>
  </div>

  <!-- Add Service -->
  <div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Service</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="addServiceForm">
            <input type="text" name="service_name" class="form-control mb-2" placeholder="Service Name" required>
            <textarea name="description" class="form-control mb-2" placeholder="Service Description"></textarea>
            <input type="number" name="price" class="form-control mb-2" placeholder="Price (₱)" required>
            <button type="submit" class="btn btn-pink w-100">Save</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Service  -->
  <div class="modal fade" id="editServiceModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Service</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="editServiceForm">
            <input type="hidden" name="service_id" id="edit_service_id">
            <input type="text" name="service_name" id="edit_service_name" class="form-control mb-2" placeholder="Service Name" required>
            <textarea name="description" id="edit_description" class="form-control mb-2" placeholder="Service Description"></textarea>
            <input type="number" name="price" id="edit_price" class="form-control mb-2" placeholder="Price (₱)" required>
            <button type="submit" class="btn btn-pink w-100">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Load services
  function loadServices() {
    $.get("../../api/services/read.php", function(data) {
      let services = JSON.parse(data);
      let html = '';
      services.forEach((s) => {
        html += `
          <tr>
            <td>${s.service_id}</td>
            <td>${s.service_name}</td>
            <td>${s.description}</td>
            <td>₱${parseFloat(s.price).toFixed(2)}</td>
            <td>
              <button class="btn btn-edit btn-sm" 
                onclick="editService(${s.service_id}, '${s.service_name}', \`${s.description}\`, ${s.price})">✏ Edit</button>
              <button class="btn btn-delete btn-sm" onclick="deleteService(${s.service_id})">🗑 Delete</button>
            </td>
          </tr>`;
      });
      $("#serviceTable").html(html);
    });
  }

  loadServices();

  // Add Service
  $("#addServiceForm").submit(function(e) {
    e.preventDefault();
    $.post("../../api/services/create.php", $(this).serialize(), function(res) {
      alert(JSON.parse(res).message);
      $("#addServiceModal").modal('hide');
      loadServices();
    });
  });

  // Edit Service Modal populate
  function editService(id, name, desc, price) {
    $("#edit_service_id").val(id);
    $("#edit_service_name").val(name);
    $("#edit_description").val(desc);
    $("#edit_price").val(price);
    $("#editServiceModal").modal('show');
  }

  // Update Service
  $("#editServiceForm").submit(function(e) {
    e.preventDefault();
    $.post("../../api/services/update.php", $(this).serialize(), function(res) {
      alert(JSON.parse(res).message);
      $("#editServiceModal").modal('hide');
      loadServices();
    });
  });

  // Delete Service
  function deleteService(id) {
    if (confirm("Are you sure you want to delete this service?")) {
      $.post("../../api/services/delete.php", { service_id: id }, function(res) {
        alert(JSON.parse(res).message);
        loadServices();
      });
    }
  }
  </script>
</body>
</html>

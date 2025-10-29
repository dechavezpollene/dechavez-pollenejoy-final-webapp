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
  <title>Manage Users | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body { background-color: #fff7fa; font-family: 'Poppins', sans-serif; }
    .btn-pink { background-color: #ff4d88; color: white; border: none; }
    .btn-pink:hover { background-color: #ff80aa; }
    .table thead { background-color: #ff4d88; color: white; }
    .modal-header { background-color: #ff4d88; color: white; }

    .role-badge {
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 20px;
      text-transform: lowercase;
      display: inline-block;
    }
    .role-admin {
      background-color: #ff66b2;
      color: white;
    }
    .role-staff {
      background-color: #ffb6c1;
      color: #8b0000;
    }
    .role-customer {
      background-color: #ffd6e0;
      color: #c2185b;
    }
  </style>
</head>
<body>
  <?php include '../../includes/sidebar_admin.php'; ?>
  <?php include '../../includes/header.php'; ?>

  <div class="container mt-4" style="margin-left:260px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="text-pink fw-bold">👤 Manage Users</h3>
      <button class="btn btn-pink" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Add User</button>
    </div>

    <table class="table table-bordered table-hover align-middle text-center">
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Role</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Address</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="userTable"></tbody>
    </table>
  </div>

  <!-- Add User -->
  <div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="addUserForm">
            <input type="text" name="first_name" class="form-control mb-2" placeholder="First Name" required>
            <input type="text" name="middle_name" class="form-control mb-2" placeholder="Middle Name">
            <input type="text" name="last_name" class="form-control mb-2" placeholder="Last Name" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <input type="text" name="contact_number" class="form-control mb-2" placeholder="Contact Number">
            <input type="text" name="house_no" class="form-control mb-2" placeholder="House No.">
            <input type="text" name="street" class="form-control mb-2" placeholder="Street">
            <input type="text" name="barangay" class="form-control mb-2" placeholder="Barangay">
            <input type="text" name="city" class="form-control mb-2" placeholder="City">
            <input type="text" name="province" class="form-control mb-2" placeholder="Province">
            <select name="role" class="form-control mb-3" required>
              <option value="Customer">Customer</option>
              <option value="Staff">Staff</option>
            </select>
            <button type="submit" class="btn btn-pink w-100">Save</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit User -->
  <div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="editUserForm">
            <input type="hidden" name="user_id" id="edit_user_id">
            <input type="text" name="first_name" id="edit_first_name" class="form-control mb-2" required>
            <input type="text" name="middle_name" id="edit_middle_name" class="form-control mb-2">
            <input type="text" name="last_name" id="edit_last_name" class="form-control mb-2" required>
            <input type="email" name="email" id="edit_email" class="form-control mb-2" required>
            <input type="text" name="contact_number" id="edit_contact_number" class="form-control mb-2">
            <input type="text" name="house_no" id="edit_house_no" class="form-control mb-2">
            <input type="text" name="street" id="edit_street" class="form-control mb-2">
            <input type="text" name="barangay" id="edit_barangay" class="form-control mb-2">
            <input type="text" name="city" id="edit_city" class="form-control mb-2">
            <input type="text" name="province" id="edit_province" class="form-control mb-2">
            <select name="role" id="edit_role" class="form-control mb-3" required>
              <option value="Customer">Customer</option>
              <option value="Staff">Staff</option>
              <option value="Admin">Admin</option>
            </select>
            <button type="submit" class="btn btn-pink w-100">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  // Load users
  function loadUsers() {
    $.get("../../api/users/read.php", function(data) {
      let users = JSON.parse(data);
      let html = '';
      users.forEach((u) => {
        const fullName = `${u.first_name} ${u.middle_name ? u.middle_name + ' ' : ''}${u.last_name}`;
        const address = `${u.house_no ?? ''} ${u.street ?? ''}, ${u.barangay ?? ''}, ${u.city ?? ''}, ${u.province ?? ''}`;
        const roleClass = u.role.toLowerCase() === 'admin' ? 'role-admin' :
                          u.role.toLowerCase() === 'staff' ? 'role-staff' : 'role-customer';

        html += `
          <tr>
            <td>${u.user_id}</td>
            <td>${u.username}</td>
            <td><span class="role-badge ${roleClass}">${u.role}</span></td>
            <td>${fullName}</td>
            <td>${u.email}</td>
            <td>${u.contact_number ?? ''}</td>
            <td>${address}</td>
            <td>
              <button class="btn btn-success btn-sm" 
                onclick="editUser(${u.user_id}, '${u.first_name}', '${u.middle_name ?? ''}', '${u.last_name}', '${u.email}', '${u.contact_number ?? ''}', '${u.house_no ?? ''}', '${u.street ?? ''}', '${u.barangay ?? ''}', '${u.city ?? ''}', '${u.province ?? ''}', '${u.role}')">
                ✏ Edit
              </button>
              <button class="btn btn-danger btn-sm" onclick="deleteUser(${u.user_id})">🗑 Delete</button>
            </td>
          </tr>`;
      });
      $("#userTable").html(html);
    });
  }

  loadUsers();

  // Add user
  $("#addUserForm").submit(function(e) {
    e.preventDefault();
    $.post("../../api/users/create.php", $(this).serialize(), function(response) {
      alert(JSON.parse(response).message);
      $("#addUserModal").modal('hide');
      loadUsers();
    });
  });

  // Edit user
  function editUser(id, first, middle, last, email, contact, house, street, barangay, city, province, role) {
    $("#edit_user_id").val(id);
    $("#edit_first_name").val(first);
    $("#edit_middle_name").val(middle);
    $("#edit_last_name").val(last);
    $("#edit_email").val(email);
    $("#edit_contact_number").val(contact);
    $("#edit_house_no").val(house);
    $("#edit_street").val(street);
    $("#edit_barangay").val(barangay);
    $("#edit_city").val(city);
    $("#edit_province").val(province);
    $("#edit_role").val(role);
    $("#editUserModal").modal('show');
  }

  $("#editUserForm").submit(function(e) {
    e.preventDefault();
    $.post("../../api/users/update.php", $(this).serialize(), function(response) {
      alert(JSON.parse(response).message);
      $("#editUserModal").modal('hide');
      loadUsers();
    });
  });

  // Delete user
  function deleteUser(id) {
    if (confirm("Are you sure you want to delete this user?")) {
      $.post("../../api/users/delete.php", { user_id: id }, function(response) {
        let res = JSON.parse(response);
        alert(res.message || res.error);
        loadUsers();
      });
    }
  }
  </script>
</body>
</html>

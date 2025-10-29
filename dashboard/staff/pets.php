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
  <title>Manage Pets | Staff</title>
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
      <h3 class="fw-bold text-pink">🐾 Manage Pets</h3>
      <button class="btn btn-pink" data-bs-toggle="modal" data-bs-target="#addPetModal">+ Add New Pet</button>
    </div>

    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Pet Name</th>
          <th>Owner</th>
          <th>Species</th>
          <th>Breed</th>
          <th>Age</th>
          <th>Gender</th>
          <th>Notes</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="petTable"></tbody>
    </table>
  </div>

  <!-- Add Pet -->
  <div class="modal fade" id="addPetModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Pet</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="addPetForm">
            <input type="text" name="pet_name" class="form-control mb-2" placeholder="Pet Name" required>
            
            <select name="owner_id" class="form-control mb-2" id="ownerDropdown" required></select>
            
            <select name="species" class="form-control mb-2" required>
              <option value="">Select Species</option>
              <option value="Dog">Dog</option>
              <option value="Cat">Cat</option>
              <option value="Bird">Bird</option>
              <option value="Rabbit">Rabbit</option>
            </select>

            <input type="text" name="breed" class="form-control mb-2" placeholder="Breed">
            <input type="number" name="age" class="form-control mb-2" placeholder="Age" required>
            <select name="gender" class="form-control mb-2" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
            <textarea name="notes" class="form-control mb-2" placeholder="Notes about the pet"></textarea>
            <button type="submit" class="btn btn-pink w-100">Save</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Pet -->
  <div class="modal fade" id="editPetModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Pet</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="editPetForm">
            <input type="hidden" name="pet_id" id="edit_pet_id">
            <input type="text" name="pet_name" id="edit_pet_name" class="form-control mb-2" placeholder="Pet Name" required>

            <select name="owner_id" id="edit_owner" class="form-control mb-2" required></select>

            <select name="species" id="edit_species" class="form-control mb-2" required>
              <option value="Dog">Dog</option>
              <option value="Cat">Cat</option>
              <option value="Bird">Bird</option>
              <option value="Rabbit">Rabbit</option>
            </select>

            <input type="text" name="breed" id="edit_breed" class="form-control mb-2" placeholder="Breed">
            <input type="number" name="age" id="edit_age" class="form-control mb-2" placeholder="Age" required>

            <select name="gender" id="edit_gender" class="form-control mb-2" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>

            <textarea name="notes" id="edit_notes" class="form-control mb-2" placeholder="Notes about the pet"></textarea>
            <button type="submit" class="btn btn-pink w-100">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Load pets
  function loadPets() {
    $.get("../../api/pets/read.php", function(data) {
      let pets = JSON.parse(data);
      let html = '';
      pets.forEach((p) => {
        html += `
          <tr>
            <td>${p.pet_id}</td>
            <td>${p.pet_name}</td>
            <td>${p.owner_name}</td>
            <td>${p.species}</td>
            <td>${p.breed}</td>
            <td>${p.age}</td>
            <td>${p.gender}</td>
            <td>${p.notes}</td>
            <td>
              <button class="btn btn-edit btn-sm" 
              onclick="editPet(${p.pet_id}, ${p.owner_id}, '${p.pet_name}', '${p.species}', '${p.breed}', ${p.age}, '${p.gender}', \`${p.notes}\`)">✏ Edit</button>
              <button class="btn btn-delete btn-sm" onclick="deletePet(${p.pet_id})">🗑 Delete</button>
            </td>
          </tr>`;
      });
      $("#petTable").html(html);
    });
  }

  function loadOwners() {
  $.get("../../api/users/read.php", function(data) {
    let users = JSON.parse(data);
    let options = '<option value="">Select Owner</option>';
    users.forEach((u) => {
      if (u.role.toLowerCase() === 'customer') {
        options += `<option value="${u.user_id}">${u.first_name} ${u.middle_name || ''} ${u.last_name}</option>`;
      }
    });
    $("#ownerDropdown, #edit_owner").html(options);
  });
}
  loadPets();
  loadOwners();

  // Add pet
  $("#addPetForm").submit(function(e) {
    e.preventDefault();
    $.post("../../api/pets/create.php", $(this).serialize(), function(res) {
      alert(JSON.parse(res).message);
      $("#addPetModal").modal('hide');
      loadPets();
    });
  });

  // Edit pet 
  function editPet(id, owner_id, name, species, breed, age, gender, notes) {
    $("#edit_pet_id").val(id);
    $("#edit_owner").val(owner_id);
    $("#edit_pet_name").val(name);
    $("#edit_species").val(species);
    $("#edit_breed").val(breed);
    $("#edit_age").val(age);
    $("#edit_gender").val(gender);
    $("#edit_notes").val(notes);
    $("#editPetModal").modal('show');
  }

  // Update pet
  $("#editPetForm").submit(function(e) {
    e.preventDefault();
    $.post("../../api/pets/update.php", $(this).serialize(), function(res) {
      alert(JSON.parse(res).message);
      $("#editPetModal").modal('hide');
      loadPets();
    });
  });

  // Delete pet
  function deletePet(id) {
    if (confirm("Are you sure you want to delete this pet?")) {
      $.post("../../api/pets/delete.php", { pet_id: id }, function(res) {
        alert(JSON.parse(res).message);
        loadPets();
      });
    }
  }
  </script>
</body>
</html>

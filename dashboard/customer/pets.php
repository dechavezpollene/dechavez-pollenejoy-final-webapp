<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['customer']);

$customer_id = $_SESSION['user_id'];

// Add Pet
if (isset($_POST['add_pet'])) {
    $stmt = $conn->prepare("INSERT INTO pets (owner_id, pet_name, species, breed, age, gender, notes)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$customer_id, $_POST['pet_name'], $_POST['species'], $_POST['breed'], $_POST['age'], $_POST['gender'], $_POST['notes']]);
    echo "<script>alert('Pet added successfully!'); window.location='pets.php';</script>";
}

//  Update Pet
if (isset($_POST['update_pet'])) {
    $stmt = $conn->prepare("UPDATE pets SET pet_name=?, species=?, breed=?, age=?, gender=?, notes=? WHERE pet_id=? AND owner_id=?");
    $stmt->execute([$_POST['pet_name'], $_POST['species'], $_POST['breed'], $_POST['age'], $_POST['gender'], $_POST['notes'], $_POST['pet_id'], $customer_id]);
    echo "<script>alert('Pet details updated!'); window.location='pets.php';</script>";
}

//  Delete Pet
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM pets WHERE pet_id=? AND owner_id=?");
    $stmt->execute([$_GET['delete'], $customer_id]);
    echo "<script>alert('Pet deleted!'); window.location='pets.php';</script>";
}

// Fetch pets
$stmt = $conn->prepare("SELECT * FROM pets WHERE owner_id=?");
$stmt->execute([$customer_id]);
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Pets | Customer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #fff7fa;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      overflow-x: hidden;
    }
    .main-content {
      margin-left: 260px;
      padding: 20px;
      min-height: 100vh;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background: white;
    }
    .card h5 { color: #ff4d88; font-weight: bold; }
    .btn-pink {
      background-color: #ff4d88;
      border: none;
      color: white;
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
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-pink">🐶 My Pets</h2>

      <button class="btn btn-pink btn-sm" data-bs-toggle="modal" data-bs-target="#addPetModal">
        + Add Pet
      </button>
    </div>

    <div class="card">
      <div class="card-body">
        <?php if ($pets): ?>
          <div class="table-responsive">
            <table class="table table-striped align-middle text-center">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Species</th>
                  <th>Breed</th>
                  <th>Age</th>
                  <th>Gender</th>
                  <th>Notes</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pets as $p): ?>
                  <tr>
                    <td><?= htmlspecialchars($p['pet_name']) ?></td>
                    <td><?= htmlspecialchars($p['species']) ?></td>
                    <td><?= htmlspecialchars($p['breed']) ?></td>
                    <td><?= htmlspecialchars($p['age']) ?></td>
                    <td><?= htmlspecialchars($p['gender']) ?></td>
                    <td><?= htmlspecialchars($p['notes']) ?></td>
                    <td>
                      <button class="btn btn-edit btn-sm editBtn"
                        data-id="<?= $p['pet_id'] ?>"
                        data-name="<?= htmlspecialchars($p['pet_name']) ?>"
                        data-species="<?= htmlspecialchars($p['species']) ?>"
                        data-breed="<?= htmlspecialchars($p['breed']) ?>"
                        data-age="<?= htmlspecialchars($p['age']) ?>"
                        data-gender="<?= htmlspecialchars($p['gender']) ?>"
                        data-notes="<?= htmlspecialchars($p['notes']) ?>"
                        data-bs-toggle="modal" data-bs-target="#editPetModal">
                        ✏ Edit
                      </button>
                      <a href="?delete=<?= $p['pet_id'] ?>" 
                         class="btn btn-delete btn-sm"
                         onclick="return confirm('Are you sure you want to delete this pet?')">
                         🗑 Delete
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted">You haven’t added any pets yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Add Pet  -->
  <div class="modal fade" id="addPetModal" tabindex="-1">
    <div class="modal-dialog">
      <form method="POST" class="modal-content">
        <div class="modal-header" style="background-color:#ff4d88; color:white;">
          <h5 class="modal-title">Add Pet</h5>
        </div>
        <div class="modal-body">
          <input name="pet_name" class="form-control mb-2" placeholder="Pet Name" required>
          <input name="species" class="form-control mb-2" placeholder="Species" required>
          <input name="breed" class="form-control mb-2" placeholder="Breed">
          <input type="number" name="age" class="form-control mb-2" placeholder="Age" required>
          <select name="gender" class="form-select mb-2" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
          </select>
          <textarea name="notes" class="form-control" rows="2" placeholder="Notes"></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_pet" class="btn btn-pink w-100">Save</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Pet-->
  <div class="modal fade" id="editPetModal" tabindex="-1">
    <div class="modal-dialog">
      <form method="POST" class="modal-content">
        <input type="hidden" name="pet_id" id="editPetId">
        <div class="modal-header" style="background-color:#ff4d88; color:white;">
          <h5 class="modal-title">Edit Pet</h5>
        </div>
        <div class="modal-body">
          <input name="pet_name" id="editPetName" class="form-control mb-2" required>
          <input name="species" id="editSpecies" class="form-control mb-2" required>
          <input name="breed" id="editBreed" class="form-control mb-2">
          <input type="number" name="age" id="editAge" class="form-control mb-2" required>
          <select name="gender" id="editGender" class="form-select mb-2" required>
            <option>Male</option>
            <option>Female</option>
          </select>
          <textarea name="notes" id="editNotes" class="form-control" rows="2"></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_pet" class="btn btn-pink w-100">Update</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('.editBtn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.getElementById('editPetId').value = this.dataset.id;
        document.getElementById('editPetName').value = this.dataset.name;
        document.getElementById('editSpecies').value = this.dataset.species;
        document.getElementById('editBreed').value = this.dataset.breed;
        document.getElementById('editAge').value = this.dataset.age;
        document.getElementById('editGender').value = this.dataset.gender;
        document.getElementById('editNotes').value = this.dataset.notes;
      });
    });
  </script>
</body>
</html>

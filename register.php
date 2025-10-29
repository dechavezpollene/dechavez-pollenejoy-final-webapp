<?php
require_once 'includes/dbconn.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $first_name = trim($_POST['first_name']);
  $middle_name = trim($_POST['middle_name']);
  $last_name = trim($_POST['last_name']);
  $email = trim($_POST['email']);
  $contact = trim($_POST['contact_number']);
  $house_no = trim($_POST['house_no']);
  $street = trim($_POST['street']);
  $barangay = trim($_POST['barangay']);
  $city = trim($_POST['city']);
  $province = trim($_POST['province']);
  $role = $_POST['role'] ?? 'Customer';

  $check = $conn->prepare("SELECT username FROM users WHERE username = ?");
  $check->execute([$username]);
  if ($check->rowCount() > 0) {
    $message = "⚠ Username already exists!";
  } else {
    $stmt = $conn->prepare("INSERT INTO users 
      (username, password, first_name, middle_name, last_name, email, contact_number, house_no, street, barangay, city, province, role, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active')");
    $stmt->execute([$username, $password, $first_name, $middle_name, $last_name, $email, $contact, $house_no, $street, $barangay, $city, $province, $role]);
    $message = "✅ Account created successfully! You can now login.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Pet Grooming</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
  background: url('assets/images/image.jpg') center/cover no-repeat fixed;
  font-family: 'Poppins', sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
  position: relative;
}

 body::before {
  content: "";
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.55);
  backdrop-filter: blur(12px);
  z-index: -1;
}

.register-container {
  max-width: 650px; 
  width: 100%;
  padding: 15px 20px; 
  background: rgba(255, 255, 255, 0.65);
  border-radius: 25px;
  backdrop-filter: blur(8px);
  box-shadow: 0 10px 35px rgba(0,0,0,0.30);
  position: relative;
}

h3 {
  color: #ff4d88;
  font-weight: 600;
  font-size: 1.3rem;
  margin-bottom: 0.6rem; 
}

.form-control, .form-select {
  border-radius: 15px;
  border: 1.5px solid #ff9ec4;
  padding: 7px 10px; 
  font-size: 0.9rem;
}

.btn-pink {
  background: #ff4d88;
  color: white;
  border-radius: 25px;
  font-weight: 600;
  padding: 8px 10px; 
  font-size: 0.95rem;
  border: none;
}

.btn-pink:hover {
  background: #ff78a8;
}

.text-pink {
  color: #ff4d88;
}
</style>
</head>
<body>
  
<div class="register-container">
  <h3 class="text-center mb-3">
     Pet Grooming Registration
  </h3>

  <?php if ($message): ?>
    <div class="alert alert-info text-center"><?= $message ?></div>
  <?php endif; ?>

  <form method="POST">
  <div class="row g-3">

    <div class="col-md-6">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">First Name</label>
      <input type="text" name="first_name" class="form-control" placeholder="Enter first name" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Middle Name</label>
      <input type="text" name="middle_name" class="form-control" placeholder="Enter middle name (optional)">
    </div>

    <div class="col-md-4">
      <label class="form-label">Last Name</label>
      <input type="text" name="last_name" class="form-control" placeholder="Enter last name" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Email Address</label>
      <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Contact Number</label>
      <input type="text" name="contact_number" class="form-control" placeholder="Enter contact number">
    </div>

    <div class="col-md-6">
      <label class="form-label">House No.</label>
      <input type="text" name="house_no" class="form-control" placeholder="Enter house number">
    </div>

    <div class="col-md-6">
      <label class="form-label">Street</label>
      <input type="text" name="street" class="form-control" placeholder="Enter street">
    </div>

    <div class="col-md-6">
      <label class="form-label">Barangay</label>
      <input type="text" name="barangay" class="form-control" placeholder="Enter barangay">
    </div>

    <div class="col-md-6">
      <label class="form-label">City</label>
      <input type="text" name="city" class="form-control" placeholder="Enter city">
    </div>

    <div class="col-md-6">
      <label class="form-label">Province</label>
      <input type="text" name="province" class="form-control" placeholder="Enter province">
    </div>

    <div class="col-md-6">
      <label class="form-label">Select Role</label>
      <select name="role" class="form-select" required>
        <option value="" disabled selected>Choose role</option>
        <option value="Customer">Customer</option>
        <option value="Staff">Staff</option>
      </select>
    </div>

  </div>

  <button class="btn btn-pink w-100 mt-4">Register</button>
</form>


  <p class="text-center mt-3 text-dark">
    Already have an account?
    <a href="login.php" class="text-pink fw-semibold">Login here</a>
  </p>
</div>

</body>
</html>

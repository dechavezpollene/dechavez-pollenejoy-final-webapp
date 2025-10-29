<?php
session_start();
require_once './includes/dbconn.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        // Fetch user by username
        $stmt = $conn->prepare("SELECT user_id, username, first_name, role, password FROM users WHERE username = :username LIMIT 1");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['first_name'] = $user['first_name']; 
            
            $_SESSION['role'] = $user['role'];

            $role = strtolower($user['role']);
            switch ($role) {
                case 'admin':
                    header("Location: dashboard/admin/index.php");
                    break;
                case 'staff':
                    header("Location: dashboard/staff/index.php");
                    break;
                case 'customer':
                    header("Location: dashboard/customer/index.php");
                    break;
                default:
                    header("Location: login.php");
                    break;
            }
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Pet Grooming Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
 body {
  background: url('assets/images/image.jpg') center/cover no-repeat fixed;
  font-family: 'Poppins', sans-serif;
  height: 100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  position: relative;
}
body::before {
  content: "";
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.55); 
  backdrop-filter: blur(18px);     
  -webkit-backdrop-filter: blur(18px);
  z-index: -1;
}

.login-container {
  width: 100%;
  max-width: 420px;
  padding: 35px 30px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.72); 
  backdrop-filter: blur(10px); 
  box-shadow: 0 8px 30px rgba(0,0,0,0.25);

}

.form-control {
  border-radius: 10px;
  border: 1.5px solid #ff9ec4;
}

.btn-pink {
  background-color: #ff4d88;
  color: white;
  border: none;
  border-radius: 25px;
  height: 42px;
  font-weight: 600;
  transition: 0.3s;
}
.btn-pink:hover {
  background-color: #ff6fa0;
}

.text-pink {
  color: #ff4d88;
}
.text-pink:hover {
  color: #ff2b72;
}

  </style>
</head>
<body>
  <div class="login-container">
    <h3 class="text-center mb-4 text-pink">Pet Grooming Login</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="btn btn-pink w-100">Login</button>
    </form>

    <div class="text-center mt-3">
      <small>Don't have an account? <a href="register.php" class="text-decoration-none text-pink">Register here</a></small>
    </div>
  </div>
</body>
</html>

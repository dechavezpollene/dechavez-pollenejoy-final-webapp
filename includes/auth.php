<?php
session_start();

// Redirect to login if no session
if (!isset($_SESSION['user_id'])) {
    header("Location: /petGroomingMS/login.php");
    exit();
}
function checkRole($allowedRoles = []) {
    if (!isset($_SESSION['role'])) {
        header("Location: /petGroomingMS/login.php");
        exit();
    }

    $role = strtolower($_SESSION['role']);
    $allowed = array_map('strtolower', $allowedRoles);

    if (!in_array($role, $allowed)) {
        // Redirect to correct dashboard
        switch ($role) {
            case 'admin':
                header("Location: /petGroomingMS/dashboard/admin/index.php");
                break;
            case 'staff':
                header("Location: /petGroomingMS/dashboard/staff/index.php");
                break;
            case 'customer':
                header("Location: /petGroomingMS/dashboard/customer/index.php");
                break;
            default:
                header("Location: /petGroomingMS/login.php");
        }
        exit();
    }
}
?>

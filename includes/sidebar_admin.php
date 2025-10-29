<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-pink" style="width: 250px; height: 100vh; position: fixed;">
  <a href="../admin/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
    <span class="fs-4">🐾 Admin Panel</span>
  </a>
  <hr>
  <ul class="nav nav-pills flex-column mb-auto">
  <li><a href="/petGroomingMS/dashboard/admin/index.php" class="nav-link <?= $current_page == 'index.php' ? 'active' : 'text-white'; ?>">📊 Dashboard</a></li>
  <li><a href="/petGroomingMS/dashboard/admin/users.php" class="nav-link <?= $current_page == 'users.php' ? 'active' : 'text-white'; ?>">👤 Users</a></li>
  <li><a href="/petGroomingMS/dashboard/admin/pets.php" class="nav-link <?= $current_page == 'pets.php' ? 'active' : 'text-white'; ?>">🐶 Pets</a></li>
  <li><a href="/petGroomingMS/dashboard/admin/services.php" class="nav-link <?= $current_page == 'services.php' ? 'active' : 'text-white'; ?>">🛁 Services</a></li>
  <li><a href="/petGroomingMS/dashboard/admin/appointments.php" class="nav-link <?= $current_page == 'appointments.php' ? 'active' : 'text-white'; ?>">📅 Appointments</a></li>
  <li><a href="/petGroomingMS/dashboard/admin/payments.php" class="nav-link <?= $current_page == 'payments.php' ? 'active' : 'text-white'; ?>">💰 Payments</a></li>
  <li><a href="/petGroomingMS/dashboard/admin/reports.php" class="nav-link <?= $current_page == 'reports.php' ? 'active' : 'text-white'; ?>">📈 Reports</a></li>
</ul>

</div>

<style>
.bg-pink { background-color: #ff4d88; }
.nav-link.active { background-color: #fff; color: #ff4d88 !important; font-weight: 600; }
.nav-link:hover { background-color: #ff99bb; color: white !important; }

</style>

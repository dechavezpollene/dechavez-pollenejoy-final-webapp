<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-pink" style="width: 250px; height: 100vh; position: fixed;">
  <a href="../customer/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
    <span class="fs-4">🐾 Customer Panel</span>
  </a>
  <hr>
  <ul class="nav nav-pills flex-column mb-auto">
  <li><a href="/petGroomingMS/dashboard/customer/index.php" class="nav-link <?= $current_page == 'index.php' ? 'active' : 'text-white'; ?>">📊 Dashboard</a></li>
  <li><a href="/petGroomingMS/dashboard/customer/pets.php" class="nav-link <?= $current_page == 'pets.php' ? 'active' : 'text-white'; ?>">🐶 My Pets</a></li>
  <li><a href="/petGroomingMS/dashboard/customer/book_appointment.php" class="nav-link <?= $current_page == 'appointments.php' ? 'active' : 'text-white'; ?>">📅 Appointments</a></li>
</ul>
</div>

<style>
.bg-pink { background-color: #ff4d88; }
.nav-link.active { background-color: #fff; color: #ff4d88 !important; font-weight: 600; }
.nav-link:hover { background-color: #ff99bb; color: white !important; }

</style>

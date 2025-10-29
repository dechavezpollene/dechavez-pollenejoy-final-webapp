<?php
require_once '../../includes/auth.php';
require_once '../../includes/dbconn.php';
checkRole(['admin']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Pet Grooming</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      background-color: #fff7fa;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      margin: 0;
    }

    .main-content {
      margin-left: 260px;
      padding: 20px;
      max-width: calc(100vw - 260px);
      overflow-x: hidden;
      min-height: 100vh;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background: white;
    }

    .card h5 {
      color: #ff4d88;
      font-weight: bold;
    }

    .icon-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #ff4d88;
      color: white;
      font-size: 1.6rem;
    }

    .chart-container {
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 100%;
      height: 350px;
    }

    .chart-container canvas {
      width: 100% !important;
      height: 250px !important;
    }

    .chart-title {
      color: #ff4d88;
      font-weight: bold;
      text-align: center;
      margin-bottom: 10px;
    }

    @media (max-width: 992px) {
      .main-content {
        margin-left: 0;
        max-width: 100vw;
      }
    }
  </style>
</head>

<body>
  <?php include '../../includes/sidebar_admin.php'; ?>
  <?php include '../../includes/header.php'; ?>

  <div class="main-content">
    <h2 class="fw-bold mb-4 text-pink">📊 Admin Dashboard</h2>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto mb-2"><i class="bi bi-person-fill"></i></div>
          <h5>Users</h5>
          <h3 id="countUsers">0</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto mb-2" style="background-color:#ff6fa9;"><i class="bi bi-suit-heart-fill"></i></div>


          <h5>Pets</h5>
          <h3 id="countPets">0</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto mb-2"><i class="bi bi-calendar2-check-fill"></i></div>
          <h5>Appointments</h5>
          <h3 id="countAppointments">0</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <div class="icon-circle mx-auto mb-2"><i class="bi bi-cash-stack"></i></div>
          <h5>Payments</h5>
          <h3 id="countPayments">₱0</h3>
        </div>
      </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="chart-container">
          <h5 class="chart-title">Monthly Appointments Overview</h5>
          <canvas id="lineChart"></canvas>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="chart-container">
          <h5 class="chart-title">Service Popularity</h5>
          <canvas id="pieChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row g-4 mt-4">
      <div class="col-12">
        <div class="chart-container">
          <h5 class="chart-title">Monthly Revenue (₱)</h5>
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <script>
  // Load Dashboard Counts
  function loadCounts() {
    $.get("../../api/dashboard/summary.php", function(data) {
      let res = JSON.parse(data);
      $("#countUsers").text(res.users);
      $("#countPets").text(res.pets);
      $("#countAppointments").text(res.appointments);
      $("#countPayments").text("₱" + parseFloat(res.revenue).toFixed(2));
    });
  }

  //  Load Dashboard Charts
  function loadCharts() {
    $.get("../../api/dashboard/charts.php", function(data) {
      let res = JSON.parse(data);

      // Line Chart (Appointments)
      new Chart(document.getElementById("lineChart"), {
        type: "line",
        data: {
          labels: res.appointmentMonths,
          datasets: [{
            label: "Appointments",
            data: res.appointmentCounts,
            borderColor: "#ff4d88",
            backgroundColor: "#ff4d8844",
            tension: 0.3,
            fill: true
          }]
        },
        options: { responsive: true, maintainAspectRatio: false }
      });

      // Pie Chart (Service Popularity)
      new Chart(document.getElementById("pieChart"), {
        type: "pie",
        data: {
          labels: res.serviceNames,
          datasets: [{
            data: res.serviceCounts,
            backgroundColor: ["#ff4d88", "#ff80aa", "#ffc0cb", "#ff99cc", "#ffb6d5"]
          }]
        },
        options: { responsive: true, maintainAspectRatio: false }
      });

      // Bar Chart (Revenue)
      new Chart(document.getElementById("barChart"), {
        type: "bar",
        data: {
          labels: res.revenueMonths,
          datasets: [{
            label: "Revenue",
            data: res.revenueValues,
            backgroundColor: "#ff4d88"
          }]
        },
        options: { responsive: true, maintainAspectRatio: false }
      });
    });
  }

  $(document).ready(() => {
    loadCounts();
    loadCharts();
  });
  </script>
</body>
</html>

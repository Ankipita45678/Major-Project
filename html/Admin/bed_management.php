<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bed Management</title>

  <link rel="stylesheet" href="../../css/admin/bed_management.css"/>
  <link rel="stylesheet" href="../../css/admin/theme.css">
  <link rel="stylesheet" href="../../css/header_footer.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">



<!-- CSS -->
<link rel="stylesheet" href="../../css/admin/bed_management.css">

<!-- JS -->
<script src="../../js/admin/bed_management.js" defer></script>


  <script defer src="../../js/header_footer.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<body>
  <div class="page-wrapper">



<!-- (sidebar) container class -->
<div class="container">

  <aside class="sidebar collapsed">
      
      <!-- Profile Section -->
      <div class="profile-section">
          
          <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
          <p><span>ADMIN</span></p>
      </div>

      <!-- Navigation Menu -->
      <nav>
      <ul>
    <li><a href="admin_dashboard.php" data-label="Dashboard"><i class="material-icons icon1">dashboard</i><span> Dashboard </span></a></li>
    <li><a href="Departments.php" data-label="Departments"><i class="material-icons icon1">group_work</i><span> Departments </span></a></li>
    <li><a href="Doctors_portal.php" data-label="Doctor Portal"><i class="material-icons icon1">supervised_user_circle</i><span> Doctor Portal </span></a></li>
    <li><a href="Staffs_portal.php" data-label="Staff Portal"><i class="material-icons icon1">people_alt</i><span> Staff Portal </span></a></li>

    <li><a href="patients_admitted.php" data-label="Admitted Patients"><i class="material-icons icon1">event_note</i><span> Admitted Patients </span></a></li>
    <li><a href="appointments_booked.php" data-label="Appointments Booked"><i class="material-icons icon1">assignment</i><span> Appointments Booked </span></a></li>

    <li><a href="bed_management.php" data-label="Beds Availability"><i class="material-icons icon1">hotel</i><span> Beds Availability </span></a></li>
    <li><a href="Ambulance_records.php" data-label="Ambulance Status"><i class="material-icons icon1">airport_shuttle</i><span> Ambulance Status </span></a></li>
    <li><a href="Blood_bank_records.php" data-label="Blood Bank Records"><i class="material-icons icon1">opacity</i><span> Blood Bank Records </span></a></li>

    <li><a href="http://localhost/major-project/backend/logout.php" data-label="Logout"><i class="material-icons icon1">power_settings_new</i><span> Logout </span></a></li>
</ul>

        </nav>
      
  </aside>

      <!-- content class -->
      <main class="content">
          <header1>
              <button id="toggleMenu">☰</button>
              <h1>Manage Beds</h1>
          </header1>



<div class="bed-management-container">
  <form id="bed-form">
    <label for="department-select">Select Department:</label>
    <select id="department-select" name="department_id" required></select>

    <label for="bed-type">Select Bed Type:</label>
    <select id="bed-type" name="bed_type" required>
      <option value="">--Select Bed Type--</option>
      <option value="Normal Bed">Normal Bed</option>
      <option value="ICU Bed">ICU Bed</option>
      <option value="OT Bed">OT Bed</option>
      <option value="Emergency Bed">Emergency Bed</option>
    </select>

    <label for="total-beds">Total Beds:</label>
    <input type="number" id="total-beds" name="total_beds" min="0" required>

    <label for="available-beds">Available Beds:</label>
    <input type="number" id="available-beds" name="available_beds" min="0" required>

    <button type="submit" id="submit-btn">Submit</button>
    <button type="reset" id="reset-btn">Reset</button>
  </form>
  
  <br>

          <div id="bed-records-section" style="display: none;">
            <h3>Bed Records</h3>
            <table id="bed-records-table">
              <thead>
                <tr>
                  <th>Department ID</th>
                  <th>Bed Type</th>
                  <th>Total Beds</th>
                  <th>Available Beds</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="bed-records-body">
                <!-- JS will inject rows here -->
              </tbody>
            </table>
          </div>
</div>

<div class="bed-page-layout">

    <!-- Your existing form and table go here -->
  </div>
  <div id="bedChartsContainer" style="display: flex; flex-wrap: wrap; gap: 10px;"></div>


  </div>
</div>


<div id="notification-bar" style="display:none;  color: #000000; "></div>

<script src="../../js/admin/bed_management.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
      fetch("../../backend/Admin/bed_management_backend.php?action=get_bed_stats")
        .then(res => res.json())
        .then(data => {
          const grouped = {};

          data.forEach(item => {
            const dept = item.department_name;
            if (!grouped[dept]) grouped[dept] = [];

            grouped[dept].push({
              bed_type: item.bed_type,
              total: item.total_beds,
              available: item.available_beds
            });
          });

          const container = document.getElementById("bedChartsContainer");

          Object.entries(grouped).forEach(([department, beds], idx) => {
            const canvas = document.createElement("canvas");
            canvas.id = `chart_${idx}`;
            canvas.style.maxWidth = "500px";
            container.appendChild(canvas);

            const labels = beds.map(b => b.bed_type);
            const totalBeds = beds.map(b => b.total);
            const availableBeds = beds.map(b => b.available);

            new Chart(canvas, {
              type: "bar",
              data: {
                labels,
                datasets: [
                  {
                    label: "Total Beds",
                    data: totalBeds,
                    backgroundColor: "#0ea5e9",
                  },
                  {
                    label: "Available Beds",
                    data: availableBeds,
                    backgroundColor: "#22c55e",
                  }
                ]
              },
              options: {
                responsive: true,
                plugins: {
                  legend: {
                    position: "top",
                    labels: { color: "#374151", font: { weight: "600" } }
                  },
                  title: {
                    display: true,
                    text: `${department} - Bed Statistics`,
                    color: "#1f2937",
                    font: { size: 16, weight: "bold" }
                  }
                },
                scales: {
                  x: { ticks: { color: "#374151" } },
                  y: {
                    ticks: { color: "#374151" },
                    beginAtZero: true
                  }
                }
              }
            });
          });
        })
        .catch(err => console.error("Chart load failed", err));
    });

</script>

</body>
</html>

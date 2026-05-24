<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments Booked</title>

    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link rel="stylesheet" href="../../css/admin/appointments_booked.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <script defer src="../../js/header_footer.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/admin/appointments_booked.js" defer></script>
</head>
<body>

<div class="page-wrapper">
<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar collapsed">
        <div class="profile-section">
            <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
            <p><span>ADMIN</span></p>
            <p>ID: <?php echo $_SESSION['admin_id']; ?></p>
        </div>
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

    <!-- Main content -->
    <main class="content">
        <header1>
            <button id="toggleMenu">☰</button>
            <h1>Monitor Appointments</h1>
        </header1>


            <!-- Filter/Search Section -->
            <div class="filter-section-centered">
                <label for="startDate">Start Date :</label>
                <input type="date" id="startDate">
                <label for="endDate">End Date :</label>
                <input type="date" id="endDate">
                <button id="fetchBtn">Search</button>
            </div>
<!-- Near your appointments table -->
<form id="appointments-report-form" style="text-align:center; margin-top: 20px;">
    <input type="hidden" id="start-date" name="start">
    <input type="hidden" id="end-date" name="end">
    <button type="submit" id="generate-report" class="btn btn-primary">Generate Report</button>
</form>



        <div class="container1">

            <!-- Charts Section -->
                <div class="chart-section">
                    <div class="chart-container">
                        <h3 class="chart-title" id="title-chartType" style="display: none;">Online vs Physical</h3>
                        <canvas id="chartType"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3 class="chart-title" id="title-chartStatus" style="display: none;">Booking Status</h3>
                        <canvas id="chartStatus"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3 class="chart-title" id="title-chartDepartment" style="display: none;">Department-wise booking breakdown</h3>
                        <canvas id="chartDepartment"></canvas>
                    </div>
                </div>




            <!-- Table + Data -->
            <div id="loading"></div>
            <div id="message"></div>
            <table id="appointmentsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient Name</th>
                        <th>Doctor Name</th>
                        <th>Department</th>
                        <th>Time</th>
                        <th>Slot Number</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </main>
</div>
</div>

<script>
document.getElementById('appointments-report-form').addEventListener('submit', function(e) {
    const userStart = document.getElementById('startDate').value;
    const userEnd = document.getElementById('endDate').value;

    document.getElementById('start-date').value = userStart;
    document.getElementById('end-date').value = userEnd;
});
</script>


<script src="/major-project/js/admin/appointments_report.js"></script>

<script src="../../js/header_footer.js"></script>
<script>
document.getElementById('toggleMenu').addEventListener('click', function() {
    var sidebar = document.querySelector('.sidebar');
    var content = document.querySelector('.content');
    var header = document.querySelector('header');

    sidebar.classList.toggle('collapsed'); // Toggle sidebar

    // Adjust content dynamically based on sidebar state
    if (sidebar.classList.contains('collapsed')) {
        content.style.marginLeft = "1%";
        content.style.width = "calc(100% - 1%)";
        header.style.marginLeft = "1%";
    } else {
        content.style.marginLeft = "7%";
        content.style.width = "calc(100% - 7%)";
        header.style.marginLeft = "8%";
    }
});

// Add the 'collapsed' class to the sidebar when the page loads
window.addEventListener('load', function() {
    var sidebar = document.querySelector('.sidebar');
    sidebar.classList.add('collapsed'); // Ensure the sidebar is collapsed by default
});
</script>

</body>
</html>

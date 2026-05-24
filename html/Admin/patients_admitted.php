<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Checking</title>

    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="../../css/admin/patients_admitted.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/admin/patients_admitted.js" defer></script>
    <script defer src="../../js/header_footer.js"></script>


</head>
<body>

<div class="page-wrapper">


<!-- (sidebar) container class -->
<div class="container">

    <aside class="sidebar collapsed">
        
        <!-- Profile Section -->
        <div class="profile-section">
            <br>
            <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
            <p><span>ADMIN</span></p>
            <p>ID: <?php echo $_SESSION['admin_id']; ?></p>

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
            <h1>Patients Information</h1>
        </header1>

    <div class="container1">
        <!-- Top Section: Pie Chart + Patient Details Side by Side -->
        <div class="top-section">
            <!-- Pie Chart -->
            <div id="pieChartContainer">
                <h2>Patients Admitted </h2> <br>
                <canvas id="pieChart"></canvas>
            </div>

            <!-- Patient Details -->
            <div id="patientDetailsSection">
                
                <label for="patientIdInput">Enter Patient ID:</label>
                <input type="text" id="patientIdInput" placeholder="Enter Patient ID">
                <button onclick="fetchPatientDetails()">Get Patient Details</button>
                <div id="patientInfo"></div>
            </div>
        </div>

<div class="table-container">
    <input type="text" id="patientSearchInput" placeholder="Search by Patient ID or Name...">
    <table id="minimalPatientsTable">
        <thead>
            <tr>
                <th>Patient ID</th>
                <th>User ID</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Email</th>
                <th>Profile Photo</th>
                <th>Is Admitted?</th>
            </tr>
        </thead>
        <tbody id="minimalPatientsTableBody"></tbody>
    </table>
</div>




</html>

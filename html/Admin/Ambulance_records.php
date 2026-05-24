<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Ambulance</title>

    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="../../css/admin/Ambulance_records.css">
    <script defer src="../../js/header_footer.js"></script>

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
            <h1>Track Ambulance Record</h1>
        </header1>
    <main>
        <br>
    <div id="records-container">

        <!-- Available Section -->
        <div class="status-section available">
            <h2 class="section-title-available">Available Ambulances</h2>
            <table class="ambulance-table">
                <thead>
                    <tr>
                        <th class="available-th">Ambulance ID</th>
                        <th class="available-th">Car Number</th>
                        <th class="available-th">Vehicle Number</th>
                        <th class="available-th">Status</th>
                        <th class="available-th">Dispatch Address</th>
                        <th class="available-th">Created At</th>
                        <th class="available-th">Updated At</th>
                    </tr>
                </thead>
                <tbody id="available-body">
                    <!-- JS injects rows here -->
                </tbody>
            </table>
        </div>

        <!-- Dispatched Section -->
        <div class="status-section dispatched">
            <h2 class="section-title-dispatched">Dispatched Ambulances</h2>
            <table class="ambulance-table">
                <thead>
                    <tr>
                        <th class="dispatched-th">Ambulance ID</th>
                        <th class="dispatched-th">Car Number</th>
                        <th class="dispatched-th">Vehicle Number</th>
                        <th class="dispatched-th">Status</th>
                        <th class="dispatched-th">Dispatch Address</th>
                        <th class="dispatched-th">Created At</th>
                        <th class="dispatched-th">Updated At</th>
                    </tr>
                </thead>
                <tbody id="dispatched-body">
                    <!-- JS injects rows here -->
                </tbody>
            </table>
        </div>

        <!-- Maintenance Section -->
        <div class="status-section maintenance">
            <h2 class="section-title-maintenance">Under Maintenance</h2>
            <table class="ambulance-table">
                <thead>
                    <tr>
                        <th class="maintenance-th">Ambulance ID</th>
                        <th class="maintenance-th">Car Number</th>
                        <th class="maintenance-th">Vehicle Number</th>
                        <th class="maintenance-th">Status</th>
                        <th class="maintenance-th">Dispatch Address</th>
                        <th class="maintenance-th">Created At</th>
                        <th class="maintenance-th">Updated At</th>
                    </tr>
                </thead>
                <tbody id="maintenance-body">
                    <!-- JS injects rows here -->
                </tbody>
            </table>
        </div>


        <div id="chart-container" style="max-width: 500px; margin: 40px auto;">
            <canvas id="ambulancePieChart"></canvas>
        </div>


    </div>

</main>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../../js/admin/Ambulance_records.js"></script>
</body>
</html>

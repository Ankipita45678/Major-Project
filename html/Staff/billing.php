<?php include '../../backend/Staff/get_Staff_info.php'; ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Records</title>

    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/staff/billing.css">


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
            <br><br>
            <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
            <p><?php echo $full_name; ?><br><span>STAFF</span></p>
        </div>

        <!-- Navigation Menu -->
        <nav>
        <ul>
    <li><a href="staff_dashboard.php" data-label="Dashboard"><i class="uil uil-create-dashboard icon1"></i><span> Dashboard </span></a></li>

    <li><a href="patient_history.php" data-label="Patients History"><i class="uil uil-notes icon1"></i><span> Patients History </span></a></li>
    <li><a href="set_appoin.php" data-label="Manage Appointments"><i class="uil uil-schedule icon1"></i><span> Manage Appointments </span></a></li>
    <li><a href="billing.php" data-label="Billing Records"><i class="uil uil-bill icon1"></i><span> Billing Records </span></a></li>
    <li><a href="medical_records.php" data-label="Patient Medical Records"><i class="uil uil-prescription-bottle icon1"></i><span> Patient Medical Records </span></a></li>
    <li><a href="Bed_allocation.php" data-label="Bed Allocation"><i class="uil uil-bed-double icon1"></i><span> Bed Allocation </span></a></li>
    <li><a href="ambulance.php" data-label="Ambulance Status"><i class="uil uil-ambulance icon1"></i><span> Ambulance Status </span></a></li>
    <li><a href="blood_inventory.php" data-label="Blood Bank"><i class="uil uil-tear icon1"></i><span> Blood Bank </span></a></li>

    <li><a href="../../backend/logout.php" data-label="Logout"><i class="uil uil-signout icon1"></i><span> Logout </span></a></li>
</ul>

        </nav>

        
    </aside>

    <!-- content class -->
    <main class="content">
        <header1>
            <button id="toggleMenu">☰</button>
            <h1>Billing Records</h1>
        </header1>

        <div id="searchContainer">
        <input type="text" id="searchInput" placeholder="Search by patient name or date (YYYY-MM-DD)" autocomplete="off">
        <ul id="suggestionsList"></ul>
    </div>

    <table id="billingTable">
        <thead>
            <tr>
                <th class="sortable" data-key="payment_id">Payment ID</th>
                <th class="sortable" data-key="patientName">Patient Name</th>
                <th class="sortable" data-key="doctorName">Doctor Name</th>
                <th class="sortable" data-key="appointment_date">Appointment Date</th>
                <th class="sortable" data-key="slot_time">Time</th>
                <th class="sortable" data-key="amount_paid">Amount Paid</th>
                <th class="sortable" data-key="payment_status">Status</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <script src="../../js/staff/billing.js"></script>


</body>
</html>




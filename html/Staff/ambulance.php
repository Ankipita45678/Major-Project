<?php include '../../backend/Staff/get_Staff_info.php'; ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff | Ambulance Management</title>
    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link rel="stylesheet" href="/major-project/css/staff/ambulance.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">

    <script defer src="../../js/header_footer.js"></script>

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
            <h1>Ambulance Management</h1>
            </header1>



            <div id="notification">
            </div>

                <div id="ambulance-container">
                    <h2>Ambulance Management</h2>

                    <!-- Add/Edit Ambulance Form -->
                    <form id="add-ambulance-form">
                        <label for="vehicle_number">Vehicle Number</label>
                        <input type="text" id="vehicle_number" name="vehicle_number" required>

                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="available">Available</option>
                            <!-- <option value="dispatched">Dispatched</option> -->
                            <option value="under_maintenance">Under Maintenance</option>
                        </select>

                        <input type="hidden" id="ambulance_id" name="ambulance_id">
                        <button type="submit">Add Ambulance</button>
                    </form>

                    <!-- Dispatch Ambulance -->
                    <form id="dispatch-form">
                        <label for="dispatch_car_number">Car Number</label>
                        <select id="dispatch_car_number" name="dispatch_car_number"></select>

                        <label for="dispatch_vehicle_number">Vehicle Number</label>
                        <input type="text" id="dispatch_vehicle_number" name="dispatch_vehicle_number" readonly>

                        <label for="dispatch_address">Dispatch Address</label>
                        <input type="text" id="dispatch_address" name="dispatch_address">

                        <button type="submit">Dispatch</button>
                    </form>
                
                    </div>
        <!-- Display Table -->
        <div id="ambulance-list"></div>



    <script src="/major-project/js/staff/ambulance.js"></script>
</body>
</html>

<?php include '../../backend/Staff/get_Staff_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff | Blood Bank Management</title>

    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link rel="stylesheet" href="../../css/staff/blood_inventory.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    

    <script defer src="../../js/header_footer.js"></script>
    <script defer src="../../js/staff/blood_inventory.js"></script>
</head>
<body>

<div class="page-wrapper">


<!-- (sidebar) container class -->
<div class="container">
        <aside class="sidebar collapsed">
            
            <!-- Profile Section -->
            <div class="profile-section">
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
                    <h1>Blood Request Management</h1>
                </header1>
            

            <div id="notification" class="notification hidden"></div>


        <div class="blood-management-container">

            <div class="blood-request-section" >
                <h2>Add Blood Request </h2>
                <form id="bloodRequestForm">
                    <label>Patient ID:
                    <input type="number" name="patient_id" required placeholder="Enter Patient ID">
                    </label>
                    <div id="patientNameDisplay" style="font-weight: 600; margin-top: 5px;"></div>

                    <label>Blood Group:
                    <select name="blood_group" required>
                        <option value="">Select Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        </select>

                    </label>

                    <label>Quantity (units):
                    <input type="number" name="quantity" min="1" required placeholder="Enter quantity">
                    </label>

                    <label>Status:
                    <select name="status" id="statusDropdown" required disabled>
                        <option value="pending" selected>Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="fulfilled">Fulfilled</option>
                    </select>
                    </label>


                    <button type="submit">Submit Blood Request</button>
                </form>
                </div>
                <div class="blood-request-section">
                <h3>Records</h3>
                <div id="bloodRequestsTable"></div>
            </div>
        </div>

    </main>
</div>


</body>
</html>


<?php include '../../backend/Staff/get_Staff_info.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff | Patient History</title>

    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link rel="stylesheet" type="text/css" href="../../css/staff/patient_history.css">

    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <script src="../../js/staff/patient_history.js"></script>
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
            <h1>Patient Management</h1>
        </header1>


        <div class="container1">
    <form id="patient-history-form">
        <!-- Patient Info Section -->
        <div class="card">
            <h3 class="card-title">Patient Info</h3>
            <div class="row">
                <div class="field">
                    <label>Patient ID</label>
                    <input type="text" id="patient_id" name="patient_id" required>
                </div>
                <div class="field">
                    <label>&nbsp;</label>
                    <button type="button" id="fetch-patient" class="action-btn">Fetch Patient</button>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Name</label>
                    <input type="text" id="patient_name" readonly>
                </div>
                <div class="field">
                    <label>Phone</label>
                    <input type="text" id="patient_phone" readonly>
                </div>
            </div>
        </div>

        <!-- Doctor Selection Section -->
        <div class="card">
            <h3 class="card-title">Doctor Assignment</h3>
            <div class="row">
                <div class="field">
                    <label>Department</label>
                    <select id="department_select">
                        <option value="">-- Select Department --</option>
                    </select>
                </div>
                <div class="field">
                    <label>Doctor</label>
                    <select id="doctor_select" disabled>
                        <option value="">-- Select Doctor --</option>
                    </select>
                </div>
                <div class="field">
                    <label>Doctor Name</label>
                    <input type="text" id="doctor_name_display" readonly>
                </div>
            </div>
            <!-- Hidden doctor ID input -->
            <input type="hidden" name="doctor_id" id="doctor_id">
        </div>

        <!-- Medical Record Section -->
        <div class="card">
            <h3 class="card-title">Medical Record</h3>
            <div class="row">
                <div class="field">
                    <label>Disease</label>
                    <input type="text" name="disease" required>
                </div>
                <div class="field">
                    <label>Admission Date</label>
                    <input type="date" name="admission_date" required>
                </div>
                <div class="field">
                    <label>Discharge Date</label>
                    <input type="date" name="discharge_date">
                </div>
            </div>
            <div class="row">
                <div class="field full-width">
                    <label>Notes</label>
                    <textarea name="notes"></textarea>
                </div>
            </div>
            <input type="hidden" name="history_id" id="history_id">
        </div>

        <!-- Submit -->
        <div class="action-bar">
            <button type="submit">💾 Save Record</button>
        </div>
    </form>

    <!-- Records Table -->
    <div class="card">
        <h3 class="card-title">Previous Records</h3>
        <table id="history-table">
            <thead>
                <tr>
                    <th>History ID</th>
                    <th>Doctor ID</th>
                    <th>Doctor Name</th>
                    <th>Disease</th>
                    <th>Admission</th>
                    <th>Discharge</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>


</body>
</html>

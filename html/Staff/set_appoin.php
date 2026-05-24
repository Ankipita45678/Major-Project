<?php
require_once '../../backend/db_connection.php';
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Capture errors as JSON
set_exception_handler(function ($e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
});

set_error_handler(function ($severity, $message, $file, $line) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "$message in $file on line $line"]);
    exit;
});
file_put_contents("debug_log.txt", json_encode($_POST) . PHP_EOL . file_get_contents("php://input"), FILE_APPEND);


?>

<?php include '../../backend/Staff/get_Staff_info.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff | Appointment Slot </title>

    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link rel="stylesheet" href="../../css/staff/set_appoin.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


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
            <h1> Doctors Appointment Scheduler</h1>
        </header1>




<div class="scheduler-container">
    <div class="scheduler-card">
        <h2><i class="fas fa-calendar-plus"></i> Doctor Slot Scheduler</h2>

        <form id="slotForm" class="form-grid">
            <div class="form-pair">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                </select>
            </div>

            <div class="form-pair">
                <label for="doctor">Doctor</label>
                <select id="doctor" name="doctor_id" required>
                    <option value="">Select Doctor</option>
                </select>
            </div>

            <div class="form-pair">
                <label for="slot_date">Date</label>
                <input type="date" id="slot_date" name="slot_date" required>
            </div>

            <div class="form-pair">
                <label for="start_time">Start Time</label>
                <select id="start_time" name="start_time" required></select>
            </div>

            <div class="form-pair">
                <label for="end_time">End Time</label>
                <select id="end_time" name="end_time" required></select>
            </div>

            <div class="slot-info">
                <p><strong>Slot Duration:</strong> 30 minutes</p>
                <p id="slotCountDisplay">Total Slots: 0</p>
            </div>

            <button type="submit" class="primary-btn">
                <i class="fas fa-plus-circle"></i> Create Slot
            </button>
        </form>
        </div>
        <div class="scheduler-card1">
        <div class="existing-slots">
            <h3><i class="fas fa-calendar-alt"></i> Existing Slots</h3>
            <table id="slotTable">
            <thead>
                <tr>
                    <th>Slot Time</th>
                    <th>Slot Number</th>
                    <th>Booked Slots</th>
                    <th><b>Available Slots</b></th> <!-- new column -->
                    <th>Actions</th>
                </tr>
            </thead>

                <tbody></tbody>
            </table>
        </div>
    </div>
</div>




    <script src="../../js/staff/set_appoin.js"></script>

</body>
</html>

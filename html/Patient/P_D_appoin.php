<?php require_once("../../backend/Patient/get_patient_info.php"); ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>


<!-- STYLESHEETS --><!-- STYLESHEETS --><!-- STYLESHEETS -->
    <link rel="stylesheet" href="../../css/patient/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../../css/patient/P_D_appoin.css">



<!-- SCRIPTS --><!-- SCRIPTS --><!-- SCRIPTS --><!-- SCRIPTS -->
    <script defer src="../../js/header_footer.js"></script>
    <script src="../../js/patient/P_D_appoin.js"></script>


    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

</head>
<body>



<div class="page-wrapper">

<!-- (sidebar) container class -->
<div class="container">

    <aside class="sidebar collapsed">
        <div class="profile-section">
            <br>
            <form method="POST" action="../../backend/Patient/upload_photo.php" enctype="multipart/form-data">
                <input type="file" id="uploadPhoto" name="photo" accept="image/*" onchange="this.form.submit();" hidden>
                <label for="uploadPhoto">
                <img id="profileImage" src="../../uploads/<?php echo htmlspecialchars($patient['profile_image'] ?? 'default-profile.png'); ?>" alt="Profile">

                </label>
            </form>
            <p><?php echo $full_name; ?><br><span>PATIENT</span></p>
            <p> ID: <?php echo $_SESSION['patient_id']; ?></p>
        </div>

        <nav>
        <ul>
            <li><a href="patient_dashboard.php" data-label="Dashboard"><i class="uil uil-estate"></i><span> Dashboard </span></a></li>
            <li><a href="P_D_appoin.php" data-label="Appointments"><i class="uil uil-schedule"></i><span> Appointments </span></a></li>
            <li><a href="prescription.php" data-label="Medical Record"><i class="uil uil-folder-open"></i><span> Medical Record </span></a></li>
            <li><a href="recipt.php" data-label="Billing"><i class="uil uil-credit-card"></i><span> Billing </span></a></li>
            <li><a href="chat.php" data-label="Chat"><i class="uil uil-comment-alt-lines"></i><span> Chat </span></a></li>
            <li><a href="profile.php" data-label="Settings"><i class="uil uil-setting"></i><span> Settings </span></a></li>
            <br>
            <li><a href="ambulance.php" data-label="Ambulance"><i class="uil uil-ambulance"></i><span> Ambulance </span></a></li>
            <li><a href="../../backend/logout.php" data-label="Logout"><i class="uil uil-signout"></i><span> Logout </span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- content class -->
    <main class="content">
        <header1>
            <button id="toggleMenu">☰</button>
            <h1>Book Doctor's Appointment</h1>
        </header1>


<div class="container1">

    <form id="appointmentForm">
        <div class="form-group">
            <label for="department">Select Department:</label>
            <select id="department" name="department" required>
                <option value="">-- Choose Department --</option>
            </select>
        </div>
        <div class="form-group">
            <label for="doctor">Select Doctor:</label>
            <select id="doctor" name="doctor" required>
                <option value="">-- Choose Doctor --</option>
            </select>
        </div>
        <div class="form-group">
            <label for="appointment_date">Select Date:</label>
            <input type="date" id="appointment_date" name="appointment_date" required>
        </div>
        <div class="form-group">
            <label for="slot_id">Available Time Slots:</label>
            <select id="slot_id" name="slot_id" required>
                <option value="">-- Choose Slot --</option>
            </select>
        </div>
        <div class="form-group">
            <label for="slot_number">Select Slot Number:</label>
            <select id="slot_number" name="slot_number" required>
                <option value="">-- Choose --</option>
            </select>
        </div>
        <!-- NEW FIELD TO SHOW SLOT TIME BASED ON SLOT NUMBER -->
        <div class="form-group">
            <label for="slot_time_display">Slot Time:</label>
            <input type="text" id="slot_time_display" readonly>
        </div>
        <div class="form-group">
            <label for="type">Appointment Type:</label>
            <select id="type" name="type" required>
                <option value="Physical">Physical</option>
                <option value="Online">Online</option>
            </select>
        </div>
        <div class="form-group">
            <label for="patient_id">Patient ID:</label>
            <input type="text" id="patient_id" name="patient_id" value="<?= htmlspecialchars($patient_id) ?>" readonly>
        </div>

        <button type="submit">Book Appointment</button>
    </form>

    <div id="bookingStatus"></div>

    <h2>Upcoming Appointments</h2>
<table id="upcomingTable">
    <thead>
        <tr>
        <th>Appointment ID</th> <!-- New column -->
            <th>Date</th>
            <th>Time</th>
            <th>Doctor</th>
            <th>Slot</th>
            <th>Type</th>
            <th>Status</th>
            <th>Room ID</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<br><br>

<h2>Previous Appointments</h2>
<table id="pastTable">
    <thead>
        <tr>
        <th>Appointment ID</th> <!-- New column -->
            <th>Date</th>
            <th>Time</th>
            <th>Doctor</th>
            <th>Slot</th>
            <th>Type</th>
            <th>Status</th>
            <th>Room ID</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<br><br>

<h2>Cancelled Appointments</h2>
<table id="cancelledTable">
    <thead>
        <tr>
        <th>Appointment ID</th> <!-- New column -->
            <th>Date</th>
            <th>Time</th>
            <th>Doctor</th>
            <th>Slot</th>
            <th>Type</th>
            <th>Status</th>
            <th>Room ID</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

</div>

<script src="https://cdn.botpress.cloud/webchat/v3.0/inject.js" defer></script>
    <script src="https://files.bpcontent.cloud/2025/05/12/17/20250512173912-WD9A45LB.js" defer></script>
</body>
</html>

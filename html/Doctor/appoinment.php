<?php include '../../backend/Doctor/doctor_dashboard_backend.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../css/Doctor/appointment.css">
    <link rel="stylesheet" href="../../css/Doctor/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">

        <!-- Custom JS -->
    <script defer src="../../js/header_footer.js"></script>
    <script src="../../js/doctor/appointment.js"></script>
    

</head>
<body>


<div class="page-wrapper">

    <div class="container">
    <!-- (sidebar) container class --> <!-- (sidebar) container class --> <!-- (sidebar) container class -->

        <aside class="sidebar collapsed">
        <div class="profile-section">
                <br>
            <img id="profileImage" src="../../uploads/<?php echo htmlspecialchars($profile_image ?? 'default-profile.png'); ?>" alt="Profile">
            <p><?php echo htmlspecialchars($full_name); ?></p>
            <p>Doctor ID: <?php echo $_SESSION['doctor_id']; ?></p>
            </div>
            <nav>
            <ul>
    <li><a href="doctor_dashboard.php" data-label="Dashboard"><i class="material-icons">dashboard</i><span> Dashboard </span></a></li>
    <li><a href="appoinment.php" data-label="Appointments"><i class="material-icons">event</i><span> Appointments </span></a></li>
    <li><a href="Econsult.php" data-label="E Consultancy"><i class="material-icons">video_call</i><span> E Consultancy </span></a></li>
    <li><a href="patient_history.php" data-label="Patient History"><i class="material-icons">folder_open</i><span> Patient History </span></a></li>
    <li><a href="../../backend/logout.php" data-label="Logout"><i class="material-icons">logout</i><span> Logout </span></a></li>
</ul>

            </nav>
        </aside>

        <main class="content">
                <header1>
                    <button id="toggleMenu">☰</button>
                    <h1>APPOINTMENTS SCHEDULED </h1>
                </header1>

<!-------------------------------------------------------------------------------------->




<div class="container1">
        <h2>Appointments</h2>
        <input type="hidden" id="doctor-id" value="<?php echo $_SESSION['doctor_id']; ?>">

        <!-- Date Picker -->
        <div class="date-input">
            <label for="appointment-date">Select Date:</label>
            <input type="date" id="appointment-date" name="appointment-date">
        </div>

        <!-- Appointments Table -->
        <table id="appointments-table">
            <thead>
                <tr>
                    <th>Appointment Id</th>
                    <th>Appointment Date</th> <!-- 👈 Add this in your HTML table -->
                    <th>Slot ID</th>
                    <th>Slot Number</th>
                    <th>Slot Time</th>
                    <th>Type</th>
                    <th>Room ID</th>
                    <th>Patient Name</th>
                    <th>Patient Photo</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <!-- JS will populate rows here -->
            </tbody>
        </table>
    </div>




<!-------------------------------------------------------------------------------------->


        </main>
    </div>
</div>

<script>
        const doctor_id = <?php echo json_encode($doctor_id); ?>;
    </script>

    
</body>
</html>

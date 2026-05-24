<?php include '../../backend/Doctor/doctor_dashboard_backend.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient History</title>
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../css/Doctor/theme.css">
    <link rel="stylesheet" href="../../css/Doctor/patient_history.css" />
    <link rel="stylesheet" href="../../css/header_footer.css">
        <!-- Custom JS -->
    <script defer src="../../js/header_footer.js"></script>
    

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
                    <h1>PATIENT HISTORY </h1>
                </header1>

<!-------------------------------------------------------------------------------------->

    <div class="container1">

        <div class="content-wrapper">
            <!-- Left side - 30% -->
            <div class="left-side">
                <h2>Select Appointment Date</h2>
                <form id="dateForm">
                <input type="date" id="appointment_date" required />
                <button type="submit">Show Patients</button>
                </form>

                <div id="patientList" class="patient-list">
                <!-- Patient cards will be injected here -->
                </div>
            </div>

            <!-- Right side - 70% -->
            <div class="right-side">

                    <h1>Patient History Lookup</h1>
                        <form id="searchForm">
                            <input type="text" id="patient_id" name="patient_id" placeholder="Enter Patient ID" required />
                            <button type="submit">Search</button>
                        </form>

                        <div id="patientInfo" class="section hidden">
                            <h2>General Information</h2>
                            <div class="patient-info-container">
                                <div class="info-photo">
                                    <img id="photo" src="" alt="Patient Photo" />
                                </div>   
                                <div class="info-text">
                                    <p><strong>Name:</strong> <span id="name"></span></p>
                                    <p><strong>Phone:</strong> <span id="phone"></span></p>
                                    <p><strong>DOB:</strong> <span id="dob"></span></p>
                                    <p><strong>Gender:</strong> <span id="gender"></span></p>
                                    <p><strong>Address:</strong> <span id="address"></span></p>
                                    <p><strong>Blood Group:</strong> <span id="blood_group"></span></p>
                                </div>
                            </div>
                        </div>


                <div id="medicalReports" class="section hidden">
                    <h2>Medical Reports</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date Uploaded</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="reportTableBody"></tbody>
                    </table>
                </div>

                <div id="lastVisited" class="section hidden">
                    <h2>Completed Appointments</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>

                            </tr>
                        </thead>
                        <tbody id="visitTableBody"></tbody>
                    </table>
                </div>

                <div id="result"></div>
            </div>
        </div>


    </div>

    <script src="../../js/doctor/patient_history.js"></script>
</body>
</html>

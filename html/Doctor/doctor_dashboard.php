<?php include '../../backend/Doctor/doctor_dashboard_backend.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/Doctor/doctor.css">
    <link rel="stylesheet" href="../../css/Doctor/theme.css">
    <link rel="stylesheet" href="../../css/Doctor/doc_dash.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="../../js/header_footer.js"></script>

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <title>Doctor Homepage</title>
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
                <h1>Doctor Homepage</h1>
            </header1>


            <section class="welcome">
                <div class="welcome-content">
                    <img src="https://einfosoft.com/templates/admin/cliniva/source/light/assets/images/pages/welcome.png" alt="Welcome Image">
                    <div class="text-content">
                        <h3>Welcome back,</h3><br>
                        <h1><span><?php echo $full_name; ?> !</span></h1>
                        <br>
                         <p>We are delighted to have you here. Thank You !</p>
                    </div>
                </div>
            </section>
            <br>
        
            <section class="rules-responsibilities">
              <div class="container_1">

                <!-- Top Highlights -->
                <div class="top-highlight">
                  <div class="highlight-card">
                    <i class="fas fa-user-md"></i>
                    <h4>Skilled Professional</h4>
                    <p>Excellence in every diagnosis and decision.</p>
                  </div>
                  <div class="highlight-card">
                    <i class="fas fa-microscope"></i>
                    <h4>Critical Expertise</h4>
                    <p>Ready to act when seconds matter.</p>
                  </div>
                  <div class="highlight-card">
                    <i class="fas fa-shield-virus"></i>
                    <h4>COVID Warrior</h4>
                    <p>Frontline strength in crisis situations.</p>
                  </div>
                  <div class="highlight-card">
                    <i class="fas fa-hand-holding-heart"></i>
                    <h4>Patient First</h4>
                    <p>Relentless commitment to patient well-being.</p>
                  </div>
                </div>

                <!-- Rules Section -->
                <div class="box">
                  <h3><i class="fas fa-clipboard-list"></i> Hospital Rules & Guidelines</h3>
                  <ul class="styled-list">
                    <li>Doctors must report for duty on time and update the system regularly</li>
                    <li>Maintain proper hygiene, professional attire, and ID badges</li>
                    <li>Ensure every patient's diagnosis and prescription is updated in their records</li>
                    <li>Respect patient confidentiality and handle medical records securely.</li>
                    <li>Coordinate with nursing and admin staff for seamless service.</li>
                    <li>Emergency cases must be prioritized regardless of appointment queue.</li>
                  </ul>
                </div>

                <div class="box">
                <!-- Responsibilities -->
                <h3><i class="fas fa-notes-medical"></i> Doctor's Responsibility</h3>
                <div class="grid-4">
                  <div class="card">
                    <i class="fas fa-stethoscope icon"></i>
                    <h4>Patient Care</h4>
                    <p>Diagnose and treat patients with professionalism and compassion.</p>
                  </div>
                  <div class="card">
                    <i class="fas fa-users icon"></i>
                    <h4>Team Coordination</h4>
                    <p>Attend daily meetings and collaborate with other departments.</p>
                  </div>
                  <div class="card">
                    <i class="fas fa-prescription icon"></i>
                    <h4>Prescriptions</h4>
                    <p>Prescribe medicines and advise relevant diagnostic tests.</p>
                  </div>
                  <div class="card">
                    <i class="fas fa-laptop-medical icon"></i>
                    <h4>Medical Records</h4>
                    <p>Update patient history, referrals, and test results regularly.</p>
                  </div>
                </div>
                </div>

                 <div class="box">
                  <h3><i class="fas fa-clipboard-list"></i> Health Tips for Doctors</h3>
                  <ul class="styled-list">
                    <li>Stay hydrated during long shifts.</li>
                    <li>Take short walks and stretch every few hours.</li>
                    <li>Use N95 masks in high-risk zones.</li>
                    <li>Get enough sleep between shifts.</li>
                  </ul>
                </div>


                <div class = "box">
                <!-- Emergency Protocol -->
                <h3><i class="fas fa-ambulance"></i> Emergency Tips </h3>
                <div class="grid-3">
                  <div class="card red">
                    <i class="fas fa-stopwatch icon"></i>
                    <h4>Quick Response</h4>
                    <p>Respond within 5 minutes to any emergency code alert.</p>
                  </div>
                  <div class="card red">
                    <i class="fas fa-user-nurse icon"></i>
                    <h4>Team Mobilization</h4>
                    <p>Notify ER head and form a team for immediate action.</p>
                  </div>
                  <div class="card red">
                    <i class="fas fa-file-medical icon"></i>
                    <h4>Documentation</h4>
                    <p>Submit emergency report within 2 hours post-treatment.</p>
                  </div>
                </div>
                </div>
              </div>
            </section>


    </main>
  </div>
</div>










<script src="../../js/doctor/doctor.js"></script>
</body>
</html>
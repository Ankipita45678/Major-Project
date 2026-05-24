<?php include '../../backend/Staff/get_Staff_info.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff | Homepage</title>

    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link rel="stylesheet" href="../../css/staff/dashboard.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <script defer src="../../js/header_footer.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="page-wrapper">

    <!-- Sidebar Container -->
    <div class="container">

        <aside class="sidebar collapsed">
            <br>
            <div class="profile-section">
                <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
                <p><?php echo $full_name; ?><br><span>STAFF</span></p>
            </div>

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

        <!-- Main Content -->
        <main class="content">
            <header1>
                <button id="toggleMenu">☰</button>
                <h1>Staff Homepage</h1>
            </header1>
            <br><br>

            <div class="staff-homepage">
 
 





            
            <!-- Welcome Section -->
  <section class="welcome-banner">
    <div class="welcome-content">
      <h1>Welcome Back, <span><?php echo $first_name . ' ' . $last_name; ?></span></h1>
      <p>Dedicated to Care. Committed to Excellence.</p>
    </div>
    <img src="../../images/staffs.png" alt="Doctors Illustration" class="doctor-image">
  </section>

  <!-- Highlights Section -->
  <section class="highlights">
    <div class="highlight-card">
      <i class="uil uil-file-medical"></i>
      <h3>Skilled Professional</h3>
      <p>Excellence in every diagnosis and decision.</p>
    </div>
    <div class="highlight-card">
      <i class="uil uil-user-md"></i>
      <h3>Critical Expertise</h3>
      <p>Ready to act when seconds matter.</p>
    </div>
    <div class="highlight-card">
      <i class="uil uil-ambulance"></i>
      <h3>COVID Warrior</h3>
      <p>Frontline strength in crisis situations.</p>
    </div>
    <div class="highlight-card">
      <i class="uil uil-bed"></i>
      <h3>Patient First</h3>
      <p>Relentless commitment to patient well-being.</p>
    </div>
  </section>

  <!-- Staff Rules -->
  <section class="rules-guidelines">
    <h2>Staff Rules & Guidelines</h2>
    <ul>
      <li>Be punctual and present during shifts.</li>
      <li>Maintain complete confidentiality.</li>
      <li>Wear identification at all times.</li>
      <li>Keep patient records updated accurately.</li>
      <li>Adhere strictly to hygiene and safety.</li>
      <li>Use resources with responsibility.</li>
      <li>Treat everyone with dignity and respect.</li>
      <li>Follow emergency procedures precisely.</li>
    </ul>
  </section>

  <!-- Holiday Calendar -->
  <section class="holiday-section">
    <h2>Holiday Calendar</h2>
    <div class="holiday-grid">
      <div class="holiday-card national">
        <h3>Republic Day</h3><p>26th January</p><span class="badge">National</span>
      </div>
      <div class="holiday-card national">
        <h3>Independence Day</h3><p>15th August</p><span class="badge">National</span>
      </div>
      <div class="holiday-card national">
        <h3>Gandhi Jayanti</h3><p>2nd October</p><span class="badge">National</span>
      </div>
      <div class="holiday-card national">
        <h3>Good Friday</h3><p>Date Varies</p><span class="badge">National</span>
      </div>
      <div class="holiday-card religious">
        <h3>Diwali</h3><p>Date Varies</p><span class="badge">Religious</span>
      </div>
      <div class="holiday-card religious">
        <h3>Christmas</h3><p>25th December</p><span class="badge">Religious</span>
      </div>
      <div class="holiday-card religious">
        <h3>Eid</h3><p>Date Varies</p><span class="badge">Religious</span>
      </div>
      <div class="holiday-card religious">
        <h3>Durga Puja</h3><p>Date Varies</p><span class="badge">Religious</span>
      </div>
    </div>
  </section>
</div>

        </main>

    </div>
</div>

</body>
</html>

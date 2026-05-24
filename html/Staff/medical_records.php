<?php include '../../backend/Staff/get_Staff_info.php'; ?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records</title>

    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/staff/medical_records.css">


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
            <h1>Upload Medical Records</h1>
        </header1>

  <div id="message" class="message-area"></div>

  <div class="upload-container">
    <form id="medicalRecordForm" action="../../backend/Staff/medical_records_backend.php" method="POST" enctype="multipart/form-data">

      <label for="patientId">Patient ID:</label>
      <input type="number" name="patient_id" id="patientId" required>

      <label for="patientName">Patient Name:</label>
      <input type="text" id="patientName" readonly placeholder="Auto-filled after entering Patient ID">

      <label for="title">Record Title:</label>
      <input type="text" name="title" id="title" required>

      <label for="department">Department:</label>
      <select name="department_id" id="department" required>
        <option value="">Select Department</option>
      </select>

      <label for="doctor">Doctor:</label>
      <select name="doctor_id" id="doctor" required disabled>
        <option value="">Select Doctor</option>
      </select>

      <label for="date_issued">Date Issued:</label>
      <input type="date" name="date_issued" id="date_issued" required>

      <label for="record_type">Type of Record:</label>
      <select name="record_type" id="record_type" required>
        <option value="">Select Type</option>
        <option value="Prescription">Prescription</option>
        <option value="Report">Report</option>
        <option value="Test Result">Test Result</option>
        <option value="Discharge Summary">Discharge Summary</option>
        <option value="Imaging Scan">Imaging Scan</option>
        <option value="Other">Other</option>
      </select>

      <label for="pdf_file">Upload PDF:</label>
      <input type="file" name="record_file" id="pdf_file" accept="application/pdf" required>

      <button type="submit" disabled>Upload Record</button>
    </form>
  </div>

  <script src="../../js/staff/medical_records.js"></script>
</body>
</html>

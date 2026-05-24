<?php require_once("../../backend/Patient/get_patient_info.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Homepage</title>


<!-- STYLESHEETS --><!-- STYLESHEETS --><!-- STYLESHEETS -->
    <link rel="stylesheet" href="../../css/patient/patient.css">
    <link rel="stylesheet" href="../../css/patient/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


<!-- SCRIPTS --><!-- SCRIPTS --><!-- SCRIPTS --><!-- SCRIPTS -->
    <script src="../../js/patient/patient.js"></script>
    <script defer src="../../js/header_footer.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

    <div class="page-wrapper">

<!-- (sidebar) container class -->
<div class="container">

    <aside class="sidebar collapsed">
        <div class="profile-section">
            <br>
            <form method="POST" action="/major-project/backend/Patient/upload_photo.php" enctype="multipart/form-data">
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

      
    <main class="content">
  <!-- Existing welcome section -->
      <header1>
            <button id="toggleMenu">☰</button>
            <h1>Patient Homepage</h1>
        </header1>
        <br>
            <section class="welcome">
                <div class="welcome-content">
                    <img src="https://einfosoft.com/templates/admin/cliniva/source/light/assets/images/pages/welcome.png" alt="Welcome Image">
                    <div class="text-content">
                        <h3>Welcome back,</h3><br>
                        <h1><span><?php echo $full_name; ?> !</span></h1>
                        <br>
                        <p>We are delighted to have you here. Your health is our priority, and we are committed to providing personalized, compassionate, and top-tier healthcare services. Together, we focus on your wellness and prevention for a healthier future.</p>
                    </div>
                </div>
            </section>
            <br>


 <!-- NEW Cards Section -->
<section class="dashboard-highlight">
  <div class="highlight-card">
    <h2><i class="fas fa-clock"></i> Visiting Hours</h2>
    <p>Daily from 10:00 AM to 7:00 PM.</p>
  </div>
  <div class="highlight-card">
    <h2><i class="fas fa-phone-alt"></i> Emergency</h2>
    <p>Available 24/7 at <strong>+1 (800) 123‑4567</strong>.</p>
  </div>
  <div class="highlight-card">
    <h2><i class="fas fa-notes-medical"></i> Insurance</h2>
    <p>We accept major providers — don’t forget your card!</p>
  </div>
  <div class="highlight-card">
    <h2><i class="fas fa-lock"></i> Data Privacy</h2>
    <p>All records are <strong>HIPAA-compliant</strong> & encrypted.</p>
  </div>
</section>

<!-- NEW Tips Section -->
<section class="dashboard-health-tips">
  <h2><i class="fas fa-heartbeat"></i> Health & Wellness Tips</h2>
  <ul>
    <li><i class="fas fa-running"></i> 30 minutes of cardio daily.</li>
    <li><i class="fas fa-apple-alt"></i> Balanced diet rich in whole foods.</li>
    <li><i class="fas fa-tint"></i> 8+ glasses of water daily.</li>
    <li><i class="fas fa-calendar-check"></i> Schedule an annual checkup!</li>
  </ul>
</section>

<!-- NEW Contact Section -->
<section class="dashboard-contact">
  <h2><i class="fas fa-headset"></i> Contact Your Care Team</h2>
  <p>
    For help with medications, treatment plans, or appointments, email us at
    <a href="mailto:medispheree@gmail.com">medispheree@gmail.com</a> or call
    <strong>+1 (800) 123‑4567</strong> between 8 AM – 6 PM.
  </p>
</section>

<!-- Information Section -->
<section class="information">
  <div class="info-card">
    <h2><i class="fas fa-info-circle"></i> Important Notices</h2>
    <ul>
      <li><i class="fas fa-clock"></i> <strong>Visiting Hours:</strong> Daily from 10:00 AM to 7:00 PM.</li>
      <li><i class="fas fa-phone-alt"></i> <strong>Emergency Contact:</strong> Available 24/7 at +1 (800) 123‑4567.</li>
      <li><i class="fas fa-notes-medical"></i> <strong>Accepted Insurance:</strong> We partner with all major providers—please bring your card.</li>
      <li><i class="fas fa-lock"></i> <strong>Privacy & Security:</strong> All data is HIPAA‑compliant and fully encrypted.</li>
    </ul>
  </div>

  <div class="info-card">
    <h2><i class="fas fa-heartbeat"></i> Health & Wellness Tips</h2>
    <ul>
      <li><i class="fas fa-running"></i> Aim for at least <strong>30 minutes</strong> of cardio daily.</li>
      <li><i class="fas fa-apple-alt"></i> Maintain a <strong>balanced diet</strong> rich in whole foods.</li>
      <li><i class="fas fa-tint"></i> Stay hydrated — <strong>8+ glasses</strong> of water per day.</li>
      <li><i class="fas fa-calendar-check"></i> Book an annual <strong>wellness checkup</strong> with your primary care physician.</li>
    </ul>
  </div>

  <div class="info-card">
    <h2><i class="fas fa-headset"></i> Contact Your Care Team</h2>
    <p>
      Questions about your treatment plan, medications, or upcoming appointments?<br>
      Please email <a href="mailto:medispheree@gmail.com">medispheree@gmail.com</a> or call us
      between 8 AM and 6 PM at +1 (800) 123‑4567.
    </p>
  </div>
</section>

</main> 

<script src="https://cdn.botpress.cloud/webchat/v3.0/inject.js" defer></script>
    <script src="https://files.bpcontent.cloud/2025/05/12/17/20250512173912-WD9A45LB.js" defer></script>
</body>
</html>
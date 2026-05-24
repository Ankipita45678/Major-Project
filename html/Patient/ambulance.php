<?php require_once("../../backend/get_user_info.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Ambulance Booking</title>


<!-- STYLESHEETS --><!-- STYLESHEETS --><!-- STYLESHEETS -->

<link rel="stylesheet" href="../../css/patient/theme.css">
<link rel="stylesheet" href="../../css/header_footer.css">
<link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="../../css/patient/ambulance.css">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">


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
            <h1> Book Ambulance </h1>
        </header1>





        <div class="container1">
          <div class="left">
            <h1>24/7 Emergency<br>Ambulance Care with<br>Medulance</h1>
            <h2>For Emergency Medical Service</h2>
            <p>Help / Rescues the Patient in case of the Emergency situation by doing just a click. Medulance Ambulance comes right in front of the door for help.</p>
            
            <!-- New action container for side-by-side elements -->
            <div class="action-container">
              <button class="btn-book">BOOK NOW</button>
              <div class="call-box">
                <i class="fas fa-phone-alt"></i> +91 88829 78888
              </div>
            </div>
          </div>
          <div class="right">
            <img src="../../uploads/10574dbe039ccbd83bb5ee50f68d959e.gif" alt="Ambulance Image" />
          </div>
        </div>
        

      
                <section class="why-choose">
                    <h2>Why Choose Us?</h2>
                    
                    <div class="features">
                        <div class="feature-item">
                          <span class="material-icons" style="font-size:48px; color:#ff2b6b;">local_hospital</span>
                          <p>Patient first policy</p>
                        </div>
                        <div class="feature-item">
                          <span class="material-icons" style="font-size:48px; color:#00bfff;">schedule</span>
                          <p>Emergency assistance time of 15 minutes or less</p>
                        </div>
                        <div class="feature-item">
                          <span class="material-icons" style="font-size:48px; color:#ff9800;">nightlight_round</span>
                          <p>24/7 Support</p>
                        </div>
                        <div class="feature-item">
                          <span class="material-icons" style="font-size:48px; color:#4caf50;">local_shipping</span>
                          <p>Biggest fleet of ambulances across India</p>
                        </div>
                    </div>
                    

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="../../js/patient/patient.js"></script>
    <script>
        function bookNow() {
          alert("Redirecting to booking page...");
          // You can replace this with your redirect URL
          window.location.href = "amb_book.html";
        }
        function bookNow1() {
          alert("Redirecting to booking page...");
          // You can replace this with your redirect URL
          window.location.href = "amb_book.html";
        }
      </script>
    <script src="https://cdn.botpress.cloud/webchat/v3.0/inject.js" defer></script>
    <script src="https://files.bpcontent.cloud/2025/05/12/17/20250512173912-WD9A45LB.js" defer></script>
</body>
</html>
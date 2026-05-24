<?php require_once("../../backend/get_user_info.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="../../css/Doctor/theme.css">
  <link rel="stylesheet" href="../../css/Doctor/econsult.css">
  <link rel="stylesheet" href="../../css/header_footer.css">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script defer src="../../js/header_footer.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <title>Doctor</title>
</head>
<body>

<div class="page-wrapper">
  <div class="container">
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
        <h1>E-consultancy Platform</h1>
      </header1>

      <div class="lobby">
    <div class="lobby-left">
        <h2>Join <br>Consultation</h2>
        <p>Enter your consultation room ID to start your session as a doctor.</p>
        <input type="text" id="callIdInput" placeholder="Enter Room/Call ID" />
        <button onclick="joinAsDoctor()">Join as Doctor</button>
    </div>
    <div class="lobby-right">
        <img src="../../images/doc_e_consultancy.png" alt="Consultation Illustration">
    </div>
</div>


      <script>
        function joinAsDoctor() {
          const callId = document.getElementById("callIdInput").value.trim();
          if (!callId) {
            alert("Please enter a call ID");
            return;
          }
          window.location.href = `../E-consultancy/doctor/doctor.php?callId=${callId}`;
        }
      </script>
    </main>
  </div>
</div>
<script>
  // Auto-fill Room ID from URL if present
  document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const roomId = urlParams.get("room");

    if (roomId) {
      document.getElementById("callIdInput").value = roomId;
    }
  });
</script>

</body>
</html>

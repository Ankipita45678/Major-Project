<?php require_once("../../backend/get_user_info.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Consultancy</title>

    <!-- STYLESHEETS -->
    <link rel="stylesheet" href="../../css/patient/chat.css">
    <link rel="stylesheet" href="../../css/patient/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">

    <!-- SCRIPTS -->
    <script src="../../js/patient/chat.js"></script>
    <script defer src="../../js/header_footer.js"></script>
</head>
<body>

<div class="page-wrapper">

    <!-- Sidebar -->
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

        <!-- Main content -->
        <main class="content">
            <header1>
                <button id="toggleMenu">☰</button>
                <h1>E-consultancy platform</h1>
            </header1>

            <div class="lobby">
                <div class="lobby-left">
                    <h2>Join <br>Consultation</h2>
                    <p>Enter your consultation room ID to connect with your doctor.</p>
                    <input type="text" id="callIdInput" placeholder="Enter Room/Call ID" />
                    <button onclick="join()">Join as Patient</button>
                </div>
                <div class="lobby-right">
                    <img src="..\..\images\e consultancy.png" alt="Consultation Illustration">
                </div>
            </div>

        </main>
    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const room = params.get('room');
    if (room) {
        document.getElementById("callIdInput").value = room;
    }
});

function join() {
    const callId = document.getElementById("callIdInput").value.trim();
    if (!callId) {
        alert("Please enter a call ID");
        return;
    }
    window.location.href = `../E-consultancy/patient/patient.php?callId=${callId}`;
}
</script>
<script src="https://cdn.botpress.cloud/webchat/v3.0/inject.js" defer></script>
    <script src="https://files.bpcontent.cloud/2025/05/12/17/20250512173912-WD9A45LB.js" defer></script>
</body>
</html>

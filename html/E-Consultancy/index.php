<?php require_once("../../backend/get_user_info.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Join E-Consultation</title>
  <style>
    body {
      font-family: Arial;
      background: #e0f7ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .lobby {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    input, button {
      margin: 10px 0;
      padding: 10px;
      width: 100%;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <div class="lobby">
    <h2>Join Consultation</h2>
    <p>Welcome, <?php echo LOGGED_IN_USER_ROLE; ?> with ID: <?php echo LOGGED_IN_USER_ID; ?></p>

    <input type="text" id="callIdInput" placeholder="Enter Room/Call ID" />

    <?php if (LOGGED_IN_USER_ROLE === 'doctor'): ?>
      <button onclick="join('doctor')">Join as Doctor</button>
    <?php elseif (LOGGED_IN_USER_ROLE === 'patient'): ?>
      <button onclick="join('patient')">Join as Patient</button>
    <?php endif; ?>
  </div>

  <script>
    function join(role) {
      const callId = document.getElementById("callIdInput").value.trim();
      if (!callId) {
        alert("Please enter a call ID");
        return;
      }

      if (role === 'doctor') {
        window.location.href = `doctor/doctor.php?callId=${callId}`;
      } else if (role === 'patient') {
        window.location.href = `patient/patient.php?callId=${callId}`;
      }
    }
  </script>
</body>
</html>

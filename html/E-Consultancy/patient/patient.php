<?php require_once("../../../backend/Patient/get_patient_info.php"); ?>
<!-- /patient/patient.html -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient - E-Consultation</title>
  <!-- <link rel="stylesheet" href="../common/style.css"> -->
   <link rel="stylesheet" href="./patient.css">
</head>
<body>

<div class="patient-container">
    
  <h2>Patient Portal</h2>

  <div class="connect-container">
    <button id="connectButton">Connect with Doctor</button>
  </div>
  

  <p id="status">Status: Not connected</p>


  <div class="videos">
    <div>
      <h4>Patient's Camera</h4>
      <video id="localVideo" autoplay muted playsinline></video>
    </div>
    <div>
      <h4>Doctor Camera</h4>
      <video id="remoteVideo" autoplay playsinline></video>
    </div>
  </div>

  <div class="controls">
  <button id="toggleAudio">
    <span class="material-icons">volume_off</span> Mute
  </button>
  <button id="toggleVideo">
    <span class="material-icons">videocam_off</span> Turn Off Camera
  </button>
  <button id="hangUp">
    <span class="material-icons">call_end</span> Hang Up
  </button>
</div>


  
  <script type="module" src="patient.js"></script>
</body>
</html>

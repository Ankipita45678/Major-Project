<!-- /doctor/doctor.html -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctor - E-Consultation</title>
  <!-- <link rel="stylesheet" href="../common/style.css"> -->
   <link rel="stylesheet" href="./doctor.css">
</head>
<body>

<div class="doctor-container">
    
    <h2 class="title">E-Consultation Platform</h2>
    <h3 class="title2">by medisphere</h2>
    
    <p id="status" class="status">Status: Waiting for patient request...</p>

    <div class="videos">
      <div>
        <h4>Doctor's Camera</h4>
        <video id="localVideo" autoplay muted playsinline></video>
      </div>
      <div>
        <h4>Patient Camera</h4>
        <video id="remoteVideo" autoplay playsinline></video>
      </div>
    </div>

    <!-- <h3>Incoming Requests:</h3>
    <ul id="requestsList" class="request-list"></ul> -->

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


</div>

  <script type="module" src="./doctor.js"></script>
</body>
</html>

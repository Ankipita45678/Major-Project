<?php require_once("../../backend/Patient/get_patient_info.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile</title>


<!-- STYLESHEETS --><!-- STYLESHEETS --><!-- STYLESHEETS -->
    <link rel="stylesheet" href="../../css/patient/profile.css">
    <link rel="stylesheet" href="../../css/patient/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


<!-- SCRIPTS --><!-- SCRIPTS --><!-- SCRIPTS --><!-- SCRIPTS -->
    <script src="../../js/patient/profile.js"></script>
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

    <!-- content class -->
    <main class="content">
        <header1>
            <button id="toggleMenu">☰</button>
            <h1>Patient Profile</h1>
        </header1>

        <br>

<div class="profile-wrapper">
    
    <form id="profileForm" enctype="multipart/form-data">

        <!-- Section 1: Profile Image Upload -->
        <div class="profilee-section">
            <h3>Profile Picture</h3>
            <div class="profile-photo-section" style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <img src="../../uploads/<?php echo htmlspecialchars($patient['profile_image'] ?? 'default-profile.png'); ?>" 
                        id="previewImage" alt="Profile Picture" 
                        style="width: 120px; height: 120px; object-fit: cover;">
                    <input type="file" name="profile_image" id="profileImageInput" accept="image/*">
                </div>

                <div style="margin-left: 20px; text-align: right;">
                    <span class="copy-label patient-id" onclick="copyToClipboard('<?php echo htmlspecialchars($patient['patient_id']); ?>')">
                        Patient ID: <?php echo htmlspecialchars($patient['patient_id']); ?>
                    </span><br>
                    <span class="copy-label user-id" onclick="copyToClipboard('<?php echo htmlspecialchars($patient['user_id']); ?>')">
                        User ID: <?php echo htmlspecialchars($patient['user_id']); ?>
                    </span>
                </div>
            </div>

        </div>

        </div>

        <!-- Section 2: Personal Info -->
        <div class="profilee-section">
            <h3>Personal Information</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label>First Name:</label>
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($patient['first_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($patient['last_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>City:</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($patient['city']); ?>">
                </div>

                <div class="form-group">
                    <label>Country:</label>
                    <input type="text" name="country" value="<?php echo htmlspecialchars($patient['country']); ?>">
                </div>

                <div class="form-group">
                    <label>Date of Birth:</label>
                    <input type="date" name="dob" value="<?php echo htmlspecialchars($patient['dob']); ?>">
                </div>

                <div class="form-group">
                    <label>Phone Number:</label>
                    <input type="text" name="phone_number" value="<?php echo htmlspecialchars($patient['phone_number']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Address:</label>
                    <textarea name="address"><?php echo htmlspecialchars($patient['address']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Blood Group:</label>
                    <input type="text" name="blood_group" value="<?php echo htmlspecialchars($patient['blood_group']); ?>">
                </div>

                <div class="form-group">
                    <label>Gender:</label>
                    <select name="gender">
                        <option value="Male" <?php if ($patient['gender'] === 'Male') echo "selected"; ?>>Male</option>
                        <option value="Female" <?php if ($patient['gender'] === 'Female') echo "selected"; ?>>Female</option>
                        <option value="Other" <?php if ($patient['gender'] === 'Other') echo "selected"; ?>>Other</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 3: Security Settings -->
        <div class="profilee-section">
            <h3>Security Settings</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label>Current Password:</label>
                    <input type="password" name="current_password">
                </div>

                <div class="form-group">
                    <label>New Password:</label>
                    <input type="password" name="new_password">
                </div>

                <div class="form-group">
                    <label>Confirm New Password:</label>
                    <input type="password" name="confirm_password">
                </div>
            </div>
        </div>

        <button type="submit">Update Profile</button>
        <div id="statusMessage"></div>
    </form>

</div>

<script src="../../js/patient/profile.js"></script>
<script src="https://cdn.botpress.cloud/webchat/v3.0/inject.js" defer></script>
    <script src="https://files.bpcontent.cloud/2025/05/12/17/20250512173912-WD9A45LB.js" defer></script>
</body>
</html>

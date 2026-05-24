<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank Records</title>
    
    
    <link rel="stylesheet" href="../../css/admin/Blood_bank_records.css">
    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">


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
            
            <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
            <p><span>ADMIN</span></p>
            <p>ID: <?php echo $_SESSION['admin_id']; ?></p>

        </div>

        <!-- Navigation Menu -->
        <nav>
        <ul>
    <li><a href="admin_dashboard.php" data-label="Dashboard"><i class="material-icons icon1">dashboard</i><span> Dashboard </span></a></li>
    <li><a href="Departments.php" data-label="Departments"><i class="material-icons icon1">group_work</i><span> Departments </span></a></li>
    <li><a href="Doctors_portal.php" data-label="Doctor Portal"><i class="material-icons icon1">supervised_user_circle</i><span> Doctor Portal </span></a></li>
    <li><a href="Staffs_portal.php" data-label="Staff Portal"><i class="material-icons icon1">people_alt</i><span> Staff Portal </span></a></li>

    <li><a href="patients_admitted.php" data-label="Admitted Patients"><i class="material-icons icon1">event_note</i><span> Admitted Patients </span></a></li>
    <li><a href="appointments_booked.php" data-label="Appointments Booked"><i class="material-icons icon1">assignment</i><span> Appointments Booked </span></a></li>

    <li><a href="bed_management.php" data-label="Beds Availability"><i class="material-icons icon1">hotel</i><span> Beds Availability </span></a></li>
    <li><a href="Ambulance_records.php" data-label="Ambulance Status"><i class="material-icons icon1">airport_shuttle</i><span> Ambulance Status </span></a></li>
    <li><a href="Blood_bank_records.php" data-label="Blood Bank Records"><i class="material-icons icon1">opacity</i><span> Blood Bank Records </span></a></li>

    <li><a href="http://localhost/major-project/backend/logout.php" data-label="Logout"><i class="material-icons icon1">power_settings_new</i><span> Logout </span></a></li>
</ul>

        </nav>
        
    </aside>

    <!-- content class -->
    <main class="content">
        <header1>
            <button id="toggleMenu">☰</button>
            <h1>Blood Bank Management</h1>
        </header1>
        <br><br>
        <div id="error-popup" class="popup hidden">
        <div class="popup-content">
            <span id="error-message"></span>
            <button onclick="closePopup()">OK</button>
        </div>
        </div>

<!-- Add Blood to Inventory -->
<section id="add-blood-section">
    <h2>Add Blood Inventory</h2>
    <form id="add-blood-form">
        <label for="blood_id">Enter Blood Lot ID:</label>
        <input type="text" name="blood_id" id="blood_id" required>

        <label for="blood_group">Select Blood Group:</label>
        <select name="blood_group" id="blood_group" required>
            <option value="">Select Group</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
        </select>

        <label for="quantity">Enter Quantity:</label>
        <input type="number" name="quantity" id="quantity" required min="1">

        <label for="expiration_date">Select Expiration Date:</label>
        <input type="date" name="expiration_date" id="expiration_date" required>

        <button type="submit">Add Blood</button>
    </form>

</section>

<!-- Blood Inventory Display -->
<section id="inventory-section">
    <h2>Blood Inventory</h2>
    <table id="inventory-table">
        <thead>
            <tr>
                <th>Blood Lot ID</th>
                <th>Group</th>
                <th>Quantity</th>
                <th>Expiration Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</section>

<!-- Blood Requests -->
<section id="requests-section">
    <h2>Blood Requests</h2>
    <table id="requests-table">
        <thead>
            <tr>
                <th>Request ID</th>
                <th>Patient Name</th>
                <th>Blood Group</th>
                <th>Quantity</th>
                <th>Date</th>
                <th>Status</th>
                <th>Availability</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</section>

<script src="../../js/admin/Blood_bank_records.js"></script>




<script src="../../js/header_footer.js"></script>
<script>
document.getElementById('toggleMenu').addEventListener('click', function() {
    var sidebar = document.querySelector('.sidebar');
    var content = document.querySelector('.content');
    var header = document.querySelector('header');

    sidebar.classList.toggle('collapsed'); // Toggle sidebar

    // Adjust content dynamically based on sidebar state
    if (sidebar.classList.contains('collapsed')) {
        content.style.marginLeft = "1%";
        content.style.width = "calc(100% - 1%)";
        header.style.marginLeft = "1%";
    } else {
        content.style.marginLeft = "7%";
        content.style.width = "calc(100% - 7%)";
        header.style.marginLeft = "8%";
    }
});

// Add the 'collapsed' class to the sidebar when the page loads
window.addEventListener('load', function() {
    var sidebar = document.querySelector('.sidebar');
    sidebar.classList.add('collapsed'); // Ensure the sidebar is collapsed by default
});
</script>

</body>
</html>

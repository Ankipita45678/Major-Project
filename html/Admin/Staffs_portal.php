<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Staff Management Portal</title>

    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link rel="stylesheet" href="../../css/admin/staffs_portal.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
<div class="page-wrapper">
    <div class="container">
        <aside class="sidebar collapsed">
            <div class="profile-section">
                
                <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
                <p><span>ADMIN</span></p>
            </div>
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
        <main class="content">
            <header1>
                <button id="toggleMenu">☰</button>
                <h1>Staff Management </h1>
            </header1>

            <div class="form-container">
    <h2>Add New Staff</h2>
    <form id="staffForm" enctype="multipart/form-data">
        <div>
            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" required>
        </div>
        <div>
            <label for="last_name">Last Name:</label>
            <input type="text" name="last_name" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label for="phone_number">Phone:</label>
            <input type="text" name="phone_number" required>
        </div>
        <div>
            <label for="address">Address:</label>
            <textarea name="address"></textarea>
        </div>
        <div>
            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob">
        </div>
        <div>
            <label for="gender">Gender:</label>
            <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <label for="staff_department_id">Staff Department:</label>
            <select name="staff_department_id" id="staff_department_id" required>
                <option value="">-- Select Department --</option>
            </select>
        </div>
        <div>
            <button type="submit">Add Staff</button>
        </div>
    </form>
</div>

<div class="crud-section">
    <h2> Staff Departments</h2>
    <form id="addDeptForm">
        <input type="text" id="newDeptName" placeholder="New Department Name" required>
        <button type="submit">Add Department</button>
    </form>

    <table id="departmentTable">
        <thead>
            <tr>
                <th>Department ID</th>
                <th>Department Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div class="crud-section">
    <h2>All Staffs</h2>
    <table id="staffTable">
        <thead>
            <tr>
                <th>Staff ID</th>
                <th>User ID</th> <!-- Add this -->
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Dept</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>



<script src="../../js/admin/staffs_portal.js"></script>
<script>
    document.getElementById('toggleMenu').addEventListener('click', function() {
        var sidebar = document.querySelector('.sidebar');
        var content = document.querySelector('.content');
        var header = document.querySelector('header');

        sidebar.classList.toggle('collapsed');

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

    window.addEventListener('load', function() {
        var sidebar = document.querySelector('.sidebar');
        sidebar.classList.add('collapsed');
    });
</script>
</body>
</html>

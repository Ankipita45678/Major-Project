<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Manage Departments</title>

    <!-- ============================ -->
    <!-- STYLESHEETS AND ICON FONTS  -->
    <!-- ============================ -->
    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link rel="stylesheet" href="../../css/admin/department.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- ============================ -->
    <!-- SCRIPTS                      -->
    <!-- ============================ -->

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
            <h1>Department Management Portal</h1>
        </header1>
        
            <!-- ============================ -->
            <!-- ADD DEPARTMENT FORM SECTION  -->
            <!-- ============================ -->
            <section class="form-section">
                <h3>Add New Department</h3>
                <form id="addDepartmentForm">
                    <input type="text" id="department_name" name="department_name" placeholder="Department Name" required>
                    <textarea id="description" name="description" placeholder="Department Description" required></textarea>
                    <button type="submit" class="add-department-btn">Add Department</button>
                </form>
            </section>

            <!-- ============================ -->
            <!-- EXISTING DEPARTMENTS TABLE   -->
            <!-- ============================ -->
            <section class="table-section">
                <h3>Existing Departments</h3>
                <table id="departmentsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated dynamically via JS -->
                    </tbody>
                </table>
            </section>

        </main>
    </div>
</div>

<!-- ============================ -->
<!-- CUSTOM SCRIPT FILE           -->
<!-- ============================ -->
<script src="../../js/admin/departments.js"></script>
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

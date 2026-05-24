<?php include '../../backend/Admin/get_admin_info.php'; ?>
<?php
// =====================================
// Page: View All Registered Doctors
// =====================================
include_once '../../backend/db_connection.php';

// Fetch all doctors with department info
$sql = "SELECT d.doctor_id, d.user_id, d.first_name, d.last_name, d.email, d.phone_number, d.profile_image, d.address, d.dob, d.gender, dept.department_name
        FROM doctors d
        LEFT JOIN departments dept ON d.department_id = dept.department_id";


$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor's Portal</title>

    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/admin/all_doctors.css">
    <link rel="stylesheet" href="../../css/header_footer.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/admin/doc_port.js"></script>
</head>
<body>

<div class="page-wrapper">

<!-- (sidebar) container class -->
<div class="container1">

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
                    <h1>Current Available Doctors</h1>
                </header1>
            </main>



                <?php
                    // Group doctors by department
                    $departments = [];

                    while ($row = $result->fetch_assoc()) {
                        $dept = $row['department_name'];
                        if (!isset($departments[$dept])) {
                            $departments[$dept] = [];
                        }
                        $departments[$dept][] = $row;
                    }
                ?>

                <?php foreach ($departments as $deptName => $doctors): ?>
                    <div class="department-section">
                        <h2 class="department-title"><?php echo htmlspecialchars($deptName); ?></h2>
                        <div class="doctor-grid">
                            <?php foreach ($doctors as $doctor): ?>
                                <div class="doctor-card">
                                    <img src="../../uploads/<?php echo htmlspecialchars($doctor['profile_image']); ?>" alt="Doctor Image">
                                    <h3>Dr. <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></h3>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($doctor['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($doctor['phone_number']); ?></p>
                                    <p><strong>Gender:</strong> <?php echo htmlspecialchars($doctor['gender']); ?></p>
                                    <p><strong>DOB:</strong> <?php echo htmlspecialchars($doctor['dob']); ?></p>
                                    <p><strong>Address:</strong> <?php echo htmlspecialchars($doctor['address']); ?></p>

                                    <!-- Doctor/User IDs -->
                                    <div class="id-box doctor-id">Doctor ID: <?php echo htmlspecialchars($doctor['doctor_id']); ?></div>
                                    <div class="id-box user-id">User ID: <?php echo htmlspecialchars($doctor['user_id']); ?></div>

                                    <!-- Delete Button -->
                                    <form action="../../backend/Admin/doc_port_backend.php" method="GET" onsubmit="return confirm('Are you sure you want to delete this doctor?');">
                                        <input type="hidden" name="delete_id" value="<?php echo $doctor['doctor_id']; ?>">
                                        <button type="submit" class="delete-btn">Delete</button>
                                    </form>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

        </div>

        </main>
    </div>
</div>
</body>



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
</html>

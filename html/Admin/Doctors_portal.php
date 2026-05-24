<?php include '../../backend/Admin/get_admin_info.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration</title>

    <link rel="stylesheet" href="../../css/admin/theme.css">
    <link rel="stylesheet" href="../../css/admin/doc_port.css">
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
                    <h1>Doctor Registration</h1>
                </header1>

                <?php if (isset($_GET['error']) && $_GET['error'] === 'duplicate'): ?>
                    <div class="error-message">
                        Similar Records Found . Unable to register Doctor .
                    </div>
                <?php endif; ?>

                <form action="../../backend/Admin/doc_port_backend.php" method="POST" enctype="multipart/form-data" id="doctorRegistrationForm">

                    <!-- First Name -->
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" required>

                    <!-- Last Name -->
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" required>

                    <!-- Email -->
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>

                    <!-- Phone Number -->
                    <label for="phone_number">Phone Number</label>
                    <input type="text" id="phone_number" name="phone_number" required>

                    <!-- Department ID -->
                    <label for="department_id">Department</label>
                    <select name="department_id" id="department_id" required>
                        <option value="">-- Select Department --</option>
                        <!-- Department options will be dynamically loaded via JS -->
                    </select>

                    <!-- Profile Image -->
                    <label for="profile_image">Upload Profile Image</label>
                    <input type="file" id="profile_image" name="profile_image" accept="image/*">

                    <!-- Address -->
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3"></textarea>

                    <!-- Date of Birth -->
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob">

                    <!-- Gender -->
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>

                    <!-- Password -->
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>

                    <!-- Submit Button -->
                    <button type="submit">Register Doctor</button>

                </form>

                <div class="btn-wrapper">
                    <a href="All_Doctors.php" class="btn">View Current Doctors</a>
                </div>

            </main>

        </div>

        <script>
            document.getElementById('toggleMenu').addEventListener('click', function () {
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

            window.addEventListener('load', function () {
                var sidebar = document.querySelector('.sidebar');
                sidebar.classList.add('collapsed');
            });
        </script>

    </div>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('doctorRegistrationForm');

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // block submission first

        const firstName = document.getElementById('first_name').value.trim();
        const lastName = document.getElementById('last_name').value.trim();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone_number').value.trim();
        const department = document.getElementById('department_id').value;
        const profileImage = document.getElementById('profile_image').files[0];
        const address = document.getElementById('address').value.trim();
        const dob = document.getElementById('dob').value;
        const gender = document.getElementById('gender').value;
        const password = document.getElementById('password').value;

        // Email check
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert("Invalid email format.");
            return;
        }

        // Phone check (10 digits only)
        const phoneRegex = /^\d{10}$/;
        if (!phoneRegex.test(phone)) {
            alert("Phone number must be exactly 10 digits.");
            return;
        }

        // Password check
        if (password.length < 5) {
            alert("Password must be at least 5 characters.");
            return;
        }

        // Check other required fields
        if (!firstName || !lastName || !department || !profileImage || !address || !dob || !gender) {
            alert("Please fill out all required fields.");
            return;
        }

        // ✅ If all validations pass, submit the form manually
        form.submit();
    });
});
</script>

</body>
</html>

 
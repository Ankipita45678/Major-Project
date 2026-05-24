<?php include '../../backend/Staff/get_Staff_info.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bed Management</title>


    <!-- CSS -->
    <link rel="stylesheet" href="../../css/staff/theme.css">
    <link href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/staff/bed_allocation.css">

    <!-- JS -->
    <script src="../../js/staff/bed_allocation.js" defer></script>
    <script defer src="../../js/header_footer.js"></script>
    
</head>
<body>

<div class="page-wrapper">


    <aside class="sidebar collapsed">
        
        <!-- Profile Section -->
        <div class="profile-section">
            <br><br>
            <img src="/major-project/uploads/default-profile.png" alt="Default Profile">
            <p><?php echo $full_name; ?><br><span>STAFF</span></p>
        </div>

        <!-- Navigation Menu -->
        <nav>
        <ul>
    <li><a href="staff_dashboard.php" data-label="Dashboard"><i class="uil uil-create-dashboard icon1"></i><span> Dashboard </span></a></li>

    <li><a href="patient_history.php" data-label="Patients History"><i class="uil uil-notes icon1"></i><span> Patients History </span></a></li>
    <li><a href="set_appoin.php" data-label="Manage Appointments"><i class="uil uil-schedule icon1"></i><span> Manage Appointments </span></a></li>
    <li><a href="billing.php" data-label="Billing Records"><i class="uil uil-bill icon1"></i><span> Billing Records </span></a></li>
    <li><a href="medical_records.php" data-label="Patient Medical Records"><i class="uil uil-prescription-bottle icon1"></i><span> Patient Medical Records </span></a></li>
    <li><a href="Bed_allocation.php" data-label="Bed Allocation"><i class="uil uil-bed-double icon1"></i><span> Bed Allocation </span></a></li>
    <li><a href="ambulance.php" data-label="Ambulance Status"><i class="uil uil-ambulance icon1"></i><span> Ambulance Status </span></a></li>
    <li><a href="blood_inventory.php" data-label="Blood Bank"><i class="uil uil-tear icon1"></i><span> Blood Bank </span></a></li>

    <li><a href="../../backend/logout.php" data-label="Logout"><i class="uil uil-signout icon1"></i><span> Logout </span></a></li>
</ul>

        </nav>

        
    </aside>

    <!-- content class -->
    <main class="content">
        <header1>
            <button id="toggleMenu">☰</button>
            <h1>Staff Bed Management</h1>
        </header1>



<!-- Redesigned bed_allocation.html -->
    <div id="bed-allocation-container" class="p-6 max-w-4xl mx-auto bg-white rounded-2xl shadow-md space-y-6">
        
    
    <!-- Part 1: Search Patient and Auto-fill Form -->
        <div class="search-section space-y-4">
            <h2 class="text-xl font-semibold">Search Patient</h2>
            <div class="flex gap-4">
                <input type="text" id="patient-id-input" placeholder="Enter Patient ID" class="w-full p-2 border rounded-md" />
                <button id="fetch-patient-btn" class="bg-blue-600 text-white px-4 py-2 rounded-md">Fetch Patient</button>
            </div>

            <div id="patient-info" class="grid grid-cols-2 gap-4 mt-4">
                <label>Name: <input type="text" id="patient-name" readonly class="w-full p-2 border rounded-md"></label>
                <label>Department Admitted to: <input type="text" id="patient-department" readonly class="w-full p-2 border rounded-md"></label>
                <label>Age: <input type="text" id="patient-age" readonly class="w-full p-2 border rounded-md"></label>
                <label>Gender: <input type="text" id="patient-gender" readonly class="w-full p-2 border rounded-md"></label>
                <label>Admission Date: <input type="text" id="admission-date" readonly class="w-full p-2 border rounded-md"></label>
                <label>Discharge Date: <input type="text" id="discharge-date" readonly class="w-full p-2 border rounded-md"></label>
                <label>Currently Bed Assigned? 
                    <input type="text" id="bed-assigned" readonly class="w-full p-2 border rounded-md">
                </label>
            </div>
        </div>

        <!-- Part 2: Allocate Bed -->
        <div class="bed-form space-y-4">
            <h2 class="text-xl font-semibold">Assign Bed</h2>
            <div class="grid grid-cols-2 gap-4">
                
                <label>Department:
                    <select id="department" class="w-full p-2 border rounded-md">
                        <option value="">Select Department</option>
                    </select>
                </label>

                <label>Bed Type:
                    <select id="bed-type" class="w-full p-2 border rounded-md">
                    </select>
                </label>

                <label>Floor:
                    <select id="floor" class="w-full p-2 border rounded-md">
                        <option value="1">1st Floor</option>
                        <option value="2">2nd Floor</option>
                        <option value="3">3rd Floor</option>
                    </select>
                </label>

                <label>Bed Number:
                    <input type="text" id="bed-number" placeholder="Enter Bed Number" class="w-full p-2 border rounded-md" />
                </label>
            </div>
            <button id="assign-bed-btn" class="bg-green-600 text-white px-4 py-2 rounded-md">Assign Bed</button>
        </div>

        <!-- Part 3: Full Patient Record -->
        <div class="full-record-section">
            <h2 class="section-title">Patient Record Lookup</h2>
            <div class="search-section" style="display: flex;">
                <input type="text" id="record-search" placeholder="Search Patient ID" />
                <button id="search-record-btn">Search</button>
            </div>
            <div id="patient-full-record"></div>
        </div>

        <div id="status-message"></div>


</main>



</body>
</html>

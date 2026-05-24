<?php
header('Content-Type: application/json');
require_once('../db_connection.php');
date_default_timezone_set('Asia/Kolkata'); // or your local timezone
$today = date('Y-m-d');

// Fetch departments
$departments = [];
$deptQuery = "SELECT department_id AS id, department_name AS name FROM departments";
$deptResult = mysqli_query($conn, $deptQuery);
if ($deptResult) {
    while ($row = mysqli_fetch_assoc($deptResult)) {
        $departments[] = $row;
    }
}

// Fetch doctor count per department
$doctorCounts = [];
$docQuery = "
    SELECT d.department_id, dp.department_name AS name, COUNT(*) as doctor_count
    FROM doctors d
    JOIN departments dp ON d.department_id = dp.department_id
    GROUP BY d.department_id
";
$docResult = mysqli_query($conn, $docQuery);
if ($docResult) {
    while ($row = mysqli_fetch_assoc($docResult)) {
        $doctorCounts[] = $row;
    }
}

// Fetch total and available beds
$bedData = ["total" => 0, "available" => 0];
$bedQuery = "SELECT SUM(total_beds) AS total, SUM(available_beds) AS available FROM total_beds";
$bedResult = mysqli_query($conn, $bedQuery);
if ($bedResult && $row = mysqli_fetch_assoc($bedResult)) {
    $bedData = $row;
}

// Fetch ambulance status
$ambulanceStatus = [];
$ambQuery = "SELECT status, COUNT(*) as count FROM ambulances GROUP BY status";
$ambResult = mysqli_query($conn, $ambQuery);
if ($ambResult) {
    while ($row = mysqli_fetch_assoc($ambResult)) {
        $ambulanceStatus[$row['status']] = (int)$row['count'];
    }
}

// Fetch blood group quantities where quantity > 0
$bloodGroups = [];
$bloodQuery = "SELECT blood_group, quantity FROM blood_inventory WHERE quantity > 0";
$bloodResult = mysqli_query($conn, $bloodQuery);
if ($bloodResult) {
    while ($row = mysqli_fetch_assoc($bloodResult)) {
        $bloodGroups[] = $row;
    }
}

// Fetch today's booking statuses
$bookingStatuses = [];
$today = date('Y-m-d');

$bookingQuery = "
    SELECT status, COUNT(*) as count
    FROM appointments
    WHERE DATE(appointment_date) = '$today'
    GROUP BY status
";
$bookingResult = mysqli_query($conn, $bookingQuery);
if ($bookingResult) {
    while ($row = mysqli_fetch_assoc($bookingResult)) {
        $bookingStatuses[$row['status']] = (int)$row['count'];
    }
}

// Send all data
echo json_encode([
    "departments" => $departments,
    "doctorCounts" => $doctorCounts,
    "beds" => $bedData,
    "ambulances" => $ambulanceStatus,
    "bloodGroups" => $bloodGroups,
    "bookingStatuses" => $bookingStatuses
]);

mysqli_close($conn);
?>

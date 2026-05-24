<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include DB connection
include "db_connection.php";


// Protection: Check if either doctor or patient is logged in
if (isset($_SESSION['patient_id'])) {
    $loggedInUserId = $_SESSION['patient_id'];
    $loggedInUserRole = 'patient';

    // Fetch patient info
    $stmt = $conn->prepare("SELECT * FROM patients WHERE patient_id = ?");
    $stmt->bind_param("i", $loggedInUserId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $first_name = $user['first_name'];
    $last_name = $user['last_name'];
    $full_name = $first_name . ' ' . $last_name;
    $email = $user['email'];
    $contact = $user['phone_number'];
    $profile_image = $user['profile_image'] ?? 'default-profile.png';

} elseif (isset($_SESSION['doctor_id'])) {
    $loggedInUserId = $_SESSION['doctor_id'];
    $loggedInUserRole = 'doctor';

    // Fetch doctor info
    $stmt = $conn->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
    $stmt->bind_param("i", $loggedInUserId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $first_name = $user['first_name'];
    $last_name = $user['last_name'];
    $full_name = $first_name . ' ' . $last_name;
    $email = $user['email'];
    $contact = $user['phone_number'];
    $profile_image = $user['profile_image'] ?? 'default-profile.png';

    // Optional: fetch department
    $stmt = $conn->prepare("
        SELECT dept.department_name 
        FROM doctors d 
        LEFT JOIN departments dept ON d.department_id = dept.department_id 
        WHERE d.doctor_id = ?
    ");
    $stmt->bind_param("i", $loggedInUserId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $department_name = $row['department_name'];
    }
} else {
    // If neither is logged in, redirect to login
    header("Location: ../login.html");
    exit();
}

// Make values globally accessible
define("LOGGED_IN_USER_ID", $loggedInUserId);
define("LOGGED_IN_USER_ROLE", $loggedInUserRole);

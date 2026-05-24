<?php
require_once(__DIR__ . "/get_doctor_info.php"); // Include session handling and get doctor ID

// Include database connection
require_once(__DIR__ . "/../db_connection.php");

// Fetch basic doctor details using the doctor_id from the session
$query = $conn->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
$query->bind_param("i", $doctor_id);
$query->execute();
$result = $query->get_result();
$doctor = $result->fetch_assoc();

$first_name = $doctor['first_name'];
$last_name = $doctor['last_name'];
$full_name = $first_name . ' ' . $last_name;
$email = $doctor['email'];
$contact = $doctor['phone_number'];
$profile_image = $doctor['profile_image'] ?? 'default-profile.png';

// Fetch department information
$query = "SELECT dept.department_name 
          FROM doctors d 
          LEFT JOIN departments dept ON d.department_id = dept.department_id 
          WHERE d.doctor_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $department_name = $row['department_name'];
}

// Now you have all the doctor details: $full_name, $email, $contact, $profile_image, $department_name
?>

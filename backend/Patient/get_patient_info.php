<?php
session_start();
require_once(__DIR__ . "/../db_connection.php");

if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login.html");
    exit();
}

$patient_id = $_SESSION['patient_id'];



$query = $conn->prepare("SELECT * FROM patients WHERE patient_id = ?");
$query->bind_param("i", $patient_id);
$query->execute();
$result = $query->get_result();
$patient = $result->fetch_assoc();

// Fetch patient details to pass into Razorpay
$first_name = $patient['first_name'];
$last_name = $patient['last_name'];
$full_name = $first_name . ' ' . $last_name;
$email = $patient['email'];
$contact = $patient['phone_number']; // assuming 'phone_number' stores the patient's contact
?>

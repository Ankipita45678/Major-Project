<?php
session_start();

// Check if doctor ID is set in session
if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../login.html");
    exit();
}

// Get the doctor ID from session
$doctor_id = $_SESSION['doctor_id'];

// Now you have the doctor_id and you can use it in the other file
?>

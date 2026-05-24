<?php
ob_start(); // Start output buffering
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db_connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $password = $_POST['password'];
    $role = $_POST['role']; // doctor / admin / patient / staff

// Based on role, choose table
if ($role === 'patient') {
    $stmt = $conn->prepare("SELECT * FROM patients WHERE user_id = ?");
} elseif ($role === 'doctor') {
    $stmt = $conn->prepare("SELECT * FROM doctors WHERE user_id = ?");
} elseif ($role === 'admin') {
    $stmt = $conn->prepare("SELECT * FROM admins WHERE admin_id = ?");
} elseif ($role === 'staff') {
    $stmt = $conn->prepare("SELECT * FROM staffs WHERE user_id = ?"); // 💥 Add this line
} else {
    die("Invalid role");
}

    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Set common session variables
            $_SESSION['user_id'] = $user['user_id'] ?? null;
            $_SESSION['first_name'] = $user['first_name'] ?? null;

            // Set role-specific session and redirect
            if ($role === 'patient') {
                $_SESSION['patient_id'] = $user['patient_id']; // assuming 'patient_id' is correct
                header("Location: /major-project/html/Patient/patient_dashboard.php");
            } elseif ($role === 'doctor') {
                $_SESSION['doctor_id'] = $user['doctor_id'];
                header("Location: /major-project/html/Doctor/doctor_dashboard.php");
            } elseif ($role === 'admin') {
                $_SESSION['admin_id'] = $user['admin_id'];
                header("Location: /major-project/html/Admin/admin_dashboard.php");
            }
            elseif ($role === 'staff') {
                $_SESSION['staff_id'] = $user['staff_id'];
                header("Location: /major-project/html/Staff/staff_dashboard.php"); // 🔁 Adjust path as needed
            }            
            exit();
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "User not found.";
    }
}
ob_end_flush(); // Send headers and output
?>

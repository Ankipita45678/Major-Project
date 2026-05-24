<?php
// Database connection
include "db_connection.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';




// Get form inputs
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$country = $_POST['country']; // Optional
$plain_password = $_POST['password'];
$password = password_hash($plain_password, PASSWORD_DEFAULT);

// Check for existing patient with same email or phone number
$check_sql = "SELECT * FROM patients WHERE email = ? OR phone_number = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("ss", $email, $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('A patient with the same email or phone number already exists.'); window.history.back();</script>";
    exit();
}

// Generate unique IDs
function generateUserID($length = 6) {
    return substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'), 0, $length);
}

function generatePatientID() {
    return str_pad(mt_rand(1, 999999999999), 12, '0', STR_PAD_LEFT);
}

$user_id = generateUserID();
$patient_id = generatePatientID();

// Step 1: Insert into users table
$insert_user_sql = "INSERT INTO users (user_id) VALUES (?)";
$stmt = $conn->prepare($insert_user_sql);
$stmt->bind_param("s", $user_id);

if (!$stmt->execute()) {
    echo "<script>alert('User creation failed.'); window.history.back();</script>";
    exit();
}


// Step 2: Insert into patients table
$insert_patient_sql = "INSERT INTO patients (
    user_id, patient_id, first_name, last_name, phone_number, email, address, dob, gender, password
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($insert_patient_sql);
$stmt->bind_param("sissssssss", $user_id, $patient_id, $first_name, $last_name, $phone, $email, $address, $dob, $gender, $password);




if ($stmt->execute()) {
    // Step 3: Update user with patient_id
    $update_user_sql = "UPDATE users SET patient_id = ? WHERE user_id = ?";
    $stmt = $conn->prepare($update_user_sql);
    $stmt->bind_param("ss", $patient_id, $user_id);
    $stmt->execute();

// Send Email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'medispheree@gmail.com';            // Gmail ID
    $mail->Password = 'hwfg bbwh jimp enbb';              // Google App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('medispheree@gmail.com', 'Medisphere Registration');
    $mail->addAddress($email, $first_name . ' ' . $last_name);


    $mail->isHTML(true);
    $mail->Subject = 'Welcome to Medisphere - Registration Successful';
    $mail->Body = "
        <h3>Welcome to Medisphere, $first_name!</h3>
        <p>Your registration is successful.</p>
        <p><strong>User ID:</strong> $user_id</p>
        <p><strong>Patient ID:</strong> $patient_id</p>
        <p><strong>Password:</strong> $plain_password</p>
        <p>Visit the portal to login and explore.</p>
        <br>
        <p>Regards,<br>Medisphere Team</p>
    ";

    $mail->send();
} catch (Exception $e) {
    // Email sending failed but still continue
    error_log("Mail Error: " . $mail->ErrorInfo);
}

// Start session and redirect
session_start();
$_SESSION['patient_id'] = $patient_id;
$_SESSION['user_id'] = $user_id;

header("Location: ../html/Patient/patient_dashboard.php");
exit();

} else {
    echo "<script>alert('Registration failed. Try again.'); window.history.back();</script>";
}

$conn->close();
?>

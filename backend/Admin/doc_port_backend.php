<?php
// ===================================================================
// Backend: Doctor Registration & Deletion
// File Location: C:\xampp\htdocs\major-project\backend\Admin\doc_port_backend.php
// ===================================================================

include_once '../db_connection.php';
// Include PHPMailer
require '../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// ===============================================================
// DOCTOR DELETION LOGIC (GET method: ?delete_id=12345)
// ===============================================================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Get user_id linked with doctor_id
    $getUser = $conn->prepare("SELECT user_id FROM doctors WHERE doctor_id = ?");
    $getUser->bind_param("s", $delete_id);
    $getUser->execute();
    $result = $getUser->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $user_id = $row['user_id'];

        // Delete from `doctors` table
        $delDoctor = $conn->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        $delDoctor->bind_param("s", $delete_id);
        $delDoctor->execute();

        // Delete from `users` table
        $delUser = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $delUser->bind_param("s", $user_id);
        $delUser->execute();
    }

    // Redirect with deletion success flag
    header("Location: ../../html/Admin/All_Doctors.php?deleted=1");
    exit();
}

// ===============================================================
// DOCTOR REGISTRATION LOGIC (POST method)
// ===============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name     = $_POST['first_name'];
    $last_name      = $_POST['last_name'];
    $email          = $_POST['email'];
    $phone          = $_POST['phone_number'];
    $department_id  = $_POST['department_id'];
    $address        = $_POST['address'];
    $dob            = $_POST['dob'];
    $gender         = $_POST['gender'];
    $plain_password = $_POST['password'];
    $password = password_hash($plain_password, PASSWORD_DEFAULT);
    

    // Profile image
    $profile_image = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../../uploads/";
        $fileName = basename($_FILES["profile_image"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFilePath)) {
            $profile_image = $fileName;
        }
    }

    // Generate user_id and unique doctor_id
    $user_id = substr(md5(uniqid()), 0, 6);
    do {
        $doctor_id = random_int(100000000000, 999999999999);
        $check = $conn->prepare("SELECT 1 FROM doctors WHERE doctor_id = ?");
        $check->bind_param("i", $doctor_id);
        $check->execute();
        $check->store_result();
    } while ($check->num_rows > 0);

// Check if email or phone already exists
$checkDup = $conn->prepare("SELECT * FROM doctors WHERE email = ? OR phone_number = ?");
$checkDup->bind_param("ss", $email, $phone);
$checkDup->execute();
$resultDup = $checkDup->get_result();

if ($resultDup->num_rows > 0) {
    // Redirect or show error (duplicate found)
    header("Location: ../../html/Admin/Doctors_portal.php?error=duplicate");
    exit();
}



    // Insert into `users`
    $stmt_user = $conn->prepare("INSERT INTO users (user_id, doctor_id) VALUES (?, ?)");
    $stmt_user->bind_param("si", $user_id, $doctor_id);
    $stmt_user->execute();

    // Insert into `doctors`
    $stmt_doc = $conn->prepare("INSERT INTO doctors (
        doctor_id, user_id, first_name, last_name, email, phone_number, department_id, 
        profile_image, address, dob, gender, password
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt_doc->bind_param("isssssssssss",
        $doctor_id, $user_id, $first_name, $last_name, $email, $phone, $department_id,
        $profile_image, $address, $dob, $gender, $password
    );

    $stmt_doc->execute();









$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'medispheree@gmail.com';
    $mail->Password   = 'hwfg bbwh jimp enbb'; // App password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    

    // Sender & recipient
    $mail->setFrom('medispheree@gmail.com', 'Hospital Admin');
    $mail->addAddress($email, $first_name . ' ' . $last_name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Welcome to Our Medishpheree Team';
    $mail->Body = "
    <div style='font-family: Arial, sans-serif; font-size: 15px; color: #333;'>
        <h2 style='color: #00529B;'>Welcome to Medispheree Health Network</h2>

        <p>Dear Dr. {$first_name} {$last_name},</p>

        <p>We are pleased to inform you that your account has been successfully created and you are now officially part of our medical team.</p>

        <p>Please find your login credentials below:</p>

        <ul style='line-height: 1.7;'>
            <li><strong>User ID:</strong> {$user_id}</li>
            <li><strong>Doctor ID:</strong> {$doctor_id}</li>
            <li><strong> Password:</strong> {$plain_password}</li>
        </ul>

        <p>Your credentials are confidential and should not be shared with anyone. If you did not request this account or suspect any unauthorized activity, please contact the admin team immediately.</p>

        <br>
        <p>Welcome aboard, and we look forward to your contributions.</p>

        <p style='margin-top: 30px;'>Warm regards,<br>
        Hospital Administration Team<br>
        MediSphere Health Network</p>
    </div>
";


    $mail->send();
} catch (Exception $e) {
    error_log("Mail could not be sent. PHPMailer Error: {$mail->ErrorInfo}");
}







    header("Location: ../../html/Admin/Doctors_portal.php?success=1");
    exit();
}
?>

<?php
session_start();
if (!isset($_SESSION['patient_id'])) {
    header("Location: ../../login.html");
    exit();
}
require_once(__DIR__ . "/../db_connection.php");
$patient_id = $_SESSION['patient_id'];

if ($_FILES['photo']['error'] === 0) {
    $file_name = uniqid() . '_' . basename($_FILES['photo']['name']);
    $target_dir = "../../uploads/";
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
        $stmt = $conn->prepare("UPDATE patients SET profile_image = ? WHERE patient_id = ?");
        $stmt->bind_param("si", $file_name, $patient_id);
        $stmt->execute();
    }
}

// After successful upload and DB update
header("Location: ../../html/Patient/patient_dashboard.php");
exit();


?>

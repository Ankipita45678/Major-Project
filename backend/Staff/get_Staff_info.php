<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header("Location: /major-project/html/login.html");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

include_once __DIR__ . '/../db_connection.php';

$staff_id = $_SESSION['staff_id'];
$query = "SELECT first_name, last_name FROM staffs WHERE staff_id = $staff_id";
$result = mysqli_query($conn, $query);

if ($result && $row = mysqli_fetch_assoc($result)) {
    $first_name = $row['first_name'];
    $last_name = $row['last_name'];
    $full_name = $first_name . ' ' . $last_name;
}
?>

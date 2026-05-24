<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once '../db_connection.php';

if (!isset($_SESSION['doctor_id'])) {
    $isAjax = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    if (strtolower($isAjax) === 'xmlhttprequest' || isset($_POST['patient_id']) || isset($_GET['date'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    } else {
        echo "<p style='color:red;text-align:center;'>Unauthorized access. Please login.</p>";
    }
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// ===================== HANDLE GET: PATIENT CARDS BY DATE =====================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['date'])) {
    header('Content-Type: application/json');

    $date = $_GET['date'];
    if (empty($date)) {
        echo json_encode(['success' => false, 'message' => 'No date provided']);
        exit();
    }

    $stmt = $conn->prepare("
        SELECT DISTINCT p.patient_id, p.first_name, p.last_name, p.profile_image
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        WHERE a.doctor_id = ? AND a.appointment_date = ?
    ");
    $stmt->bind_param("is", $doctor_id, $date);
    $stmt->execute();
    $res = $stmt->get_result();
    $patients = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    echo json_encode(['success' => true, 'patients' => $patients]);
    exit();
}

// ===================== HANDLE POST: PATIENT DETAILS =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['patient_id'])) {
    header('Content-Type: application/json');

    $patient_id = intval($_POST['patient_id']);
    if (empty($patient_id)) {
        echo json_encode(['success' => false, 'message' => 'Patient ID is required']);
        exit();
    }

    // Patient info
    $stmt = $conn->prepare("SELECT first_name, last_name, phone_number, dob, gender, address, blood_group, profile_image FROM patients WHERE patient_id = ?");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $patient = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$patient) {
        echo json_encode(['success' => false, 'message' => 'Patient not found']);
        exit();
    }

    // Medical reports
    $stmt = $conn->prepare("SELECT title, uploaded_at, file_path FROM medical_records WHERE patient_id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $patient_id, $doctor_id);
    $stmt->execute();
    $reports = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Completed appointments
    $stmt = $conn->prepare("SELECT appointment_date FROM appointments WHERE patient_id = ? AND doctor_id = ? AND status = 'Completed' ORDER BY appointment_date DESC");
    $stmt->bind_param("ii", $patient_id, $doctor_id);
    $stmt->execute();
    $appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    echo json_encode([
        'success' => true,
        'patient' => $patient,
        'reports' => $reports,
        'appointments' => $appointments
    ]);
    exit();
}
?>

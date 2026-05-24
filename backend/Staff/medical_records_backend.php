<?php
require_once '../db_connection.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_departments':
        fetchDepartments($conn);
        break;

    case 'get_doctors':
        $department_id = $_GET['department_id'] ?? '';
        fetchDoctorsByDepartment($conn, $department_id);
        break;

    case 'get_patient_name':
        $patient_id = $_GET['patient_id'] ?? '';
        fetchPatientName($conn, $patient_id);
        break;

    case 'submit_record':
        submitMedicalRecord($conn);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function fetchDepartments($conn) {
    $stmt = $conn->prepare("SELECT department_id, department_name AS name FROM departments ORDER BY department_name");
    $stmt->execute();
    $result = $stmt->get_result();
    $departments = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($departments);
}

function fetchDoctorsByDepartment($conn, $department_id) {
    $stmt = $conn->prepare("SELECT doctor_id, CONCAT(first_name, ' ', last_name) AS name FROM doctors WHERE department_id = ? ORDER BY first_name");
    $stmt->bind_param("s", $department_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doctors = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($doctors);
}

function fetchPatientName($conn, $patient_id) {
    $stmt = $conn->prepare("SELECT CONCAT(first_name, ' ', last_name) AS name FROM patients WHERE patient_id = ?");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $stmt->bind_result($name);

    if ($stmt->fetch()) {
        echo json_encode(['success' => true, 'name' => $name]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Patient not found.']);
    }
}

function generateUniqueRecordId($conn) {
    do {
        $id = strtoupper(bin2hex(random_bytes(3))); // 6-character alphanumeric (hexadecimal)
        $stmt = $conn->prepare("SELECT record_id FROM medical_records WHERE record_id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $stmt->store_result();
    } while ($stmt->num_rows > 0);

    return $id;
}

function submitMedicalRecord($conn) {
    $patient_id     = $_POST['patient_id'] ?? '';
    $title          = $_POST['title'] ?? '';
    $department_id  = $_POST['department_id'] ?? '';
    $doctor_id      = $_POST['doctor_id'] ?? '';
    $date_issued    = $_POST['date_issued'] ?? '';
    $record_type    = $_POST['record_type'] ?? '';

    // Validate patient
    $stmt = $conn->prepare("SELECT patient_id FROM patients WHERE patient_id = ?");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Patient ID does not exist.']);
        return;
    }

    // File validation
    if (!isset($_FILES['record_file']) || $_FILES['record_file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Error uploading file.']);
        return;
    }

    $file = $_FILES['record_file'];

    $allowedMime = 'application/pdf';
    if (mime_content_type($file['tmp_name']) !== $allowedMime) {
        echo json_encode(['success' => false, 'message' => 'Only PDF files are allowed.']);
        return;
    }

    // File storage
    $uploadDir = '../../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = uniqid('record_') . '.pdf';
    $filePath = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        echo json_encode(['success' => false, 'message' => 'Failed to save uploaded file.']);
        return;
    }

    $relativePath = 'uploads/' . $filename;
    $record_id = generateUniqueRecordId($conn);

    // Insert into DB with generated record_id
    $stmt = $conn->prepare("INSERT INTO medical_records 
        (record_id, patient_id, title, department_id, doctor_id, date_issued, file_path, record_type)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sississs", $record_id, $patient_id, $title, $department_id, $doctor_id, $date_issued, $relativePath, $record_type);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'record_id' => $record_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database insertion failed.']);
    }
}

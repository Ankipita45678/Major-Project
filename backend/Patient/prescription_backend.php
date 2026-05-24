<?php
require_once '../db_connection.php';
header('Content-Type: application/json');

$patient_id = $_GET['patient_id'] ?? '';

if (!$patient_id) {
  echo json_encode(['success' => false, 'message' => 'Patient ID is required.']);
  exit;
}

$stmt = $conn->prepare("
  SELECT 
    mr.record_id,
    mr.title,
    mr.department_id,
    mr.doctor_id,
    mr.date_issued,
    mr.file_path,
    mr.record_type,
    d.department_name,
    CONCAT(doc.first_name, ' ', doc.last_name) AS doctor_name,
    doc.profile_image AS doctor_image
  FROM medical_records mr
  INNER JOIN departments d ON d.department_id = mr.department_id
  INNER JOIN doctors doc ON doc.doctor_id = mr.doctor_id
  WHERE mr.patient_id = ?
  ORDER BY mr.date_issued DESC
");

$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

$records = [];

while ($row = $result->fetch_assoc()) {
  $row['doctor_image'] = $row['doctor_image'] 
    ? "../../uploads/" . $row['doctor_image'] 
    : "../../assets/default_doctor.png";

  $records[] = $row;
}

echo json_encode(['success' => true, 'records' => $records]);

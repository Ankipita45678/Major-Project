<?php
header('Content-Type: application/json');

if (!isset($_POST['start_date'], $_POST['end_date']) || empty($_POST['start_date']) || empty($_POST['end_date'])) {
    echo json_encode(['error' => 'Start and End date are required.']);
    exit;
}

$startDate = $_POST['start_date'];
$endDate = $_POST['end_date'];

require_once '../db_connection.php';

$response = ['table' => [], 'chart' => []];

// Appointment Records
$sql = "
    SELECT 
        a.appointment_id,
        CONCAT(p.first_name, ' ', p.last_name) AS patient_name,
        CONCAT(d.first_name, ' ', d.last_name) AS doctor_name,
        dept.department_name,
        a.slot_time,
        a.slot_number,
        a.type,
        a.status
    FROM appointments a
    INNER JOIN patients p ON a.patient_id = p.patient_id
    INNER JOIN doctors d ON a.doctor_id = d.doctor_id
    LEFT JOIN departments dept ON a.department_id = dept.department_id
    WHERE a.appointment_date BETWEEN ? AND ?
    ORDER BY a.slot_time ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $startDate, $endDate);
if ($stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $response['table'][] = $row;
    }
    $stmt->close();
} else {
    echo json_encode(['error' => 'Query failed.']);
    exit;
}

// Chart 1: Type
$sql1 = "
    SELECT type, COUNT(*) as count
    FROM appointments
    WHERE appointment_date BETWEEN ? AND ?
    GROUP BY type
";
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param('ss', $startDate, $endDate);
$stmt1->execute();
$result1 = $stmt1->get_result();

$response['chart']['type'] = ['online' => 0, 'physical' => 0];
while ($row = $result1->fetch_assoc()) {
    $type = strtolower($row['type']);
    if ($type === 'online') {
        $response['chart']['type']['online'] = (int)$row['count'];
    } elseif ($type === 'physical') {
        $response['chart']['type']['physical'] = (int)$row['count'];
    }
}
$stmt1->close();

// Chart 2: Status
$sql2 = "
    SELECT status, COUNT(*) as count
    FROM appointments
    WHERE appointment_date BETWEEN ? AND ?
    GROUP BY status
";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param('ss', $startDate, $endDate);
$stmt2->execute();
$result2 = $stmt2->get_result();

$response['chart']['status'] = ['booked' => 0, 'cancelled' => 0, 'completed' => 0];
while ($row = $result2->fetch_assoc()) {
    $status = strtolower($row['status']);
    if (isset($response['chart']['status'][$status])) {
        $response['chart']['status'][$status] = (int)$row['count'];
    }
}
$stmt2->close();

// Chart 3: Department
$sql3 = "
    SELECT dept.department_name, COUNT(*) AS count
    FROM appointments a
    LEFT JOIN departments dept ON a.department_id = dept.department_id
    WHERE a.appointment_date BETWEEN ? AND ?
    GROUP BY dept.department_name
";
$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param('ss', $startDate, $endDate);
$stmt3->execute();
$result3 = $stmt3->get_result();

$response['chart']['department'] = [];
while ($row = $result3->fetch_assoc()) {
    $response['chart']['department'][] = [
        'department_name' => $row['department_name'] ?? 'Unknown',
        'count' => (int)$row['count']
    ];
}
$stmt3->close();

$conn->close();

echo json_encode($response);

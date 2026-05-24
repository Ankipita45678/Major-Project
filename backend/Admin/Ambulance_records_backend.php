<?php
require_once '../db_connection.php';

header('Content-Type: application/json');

$sql = "SELECT * FROM ambulances ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $ambulances = [];
    while ($row = $result->fetch_assoc()) {
        $ambulances[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $ambulances]);
} else {
    echo json_encode(['success' => false, 'message' => 'No ambulance records found']);
}
$conn->close();

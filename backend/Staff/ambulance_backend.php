<?php
header('Content-Type: application/json');
include '../db_connection.php';

$action = $_GET['action'] ?? null;

function regenerateCarNumbers($conn) {
    $result = $conn->query("SELECT ambulance_id FROM ambulances ORDER BY created_at ASC");
    $i = 1;
    while ($row = $result->fetch_assoc()) {
        $id = $row['ambulance_id'];
        $conn->query("UPDATE ambulances SET car_number = $i WHERE ambulance_id = '$id'");
        $i++;
    }
}

if ($action === 'fetch') {
    $result = $conn->query("SELECT * FROM ambulances ORDER BY car_number ASC");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

if ($action === 'add') {
    $vehicle_number = $_POST['vehicle_number'];
    $status = $_POST['status'];

    // Check for duplicate vehicle number
    $check = $conn->prepare("SELECT 1 FROM ambulances WHERE vehicle_number = ?");
    $check->bind_param("s", $vehicle_number);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Vehicle number already exists']);
        exit;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM ambulances");
    $car_number = ($result->fetch_assoc())['total'] + 1;

    do {
        $ambulance_id = 'am' . strtoupper(substr(md5(uniqid()), 0, 6));
        $check = $conn->query("SELECT 1 FROM ambulances WHERE ambulance_id = '$ambulance_id'");
    } while ($check->num_rows > 0);

    $stmt = $conn->prepare("INSERT INTO ambulances (ambulance_id, car_number, vehicle_number, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $ambulance_id, $car_number, $vehicle_number, $status);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add ambulance']);
    }
    exit;
}

if ($action === 'delete') {
    $id = $_POST['ambulance_id'] ?? '';
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Ambulance ID required']);
        exit;
    }

    $delete = $conn->prepare("DELETE FROM ambulances WHERE ambulance_id = ?");
    $delete->bind_param("s", $id);

    if ($delete->execute()) {
        regenerateCarNumbers($conn);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete operation failed']);
    }
    exit;
}

if ($action === 'update') {
    $id = $_POST['ambulance_id'] ?? '';
    $vehicle_number = $_POST['vehicle_number'] ?? '';
    $status = $_POST['status'] ?? '';
    $clear_dispatch_address = isset($_POST['clear_dispatch_address']) && $_POST['clear_dispatch_address'] === '1';

    if (!$id || !$vehicle_number || !$status) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    // Check for duplicate vehicle number excluding current record
    $check = $conn->prepare("SELECT 1 FROM ambulances WHERE vehicle_number = ? AND ambulance_id != ?");
    $check->bind_param("ss", $vehicle_number, $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Vehicle number already exists']);
        exit;
    }

    if ($clear_dispatch_address) {
        $stmt = $conn->prepare("UPDATE ambulances SET vehicle_number = ?, status = ?, dispatch_address = NULL WHERE ambulance_id = ?");
        $stmt->bind_param("sss", $vehicle_number, $status, $id);
    } else {
        $stmt = $conn->prepare("UPDATE ambulances SET vehicle_number = ?, status = ? WHERE ambulance_id = ?");
        $stmt->bind_param("sss", $vehicle_number, $status, $id);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    exit;
}

if ($action === 'dispatch') {
    $car_number = $_POST['car_number'] ?? '';
    $dispatch_address = $_POST['dispatch_address'] ?? '';

    if (!$car_number || !$dispatch_address) {
        echo json_encode(['success' => false, 'message' => 'Missing car number or address']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE ambulances SET status = 'dispatched', dispatch_address = ? WHERE car_number = ?");
    $stmt->bind_param("si", $dispatch_address, $car_number);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Dispatch update failed']);
    }
    exit;
}

if ($action === 'get_by_car') {
    $car_number = $_GET['car_number'] ?? '';
    if (!$car_number) {
        echo json_encode(['success' => false, 'message' => 'Car number is required']);
        exit;
    }

    $result = $conn->query("SELECT * FROM ambulances WHERE car_number = $car_number");

    if ($result && $row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ambulance not found']);
    }
    exit;
}

if ($action === 'get_available') {
    $result = $conn->query("SELECT car_number FROM ambulances WHERE status = 'available' ORDER BY car_number ASC");
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row['car_number'];
    }

    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
exit;

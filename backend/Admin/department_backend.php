<?php
// ================================
// BACKEND: Department CRUD Handler
// ================================

header('Content-Type: application/json');
include_once '../db_connection.php';

// Check DB connection
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// ================================
// READ ALL DEPARTMENTS
// ================================
if ($method === 'GET') {
    $departments = [];
    $sql = "SELECT * FROM departments";
    $result = $conn->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $departments[] = $row;
        }
        echo json_encode($departments);
    } else {
        echo json_encode(["success" => false, "message" => $conn->error]);
    }
    exit;
}

// ================================
// HANDLE POST REQUESTS
// ================================
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['action'])) {
        echo json_encode(["success" => false, "message" => "No action specified"]);
        exit;
    }

    $action = $data['action'];

    // ================================
    // CREATE DEPARTMENT
    // ================================
    if ($action === 'create') {
        $name = trim($data['department_name'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($name === '' || $description === '') {
            echo json_encode(["success" => false, "message" => "Both name and description are required."]);
            exit;
        }

        $department_id = substr(strtoupper(md5(uniqid(mt_rand(), true))), 0, 6);

        $stmt = $conn->prepare("INSERT INTO departments (department_id, department_name, description) VALUES (?, ?, ?)");
        if (!$stmt) {
            echo json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]);
            exit;
        }

        $stmt->bind_param("sss", $department_id, $name, $description);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "department_id" => $department_id]);
        } else {
            echo json_encode(["success" => false, "message" => $stmt->error]);
        }
        exit;
    }

    // ================================
    // UPDATE DEPARTMENT
    // ================================
    if ($action === 'update') {
        $id = trim($data['department_id'] ?? '');
        $name = trim($data['department_name'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($id === '' || $name === '' || $description === '') {
            echo json_encode(['success' => false, 'message' => 'Missing data for update']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE departments SET department_name = ?, description = ? WHERE department_id = ?");
        if (!$stmt) {
            echo json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]);
            exit;
        }

        $stmt->bind_param("sss", $name, $description, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => $stmt->error]);
        }
        exit;
    }

    // ================================
    // DELETE DEPARTMENT
    // ================================
    if ($action === 'delete') {
        $id = trim($data['department_id'] ?? '');

        if ($id === '') {
            echo json_encode(['success' => false, 'message' => 'Missing department ID for deletion']);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM departments WHERE department_id = ?");
        if (!$stmt) {
            echo json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]);
            exit;
        }

        $stmt->bind_param("s", $id);

        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => $stmt->error]);
        }
        exit;
    }

    // ================================
    // UNKNOWN ACTION
    // ================================
    echo json_encode(["success" => false, "message" => "Unknown action"]);
    exit;
}

// ================================
// INVALID METHOD
// ================================
echo json_encode(["success" => false, "message" => "Invalid request method"]);
exit;
?>

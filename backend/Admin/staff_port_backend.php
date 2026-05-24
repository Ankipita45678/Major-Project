<?php
include_once '../db_connection.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Determine the action
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_departments':
        getDepartments($conn);
        break;

    case 'add_department':
        addDepartment($conn);
        break;

    case 'delete_department':
        deleteDepartment($conn);
        break;

    case 'get_staffs':
        getStaffs($conn);
        break;

    case 'add_staff':
        addStaff($conn);
        break;

    case 'delete_staff':
        deleteStaff($conn);
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

// -------------------- FUNCTIONS --------------------

function getDepartments($conn) {
    $sql = "SELECT department_id, department_name FROM staff_departments";
    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve departments']);
        exit;
    }

    $departments = [];
    while ($row = $result->fetch_assoc()) {
        $departments[] = [
            'id' => $row['department_id'],
            'name' => $row['department_name']
        ];
    }

    echo json_encode($departments);
    exit;
}

function addDepartment($conn) {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['name']) || trim($data['name']) === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Department name is required']);
        exit;
    }

    $name = trim($data['name']);
    $id = substr(md5(uniqid()), 0, 6);

    $stmt = $conn->prepare("INSERT INTO staff_departments (department_id, department_name) VALUES (?, ?)");
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to prepare statement']);
        exit;
    }

    $stmt->bind_param("ss", $id, $name);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Insert failed']);
    }
    $stmt->close();
    exit;
}

function deleteDepartment($conn) {
    if (!isset($_GET['id']) || trim($_GET['id']) === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Department ID is required']);
        exit;
    }

    $deptId = $_GET['id'];

    // Check if any staff is assigned
    $check = $conn->prepare("SELECT COUNT(*) FROM staffs WHERE staff_department_id = ?");
    $check->bind_param("s", $deptId);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Cannot delete department with staff members assigned']);
        exit;
    }

    // Proceed to delete department
    $stmt = $conn->prepare("DELETE FROM staff_departments WHERE department_id = ?");
    $stmt->bind_param("s", $deptId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete department']);
    }

    $stmt->close();
    exit;
}

function getStaffs($conn) {
    $sql = "SELECT s.*, d.department_name AS department 
            FROM staffs s
            JOIN staff_departments d ON s.staff_department_id = d.department_id";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve staffs']);
        exit;
    }

    $staffs = [];
    while ($row = $result->fetch_assoc()) {
        $staffs[] = $row;
    }

    echo json_encode($staffs);
    exit;
}

function addStaff($conn) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $required = ['first_name', 'last_name', 'email', 'phone_number', 'password', 'staff_department_id'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "$field is required"]);
                exit;
            }
        }

        $first = trim($_POST['first_name']);
        $last = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone_number']);
        $address = $_POST['address'] ?? null;
        $dob = $_POST['dob'] ?? null;
        $gender = $_POST['gender'] ?? null;
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $dept_id = $_POST['staff_department_id'];

        if (!preg_match('/^[a-zA-Z0-9]{6}$/', $dept_id)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid department ID']);
            exit;
        }

        $user_id = substr(md5(uniqid()), 0, 6);

        do {
            $staff_id = random_int(100000000000, 999999999999);
            $chk = $conn->prepare("SELECT 1 FROM staffs WHERE staff_id = ?");
            $chk->bind_param("i", $staff_id);
            $chk->execute();
            $chk->store_result();
        } while ($chk->num_rows > 0);
        $chk->close();

        $stmt = $conn->prepare("INSERT INTO users (user_id, staff_id) VALUES (?, ?)");
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to prepare user insert']);
            exit;
        }
        $stmt->bind_param("si", $user_id, $staff_id);
        $stmt->execute();
        $stmt->close();

        $stmt2 = $conn->prepare("INSERT INTO staffs (
            staff_id, user_id, first_name, last_name, email, phone_number, address, dob, gender, password, staff_department_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt2) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to prepare staff insert']);
            exit;
        }

        $stmt2->bind_param(
            "issssssssss",
            $staff_id, $user_id, $first, $last, $email, $phone, $address, $dob, $gender, $pass, $dept_id
        );

        if ($stmt2->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Staff insert failed', 'details' => $stmt2->error]);
        }

        $stmt2->close();
        exit;
    }
}

function deleteStaff($conn) {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = (int)$_GET['id'];
        
        $getUserId = $conn->prepare("SELECT user_id FROM staffs WHERE staff_id = ?");
        $getUserId->bind_param("i", $id);
        $getUserId->execute();
        $getUserId->bind_result($user_id);
        $getUserId->fetch();
        $getUserId->close();

        if (!empty($user_id)) {
            $conn->query("DELETE FROM users WHERE user_id = '$user_id'");
        }

        $stmt = $conn->prepare("DELETE FROM staffs WHERE staff_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'deleted']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Delete failed']);
        }
        $stmt->close();
        exit;
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid staff ID']);
        exit;
    }
}

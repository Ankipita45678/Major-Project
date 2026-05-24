<?php
include_once("../db_connection.php");

ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_departments':
        $result = $conn->query("SELECT DISTINCT department_id, department_name FROM departments");
        $departments = [];

        while ($row = $result->fetch_assoc()) {
            $departments[] = $row;
        }

        echo json_encode($departments);
        break;

    case 'get_filtered_record':
        if (isset($_GET['department_id']) && isset($_GET['bed_type'])) {
            $stmt = $conn->prepare("SELECT * FROM total_beds WHERE department_id = ? AND bed_type = ?");
            $stmt->bind_param("ss", $_GET['department_id'], $_GET['bed_type']);
            $stmt->execute();
            $result = $stmt->get_result();

            $records = [];
            while ($row = $result->fetch_assoc()) {
                $records[] = $row;
            }

            echo json_encode($records);
            $stmt->close();
        } else {
            echo json_encode([]);
        }
        break;

    case 'add_update_beds':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $department_id = $_POST['department_id'];
            $bed_type = trim($_POST['bed_type']);
            $total_beds = intval($_POST['total_beds']);
            $available_beds = intval($_POST['available_beds']);

            if ($available_beds > $total_beds) {
                echo json_encode("Available beds cannot exceed total beds.");
                exit;
            }

            $check = $conn->prepare("SELECT 1 FROM total_beds WHERE department_id = ? AND bed_type = ?");
            $check->bind_param("ss", $department_id, $bed_type);
            $check->execute();
            $exists = $check->get_result()->num_rows > 0;
            $check->close();

            if ($exists) {
                $stmt = $conn->prepare("UPDATE total_beds SET total_beds = ?, available_beds = ? WHERE department_id = ? AND bed_type = ?");
                $stmt->bind_param("iiss", $total_beds, $available_beds, $department_id, $bed_type);
                $msg = $stmt->execute() ? "Bed info updated." : "Update failed: " . $stmt->error;
                $stmt->close();
            } else {
                $stmt = $conn->prepare("INSERT INTO total_beds (department_id, bed_type, total_beds, available_beds) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssii", $department_id, $bed_type, $total_beds, $available_beds);
                $msg = $stmt->execute() ? " Bed info added." : "Insert failed: " . $stmt->error;
                $stmt->close();
            }

            $conn->close();
            echo json_encode($msg);
        }
        break;

    case 'delete_bed':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents("php://input"), true);
            $department_id = $data['department_id'];
            $bed_type = $data['bed_type'];

            $stmt = $conn->prepare("DELETE FROM total_beds WHERE department_id = ? AND bed_type = ?");
            $stmt->bind_param("ss", $department_id, $bed_type);
            $msg = $stmt->execute() ? "Bed record deleted." : "Deletion failed: " . $stmt->error;
            $stmt->close();
            $conn->close();

            echo json_encode($msg);
        }
        break;

        case 'get_bed_stats':
            $query = "
                SELECT d.department_name, tb.bed_type, tb.total_beds, tb.available_beds
                FROM total_beds tb
                JOIN departments d ON d.department_id = tb.department_id
            ";
        
            $result = $conn->query($query);
            $stats = [];
        
            while ($row = $result->fetch_assoc()) {
                $stats[] = $row;
            }
        
            echo json_encode($stats);
            break;
        
        
    default:
        echo json_encode("Invalid request.");
        break;
}
exit;


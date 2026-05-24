<?php
require_once('../db_connection.php');

// Utility: update status for inventory
function updateInventoryStatus($conn) {
    $today = date('Y-m-d');
    $query = "UPDATE blood_inventory 
              SET status = 
                CASE 
                    WHEN quantity <= 0 THEN 'unavailable'
                    WHEN expiration_date < '$today' THEN 'expired'
                    ELSE 'available'
                END";
    $conn->query($query);
}

// 1. Add blood to inventory
// 1. Add blood to inventory
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_blood') {
    $blood_id = $_POST['blood_id'];
    $blood_group = $_POST['blood_group'];
    $quantity = (int)$_POST['quantity'];
    $expiration_date = $_POST['expiration_date'];

    // Check if the blood_id already exists
    $checkStmt = $conn->prepare("SELECT blood_id FROM blood_inventory WHERE blood_id = ?");
    $checkStmt->bind_param("s", $blood_id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Blood ID already exists.']);
        exit;
    }

    // Proceed with insert if not duplicate
    $stmt = $conn->prepare("INSERT INTO blood_inventory (blood_id, blood_group, quantity, expiration_date, status) 
                            VALUES (?, ?, ?, ?, 'available')");
    $stmt->bind_param("ssis", $blood_id, $blood_group, $quantity, $expiration_date);

    if ($stmt->execute()) {
        updateInventoryStatus($conn);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    exit;
}


// 2. Get inventory
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_inventory') {
    updateInventoryStatus($conn);
    $result = $conn->query("SELECT * FROM blood_inventory");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// 3. Get all requests with patient name
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_requests') {
    $query = "SELECT br.*, CONCAT(p.first_name, ' ', p.last_name) AS patient_name
              FROM blood_requests br
              JOIN patients p ON br.patient_id = p.patient_id";
    $result = $conn->query($query);
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $blood_group = $row['blood_group'];
        $req_qty = (int)$row['quantity'];

        $check = $conn->prepare("SELECT quantity, expiration_date FROM blood_inventory WHERE blood_group = ? AND expiration_date >= CURDATE()");
        $check->bind_param("s", $blood_group);
        $check->execute();
        $res = $check->get_result();
        $total_qty = 0;

        while ($inv = $res->fetch_assoc()) {
            $total_qty += $inv['quantity'];
        }

        $row['availability'] = ($total_qty >= $req_qty) ? 'Available' : 'Not Available';
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// 4. Approve/Reject requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_request') {
    $request_id = $_POST['request_id'];
    $new_status = $_POST['status'];

    $req_data = $conn->query("SELECT * FROM blood_requests WHERE request_id = $request_id")->fetch_assoc();
    $group = $req_data['blood_group'];
    $qty = (int)$req_data['quantity'];
    $old_status = $req_data['status'];

    if ($new_status === 'approved') {
        // Deduct quantity from inventory
        $query = "UPDATE blood_requests SET status = 'approved' WHERE request_id = $request_id";
        $conn->query($query);

        $inv = $conn->query("SELECT * FROM blood_inventory WHERE blood_group = '$group' AND expiration_date >= CURDATE() ORDER BY expiration_date ASC");

        $needed = $qty;
        while ($row = $inv->fetch_assoc()) {
            if ($needed <= 0) break;

            $id = $row['blood_id'];
            $avail_qty = (int)$row['quantity'];
            $deduct = min($avail_qty, $needed);
            $needed -= $deduct;

            $conn->query("UPDATE blood_inventory SET quantity = quantity - $deduct WHERE blood_id = '$id'");
        }

    } elseif ($new_status === 'rejected') {
        if ($old_status === 'approved') {
            // Revert inventory
            $inv = $conn->query("SELECT * FROM blood_inventory WHERE blood_group = '$group' AND expiration_date >= CURDATE() ORDER BY expiration_date ASC LIMIT 1");
            if ($row = $inv->fetch_assoc()) {
                $id = $row['blood_id'];
                $conn->query("UPDATE blood_inventory SET quantity = quantity + $qty WHERE blood_id = '$id'");
            }
        }
        $conn->query("UPDATE blood_requests SET status = 'rejected' WHERE request_id = $request_id");
    }

    updateInventoryStatus($conn);
    echo json_encode(['success' => true]);
    exit;
}
?>

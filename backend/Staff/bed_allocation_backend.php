<?php
include '../db_connection.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'fetch_patient') {
    $patient_id = $_GET['patient_id'] ?? '';

    $stmt = $conn->prepare("
        SELECT 
            p.first_name, p.last_name, p.dob, p.gender, 
            h.admission_date, h.discharge_date,
            d.department_name,
            CASE WHEN b.bed_id IS NOT NULL THEN 'Yes , use Record Lookup for more details  ' ELSE 'No , Assign bed from below.' END AS bed_assigned
        FROM patients p
        JOIN patient_history h ON p.patient_id = h.patient_id
        LEFT JOIN doctors doc ON h.doctor_id = doc.doctor_id
        LEFT JOIN departments d ON doc.department_id = d.department_id
        LEFT JOIN beds b ON b.patient_id = p.patient_id
        WHERE p.patient_id = ?
        ORDER BY h.admission_date DESC 
        LIMIT 1
    ");
    $stmt->bind_param("s", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data) {
        // Age Calculation
        if (!empty($data['dob'])) {
            try {
                $dob = new DateTime($data['dob']);
                $today = new DateTime();
                $interval = $today->diff($dob);

                $parts = [];
                if ($interval->y > 0) $parts[] = $interval->y . ' year' . ($interval->y > 1 ? 's' : '');
                if ($interval->m > 0) $parts[] = $interval->m . ' month' . ($interval->m > 1 ? 's' : '');
                if ($interval->d > 0 || empty($parts)) $parts[] = $interval->d . ' day' . ($interval->d > 1 ? 's' : '');

                $data['age'] = implode(', ', $parts);
            } catch (Exception $e) {
                $data['age'] = 'N/A';
            }
        } else {
            $data['age'] = 'N/A';
        }

        $data['name'] = $data['first_name'] . ' ' . $data['last_name'];
        echo json_encode(['success' => true, 'patient' => $data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Patient not found']);
    }
    exit;
}



// 2. Assign bed
if ($action === 'assign_bed') {
    $patient_id = $_POST['patient_id'];
    $bed_type = $_POST['bed_type'];
    $floor = $_POST['floor'];
    $bed_number = $_POST['bed_number'];

    $bed_code = strtoupper(substr($bed_type, 0, 2)) . "_{$floor}_" . str_pad($bed_number, 3, "0", STR_PAD_LEFT);

    // Step 1: Check if patient already has an active bed
    $check = $conn->prepare("SELECT bed_id, bed_type FROM beds WHERE patient_id = ? AND status = 'Occupied' ORDER BY assigned_at DESC LIMIT 1");
    $check->bind_param("s", $patient_id);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    if ($existing) {
        // Free up old bed
        $old_bed_id = $existing['bed_id'];
        $old_bed_type = $existing['bed_type'];

        $conn->query("UPDATE beds SET status = 'Available' WHERE bed_id = '$old_bed_id'");
        $conn->query("UPDATE total_beds SET available_beds = available_beds + 1 WHERE bed_type = '$old_bed_type'");
    }

    // Step 2: Insert new bed assignment as Occupied
    $status = 'Occupied';
    $stmt = $conn->prepare("INSERT INTO beds (bed_id, patient_id, bed_number, bed_type, floor, status, assigned_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssss", $bed_code, $patient_id, $bed_number, $bed_type, $floor, $status);
    $stmt->execute();

    // Step 3: Decrease availability of the new bed type
    $conn->query("UPDATE total_beds SET available_beds = available_beds - 1 WHERE bed_type = '$bed_type'");

    echo json_encode(['success' => true, 'message' => "Bed Assigned Successfully with ID: $bed_code"]);
    exit;
}

// 3. Get departments and their bed types
if ($action === 'get_departments_and_beds') {
    $res = $conn->query("SELECT d.department_id, d.department_name, tb.bed_type, tb.available_beds 
                         FROM departments d
                         LEFT JOIN total_beds tb ON d.department_id = tb.department_id");
                         
    $departments = [];
    while ($row = $res->fetch_assoc()) {
        // Build a structure where each department has a list of bed types and their availability
        $department_id = $row['department_id'];
        if (!isset($departments[$department_id])) {
            $departments[$department_id] = [
                'department_name' => $row['department_name'],
                'bed_types' => []
            ];
        }
        $departments[$department_id]['bed_types'][] = [
            'bed_type' => $row['bed_type'],
            'available_beds' => $row['available_beds']
        ];
    }

    // Re-index the departments array
    $departments = array_values($departments);

    echo json_encode(['departments' => $departments]);
    exit;
}


// 4. Get full patient record
if ($action === 'full_record') {
    $patient_id = $_GET['patient_id'];

    $stmt1 = $conn->prepare("SELECT * FROM patient_history WHERE patient_id = ? ORDER BY admission_date DESC LIMIT 1");
    $stmt1->bind_param("s", $patient_id);
    $stmt1->execute();
    $record1 = $stmt1->get_result()->fetch_assoc();

    $stmt2 = $conn->prepare("SELECT * FROM beds WHERE patient_id = ? ORDER BY assigned_at DESC LIMIT 1");
    $stmt2->bind_param("s", $patient_id);
    $stmt2->execute();
    $record2 = $stmt2->get_result()->fetch_assoc();

    if ($record1 || $record2) {
        echo json_encode(['success' => true, 'record' => ['patient_history' => $record1, 'beds' => $record2]]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Invalid action']);
exit;

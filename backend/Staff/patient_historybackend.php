<?php
include "../db_connection.php";
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {

    // --------------------
    case 'get_patient':
        $pid = (int) $_GET['patient_id'];
        $stmt = $conn->prepare("SELECT * FROM patients WHERE patient_id = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = $res->fetch_assoc();
        echo json_encode($data ?: ['error' => 'Patient not found']);
        break;

    // --------------------
    case 'get_history':
        $pid = (int) $_GET['patient_id'];
        $query = "
            SELECT ph.*, CONCAT(d.first_name, ' ', d.last_name) AS doctor_name
            FROM patient_history ph
            LEFT JOIN doctors d ON ph.doctor_id = d.doctor_id
            WHERE ph.patient_id = ?
            ORDER BY ph.admission_date DESC
        ";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $res = $stmt->get_result();
        echo json_encode($res->fetch_all(MYSQLI_ASSOC));
        break;

    // --------------------
    case 'get_single_history':
        $id = (int) $_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM patient_history WHERE history_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        echo json_encode($res->fetch_assoc());
        break;

    // --------------------
    case 'save_history':
        $id = $_POST['history_id'];
        $isUpdate = !empty($id); // check update vs insert

        if (!$isUpdate) {
            $id = random_int(100000, 999999);
        }

        $pid = $_POST['patient_id'];
        $did = $_POST['doctor_id'];
        $disease = $_POST['disease'];
        $admission = $_POST['admission_date'];
        $discharge = $_POST['discharge_date'] ?? null;
        $notes = $_POST['notes'] ?? null;
        $isDischarge = !empty($discharge);

        // Check if record exists
        $check = $conn->prepare("SELECT history_id FROM patient_history WHERE history_id = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            // Update
            $stmt = $conn->prepare("UPDATE patient_history SET doctor_id=?, disease=?, admission_date=?, discharge_date=?, notes=? WHERE history_id=?");
            $stmt->bind_param("issssi", $did, $disease, $admission, $discharge, $notes, $id);
            $stmt->execute();
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO patient_history (history_id, patient_id, doctor_id, disease, admission_date, discharge_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiissss", $id, $pid, $did, $disease, $admission, $discharge, $notes);
            $stmt->execute();
        }

        // Handle discharge logic
        if ($isDischarge) {
            // Step 1: Free the bed in `beds` table
            $stmt = $conn->prepare("UPDATE beds SET status = 'Available', patient_id = NULL, assigned_at = NULL WHERE patient_id = ?");
            $stmt->bind_param("i", $pid);
            $stmt->execute();

            // Step 2: Get bed_type and department_id
            $stmt = $conn->prepare("
                SELECT b.bed_type, p.department_id
                FROM beds b
                JOIN patients p ON b.patient_id IS NULL AND p.patient_id = ?
                WHERE b.status = 'Available'
                ORDER BY b.assigned_at DESC LIMIT 1
            ");
            $stmt->bind_param("i", $pid);
            $stmt->execute();
            $stmt->bind_result($bedType, $deptId);
            $stmt->fetch();
            $stmt->close();

            // Step 3: Update available_beds
            if (!empty($bedType) && !empty($deptId)) {
                $stmt = $conn->prepare("
                    UPDATE total_beds
                    SET available_beds = available_beds + 1
                    WHERE bed_type = ? AND department_id = ?
                ");
                $stmt->bind_param("ss", $bedType, $deptId);
                $stmt->execute();
            }
        }

        echo json_encode(['message' => $check->num_rows > 0 ? 'Record updated' : 'Record added']);
        break;

    // --------------------
    case 'delete_history':
        $id = (int) $_GET['id'];
    
        // Get the patient_id from patient_history before deleting
        $stmt = $conn->prepare("SELECT patient_id FROM patient_history WHERE history_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $patient = $res->fetch_assoc();
    
        if ($patient) {
            $patientId = $patient['patient_id'];
    
            // Check if patient has a bed assigned
            $stmt = $conn->prepare("SELECT bed_type FROM beds WHERE patient_id = ? AND status = 'Occupied'");
            $stmt->bind_param("i", $patientId);
            $stmt->execute();
            $bedRes = $stmt->get_result();
            $bed = $bedRes->fetch_assoc();
    
            if ($bed) {
                $bedType = $bed['bed_type'];
    
                // Update total_beds table: increase available_beds
                $stmt = $conn->prepare("UPDATE total_beds SET available_beds = available_beds + 1 WHERE bed_type = ?");
                $stmt->bind_param("s", $bedType);
                $stmt->execute();
    
                // Delete patient's bed record
                $stmt = $conn->prepare("DELETE FROM beds WHERE patient_id = ?");
                $stmt->bind_param("i", $patientId);
                $stmt->execute();
            }
        }
    
        // Finally delete the patient history record
        $stmt = $conn->prepare("DELETE FROM patient_history WHERE history_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    
        echo json_encode(['message' => 'Record deleted']);
        break;
    

    // --------------------
    case 'get_departments':
        $res = $conn->query("SELECT department_id, department_name FROM departments");
        echo json_encode($res->fetch_all(MYSQLI_ASSOC));
        break;

    // --------------------
    case 'get_doctors_by_department':
        $deptId = $_GET['department_id'];
        $stmt = $conn->prepare("SELECT doctor_id, first_name, last_name FROM doctors WHERE department_id = ?");
        $stmt->bind_param("s", $deptId);
        $stmt->execute();
        $result = $stmt->get_result();
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    // --------------------
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}
?>

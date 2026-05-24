<?php
require_once(__DIR__ . "/../db_connection.php");


header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

function generateRandomID($length = 6) {
    return substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length);
}

// === GET REQUESTS ===
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'getDepartments') {
        $result = $conn->query("SELECT department_id, department_name FROM departments");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        exit;
    }

    if ($action === 'getDoctors' && isset($_GET['department_id'])) {
        $stmt = $conn->prepare("SELECT doctor_id, first_name, last_name FROM doctors WHERE department_id = ?");
        $stmt->bind_param("s", $_GET['department_id']);
        $stmt->execute();
        echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
        exit;
    }

    if ($action === 'getParentSlots' && isset($_GET['doctor_id'], $_GET['date'])) {
        $stmt = $conn->prepare("
            SELECT slot_id, start_time, end_time 
            FROM doctor_slots 
            WHERE doctor_id = ? AND slot_date = ? AND parent_slot_id IS NULL
        ");
        $stmt->bind_param("is", $_GET['doctor_id'], $_GET['date']);
        $stmt->execute();
        echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
        exit;
    }

    if ($action === 'getSubSlots' && isset($_GET['parent_slot_id'], $_GET['doctor_id'], $_GET['date'])) {
        $stmt = $conn->prepare("
            SELECT slot_id, slot_number, is_booked 
            FROM doctor_slots 
            WHERE parent_slot_id = ? AND doctor_id = ? AND slot_date = ?
        ");
        $stmt->bind_param("sis", $_GET['parent_slot_id'], $_GET['doctor_id'], $_GET['date']);
        $stmt->execute();
        echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid GET action']);
    exit;
}

// === POST REQUESTS ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    $action = $input['action'] ?? '';

    if ($action === 'update') {
        $stmt = $conn->prepare("UPDATE appointments SET appointment_date=?, slot_time=?, slot_number=?, type=? WHERE appointment_id=?");
        $stmt->bind_param("ssisi", $input['appointment_date'], $input['slot_time'], $input['slot_number'], $input['type'], $input['appointment_id']);
        $success = $stmt->execute();

        echo json_encode([
            "success" => $success,
            "message" => $success ? "Appointment updated successfully" : "Failed to update appointment"
        ]);
        exit;
    }

    if ($action === 'cancel') {
        exit;
    }

    $required = ['slot_id', 'patient_id', 'doctor_id', 'department_id', 'appointment_date', 'slot_number', 'type'];
    foreach ($required as $field) {
        if (!isset($input[$field]) || $input[$field] === '') {
            echo json_encode(['success' => false, 'message' => "Missing field: $field"]);
            exit;
        }
    }

    $slot_id = $input['slot_id'];
    $patient_id = (int)$input['patient_id'];
    $doctor_id = (int)$input['doctor_id'];
    $department_id = $input['department_id'] === "null" ? null : $input['department_id'];
    $appointment_date = $input['appointment_date'];
    $slot_number = (int)$input['slot_number'];
    $type = $input['type'];
    $payment_id = $input['payment_id'] ?? null;
    $payment_status = $input['payment_status'] ?? 'success';  // Default to 'success'
    $amount_paid = $input['amount_paid'] ?? 500;  // Example default (₹5.00 or ₹500 paise)

    $status = 'Booked';

    $stmt = $conn->prepare("SELECT slot_id, start_time, parent_slot_id FROM doctor_slots WHERE slot_id = ?");
    $stmt->bind_param("s", $slot_id);
    $stmt->execute();
    $slotRow = $stmt->get_result()->fetch_assoc();

    if (!$slotRow) {
        echo json_encode(['success' => false, 'message' => 'Slot not found']);
        exit;
    }

    if (is_null($slotRow['parent_slot_id'])) {
        echo json_encode(['success' => false, 'message' => 'Cannot book a parent slot directly']);
        exit;
    }

    $parent_id = $slotRow['parent_slot_id'];
    $stmt = $conn->prepare("SELECT start_time FROM doctor_slots WHERE slot_id = ?");
    $stmt->bind_param("s", $parent_id);
    $stmt->execute();
    $parentSlot = $stmt->get_result()->fetch_assoc();

    if (!$parentSlot) {
        echo json_encode(['success' => false, 'message' => 'Invalid parent slot reference']);
        exit;
    }

    $baseTime = strtotime($parentSlot['start_time']);
    $slotTime = date("H:i:s", $baseTime + (($slot_number - 1) * 30 * 60));

    $check = $conn->prepare("SELECT is_booked FROM doctor_slots WHERE slot_id = ?");
    $check->bind_param("s", $slot_id);
    $check->execute();
    $checkResult = $check->get_result()->fetch_assoc();

    if (!$checkResult || $checkResult['is_booked'] == 1) {
        echo json_encode(['success' => false, 'message' => 'This slot is already booked']);
        exit;
    }

    $appointment_id = generateRandomID();

    $insert = $conn->prepare("
    INSERT INTO appointments 
    (appointment_id, slot_id, patient_id, doctor_id, department_id, appointment_date, slot_time, slot_number, type, status, payment_id, payment_status, amount_paid)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $insert->bind_param("ssiisssissssi", 
        $appointment_id,
        $slot_id,
        $patient_id,
        $doctor_id,
        $department_id,
        $appointment_date,
        $slotTime,
        $slot_number,
        $type,
        $status,
        $payment_id,
        $payment_status,
        $amount_paid
    );


    if ($insert->execute()) {
        // Mark subslot as booked
        $update = $conn->prepare("UPDATE doctor_slots SET is_booked = 1 WHERE slot_id = ?");
        $update->bind_param("s", $slot_id);
        $update->execute();

        // // Decrease total_slots in parent
        // $decrease = $conn->prepare("UPDATE doctor_slots SET total_slots = total_slots - 1 WHERE slot_id = ?");
        // $decrease->bind_param("s", $parent_id);
        // $decrease->execute();

        echo json_encode([
            'success' => true,
            'message' => '',
            'appointment_id' => $appointment_id
        ]);
         
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to insert appointment', 'error' => $insert->error]);
    }

    exit;
}


if ($action === 'getAppointments' && isset($_GET['patient_id'])) {
    $stmt = $conn->prepare("
        SELECT 
            a.appointment_id,
            a.slot_id,
            a.slot_number,
            a.appointment_date,
            a.slot_time,
            a.type,
            a.status,
            d.first_name AS doctor_first_name,
            d.last_name AS doctor_last_name
        FROM appointments a
        JOIN doctors d ON d.doctor_id = a.doctor_id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date ASC
    ");
    $stmt->bind_param("s", $_GET['patient_id']);
    $stmt->execute();

    $result = $stmt->get_result();
    $appointments = [];

    while ($row = $result->fetch_assoc()) {
        $row['doctor_name'] = $row['doctor_first_name'] . ' ' . $row['doctor_last_name'];
        unset($row['doctor_first_name'], $row['doctor_last_name']);
        
        // Ensure slot_id is included
        $appointments[] = $row;
    }
    

    echo json_encode($appointments);
    exit;
}

// === CANCEL APPOINTMENT ===
if ($action === 'cancel') {
    $input = json_decode(file_get_contents("php://input"), true); // Get input data
    if (!isset($input['appointment_id'])) {
        echo json_encode(['success' => false, 'message' => 'Missing appointment_id']);
        exit;
    }

    $appointment_id = $input['appointment_id'];

    // Get the appointment details
    $stmt = $conn->prepare("SELECT slot_id FROM appointments WHERE appointment_id = ?");
    $stmt->bind_param("s", $appointment_id);
    $stmt->execute();
    $slotResult = $stmt->get_result()->fetch_assoc();

    if (!$slotResult) {
        echo json_encode(['success' => false, 'message' => 'Appointment not found']);
        exit;
    }

    $slotId = $slotResult['slot_id'];

    // Mark the specific slot as unbooked
    $updateSlot = $conn->prepare("UPDATE doctor_slots SET is_booked = 0 WHERE slot_id = ?");
    $updateSlot->bind_param("s", $slotId);
    $updateSlot->execute();

    // Get the parent slot ID
    $stmt = $conn->prepare("SELECT parent_slot_id FROM doctor_slots WHERE slot_id = ?");
    $stmt->bind_param("s", $slotId);
    $stmt->execute();
    $parentResult = $stmt->get_result()->fetch_assoc();
    $parentId = $parentResult['parent_slot_id'];

    // Increase the total slots for the parent slot
    $inc = $conn->prepare("UPDATE doctor_slots SET total_slots = total_slots + 1 WHERE slot_id = ?");
    $inc->bind_param("s", $parentId);
    $inc->execute();

    // Update the status of the appointment to 'Cancelled'
    $stmt = $conn->prepare("UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?");
    $stmt->bind_param("s", $appointment_id); // Use the specific appointment ID here
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Appointment cancelled successfully.']);
    exit;
}



// === Fallback ===
echo json_encode(['success' => false, 'message' => 'Invalid request method']);
exit;

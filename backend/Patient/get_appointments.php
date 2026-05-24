<?php
require_once(__DIR__ . "/../db_connection.php");

session_start();

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone setup
date_default_timezone_set('Asia/Kolkata');

$method = $_SERVER['REQUEST_METHOD'];
$patient_id = $_GET['patient_id'] ?? ($_SESSION['patient_id'] ?? '');

if (!$patient_id) {
    echo json_encode(['success' => false, 'message' => 'Patient not logged in']);
    exit;
}

// ============================
// GET: Fetch appointments
// ============================
if ($method === 'GET') {
    $query = "
        SELECT 
            a.appointment_id,
            a.appointment_date,
            a.slot_time,
            a.slot_number,
            a.type,
            a.status,
            a.slot_id,
            d.first_name,
            d.last_name
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date DESC, a.slot_time DESC
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $upcoming = [];
    $past = [];
    $cancelled = [];
    $now = time();

    while ($row = $result->fetch_assoc()) {
        $appointment_time = strtotime($row['appointment_date'] . ' ' . $row['slot_time']);
        $row['doctor_name'] = "Dr. " . $row['first_name'] . " " . $row['last_name'];
        unset($row['first_name'], $row['last_name']);

        $status = strtolower($row['status']);

        if ($status === 'cancelled') {
            $cancelled[] = $row;
        } elseif ($status === 'booked') {
            if ($appointment_time > $now) {
                $upcoming[] = $row;
            } else {
                $past[] = $row;
            }
        } elseif ($status === 'completed') {
            $past[] = $row;  // ✅ Add completed appointments to past
        }
    }


    echo json_encode([
        'success' => true,
        'upcoming' => $upcoming,
        'past' => $past,
        'cancelled' => $cancelled
    ]);
    exit;
}

// ============================
// POST: Cancel or Update
// ============================
if ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    $action = $input['action'] ?? '';

    // Cancel Appointment
    if ($action === 'cancel') {
        $appointment_id = $input['appointment_id'] ?? null;
        $slot_id = $input['slot_id'] ?? null;

        if (!$appointment_id || !$slot_id) {
            echo json_encode(['success' => false, 'message' => 'Missing appointment_id or slot_id']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?");
        $stmt->bind_param("i", $appointment_id);
        $stmt->execute();

        $updateSlot = $conn->prepare("UPDATE doctor_slots SET is_booked = 0 WHERE slot_id = ?");
        $updateSlot->bind_param("i", $slot_id);
        $updateSlot->execute();

        echo json_encode(['success' => true, 'message' => 'Appointment cancelled successfully']);
        exit;
    }

    // Update Appointment
    if ($action === 'update') {
        $required = ['appointment_id', 'appointment_date', 'slot_time', 'slot_number', 'type'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                echo json_encode(['success' => false, 'message' => "Missing field: $field"]);
                exit;
            }
        }

        $stmt = $conn->prepare("
            UPDATE appointments 
            SET appointment_date = ?, slot_time = ?, slot_number = ?, type = ?
            WHERE appointment_id = ?
        ");
        $stmt->bind_param(
            "ssisi",
            $input['appointment_date'],
            $input['slot_time'],
            $input['slot_number'],
            $input['type'],
            $input['appointment_id']
        );

        $success = $stmt->execute();

        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Appointment updated successfully' : 'Failed to update appointment'
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request method']);
exit;

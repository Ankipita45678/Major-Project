<?php
require_once(__DIR__ . "/../db_connection.php");

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => false, "message" => "Invalid request method"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$doctor_id = isset($data['doctor_id']) ? filter_var($data['doctor_id'], FILTER_VALIDATE_INT) : null;
$date = isset($data['date']) ? $data['date'] : null;
$appointment_id = $data['appointment_id'] ?? null;
$slot_id = $data['slot_id'] ?? null;
$status = $data['status'] ?? null;

try {
    // Handle status update if appointment_id and status are provided
    if ($appointment_id && $slot_id && $status) {
        $updateQuery = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ? AND slot_id = ?");
        if (!$updateQuery) {
            throw new Exception("Failed to prepare update statement: " . $conn->error);
        }
        $updateQuery->bind_param("sss", $status, $appointment_id, $slot_id);

        $updateQuery->execute();
    
        echo json_encode(["status" => true, "message" => "Status updated"]);
        exit;
    }
    

    // Validate doctor_id and date
    if (!$doctor_id || !$date) {
        echo json_encode(["status" => false, "message" => "Missing or invalid doctor ID or date"]);
        exit;
    }

    // Fetch all slot IDs
    $slotQuery = $conn->prepare("
        SELECT slot_id 
        FROM doctor_slots 
        WHERE doctor_id = ? AND slot_date = ?
    ");

    if (!$slotQuery) {
        throw new Exception("Failed to prepare slot query: " . $conn->error);
    }

    $slotQuery->bind_param("is", $doctor_id, $date);
    $slotQuery->execute();
    $slotResult = $slotQuery->get_result();

    $slot_ids = [];
    while ($row = $slotResult->fetch_assoc()) {
        $slot_ids[] = $row['slot_id'];
    }

    if (empty($slot_ids)) {
        echo json_encode(["status" => true, "appointments" => []]);
        exit;
    }

    // Dynamic query for IN clause
    $placeholders = implode(',', array_fill(0, count($slot_ids), '?'));
    $query = "
    SELECT 
        a.appointment_id,
        a.slot_id,
        ds.slot_number,
        ds.slot_date AS appointment_date,
        a.patient_id,
        a.slot_time,
        a.type,
        a.status,
        p.first_name,
        p.last_name,
        p.email,
        p.phone_number,
        p.profile_image 
    FROM appointments a
    JOIN doctor_slots ds ON a.slot_id = ds.slot_id
    JOIN patients p ON a.patient_id = p.patient_id
    WHERE a.slot_id IN ($placeholders)
    AND ds.slot_date = ?
    AND ds.doctor_id = ?
  
    ORDER BY ds.slot_number ASC
";


    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Failed to prepare appointment query: " . $conn->error);
    }

    $types = str_repeat('i', count($slot_ids)) . 'si'; // 's' for date, 'i' for doctor_id
    $params = array_merge($slot_ids, [$date, $doctor_id]);
    $stmt->bind_param($types, ...$params);
    
    $stmt->execute();
    $result = $stmt->get_result();

    $appointments = [];
    while ($row = $result->fetch_assoc()) {
        $appointments[] = [
            "appointment_id" => $row["appointment_id"],
            "slot_id"        => $row["slot_id"],
            "slot_number"    => $row["slot_number"],
            "appointment_date" => $row["appointment_date"],
            "slot_time"      => $row["slot_time"],
            "type"           => $row["type"],
            "status"         => $row["status"],
            "patient_id"     => $row["patient_id"],
            "patient_name"   => $row["first_name"] . " " . $row["last_name"],
            "email"          => $row["email"],
            "phone_number"   => $row["phone_number"],
            "profile_photo"  => $row["profile_image"] ?: 'default.jpg'
        ];
    }

    echo json_encode(["status" => true, "appointments" => $appointments]);

} catch (Exception $e) {
    echo json_encode([
        "status" => false,
        "message" => "Server error",
        "error" => $e->getMessage()
    ]);
}
?>

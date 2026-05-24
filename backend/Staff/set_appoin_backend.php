<?php
require_once '../db_connection.php';
header('Content-Type: application/json');

function generateRandomId($length = 6) {
    return substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', $length)), 0, $length);
}

// === GET REQUEST HANDLING ===
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'getDepartments':
            $result = $conn->query("SELECT department_id, department_name FROM departments");
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
            break;

        case 'getDoctors':
            if (!isset($_GET['department_id'])) {
                echo json_encode([]);
                break;
            }
            $stmt = $conn->prepare("SELECT doctor_id, first_name, last_name FROM doctors WHERE department_id = ?");
            $stmt->bind_param("s", $_GET['department_id']);
            $stmt->execute();
            $result = $stmt->get_result();

            $doctors = [];
            while ($row = $result->fetch_assoc()) {
                $row['full_name'] = $row['first_name'] . ' ' . $row['last_name'];
                $doctors[] = $row;
            }
            echo json_encode($doctors);
            break;

        case 'getSlots':
            if (!isset($_GET['doctor_id'], $_GET['slot_date'])) {
                echo json_encode([]);
                break;
            }
            $stmt = $conn->prepare("
            SELECT slot_id, start_time, end_time, is_booked, slot_number, parent_slot_id, total_slots 
            FROM doctor_slots 
            WHERE doctor_id = ? AND slot_date = ?
            ORDER BY start_time
        ");
        
            $stmt->bind_param("is", $_GET['doctor_id'], $_GET['slot_date']);
            $stmt->execute();
            echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
            break;

        case 'getSingleSlot':
            if (!isset($_GET['slot_id'])) {
                echo json_encode(['error' => 'Slot ID required']);
                break;
            }
            $stmt = $conn->prepare("
                SELECT ds.*, d.department_id 
                FROM doctor_slots ds 
                JOIN doctors d ON ds.doctor_id = d.doctor_id 
                WHERE slot_id = ?
            ");
            $stmt->bind_param("s", $_GET['slot_id']);
            $stmt->execute();
            echo json_encode($stmt->get_result()->fetch_assoc());
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
    exit;
}

// === POST REQUEST HANDLING ===
$input = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true);
    } else {
        $input = $_POST;
    }
}

$action = $input['action'] ?? '';

switch ($action) {
    case 'deleteSlot':
        $slot_id = $input['slot_id'] ?? '';
        if (!$slot_id) {
            echo json_encode(['success' => false, 'message' => 'Slot ID required.']);
            exit;
        }
    
        $stmt = $conn->prepare("SELECT parent_slot_id FROM doctor_slots WHERE slot_id = ?");
        $stmt->bind_param("s", $slot_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $slot = $result->fetch_assoc();
    
        if (!$slot) {
            echo json_encode(['success' => false, 'message' => 'Slot not found.']);
            exit;
        }
    
        if ($slot['parent_slot_id']) {
            // This is a subslot — delete only it
            $stmt = $conn->prepare("DELETE FROM doctor_slots WHERE slot_id = ?");
            $stmt->bind_param("s", $slot_id);
            $stmt->execute();
        
            // Now update total_slots of parent
            $updateStmt = $conn->prepare("UPDATE doctor_slots SET total_slots = total_slots - 1 WHERE slot_id = ?");
            $updateStmt->bind_param("s", $slot['parent_slot_id']);
            $updateStmt->execute();
        } else {
            // This is a main slot — delete main + its subslots
            $stmt = $conn->prepare("DELETE FROM doctor_slots WHERE slot_id = ? OR parent_slot_id = ?");
            $stmt->bind_param("ss", $slot_id, $slot_id);
            $stmt->execute();
        }
        
    
        $stmt->execute();
    
        echo json_encode(['success' => true, 'message' => 'Slot deleted successfully.']);
        exit;
      
            case 'updateSlot':
                // Get all required inputs FIRST
                $slot_id     = $input['slot_id'] ?? '';
                $doctor_id   = $input['doctor_id'] ?? '';
                $slot_date   = $input['slot_date'] ?? '';
                $start_time  = $input['start_time'] ?? '';
                $end_time    = $input['end_time'] ?? '';
                $slot_number = $input['slot_number'] ?? '';
            
                if (!$slot_id || !$doctor_id || !$slot_date || !$start_time || !$end_time || !$slot_number) {
                    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
                    exit;
                }
            
                // Fetch the slot from DB
                $stmt = $conn->prepare("SELECT * FROM doctor_slots WHERE slot_id = ?");
                $stmt->bind_param("s", $slot_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $slot = $result->fetch_assoc();
            
                if (!$slot) {
                    echo json_encode(['success' => false, 'message' => 'Slot not found.']);
                    exit;
                }
            
                // If parent slot
                if ($slot['parent_slot_id'] === null) {

                // 1. Update parent slot (now includes slot_date)
                $stmt = $conn->prepare("
                    UPDATE doctor_slots 
                    SET start_time = ?, end_time = ?, slot_date = ?, slot_number = NULL 
                    WHERE slot_id = ?
                ");
                    $stmt->bind_param("sssi", $start_time, $end_time, $slot_date, $slot_id);
                    $stmt->execute();
            

            
                    // 2. Delete old sub-slots
                    $stmt = $conn->prepare("DELETE FROM doctor_slots WHERE parent_slot_id = ?");
                    $stmt->bind_param("s", $slot_id);
                    $stmt->execute();
            
                    // 3. Regenerate new sub-slots
                    $start = new DateTime($start_time);
                    $end = new DateTime($end_time);
                    $interval = new DateInterval('PT30M');
            
                    $conn->begin_transaction();
                    try {
                        $index = 1;
                        while ($start < $end) {
                            $slot_start = $start->format('H:i:s');
                            $start->add($interval);
                            $slot_end = $start->format('H:i:s');
                        
                            $new_id = bin2hex(random_bytes(6));
                        
                            $stmt = $conn->prepare("
                                INSERT INTO doctor_slots 
                                (slot_id, doctor_id, slot_date, start_time, end_time, slot_number, is_booked, parent_slot_id)
                                VALUES (?, ?, ?, ?, ?, ?, 0, ?)
                            ");
                            $stmt->bind_param("sisssis", $new_id, $doctor_id, $slot_date, $slot_start, $slot_end, $index, $slot_id);
                            $stmt->execute();
                        
                            $index++;
                        }
                        
            
                        $conn->commit();
                        echo json_encode(['success' => true, 'message' => 'Parent slot and sub-slots updated successfully.']);
                    } catch (Exception $e) {
                        $conn->rollback();
                        echo json_encode(['success' => false, 'message' => 'Error updating sub-slots: ' . $e->getMessage()]);
                    }
                    exit;
                }
            
                // If it is a sub-slot: run validation and update as usual
                // [You can paste your validation + update logic for sub-slot here]
            
            // ✅ Else, continue for sub-slot update (add your logic below here)
        

            $today = new DateTime();
            $today->setTime(0, 0, 0);
            
            $selectedDate = new DateTime($slot_date);
            $selectedDate->setTime(0, 0, 0);
            
            $interval = $today->diff($selectedDate);
            $diffDays = (int)$interval->format('%r%a'); // relative days (can be negative)
            
            if ($diffDays < 0 || $diffDays > 6) {
                echo json_encode(['success' => false, 'message' => 'Date must be within the next 7 days.']);
                exit;
            }
            

        $start = new DateTime($start_time);
        $end = new DateTime($end_time);
        $duration = ($end->getTimestamp() - $start->getTimestamp()) / 60;
        if ($duration <= 0 || $duration % 30 !== 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid time range. Must be a multiple of 30 minutes.']);
            exit;
        }
        if ((int)$slot_number > 6) {
            echo json_encode(['success' => false, 'message' => 'Max 6 slots per doctor per day allowed.']);
            exit;
        }

        // Overlap check (9 placeholders)
        $stmt = $conn->prepare("
            SELECT 1 FROM doctor_slots 
            WHERE doctor_id = ? AND slot_date = ? AND slot_id != ? AND (
                (start_time < ? AND end_time > ?) OR
                (start_time < ? AND end_time > ?) OR
                (start_time >= ? AND end_time <= ?)
            )
        ");
        // doctor_id is assumed integer; adjust type if needed
        $stmt->bind_param("issssssss", $doctor_id, $slot_date, $slot_id, $end_time, $end_time, $start_time, $start_time, $start_time, $end_time);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Overlapping slot exists.']);
            exit;
        }

        $stmt = $conn->prepare("
        UPDATE doctor_slots 
        SET start_time = ?, end_time = ?, total_slots = ? 
        WHERE slot_id = ?
    ");
    $stmt->bind_param("ssis", $start_time, $end_time, $slot_number, $slot_id); // $slot_number here is acting as total_slots
    



        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Slot updated successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Slot update failed.']);
        }
        exit;

        default:
        $doctor_id    = $input['doctor_id'] ?? '';
        $slot_date    = $input['slot_date'] ?? '';
        $start_time   = $input['start_time'] ?? '';
        $end_time     = $input['end_time'] ?? '';
        $slot_number  = $input['slot_number'] ?? '';
    
        if (!$doctor_id || !$slot_date || !$start_time || !$end_time || !$slot_number) {
            echo json_encode(['success' => false, 'message' => 'All fields are required.']);
            exit;
        }
    
        $today = new DateTime();
$today->setTime(0, 0, 0);

$selectedDate = new DateTime($slot_date);
$selectedDate->setTime(0, 0, 0);

$interval = $today->diff($selectedDate);
$diffDays = (int)$interval->format('%r%a'); // relative days (can be negative)

if ($diffDays < 0 || $diffDays > 6) {
    echo json_encode(['success' => false, 'message' => 'Date must be within the next 7 days.']);
    exit;
}

    
        $start = new DateTime($start_time);
        $end = new DateTime($end_time);
        $duration = ($end->getTimestamp() - $start->getTimestamp()) / 60;
        if ($duration <= 0 || $duration % 30 !== 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid time range. Must be a multiple of 30 minutes.']);
            exit;
        }
        if ((int)$slot_number > 6) {
            echo json_encode(['success' => false, 'message' => 'Max 6 slots per doctor per day allowed.']);
            exit;
        }
    
        // Check for existing slots count
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM doctor_slots WHERE doctor_id = ? AND slot_date = ? AND parent_slot_id IS NULL");
        $stmt->bind_param("is", $doctor_id, $slot_date);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc()['count'];
        if ($existing >= 6) {
            echo json_encode(['success' => false, 'message' => 'Doctor already has 6 main slots on this day.']);
            exit;
        }
    
        // Overlap check
        $stmt = $conn->prepare("
            SELECT 1 FROM doctor_slots 
            WHERE doctor_id = ? AND slot_date = ? AND parent_slot_id IS NULL AND (
                (start_time < ? AND end_time > ?) OR
                (start_time < ? AND end_time > ?) OR
                (start_time >= ? AND end_time <= ?)
            )
        ");
        $stmt->bind_param("isssssss", $doctor_id, $slot_date, $end_time, $end_time, $start_time, $start_time, $start_time, $end_time);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Overlapping slot exists.']);
            exit;
        }
    

        // Generate main slot
        $main_slot_id = generateRandomId();
        $stmt = $conn->prepare("
            INSERT INTO doctor_slots (slot_id, doctor_id, slot_date, start_time, end_time, total_slots, is_booked, parent_slot_id, slot_number)
            VALUES (?, ?, ?, ?, ?, ?, 0, NULL, NULL)
        ");
        $stmt->bind_param("sisssi", $main_slot_id, $doctor_id, $slot_date, $start_time, $end_time, $slot_number); // slot_number = total_slots now





        if (!$stmt->execute()) {
            echo json_encode(['success' => false, 'message' => 'Main slot creation failed.']);
            exit;
        }
    
        // Create sub-slots
        $current = new DateTime($start_time);
        $endTime = new DateTime($end_time);
        $sub_slot_number = 1;
        $sub_slots_inserted = 0;
    
        while ($current < $endTime && $sub_slot_number <= 6) {
            $next = clone $current;
            $next->modify('+30 minutes');
    
            if ($next > $endTime) break;
    
            $sub_slot_id = generateRandomId();
            $sub_start = $current->format('H:i:s');
            $sub_end = $next->format('H:i:s');
    
            $stmt = $conn->prepare("
                INSERT INTO doctor_slots (slot_id, doctor_id, slot_date, start_time, end_time, slot_number, is_booked, parent_slot_id)
                VALUES (?, ?, ?, ?, ?, ?, 0, ?)
            ");
            $stmt->bind_param("sisssis", $sub_slot_id, $doctor_id, $slot_date, $sub_start, $sub_end, $sub_slot_number, $main_slot_id);
            $stmt->execute();
    
            $current = $next;
            $sub_slot_number++;
            $sub_slots_inserted++;
        }
    
        $nameStmt = $conn->prepare("SELECT first_name, last_name FROM doctors WHERE doctor_id = ?");
        $nameStmt->bind_param("i", $doctor_id);
        $nameStmt->execute();
        $nameData = $nameStmt->get_result()->fetch_assoc();
        $doctorName = $nameData ? $nameData['first_name'] . ' ' . $nameData['last_name'] : 'Unknown';
    
        echo json_encode([
            'success' => true,
            'message' => "Main slot created for Dr. $doctorName with $sub_slots_inserted sub-slots.",
            'main_slot_id' => $main_slot_id
        ]);
        exit;
}
?>

<?php
include '../db_connection.php';

// ======================== UTILITY ========================


// ================== BLOOD INVENTORY =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mode'])) {
  $mode = $_POST['mode'];
  $group = $_POST['blood_group'] ?? '';
  $quantity = (int)($_POST['quantity'] ?? 0);
  $expiry = $_POST['expiration_date'] ?? '';
  $status = (strtotime($expiry) >= strtotime(date("Y-m-d"))) ? 'available' : 'expired';
  $blood_id = $_POST['blood_id'] ?? '';

  if ($mode === 'delete') {
    $stmt = $conn->prepare("DELETE FROM blood_inventory WHERE blood_id = ?");
    $stmt->bind_param("s", $blood_id);
    $stmt->execute();
    echo json_encode(["message" => "Blood entry deleted"]);
    exit;
  }

  if ($mode === 'update') {
    $stmt = $conn->prepare("UPDATE blood_inventory SET blood_group = ?, quantity = ?, expiration_date = ?, status = ? WHERE blood_id = ?");
    $stmt->bind_param("sisss", $group, $quantity, $expiry, $status, $blood_id);
    $stmt->execute();
    echo json_encode(["message" => "Blood entry updated"]);
    exit;
  }

  if ($request_mode === 'create') {
    $request_id = rand(100000, 999999); // Generate a unique ID manually

    // Check for uniqueness (optional but recommended)
    $check = $conn->prepare("SELECT request_id FROM blood_requests WHERE request_id = ?");
    $check->bind_param("i", $request_id);
    $check->execute();
    $check->store_result();
    while ($check->num_rows > 0) {
        $request_id = rand(100000, 999999); // regenerate if exists
        $check->bind_param("i", $request_id);
        $check->execute();
        $check->store_result();
    }

    $stmt = $conn->prepare("INSERT INTO blood_requests (request_id, patient_id, blood_group, quantity, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $request_id, $patient_id, $blood_group, $quantity, $status);

    $stmt->execute();

    echo json_encode([
        "message" => "Blood request created",
        "request_id" => $request_id
    ]);
    exit;
}



  echo json_encode(["error" => "Invalid mode"]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['mode'] ?? '') === 'fetch') {
  $result = $conn->query("SELECT * FROM blood_inventory ORDER BY expiration_date ASC");
  $data = [];
  while ($row = $result->fetch_assoc()) {
    $data[] = $row;
  }
  echo json_encode($data);
  exit;
}

// ================== BLOOD REQUESTS =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_mode'])) {
  $request_mode = $_POST['request_mode'];
  $request_id = $_POST['request_id'] ?? null;
  $patient_id = $_POST['patient_id'] ?? 0;
  $blood_group = $_POST['blood_group'] ?? '';
  $quantity = (int)($_POST['quantity'] ?? 0);
  $status = $_POST['status'] ?? 'pending';

  // Validate ENUM status
  $valid_statuses = ['pending', 'approved', 'rejected', 'fulfilled'];
  if (!in_array($status, $valid_statuses)) {
    echo json_encode(["error" => "Invalid status"]);
    exit;
  }

  if ($request_mode === 'delete') {
    $stmt = $conn->prepare("DELETE FROM blood_requests WHERE request_id = ?");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    echo json_encode(["message" => "Blood request deleted"]);
    exit;
  }

  if ($request_mode === 'update') {
    $stmt = $conn->prepare("UPDATE blood_requests SET patient_id = ?, blood_group = ?, quantity = ?, status = ? WHERE request_id = ?");
    $stmt->bind_param("isisi", $patient_id, $blood_group, $quantity, $status, $request_id);
    $stmt->execute();
    echo json_encode(["message" => "Blood request updated"]);
    exit;
  }

  if ($request_mode === 'create') {
    // Generate a unique 6-digit numeric request ID
    do {
      $request_id = rand(100000, 999999);
      $check = $conn->prepare("SELECT request_id FROM blood_requests WHERE request_id = ?");
      $check->bind_param("i", $request_id);
      $check->execute();
      $check->store_result();
    } while ($check->num_rows > 0);
  
    $stmt = $conn->prepare("INSERT INTO blood_requests (request_id, patient_id, blood_group, quantity, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $request_id, $patient_id, $blood_group, $quantity, $status);

    $stmt->execute();
  
    echo json_encode([
      "message" => "Blood request created",
      "request_id" => $request_id
    ]);
    exit;
  }
  

  echo json_encode(["error" => "Invalid request mode"]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['request_mode'] ?? '') === 'fetch') {
  $result = $conn->query("SELECT * FROM blood_requests ORDER BY request_date DESC");
  $data = [];
  while ($row = $result->fetch_assoc()) {
    $data[] = $row;
  }
  echo json_encode($data);
  exit;
}

// ================== PATIENT ID VALIDATION =====================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['check_patient'])) {
  $patient_id = $_GET['check_patient'];
  $stmt = $conn->prepare("SELECT first_name, last_name FROM patients WHERE patient_id = ?");
  $stmt->bind_param("s", $patient_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    echo json_encode([
      "exists" => true,
      "full_name" => $row['first_name'] . ' ' . $row['last_name']
    ]);
  } else {
    echo json_encode(["exists" => false]);
  }
  exit;
}
?>

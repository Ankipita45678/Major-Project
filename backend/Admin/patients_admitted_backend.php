<?php
// Include the database connection
include('../db_connection.php');

// Get the mode from the request (to handle specific queries)
$mode = isset($_GET['mode']) ? $_GET['mode'] : '';

// 1. Handle the department pie chart data
if ($mode == 'department_pie') {
    // SQL query to get the department name and the patient count
    $sql = "
    SELECT d.department_name, COUNT(ph.patient_id) AS patient_count
    FROM patient_history ph
    JOIN doctors doc ON ph.doctor_id = doc.doctor_id
    JOIN departments d ON doc.department_id = d.department_id
    GROUP BY d.department_name
    ";

    $result = $conn->query($sql);

    $departments = [];
    $counts = [];

    // Process query results and store them in arrays
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row['department_name'];
        $counts[] = (int)$row['patient_count'];
    }

    // Return the data in JSON format for the frontend
    echo json_encode([
        'labels' => $departments,
        'counts' => $counts
    ]);
}

// 2. Fetch patient details based on the Patient ID
if ($mode == 'fetch_patient') {
    // Get the patient ID from the request
    $patient_id = isset($_GET['patient_id']) ? $_GET['patient_id'] : '';

    if ($patient_id == '') {
        echo json_encode(['error' => 'Patient ID is required']);
        exit;
    }

    // SQL query to fetch the patient's details from the relevant tables
    $sql = "
    SELECT 
        p.first_name AS patient_name,
        p.last_name,
        p.profile_image,
        ph.admission_date,
        ph.discharge_date,
        ph.disease,
        doc.first_name AS doctor_first_name,
        doc.last_name AS doctor_last_name,
        d.department_name,
        b.bed_type,
        b.bed_number
    FROM patient_history ph
    JOIN patients p ON ph.patient_id = p.patient_id
    JOIN doctors doc ON ph.doctor_id = doc.doctor_id
    JOIN departments d ON doc.department_id = d.department_id
    JOIN beds b ON p.patient_id = b.patient_id
    WHERE ph.patient_id = ?
    ";
    

    // Prepare and execute the SQL query
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if patient exists
    if ($result->num_rows > 0) {
        // Fetch the patient details
        $patient = $result->fetch_assoc();

        // Return the patient details in JSON format
        echo json_encode([
            'patient_name' => $patient['patient_name'] . ' ' . $patient['last_name'],
            'doctor_name' => $patient['doctor_first_name'] . ' ' . $patient['doctor_last_name'],
            'department_name' => $patient['department_name'],
            'disease' => $patient['disease'],
            'admission_date' => $patient['admission_date'],
            'discharge_date' => $patient['discharge_date'],
            'bed_type' => $patient['bed_type'],
            'bed_number' => $patient['bed_number'],
            'profile_image' => $patient['profile_image'] ?? null
        ]);
        
    } else {
        echo json_encode(['error' => 'No patient found with the given ID']);
    }

    $stmt->close();
}





// 3. Fetch all patients with full details
if ($mode == 'all_patients_minimal') {
    $sql = "
        SELECT 
            p.patient_id,
            p.user_id,
            CONCAT(p.first_name, ' ', p.last_name) AS full_name,
            p.phone_number,
            p.address,
            p.email,
            p.profile_image,
            CASE 
                WHEN EXISTS (
                    SELECT 1 FROM patient_history ph WHERE ph.patient_id = p.patient_id
                ) THEN 'Yes' ELSE 'No'
            END AS is_admitted
        FROM patients p
    ";

    $result = $conn->query($sql);
    $patients = [];

    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }

    echo json_encode($patients);
    exit;
}


?>

<?php
require_once '../db_connection.php';

$query = "
    SELECT 
        a.payment_id,
        a.amount_paid,
        a.payment_status,
        a.appointment_date,
        a.slot_time,
        p.first_name AS patient_fname,
        p.last_name AS patient_lname,
        d.first_name AS doctor_fname,
        d.last_name AS doctor_lname
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    JOIN doctors d ON a.doctor_id = d.doctor_id
    WHERE a.payment_status = 'Paid' OR a.payment_id IS NOT NULL
    ORDER BY a.appointment_date DESC, a.slot_time DESC
";

$result = mysqli_query($conn, $query);

$data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($data);
?>

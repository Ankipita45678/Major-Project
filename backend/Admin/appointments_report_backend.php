<?php
require '../db_connection.php';
require_once '../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Get date range from POST
$start = isset($_POST['start']) ? $_POST['start'] : null;
$end = isset($_POST['end']) ? $_POST['end'] : null;

$dateCondition = '';
if ($start && $end) {
    $dateCondition = "WHERE appointment_date BETWEEN '$start' AND '$end'";
} elseif ($start) {
    $dateCondition = "WHERE appointment_date >= '$start'";
} elseif ($end) {
    $dateCondition = "WHERE appointment_date <= '$end'";
}

// Queries
$deptStats = $conn->query("
    SELECT d.department_name, COUNT(*) AS total, 
           SUM(status = 'Cancelled') AS cancelled 
    FROM appointments a 
    JOIN departments d USING(department_id) 
    $dateCondition
    GROUP BY a.department_id
")->fetch_all(MYSQLI_ASSOC);

$timeStats = $conn->query("
    SELECT slot_time, COUNT(*) AS c 
    FROM appointments 
    $dateCondition 
    GROUP BY slot_time
")->fetch_all(MYSQLI_ASSOC);

$hourStats = $conn->query("
    SELECT HOUR(slot_time) AS hour, COUNT(*) AS c 
    FROM appointments 
    $dateCondition 
    GROUP BY hour
")->fetch_all(MYSQLI_ASSOC);

$dayStats = $conn->query("
    SELECT DAYNAME(appointment_date) AS day, COUNT(*) AS c 
    FROM appointments 
    $dateCondition 
    GROUP BY day
")->fetch_all(MYSQLI_ASSOC);

$typeStats = $conn->query("
    SELECT type, COUNT(*) AS total, 
           SUM(status = 'Cancelled') AS cancelled, 
           SUM(status = 'Completed') AS completed 
    FROM appointments 
    $dateCondition 
    GROUP BY type
")->fetch_all(MYSQLI_ASSOC);

$docStats = $conn->query("
    SELECT CONCAT(d.first_name,' ',d.last_name) AS doctor, 
           COUNT(*) AS total, 
           SUM(status = 'Cancelled') AS cancelled, 
           SUM(status = 'Completed') AS completed 
    FROM appointments a 
    JOIN doctors d USING(doctor_id) 
    $dateCondition 
    GROUP BY a.doctor_id 
    ORDER BY total DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$statusStats = $conn->query("
    SELECT status, COUNT(*) AS count 
    FROM appointments 
    $dateCondition 
    GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

$monthlyStats = $conn->query("
    SELECT MONTH(appointment_date) AS month, COUNT(*) AS c 
    FROM appointments 
    $dateCondition 
    GROUP BY month
")->fetch_all(MYSQLI_ASSOC);

$upcoming = $conn->query("
    SELECT COUNT(*) AS upcoming 
    FROM appointments 
    WHERE appointment_date >= CURDATE()
")->fetch_assoc()['upcoming'];

$slotStats = $conn->query("
    SELECT slot_number, COUNT(*) AS c 
    FROM appointments 
    $dateCondition 
    GROUP BY slot_number
")->fetch_all(MYSQLI_ASSOC);

// CSS Styling
$style = '
    <style>
        @page { margin: 35px 25px; }
        body {
            font-family: Verdana, sans-serif;
            font-size: 10px;
            color: #2c3e50;
            line-height: 1.2;
            background-color: #ffffff;
        }
        h1 {
            font-size: 20px;
            color: #1c2833;
            border-bottom: 2px solid #566573;
            margin-bottom: 10px;
            padding-bottom: 4px;
        }
        h2 {
            font-size: 13px;
            color: #2d3e50;
            margin-top: 30px;
            margin-bottom: 8px;
            border-bottom: 1px solid #b0bec5;
            padding-bottom: 3px;
        }
        h4 {
            font-size: 12px;
            margin: 16px 0 4px 0;
            color: #3e4e5e;
        }
        p {
            margin: 6px 0;
            color: #4a4a4a;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 16px;
        }
        th, td {
            border: 1px solid #d6d9dc;
            padding: 5px 7px;
            text-align: left;
        }
        th {
            background-color: #e3eaf0;
            color: #1a1a1a;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            font-size: 10.5px;
            color: #2e2e2e;
        }
        tr:nth-child(even) td {
            background-color: #f9fbfd;
        }
        tr:hover td {
            background-color: #eef5fa;
        }
    </style>
';



// Start building HTML
$html = $style;
$html .= '<h1>Appointments Report</h1>';

if ($start || $end) {
    $html .= "<p><strong>Report Date Range:</strong> ";
    $html .= $start ? "From: $start " : '';
    $html .= $end ? "To: $end" : '';
    $html .= "</p>";
}

// 1. Department Stats
$html .= '<h2>1. Department Appointment Statistics</h2>';
$html .= '<table><tr><th>Department</th><th>Total</th><th>Cancelled</th><th>Cancel Rate</th></tr>';
foreach ($deptStats as $r) {
    $rate = $r['total'] ? round($r['cancelled'] / $r['total'] * 100, 2) . '%' : '0%';
    $html .= "<tr><td>{$r['department_name']}</td><td>{$r['total']}</td><td>{$r['cancelled']}</td><td>{$rate}</td></tr>";
}
$html .= '</table>';

// 2. Peak Appointment Times
$html .= '<h2>2. Peak Appointment Times</h2>';
$html .= '<h4>Most Frequent Time Slots</h4><table><tr><th>Time</th><th>Count</th></tr>';
foreach ($timeStats as $r) {
    $html .= "<tr><td>{$r['slot_time']}</td><td>{$r['c']}</td></tr>";
}
$html .= '</table>';

$html .= '<h4>Hourly Trends</h4><table><tr><th>Hour</th><th>Count</th></tr>';
foreach ($hourStats as $r) {
    $html .= "<tr><td>{$r['hour']}:00</td><td>{$r['c']}</td></tr>";
}
$html .= '</table>';

$html .= '<h4>Day-wise Distribution</h4><table><tr><th>Day</th><th>Count</th></tr>';
foreach ($dayStats as $r) {
    $html .= "<tr><td>{$r['day']}</td><td>{$r['c']}</td></tr>";
}
$html .= '</table>';

// 3. Appointment Type Analysis
$html .= '<h2>3. Appointment Type Analysis</h2>';
$html .= '<table><tr><th>Type</th><th>Total</th><th>Completed</th><th>Cancelled</th><th>Completion Rate</th><th>Cancel Rate</th></tr>';
foreach ($typeStats as $r) {
    $completeRate = $r['total'] ? round($r['completed'] / $r['total'] * 100, 2) . '%' : '0%';
    $cancelRate = $r['total'] ? round($r['cancelled'] / $r['total'] * 100, 2) . '%' : '0%';
    $html .= "<tr><td>{$r['type']}</td><td>{$r['total']}</td><td>{$r['completed']}</td><td>{$r['cancelled']}</td><td>{$completeRate}</td><td>{$cancelRate}</td></tr>";
}
$html .= '</table>';

// 5. Doctor-wise Statistics
$html .= '<h2>5. Doctor-wise Statistics</h2>';
$html .= '<table><tr><th>Doctor</th><th>Total</th><th>Completed</th><th>Cancelled</th><th>Completion Rate</th><th>Cancel Rate</th></tr>';
foreach ($docStats as $r) {
    $completeRate = $r['total'] ? round($r['completed'] / $r['total'] * 100, 2) . '%' : '0%';
    $cancelRate = $r['total'] ? round($r['cancelled'] / $r['total'] * 100, 2) . '%' : '0%';
    $html .= "<tr><td>{$r['doctor']}</td><td>{$r['total']}</td><td>{$r['completed']}</td><td>{$r['cancelled']}</td><td>{$completeRate}</td><td>{$cancelRate}</td></tr>";
}
$html .= '</table>';

// 6. Status Overview
$html .= '<h2>6. Appointment Status Overview</h2>';
$html .= '<table><tr><th>Status</th><th>Count</th></tr>';
foreach ($statusStats as $r) {
    $html .= "<tr><td>{$r['status']}</td><td>{$r['count']}</td></tr>";
}
$html .= '</table>';

$html .= '<h4>Monthly Trends</h4><table><tr><th>Month</th><th>Count</th></tr>';
foreach ($monthlyStats as $r) {
    $html .= "<tr><td>{$r['month']}</td><td>{$r['c']}</td></tr>";
}
$html .= '</table>';

$html .= "<p><strong>Upcoming Appointments:</strong> {$upcoming}</p>";

// 7. Slot Utilization
$html .= '<h2>7. Slot Utilization Report</h2>';
$html .= '<table><tr><th>Slot Number</th><th>Usage Count</th></tr>';
foreach ($slotStats as $r) {
    $html .= "<tr><td>{$r['slot_number']}</td><td>{$r['c']}</td></tr>";
}
$html .= '</table>';

// Generate PDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("appointments_report.pdf", ["Attachment" => true]);
exit;

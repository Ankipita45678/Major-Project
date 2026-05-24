<?php
if (isset($_GET['action']) && $_GET['action'] === 'status_summary') {
    include '../../backend/db_connection.php';
    // Make sure this file returns a `$conn` variable

    if (!$conn) {
        echo json_encode(['success' => false, 'message' => 'DB connection failed']);
        exit;
    }

    $query = "SELECT status, COUNT(*) as count FROM ambulances GROUP BY status";
    $result = $conn->query($query);

    $summary = [
        'available' => 0,
        'dispatched' => 0,
        'under_maintenance' => 0
    ];

    while ($row = $result->fetch_assoc()) {
        $summary[$row['status']] = (int)$row['count'];
    }

    echo json_encode(['success' => true, ...$summary]);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ambulance Status Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: sans-serif;
            padding: 30px;
            background: #f7f7f7;
        }
        #chartContainer {
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>

<h2>Ambulance Status Overview</h2>
<div id="chartContainer">
    <canvas id="ambulanceChart"></canvas>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('alabala.php?action=status_summary')

        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const ctx = document.getElementById('ambulanceChart').getContext('2d');
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Available', 'Dispatched', 'Under Maintenance'],
                        datasets: [{
                            data: [
                                data.available || 0,
                                data.dispatched || 0,
                                data.under_maintenance || 0
                            ],
                            backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            } else {
                alert(data.message || "Failed to load chart data");
            }
        });
});
</script>

</body>
</html>

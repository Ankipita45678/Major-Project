<?php
require '../../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include_once("../db_connection.php");
session_start();

$patient_id = $_SESSION['patient_id'] ?? null;

if (!$patient_id) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT appointment_id, amount_paid, payment_id, appointment_date
            FROM appointments
            WHERE patient_id = ? AND payment_status = 'Paid'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $receipts = [];
    while ($row = $result->fetch_assoc()) {
        $receipts[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($receipts);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];

    $sql = "SELECT a.*, 
                   p.first_name AS patient_fname, p.last_name AS patient_lname, p.email AS patient_email, p.phone_number, p.gender, p.dob, p.blood_group,
                   d.first_name AS doctor_fname, d.last_name AS doctor_lname, d.email AS doctor_email, d.phone_number AS doctor_phone,
                   dept.department_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.patient_id
            JOIN doctors d ON a.doctor_id = d.doctor_id
            JOIN departments dept ON a.department_id = dept.department_id
            WHERE a.appointment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $appointment_id);
    $stmt->execute();
    $details = $stmt->get_result()->fetch_assoc();

    if (!$details) {
        echo "No data found for the provided appointment ID.";
        exit;
    }

    // Generate HTML content
    ob_start();
    ?>
    <html>
    <head><meta charset="UTF-8"></head>
    <body>
        <div class="header">
            <h2>Appointment Payment Receipt</h2>
            <small>Receipt Generated: <?= date("d-m-Y H:i:s") ?></small>
        </div>

        <div class="section-title">Transaction Summary</div>
        <table class="info-table">
            <tr>
                <td><strong>Payment Status:</strong></td>
                <td>Captured</td>
                <td><strong>Transaction Amount:</strong></td>
                <td>Rs.<?= htmlspecialchars($details['amount_paid']) ?></td>
            </tr>
            <tr>
                <td><strong>Razorpay Payment ID:</strong></td>
                <td><?= htmlspecialchars($details['payment_id']) ?></td>
                <td><strong>Razorpay Order ID:</strong></td>
                <td><?= htmlspecialchars($details['razorpay_order_id'] ?? 'N/A') ?></td>
            </tr>
            <tr>
                <td><strong>Signature:</strong></td>
                <td colspan="3"><?= htmlspecialchars($details['razorpay_signature'] ?? 'N/A') ?></td>
            </tr>
        </table>

        <div class="section-title">Patient Details</div>
        <table class="info-table">
            <tr>
                <td><strong>Name:</strong></td>
                <td><?= htmlspecialchars($details['patient_fname'] . ' ' . $details['patient_lname']) ?></td>
                <td><strong>Email:</strong></td>
                <td><?= htmlspecialchars($details['patient_email']) ?></td>
            </tr>
            <tr>
                <td><strong>Phone:</strong></td>
                <td><?= htmlspecialchars($details['phone_number']) ?></td>
                <td><strong>Gender / DOB:</strong></td>
                <td><?= htmlspecialchars($details['gender']) ?> / <?= htmlspecialchars($details['dob']) ?></td>
            </tr>
            <tr>
                <td><strong>Blood Group:</strong></td>
                <td colspan="3"><?= htmlspecialchars($details['blood_group'] ?? 'N/A') ?></td>
            </tr>
        </table>

        <div class="section-title">Doctor Details</div>
        <table class="info-table">
            <tr>
                <td><strong>Name:</strong></td>
                <td><?= htmlspecialchars($details['doctor_fname'] . ' ' . $details['doctor_lname']) ?></td>
                <td><strong>Department:</strong></td>
                <td><?= htmlspecialchars($details['department_name']) ?></td>
            </tr>
            <tr>
                <td><strong>Email / Phone:</strong></td>
                <td colspan="3"><?= htmlspecialchars($details['doctor_email']) ?> / <?= htmlspecialchars($details['doctor_phone']) ?></td>
            </tr>
        </table>

        <div class="section-title">Appointment Details</div>
        <table class="info-table">
            <tr>
                <td><strong>Appointment ID:</strong></td>
                <td><?= htmlspecialchars($details['appointment_id']) ?></td>
                <td><strong>Type:</strong></td>
                <td><?= htmlspecialchars(ucfirst($details['type'])) ?></td>
            </tr>
            <tr>
                <td><strong>Date & Time:</strong></td>
                <td><?= htmlspecialchars($details['appointment_date']) ?></td>
                <td><strong>Slot Number:</strong></td>
                <td><?= htmlspecialchars($details['slot_number'] ?? 'N/A') ?></td>
            </tr>
            <tr>
                <td><strong>Booking Status:</strong></td>
                <td><?= htmlspecialchars($details['payment_status']) ?></td>
                <td><strong>Booking Time:</strong></td>
                <td><?= isset($details['slot_time']) ? date("g:i A", strtotime($details['slot_time'])) : 'N/A' ?></td>
            </tr>
        </table>

        <div class="status">Payment Successful</div>
        <div class="footer">
            This is a system-generated receipt. Please contact the hospital for any discrepancies.<br>
            Powered by Hospital Appointment System
        </div>
    </body>
    </html>
    <?php
    $html = ob_get_clean();

    // Generate PDF
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);
    $css = file_get_contents('C:/xampp/htdocs/major-project/css/patient/recipt.css');
    $dompdf->loadHtml('<html><head><style>' . $css . '</style></head><body>' . $html . '</body></html>');
    $dompdf->render();

    // Save PDF
    $pdfFilePath = sys_get_temp_dir() . '/bill_' . $appointment_id . '.pdf';
    file_put_contents($pdfFilePath, $dompdf->output());

    // Email setup
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'medispheree@gmail.com';
        $mail->Password = 'hwfgbbwhjimpenbb';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        $mail->setFrom('medispheree@gmail.com', 'Medispheree Hospital');
        $mail->addAddress($details['patient_email'], $details['patient_fname']);
        $mail->addAttachment($pdfFilePath, 'Appointment_Receipt.pdf');

        $mail->isHTML(true);
        $mail->Subject = 'Your Appointment Confirmation & Receipt';
        $mail->Body = "
        <p>Dear {$details['patient_fname']},</p>
        <p>Thank you for booking an appointment with <strong>Medispheree</strong>.</p>
        <p><strong>Appointment Details:</strong><br>
        Date: <strong>{$details['appointment_date']}</strong><br>
        Time: <strong>" . (!empty($details['slot_time']) ? date("g:i A", strtotime($details['slot_time'])) : 'N/A') . "</strong></p>
        <p>Your appointment bill is attached to this email.</p>
        <p>We look forward to providing you with excellent medical service.<br>
        <strong>Team Medispheree</strong></p>
        ";

        $mail->send();
    } catch (Exception $e) {
        error_log("Email sending failed: {$mail->ErrorInfo}");
    }

    // Clean up
    unlink($pdfFilePath);

    // Send to browser
    $dompdf->stream("Receipt_{$appointment_id}.pdf", ["Attachment" => true]);
    exit;
}
?>

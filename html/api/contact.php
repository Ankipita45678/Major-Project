<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files (corrected paths)
require __DIR__ . '/../../vendor/phpmailer/phpmailer/src/Exception.php';
require __DIR__ . '/../../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/../../vendor/phpmailer/phpmailer/src/SMTP.php';

// Set response header
header("Content-Type: application/json");

// Setup log file for debugging
$logFile = __DIR__ . "/mail_log.txt";
file_put_contents($logFile, "=== Script started ===\n", FILE_APPEND);

// Read and decode incoming JSON data
$rawData = file_get_contents("php://input");
file_put_contents($logFile, "Raw input: $rawData\n", FILE_APPEND);
$data = json_decode($rawData);

// Validate required fields
if (
    empty($data->email) ||
    empty($data->name) ||
    empty($data->message)
) {
    file_put_contents($logFile, "Validation failed: Missing fields\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(["message" => "All fields are required."]);
    exit;
}

$mail = new PHPMailer(true);

try {
    // SMTP configuration
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'medispheree@gmail.com';
    $mail->Password   = 'hwfgbbwhjimpenbb'; // Use Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Email details
    $mail->setFrom('medispheree@gmail.com', 'Medisphere Support');
    $mail->addAddress($data->email, $data->name); // User email

    $mail->isHTML(true);
    $mail->Subject = 'Thank you for contacting Medisphere';
    $mail->Body    = "
        <h2>Hi {$data->name},</h2>
        <p>Thanks for contacting Medisphere!</p>
        <p>We’ve received your message:</p>
        <blockquote>{$data->message}</blockquote>
        <p>We'll review it and get back to you soon.</p>
        <br><p>– The Medisphere Team</p>
    ";

    $mail->send();

    file_put_contents($logFile, "Email sent to: {$data->email}\n", FILE_APPEND);
    echo json_encode(["message" => "Email sent successfully."]);

} catch (Exception $e) {
    $errorLog = "Email sending failed: " . $mail->ErrorInfo . "\n";
    file_put_contents($logFile, $errorLog, FILE_APPEND);
    http_response_code(500);
    echo json_encode(["message" => "Failed to send email."]);
}
?>

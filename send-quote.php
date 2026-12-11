<?php
session_start();
require_once 'config.php';
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// Validation
$errors = [];
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$device  = trim($_POST['device'] ?? '');
$problem = trim($_POST['problem'] ?? '');

if ($name === '')    $errors[] = 'Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
if ($phone === '')   $errors[] = 'Phone number is required.';
if ($device === '')  $errors[] = 'Please select a device type.';
if ($problem === '') $errors[] = 'Please describe the problem.';

if (!empty($errors)) {
    $_SESSION['form_feedback'] = ['type' => 'error', 'messages' => $errors];
    $_SESSION['form_data'] = $_POST;
    header('Location: contact.php#quote-form');
    exit;
}

// Handle file upload
$attachmentPath = '';
$attachmentName = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $attachmentName = basename($_FILES['image']['name']);
    $attachmentPath = $uploadDir . time() . '_' . $attachmentName;
    move_uploaded_file($_FILES['image']['tmp_name'], $attachmentPath);
}

// --- Send Admin Email ---
try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress(COMPANY_EMAIL);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = "New Quote Request — $device";
    $mail->Body = "
        <h2 style='color:#1a56db;'>New Quote Request</h2>
        <table style='border-collapse:collapse;width:100%;max-width:600px;'>
            <tr><td style='padding:8px;border:1px solid #ddd;font-weight:bold;'>Name</td><td style='padding:8px;border:1px solid #ddd;'>$name</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;font-weight:bold;'>Email</td><td style='padding:8px;border:1px solid #ddd;'>$email</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;font-weight:bold;'>Phone</td><td style='padding:8px;border:1px solid #ddd;'>$phone</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;font-weight:bold;'>Device</td><td style='padding:8px;border:1px solid #ddd;'>$device</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;font-weight:bold;'>Problem</td><td style='padding:8px;border:1px solid #ddd;'>" . nl2br(htmlspecialchars($problem)) . "</td></tr>
        </table>
    ";

    if ($attachmentPath) $mail->addAttachment($attachmentPath, $attachmentName);
    $mail->send();
}  catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
    exit;
}

// --- Send Confirmation to User ---
try {
    $confirm = new PHPMailer(true);
    $confirm->isSMTP();
    $confirm->Host       = SMTP_HOST;
    $confirm->SMTPAuth   = true;
    $confirm->Username   = SMTP_USER;
    $confirm->Password   = SMTP_PASS;
    $confirm->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $confirm->Port       = SMTP_PORT;

    $confirm->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $confirm->addAddress($email, $name);
    $confirm->addReplyTo(COMPANY_PUBLIC_EMAIL, COMPANY_NAME);

    $confirm->isHTML(true);
    $confirm->Subject = "We received your quote request — " . COMPANY_NAME;
    $confirm->Body = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;'>
            <div style='background:#1a56db;padding:20px;text-align:center;'>
                <h1 style='color:#fff;margin:0;'>DeepTimes Global</h1>
            </div>
            <div style='padding:30px;background:#f9fafb;'>
                <h2 style='color:#1a56db;'>Thank you, $name!</h2>
                <p>We've received your repair quote request for your <strong>$device</strong>. Our team will review the details and get back to you within <strong>24 hours</strong>.</p>
                <h3 style='color:#333;'>Your Request Summary:</h3>
                <ul style='line-height:1.8;'>
                    <li><strong>Device:</strong> $device</li>
                    <li><strong>Problem:</strong> " . htmlspecialchars($problem) . "</li>
                </ul>
                <p>If you need urgent assistance, contact us directly:</p>
                <p>📞 " . COMPANY_PHONE . "<br>📧 " . COMPANY_PUBLIC_EMAIL . "</p>
            </div>
            <div style='background:#1e293b;color:#94a3b8;padding:15px;text-align:center;font-size:13px;'>
                © " . date('Y') . " " . COMPANY_NAME . ". All rights reserved.
            </div>
        </div>
    ";
    $confirm->send();
} catch (Exception $e) {
   die("Mailer Error: " . $confirm->ErrorInfo);
}

// Clean up upload
if ($attachmentPath && file_exists($attachmentPath)) unlink($attachmentPath);

// Success
$_SESSION['form_feedback'] = ['type' => 'success', 'messages' => ['Your quote request has been sent successfully! Check your email for a confirmation.']];
unset($_SESSION['form_data']);
header('Location: contact.php#quote-form');
exit;
?>
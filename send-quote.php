<?php
/*
 * Quote request handler for the quote form on the contact page (and the old quote.php).
 * - Sent by js/main.js (fetch, Accept: application/json): replies with JSON {success, message}.
 * - Sent without JavaScript: redirects back to the form with a message in the session.
 * Local testing: run the server with DT_MAIL_DRYRUN=/some/folder and emails are written
 * there as .eml files instead of being sent.
 */
session_start();
require_once 'config.php';
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$wants_json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
// Where to send people back to when JavaScript is off (the quote form lives on the contact page).
$return_to = 'contact.php#quote-form';

function respond(bool $ok, array $messages, string $return_to, bool $wants_json): void
{
    if ($wants_json) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($ok ? 200 : 422);
        echo json_encode(['success' => $ok, 'message' => implode(' ', $messages)]);
    } else {
        $_SESSION['form_feedback'] = ['type' => $ok ? 'success' : 'error', 'messages' => $messages];
        if ($ok) unset($_SESSION['form_data']); else $_SESSION['form_data'] = $_POST;
        header('Location: ' . $return_to);
    }
    exit;
}

function make_mailer(): PHPMailer
{
    $mail = new PHPMailer(true);
    $mail->CharSet    = 'UTF-8';
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    return $mail;
}

function deliver(PHPMailer $mail): void
{
    $dir = getenv('DT_MAIL_DRYRUN');
    if ($dir) {                      // local testing only: save instead of sending
        $mail->preSend();
        file_put_contents(rtrim($dir, '/') . '/' . microtime(true) . '.eml', $mail->getSentMIMEMessage());
        return;
    }
    $mail->send();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$too_big = 'The photo is too large. Please choose a smaller photo, or send the request without it and share the photo on WhatsApp.';

// Over the server's post_max_size, PHP drops the whole form: say why instead of "enter your name".
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    respond(false, [$too_big], $return_to, $wants_json);
}

// Simple flood limit: at most 5 requests per visitor address per 10 minutes.
function too_many_requests(): bool
{
    $file = sys_get_temp_dir() . '/dtg-quote-' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $now = time();
    $hits = array_filter(array_map('intval', @file($file, FILE_IGNORE_NEW_LINES) ?: []), fn($t) => $t > $now - 600);
    if (count($hits) >= 5) return true;
    $hits[] = $now;
    @file_put_contents($file, implode("\n", $hits), LOCK_EX);
    return false;
}

// Spam trap: real people never see or fill the "website" field.
if (trim($_POST['website'] ?? '') !== '') {
    respond(true, ['Thank you! We will get back to you within 24 hours.'], $return_to, $wants_json);
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$device  = trim($_POST['device'] ?? '');
$problem = trim($_POST['problem'] ?? '');

$errors = [];
if ($name === '')                                                 $errors[] = 'Please enter your name.';
if ($phone === '' && $email === '')                               $errors[] = 'Please give a phone number or email so we can reply.';
if ($phone !== '' && preg_match_all('/\d/', $phone) < 7)          $errors[] = 'Please check your phone number (at least 7 digits).';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))  $errors[] = 'Please check your email address.';
if ($device === '')                                               $errors[] = 'Please choose a device type.';
if ($problem === '')                                              $errors[] = 'Please describe the problem.';
if (mb_strlen($name) > 100 || mb_strlen($phone) > 30 || mb_strlen($device) > 50 || mb_strlen($problem) > 5000) {
    $errors[] = 'Some answers are too long.';
}

// Optional photo: images only, max 5 MB, attached straight from PHP's temp file (never stored on the site).
$attachment = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $f = $_FILES['image'];
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'image/heic' => 'heic'];
    $type = $f['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) : '';
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $f['size'] > 5 * 1024 * 1024) {
        $errors[] = $too_big;
    } elseif ($f['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The photo could not be uploaded. Please try again, or send it on WhatsApp.';
    } elseif (!isset($allowed[$type])) {
        $errors[] = 'Please upload a photo (JPG, PNG, WebP, GIF or HEIC).';
    } else {
        $attachment = [$f['tmp_name'], 'device-photo.' . $allowed[$type]];
    }
}

if ($errors) respond(false, $errors, $return_to, $wants_json);

// Only requests that are about to be sent count towards the flood limit.
if (too_many_requests()) {
    respond(false, ['You have sent several requests in a short time. Please wait a few minutes, or call or WhatsApp us on ' . COMPANY_PHONE . '.'], $return_to, $wants_json);
}

$h = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$cell = "padding:8px;border:1px solid #ddd;";

// --- Email to the business ---
try {
    $mail = make_mailer();
    $mail->addAddress(COMPANY_EMAIL);
    if ($email !== '') $mail->addReplyTo($email, $name);
    $mail->isHTML(true);
    $mail->Subject = 'New Quote Request — ' . $device;
    $mail->Body = "
        <h2 style='color:#1a56db;'>New Quote Request</h2>
        <table style='border-collapse:collapse;width:100%;max-width:600px;'>
            <tr><td style='{$cell}font-weight:bold;'>Name</td><td style='$cell'>{$h($name)}</td></tr>
            <tr><td style='{$cell}font-weight:bold;'>Phone</td><td style='$cell'>" . ($phone !== '' ? $h($phone) : '—') . "</td></tr>
            <tr><td style='{$cell}font-weight:bold;'>Email</td><td style='$cell'>" . ($email !== '' ? $h($email) : '—') . "</td></tr>
            <tr><td style='{$cell}font-weight:bold;'>Device</td><td style='$cell'>{$h($device)}</td></tr>
            <tr><td style='{$cell}font-weight:bold;'>Problem</td><td style='$cell'>" . nl2br($h($problem)) . "</td></tr>
        </table>";
    $mail->AltBody = "Name: $name\nPhone: $phone\nEmail: $email\nDevice: $device\n\n$problem";
    if ($attachment) $mail->addAttachment($attachment[0], $attachment[1]);
    deliver($mail);
} catch (Exception $e) {
    error_log('Quote form: business email failed: ' . $e->getMessage());
    respond(false, ['Sorry, your request could not be sent. Please call or WhatsApp us on ' . COMPANY_PHONE . '.'], $return_to, $wants_json);
}

// --- Confirmation to the customer (only if they gave an email; a failure here is not fatal) ---
if ($email !== '') {
    try {
        $confirm = make_mailer();
        $confirm->addAddress($email, $name);
        $confirm->addReplyTo(COMPANY_PUBLIC_EMAIL, COMPANY_NAME);
        $confirm->isHTML(true);
        $confirm->Subject = 'We received your quote request — ' . COMPANY_NAME;
        $confirm->Body = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;'>
            <div style='background:#1a56db;padding:20px;text-align:center;'>
                <h1 style='color:#fff;margin:0;'>" . $h(COMPANY_NAME) . "</h1>
            </div>
            <div style='padding:30px;background:#f9fafb;'>
                <h2 style='color:#1a56db;'>Thank you, {$h($name)}!</h2>
                <p>We've received your repair quote request for your <strong>{$h($device)}</strong>. Our team will review the details and get back to you within <strong>24 hours</strong>.</p>
                <h3 style='color:#333;'>Your Request Summary:</h3>
                <ul style='line-height:1.8;'>
                    <li><strong>Device:</strong> {$h($device)}</li>
                    <li><strong>Problem:</strong> " . nl2br($h($problem)) . "</li>
                </ul>
                <p>If you need urgent assistance, contact us directly:</p>
                <p>📞 " . COMPANY_PHONE . "<br>📧 " . COMPANY_PUBLIC_EMAIL . "</p>
            </div>
            <div style='background:#1e293b;color:#94a3b8;padding:15px;text-align:center;font-size:13px;'>
                © " . date('Y') . ' ' . $h(COMPANY_NAME) . ". All rights reserved.
            </div>
        </div>";
        deliver($confirm);
    } catch (Exception $e) {
        error_log('Quote form: confirmation email failed: ' . $e->getMessage());
    }
}

respond(true, [$email !== ''
    ? 'Thank you! Your request has been sent. Check your email for a confirmation; we will reply within 24 hours.'
    : 'Thank you! Your request has been sent. We will contact you within 24 hours.'], $return_to, $wants_json);

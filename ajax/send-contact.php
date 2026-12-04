<?php
header('Content-Type: application/json');

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function respond($success, $message) {
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request.');
}

if (!empty($_POST['website'])) { // honeypot — pretend success to bots
    respond(true, 'Thanks!');
}

if (!verify_turnstile(trim($_POST['cf-turnstile-response'] ?? ''))) {
    respond(false, 'Please complete the security check and try again.');
}

$name    = trim($_POST['name']    ?? '');
$email   = trim($_POST['email']   ?? '');
$phone   = trim($_POST['phone']   ?? '');
$company = trim($_POST['company'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please fill in all required fields with a valid email.');
}

$serviceLabels = [
    'custom-software-development' => 'Custom Software Development',
    'website-development'         => 'Website Development',
    'digital-marketing'           => 'Digital Marketing',
    'other'                       => 'Other',
];
$serviceLabel = $serviceLabels[$service] ?? ($service ?: 'Not specified');

function build_mailer(): PHPMailer {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->setFrom(SMTP_USERNAME, SMTP_FROM_NAME);
    return $mail;
}

try {
    $adminMail = build_mailer();
    $adminMail->addAddress(CONTACT_TO_EMAIL);
    $adminMail->addReplyTo($email, $name);
    $adminMail->isHTML(true);
    $adminMail->Subject = "New Enquiry: $serviceLabel — $name";
    $adminMail->Body = "
        <h2>New website enquiry</h2>
        <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
        <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
        <p><strong>Phone:</strong> " . htmlspecialchars($phone ?: '-') . "</p>
        <p><strong>Company:</strong> " . htmlspecialchars($company ?: '-') . "</p>
        <p><strong>Service:</strong> " . htmlspecialchars($serviceLabel) . "</p>
        <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
    ";
    $adminMail->send();

    $logoUrl = asset_absolute('assets/image/logo-1.png');

$userMail = build_mailer();
$userMail->addAddress($email, $name);
$userMail->isHTML(true);
$userMail->Subject = 'Thanks for contacting Web Infotech';
$userMail->Body = "
<div style=\"font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;\">
  <div style=\"background: #111827; padding: 24px; text-align: center;\">
    <img src=\"https://webinfotech.net.in/assets/image/logo-1.png\" alt=\"Web Infotech\" style=\"height: 40px;\">
  </div>
  <div style=\"padding: 28px 24px;\">
    <h2 style=\"margin: 0 0 16px; color: #111827; font-size: 18px;\">Thanks, " . htmlspecialchars($name) . "!</h2>
    <p style=\"color: #374151; font-size: 14px; line-height: 1.6; margin: 0 0 16px;\">
      We've received your enquiry regarding <strong>" . htmlspecialchars($serviceLabel) . "</strong>.
      Our team will get back to you shortly.
    </p>
    <p style=\"color: #374151; font-size: 14px; line-height: 1.6; margin: 0 0 20px;\">
      Need it urgently? Reach us directly:
    </p>
    <div style=\"padding: 10px 14px; background: #f3f4f6; border-radius: 8px; font-size: 14px; color: #111827; margin-bottom: 20px;\">
      📞 <strong>+91-7086030335</strong> &nbsp;|&nbsp; <strong>+91-9706868355</strong>
    </div>
    <p style=\"color: #6b7280; font-size: 13px; margin: 0;\">Talk soon,<br><strong>Web Infotech Team</strong></p>
  </div>
  <div style=\"background: #f9fafb; padding: 16px 24px; text-align: center; font-size: 12px; color: #9ca3af;\">
    &copy; " . date('Y') . " Web Infotech. All rights reserved.
  </div>
</div>
";
$userMail->send();

    respond(true, "Thanks! Your enquiry has been sent — we'll be in touch soon.");

} catch (Exception $e) {
    error_log('Mail error: ' . $e->getMessage());
    respond(false, 'Something went wrong sending your message. Please try again or WhatsApp/call us directly.');
}
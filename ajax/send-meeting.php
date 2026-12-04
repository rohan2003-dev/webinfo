<?php
// Always answer with JSON, even if something goes wrong on the server.
ob_start();
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json');
date_default_timezone_set('Asia/Kolkata');

function respond($success, $message, array $extra = []) {
    if (ob_get_length()) { ob_clean(); }
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

set_exception_handler(function ($e) {
    error_log('Meeting endpoint error: ' . $e->getMessage());
    respond(false, 'Something went wrong on the server. Please try again or call us directly.');
});

register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        error_log('Meeting endpoint fatal: ' . $err['message'] . ' in ' . $err['file'] . ':' . $err['line']);
        if (ob_get_length()) { ob_clean(); }
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Something went wrong on the server. Please try again or call us directly.']);
    }
});

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request.');
}

if (!empty($_POST['website'])) { // honeypot: pretend success to bots
    respond(true, 'Thanks!');
}

if (!verify_turnstile(trim($_POST['cf-turnstile-response'] ?? ''))) {
    respond(false, 'Please complete the security check and try again.');
}

function cut($v, $max) {
    $v = trim((string) $v);
    return function_exists('mb_substr') ? mb_substr($v, 0, $max) : substr($v, 0, $max);
}
function esc($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$name   = cut($_POST['name']   ?? '', 100);
$email  = cut($_POST['email']  ?? '', 150);
$phone  = cut($_POST['phone']  ?? '', 30);
$notes  = cut($_POST['notes']  ?? '', 2000);
$area   = cut($_POST['area']   ?? '', 50);
$format = cut($_POST['format'] ?? '', 50);
$time   = cut($_POST['time']   ?? '', 10);
$date   = cut($_POST['date']   ?? '', 10);

// Allowed values (whitelist)
$areas = [
    'custom-erp-accounting' => 'Custom ERP & Accounting System',
    'crm'                   => 'CRM - Customer Relationship Management',
    'oms'                   => 'OMS - Order & Operations Management',
    'school-erp'            => 'School Management System (School ERP)',
    'ecommerce'             => 'E-Commerce Storefront / App',
    'saas'                  => 'SaaS Platform Architecture',
    'website-seo'           => 'Website Development & Redesign',
    'mobile-app'            => 'Mobile App (iOS & Android)',
];
$formats = [
    'google-meet' => 'Google Meet Video Call',
    'in-person'   => 'In-Person (Guwahati Office)',
    'phone'       => 'Phone Consultation',
];
$times = [
    '1st-half' => '10:00 to 14:00 IST (1st Half)',
    '2nd-half' => '15:00 to 18:00 IST (2nd Half)',
];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address.');
}

$areaLabel   = $area !== ''   ? ($areas[$area]     ?? respond(false, 'Invalid solution area.')) : '-';
$formatLabel = $format !== '' ? ($formats[$format] ?? respond(false, 'Invalid meeting format.')) : '-';
$timeLabel   = $time !== ''   ? ($times[$time]     ?? respond(false, 'Invalid time slot.')) : '-';

$dateLabel = '-';
if ($date !== '') {
    $dt = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$dt || $dt->format('Y-m-d') !== $date) {
        respond(false, 'Please choose a valid preferred date.');
    }
    if ($dt < new DateTime('today')) {
        respond(false, 'Please choose today or a future date.');
    }
    if ($dt->format('w') === '0') {
        respond(false, 'We are available Monday to Saturday. Please pick another date.');
    }
    $dateLabel = $dt->format('l, d F Y');
}

// Escaped copies for the HTML emails
$eName   = esc($name !== '' ? $name : 'Guest');
$eEmail  = esc($email);
$ePhone  = esc($phone !== '' ? $phone : '-');
$eNotes  = nl2br(esc($notes !== '' ? $notes : '-'));
$eArea   = esc($areaLabel);
$eFormat = esc($formatLabel);
$eTime   = esc($timeLabel);
$eDate   = esc($dateLabel);

function build_mailer(): PHPMailer {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom(SMTP_USERNAME, SMTP_FROM_NAME);
    return $mail;
}

// 1) Email to the team
try {
    $admin = build_mailer();
    $admin->addAddress(CONTACT_TO_EMAIL);
    $admin->addReplyTo($email, $name);
    $admin->isHTML(true);
    $admin->Subject = 'New Meeting Request: ' . $areaLabel . ' - ' . $name . ' (' . $dateLabel . ', ' . $timeLabel . ')';
    $admin->Body =
        '<h2>New meeting request</h2>' .
        '<p><strong>Solution area:</strong> ' . $eArea . '</p>' .
        '<p><strong>Preferred date:</strong> ' . $eDate . '</p>' .
        '<p><strong>Preferred time:</strong> ' . $eTime . '</p>' .
        '<p><strong>Meeting format:</strong> ' . $eFormat . '</p>' .
        '<hr>' .
        '<p><strong>Name:</strong> ' . $eName . '</p>' .
        '<p><strong>Email:</strong> ' . $eEmail . '</p>' .
        '<p><strong>Phone / WhatsApp:</strong> ' . $ePhone . '</p>' .
        '<p><strong>Agenda / notes:</strong><br>' . $eNotes . '</p>';
    $admin->send();
} catch (Exception $e) {
    error_log('Meeting mail error (admin): ' . $e->getMessage());
    respond(false, 'Something went wrong sending your request. Please try again or call us directly.');
}

// 2) Confirmation email to the visitor (a failure here should not fail the booking)
try {
    $user = build_mailer();
    $user->addAddress($email, $name);
    $user->isHTML(true);
    $user->Subject = 'We received your meeting request: Web Infotech';
    $user->Body =
        '<div style="font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">' .
        '<div style="background: #111827; padding: 24px; text-align: center;">' .
        '<img src="https://webinfotech.net.in/assets/image/logo-1.png" alt="Web Infotech" style="height: 40px;">' .
        '</div>' .
        '<div style="padding: 28px 24px;">' .
        '<h2 style="margin: 0 0 16px; color: #111827; font-size: 18px;">Thanks, ' . $eName . '!</h2>' .
        '<p style="color: #374151; font-size: 14px; line-height: 1.6; margin: 0 0 16px;">We have received your request for a Solution Architecture Call. Calendar confirmation will be sent within 2 business hours.</p>' .
        '<div style="padding: 14px 16px; background: #f3f4f6; border-radius: 8px; font-size: 14px; line-height: 1.8; color: #111827; margin-bottom: 20px;">' .
        '<strong>Solution area:</strong> ' . $eArea . '<br>' .
        '<strong>Date:</strong> ' . $eDate . '<br>' .
        '<strong>Time:</strong> ' . $eTime . '<br>' .
        '<strong>Format:</strong> ' . $eFormat .
        '</div>' .
        '<p style="color: #374151; font-size: 14px; line-height: 1.6; margin: 0 0 20px;">Need it urgently? Call <strong>+91-7086030335</strong> or <strong>+91-9706868355</strong> (Mon to Sat, 10 AM to 6:30 PM IST).</p>' .
        '<p style="color: #6b7280; font-size: 13px; margin: 0;">Talk soon,<br><strong>Web Infotech Team</strong></p>' .
        '</div>' .
        '<div style="background: #f9fafb; padding: 16px 24px; text-align: center; font-size: 12px; color: #9ca3af;">&copy; ' . date('Y') . ' Web Infotech. All rights reserved.</div>' .
        '</div>';
    $user->send();
} catch (Exception $e) {
    error_log('Meeting mail error (confirmation): ' . $e->getMessage());
}

respond(true, 'Your meeting request has been sent. We will confirm your slot shortly.', [
    'date'   => $dateLabel,
    'time'   => $timeLabel,
    'format' => $formatLabel,
    'area'   => $areaLabel,
]);
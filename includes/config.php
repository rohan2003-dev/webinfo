<?php
/**
 * includes/config.php
 * Everything lives directly in the web root (public_html, or public_html/yoursubdomain),
 * so all paths are simple root-relative paths - no BASE_URL detection needed,
 * no document root changes needed on the host.
 */

function asset($path) {
    return '/' . ltrim($path, '/');
}

define('WHATSAPP_NUMBER', '917086030335');

function whatsapp_default_message($context = null) {
    global $title;
    $service  = $context ?: ($title ?? 'your website');
    $page_url = 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?');
    return "Hi, I'm interested in \"$service\". I'm on this page: $page_url";
}


function whatsapp_placeholder($context = null) {
    return $context
        ? "How can I help you with \"$context\"?"
        : "How can I help you?";
}



/**
 * SMTP settings for sending mail via PHPMailer + Gmail.
 */


define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'webinfotech014@gmail.com');
define('SMTP_PASSWORD', 'dunjfszlwzxxfdsu');
define('SMTP_FROM_NAME', 'Web Infotech Guwahati');
define('CONTACT_TO_EMAIL', 'webinfotech014@gmail.com');

/**
 * Cloudflare Turnstile CAPTCHA keys.
 * Default values are Cloudflare's official test keys (always pass on localhost).
 * Replace with your live Site Key and Secret Key from the Cloudflare dashboard.
 */
define('TURNSTILE_SITE_KEY', '1x00000000000000000000AA');
define('TURNSTILE_SECRET_KEY', '1x0000000000000000000000000000000AA');

function verify_turnstile(string $token): bool {
    if ($token === '') {
        return false;
    }
    $payload = http_build_query([
        'secret'   => TURNSTILE_SECRET_KEY,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);
    if (function_exists('curl_init')) {
        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 8,
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
    } else {
        $ctx = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 8,
            ],
        ]);
        $raw = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $ctx);
    }
    if (!$raw) {
        return false;
    }
    $json = json_decode($raw, true);
    return !empty($json['success']);
}



function asset_absolute($path) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . $_SERVER['HTTP_HOST'] . asset($path);
}
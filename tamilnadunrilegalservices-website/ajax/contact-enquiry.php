<?php
/**
 * Enquiry handler for the Tamil Nadu NRI Legal Services main website (www.tamilnadunrilegalservices.com)
 * - Validates name / international WhatsApp number / country / matter
 * - Saves every lead to a CSV file OUTSIDE public_html (never lost, not web-accessible)
 * - Pushes the lead to the CRM (LIVE domain only; skipped on the temporary domain)
 * - Optionally emails the lead to LEAD_EMAIL
 * Returns JSON: {status, message, errors}
 */
require_once __DIR__ . '/../inc/config.php';

// ===== CONFIG =====
const CRM_API    = 'https://akngroups.in/api/add_lead_api.php';
const CRM_SOURCE = 'Website';
const LEAD_EMAIL = '';            // optional: email address to also receive leads (leave '' to skip)
const LEAD_DIR   = 'nri-website-leads';
// ==================

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    exit;
}

// Honeypot: bots fill this hidden field, humans don't
if (!empty($_POST['website'])) {
    echo json_encode(['status' => 'success']);
    exit;
}

$name    = trim(strip_tags($_POST['name']    ?? ''));
$mobile  = preg_replace('/[^0-9+]/', '', $_POST['mobile'] ?? '');
$matter  = trim(strip_tags($_POST['matter']  ?? ''));
$country =mb_substr(trim(strip_tags($_POST['country'] ?? '')), 0, 40);
$message = trim(strip_tags($_POST['message'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));   // optional
// page_ref, e.g. "/ | landing.tamilnadunrilegalservices.com | Ref: US-AD" (built by site.js v2;
// the gclid it appends is dropped here because it is sent in its own field)
$pageRaw = preg_replace('/\s*\|\s*gclid:.*$/i', '', (string)($_POST['page'] ?? ''));
$pageUrl = trim(mb_substr(preg_replace('/[^a-z0-9\/\-_.:| ]/i', '', $pageRaw), 0, 200));
// Google Ads click id and campaign details (captured by site.js from the ad URL)
$gclid       = substr(preg_replace('/[^a-z0-9_\-]/i', '', $_POST['gclid'] ?? ''), 0, 200);
$utmCampaign = mb_substr(trim(strip_tags($_POST['utm_campaign'] ?? '')), 0, 100);
$utmTerm     = mb_substr(trim(strip_tags($_POST['utm_term'] ?? '')), 0, 100);

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
    $errors['name'] = 'Please enter your name.';
}
$digits = preg_replace('/\D/', '', $mobile);
if (strlen($digits) < 8 || strlen($digits) > 15) {
    $errors['mobile'] = 'Please enter a valid WhatsApp number with country code.';
}
if ($country === '') {
    $errors['country'] = 'Please select your country.';
}
if ($matter === '') {
    $errors['matter'] = 'Please select a service.';
}
if ($email !== '' && (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    $errors['email'] = 'Please enter a valid email, or leave it empty.';
}
if ($errors) {
    echo json_encode(['status' => 'error', 'message' => 'Please correct the highlighted fields.', 'errors' => $errors]);
    exit;
}
$matter  = mb_substr($matter, 0, 80);
$message = mb_substr(preg_replace('/\s+/', ' ', $message), 0, 1000);

date_default_timezone_set('Asia/Kolkata');
$time = date('Y-m-d H:i:s');
$ip   = $_SERVER['REMOTE_ADDR'] ?? '';
$env  = IS_LIVE ? 'live' : 'TEST';

// 1) Save to CSV outside public_html (~/nri-website-leads/leads.csv)
// Home folder = everything before "/domains/" in this file's path (works at any folder depth)
$home = getenv('HOME') ?: preg_replace('#/domains/.*$#', '', __DIR__);
$dir  = rtrim($home, '/') . '/' . LEAD_DIR;
if (!is_dir($dir)) { @mkdir($dir, 0750, true); }
$fh = @fopen($dir . '/leads.csv', 'a');
if ($fh) {
    if (flock($fh, LOCK_EX)) {
        // prefix cells starting with = + - @ to stop spreadsheet formula injection
        $safe = array_map(fn($v) => preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v,
            [$time, $name, $mobile, $country, $matter, $pageUrl, $ip, $env, $message, $gclid, $utmCampaign, $utmTerm, $email]);
        fputcsv($fh, $safe);
        flock($fh, LOCK_UN);
    }
    fclose($fh);
}

// 2) Push to CRM API (live domain only, so testing never creates fake leads)
if (IS_LIVE) {
    // CRM lead format (Dec 2026)
    $lead = [
        'lead_date'    => date('Y-m-d'),
        'name'         => $name,
        'mobile'       => '+' . $digits,
        'city'         => '',
        'status'       => 'Unknown',
        'source'       => CRM_SOURCE,
        'ad_name'      => 'NRI',   // must match an "Ad name" option in the CRM, otherwise it shows "Unknown"
        'service'      => $matter,
        'country'      => $country,
        'message'      => $message,
        'page_ref'     => $pageUrl,
        'gclid'        => $gclid,
        'utm_campaign' => $utmCampaign,
        'utm_term'     => $utmTerm,
    ];
    if ($email !== '') $lead['email'] = $email;   // optional CRM field: left out when empty
    $payload = json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $ch = curl_init(CRM_API);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT        => 10,
    ]);
    $apiResp = curl_exec($ch);
    $apiCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $apiErr  = curl_error($ch);
    curl_close($ch);
    if ($apiCode < 200 || $apiCode >= 300) {
        // keep a log so failed pushes can be re-entered manually (lead is already in leads.csv)
        @file_put_contents($dir . '/api-errors.log',
            "$time | $name | $digits | HTTP $apiCode | $apiErr | " . substr((string)$apiResp, 0, 300) . "\n", FILE_APPEND);
    }
}

// 3) Email the lead (optional)
if (LEAD_EMAIL) {
    $host    = preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $subject = ($env === 'TEST' ? '[TEST] ' : '') . "New enquiry: $matter - $name";
    $body    = "New consultation request from the website\n\n"
             . "Name:    $name\n"
             . "Phone:   $mobile\n"
             . "Email:   $email\n"
             . "Service: $matter\n"
             . "Country: $country\n"
             . "Page:    $pageUrl\n"
             . "Time:    $time\n";
    $headers = "From: Tamil Nadu NRI Legal Services <noreply@$host>\r\n"
             . "Content-Type: text/plain; charset=UTF-8\r\n";
    @mail(LEAD_EMAIL, $subject, $body, $headers);
}

echo json_encode(['status' => 'success', 'message' => 'Thank you! We will contact you shortly.']);

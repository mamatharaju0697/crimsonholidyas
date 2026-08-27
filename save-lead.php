<?php
/**
 * Shared endpoint for the "Download Your Itinerary" lead-capture form.
 * Called from package-details.php and every region/austria.php page.
 *
 * Stores each lead in leads/leads.csv (always works, no setup needed) and,
 * once LEAD_NOTIFY_EMAIL below is set to a real address, also emails a
 * notification for every new lead.
 */

header('Content-Type: application/json');

const LEAD_NOTIFY_EMAIL = 'mamatha@rightturn.co.in';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$page  = trim($_POST['page'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

$digits = preg_replace('/\D/', '', $phone);
if (strlen($digits) === 12 && strpos($digits, '91') === 0) {
    $digits = substr($digits, 2);
}
if (!preg_match('/^[6-9]\d{9}$/', $digits)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid 10-digit contact number.']);
    exit;
}

$leadsDir = __DIR__ . '/leads';
if (!is_dir($leadsDir)) {
    mkdir($leadsDir, 0755, true);
}

$csvFile = $leadsDir . '/leads.csv';
$isNewFile = !file_exists($csvFile);

$fh = fopen($csvFile, 'a');
if ($fh !== false) {
    if (flock($fh, LOCK_EX)) {
        if ($isNewFile) {
            fputcsv($fh, ['Date', 'Page', 'Email', 'Phone', 'IP']);
        }
        fputcsv($fh, [
            date('Y-m-d H:i:s'),
            $page,
            $email,
            $phone,
            $_SERVER['REMOTE_ADDR'] ?? '',
        ]);
        flock($fh, LOCK_UN);
    }
    fclose($fh);
}

$mailSent = false;
if (LEAD_NOTIFY_EMAIL !== '') {
    $subject = 'New Itinerary Download Lead - Crimson Holidays';
    $body = "A visitor requested an itinerary download.\n\n"
        . "Page: {$page}\n"
        . "Email: {$email}\n"
        . "Phone: {$phone}\n"
        . 'Date: ' . date('Y-m-d H:i:s');
    $headers = 'From: no-reply@crimsonholidays.local';
    $mailSent = @mail(LEAD_NOTIFY_EMAIL, $subject, $body, $headers);
}

if (!$mailSent) {
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'Could not send your details right now. Please try again later.']);
    exit;
}

echo json_encode(['success' => true]);

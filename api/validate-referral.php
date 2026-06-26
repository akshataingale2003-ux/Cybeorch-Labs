<?php
declare(strict_types=1);

define('CYBEORCH_JSON_API', true);
ob_start();

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/referral-helpers.php';

rejectWhenPublicAuthDisabled(true);

startSession();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['valid' => false, 'message' => 'Method not allowed.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$csrfCheck = verifyCsrfForOtpApi((string) ($_POST['csrf_token'] ?? ''));
if (!$csrfCheck['ok']) {
    $payload = $csrfCheck['payload'];
    http_response_code($csrfCheck['http_code']);
    echo json_encode([
        'valid'        => false,
        'message'      => $payload['message'] ?? 'Invalid request.',
        'csrf_refresh' => !empty($payload['csrf_refresh']),
        'csrf_token'   => $payload['csrf_token'] ?? null,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$code = (string) ($_POST['referral_code'] ?? '');
$email = strtolower(trim((string) ($_POST['email'] ?? '')));

if (normalizeReferralCodeInput($code) === '') {
    echo json_encode(['valid' => true, 'message' => ''], JSON_UNESCAPED_UNICODE);
    exit;
}

$result = resolveReferrerFromCode($code, $email);

echo json_encode([
    'valid'   => $result['ok'],
    'message' => $result['ok'] ? 'Referral code looks good.' : $result['message'],
], JSON_UNESCAPED_UNICODE);

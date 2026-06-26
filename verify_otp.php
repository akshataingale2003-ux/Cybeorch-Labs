<?php
declare(strict_types=1);

define('CYBEORCH_JSON_API', true);
ob_start();

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/popup-registration.php';

rejectWhenPublicAuthDisabled(true);

startSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    otpJsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$csrfCheck = verifyCsrfForOtpApi((string) ($_POST['csrf_token'] ?? ''));
if (!$csrfCheck['ok']) {
    otpJsonResponse($csrfCheck['payload'], $csrfCheck['http_code']);
}

if (trim((string) ($_POST['company_url'] ?? '')) !== '') {
    otpJsonResponse(['success' => false, 'message' => 'Invalid request.'], 400);
}

try {
    $r = verifyPopupRegistrationOtp((string) ($_POST['otp'] ?? ''));

    if (!$r['success']) {
        unset($_SESSION[REG_OTP_VERIFIED_KEY]);
    }

    otpJsonResponse([
        'success'      => $r['success'],
        'message'      => $r['message'],
        'otp_verified' => $r['success'],
    ]);
} catch (Throwable $e) {
    otpJsonResponse(['success' => false, 'message' => 'Server error. Try again.'], 500);
}

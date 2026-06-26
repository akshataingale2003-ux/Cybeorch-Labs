<?php
declare(strict_types=1);

/**
 * Popup registration after OTP verification (AJAX).
 * User Registration & Trainee account signup via homepage registration popup (index.php).
 */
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
    $r = completeVerifiedRegistration();
    if (function_exists('logSessionDebug')) {
        logSessionDebug('register_website_request', [
            'success'         => (bool) ($r['success'] ?? false),
            'redirect'        => $r['redirect'] ?? '',
            'session_user_id' => $_SESSION['user_id'] ?? null,
            'session_id'      => session_status() === PHP_SESSION_ACTIVE ? session_id() : '',
        ]);
    }
    otpJsonResponse([
        'success'  => $r['success'],
        'message'  => $r['message'],
        'redirect' => $r['redirect'] ?? absoluteUrl(signupSuccessRedirectPath()),
    ]);
} catch (Throwable $e) {
    otpJsonResponse(['success' => false, 'message' => 'Server error. Try again.'], 500);
}

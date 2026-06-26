<?php
declare(strict_types=1);

if (!defined('CYBEORCH_BINARY_DOWNLOAD')) {
    define('CYBEORCH_BINARY_DOWNLOAD', true);
}

ini_set('display_errors', '0');
error_reporting(0);

while (ob_get_level() > 0) {
    ob_end_clean();
}

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/company-content.php';
require_once __DIR__ . '/includes/company-profile-pdf.php';

while (ob_get_level() > 0) {
    ob_end_clean();
}

$pdfPath = companyProfilePdfPath();
if ($pdfPath === null || !is_file(companyProfilePdfAbsolutePath($pdfPath))) {
    $pdfPath = companyProfilePdfRegenerateIfNeeded();
}

if ($pdfPath === null || !is_file(companyProfilePdfAbsolutePath($pdfPath))) {
    companyProfilePdfRespondNotFound();
}

companyProfilePdfStreamFile($pdfPath);

<?php
declare(strict_types=1);

require_once __DIR__ . '/brochure-team-members.php';

/** @return list<string> */
function companyProfilePdfOutputPaths(): array
{
    return [
        'assets/pdf/' . companyProfileDownloadFilename(),
        'company-profile/pdf-export/' . companyProfileDownloadFilename(),
    ];
}

function companyProfilePdfAbsolutePath(string $relativePath): string
{
    return rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
}

/** @return list<string> */
function companyProfilePdfSourcePaths(): array
{
    $paths = [
        'assets/brochure/company-profile-brochure.php',
        'includes/brochure-team-members.php',
    ];

    $teamDir = companyProfilePdfAbsolutePath(brochureTeamPhotoDirectory());
    if (is_dir($teamDir)) {
        $paths[] = brochureTeamPhotoDirectory();
    }

    return $paths;
}

function companyProfilePdfNeedsRegeneration(?string $pdfRelativePath = null): bool
{
    if ($pdfRelativePath === null) {
        $pdfRelativePath = companyProfilePdfPath();
    }
    if ($pdfRelativePath === null) {
        return true;
    }

    $pdfFull = companyProfilePdfAbsolutePath($pdfRelativePath);
    if (!is_file($pdfFull)) {
        return true;
    }

    $pdfMtime = (int) filemtime($pdfFull);
    foreach (companyProfilePdfSourcePaths() as $source) {
        $sourceFull = companyProfilePdfAbsolutePath($source);
        if (is_file($sourceFull) && (int) filemtime($sourceFull) > $pdfMtime) {
            return true;
        }
        if (is_dir($sourceFull)) {
            foreach (glob($sourceFull . DIRECTORY_SEPARATOR . '*') ?: [] as $teamFile) {
                if (is_file($teamFile) && (int) filemtime($teamFile) > $pdfMtime) {
                    return true;
                }
            }
        }
    }

    return false;
}

function companyProfileBrochureExportUrl(): string
{
    $base = function_exists('cybeorchPublicSiteUrl')
        ? cybeorchPublicSiteUrl()
        : rtrim((string) (defined('SITE_URL') ? SITE_URL : ''), '/');

    // CLI/cron or misconfigured host — use localhost + project folder (XAMPP default).
    if ($base === '' || !preg_match('#^https?://[^/]+#', $base)) {
        $folder = basename(rtrim(CYBEORCH_APP_ROOT, '\\/'));
        $base = 'http://localhost/' . $folder;
    }

    return $base . '/company-profile.php?export=pdf';
}

/** @return list<string> */
function companyProfilePdfBrowserCandidates(): array
{
    $candidates = [];

    if ($path = trim((string) getenv('CYBEORCH_PDF_BROWSER'))) {
        $candidates[] = $path;
    }

    $programFiles = getenv('ProgramFiles') ?: 'C:\\Program Files';
    $programFilesX86 = getenv('ProgramFiles(x86)') ?: 'C:\\Program Files (x86)';

    foreach ([
        $programFiles . '\\Google\\Chrome\\Application\\chrome.exe',
        $programFilesX86 . '\\Google\\Chrome\\Application\\chrome.exe',
        $programFiles . '\\Microsoft\\Edge\\Application\\msedge.exe',
        $programFilesX86 . '\\Microsoft\\Edge\\Application\\msedge.exe',
        '/usr/bin/google-chrome',
        '/usr/bin/chromium-browser',
        '/usr/bin/chromium',
        '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
    ] as $path) {
        $candidates[] = $path;
    }

    return array_values(array_unique($candidates));
}

function companyProfilePdfFindBrowser(): ?string
{
    foreach (companyProfilePdfBrowserCandidates() as $candidate) {
        if ($candidate !== '' && is_file($candidate)) {
            return $candidate;
        }
    }

    return null;
}

function companyProfilePdfEnsureDirectory(string $relativePath): void
{
    $dir = dirname(companyProfilePdfAbsolutePath($relativePath));
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

function companyProfilePdfGenerateViaBrowser(string $outputRelativePath): bool
{
    $browser = companyProfilePdfFindBrowser();
    if ($browser === null) {
        return false;
    }

    companyProfilePdfEnsureDirectory($outputRelativePath);
    $outputFull = companyProfilePdfAbsolutePath($outputRelativePath);
    if (is_file($outputFull)) {
        @unlink($outputFull);
    }

    $command = escapeshellarg($browser)
        . ' --headless=new --disable-gpu --run-all-compositor-stages-before-draw'
        . ' --virtual-time-budget=15000 --no-pdf-header-footer'
        . ' --print-to-pdf=' . escapeshellarg($outputFull)
        . ' ' . escapeshellarg(companyProfileBrochureExportUrl());

    if (PHP_OS_FAMILY === 'Windows') {
        $command = 'cmd /C ' . $command . ' > NUL 2>&1';
    } else {
        $command .= ' > /dev/null 2>&1';
    }

    @exec($command, $output, $exitCode);

    for ($attempt = 0; $attempt < 15; $attempt++) {
        if (is_file($outputFull) && filesize($outputFull) > 1024) {
            return true;
        }
        usleep(500000);
    }

    return is_file($outputFull) && filesize($outputFull) > 1024;
}

function companyProfilePdfMirrorToAssets(string $sourceRelativePath): void
{
    $sourceFull = companyProfilePdfAbsolutePath($sourceRelativePath);
    if (!is_file($sourceFull)) {
        return;
    }

    foreach (companyProfilePdfOutputPaths() as $targetRelative) {
        if ($targetRelative === $sourceRelativePath) {
            continue;
        }
        companyProfilePdfEnsureDirectory($targetRelative);
        @copy($sourceFull, companyProfilePdfAbsolutePath($targetRelative));
    }
}

function companyProfilePdfRegenerateIfNeeded(): ?string
{
    $existing = companyProfilePdfPath();
    if ($existing !== null && !companyProfilePdfNeedsRegeneration($existing)) {
        return $existing;
    }

    foreach (companyProfilePdfOutputPaths() as $outputRelative) {
        if (!companyProfilePdfGenerateViaBrowser($outputRelative)) {
            continue;
        }
        companyProfilePdfMirrorToAssets($outputRelative);

        $resolved = companyProfilePdfPath();
        if ($resolved !== null) {
            return $resolved;
        }
    }

    return $existing;
}

function companyProfilePdfStreamFile(string $relativePath): void
{
    $fullPath = companyProfilePdfAbsolutePath($relativePath);
    if (!is_file($fullPath)) {
        companyProfilePdfRespondNotFound();
    }

    $filename = companyProfileDownloadFilename();

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    if (!headers_sent()) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . (string) filesize($fullPath));
        header('Cache-Control: private, max-age=3600');
        header('X-Content-Type-Options: nosniff');
        header('Pragma: public');
    }

    readfile($fullPath);
    exit;
}

function companyProfilePdfRespondNotFound(): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    if (!headers_sent()) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
    }

    echo 'Company profile PDF is not available.';
    exit;
}

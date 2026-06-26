<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/company-content.php';

$pageTitle = 'Company Profile | CYBEORCH Labs Technology & Innovation';
$metaDescription = 'Read the CYBEORCH Labs company profile — real-world technology innovation, cybersecurity, product engineering, training, and digital transformation.';
$canonicalUrl = 'https://cybeorch.com/company-profile.php';
$brochureBase = url('assets/brochure');
$brochureCss = urlVersioned('assets/brochure/company-profile.css');
$brochureLogoUrl = urlVersioned('assets/brochure/logo/cybeorch-logo.png');
$brochurePdfExport = isset($_GET['export']) && $_GET['export'] === 'pdf';
$companyProfilePdfDownloadUrl = companyProfileDownloadUrl();
$companyProfilePdfFilename = companyProfileDownloadFilename();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php renderPublicSeoMeta(); ?>
  <link rel="stylesheet" href="<?= htmlspecialchars($brochureCss, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="<?= $brochurePdfExport ? 'pdf-export-mode' : 'has-toolbar' ?>">

<?php if (!$brochurePdfExport): ?>
<div class="print-toolbar no-print">
  <p class="print-toolbar-title"><?= brandMark() ?> — Company Profile</p>
  <div class="print-toolbar-actions">
    <a class="print-toolbar-download" href="<?= htmlspecialchars($companyProfilePdfDownloadUrl, ENT_QUOTES, 'UTF-8') ?>" download="<?= htmlspecialchars($companyProfilePdfFilename, ENT_QUOTES, 'UTF-8') ?>">Download PDF</a>
    <button type="button" onclick="window.print()">Export to PDF (Print)</button>
  </div>
</div>
<?php endif; ?>

<main id="main-content">
<?php include __DIR__ . '/assets/brochure/company-profile-brochure.php'; ?>
</main>

</body>
</html>

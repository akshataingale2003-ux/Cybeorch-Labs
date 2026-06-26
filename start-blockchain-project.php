<?php
require_once __DIR__ . '/includes/public-enquiry.php';
require_once __DIR__ . '/includes/blockchain-services.php';
require_once __DIR__ . '/includes/blockchain-enquiries.php';

startSession();

$redirectPath = 'start-blockchain-project.php';
handleBlockchainProjectEnquiryPost($redirectPath);

$navActive = 'blockchain-web3';
$pageTitle = 'Start a Blockchain Project | CYBEORCH Labs';
$metaDescription = 'Discuss your blockchain, Web3, tokenization, wallet, exchange, or enterprise blockchain project with CYBEORCH Labs. Submit your project requirements and our team will get in touch.';
$canonicalUrl = publicSeoCanonicalPath('start-blockchain-project.php');
$formCsrf = generateCSRF();

$projectTypes = publicBlockchainProjectTypeOptions();
$budgetRanges = [
    'Under ₹50,000',
    '₹50,000 – ₹2,00,000',
    '₹2,00,000 – ₹10,00,000',
    '₹10,00,000+',
    'Not sure yet',
];
$contactMethods = ['Email', 'Phone / WhatsApp', 'Video Call', 'No preference'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<?php renderStandardViewport(); ?>
<?php renderPublicSeoMeta(); ?>
<?php renderPublicPageHead(); renderPublicEnquiryStyles(); ?>
</head>
<body>

<?php require __DIR__ . '/includes/public-navbar.php'; ?>

<header class="page-hero">
  <div class="container">
    <p class="breadcrumb-links" style="font-size:.9rem;color:var(--cyber-muted);margin-bottom:1rem">
      <a href="<?= url('services.php') ?>" style="color:var(--cyber-accent)">Services</a>
      <span aria-hidden="true"> / </span>
      <a href="<?= url('blockchain-web3.php') ?>" style="color:var(--cyber-accent)">Blockchain &amp; Web3</a>
      <span aria-hidden="true"> / </span>
      <span>Start a Project</span>
    </p>
    <h1>Start a <span class="accent">Blockchain Project</span></h1>
    <p>Tell us about your smart contract, tokenization, wallet, exchange, DeFi, Web3, or enterprise blockchain initiative. CYBEORCH will review your requirements and respond with next steps.</p>
  </div>
</header>

<main class="section pt-0" id="main-content">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <h2 class="section-title">What to <span class="accent">Include</span></h2>
        <ul class="step-list">
          <li><span class="step-num">1</span><span>Your business context, target users, and preferred blockchain / Web3 use case.</span></li>
          <li><span class="step-num">2</span><span>Expected features such as tokenization, wallets, smart contracts, exchange flows, or enterprise traceability.</span></li>
          <li><span class="step-num">3</span><span>Budget range, timeline, and any compliance, security, or integration requirements.</span></li>
        </ul>
        <div class="info-card info-card-cta mt-4">
          <div class="info-card-cta-label">Explore CYBEORCH blockchain services</div>
          <a href="<?= url('blockchain-web3.php') ?>" class="btn-outline-cyber"><i class="fas fa-cubes me-2"></i>Blockchain &amp; Web3 Services</a>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="enquiry-form">
          <h2 class="section-title" style="font-size:1.5rem">Project <span class="accent">Enquiry</span></h2>
          <?= showFlash() ?>
          <form method="POST" action="<?= htmlspecialchars(url($redirectPath), ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($formCsrf, ENT_QUOTES, 'UTF-8') ?>">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" name="full_name" class="form-control" required value="<?= postVal('full_name') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Company Name</label>
                <input type="text" name="company_name" class="form-control" value="<?= postVal('company_name') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" required value="<?= postVal('email') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone / WhatsApp *</label>
                <input type="tel" name="phone" class="form-control" required value="<?= postVal('phone') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control" value="<?= postVal('country') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Project Type / Service Required *</label>
                <select name="project_type" class="form-select" required>
                  <option value="">Select service</option>
                  <?php foreach ($projectTypes as $type): ?>
                  <option value="<?= htmlspecialchars($type) ?>"<?= postVal('project_type') === $type ? ' selected' : '' ?>><?= htmlspecialchars($type) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Industry / Business Domain</label>
                <input type="text" name="industry" class="form-control" placeholder="FinTech, Real Estate, Energy..." value="<?= postVal('industry') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Budget Range</label>
                <select name="budget_range" class="form-select">
                  <option value="">Select budget</option>
                  <?php foreach ($budgetRanges as $range): ?>
                  <option value="<?= htmlspecialchars($range) ?>"<?= postVal('budget_range') === $range ? ' selected' : '' ?>><?= htmlspecialchars($range) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Timeline</label>
                <input type="text" name="timeline" class="form-control" placeholder="e.g. 3 months, Q4 2026" value="<?= postVal('timeline') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Preferred Contact Method</label>
                <select name="preferred_contact_method" class="form-select">
                  <option value="">Select preference</option>
                  <?php foreach ($contactMethods as $method): ?>
                  <option value="<?= htmlspecialchars($method) ?>"<?= postVal('preferred_contact_method') === $method ? ' selected' : '' ?>><?= htmlspecialchars($method) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Resume / CV *</label>
                <input type="file" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.webp" required>
                <small style="color:var(--cyber-muted)">Upload your resume/CV (PDF, DOC, DOCX, PNG, JPG, WEBP — max 5 MB)</small>
              </div>
              <div class="col-12">
                <label class="form-label">Project Details / Requirements *</label>
                <textarea name="project_details" class="form-control" rows="6" required placeholder="Describe your blockchain / Web3 goals, users, integrations, compliance needs, and success criteria..."><?= postVal('project_details') ?></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-primary-cyber w-100"><i class="fas fa-paper-plane me-2"></i>Submit Blockchain Project Enquiry</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<?php renderPublicFooter(); ?>
<?php renderPublicNavbarScript(); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

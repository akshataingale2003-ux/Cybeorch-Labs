<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/public-footer.php';
require_once __DIR__ . '/includes/company-public.php';

startSession();
$navActive = 'corporate-services';
$services = publicFetchCorporateServices();
$pageTitle = 'Corporate Technology Services | Consulting, Software Delivery & Enterprise Engineering | CYBEORCH';
$metaDescription = 'CYBEORCH corporate technology services — enterprise consulting, custom software delivery, AI automation, blockchain, robotics, cloud, and cybersecurity for global teams.';
$canonicalUrl = 'https://cybeorch.com/corporate-services.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<?php renderStandardViewport(); ?>
<?php renderPublicSeoMeta(); ?>
<?php renderPublicPageHead(); ?>
<?php renderCompanyPageStyles(); ?>
</head>
<body>
<?php require __DIR__ . '/includes/public-navbar.php'; ?>

<header class="company-hero">
  <div class="container">
    <h1>Corporate <span class="accent">Services</span><span class="visually-hidden"> — Enterprise Technology Consulting and Software Delivery</span></h1>
    <div class="divider mx-auto"></div>
    <p>Enterprise technology consulting and implementation partner for startups, scale-ups, and enterprises — custom software, AI automation, blockchain platforms, robotics &amp; IoT, and digital transformation delivery with long-term support. Explore our <a href="<?= url('services.php') ?>" style="color:var(--cyber-accent)">core services</a> or <a href="<?= url('contact.php') ?>" style="color:var(--cyber-accent)">request a consultation</a>.</p>
  </div>
</header>

<main class="company-section pt-0" id="main-content">
  <section aria-labelledby="corporate-services-heading">
  <div class="container">
    <?php renderSeoVisuallyHiddenH2('Enterprise service offerings'); ?>
    <div class="row g-4">
      <?php foreach ($services as $i => $svc): ?>
      <div class="col-md-6 col-lg-4 fade-in">
        <article class="company-card">
          <i class="fas <?= escHtml((string) ($svc['icon_class'] ?: 'fa-code')) ?>" aria-hidden="true"></i>
          <?php if (!empty($svc['image_path'])): ?>
          <img src="<?= htmlspecialchars(companyPublicImageUrl((string) $svc['image_path'])) ?>" alt="<?= escHtml((string) $svc['title']) ?>" style="width:100%;border-radius:8px;margin-bottom:1rem" loading="lazy" decoding="async">
          <?php endif; ?>
          <h3><?= escHtml((string) $svc['title']) ?></h3>
          <p><?= nl2br(escHtml((string) ($svc['description'] ?: $svc['short_desc'] ?: ''))) ?></p>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if ($services === []): ?>
    <p class="text-center" style="color:var(--cyber-muted)">Service highlights will be published here shortly.</p>
    <?php endif; ?>
  </div>
  </section>
</main>

<?php renderPublicFooter(); ?>
<?php renderPublicNavbarScript(); renderSiteScripts(false); renderCompanyPageEndScript(); ?>
</body>
</html>

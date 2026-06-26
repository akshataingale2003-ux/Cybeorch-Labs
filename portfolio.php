<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/public-footer.php';
require_once __DIR__ . '/includes/company-public.php';

startSession();
$navActive = 'portfolio';
$items = publicFetchPortfolioItems();
$pageTitle = 'Portfolio | Software, AI, Blockchain & Digital Delivery Projects | CYBEORCH';
$metaDescription = 'View CYBEORCH portfolio projects in enterprise software, AI systems, blockchain platforms, and digital products with measurable client outcomes and scalable delivery.';
$canonicalUrl = 'https://cybeorch.com/portfolio.php';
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
    <h1>Our <span class="accent">Portfolio</span><span class="visually-hidden"> — Software, AI, Blockchain and Digital Delivery Projects</span></h1>
    <p>Enterprise software products and platforms delivered for clients — custom applications, AI systems, blockchain solutions, and mission-critical builds with measurable performance, automation, and business impact. See related <a href="<?= url('case-studies.php') ?>" style="color:var(--cyber-accent)">case studies</a> or <a href="<?= url('contact.php') ?>" style="color:var(--cyber-accent)">discuss your project</a>.</p>
  </div>
</header>

<main class="company-section pt-0" id="main-content">
  <section aria-labelledby="portfolio-items-heading">
  <div class="container">
    <?php renderSeoVisuallyHiddenH2('Portfolio items'); ?>
    <div class="row g-4">
      <?php foreach ($items as $item): ?>
      <div class="col-md-6 col-lg-4 fade-in">
        <article class="company-card">
          <?php if (!empty($item['image_path'])): ?>
          <img src="<?= htmlspecialchars(companyPublicImageUrl((string) $item['image_path'])) ?>" alt="<?= htmlspecialchars((string) $item['title']) ?>" style="width:100%;border-radius:8px;margin-bottom:1rem" loading="lazy">
          <?php else: ?>
          <i class="fas fa-layer-group" aria-hidden="true"></i>
          <?php endif; ?>
          <h3><?= htmlspecialchars((string) $item['title']) ?></h3>
          <p><?= nl2br(htmlspecialchars((string) ($item['description'] ?: $item['short_desc'] ?: ''))) ?></p>
          <?php if (!empty($item['tech_stack'])): ?>
          <p style="margin-top:.75rem;font-size:.82rem;color:var(--cyber-accent)"><strong>Stack:</strong> <?= htmlspecialchars((string) $item['tech_stack']) ?></p>
          <?php endif; ?>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if ($items === []): ?>
    <p class="text-center" style="color:var(--cyber-muted)">Project highlights will be published here soon.</p>
    <?php endif; ?>
  </div>
  </section>
</main>

<?php renderPublicFooter(); ?>
<?php renderPublicNavbarScript(); renderSiteScripts(false); renderCompanyPageEndScript(); ?>
</body>
</html>

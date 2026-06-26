<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/legal-public.php';
require_once __DIR__ . '/includes/public-faq-data.php';

startSession();

$pageTitle = 'FAQ | CYBEORCH Labs Webinars, Bootcamps & Platform Help';
$metaDescription = 'Find answers to frequently asked questions about CYBEORCH Labs webinars, bootcamps, payments, certificates, platform help, and technology services.';
$canonicalUrl = 'https://cybeorch.com/faq.php';
renderLegalPublicPageStart('', '', '');
?>

<header class="page-hero">
  <div class="container">
    <h1>Frequently Asked <span class="accent">Questions</span></h1>
    <div class="divider mx-auto"></div>
    <p>Answers to common questions about learning, enrolling, using the platform, and CYBEORCH technology services.</p>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="accordion" id="faqAccordion">
      <?php renderPublicFaqAccordionItems(publicFaqPlatformItems(), 'faqAccordion', 1, true); ?>
      <?php renderPublicFaqAccordionItems(publicServicesFaqItems(), 'faqAccordion', 7, false); ?>
    </div>
  </div>
</section>

<?php renderLegalPublicPageEnd(); ?>

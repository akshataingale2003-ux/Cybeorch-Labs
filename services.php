<?php

require_once __DIR__ . '/includes/config.php';

require_once __DIR__ . '/includes/db.php';

require_once __DIR__ . '/includes/helpers.php';

require_once __DIR__ . '/includes/public-footer.php';

require_once __DIR__ . '/includes/training-public.php';

require_once __DIR__ . '/includes/public-services-data.php';

require_once __DIR__ . '/includes/public-company-positioning.php';

require_once __DIR__ . '/includes/blockchain-services.php';

startSession();



$infrastructureServices = publicCybeorchInfrastructureServices();

$pageTitle = 'Software Development Services | AI, Blockchain, Robotics & Enterprise Solutions | CYBEORCH';

$metaDescription = 'Explore CYBEORCH software development services: custom software, AI automation, blockchain, robotics, IoT, cloud, cybersecurity, and enterprise engineering delivery.';

$canonicalUrl = 'https://cybeorch.com/services.php';

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="utf-8">

<?php renderStandardViewport(); ?>

<?php renderPublicSeoMeta(); ?>

<?php renderPublicPageHead(); ?>

<style>

:root{--cyber-dark:#050b18;--cyber-navy:#0a1628;--cyber-accent:#00d4ff;--cyber-green:#00ff88;--cyber-text:#e0e8f0;--cyber-muted:#7a8fa6;--cyber-border:rgba(0,212,255,0.2);--cyber-orange:#ff6b35;}

*{box-sizing:border-box}

body{margin:0;background:var(--cyber-dark);color:var(--cyber-text);font-family:'DM Sans',sans-serif}

a{text-decoration:none}

.section{padding:5rem 0}

.hero-title{font-family:'Rajdhani',sans-serif;font-size:clamp(2.5rem,6vw,4.5rem);font-weight:700;line-height:1.1;margin-bottom:1rem;color:var(--cyber-text)}

.hero-title .accent{color:var(--cyber-accent)}

.brand-cybeorch{color:#00d4ff}

.brand-studio,.brand-consult{color:#ffd166}

.service-card h3 .brand-cybeorch,.service-card h3 .accent{color:#00d4ff}

.hero-copy{color:var(--cyber-muted);max-width:820px;margin:0 auto;font-size:1.05rem;line-height:1.8}

.hero-cta{margin-top:1.75rem;display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center}

.btn-primary-cyber{display:inline-flex;align-items:center;gap:.5rem;background:var(--cyber-accent);color:#050b18;padding:.85rem 1.75rem;border-radius:8px;font-weight:700;transition:all .2s;border:none}

.btn-primary-cyber:hover{background:var(--cyber-green);color:#050b18}

.btn-outline-cyber{display:inline-flex;align-items:center;gap:.5rem;background:transparent;border:1px solid var(--cyber-border);color:var(--cyber-accent);padding:.85rem 1.75rem;border-radius:8px;font-weight:600;transition:all .2s}

.btn-outline-cyber:hover{border-color:var(--cyber-accent);background:rgba(0,212,255,.08)}

.service-card{background:rgba(10,22,40,0.95);border:1px solid var(--cyber-border);border-radius:1rem;padding:2rem;height:100%}

.service-card--primary{border-color:rgba(0,212,255,0.35);background:linear-gradient(145deg,rgba(10,22,40,0.98),rgba(15,52,96,0.55))}

.service-card h3{font-family:'Rajdhani',sans-serif;margin-bottom:1rem}

.service-card p{color:var(--cyber-muted);margin-bottom:1rem}

.service-list{list-style:none;padding:0;margin:0}

.service-list li{position:relative;padding-left:1.8rem;margin-bottom:.9rem;color:var(--cyber-text)}

.service-list li:before{content:'\f054';font-family:'Font Awesome 6 Free';font-weight:900;position:absolute;left:0;top:0;color:var(--cyber-accent)}

.contact-card{background:rgba(10,22,40,0.95);border:1px solid var(--cyber-border);border-radius:1rem;padding:2rem}

.btn-primary{background:var(--cyber-accent);border:none;box-shadow:0 12px 40px rgba(0,212,255,0.18)}

.fade-in{opacity:0;transform:translateY(20px);transition:all .6s ease}

.fade-in.visible{opacity:1;transform:translateY(0)}

.section-title{font-family:'Rajdhani',sans-serif;font-size:clamp(2rem,4vw,2.8rem);font-weight:700;margin-bottom:.5rem;color:var(--cyber-text)}

.section-title .accent{color:var(--cyber-accent)}

.section-subtitle{color:var(--cyber-muted);font-size:1rem;margin-bottom:2.5rem;line-height:1.7}

.section-subtitle--white{color:#ffffff}

.section-subtitle--white .brand-studio,.section-subtitle--white .brand-consult{color:#ffffff!important;background:none!important;-webkit-text-fill-color:#ffffff!important;filter:none!important}

/* Engineering Divisions subtitle — full line white (cards keep accent colors) */
#services-list .section-subtitle--white .brand-cybeorch,#services-list .section-subtitle--white .brand-labs,#services-list .section-subtitle--white .brand-lab,#services-list .section-subtitle--white .brand-studio,#services-list .section-subtitle--white .brand-consult{color:#ffffff!important;background:none!important;background-clip:unset!important;-webkit-background-clip:unset!important;-webkit-text-fill-color:#ffffff!important;filter:none!important;box-shadow:none!important}

/* Engineering Divisions cards — gold LABS accent, text gradient only (no glow) */
#services-list .brand-labs,#services-list .brand-lab{display:inline;background:linear-gradient(135deg,#ffe082 0%,#ffd166 35%,#f7c64b 70%,#ffc93c 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;color:#ffd166!important;filter:none!important;box-shadow:none!important}

.divider{width:60px;height:3px;background:linear-gradient(90deg,var(--cyber-accent),var(--cyber-green));margin:.75rem auto 1rem;border-radius:2px}

@media(max-width:767px){.section{padding:3rem 0}.hero-cta{flex-direction:column;align-items:stretch}}

</style>

<?php renderCatalogImageCardStyles(); renderPositioningExtendedStyles(); ?>

</head>

<body>

<?php $navActive = $navActive ?? 'services'; require __DIR__ . '/includes/public-navbar.php'; ?>

<header class="section text-center pb-0">

  <div class="container">

    <h1 class="hero-title"><span class="accent">Enterprise Software</span> Development &amp; Technology Services</h1>

    <p class="hero-copy">CYBEORCH is a software product engineering and digital transformation company — custom platform development, AI automation implementation, blockchain systems, robotics &amp; IoT, cloud infrastructure, and enterprise consulting for ambitious startups, growth-stage companies, and global enterprises.</p>

    <div class="hero-cta">

      <a href="<?= url('start-project.php') ?>" class="btn-primary-cyber"><i class="fas fa-rocket" aria-hidden="true"></i> Start a Project</a>

      <a href="<?= url('book-consulting.php') ?>" class="btn-outline-cyber"><i class="fas fa-calendar-check" aria-hidden="true"></i> Book a Consultation</a>

      <a href="<?= url('services.php#ai-solutions') ?>" class="btn-outline-cyber"><i class="fas fa-robot" aria-hidden="true"></i> Build an AI Solution</a>

      <a href="<?= url('start-blockchain-project.php') ?>" class="btn-outline-cyber"><i class="fas fa-link" aria-hidden="true"></i> Start a Blockchain Project</a>

    </div>

  </div>

</header>

<main id="main-content">



  <?php renderServicesSoftwareDevelopmentBlock(); ?>

  <?php renderServicesAiOnlyBlock(); ?>

  <?php renderServicesRoboticsOnlyBlock(); ?>

  <?php renderServicesInfrastructureBlock($infrastructureServices); ?>



  <section class="section pt-0" id="services-list" aria-labelledby="services-divisions-heading">

    <div class="container">

      <div class="text-center mb-5">

        <h2 class="section-title" id="services-divisions-heading">Engineering <span class="accent">Divisions</span></h2>

        <div class="divider mx-auto"></div>

        <p class="section-subtitle section-subtitle--white mb-0">Consulting-led product delivery across <span class="brand-cybeorch">CYBEORCH</span> <span class="brand-labs">LABS</span>, <span class="brand-studio">STUDIO</span>, and <span class="brand-consult">CONSULTING</span> — from architecture to deployment and long-term support</p>

      </div>

      <?php renderSeoVisuallyHiddenH2('CYBEORCH divisions'); ?>

      <div class="row g-4 justify-content-center">

        <div class="col-md-6 col-lg-4">

          <article class="service-card service-card--primary h-100">

            <h3><span class="brand-cybeorch">CYBEORCH</span> <span class="brand-labs">LABS</span></h3>

            <p>Primary software engineering division — enterprise applications, AI systems, blockchain platforms, cloud products, and mission-critical integrations.</p>

            <ul class="service-list">

              <li>Custom Software Development</li>

              <li>AI &amp; Automation Systems</li>

              <li>Web &amp; Mobile Applications</li>

              <li>Blockchain &amp; Web3 Platforms</li>

              <li>Robotics &amp; IoT Software</li>

              <li>Cloud, APIs &amp; DevOps</li>

              <li>Cybersecurity Engineering</li>

            </ul>

          </article>

        </div>

        <div class="col-md-6 col-lg-4">

          <article class="service-card h-100">

            <h3><span class="brand-cybeorch">CYBEORCH</span> <span class="brand-studio">STUDIO</span></h3>

            <p>Product engineering for SaaS, internal platforms, wallets, POS, marketplaces, and scalable digital products built for production scale.</p>

            <ul class="service-list">

              <li>SaaS Product Development</li>

              <li>Internal Operations Platforms</li>

              <li>Platform Modules &amp; APIs</li>

              <li>POS &amp; Payment Systems</li>

              <li>Wallet &amp; Credit Systems</li>

              <li>Marketplace Platforms</li>

            </ul>

          </article>

        </div>

        <div class="col-md-6 col-lg-4">

          <article class="service-card h-100">

            <h3><span class="brand-cybeorch">CYBEORCH</span> <span class="brand-consult">CONSULTING</span></h3>

            <p>Technology advisory, digital transformation, security roadmaps, and enterprise architecture — with consulting and execution under one roof.</p>

            <ul class="service-list">

              <li>IT &amp; Technology Consulting</li>

              <li>Digital Transformation</li>

              <li>AI &amp; Automation Strategy</li>

              <li>ERP / POS Integration</li>

              <li>API &amp; Cloud Architecture</li>

              <li>Process Automation</li>

            </ul>

          </article>

        </div>

      </div>

    </div>

  </section>



  <?php renderServicesAcademyNote(); ?>

  <section class="section" id="contact" aria-labelledby="services-contact-heading">

    <div class="container">

      <div class="row g-4 align-items-center">

        <div class="col-lg-5">

          <h2 class="section-title" id="services-contact-heading" style="font-size:clamp(1.75rem,4vw,2.5rem)">Discuss Your Requirements</h2>

          <p style="color:var(--cyber-muted);">Share your software, AI, blockchain, or automation objectives — our engineering and consulting teams will align on architecture, scope, and delivery.</p>

          <p style="color:var(--cyber-muted);"><i class="fas fa-envelope me-2"></i>info@CYBEORCH.com</p>

        </div>

        <div class="col-lg-7">

          <div class="contact-card text-center" style="padding:2.5rem">

            <p style="color:var(--cyber-muted);line-height:1.8;margin-bottom:1.5rem">Start a project brief, explore enterprise solutions, or book a consultation with our technology team.</p>

            <a href="<?= url('start-project.php') ?>" class="btn btn-primary me-2 mb-2"><i class="fas fa-rocket me-2"></i>Start a Project</a>

            <a href="<?= url('book-consulting.php') ?>" class="btn btn-outline-light mb-2"><i class="fas fa-calendar-check me-2"></i>Book a Consultation</a>

            <a href="<?= url('solutions.php') ?>" class="btn btn-outline-light mb-2"><i class="fas fa-layer-group me-2"></i>Explore Solutions</a>

            <a href="<?= url('blockchain-web3.php') ?>" class="btn btn-outline-light mb-2"><i class="fas fa-link me-2"></i>Explore Blockchain &amp; Web3</a>

          </div>

        </div>

      </div>

    </div>

  </section>

</main>



<?php renderPublicFooter(); ?>



<?php renderSiteScripts(true); ?>

<script>

const observer = new IntersectionObserver((entries) => {

  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });

}, { threshold: 0.1 });

document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

</script>

</body>

</html>


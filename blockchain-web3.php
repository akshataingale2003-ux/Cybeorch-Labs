<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/public-footer.php';
require_once __DIR__ . '/includes/blockchain-services.php';

startSession();

$navActive = 'blockchain-web3';
$pageContent = getBlockchainPageContent();
$managedServices = publicFetchBlockchainServiceCards();
$priorityOfferings = publicFetchBlockchainPriorityOfferings();
$portfolioGroups = publicFetchBlockchainPortfolioGroups();
$whyPoints = publicFetchBlockchainWhyPoints();

$pageTitle = 'Blockchain & Web3 Development Services | Smart Contracts, Platforms & Enterprise Solutions | CYBEORCH';
$metaDescription = 'CYBEORCH blockchain and Web3 development — smart contracts, tokenization, enterprise blockchain, wallets, DeFi, NFT platforms, and secure digital asset systems.';
$canonicalUrl = publicSeoCanonicalPath('blockchain-web3.php');
$ogImage = publicSeoBaseUrl() . '/' . ltrim('assets/images/Blockchain Solutions.png', '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<?php renderStandardViewport(); ?>
<?php renderPublicSeoMeta(); ?>
<?php renderPublicPageHead(); ?>
<style>
:root{--cyber-dark:#050b18;--cyber-navy:#0a1628;--cyber-accent:#00d4ff;--cyber-green:#00ff88;--cyber-yellow:#ffd166;--cyber-text:#e0e8f0;--cyber-muted:#7a8fa6;--cyber-border:rgba(0,212,255,0.2);--cyber-orange:#ff6b35;--cyber-card:rgba(10,22,40,0.95);}
*{box-sizing:border-box}
body{margin:0;background:var(--cyber-dark);color:var(--cyber-text);font-family:'DM Sans',sans-serif}
a{text-decoration:none}
.section{padding:5rem 0}
.section--tight{padding-top:3rem;padding-bottom:3rem}
.hero-title{font-family:'Rajdhani',sans-serif;font-size:clamp(2.2rem,5.5vw,3.8rem);font-weight:700;line-height:1.12;margin-bottom:1rem;color:var(--cyber-text)}
.hero-title .accent{color:var(--cyber-accent)}
.hero-copy{color:var(--cyber-muted);max-width:860px;margin:0 auto;font-size:1.05rem;line-height:1.85}
.section-title{font-family:'Rajdhani',sans-serif;font-size:clamp(1.85rem,4vw,2.5rem);font-weight:700;margin-bottom:.5rem;color:var(--cyber-text)}
.section-title .accent{color:var(--cyber-accent)}
.section-subtitle{color:var(--cyber-muted);font-size:1rem;margin-bottom:2.5rem;line-height:1.75;max-width:860px}
.section-subtitle--center{margin-left:auto;margin-right:auto}
.divider{width:60px;height:3px;background:linear-gradient(90deg,var(--cyber-accent),var(--cyber-green));margin:.75rem auto 1rem;border-radius:2px}
.hero-cta{margin-top:2rem;display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center}
.btn-primary-cyber{display:inline-flex;align-items:center;gap:.5rem;background:var(--cyber-accent);color:#050b18;padding:.85rem 1.75rem;border-radius:8px;font-weight:700;transition:all .2s;border:none}
.btn-primary-cyber:hover{background:var(--cyber-green);color:#050b18;transform:translateY(-2px)}
.btn-outline-cyber{display:inline-flex;align-items:center;gap:.5rem;background:transparent;border:1px solid var(--cyber-border);color:var(--cyber-accent);padding:.85rem 1.75rem;border-radius:8px;font-weight:600;transition:all .2s}
.btn-outline-cyber:hover{border-color:var(--cyber-accent);background:rgba(0,212,255,.08);color:var(--cyber-accent)}
.bc-card{background:var(--cyber-card);border:1px solid var(--cyber-border);border-radius:1rem;padding:1.75rem;height:100%;transition:border-color .2s,transform .2s,box-shadow .2s}
.bc-card:hover{border-color:rgba(0,212,255,0.45);transform:translateY(-3px);box-shadow:0 12px 40px rgba(0,212,255,0.1)}
.bc-card--featured{border-color:rgba(255,209,102,0.45);background:linear-gradient(145deg,rgba(10,22,40,0.98),rgba(15,40,70,0.85));box-shadow:0 0 0 1px rgba(255,209,102,0.12),0 12px 40px rgba(0,212,255,0.08)}
.bc-card--featured:hover{border-color:rgba(255,209,102,0.65);box-shadow:0 16px 48px rgba(255,209,102,0.12),0 0 32px rgba(0,212,255,0.1)}
.bc-card .icon-wrap{width:2.75rem;height:2.75rem;border-radius:.75rem;background:rgba(0,212,255,0.08);border:1px solid var(--cyber-border);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;color:var(--cyber-accent);font-size:1.1rem;flex-shrink:0}
.bc-card--featured .icon-wrap{background:rgba(255,209,102,0.1);border-color:rgba(255,209,102,0.35);color:var(--cyber-yellow)}
.bc-card h3{font-family:'Rajdhani',sans-serif;font-size:1.25rem;margin-bottom:.65rem;color:var(--cyber-yellow);line-height:1.3}
.bc-card .lead-in{color:var(--cyber-muted);font-size:.93rem;line-height:1.7;margin-bottom:1rem}
.bc-card-category{font-family:'Rajdhani',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--cyber-green);margin:0 0 .5rem}
.bc-card-image-wrap{border-radius:.75rem;overflow:hidden;border:1px solid var(--cyber-border);max-height:140px}
.bc-card-image{width:100%;height:140px;object-fit:cover;display:block}
.bc-card-label{font-family:'Rajdhani',sans-serif;font-size:.78rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--cyber-accent);margin:1rem 0 .45rem}
.bc-card--featured .bc-card-label{color:var(--cyber-yellow)}
.bc-list{list-style:none;padding:0;margin:0}
.bc-list li{position:relative;padding-left:1.5rem;margin-bottom:.5rem;color:var(--cyber-text);font-size:.88rem;line-height:1.5}
.bc-list li:before{content:'\f054';font-family:'Font Awesome 6 Free';font-weight:900;position:absolute;left:0;top:.12rem;color:var(--cyber-green);font-size:.58rem}
.bc-target{font-size:.85rem;color:var(--cyber-muted);line-height:1.6;margin:0;padding-top:.75rem;border-top:1px solid rgba(0,212,255,0.12)}
.bc-target strong{color:var(--cyber-text);font-weight:600;display:block;margin-bottom:.35rem}
.featured-badge{display:inline-block;font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#050b18;background:linear-gradient(135deg,var(--cyber-yellow),#ffb347);padding:.3rem .6rem;border-radius:6px;margin-bottom:.75rem}
.priority-panel{background:linear-gradient(135deg,rgba(10,22,40,0.98),rgba(0,40,60,0.55));border:1px solid rgba(0,212,255,0.28);border-radius:1rem;padding:2rem 2rem 1.5rem}
.priority-card{background:rgba(5,11,24,0.65);border:1px solid var(--cyber-border);border-radius:.85rem;padding:1.35rem;height:100%;transition:border-color .2s,transform .2s}
.priority-card:hover{border-color:rgba(0,212,255,0.45);transform:translateY(-2px)}
.priority-card .icon-wrap{width:2.5rem;height:2.5rem;border-radius:.65rem;background:rgba(0,212,255,0.08);border:1px solid var(--cyber-border);display:flex;align-items:center;justify-content:center;margin-bottom:.75rem;color:var(--cyber-accent);font-size:1rem}
.priority-card h3{font-family:'Rajdhani',sans-serif;font-size:1.08rem;margin-bottom:.5rem;color:var(--cyber-accent)}
.priority-card p{color:var(--cyber-muted);font-size:.88rem;line-height:1.65;margin:0}
.portfolio-card{background:var(--cyber-card);border:1px solid var(--cyber-border);border-radius:.85rem;padding:1.35rem;height:100%;transition:border-color .2s,transform .2s}
.portfolio-card:hover{border-color:rgba(0,212,255,0.4);transform:translateY(-2px)}
.portfolio-card h3{font-family:'Rajdhani',sans-serif;font-size:1.05rem;margin-bottom:.75rem;color:var(--cyber-accent);display:flex;align-items:center;gap:.5rem}
.portfolio-card h3 i{font-size:.95rem}
.why-card{background:var(--cyber-card);border:1px solid var(--cyber-border);border-radius:.85rem;padding:1.35rem;height:100%;transition:border-color .2s,transform .2s}
.why-card:hover{border-color:rgba(0,212,255,0.4);transform:translateY(-2px)}
.why-card .icon-wrap{width:2.5rem;height:2.5rem;border-radius:.65rem;background:rgba(0,212,255,0.08);border:1px solid var(--cyber-border);display:flex;align-items:center;justify-content:center;margin-bottom:.75rem;color:var(--cyber-accent);font-size:1rem}
.why-card h3{font-family:'Rajdhani',sans-serif;font-size:1.05rem;margin-bottom:.45rem;color:var(--cyber-accent)}
.why-card p{color:var(--cyber-muted);font-size:.88rem;line-height:1.65;margin:0}
#priority-offerings .priority-card h3,#why-cybeorch .why-card h3{color:var(--cyber-yellow)}
.cta-strip{background:var(--cyber-card);border:1px solid var(--cyber-border);border-radius:1rem;padding:2.75rem 2rem;text-align:center}
.cta-strip .hero-copy{margin-bottom:1.75rem}
.fade-in{opacity:0;transform:translateY(20px);transition:all .6s ease}
.fade-in.visible{opacity:1;transform:translateY(0)}
@media(max-width:767px){.section{padding:3rem 0}.hero-cta{flex-direction:column;align-items:stretch}.hero-cta a{justify-content:center}.priority-panel{padding:1.5rem}}
</style>
</head>
<body>

<?php require __DIR__ . '/includes/public-navbar.php'; ?>

<header class="section text-center pb-0">
  <div class="container">
    <h1 class="hero-title"><span class="accent">CYBEORCH</span> Blockchain &amp; Web3 Development<span class="visually-hidden"> — Smart Contracts, Platforms and Enterprise Blockchain Solutions</span></h1>
    <p class="hero-copy"><?= escHtml((string) ($pageContent['hero_intro'] ?? '')) ?></p>
    <div class="hero-cta">
      <a href="<?= url('start-blockchain-project.php') ?>" class="btn-primary-cyber"><i class="fas fa-rocket" aria-hidden="true"></i> Start a Blockchain Project</a>
      <a href="<?= url('book-consulting.php') ?>" class="btn-outline-cyber"><i class="fas fa-calendar-check" aria-hidden="true"></i> Book a Consultation</a>
    </div>
  </div>
</header>

<main id="main-content">

  <section class="section section--tight" id="managed-blockchain-services" aria-labelledby="blockchain-services-heading">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title" id="blockchain-services-heading"><?php renderBlockchainSplitSectionHeading((string) ($pageContent['services_heading'] ?? 'Managed Blockchain Services'), 'services'); ?></h2>
        <div class="divider mx-auto"></div>
        <?php if (!empty($pageContent['services_subheading'])): ?>
        <p class="section-subtitle section-subtitle--center mb-0"><?= escHtml((string) $pageContent['services_subheading']) ?></p>
        <?php endif; ?>
      </div>
      <?php renderSeoVisuallyHiddenH2('Blockchain and Web3 service categories'); ?>
      <?php if ($managedServices === []): ?>
      <p class="text-center" style="color:var(--cyber-muted)">Blockchain offerings and project highlights will be updated here soon.</p>
      <?php else: ?>
      <div class="row g-4">
        <?php foreach ($managedServices as $service): ?>
        <div class="col-md-6 col-lg-4 fade-in">
          <?php renderBlockchainServiceCard($service); ?>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <?php if ($priorityOfferings !== []): ?>
  <section class="section pt-0" id="priority-offerings" aria-labelledby="priority-offerings-heading">
    <div class="container">
      <div class="priority-panel fade-in">
        <div class="text-center mb-4">
          <h2 class="section-title" id="priority-offerings-heading"><?php renderBlockchainSplitSectionHeading((string) ($pageContent['priority_heading'] ?? 'High-Value Blockchain Offerings for Global Markets'), 'priority'); ?></h2>
          <div class="divider mx-auto"></div>
          <?php if (!empty($pageContent['priority_intro'])): ?>
          <p class="section-subtitle section-subtitle--center mb-0"><?= escHtml((string) $pageContent['priority_intro']) ?></p>
          <?php endif; ?>
        </div>
        <div class="row g-3">
          <?php foreach ($priorityOfferings as $offering): ?>
          <div class="col-md-6 col-lg-4">
            <article class="priority-card h-100">
              <?php if (!empty($offering['image'])): ?>
              <div class="bc-card-image-wrap mb-3"><img src="<?= htmlspecialchars(url((string) $offering['image'])) ?>" alt="<?= escHtml((string) $offering['title']) ?>" class="bc-card-image" loading="lazy"></div>
              <?php else: ?>
              <div class="icon-wrap" aria-hidden="true">
                <i class="fas <?= escHtml((string) $offering['icon']) ?>"></i>
              </div>
              <?php endif; ?>
              <h3><?= escHtml((string) $offering['title']) ?></h3>
              <p><?= escHtml((string) $offering['desc']) ?></p>
              <?php if (!empty($offering['cta_label']) && !empty($offering['cta_url'])): ?>
              <a href="<?= htmlspecialchars(url((string) $offering['cta_url'])) ?>" class="btn-outline-cyber" style="padding:.45rem .85rem;font-size:.85rem"><?= escHtml((string) $offering['cta_label']) ?></a>
              <?php endif; ?>
            </article>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($portfolioGroups !== []): ?>
  <section class="section pt-0" id="portfolio" aria-labelledby="portfolio-heading">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title" id="portfolio-heading"><?php renderBlockchainSplitSectionHeading((string) ($pageContent['portfolio_heading'] ?? 'Blockchain Solutions Portfolio'), 'portfolio'); ?></h2>
        <div class="divider mx-auto"></div>
        <?php if (!empty($pageContent['portfolio_intro'])): ?>
        <p class="section-subtitle section-subtitle--center mb-0"><?= escHtml((string) $pageContent['portfolio_intro']) ?></p>
        <?php endif; ?>
      </div>
      <div class="row g-3 g-md-4">
        <?php foreach ($portfolioGroups as $group): ?>
        <div class="col-sm-6 col-lg-3 fade-in">
          <article class="portfolio-card">
            <h3><i class="fas <?= escHtml((string) $group['icon']) ?>" aria-hidden="true"></i> <?= escHtml((string) $group['title']) ?></h3>
            <?php if (!empty($group['subtitle'])): ?><p style="color:var(--cyber-muted);font-size:.85rem;margin:-.35rem 0 .75rem"><?= escHtml((string) $group['subtitle']) ?></p><?php endif; ?>
            <ul class="bc-list">
              <?php foreach ($group['projects'] as $project): ?>
              <li><?= escHtml((string) $project) ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($whyPoints !== []): ?>
  <section class="section pt-0" id="why-cybeorch" aria-labelledby="why-cybeorch-heading">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title" id="why-cybeorch-heading"><?php renderBlockchainSplitSectionHeading((string) ($pageContent['why_heading'] ?? 'Why CYBEORCH for Blockchain & Web3'), 'why'); ?></h2>
        <div class="divider mx-auto"></div>
      </div>
      <div class="row g-3 g-md-4">
        <?php foreach ($whyPoints as $point): ?>
        <div class="col-md-6 col-lg-4 fade-in">
          <article class="why-card h-100">
            <div class="icon-wrap" aria-hidden="true">
              <i class="fas <?= escHtml((string) $point['icon']) ?>"></i>
            </div>
            <h3><?= escHtml((string) $point['title']) ?></h3>
            <p><?= escHtml((string) $point['desc']) ?></p>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="section pt-0" id="contact-cta" aria-labelledby="blockchain-cta-heading">
    <div class="container">
      <div class="cta-strip fade-in">
        <h2 class="section-title" id="blockchain-cta-heading" style="font-size:clamp(1.75rem,4vw,2.35rem)"><?php renderBlockchainSplitSectionHeading((string) ($pageContent['cta_heading'] ?? 'Let\'s Build Your Blockchain Product'), 'cta'); ?></h2>
        <p class="hero-copy"><?= escHtml((string) ($pageContent['cta_body'] ?? '')) ?></p>
        <div class="hero-cta">
          <a href="<?= url('services.php') ?>" class="btn-outline-cyber"><i class="fas fa-layer-group" aria-hidden="true"></i> Explore Services</a>
          <a href="<?= url('start-blockchain-project.php') ?>" class="btn-primary-cyber"><i class="fas fa-rocket" aria-hidden="true"></i> Start a Project</a>
          <a href="<?= url('contact.php') ?>" class="btn-outline-cyber"><i class="fas fa-envelope" aria-hidden="true"></i> Contact CYBEORCH</a>
          <a href="<?= url('book-consulting.php') ?>" class="btn-outline-cyber"><i class="fas fa-calendar-check" aria-hidden="true"></i> Book a Consultation</a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php renderPublicFooter(); ?>

<?php renderPublicNavbarScript(); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
</script>
</body>
</html>

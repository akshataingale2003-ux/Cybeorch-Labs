<?php
declare(strict_types=1);

/** Solution categories CYBEORCH builds for clients (homepage + services). */
function publicWhatWeBuildCategories(): array
{
    return [
        ['icon' => 'fa-code', 'title' => 'Custom Business Software', 'desc' => 'ERP, CRM, admin panels, and mission-critical operations platforms tailored to enterprise workflows.'],
        ['icon' => 'fa-globe', 'title' => 'Web Applications & Portals', 'desc' => 'Customer portals, executive dashboards, SaaS products, and enterprise web platforms engineered for scale.'],
        ['icon' => 'fa-robot', 'title' => 'AI Automation Systems', 'desc' => 'Intelligent agents, AI copilots, document processing, and workflow automation for business operations.'],
        ['icon' => 'fa-link', 'title' => 'Blockchain & Web3 Products', 'desc' => 'Smart contracts, tokenization, wallets, exchanges, and enterprise blockchain platforms.'],
        ['icon' => 'fa-microchip', 'title' => 'Robotics & IoT Automation', 'desc' => 'Sensor dashboards, device control systems, fleet monitoring, and smart automation software.'],
        ['icon' => 'fa-shield-halved', 'title' => 'Cloud & Cybersecurity', 'desc' => 'Secure cloud architecture, DevOps pipelines, threat-aware deployments, and enterprise security.'],
        ['icon' => 'fa-cart-shopping', 'title' => 'E-commerce & Marketplaces', 'desc' => 'Storefronts, checkout flows, seller consoles, and multi-vendor commerce platforms.'],
        ['icon' => 'fa-chart-line', 'title' => 'Analytics & Reporting Dashboards', 'desc' => 'Real-time KPI dashboards, business intelligence, and operational reporting systems.'],
    ];
}

/** Software development service offerings (services page). */
function publicSoftwareDevelopmentOfferings(): array
{
    return [
        ['icon' => 'fa-laptop-code', 'title' => 'Custom Business Software', 'desc' => 'Purpose-built applications for operations, finance, HR, and industry-specific workflows.'],
        ['icon' => 'fa-sitemap', 'title' => 'ERP / CRM / Admin Panels', 'desc' => 'Centralized business systems with role-based access, audit trails, and modular architecture.'],
        ['icon' => 'fa-window-maximize', 'title' => 'Web Portals & Dashboards', 'desc' => 'Client portals, partner consoles, and executive dashboards with real-time data views.'],
        ['icon' => 'fa-cloud', 'title' => 'SaaS Product Development', 'desc' => 'Multi-tenant SaaS platforms with subscription billing, APIs, and scalable infrastructure.'],
        ['icon' => 'fa-plug', 'title' => 'API Development & Integrations', 'desc' => 'REST/GraphQL APIs, third-party integrations, and enterprise system connectors.'],
        ['icon' => 'fa-store', 'title' => 'E-commerce Platforms', 'desc' => 'Online stores, marketplaces, payment orchestration, and fulfillment workflows.'],
        ['icon' => 'fa-mobile-screen', 'title' => 'Mobile App Backends', 'desc' => 'Secure backends, business logic, and admin systems for mobile and cross-platform apps.'],
        ['icon' => 'fa-gears', 'title' => 'Workflow Automation Systems', 'desc' => 'Approval flows, task routing, notifications, and process automation across teams.'],
        ['icon' => 'fa-chart-pie', 'title' => 'Reporting & Analytics', 'desc' => 'Custom reporting engines, data pipelines, and executive analytics dashboards.'],
    ];
}

/** AI project categories (homepage + services). */
function publicAiProjectCategories(): array
{
    return [
        ['icon' => 'fa-headset', 'title' => 'Customer Support AI Assistant', 'desc' => 'Website and helpdesk chatbots with knowledge-base grounding and escalation paths.'],
        ['icon' => 'fa-file-lines', 'title' => 'AI Document Verification Platform', 'desc' => 'Automated document intake, validation, and compliance-aware processing pipelines.'],
        ['icon' => 'fa-user-check', 'title' => 'AI Recruitment Screening Assistant', 'desc' => 'Resume parsing, candidate scoring, and structured shortlisting for HR teams.'],
        ['icon' => 'fa-bullhorn', 'title' => 'AI Sales Follow-up Automation', 'desc' => 'Lead qualification, CRM enrichment, and intelligent follow-up sequences.'],
        ['icon' => 'fa-chart-column', 'title' => 'AI Business Analytics Dashboard', 'desc' => 'Natural-language insights, anomaly detection, and predictive KPI monitoring.'],
        ['icon' => 'fa-ticket', 'title' => 'AI Ticket Triage System', 'desc' => 'Automatic categorization, priority routing, and suggested responses for support queues.'],
        ['icon' => 'fa-magnifying-glass', 'title' => 'AI Contract & Document Search', 'desc' => 'Semantic search across contracts, policies, and internal knowledge repositories.'],
        ['icon' => 'fa-book', 'title' => 'AI Knowledge Assistant', 'desc' => 'Internal team copilots trained on company docs, SOPs, and product documentation.'],
    ];
}

/** Robotics / IoT / automation project categories. */
function publicRoboticsAutomationCategories(): array
{
    return [
        ['icon' => 'fa-boxes-stacked', 'title' => 'Smart Inventory Monitoring Platform', 'desc' => 'Real-time stock levels, alerts, and warehouse visibility dashboards.'],
        ['icon' => 'fa-industry', 'title' => 'Industrial Equipment Monitoring', 'desc' => 'Sensor-driven uptime tracking, maintenance alerts, and equipment health analytics.'],
        ['icon' => 'fa-video', 'title' => 'AI Vision-based Monitoring System', 'desc' => 'Camera-integrated monitoring with detection, alerts, and audit logging.'],
        ['icon' => 'fa-bolt', 'title' => 'IoT Energy Usage Dashboard', 'desc' => 'Energy telemetry, consumption analytics, and cost optimization reporting.'],
        ['icon' => 'fa-truck', 'title' => 'Robotics Fleet Tracking Dashboard', 'desc' => 'Fleet location, task status, and operational performance for automated systems.'],
        ['icon' => 'fa-id-card', 'title' => 'Smart Access & Attendance System', 'desc' => 'Device-integrated access control, attendance logs, and admin reporting.'],
        ['icon' => 'fa-satellite-dish', 'title' => 'Sensor Data Analytics Platform', 'desc' => 'Multi-sensor ingestion, visualization, and threshold-based alerting.'],
        ['icon' => 'fa-charging-station', 'title' => 'EV & Device Telemetry Portal', 'desc' => 'Charging session management, device status, and operator control panels.'],
    ];
}

/** Blockchain project examples (static showcase). */
function publicBlockchainProjectExamples(): array
{
    return [
        ['icon' => 'fa-coins', 'title' => 'Token & Credit Systems', 'desc' => 'Custom token economies, loyalty credits, and on-chain reward mechanisms.'],
        ['icon' => 'fa-wallet', 'title' => 'Web3 Wallet Platforms', 'desc' => 'Secure wallet creation, key management, and transaction interfaces.'],
        ['icon' => 'fa-file-contract', 'title' => 'Smart Contract Suites', 'desc' => 'Audited contracts for DeFi, escrow, governance, and enterprise workflows.'],
        ['icon' => 'fa-building-columns', 'title' => 'RWA Tokenization Platforms', 'desc' => 'Real-world asset digitization with compliance-aware issuance and reporting.'],
        ['icon' => 'fa-right-left', 'title' => 'Exchange & DEX Platforms', 'desc' => 'Trading interfaces, liquidity modules, and order-matching backends.'],
        ['icon' => 'fa-link', 'title' => 'Blockchain + AI Integrations', 'desc' => 'On-chain analytics, AI-assisted compliance, and intelligent contract monitoring.'],
    ];
}

function renderPositioningCardStyles(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    echo '<style>'
        . '.pos-card{background:var(--cyber-card,rgba(15,52,96,0.4));border:1px solid var(--cyber-border,rgba(0,212,255,0.2));border-radius:12px;padding:1.5rem;height:100%;transition:border-color .25s,transform .25s,box-shadow .25s}'
        . '.pos-card:hover{border-color:rgba(0,212,255,0.45);transform:translateY(-3px);box-shadow:0 12px 40px rgba(0,212,255,0.1)}'
        . '.pos-card-icon{width:2.75rem;height:2.75rem;border-radius:.75rem;background:rgba(0,212,255,0.08);border:1px solid var(--cyber-border,rgba(0,212,255,0.2));display:flex;align-items:center;justify-content:center;margin-bottom:1rem;color:var(--cyber-accent,#00d4ff);font-size:1.1rem}'
        . '.pos-card h3{font-family:\'Rajdhani\',sans-serif;font-size:1.15rem;margin-bottom:.5rem;color:var(--cyber-accent,#00d4ff)}'
        . '.pos-card p{color:var(--cyber-muted,#7a8fa6);font-size:.9rem;line-height:1.65;margin:0}'
        . '.pos-section-alt{background:rgba(10,22,40,0.45)}'
        . '.pos-training-note{color:var(--cyber-muted,#7a8fa6);font-size:.92rem;line-height:1.7;max-width:720px;margin:0 auto 2rem;text-align:center}'
        . '</style>';
}

/**
 * @param list<array{icon:string,title:string,desc:string}> $items
 */
function renderPositioningCardGrid(string $sectionId, string $title, string $accent, string $subtitle, array $items, bool $altBg = false): void
{
    renderPositioningCardStyles();
    $bgClass = $altBg ? ' pos-section-alt' : '';
    ?>
    <section class="section<?= $bgClass ?>" id="<?= htmlspecialchars($sectionId) ?>">
      <div class="container">
        <div class="text-center mb-4 mb-md-5">
          <h2 class="section-title"><?= htmlspecialchars($title) ?> <span class="accent"><?= htmlspecialchars($accent) ?></span></h2>
          <div class="divider mx-auto"></div>
          <?php if ($subtitle !== ''): ?>
          <p class="section-subtitle"><?= htmlspecialchars($subtitle) ?></p>
          <?php endif; ?>
        </div>
        <div class="row g-4">
          <?php foreach ($items as $item): ?>
          <div class="col-md-6 col-lg-4 col-xl-3 fade-in">
            <article class="pos-card h-100">
              <div class="pos-card-icon" aria-hidden="true"><i class="fas <?= htmlspecialchars($item['icon']) ?>"></i></div>
              <h3><?= escHtml((string) $item['title']) ?></h3>
              <p><?= escHtml((string) $item['desc']) ?></p>
            </article>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/** Blockchain & Web3 service offerings (dedicated premium block). */
function publicBlockchainWeb3Offerings(): array
{
    return [
        ['icon' => 'fa-file-contract', 'title' => 'Smart Contract Development', 'desc' => 'Audited, production-grade smart contracts for DeFi, escrow, governance, and enterprise workflows.'],
        ['icon' => 'fa-building-columns', 'title' => 'RWA Tokenization Platforms', 'desc' => 'Real-world asset digitization with compliance-aware issuance, reporting, and investor portals.'],
        ['icon' => 'fa-network-wired', 'title' => 'Enterprise Blockchain Solutions', 'desc' => 'Private and consortium chains, permissioned ledgers, and blockchain integration for business systems.'],
        ['icon' => 'fa-globe', 'title' => 'Web3 Application Development', 'desc' => 'dApps, Web3 frontends, wallet-connected experiences, and decentralized product engineering.'],
        ['icon' => 'fa-wallet', 'title' => 'Wallet / Exchange / DeFi / NFT Platforms', 'desc' => 'Crypto wallets, trading interfaces, DEX backends, NFT marketplaces, and digital asset infrastructure.'],
        ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Blockchain + AI Solutions', 'desc' => 'On-chain analytics, AI-assisted compliance, intelligent contract monitoring, and hybrid Web3 systems.'],
    ];
}

function renderPositioningExtendedStyles(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    echo '<style>'
        . '.bc-premium-panel{background:linear-gradient(145deg,rgba(10,22,40,0.98),rgba(15,40,70,0.75));border:1px solid rgba(255,209,102,0.28);border-radius:1rem;padding:2rem 2rem 1.5rem;box-shadow:0 0 0 1px rgba(255,209,102,0.08),0 16px 48px rgba(0,212,255,0.08)}'
        . '.bc-premium-panel .section-title .accent{color:#ffd166}'
        . '.bc-premium-badge{display:inline-block;font-family:\'Rajdhani\',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#050b18;background:linear-gradient(135deg,#ffd166,#ffb347);padding:.35rem .75rem;border-radius:6px;margin-bottom:1rem}'
        . '.bc-premium-cta{margin-top:1.75rem;display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center}'
        . '.pos-card--bc{border-color:rgba(255,209,102,0.22)}.pos-card--bc:hover{border-color:rgba(255,209,102,0.45)}'
        . '.pos-card--bc .pos-card-icon{background:rgba(255,209,102,0.1);border-color:rgba(255,209,102,0.3);color:#ffd166}'
        . '.pos-card--bc h3{color:#ffd166}'
        . '.academy-zone{background:rgba(5,11,24,0.85);padding-top:4rem;padding-bottom:4rem}'
        . '.academy-zone .section-title .accent{color:var(--cyber-accent,#00d4ff)}'
        . '.academy-zone-badge{display:inline-block;font-family:\'Rajdhani\',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--cyber-muted,#7a8fa6);border:1px solid rgba(122,143,166,0.35);padding:.35rem .75rem;border-radius:20px;margin-bottom:1rem}'
        . '.delivery-proof-strip{background:rgba(10,22,40,0.6);border:1px solid var(--cyber-border,rgba(0,212,255,0.2));border-radius:1rem;padding:2rem;text-align:center}'
        . '.delivery-proof-strip .proof-links{display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center;margin-top:1.25rem}'
        . '.delivery-proof-strip .proof-links .btn-outline-cyber{position:relative;z-index:0}'
        . '.delivery-proof-strip .proof-links .btn-outline-cyber:hover,.delivery-proof-strip .proof-links .btn-outline-cyber:focus-visible{background:var(--cyber-accent,#00d4ff)!important;border-color:var(--cyber-accent,#00d4ff)!important;color:#050b18!important;box-shadow:0 8px 24px rgba(0,212,255,.18)}'
        . '.delivery-proof-strip .proof-links .btn-outline-cyber:hover i,.delivery-proof-strip .proof-links .btn-outline-cyber:focus-visible i{color:#050b18!important}'
        . '.hero-tagline-pills{display:flex;flex-wrap:wrap;gap:.5rem;justify-content:center;margin:0 0 1.25rem}'
        . '.hero-tagline-pill{font-family:\'Rajdhani\',sans-serif;font-size:.78rem;font-weight:600;letter-spacing:.04em;color:var(--cyber-accent,#00d4ff);background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.22);padding:.35rem .85rem;border-radius:20px}'
        . '</style>';
}

function renderHomepageWhatWeBuildSection(): void
{
    renderPositioningCardGrid(
        'what-we-build',
        'Software, AI &',
        'Digital Solutions',
        'Production-ready enterprise platforms engineered for scale, security, and measurable business outcomes.',
        publicWhatWeBuildCategories(),
        false
    );
}

function renderHomepageAiProjectsSection(): void
{
    renderPositioningCardGrid(
        'ai-projects',
        'AI Projects',
        'We Build',
        'Enterprise AI systems designed for operational efficiency, automation, and measurable business impact — not demos.',
        publicAiProjectCategories(),
        true
    );
}

function renderHomepageRoboticsSection(): void
{
    renderPositioningCardGrid(
        'robotics-automation',
        'Robotics & Smart Automation',
        'Projects',
        'IoT dashboards, sensor analytics, and intelligent monitoring systems for connected operations and enterprise workflows.',
        publicRoboticsAutomationCategories(),
        false
    );
}

function renderServicesSoftwareDevelopmentBlock(): void
{
    renderPositioningCardStyles();
    $items = publicSoftwareDevelopmentOfferings();
    ?>
    <section class="section" id="software-development" aria-labelledby="software-development-heading">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title" id="software-development-heading">Custom <span class="accent">Software Development</span></h2>
          <div class="divider mx-auto"></div>
          <p class="section-subtitle mb-0">End-to-end product engineering — from discovery and architecture through deployment, optimization, and long-term support.</p>
        </div>
        <div class="row g-4">
          <?php foreach ($items as $item): ?>
          <div class="col-md-6 col-lg-4 fade-in">
            <article class="pos-card h-100">
              <div class="pos-card-icon" aria-hidden="true"><i class="fas <?= htmlspecialchars($item['icon']) ?>"></i></div>
              <h3><?= escHtml((string) $item['title']) ?></h3>
              <p><?= escHtml((string) $item['desc']) ?></p>
            </article>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function renderServicesAiRoboticsBlocks(): void
{
    renderServicesAiOnlyBlock();
    renderServicesRoboticsOnlyBlock();
}

function renderServicesAiOnlyBlock(): void
{
    renderPositioningCardGrid(
        'ai-solutions',
        'AI Solutions &',
        'Automation',
        'Intelligent systems that automate support, sales, documents, analytics, and enterprise workflows at production scale.',
        publicAiProjectCategories(),
        true
    );
}

function renderServicesRoboticsOnlyBlock(): void
{
    renderPositioningCardGrid(
        'robotics-iot',
        'Robotics, IoT &',
        'Smart Systems',
        'Monitoring dashboards, sensor analytics, and automation software for industrial, IoT, and smart-device operations.',
        publicRoboticsAutomationCategories(),
        false
    );
}

function renderServicesBlockchainPremiumBlock(): void
{
    renderPositioningCardStyles();
    renderPositioningExtendedStyles();
    $items = publicBlockchainWeb3Offerings();
    ?>
    <section class="section pos-section-alt" id="blockchain-web3-services" aria-labelledby="blockchain-web3-services-heading">
      <div class="container">
        <div class="bc-premium-panel fade-in">
          <div class="text-center mb-4">
            <span class="bc-premium-badge">Premium Offering</span>
            <h2 class="section-title" id="blockchain-web3-services-heading">Blockchain &amp; <span class="accent">Web3 Development</span></h2>
            <div class="divider mx-auto"></div>
            <p class="section-subtitle mb-0" style="max-width:820px;margin-left:auto;margin-right:auto">Enterprise-grade blockchain engineering — smart contracts, tokenization, Web3 products, and blockchain + AI integrations built for security, compliance, and global markets.</p>
          </div>
          <div class="row g-4">
            <?php foreach ($items as $item): ?>
            <div class="col-md-6 col-lg-4 fade-in">
              <article class="pos-card pos-card--bc h-100">
                <div class="pos-card-icon" aria-hidden="true"><i class="fas <?= htmlspecialchars($item['icon']) ?>"></i></div>
              <h3><?= escHtml((string) $item['title']) ?></h3>
              <p><?= escHtml((string) $item['desc']) ?></p>
              </article>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="bc-premium-cta">
            <a href="<?= url('blockchain-web3.php') ?>" class="btn-primary-cyber" style="display:inline-flex;align-items:center;gap:.5rem;background:var(--cyber-accent,#00d4ff);color:#050b18;padding:.85rem 1.75rem;border-radius:8px;font-weight:700;text-decoration:none"><i class="fas fa-link" aria-hidden="true"></i> Explore Blockchain &amp; Web3</a>
            <a href="<?= url('start-blockchain-project.php') ?>" class="btn-outline-cyber" style="display:inline-flex;align-items:center;gap:.5rem;border:1px solid rgba(255,209,102,0.4);color:#ffd166;padding:.85rem 1.75rem;border-radius:8px;font-weight:600;text-decoration:none"><i class="fas fa-rocket" aria-hidden="true"></i> Start a Blockchain Project</a>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * @param list<array<string, mixed>> $services
 */
function renderHomepageCoreServicesSection(array $services): void
{
    if ($services === []) {
        return;
    }
    renderCatalogImageCardStyles();
    renderPositioningExtendedStyles();
    ?>
    <section class="section section-cybeorch-services" id="core-services" aria-labelledby="core-services-title">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title mt-3" id="core-services-title">Core Technology <span class="accent">Capabilities</span></h2>
          <div class="divider mx-auto"></div>
          <p class="section-subtitle">Enterprise software development, AI automation, blockchain, robotics, cloud, and cybersecurity — engineered for business-critical delivery</p>
        </div>
        <div class="row g-4">
          <?php foreach ($services as $service):
              $serviceUrl = trim((string) ($service['url'] ?? ''));
          ?>
          <div class="col-12 col-md-6 col-lg-4 fade-in">
            <?php if ($serviceUrl !== ''): ?><a href="<?= url($serviceUrl) ?>" class="d-block h-100 text-reset" aria-label="<?= escHtml((string) ($service['title'] . ' — learn more')) ?>"><?php endif; ?>
            <article class="service-image-card h-100" style="background:rgba(10,22,40,0.95);border:1px solid var(--cyber-border,rgba(0,212,255,0.2));border-radius:1rem;overflow:hidden;height:100%">
              <div class="service-image-wrap">
                <img src="<?= catalogImageUrl($service['image']) ?>" alt="<?= escHtml((string) ($service['title'] . ' — CYBEORCH')) ?>" class="service-image-media" loading="lazy" decoding="async">
              </div>
              <div class="service-image-body" style="padding:1.25rem">
                <h3 class="service-image-title" style="font-family:'Rajdhani',sans-serif;color:var(--cyber-accent,#00d4ff);margin-bottom:.5rem"><?= escHtml((string) $service['title']) ?></h3>
                <p class="service-image-desc" style="color:var(--cyber-muted,#7a8fa6);font-size:.9rem;line-height:1.65;margin:0"><?= escHtml((string) $service['desc']) ?></p>
                <?php if ($serviceUrl !== ''): ?>
                <span style="color:var(--cyber-accent,#00d4ff);font-size:.88rem;margin-top:.5rem;display:inline-block">Learn more <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></span>
                <?php endif; ?>
              </div>
            </article>
            <?php if ($serviceUrl !== ''): ?></a><?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function renderHomepageDeliveryProofStrip(): void
{
    renderPositioningExtendedStyles();
    ?>
    <section class="section pt-0" id="delivery-proof">
      <div class="container">
        <div class="delivery-proof-strip fade-in">
          <h2 class="section-title" style="font-size:clamp(1.5rem,3.5vw,2rem);margin-bottom:.5rem">Project Delivery <span class="accent">Credibility</span></h2>
          <p class="section-subtitle mb-0" style="margin-bottom:0">Explore platforms, products, and measurable client outcomes from our engineering and consulting teams. See our <a href="<?= url('services.php') ?>" style="color:#ffffff;text-decoration:none">software services</a>, <a href="<?= url('blockchain-web3.php') ?>" style="color:#ffffff;text-decoration:none">blockchain engineering</a>, and <a href="<?= url('contact.php') ?>" style="color:#ffffff;text-decoration:none">contact page</a>.</p>
          <div class="proof-links">
            <a href="<?= url('portfolio.php') ?>" class="btn-primary-cyber" style="display:inline-flex;align-items:center;gap:.5rem;padding:.75rem 1.5rem;border-radius:8px;font-weight:700;text-decoration:none"><i class="fas fa-layer-group" aria-hidden="true"></i> View Portfolio</a>
            <a href="<?= url('case-studies.php') ?>" class="btn-outline-cyber" style="display:inline-flex;align-items:center;gap:.5rem;padding:.75rem 1.5rem;border-radius:8px;font-weight:600;text-decoration:none;border:1px solid rgba(0,212,255,0.3)"><i class="fas fa-chart-line" aria-hidden="true"></i> Case Studies</a>
            <a href="<?= url('corporate-services.php') ?>" class="btn-outline-cyber" style="display:inline-flex;align-items:center;gap:.5rem;padding:.75rem 1.5rem;border-radius:8px;font-weight:600;text-decoration:none;border:1px solid rgba(0,212,255,0.3)"><i class="fas fa-building" aria-hidden="true"></i> Corporate Services</a>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * @param list<array<string, mixed>> $services
 */
function renderServicesInfrastructureBlock(array $services): void
{
    if ($services === []) {
        return;
    }
    renderCatalogImageCardStyles();
    ?>
    <section class="section section-our-services" id="cloud-cybersecurity" aria-labelledby="cloud-cyber-heading">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title" id="cloud-cyber-heading">Cloud &amp; <span class="accent">Cybersecurity</span></h2>
          <div class="divider mx-auto"></div>
          <p class="section-subtitle mb-0">Secure cloud architecture, DevOps, and enterprise-grade protection for production systems and mission-critical workloads</p>
        </div>
        <div class="row g-4 justify-content-center">
          <?php foreach ($services as $service): ?>
          <div class="col-12 col-md-6 col-lg-5 fade-in">
            <article class="service-image-card h-100">
              <div class="service-image-wrap">
                <img src="<?= catalogImageUrl($service['image']) ?>" alt="<?= escHtml((string) ($service['title'] . ' — CYBEORCH')) ?>" class="service-image-media" loading="lazy" decoding="async">
              </div>
              <div class="service-image-body">
                <h3 class="service-image-title"><?= escHtml((string) $service['title']) ?></h3>
                <p class="service-image-desc"><?= escHtml((string) $service['desc']) ?></p>
              </div>
            </article>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Combined academy zone for homepage — always placed last, after contact.
 *
 * @param list<array<string, mixed>> $upcomingWebinars
 */
function renderHomepageAcademyZone(array $upcomingWebinars): void
{
    renderPositioningExtendedStyles();
    ?>
    <section class="section academy-zone" id="academy-zone" aria-labelledby="academy-zone-heading">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title" id="academy-zone-heading">CYBEORCH <span class="accent">Academy</span></h2>
          <div class="divider mx-auto"></div>
          <p class="pos-training-note">CYBEORCH Academy is our secondary learning and talent-development vertical. Curated bootcamps, webinars, and guided learning paths — separate from our primary software engineering and enterprise delivery.</p>
        </div>

        <div class="row g-4 justify-content-center mb-5">
          <div class="col-md-4 fade-in">
            <article class="pos-card h-100 text-center">
              <div class="pos-card-icon mx-auto" aria-hidden="true"><i class="fas fa-graduation-cap"></i></div>
              <h3>Bootcamps</h3>
              <p>Curated technical learning paths in software, AI, security, and blockchain.</p>
              <a href="<?= url('bootcamps.php') ?>" class="btn-outline-cyber mt-3" style="display:inline-block;padding:.65rem 1.25rem;font-size:.9rem;border-color:rgba(255,209,102,0.35);color:#ffd166">View Bootcamps</a>
            </article>
          </div>
          <div class="col-md-4 fade-in">
            <article class="pos-card h-100 text-center">
              <div class="pos-card-icon mx-auto" aria-hidden="true"><i class="fas fa-laptop-code"></i></div>
              <h3>Hands-On Projects</h3>
              <p>Structured Academy project tracks for learners building practical development and problem-solving experience.</p>
              <a href="<?= url('hands-on-projects.php') ?>" class="btn-outline-cyber mt-3" style="display:inline-block;padding:.65rem 1.25rem;font-size:.9rem;border-color:rgba(255,209,102,0.35);color:#ffd166">Explore Projects</a>
            </article>
          </div>
          <div class="col-md-4 fade-in">
            <article class="pos-card h-100 text-center">
              <div class="pos-card-icon mx-auto" aria-hidden="true"><i class="fas fa-video"></i></div>
              <h3>Webinars</h3>
              <p>Guided sessions on technology trends and industry topics for learners.</p>
              <a href="<?= url('webinars.php') ?>" class="btn-outline-cyber mt-3" style="display:inline-block;padding:.65rem 1.25rem;font-size:.9rem;border-color:rgba(255,209,102,0.35);color:#ffd166">All Webinars</a>
            </article>
          </div>
        </div>

        <?php if ($upcomingWebinars !== []): ?>
        <div class="text-center mb-4">
          <h3 class="section-title" style="font-size:clamp(1.25rem,3vw,1.6rem)">Upcoming <span class="accent">Sessions</span></h3>
        </div>
        <?php renderPublicWebinarCardGrid($upcomingWebinars); ?>
        <?php endif; ?>
      </div>
    </section>
    <?php
}

function renderServicesAcademyNote(): void
{
    renderPositioningCardStyles();
    renderPositioningExtendedStyles();
    ?>
    <section class="section academy-zone" id="academy-programs" aria-labelledby="academy-programs-heading">
      <div class="container">
        <div class="text-center mb-4">
          <h2 class="section-title" id="academy-programs-heading">CYBEORCH Academy <span class="accent">| Learning &amp; Talent Development</span></h2>
          <div class="divider mx-auto"></div>
          <p class="pos-training-note">CYBEORCH Academy is our secondary learning and talent-development vertical. For curated bootcamps, webinars, and practical learning tracks, explore the options below — separate from our software and enterprise service delivery above.</p>
        </div>
        <div class="row g-4 justify-content-center">
          <div class="col-md-4 fade-in">
            <article class="pos-card h-100 text-center">
              <div class="pos-card-icon mx-auto" aria-hidden="true"><i class="fas fa-graduation-cap"></i></div>
              <h3>Bootcamps</h3>
              <p>Curated technical learning paths in software, AI, security, and blockchain.</p>
              <a href="<?= url('bootcamps.php') ?>" class="btn-outline-cyber mt-3" style="display:inline-block;padding:.65rem 1.25rem;font-size:.9rem">View Bootcamps</a>
            </article>
          </div>
          <div class="col-md-4 fade-in">
            <article class="pos-card h-100 text-center">
              <div class="pos-card-icon mx-auto" aria-hidden="true"><i class="fas fa-video"></i></div>
              <h3>Webinars</h3>
              <p>Guided sessions on technology trends and industry topics for learners.</p>
              <a href="<?= url('webinars.php') ?>" class="btn-outline-cyber mt-3" style="display:inline-block;padding:.65rem 1.25rem;font-size:.9rem">View Webinars</a>
            </article>
          </div>
          <div class="col-md-4 fade-in">
            <article class="pos-card h-100 text-center">
              <div class="pos-card-icon mx-auto" aria-hidden="true"><i class="fas fa-laptop-code"></i></div>
              <h3>Hands-On Projects</h3>
              <p>Structured Academy project tracks for learners building practical development and problem-solving experience.</p>
              <a href="<?= url('hands-on-projects.php') ?>" class="btn-outline-cyber mt-3" style="display:inline-block;padding:.65rem 1.25rem;font-size:.9rem">Explore Projects</a>
            </article>
          </div>
        </div>
      </div>
    </section>
    <?php
}

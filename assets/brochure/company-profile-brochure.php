<?php
/** CYBEORCH company profile brochure sections (included by company-profile.php). */
if (!isset($brochureBase)) {
    $brochureBase = url('assets/brochure');
}
if (!isset($brochureLogoUrl)) {
    $brochureLogoUrl = urlVersioned('assets/brochure/logo/cybeorch-logo.png');
}

require_once dirname(__DIR__, 2) . '/includes/brochure-team-members.php';
ensureBrochureTeamPhotoAssets();

?><section class="brochure-page page-cover" id="page-01">
  <div class="page-bg page-bg--dark-overlay" style="background-image: url('<?= $brochureBase ?>/images/cover-hero.jpg');"></div>
  <div class="cover-accent-line"></div>
  <div class="page-inner page-inner--dark">
    <img src="<?= htmlspecialchars($brochureLogoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="CYBEORCH LABS" class="cover-logo">
    <h1 class="cover-title"><?= brandMark() ?></h1>
    <p class="cover-subtitle">Real-World Technology Innovation, Product Engineering, Cybersecurity &amp; Digital Transformation</p>
    <p class="cover-tagline">Build. Secure. Scale.</p>
    <p class="cover-support">Empowering businesses, startups, and future-ready talent through live execution, secure engineering, and scalable digital products.</p>
    <footer class="page-footer page-footer--dark page-footer--no-border cover-page-footer">
      <span class="page-footer-brand">Build. Secure. Scale.</span>
      <span class="page-number">01</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 2 â€” COMPANY INTRODUCTION
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-02">
  <div class="page-inner">
    <span class="section-label">Company Profile</span>
    <h2 class="page-title">Your Technology Execution Partner</h2>
    <div class="gold-divider"></div>
    <div class="layout-split layout-split--center">
      <div class="split-content">
        <p class="lead-text">CYBEORCH LABS is a real-world software development and innovation lab focused on building practical technology solutions, industry-ready talent, and scalable digital products. We operate at the intersection of software development, cybersecurity, cloud, AI, blockchain, automation, and digital business solutions, combining hands-on execution with learning, consulting, product development, and deployment.</p>
        <p class="body-text">Our ecosystem is designed for businesses, startups, trainees, developers, and innovators who want more than just theory. We believe that real growth happens through building live systems, solving practical challenges, deploying secure products, and continuously improving through execution.</p>
        <p class="body-text">At CYBEORCH, we don't just train or consult â€” we design, develop, secure, deploy, and scale solutions that create measurable impact. Whether it's a startup MVP, a secure enterprise platform, a cloud-enabled application, a blockchain utility, or a skill development program built around live projects, our focus remains the same: practical innovation with execution at the center.</p>
        <div class="quote-block quote-block--light">
          <p>"Practical innovation with execution at the center."</p>
        </div>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/company-intro.jpg" alt="Software team collaboration" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">02</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 3 â€” MISSION / VISION / CORE VALUES
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-03">
  <div class="page-texture"></div>
  <div class="page-inner">
    <span class="section-label">Foundation</span>
    <h2 class="page-title">Core Values</h2>
    <div class="gold-divider gold-divider--wide"></div>
    <div class="grid-2" style="margin-bottom: 6mm;">
      <div class="value-block">
        <h3>Mission</h3>
        <p>To bridge the gap between academic learning and real industry execution by creating a platform where individuals can learn, build, deploy, and grow through hands-on project experience.</p>
      </div>
      <div class="value-block">
        <h3>Vision</h3>
        <p>To build a future-ready technology ecosystem that empowers innovators, developers, and young professionals to create impactful digital solutions for businesses, startups, and emerging industries.</p>
      </div>
    </div>
    <span class="section-label" style="margin-top: 2mm;">Core Values</span>
    <div class="grid-2">
      <ul class="feature-list feature-list--compact">
        <li>Practical Industry Exposure</li>
        <li>Live Development Environment</li>
        <li>Project-Based Learning</li>
        <li>Startup &amp; Innovation Driven Culture</li>
      </ul>
      <ul class="feature-list feature-list--compact">
        <li>Technology + Skill Development Integration</li>
        <li>Growth &amp; Collaboration</li>
        <li>Execution, Deployment &amp; Scalability</li>
        <li>Enterprise-ready and secure delivery mindset</li>
      </ul>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">03</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 4 â€” OUR TEAM OVERVIEW
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-04">
  <div class="page-inner">
    <div class="layout-banner-top">
      <div class="banner-image">
        <img src="<?= $brochureBase ?>/images/team-collab.jpg" alt="Team collaboration at CYBEORCH" loading="lazy" decoding="async">
      </div>
      <span class="section-label">People &amp; Culture</span>
      <h2 class="page-title">Our Team</h2>
      <div class="gold-divider"></div>
      <p class="body-text">At CYBEORCH LABS, our strength lies in a multidisciplinary team of developers, cybersecurity professionals, UI/UX designers, DevOps engineers, and product-focused contributors who work together to build secure and scalable digital solutions.</p>
      <p class="body-text">Our team culture is built around collaborative problem-solving, rapid learning and practical execution, modern development workflows, secure engineering practices, and continuous innovation and improvement.</p>
      <div class="chip-row">
        <span class="chip">Collaborative Problem Solving</span>
        <span class="chip">Secure Engineering Practices</span>
        <span class="chip">Real Project Execution</span>
      </div>
      <p class="body-text">We bring together people who are passionate about technology and equally committed to building products that are useful, reliable, and future-ready. From early-stage prototypes to production-ready platforms, our team works with a strong emphasis on code quality, usability, security, and deployment readiness.</p>
      <p class="body-text">CYBEORCH is also a place where fresh talent gets the opportunity to work alongside experienced contributors in a real project environment, helping them gain the confidence and exposure needed for industry growth.</p>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">04</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 5 â€” OUR EXPERTISE OVERVIEW
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-05">
  <div class="page-inner">
    <span class="section-label">Capabilities</span>
    <h2 class="page-title">Our Expertise</h2>
    <div class="gold-divider"></div>
    <p class="lead-text">CYBEORCH LABS delivers integrated technology services across product engineering, secure application development, digital transformation, and talent enablement. Our expertise spans both technical execution and practical implementation, allowing us to support clients from idea to deployment.</p>
    <div class="expertise-grid">
      <div class="expertise-item"><h4>Product Engineering</h4><p>End-to-end product design, build, and scale</p></div>
      <div class="expertise-item"><h4>Web Design &amp; Development</h4><p>Responsive, performant web platforms</p></div>
      <div class="expertise-item"><h4>Mobile Application Development</h4><p>Cross-platform mobile solutions</p></div>
      <div class="expertise-item"><h4>Cybersecurity Services</h4><p>Secure-by-design engineering</p></div>
      <div class="expertise-item"><h4>Cloud Solutions &amp; API Integrations</h4><p>Scalable cloud architecture</p></div>
      <div class="expertise-item"><h4>AI Automation &amp; Intelligent Workflows</h4><p>Practical AI implementation</p></div>
      <div class="expertise-item"><h4>Blockchain &amp; Web3 Solutions</h4><p>Trust-oriented decentralized systems</p></div>
      <div class="expertise-item"><h4>Startup MVP Development</h4><p>Rapid product validation and launch</p></div>
      <div class="expertise-item"><h4>Technical Consulting &amp; Digital Transformation</h4><p>Strategy to implementation</p></div>
      <div class="expertise-item"><h4>Internship, Training &amp; Live Project Enablement</h4><p>Industry-ready talent programs</p></div>
    </div>
    <p class="closing-line" style="margin-top: 6mm;">Our work is guided by a simple principle: technology must be useful, scalable, secure, and aligned with business outcomes.</p>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">05</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 6 â€” CYBEORCH LABS
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-06">
  <div class="page-inner">
    <div class="layout-split layout-split--center">
      <div class="split-content">
        <span class="division-label">Execution Core</span>
        <h2 class="page-title"><?= brandMark() ?></h2>
        <div class="gold-divider"></div>
        <p class="body-text">CYBEORCH LABS is the execution core of the organization â€” a space where product engineering, cyber resilience, cloud applications, and scalable SaaS delivery come together for startups and enterprises.</p>
        <p class="body-text">We help organizations transform ideas into real products by combining software development, architecture planning, secure coding, cloud deployment, and iterative product execution. Whether the requirement is a custom internal platform, an external client-facing system, a startup MVP, or an enterprise-grade solution, CYBEORCH LABS focuses on building with clarity, speed, and long-term maintainability.</p>
        <span class="section-label" style="margin-top: 3mm;">What CYBEORCH LABS Covers</span>
        <ul class="feature-list feature-list--compact">
          <li>Software Development</li>
          <li>AI-powered digital solutions</li>
          <li>Web and mobile application development</li>
          <li>Cloud apps and API integrations</li>
          <li>Cybersecurity support and secure delivery</li>
          <li>Startup MVP development</li>
          <li>Enterprise workflow and platform integrations</li>
        </ul>
        <p class="closing-line">Our goal is to create technology that is not only functional, but deployment-ready, secure, and capable of scaling with business growth.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/labs-engineering.jpg" alt="Software engineering and product development" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">06</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 7 â€” CYBEORCH ACADEMY
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-07">
  <div class="page-inner">
    <div class="layout-split layout-split--center layout-split--reverse">
      <div class="split-content">
        <span class="division-label">Talent Division</span>
        <h2 class="page-title">CYBEORCH ACADEMY</h2>
        <div class="gold-divider"></div>
        <span class="highlight-strip">Built for industry-ready learning through live execution</span>
        <p class="body-text">CYBEORCH ACADEMY is our practical learning and talent-building division, created to develop industry-ready professionals through live execution and project-based exposure.</p>
        <p class="body-text">Unlike traditional classroom-only models, our academy is built around bootcamps, internships, engineering projects, client-side workflows, documentation practices, deployment processes, and collaborative development. We want learners to understand not just how to write code, but how to contribute inside a real software ecosystem.</p>
        <span class="section-label" style="margin-top: 3mm;">What CYBEORCH ACADEMY Includes</span>
        <ul class="feature-list feature-list--compact">
          <li>30-Day Bootcamps</li>
          <li>Engineering Project Programs</li>
          <li>Live Internship Programs</li>
          <li>Client-side practical exposure</li>
          <li>Development workflow orientation</li>
          <li>Documentation and version control practices</li>
          <li>Industry-level execution support</li>
        </ul>
        <p class="closing-line">The objective is simple: transform learners into contributors who can work confidently in real development and delivery environments.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/academy-training.jpg" alt="Training and mentorship at CYBEORCH Academy" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">07</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 8 â€” CYBEORCH STUDIO
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-08">
  <div class="page-inner">
    <div class="layout-split">
      <div class="split-image">
        <img src="<?= $brochureBase ?>/images/studio-saas.jpg" alt="SaaS product development dashboard" loading="lazy" decoding="async">
      </div>
      <div class="split-content">
        <span class="division-label">Product Lab</span>
        <h2 class="page-title">CYBEORCH STUDIO</h2>
        <div class="gold-divider"></div>
        <p class="body-text">CYBEORCH STUDIO focuses on startup productization, internal platform development, and solution incubation. It is the division where ideas are shaped into structured products and digital systems.</p>
        <p class="body-text">We work on the creation of SaaS platforms, internal tools, POS systems, wallet systems, marketplace models, and business-supporting digital modules. CYBEORCH STUDIO is ideal for startups, founders, and teams looking to move from concept to product with a technology partner that understands both speed and architecture.</p>
        <span class="section-label" style="margin-top: 3mm;">What CYBEORCH STUDIO Includes</span>
        <ul class="feature-list feature-list--compact">
          <li>SaaS product development</li>
          <li>Internal apps and dashboards</li>
          <li>Platform modules and automation tools</li>
          <li>POS systems</li>
          <li>Wallet systems</li>
          <li>Marketplace platforms</li>
          <li>Product UI/UX support and MVP structuring</li>
        </ul>
        <p class="closing-line">The focus of CYBEORCH STUDIO is to turn raw ideas into usable, market-ready, and scalable digital products.</p>
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">08</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 9 â€” CYBEORCH CONSULTING
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-09">
  <div class="page-inner">
    <div class="layout-split layout-split--center layout-split--reverse">
      <div class="split-content">
        <span class="division-label">Advisory</span>
        <h2 class="page-title">CYBEORCH CONSULTING</h2>
        <div class="gold-divider"></div>
        <p class="body-text">CYBEORCH CONSULTING provides technology advisory, digital transformation support, automation planning, and secure systems consulting for startups, institutions, and businesses.</p>
        <p class="body-text">We work with clients to understand their operational challenges and recommend practical technology strategies that improve efficiency, scalability, and resilience. Whether the need is ERP/POS integration, API architecture, cloud migration planning, workflow automation, or cybersecurity roadmap design, our consulting approach remains execution-oriented.</p>
        <span class="section-label" style="margin-top: 3mm;">Consulting Areas</span>
        <ul class="feature-list feature-list--compact">
          <li>IT Consulting</li>
          <li>Technology Advisory</li>
          <li>Digital Transformation Support</li>
          <li>ERP / POS Integration Planning</li>
          <li>API Architecture</li>
          <li>Workflow &amp; Process Automation</li>
          <li>Security Roadmap Guidance</li>
        </ul>
        <p class="closing-line">Our consulting model is not limited to recommendations â€” it is built to help businesses move from planning to implementation with confidence.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/consulting.jpg" alt="Technology consulting and strategy" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">09</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 10 â€” CYBERSECURITY
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page page-hero-led page-dark" id="page-10">
  <div class="hero-panel">
    <img src="<?= $brochureBase ?>/images/cybersecurity.jpg" alt="Cybersecurity operations" loading="lazy" decoding="async">
  </div>
  <div class="page-inner page-inner--dark">
    <span class="section-label">Services</span>
    <h2 class="page-title page-title--light">Cybersecurity</h2>
    <div class="gold-divider"></div>
    <span class="highlight-strip highlight-strip--dark">Security-first thinking for modern digital systems.</span>
    <p class="body-text">In a digital-first world, cybersecurity is no longer optional â€” it is foundational. CYBEORCH LABS helps organizations strengthen their security posture through practical cybersecurity services focused on threat detection, data protection, network security, secure access, and secure deployment.</p>
    <p class="body-text">We understand that every business has different risk levels, infrastructure maturity, and compliance concerns. That's why our approach emphasizes assessment, hardening, best practices, secure workflows, and risk-aware deployment rather than one-size-fits-all recommendations.</p>
    <span class="section-label" style="margin-top: 3mm;">Cybersecurity Focus Areas</span>
    <ul class="feature-list feature-list--compact">
      <li>Threat detection and monitoring support</li>
      <li>Vulnerability awareness and secure practices</li>
      <li>Data protection strategy</li>
      <li>Secure deployment support</li>
      <li>Access control and security hygiene</li>
      <li>Web and cloud security considerations</li>
      <li>Cybersecurity readiness for growing businesses</li>
    </ul>
    <p class="closing-line">Our goal is to help organizations build systems that are secure by design, resilient in operation, and aligned with modern security expectations.</p>
    <footer class="page-footer page-footer--dark">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">10</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 11 â€” WEB DEVELOPMENT
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-11">
  <div class="page-inner">
    <div class="layout-split layout-split--center layout-split--reverse">
      <div class="split-content">
        <span class="section-label">Services</span>
        <h2 class="page-title">Web Development</h2>
        <div class="gold-divider"></div>
        <div class="chip-row">
          <span class="chip">Responsive</span>
          <span class="chip">Scalable</span>
          <span class="chip">SEO-Friendly</span>
        </div>
        <p class="body-text">CYBEORCH LABS builds responsive, fast, and business-focused websites and web applications that combine performance, clean design, scalability, and maintainable code architecture.</p>
        <p class="body-text">From business websites and admin dashboards to full-featured custom web platforms, our development approach is centered around usability, modern engineering standards, and future scalability. We focus on building web experiences that are not only visually strong, but also technically robust and optimized for real users.</p>
        <span class="section-label" style="margin-top: 3mm;">What We Deliver</span>
        <ul class="feature-list feature-list--compact">
          <li>Corporate websites</li>
          <li>Custom web applications</li>
          <li>Admin dashboards and internal portals</li>
          <li>Responsive frontend experiences</li>
          <li>Backend systems and API integrations</li>
          <li>Performance optimization and maintainable architecture</li>
          <li>SEO-friendly and structured web builds</li>
        </ul>
        <p class="closing-line">Whether the requirement is a public-facing platform or a business-critical internal application, we ensure that every solution is fast, clean, secure, and ready for growth.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/web-dev.jpg" alt="Web development workspace" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">11</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 12 â€” CLOUD SOLUTIONS
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-12">
  <div class="page-inner">
    <div class="layout-split layout-split--center">
      <div class="split-content">
        <span class="section-label">Services</span>
        <h2 class="page-title">Cloud Solutions</h2>
        <div class="gold-divider"></div>
        <p class="body-text">CYBEORCH LABS provides scalable, secure, and reliable cloud-focused solutions that help businesses modernize infrastructure, improve availability, and support digital growth.</p>
        <p class="body-text">Our cloud work includes cloud consulting, migration support, deployment planning, architecture guidance, application hosting considerations, and managed service support models. We focus on designing cloud environments that are aligned with performance, security, and operational efficiency.</p>
        <span class="section-label" style="margin-top: 3mm;">Cloud Service Areas</span>
        <ul class="feature-list feature-list--compact">
          <li>Cloud consulting and strategy</li>
          <li>Migration planning and transition support</li>
          <li>Scalable hosting architecture</li>
          <li>Application deployment planning</li>
          <li>Infrastructure optimization</li>
          <li>API and cloud service integrations</li>
          <li>Reliability and availability considerations</li>
        </ul>
        <p class="closing-line">By combining cloud thinking with practical development experience, we help organizations create systems that are more resilient, more scalable, and easier to operate.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/cloud.jpg" alt="Cloud infrastructure and architecture" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">12</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 13 â€” AI AUTOMATION
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-13">
  <div class="page-inner">
    <div class="layout-split layout-split--section-fill">
      <div class="split-content">
        <span class="section-label">Services</span>
        <h2 class="page-title">AI Automation</h2>
        <div class="gold-divider"></div>
        <p class="body-text">Artificial Intelligence is transforming how businesses work, make decisions, and deliver value. CYBEORCH LABS helps organizations leverage AI through intelligent workflows, automation systems, productivity-focused tools, and custom AI-driven digital solutions.</p>
        <p class="body-text">We focus on practical AI implementation — solutions that simplify repetitive processes, improve response times, enhance operational efficiency, and support smarter digital experiences. Rather than using AI as a buzzword, we aim to use it where it creates measurable value.</p>
        <span class="section-label" style="margin-top: 3mm;">AI Automation Areas</span>
        <ul class="feature-list feature-list--compact">
          <li>Workflow automation</li>
          <li>AI-assisted digital processes</li>
          <li>Productivity-focused tools</li>
          <li>Smart support systems</li>
          <li>Internal business automation utilities</li>
          <li>AI integration opportunities within products and services</li>
        </ul>
        <p class="closing-line">Our AI approach is built around one principle: make technology smarter, but also useful, reliable, and aligned with business goals.</p>
      </div>
      <div class="split-image split-image--section-full">
        <img src="<?= $brochureBase ?>/images/ai-automation.jpg" alt="AI automation and intelligent workflows" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">13</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 14 â€” TRAINING & INTERNSHIP
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-14">
  <div class="page-inner">
    <div class="layout-split layout-split--center layout-split--reverse">
      <div class="split-content">
        <span class="section-label">Programs</span>
        <h2 class="page-title">Training &amp; Internship</h2>
        <div class="gold-divider"></div>
        <p class="body-text">CYBEORCH LABS offers practical training and internship opportunities designed to help students, graduates, and aspiring developers move from theory to execution. Our programs are centered around live projects, real workflows, collaborative development, documentation, deployment practices, and team-based problem solving.</p>
        <p class="body-text">We believe the best way to learn technology is to build with it, work in realistic project environments, and understand how software is delivered in the real world.</p>
        <span class="section-label" style="margin-top: 3mm;">Program Highlights</span>
        <ul class="feature-list feature-list--compact">
          <li>Live project exposure</li>
          <li>Internship opportunities with practical execution</li>
          <li>Engineering bootcamps and structured learning</li>
          <li>Team collaboration workflows</li>
          <li>Documentation and version control practices</li>
          <li>Problem-solving with industry context</li>
          <li>Hands-on exposure to deployment-oriented development</li>
        </ul>
        <p class="closing-line">The goal is to help individuals build confidence, improve technical depth, and become more prepared for professional software and technology roles.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/training.jpg" alt="Training and workshop session" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">14</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 15 â€” BLOCKCHAIN SOLUTIONS
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page page-dark" id="page-15">
  <div class="page-bg page-bg--dark-overlay" style="background-image: url('<?= $brochureBase ?>/images/blockchain.jpg'); opacity: 0.35;"></div>
  <div class="page-inner page-inner--dark">
    <span class="section-label">Services</span>
    <h2 class="page-title page-title--light">Blockchain Solutions</h2>
    <div class="gold-divider"></div>
    <p class="body-text">CYBEORCH LABS explores and develops blockchain-based solutions focused on trust, transparency, security, and scalable digital innovation. Our blockchain work is aimed at helping businesses and emerging products leverage decentralized technologies in meaningful and practical ways.</p>
    <p class="body-text">From concept exploration to utility-focused implementation, we support blockchain initiatives that align with product goals, process integrity, and future-ready digital ecosystems.</p>
    <span class="section-label" style="margin-top: 3mm;">Blockchain Focus Areas</span>
    <ul class="feature-list feature-list--compact">
      <li>Blockchain-based application concepts</li>
      <li>Web3-aligned product thinking</li>
      <li>Trust-oriented digital workflows</li>
      <li>Secure transaction and record concepts</li>
      <li>Utility-driven decentralized solution design</li>
      <li>Scalable blockchain integration support</li>
    </ul>
    <p class="closing-line">Our goal is to use blockchain not as a trend, but as a technology layer that can solve real business and product challenges where transparency and trust matter most.</p>
    <footer class="page-footer page-footer--dark">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">15</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 16 â€” WHAT WE DO
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-16">
  <div class="page-inner">
    <div class="collage-strip">
      <img src="<?= $brochureBase ?>/images/labs-engineering.jpg" alt="CYBEORCH Labs engineering and product development" loading="lazy" decoding="async">
      <img src="<?= $brochureBase ?>/images/cybersecurity.jpg" alt="Cybersecurity services by CYBEORCH Labs" loading="lazy" decoding="async">
      <img src="<?= $brochureBase ?>/images/cloud.jpg" alt="Cloud solutions and infrastructure" loading="lazy" decoding="async">
      <img src="<?= $brochureBase ?>/images/ai-automation.jpg" alt="AI automation and intelligent workflows" loading="lazy" decoding="async">
    </div>
    <span class="section-label">Overview</span>
    <h2 class="page-title">What We Do</h2>
    <div class="gold-divider"></div>
    <p class="lead-text">CYBEORCH LABS works across multiple areas of modern digital execution, combining engineering, security, innovation, and talent development into one connected ecosystem.</p>
    <span class="section-label" style="margin-top: 2mm;">We Build &amp; Support</span>
    <ul class="feature-list capability-grid">
      <li>Real-world software development projects</li>
      <li>Full stack web and mobile applications</li>
      <li>Cybersecurity and secure deployment solutions</li>
      <li>Blockchain and Web3-oriented systems</li>
      <li>UI/UX and digital product prototype development</li>
      <li>AI and automation-based solutions</li>
      <li>Startup technology support and MVP development</li>
      <li>Internship and industrial software development programs</li>
      <li>Freelance project collaboration models</li>
      <li>Skill development bootcamps</li>
      <li>Research, testing, deployment, and implementation activities</li>
    </ul>
    <p class="closing-line">Our work is designed to create value for businesses, startups, learners, developers, and innovation-driven teams who want practical, execution-focused technology support.</p>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">16</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 17 â€” INTERNSHIP & TALENT DEVELOPMENT
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-17">
  <div class="page-inner">
    <div class="layout-split layout-split--center">
      <div class="split-content">
        <span class="section-label">Talent Development</span>
        <h2 class="page-title">Internship &amp; Talent Development</h2>
        <div class="gold-divider"></div>
        <p class="body-text">CYBEORCH LABS provides structured opportunities for trainees, graduates, and aspiring developers to grow through live project exposure and real execution workflows. Our internship and talent development model is designed to create professionals who understand not only technology, but also delivery discipline, collaboration, documentation, and product ownership.</p>
        <div class="process-flow">
          <div class="process-step"><span>Learn</span></div>
          <span class="process-arrow">â†’</span>
          <div class="process-step"><span>Build</span></div>
          <span class="process-arrow">â†’</span>
          <div class="process-step"><span>Collaborate</span></div>
          <span class="process-arrow">â†’</span>
          <div class="process-step"><span>Deploy</span></div>
          <span class="process-arrow">â†’</span>
          <div class="process-step"><span>Grow</span></div>
        </div>
        <span class="section-label" style="margin-top: 2mm;">Key Focus Areas</span>
        <ul class="feature-list feature-list--compact">
          <li>Live client project exposure</li>
          <li>Team collaboration and workflow understanding</li>
          <li>Software deployment practices</li>
          <li>Version control and documentation discipline</li>
          <li>Problem-solving with practical context</li>
          <li>Product development thinking</li>
          <li>Industry-level project execution</li>
        </ul>
        <p class="closing-line">This approach helps participants gain practical confidence, build stronger portfolios, and become better prepared for startup, enterprise, freelance, and product engineering environments.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/internship.jpg" alt="Mentoring and team learning" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">17</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 18 â€” FREELANCE & PROJECT COLLABORATION
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-18">
  <div class="page-inner">
    <div class="layout-split layout-split--center layout-split--reverse">
      <div class="split-content">
        <span class="section-label">Collaboration</span>
        <h2 class="page-title">Freelance &amp; Project Collaboration</h2>
        <div class="gold-divider"></div>
        <p class="body-text">CYBEORCH LABS actively collaborates with freelancers, developers, designers, cybersecurity professionals, and project contributors on both short-term and long-term initiatives. We believe strong execution often comes from building flexible teams that combine talent, ownership, and technical alignment.</p>
        <p class="body-text">Our collaboration model supports contributors who want to work on client projects, internal products, research initiatives, deployment tasks, and startup-focused systems while gaining practical exposure to professional execution environments.</p>
        <span class="section-label" style="margin-top: 3mm;">Collaboration Areas</span>
        <ul class="feature-list feature-list--compact">
          <li>Client-based development tasks</li>
          <li>Internal product development</li>
          <li>Startup support systems</li>
          <li>Research and deployment projects</li>
          <li>Remote and hybrid collaboration models</li>
        </ul>
        <div class="quote-block quote-block--light">
          <p>"Strong execution comes from flexible teams with aligned ownership."</p>
        </div>
        <p class="closing-line">For high-performing contributors, collaboration can also open doors to deeper engagement opportunities within the CYBEORCH ecosystem.</p>
      </div>
      <div class="split-image split-image--tall">
        <img src="<?= $brochureBase ?>/images/freelance.jpg" alt="Remote collaboration and distributed teams" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">18</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 19 â€” WHY CHOOSE CYBEORCH
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-19">
  <div class="page-bg page-bg--half-right page-bg--light-overlay" style="background-image: url('<?= $brochureBase ?>/images/team-collab.jpg');"></div>
  <div class="page-inner">
    <span class="section-label">Why CYBEORCH</span>
    <h2 class="page-title">Why Choose CYBEORCH</h2>
    <div class="gold-divider"></div>
    <p class="lead-text">Choosing CYBEORCH means choosing a partner that understands both technology execution and real-world delivery challenges. We are built for businesses, startups, and learners who want practical outcomes â€” not just presentations or theory.</p>
    <span class="section-label" style="margin-top: 2mm;">Why Organizations and Professionals Work With Us</span>
    <ul class="feature-list feature-list--checks benefits-grid">
      <li>Practical industry exposure</li>
      <li>Live development environment</li>
      <li>Project-based learning and execution model</li>
      <li>Startup and innovation-driven culture</li>
      <li>Technology + skill development integration</li>
      <li>Growth and collaboration opportunities</li>
      <li>Focus on execution, deployment, and scalability</li>
      <li>Enterprise-ready mindset</li>
      <li>Secure SDLC approach</li>
      <li>Startup-friendly working model</li>
      <li>Support-oriented execution culture</li>
    </ul>
    <p class="closing-line">At our core, we believe that great technology is built when people, process, security, and execution work together with clarity and commitment.</p>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">19</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 20 â€” FOUNDER
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-20">
  <div class="page-inner">
    <span class="section-label">Leadership</span>
    <h2 class="page-title">About the Founder</h2>
    <div class="gold-divider"></div>
    <div class="founder-layout">
      <div>
        <h3 style="font-family: var(--font-display); font-size: 20pt; color: var(--text-dark); margin-bottom: 1mm;">Abhijeet Patil</h3>
        <p style="font-size: 9pt; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--gold); margin-bottom: 5mm;">Founder &amp; CEO</p>
        <p class="body-text">Abhijeet Patil is the Founder &amp; CEO of CYBEORCH LABS and is focused on building a practical technology ecosystem that connects cybersecurity, product engineering, innovation, and industry-ready talent development.</p>
        <p class="body-text">His vision behind CYBEORCH is to create an environment where individuals and organizations can move beyond theoretical learning and work directly on real software systems, secure technology solutions, product development workflows, and scalable digital execution.</p>
        <p class="body-text">With a strong interest in cybersecurity, product thinking, live project execution, and technology-driven growth, he continues to shape CYBEORCH as a platform for innovation, collaboration, and practical impact.</p>
        <div class="quote-block quote-block--light" style="margin-top: 5mm;">
          <p>"Creating a practical technology ecosystem built on execution."</p>
        </div>
      </div>
      <div class="founder-photo-wrap">
        <img src="<?= $brochureBase ?>/images/founder.jpg" alt="Abhijeet Patil — Founder and CEO" class="founder-photo" loading="lazy" decoding="async">
      </div>
    </div>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">20</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 21 â€” TEAM
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-21">
  <div class="page-inner">
    <span class="section-label">Our People</span>
    <h2 class="page-title">Our Team</h2>
    <div class="gold-divider"></div>
    <div class="team-grid">
      <?php foreach (brochureTeamMembersData() as $brochureTeamMember): ?>
      <div class="team-card">
        <?php renderBrochureTeamAvatar($brochureBase, $brochureTeamMember); ?>
        <div>
          <h4><?= htmlspecialchars((string) $brochureTeamMember['name'], ENT_QUOTES, 'UTF-8') ?></h4>
          <p class="role"><?= htmlspecialchars((string) $brochureTeamMember['role'], ENT_QUOTES, 'UTF-8') ?></p>
          <p><?= htmlspecialchars((string) $brochureTeamMember['bio'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="closing-line" style="margin-top: 5mm;">Together, the CYBEORCH team represents a blend of engineering, design, infrastructure, security, and product-focused execution, enabling us to deliver solutions that are practical, reliable, and growth-ready.</p>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">21</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 22 â€” RECOGNITION & TRUST
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page" id="page-22">
  <div class="page-texture"></div>
  <div class="page-inner">
    <span class="section-label">Credibility</span>
    <h2 class="page-title">Recognition &amp; Trust</h2>
    <div class="gold-divider"></div>
    <div class="award-badge">
      <div class="year">2025</div>
      <div class="title">Emerging Tech Innovation</div>
      <div class="desc">Recognized for practical cybersecurity training and live project delivery models.</div>
    </div>
    <p class="body-text">At CYBEORCH LABS, trust is built through execution, consistency, and practical value creation. Our work is rooted in helping businesses, startups, and learners move from ideas to working outcomes through secure engineering, collaborative development, and solution-focused thinking.</p>
    <span class="section-label" style="margin-top: 3mm;">We aim to create long-term value by</span>
    <ul class="feature-list feature-list--compact">
      <li>Building practical digital systems</li>
      <li>Supporting future-ready talent</li>
      <li>Encouraging innovation and experimentation</li>
      <li>Focusing on security, usability, and scalability</li>
      <li>Delivering work that is aligned with real business and product needs</li>
    </ul>
    <div class="trust-strip">
      <div class="trust-item"><span>Practical Execution</span></div>
      <div class="trust-item"><span>Secure Delivery</span></div>
      <div class="trust-item"><span>Scalable Thinking</span></div>
      <div class="trust-item"><span>Innovation-Driven Culture</span></div>
    </div>
    <p class="closing-line" style="margin-top: 6mm;">For us, recognition is not just about awards â€” it is about the confidence that clients, contributors, and learners place in the CYBEORCH ecosystem.</p>
    <footer class="page-footer">
      <span class="page-footer-brand"><?= brandMark() ?></span>
      <span class="page-number">22</span>
    </footer>
  </div>
</section>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PAGE 23 â€” CONTACT PAGE
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section class="brochure-page page-contact" id="page-23">
  <div class="page-bg page-bg--dark-overlay" style="background-image: url('<?= $brochureBase ?>/images/contact-bg.jpg');"></div>
  <div class="page-inner page-inner--dark">
    <img src="<?= htmlspecialchars($brochureLogoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="CYBEORCH LABS" class="contact-logo" loading="lazy" decoding="async">
    <h2 class="contact-title">Connect With CYBEORCH</h2>
    <p class="contact-sub"><?= brandMark() ?><br>Real-World Technology Innovation, Cybersecurity, Product Engineering &amp; Digital Transformation</p>
    <div class="contact-grid">
      <div class="contact-item">
        <div class="contact-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" role="img"><rect x="3" y="5" width="18" height="14" rx="1.5"></rect><path d="M3 7l9 6 9-6"></path></svg>
        </div>
        <div>
          <strong>Email</strong>
          <span>info@cybeorch.com</span>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" role="img"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18"></path><path d="M12 3c2.8 3.2 4.3 6.6 4.5 9 0 2.4-1.5 5.8-4.5 9"></path><path d="M12 3c-2.8 3.2-4.3 6.6-4.5 9 0 2.4 1.5 5.8 4.5 9"></path></svg>
        </div>
        <div>
          <strong>Website</strong>
          <span>www.cybeorch.com</span>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" role="img"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3.5 2"></path></svg>
        </div>
        <div>
          <strong>Office Hours</strong>
          <span>Mon &ndash; Sat | 10:00 AM &ndash; 7:00 PM IST</span>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon" aria-hidden="true">
          <svg class="icon-fill" viewBox="0 0 24 24" role="img"><path d="M5.5 4.5 10 11.5 5 19.5h2.8l3.2-4.6 3.2 4.6H17l-5-8 4.5-7H13.7l-3 4.3-3-4.3H5.5Z"></path></svg>
        </div>
        <div>
          <strong>X / Twitter</strong>
          <span>@cybeorch</span>
        </div>
      </div>
    </div>
    <p class="contact-cta">Let's Build Something Meaningful</p>
    <p class="contact-closing">Whether you are a startup looking to launch, a business planning digital transformation, or a learner seeking practical technology exposure, CYBEORCH LABS is ready to collaborate, build, secure, and scale with you.</p>
    <p class="contact-tagline">Build. Secure. Scale.</p>
    <footer class="page-footer page-footer--dark page-footer--no-border">
      <span class="page-footer-brand"><?= brandMark() ?> — Company Profile 2026</span>
      <span class="page-number">23</span>
    </footer>
  </div>
</section>

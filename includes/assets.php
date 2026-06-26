<?php
declare(strict_types=1);

require_once __DIR__ . '/responsive.php';
require_once __DIR__ . '/portal-styles.php';
require_once __DIR__ . '/public-seo.php';

/**
 * Site-wide icons (Font Awesome) — local files with CDN fallback.
 */
function fontAwesomeCssUrl(): string
{
    $localFile = dirname(__DIR__) . '/assets/vendor/fontawesome/css/all.min.css';
    if (is_file($localFile)) {
        return url('assets/vendor/fontawesome/css/all.min.css');
    }
    return 'https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css';
}

function renderIconStyles(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $faCss = fontAwesomeCssUrl();
    $isLocal = str_contains($faCss, 'assets/vendor/fontawesome');
    if (!$isLocal) {
        echo '<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>' . "\n";
    }
    echo '<link rel="stylesheet" href="' . htmlspecialchars($faCss, ENT_QUOTES, 'UTF-8') . '"' . ($isLocal ? '' : ' crossorigin="anonymous" referrerpolicy="no-referrer"') . '>' . "\n";

    echo '<style id="cybeorch-icons">'
        . ':root{--icon-muted:var(--cyber-muted,#7a8fa6);--icon-accent:var(--cyber-accent,#00d4ff);}'
        . '.webinar-meta i,.webinar-meta .fa,.bootcamp-header i,.feature-list i{color:var(--icon-accent);}'
        . '.webinar-meta i,.webinar-meta .fa{min-width:1em;text-align:center;}'
        . '.sidebar-link i,.about-card i,.career-card>i,.icon-wrap i{color:var(--icon-accent);}'
        . '.navbar-toggler-icon-custom i{font-size:1.25rem;color:var(--icon-accent);}'
        . '</style>' . "\n";
}

function renderSiteFavicon(): void
{
    static $rendered = false;
    if ($rendered) {
        return;
    }
    $rendered = true;

    $root = dirname(__DIR__);
    $logoFile = $root . '/assets/images/logo.jpeg';
    $v = is_file($logoFile) ? (string) filemtime($logoFile) : (string) time();

    if (is_file($logoFile)) {
        $iconHref = absoluteUrl('assets/images/logo.jpeg') . '?v=' . $v;
        $iconType = 'image/jpeg';
    } elseif (is_file($root . '/favicon.png')) {
        $iconHref = absoluteUrl('favicon.png') . '?v=' . $v;
        $iconType = 'image/png';
    } else {
        $iconHref = absoluteUrl('favicon.php') . '?v=' . $v;
        $iconType = 'image/png';
    }

    $href = htmlspecialchars($iconHref, ENT_QUOTES, 'UTF-8');
    echo '<link rel="icon" type="' . $iconType . '" sizes="32x32" href="' . $href . '">' . "\n";
    echo '<link rel="shortcut icon" type="' . $iconType . '" href="' . $href . '">' . "\n";

    if (is_file($logoFile)) {
        echo '<link rel="apple-touch-icon" href="' . htmlspecialchars(absoluteUrl('assets/images/logo.jpeg') . '?v=' . $v, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    } elseif (is_file($root . '/favicon.ico')) {
        echo '<link rel="icon" href="' . htmlspecialchars(absoluteUrl('favicon.ico') . '?v=' . $v, ENT_QUOTES, 'UTF-8') . '" type="image/x-icon">' . "\n";
    }
}

function renderSiteFonts(): void
{
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">' . "\n";
}

function renderBootstrapCss(): void
{
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">' . "\n";
}

/** Fonts + Bootstrap + Font Awesome + favicon + navbar + responsive (all public pages). */
function renderPublicHeadAssets(): void
{
    renderSiteFavicon();
    renderSiteFonts();
    renderBootstrapCss();
    renderIconStyles();
    renderPublicNavbarStyles();
    if (function_exists('renderGlobalDividerStyles')) {
        require_once __DIR__ . '/heading-divider.php';
        renderGlobalDividerStyles();
    }
    if (!function_exists('renderChatbotWidgetHeadStyles')) {
        require_once __DIR__ . '/chatbot-widget.php';
    }
    renderChatbotWidgetHeadStyles();
}

/** Auth pages only — avoids global responsive CSS breaking forms. */
function renderAuthPageStyles(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    renderBrandStyles();
    if (function_exists('renderGlobalDividerStyles')) {
        require_once __DIR__ . '/heading-divider.php';
        renderGlobalDividerStyles();
    }
    echo '<style id="cybeorch-auth">'
        . 'html{overflow-x:clip;-webkit-text-size-adjust:100%;}'
        . 'body.auth-page{margin:0;overflow-x:clip;max-width:100vw;}'
        . 'body.auth-page .mb-3{margin-bottom:1rem!important;}'
        . 'body.auth-page .form-control,body.auth-page .form-select{font-size:16px!important;}'
        . 'body.auth-page .auth-subtitle{color:var(--cyber-muted,#7a8fa6)!important;}'
        . 'body.auth-page .input-group{display:flex;width:100%;}'
        . 'body.auth-page .input-group .form-control{flex:1 1 auto;min-width:0;width:1%;}'
        . '@media(max-width:767.98px){body.auth-page .auth-card{width:100%;max-width:100%;}body.auth-page .btn-primary-cyber,body.auth-page .btn-outline-cyber{width:100%;min-height:44px;}}'
        . '</style>' . "\n";
}

/**
 * Auth, checkout, wallet — fonts, Bootstrap, icons (no navbar).
 */
/**
 * Auth, checkout, wallet — fonts, Bootstrap, icons (no navbar).
 *
 * @param bool $preventIndex When true (default), emits noindex for private/auth flows.
 */
function renderAuthPageHead(bool $preventIndex = true): void
{
    if ($preventIndex && function_exists('renderRobotsNoIndexMeta')) {
        renderRobotsNoIndexMeta();
    }
    renderSiteFavicon();
    renderSiteFonts();
    renderBootstrapCss();
    renderIconStyles();
    renderAuthPageStyles();
    renderSiteResponsiveStyles();
    if (!function_exists('renderChatbotWidgetHeadStyles')) {
        require_once __DIR__ . '/chatbot-widget.php';
    }
    renderChatbotWidgetHeadStyles(chatbotWidgetForceShow());
}

/** User Registration & Trainee dashboard / wallet — portal layout only (no public-site responsive CSS). */
function renderPortalPageHead(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    renderSiteFavicon();
    renderSiteFonts();
    renderBootstrapCss();
    renderIconStyles();
    renderBrandStyles();
    renderPortalStyles();
    if (function_exists('renderGlobalDividerStyles')) {
        require_once __DIR__ . '/heading-divider.php';
        renderGlobalDividerStyles();
    }
    if (function_exists('renderPortalResponsiveStyles')) {
        renderPortalResponsiveStyles();
    }
    echo '<style id="cybeorch-portal-forms">'
        . 'body.portal-page .form-control,body.portal-page .form-select{font-size:16px!important;}'
        . 'body.portal-page .input-group{display:flex;width:100%;}'
        . 'body.portal-page .input-group .form-control{flex:1 1 auto;min-width:0;}'
        . '.profile-card{background:rgba(10,18,35,0.96);border:1px solid rgba(0,212,255,0.13);border-radius:22px;padding:1.75rem;box-shadow:0 28px 80px rgba(0,0,0,.22);max-width:1000px;margin:0 auto;}'
        . '.profile-card-row{display:grid;grid-template-columns:120px minmax(0,1fr);gap:1.6rem;align-items:center;}'
        . '.profile-avatar-preview{width:120px;height:120px;border-radius:24px;background:linear-gradient(135deg,rgba(0,212,255,.15),rgba(0,255,136,.1));display:flex;align-items:center;justify-content:center;overflow:hidden;box-shadow:inset 0 0 0 1px rgba(255,255,255,.05);}'
        . '.profile-avatar-preview img{width:100%;height:100%;object-fit:cover;display:block;}'
        . '.profile-avatar-preview span{font-size:3rem;font-weight:800;color:#ffffff;}'
        . '.profile-card-info h2{margin:0 0 .4rem;color:#ffffff;font-size:1.8rem;letter-spacing:.02em;}'
        . '.profile-caption{margin:.25rem 0 1rem;color:var(--cyber-muted);font-size:.96rem;line-height:1.6;}'
        . '.profile-upload-form{display:grid;gap:.85rem;max-width:100%;}'
        . '.profile-upload-form .form-label{font-size:.95rem;font-weight:600;color:#d8e8ff;}'
        . '.profile-upload-form .form-control{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.12);color:#f5faff;}'
. '.profile-upload-form .form-control:focus{border-color:var(--cyber-accent);box-shadow:0 0 0 0.2rem rgba(0,212,255,.18);}'
        . '.btn-submit{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:.8rem 1.2rem;border:none;border-radius:10px;background:linear-gradient(135deg,var(--cyber-accent),var(--cyber-green));color:#050b18;font-weight:700;cursor:pointer;transition:transform .15s ease,box-shadow .15s ease;}'
        . '.btn-submit:hover{transform:translateY(-1px);box-shadow:0 16px 30px rgba(0,212,255,.18);}'
        . '.btn-upload-photo{background:linear-gradient(135deg,var(--cyber-accent),var(--cyber-green));color:#050b18;}'
        . '.btn-upload-photo:hover{background:linear-gradient(135deg,rgba(0,212,255,.95),rgba(0,255,136,.95));}'
        . '.btn-remove-photo{background:rgba(255,76,96,0.14);color:#ffb7c6;border:1px solid rgba(255,76,96,0.3);}'
        . '.btn-remove-photo:hover{background:rgba(255,76,96,0.24);color:#ffffff;}'
        . '.photo-action-row{display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;margin-top:.85rem;}'
        . '.profile-upload-form{display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;flex:1 1 auto;min-width:0;}'
        . '.profile-upload-form .form-control.file-input-inline{flex:1 1 320px;min-width:0;max-width:100%;border-radius:12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:#f7fbff;padding:.75rem .9rem;}'
        . '.profile-upload-form .form-control.file-input-inline::-webkit-file-upload-button{background:rgba(255,255,255,.1);border:none;padding:.65rem 1rem;border-radius:10px;color:#ffffff;cursor:pointer;}'
        . '.profile-upload-form .form-control.file-input-inline::-moz-file-upload-button{background:rgba(255,255,255,.1);border:none;padding:.65rem 1rem;border-radius:10px;color:#ffffff;cursor:pointer;}'
        . '.profile-upload-form .form-control.file-input-inline:hover{background:rgba(255,255,255,.08);}'
        . '.profile-remove-form{display:flex;align-items:center;}'
        . '.btn-upload-photo,.btn-remove-photo{min-width:160px;white-space:nowrap;}'
        . '.profile-details-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.25rem;}'
        . '@media(max-width:767.98px){'
        . '.photo-action-row{flex-direction:column;align-items:stretch;}'
        . '.profile-upload-form{flex-direction:column;align-items:stretch;}'
        . '.profile-upload-form .form-control.file-input-inline{flex:1 1 auto;}'
        . '.btn-upload-photo,.btn-remove-photo{width:100%;min-width:0;}'
        . '.profile-remove-form{width:100%;}'
        . '}'
        . '.profile-details-grid .detail-label{font-size:.82rem;color:var(--cyber-muted);margin-bottom:.35rem;text-transform:uppercase;letter-spacing:.05em;}'
        . '.profile-details-grid p{margin:0;color:#edf4ff;line-height:1.6;}'
        . '@media(max-width:767.98px){'
        . '.profile-card{padding:1.25rem;}'
        . '.profile-card-row{grid-template-columns:1fr;gap:1.25rem;}'
        . '.profile-avatar-preview{width:100%;height:180px;border-radius:18px;}'
        . '.profile-details-grid{grid-template-columns:1fr;}'
        . '.btn-submit{width:100%;}'
        . '}'
        . '</style>' . "\n";
    renderFormSelectStyles();
    if (!function_exists('renderChatbotWidgetHeadStyles')) {
        require_once __DIR__ . '/chatbot-widget.php';
    }
    renderChatbotWidgetHeadStyles(chatbotWidgetForceShow());
}

/** Admin panel head — same as auth plus admin layout CSS. */
function renderAdminPageHead(): void
{
    renderAuthPageHead();
    if (function_exists('renderAdminStyles')) {
        renderAdminStyles();
    }
}

/** Bootstrap JS (navbar collapse, modals) + global chatbot widget. Safe to call multiple times. */
function renderSiteScripts(bool $withNavbarScript = false): void
{
    static $bootstrapDone = false;
    if (!$bootstrapDone) {
        $bootstrapDone = true;
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>' . "\n";
    }
    if ($withNavbarScript) {
        renderPublicNavbarScript();
    }
    if (!function_exists('renderChatbotWidgetAssets')) {
        require_once __DIR__ . '/chatbot-widget.php';
    }
    renderChatbotWidgetAssets();
}

/** Standard public page footer scripts. */
function renderPublicPageEnd(bool $withNavbarScript = true): void
{
    if ($withNavbarScript) {
        renderPublicNavbarScript();
    }
    renderSiteScripts(false);
    echo '</body></html>';
}

/**
 * Use in &lt;head&gt; after &lt;title&gt; on public marketing pages.
 * Includes mobile / tablet / laptop / iPhone responsive CSS.
 */
function renderPublicPageHead(): void
{
    renderPublicHeadAssets();
    if (!function_exists('renderPublicFooterStyles')) {
        require_once __DIR__ . '/public-footer.php';
    }
    renderPublicFooterStyles();
}

/** Shared navbar styles — hover dropdowns, layout, active states */
function renderPublicNavbarStyles(): void
{
    renderIconStyles();
    echo '<style id="cybeorch-public-nav-css">'
        . ':root{--cyber-dark:#050b18;--cyber-accent:#00d4ff;--cyber-green:#00ff88;--cyber-text:#e0e8f0;--cyber-muted:#7a8fa6;--cyber-border:rgba(0,212,255,0.2);--site-header-h:64px;--navbar-logo-w:160px;--navbar-logo-h:42px;}'
        . '.site-header-sticky{position:fixed;top:0;left:0;right:0;width:100%;z-index:1050;margin:0!important;padding:0!important;}'
        . '.site-header-sticky .cybeorch-db-alert{margin:0!important;padding:.5rem 0!important;}'
        . '.site-header-spacer{display:block;width:100%;height:var(--site-header-h);flex-shrink:0;pointer-events:none;}'
        . '.navbar{background:rgba(5,11,24,0.97)!important;backdrop-filter:blur(20px);border-bottom:1px solid var(--cyber-border);padding:.5rem 0!important;margin:0!important;min-height:var(--site-header-h);}'
        . '.navbar .container{display:flex;flex-wrap:wrap;align-items:center;padding-top:0!important;margin-top:0!important;}'
        . '.navbar-brand{padding:0;margin-right:1rem;display:flex;align-items:center;flex:0 0 auto;min-width:var(--navbar-logo-w);}'
        . '.navbar-logo-img{display:block;width:var(--navbar-logo-w);height:var(--navbar-logo-h);max-width:var(--navbar-logo-w);object-fit:contain;filter:drop-shadow(0 4px 12px rgba(0,0,0,.25));}'
        . '.navbar-toggler{flex:0 0 auto;margin-left:auto;}'
        . '.navbar-toggler:focus{box-shadow:0 0 0 2px rgba(0,212,255,0.35);}'
        . '.navbar-toggler-icon-custom{color:var(--cyber-accent);font-size:1.25rem;}'
        . '.nav-link{color:var(--cyber-text)!important;font-size:.875rem;font-weight:500;padding:.55rem .7rem!important;white-space:nowrap;border-radius:4px;}'
        . '.nav-link:hover,.nav-link:focus,.nav-link.active{color:var(--cyber-accent)!important;}'
        . '.dropdown-menu{background:rgba(10,22,40,0.98)!important;border:1px solid var(--cyber-border);border-radius:8px;padding:.5rem 0;min-width:200px;box-shadow:0 12px 40px rgba(0,0,0,.45);}'
        . '.dropdown-item{color:var(--cyber-text)!important;padding:.55rem 1.1rem;font-size:.9rem;}'
        . '.dropdown-item:hover,.dropdown-item:focus{background:rgba(0,212,255,0.12)!important;color:var(--cyber-accent)!important;}'
        . '.dropdown-item.active{background:rgba(0,212,255,0.15)!important;color:var(--cyber-accent)!important;font-weight:600;}'
        . '.btn-nav-login{display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--cyber-accent);color:var(--cyber-accent)!important;border-radius:4px;padding:.45rem 1rem!important;font-weight:500;white-space:nowrap;}'
        . '.btn-nav-login:hover{background:var(--cyber-accent);color:var(--cyber-dark)!important;}'
        . '.btn-nav-register{display:inline-flex;align-items:center;justify-content:center;background:var(--cyber-accent);color:var(--cyber-dark)!important;border-radius:4px;padding:.45rem 1rem!important;font-weight:600;white-space:nowrap;}'
        . '.btn-nav-register:hover{background:var(--cyber-green);}'
        . '.nav-profile-dropdown{flex:0 0 auto;margin-left:.35rem;position:relative;}'
        . '.nav-profile-btn{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;padding:0;border:1px solid rgba(255,255,255,.13);border-radius:50%;background:rgba(10,20,40,0.94);color:var(--cyber-accent);cursor:pointer;transition:transform .2s ease,box-shadow .2s ease;box-shadow:0 10px 24px rgba(0,0,0,.22);}'
        . '.nav-profile-btn:hover,.nav-profile-btn:focus{transform:translateY(-1px);box-shadow:0 14px 34px rgba(0,0,0,.28);outline:none;}'
        . '.nav-profile-btn::after{display:none;}'
        . '.nav-profile-avatar{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-family:Rajdhani,sans-serif;font-weight:700;font-size:1rem;color:#ffffff;border-radius:50%;overflow:hidden;background:linear-gradient(135deg,var(--cyber-accent),var(--cyber-green));box-shadow:inset 0 -2px 0 rgba(0,0,0,.2);}'
        . '.nav-profile-avatar img{width:100%;height:100%;object-fit:cover;display:block;}'
        . '.nav-profile-dropdown .dropdown-menu{background:rgba(5,11,28,0.98)!important;border:1px solid rgba(0,212,255,0.16);border-radius:16px;padding:.45rem 0;min-width:240px;box-shadow:0 24px 60px rgba(0,0,0,.35);backdrop-filter:blur(18px);}'
        . '.nav-profile-dropdown .dropdown-header{display:flex;flex-direction:column;gap:.15rem;padding:.85rem 1rem .65rem 1rem;color:var(--cyber-text);font-size:.9rem;line-height:1.2;}'
        . '.nav-profile-dropdown .dropdown-header .dropdown-name{font-weight:700;color:#ffffff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}'
        . '.nav-profile-dropdown .dropdown-header .dropdown-subtitle{font-size:.78rem;color:var(--cyber-muted);}'
        . '.nav-profile-dropdown .dropdown-item{color:var(--cyber-text)!important;padding:.75rem 1rem;font-size:.92rem;transition:background .15s ease,color .15s ease;}'
        . '.nav-profile-dropdown .dropdown-item i{width:1.25rem;text-align:center;}'
        . '.nav-profile-dropdown .dropdown-item:hover,.nav-profile-dropdown .dropdown-item:focus{color:var(--cyber-accent)!important;background:rgba(0,212,255,0.1)!important;}'
        . '.nav-profile-dropdown .dropdown-divider{border-top:1px solid rgba(255,255,255,0.08);margin:.35rem 0;}'
        . '@media(min-width:992px){'
        . '.navbar .container{flex-wrap:nowrap!important;}'
        . '.navbar-toggler{display:none!important;}'
        . '.navbar-collapse{display:flex!important;flex-basis:auto!important;flex-grow:1;align-items:center;justify-content:flex-end;visibility:visible!important;height:auto!important;}'
        . '.navbar-nav{flex-direction:row;flex-wrap:nowrap!important;align-items:center;flex-shrink:1;min-width:0;}'
        . '.navbar-nav .nav-item{flex-shrink:0;}'
        . '.navbar .d-flex.align-items-center.gap-2{flex-direction:row!important;width:auto!important;flex-shrink:0;padding:0!important;}'
        . '.navbar .nav-item.dropdown{position:relative;}'
        . '.navbar .dropdown-menu{display:block!important;position:absolute!important;top:100%;left:0;opacity:0;visibility:hidden;pointer-events:none;margin-top:0;border:none;transition:none!important;transform:none!important;}'
        . '.navbar .dropdown-menu::before{content:"";position:absolute;top:-8px;left:0;right:0;height:8px;}'
        . '.navbar .dropdown:hover>.dropdown-menu,.navbar .dropdown-menu.show{opacity:1;visibility:visible;pointer-events:auto;}'
        . '.navbar .dropdown:hover>.nav-link.dropdown-toggle{color:var(--cyber-accent)!important;}'
        . '.nav-profile-dropdown .dropdown-menu{right:0;left:auto;}'
        . '.nav-profile-dropdown .dropdown-menu{margin-top:.5rem;}'
        . '}'
        . '@media(min-width:992px) and (max-width:1199.98px){'
        . '.nav-link{padding:.5rem .55rem!important;font-size:.8125rem;}'
        . '.btn-nav-login,.btn-nav-register{padding:.4rem .75rem!important;font-size:.8125rem;}'
        . '}'
        . '@media(max-width:991.98px){'
        . '.navbar .container{flex-wrap:wrap;}'
        . '.navbar-brand{order:0;}'
        . '.navbar-toggler{order:1;}'
        . '.navbar-collapse{order:3;flex-basis:100%;}'
        . '.navbar-collapse:not(.show){display:none;}'
        . '.navbar-collapse.show{display:block;}'
        . '.navbar-collapse{padding-bottom:max(.5rem,env(safe-area-inset-bottom));background:rgba(5,11,24,.98);border-top:1px solid var(--cyber-border);margin-top:.5rem;padding-top:.75rem;border-radius:0 0 12px 12px;max-height:calc(100dvh - var(--site-header-h,64px) - .5rem);overflow-y:auto;-webkit-overflow-scrolling:touch;}'
        . '.navbar .navbar-nav{text-align:center;width:100%;}'
        . '.navbar .nav-link{white-space:normal;padding:.65rem 1rem!important;}'
        . '.navbar .dropdown-menu{position:static!important;float:none;width:100%;margin-bottom:.5rem;opacity:1!important;visibility:visible!important;transform:none!important;pointer-events:auto!important;box-shadow:none!important;background:transparent!important;border:none!important;}'
        . '.navbar .d-flex.align-items-center.gap-2{width:100%;flex-direction:column!important;align-items:stretch!important;padding:0 1rem .25rem;}'
        . '.nav-profile-dropdown{width:100%;margin-left:0!important;display:flex;justify-content:center;}'
        . '.navbar .btn-nav-login,.navbar .btn-nav-register{width:100%;text-align:center;}'
        . '.navbar-logo-img{width:140px;height:36px;max-width:140px;}'
        . ':root{--navbar-logo-w:140px;--navbar-logo-h:36px;}'
        . '}'
        . '</style>' . "\n";
    renderSiteResponsiveStyles();
}

/** CYBEORCH + LABS = accent cyan; STUDIO / CONSULTING / ACADEMY = division gold */
function brandMark(bool $withLab = true): string
{
    $lab = $withLab ? ' <span class="brand-labs">LABS</span>' : '';
    return '<span class="brand-cybeorch">CYBEORCH</span>' . $lab;
}

/** Shared CYBEORCH brand accent CSS — gradient text only, no glow / background highlight */
function brandAccentCssRules(): string
{
    $cyanText = 'display:inline;background:linear-gradient(135deg,#b8f5ff 0%,#00e5ff 35%,#00d4ff 65%,#40c4ff 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;color:#00e5ff!important;filter:none!important;box-shadow:none!important;';
    $goldText = 'display:inline;background:linear-gradient(135deg,#ffe082 0%,#ffd166 35%,#f7c64b 70%,#ffc93c 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;color:#ffd166!important;filter:none!important;box-shadow:none!important;';

    return '.brand-mark,.footer-logo,.auth-logo,.sidebar-logo-text,.checkout-logo,.wcs-modal__brand-mark{font-family:Rajdhani,sans-serif;font-weight:700;letter-spacing:1px;}'
        . '.brand-cybeorch,.brand-lab{' . $cyanText . '}'
        . '.brand-labs{' . $cyanText . '}'
        . '#services-list .brand-labs,#services-list .brand-lab{' . $goldText . '}'
        . '.brand-studio,.brand-consult,.brand-academy{color:#ffd166!important;filter:none!important;box-shadow:none!important;}'
        . '.auth-logo .logo-white{color:#ffffff!important;background:none!important;-webkit-text-fill-color:#ffffff!important;filter:none!important;}'
        . '.brand-eva{color:#00ff88!important;font-weight:600;background:none!important;-webkit-text-fill-color:#00ff88!important;filter:none!important;}'
        . '.brand-yellow,.solution-title{color:#ffd166!important;}'
        . '.solution-card h3{color:#ffd166!important;}'
        . '.section-subtitle--white .brand-cybeorch,.section-subtitle--white .brand-labs,.section-subtitle--white .brand-lab,.section-subtitle--white .brand-studio,.section-subtitle--white .brand-consult{color:#ffffff!important;background:none!important;background-clip:unset!important;-webkit-background-clip:unset!important;-webkit-text-fill-color:#ffffff!important;filter:none!important;box-shadow:none!important;}';
}

function renderBrandStyles(): void
{
    echo '<style id="cybeorch-brand">' . brandAccentCssRules() . '</style>' . "\n";
}

/** Minimal navbar JS — one-time header height sync, mobile menu close only. */
function renderPublicNavbarScript(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    echo '<script id="cybeorch-public-nav">'
        . 'document.addEventListener("DOMContentLoaded",function(){'
        . 'var syncedH=0;'
        . 'function syncHeaderOnce(){'
        . 'var sticky=document.querySelector(".site-header-sticky");'
        . 'if(!sticky)return;'
        . 'var px=Math.ceil(sticky.getBoundingClientRect().height);'
        . 'if(px<1||px===syncedH)return;'
        . 'syncedH=px;'
        . 'document.documentElement.style.setProperty("--site-header-h",px+"px");'
        . 'document.querySelectorAll(".site-header-spacer").forEach(function(el){el.style.height=px+"px";});'
        . '}'
        . 'syncHeaderOnce();'
        . 'if(document.fonts&&document.fonts.ready){document.fonts.ready.then(syncHeaderOnce);}'
        . 'window.addEventListener("load",syncHeaderOnce,{once:true});'
        . 'document.querySelectorAll(".navbar .dropdown-toggle").forEach(function(el){'
        . 'el.addEventListener("click",function(e){if(window.innerWidth>=992){e.preventDefault();e.stopImmediatePropagation();}});'
        . '});'
        . 'var navCollapse=document.getElementById("navMenu");'
        . 'function closeMobileNav(){'
        . 'if(!navCollapse||window.innerWidth>=992)return;'
        . 'if(typeof bootstrap!=="undefined"&&bootstrap.Collapse){'
        . 'var inst=bootstrap.Collapse.getInstance(navCollapse);'
        . 'if(inst&&navCollapse.classList.contains("show"))inst.hide();'
        . '}else if(navCollapse.classList.contains("show")){'
        . 'navCollapse.classList.remove("show");'
        . 'document.querySelector(".navbar-toggler")?.setAttribute("aria-expanded","false");'
        . '}'
        . '}'
        . 'if(navCollapse){'
        . 'navCollapse.querySelectorAll(".nav-link:not(.dropdown-toggle),.dropdown-item,.btn-nav-login,.btn-nav-register").forEach(function(link){'
        . 'link.addEventListener("click",function(){if(window.innerWidth<992)closeMobileNav();});'
        . '});'
        . '}'
        . 'var wasMobile=window.innerWidth<992;'
        . 'window.addEventListener("resize",function(){'
        . 'var mobile=window.innerWidth<992;'
        . 'if(wasMobile&&!mobile)closeMobileNav();'
        . 'wasMobile=mobile;'
        . '},{passive:true});'
        . '});'
        . '</script>' . "\n";
}

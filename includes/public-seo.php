<?php
declare(strict_types=1);

/**
 * Shared SEO metadata for public CYBEORCH pages.
 *
 * Set before renderPublicSeoMeta() (typically in <head> after charset/viewport):
 *   $pageTitle, $metaDescription, $canonicalUrl, $ogTitle, $ogDescription, $ogImage, $metaKeywords (optional)
 */

/** Production canonical base — overridden by CYBEORCH_SITE_URL in .env when set. */
function publicSeoBaseUrl(): string
{
    if (function_exists('cybeorchPublicSiteUrl')) {
        $envUrl = cybeorchPublicSiteUrl();
        if ($envUrl !== '' && !publicSeoIsLocalHost($envUrl)) {
            return rtrim($envUrl, '/');
        }
    }

    return 'https://cybeorch.com';
}

function publicSeoIsLocalHost(string $url): bool
{
    $host = (string) parse_url($url, PHP_URL_HOST);
    $host = strtolower($host);

    return $host === 'localhost'
        || $host === '127.0.0.1'
        || str_ends_with($host, '.local')
        || str_starts_with($host, '192.168.')
        || str_starts_with($host, '10.');
}

function publicSeoDefaultTitle(): string
{
    return 'CYBEORCH | Software Development, AI Automation, Blockchain & Digital Engineering Company';
}

function publicSeoDefaultDescription(): string
{
    return 'CYBEORCH delivers enterprise software development, AI automation, blockchain platforms, robotics, IoT, and digital engineering for ambitious businesses worldwide.';
}

function publicSeoDefaultOgImage(): string
{
    $logo = 'assets/images/cybeorch-logo.png';
    $root = dirname(__DIR__);
    if (!is_file($root . '/' . $logo)) {
        $logo = 'assets/images/logo.jpeg';
    }

    return publicSeoBaseUrl() . '/' . ltrim($logo, '/');
}

function publicSeoSiteName(): string
{
    return defined('SITE_NAME') ? (string) SITE_NAME : 'CYBEORCH Labs';
}

/**
 * Build a canonical URL for a public script path.
 *
 * @param array<string, scalar|null> $query
 */
function publicSeoCanonicalPath(string $script, array $query = []): string
{
    $base = publicSeoBaseUrl();
    $script = ltrim($script, '/');

    if ($script === '' || $script === 'index.php') {
        $url = $base . '/';
    } else {
        $url = $base . '/' . $script;
    }

    $query = array_filter(
        $query,
        static fn ($value): bool => $value !== null && $value !== ''
    );

    if ($query !== []) {
        $url .= '?' . http_build_query($query);
    }

    return $url;
}

/**
 * Resolve SEO values from page-level variables with safe fallbacks.
 *
 * @return array{
 *   title: string,
 *   description: string,
 *   canonical: string,
 *   og_title: string,
 *   og_description: string,
 *   og_image: string,
 *   og_type: string,
 *   site_name: string,
 *   keywords: string
 * }
 */
function publicSeoResolve(): array
{
    $script = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));

    $pageTitle       = $GLOBALS['pageTitle'] ?? null;
    $metaDescription = $GLOBALS['metaDescription'] ?? null;
    $canonicalUrl    = $GLOBALS['canonicalUrl'] ?? null;
    $ogTitle         = $GLOBALS['ogTitle'] ?? null;
    $ogDescription   = $GLOBALS['ogDescription'] ?? null;
    $ogImage         = $GLOBALS['ogImage'] ?? null;
    $metaKeywords    = $GLOBALS['metaKeywords'] ?? null;

    $defaultTitle = publicSeoDefaultTitle();
    $defaultDescription = publicSeoDefaultDescription();

    $title = is_string($pageTitle) && trim($pageTitle) !== ''
        ? trim($pageTitle)
        : $defaultTitle;

    $description = is_string($metaDescription) && trim($metaDescription) !== ''
        ? trim($metaDescription)
        : $defaultDescription;

    if (!is_string($canonicalUrl) || trim($canonicalUrl) === '') {
        $canonicalUrl = publicSeoCanonicalPath($script);
    } else {
        $canonicalUrl = trim($canonicalUrl);
    }

    $ogTitleResolved = is_string($ogTitle) && trim($ogTitle) !== ''
        ? trim($ogTitle)
        : $title;

    $ogDescriptionResolved = is_string($ogDescription) && trim($ogDescription) !== ''
        ? trim($ogDescription)
        : $description;

    $ogImageResolved = is_string($ogImage) && trim($ogImage) !== ''
        ? trim($ogImage)
        : publicSeoDefaultOgImage();

    if ($ogImageResolved !== '' && !preg_match('#^https?://#i', $ogImageResolved)) {
        $ogImageResolved = publicSeoBaseUrl() . '/' . ltrim($ogImageResolved, '/');
    }

    $keywords = is_string($metaKeywords) ? trim($metaKeywords) : '';

    return [
        'title'          => $title,
        'description'    => $description,
        'canonical'      => $canonicalUrl,
        'og_title'       => $ogTitleResolved,
        'og_description' => $ogDescriptionResolved,
        'og_image'       => $ogImageResolved,
        'og_type'        => 'website',
        'site_name'      => publicSeoSiteName(),
        'keywords'       => $keywords,
    ];
}

/** Prevent indexing on private/auth/transaction pages. */
function renderRobotsNoIndexMeta(): void
{
    echo '<meta name="robots" content="noindex, nofollow">' . "\n";
}

/** Screen-reader-only section heading — preserves visible layout. */
function renderSeoVisuallyHiddenH2(string $text): void
{
    echo '<h2 class="visually-hidden">' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</h2>' . "\n";
}

/** Render <title>, meta description, canonical, Open Graph, and Twitter tags. */
function renderPublicSeoMeta(): void
{
    static $loaded = false;
    if (!$loaded) {
        $loaded = true;
    }

    $seo = publicSeoResolve();
    $e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

    echo '<style>.visually-hidden{position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important}</style>' . "\n";

    echo '<title>' . $e($seo['title']) . '</title>' . "\n";
    echo '<meta name="description" content="' . $e($seo['description']) . '">' . "\n";

    if ($seo['keywords'] !== '') {
        echo '<meta name="keywords" content="' . $e($seo['keywords']) . '">' . "\n";
    }

    $robotsMeta = $GLOBALS['robotsMeta'] ?? null;
    if (is_string($robotsMeta) && trim($robotsMeta) !== '') {
        echo '<meta name="robots" content="' . $e(trim($robotsMeta)) . '">' . "\n";
    }

    echo '<link rel="canonical" href="' . $e($seo['canonical']) . '">' . "\n";

    echo '<meta property="og:title" content="' . $e($seo['og_title']) . '">' . "\n";
    echo '<meta property="og:description" content="' . $e($seo['og_description']) . '">' . "\n";
    echo '<meta property="og:url" content="' . $e($seo['canonical']) . '">' . "\n";
    echo '<meta property="og:image" content="' . $e($seo['og_image']) . '">' . "\n";
    echo '<meta property="og:type" content="' . $e($seo['og_type']) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . $e($seo['site_name']) . '">' . "\n";

    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . $e($seo['og_title']) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . $e($seo['og_description']) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . $e($seo['og_image']) . '">' . "\n";

    if (!function_exists('renderPublicStructuredData')) {
        require_once __DIR__ . '/public-schema.php';
    }
    renderPublicStructuredData();
}

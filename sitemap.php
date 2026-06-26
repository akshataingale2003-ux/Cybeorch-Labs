<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/public-seo.php';
require_once __DIR__ . '/includes/public-sitemap.php';

header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: noindex', true);
echo renderPublicSitemapXml();

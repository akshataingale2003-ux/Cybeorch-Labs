<?php
declare(strict_types=1);

/**
 * Public sitemap URL registry (Pass 3).
 *
 * @return array<int, array{loc: string, changefreq: string, priority: string}>
 */
function publicSitemapEntries(): array
{
    $pages = [
        ['index.php', 'weekly', '1.0'],
        ['about.php', 'monthly', '0.8'],
        ['services.php', 'monthly', '0.9'],
        ['blockchain-web3.php', 'monthly', '0.85'],
        ['start-blockchain-project.php', 'monthly', '0.75'],
        ['corporate-services.php', 'monthly', '0.8'],
        ['contact.php', 'monthly', '0.8'],
        ['solutions.php', 'monthly', '0.8'],
        ['portfolio.php', 'monthly', '0.7'],
        ['case-studies.php', 'monthly', '0.7'],
        ['bootcamps.php', 'weekly', '0.8'],
        ['webinars.php', 'weekly', '0.8'],
        ['hands-on-projects.php', 'weekly', '0.7'],
        ['freelance-projects.php', 'weekly', '0.7'],
        ['live-projects.php', 'weekly', '0.7'],
        ['products.php', 'monthly', '0.7'],
        ['freelancer.php', 'monthly', '0.7'],
        ['careers.php', 'monthly', '0.6'],
        ['enquire-enroll.php', 'monthly', '0.7'],
        ['start-project.php', 'monthly', '0.7'],
        ['book-consulting.php', 'monthly', '0.7'],
        ['apply-freelance.php', 'monthly', '0.6'],
        ['assignment-register.php', 'monthly', '0.6'],
        ['collaborate-project.php', 'monthly', '0.6'],
        ['verify-certificate.php', 'monthly', '0.5'],
        ['secure-payment.php', 'monthly', '0.4'],
        ['company-profile.php', 'monthly', '0.6'],
        ['register-freelancer.php', 'monthly', '0.6'],
        ['supportdesk.php', 'monthly', '0.5'],
        ['faq.php', 'monthly', '0.5'],
        ['privacy.php', 'yearly', '0.3'],
        ['terms.php', 'yearly', '0.3'],
        ['refund.php', 'yearly', '0.3'],
    ];

    $lastmod = gmdate('Y-m-d');
    $entries = [];

    foreach ($pages as [$script, $changefreq, $priority]) {
        $entries[] = [
            'loc'        => publicSeoCanonicalPath($script),
            'lastmod'    => $lastmod,
            'changefreq' => $changefreq,
            'priority'   => $priority,
        ];
    }

    return $entries;
}

function renderPublicSitemapXml(): string
{
    $entries = publicSitemapEntries();
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($entries as $entry) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
        $xml .= '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
        $xml .= '    <changefreq>' . htmlspecialchars($entry['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</changefreq>\n";
        $xml .= '    <priority>' . htmlspecialchars($entry['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</priority>\n";
        $xml .= "  </url>\n";
    }

    $xml .= "</urlset>\n";

    return $xml;
}

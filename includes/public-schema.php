<?php
declare(strict_types=1);

require_once __DIR__ . '/public-services-data.php';
require_once __DIR__ . '/public-faq-data.php';
require_once __DIR__ . '/blockchain-services.php';

function publicSchemaOrganizationId(): string
{
    return publicSeoBaseUrl() . '/#organization';
}

function publicSchemaWebSiteId(): string
{
    return publicSeoBaseUrl() . '/#website';
}

/** @return array<string, mixed> */
function publicSchemaOrganization(): array
{
    $schema = [
        '@type'       => 'Organization',
        '@id'         => publicSchemaOrganizationId(),
        'name'        => publicSeoSiteName(),
        'url'         => publicSeoBaseUrl() . '/',
        'logo'        => publicSeoDefaultOgImage(),
        'description' => publicSeoDefaultDescription(),
    ];

    if (defined('SITE_EMAIL') && trim((string) SITE_EMAIL) !== '') {
        $schema['email'] = trim((string) SITE_EMAIL);
    }

    $sameAs = [];
    if (defined('SITE_TWITTER_URL') && trim((string) SITE_TWITTER_URL) !== '' && str_starts_with((string) SITE_TWITTER_URL, 'http')) {
        $sameAs[] = trim((string) SITE_TWITTER_URL);
    }
    if ($sameAs !== []) {
        $schema['sameAs'] = $sameAs;
    }

    return $schema;
}

/** @return array<string, mixed> */
function publicSchemaWebSite(): array
{
    return [
        '@type'       => 'WebSite',
        '@id'         => publicSchemaWebSiteId(),
        'url'         => publicSeoBaseUrl() . '/',
        'name'        => publicSeoSiteName(),
        'description' => publicSeoDefaultDescription(),
        'publisher'   => ['@id' => publicSchemaOrganizationId()],
    ];
}

/**
 * @param array<int, array{title: string, desc?: string, description?: string}> $offerings
 * @return array<int, array<string, mixed>>
 */
function publicSchemaOfferCatalogItems(array $offerings): array
{
    $items = [];
    foreach ($offerings as $offering) {
        $title = trim((string) ($offering['title'] ?? ''));
        if ($title === '') {
            continue;
        }
        $description = trim((string) ($offering['desc'] ?? $offering['description'] ?? $offering['short_desc'] ?? ''));
        $service = [
            '@type' => 'Service',
            'name'  => $title,
        ];
        if ($description !== '') {
            $service['description'] = $description;
        }
        $items[] = [
            '@type'       => 'Offer',
            'itemOffered' => $service,
        ];
    }

    return $items;
}

/** @return array<string, mixed> */
function publicSchemaProfessionalService(string $pageId, string $name, string $pageUrl, string $description, array $offerings): array
{
    $catalogItems = publicSchemaOfferCatalogItems($offerings);
    $schema = [
        '@type'        => 'ProfessionalService',
        '@id'          => $pageId,
        'name'         => $name,
        'url'          => $pageUrl,
        'description'  => $description,
        'provider'     => ['@id' => publicSchemaOrganizationId()],
    ];

    if ($catalogItems !== []) {
        $schema['hasOfferCatalog'] = [
            '@type'           => 'OfferCatalog',
            'name'            => $name,
            'itemListElement' => $catalogItems,
        ];
    }

    return $schema;
}

/** @return array<string, mixed>|null */
function publicSchemaServicesPage(): array
{
    return publicSchemaProfessionalService(
        publicSeoBaseUrl() . '/services.php#professional-service',
        'CYBEORCH Software Development Services',
        publicSeoCanonicalPath('services.php'),
        'CYBEORCH delivers custom software development, AI automation implementation, blockchain and Web3 engineering, robotics and IoT systems, cloud infrastructure, and enterprise cybersecurity.',
        publicCybeorchServiceOfferings()
    );
}

/** @return array<string, mixed>|null */
function publicSchemaCorporateServicesPage(): array
{
    $offerings = [];
    if (function_exists('publicFetchCorporateServices')) {
        require_once __DIR__ . '/company-content.php';
        foreach (publicFetchCorporateServices() as $svc) {
            $offerings[] = [
                'title'       => (string) ($svc['title'] ?? ''),
                'description' => (string) ($svc['description'] ?? $svc['short_desc'] ?? ''),
            ];
        }
    }

    return publicSchemaProfessionalService(
        publicSeoBaseUrl() . '/corporate-services.php#professional-service',
        'CYBEORCH Corporate Technology Services',
        publicSeoCanonicalPath('corporate-services.php'),
        'CYBEORCH corporate technology services include enterprise consulting, custom software delivery, AI automation, blockchain platforms, robotics, cybersecurity, and cloud operations.',
        $offerings
    );
}

/** @return array<int, array{title: string, desc: string}> */
function publicSchemaSolutionAreas(): array
{
    return [
        ['title' => 'Custom Software & Enterprise Systems', 'desc' => 'ERP, CRM, admin panels, and business-specific software built for scale, security, and enterprise operations.'],
        ['title' => 'AI Solutions & Automation', 'desc' => 'AI chatbots, intelligent agents, document processing, analytics dashboards, and business workflow automation.'],
        ['title' => 'Blockchain & Web3 Platforms', 'desc' => 'Smart contracts, tokenization, wallets, exchanges, and enterprise blockchain integrations.'],
        ['title' => 'Robotics, IoT & Smart Automation', 'desc' => 'IoT monitoring dashboards, sensor analytics, fleet tracking, and industrial automation software.'],
        ['title' => 'Event platforms', 'desc' => 'End-to-end digital infrastructure for conferences, expos, and hybrid experiences.'],
        ['title' => 'EV Ecosystems', 'desc' => 'Software layers for charging, fleet, energy ops, and partner integrations across electric mobility.'],
        ['title' => 'FinTech Solutions', 'desc' => 'Secure payments, wallets, lending workflows, and compliance-aware architectures.'],
        ['title' => 'Healthcare Systems', 'desc' => 'Clinical workflows, patient engagement, and operations tooling with privacy and reliability.'],
        ['title' => 'E-commerce Platform', 'desc' => 'Storefronts, catalog, checkout, and fulfillment for D2C and marketplace models.'],
        ['title' => 'SaaS Platforms', 'desc' => 'Multi-tenant products, subscription billing, and scalable APIs.'],
        ['title' => 'B2B EdTech & Enterprise Learning Platforms', 'desc' => 'LMS platforms, institutional learning systems, and enterprise learning infrastructure for education and corporate clients.'],
        ['title' => 'Startup MVP Solutions', 'desc' => 'Rapid, de-risked first releases from prototype to production scale.'],
    ];
}

/** @return array<string, mixed>|null */
function publicSchemaSolutionsPage(): array
{
    return publicSchemaProfessionalService(
        publicSeoBaseUrl() . '/solutions.php#professional-service',
        'CYBEORCH Industry Solutions',
        publicSeoCanonicalPath('solutions.php'),
        'CYBEORCH builds industry and enterprise solutions including custom software, AI automation, blockchain platforms, FinTech, healthcare, SaaS, robotics, and digital transformation systems.',
        publicSchemaSolutionAreas()
    );
}

/** @return array<int, array{title: string, desc: string}> */
function publicSchemaBlockchainOfferings(): array
{
    $offerings = [];
    foreach (publicFetchBlockchainServiceCards() as $service) {
        $offerings[] = [
            'title' => (string) ($service['title'] ?? ''),
            'desc'  => (string) ($service['intro'] ?? ''),
        ];
    }

    return $offerings;
}

/** @return array<string, mixed>|null */
function publicSchemaBlockchainWeb3Page(): array
{
    return publicSchemaProfessionalService(
        publicSeoBaseUrl() . '/blockchain-web3.php#professional-service',
        'CYBEORCH Blockchain & Web3 Development',
        publicSeoCanonicalPath('blockchain-web3.php'),
        'CYBEORCH builds secure blockchain, Web3, tokenization, wallet, DeFi, and enterprise blockchain solutions for startups, fintech platforms, global businesses, and digital transformation initiatives.',
        publicSchemaBlockchainOfferings()
    );
}

/** @return array<string, mixed> */
function publicSchemaAboutPage(): array
{
    return [
        '@type'       => 'AboutPage',
        '@id'         => publicSeoBaseUrl() . '/about.php#about',
        'url'         => publicSeoCanonicalPath('about.php'),
        'name'        => 'About CYBEORCH',
        'description' => 'Learn about CYBEORCH — a software product engineering and digital transformation company delivering custom software, AI automation, blockchain, and enterprise solutions.',
        'isPartOf'    => ['@id' => publicSchemaWebSiteId()],
        'about'       => ['@id' => publicSchemaOrganizationId()],
    ];
}

/** @return array<string, mixed> */
function publicSchemaContactPage(): array
{
    $schema = [
        '@type'       => 'ContactPage',
        '@id'         => publicSeoBaseUrl() . '/contact.php#contact',
        'url'         => publicSeoCanonicalPath('contact.php'),
        'name'        => 'Contact CYBEORCH',
        'description' => 'Contact CYBEORCH to discuss enterprise software projects, AI automation, blockchain platforms, robotics, cloud solutions, and technology consulting engagements.',
        'isPartOf'    => ['@id' => publicSchemaWebSiteId()],
        'about'       => ['@id' => publicSchemaOrganizationId()],
    ];

    if (defined('SITE_EMAIL') && trim((string) SITE_EMAIL) !== '') {
        $schema['mainEntity'] = [
            '@type' => 'Organization',
            '@id'   => publicSchemaOrganizationId(),
            'email' => trim((string) SITE_EMAIL),
        ];
    }

    return $schema;
}

/**
 * @param array<int, array{question: string, answer: string}> $items
 * @return array<string, mixed>
 */
function publicSchemaFaqPage(array $items, string $pageUrl): array
{
    $entities = [];
    foreach ($items as $item) {
        $question = trim((string) ($item['question'] ?? ''));
        $answer = trim(strip_tags((string) ($item['answer'] ?? '')));
        if ($question === '' || $answer === '') {
            continue;
        }
        $entities[] = [
            '@type'          => 'Question',
            'name'           => $question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => html_entity_decode($answer, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ],
        ];
    }

    return [
        '@type'      => 'FAQPage',
        '@id'        => $pageUrl . '#faq',
        'url'        => $pageUrl,
        'mainEntity' => $entities,
    ];
}

/** @return array<int, array<string, mixed>> */
function publicSchemaGraphForCurrentPage(): array
{
    $script = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
    $graph = [publicSchemaOrganization()];

    if ($script === 'index.php') {
        $graph[] = publicSchemaWebSite();
    }

    switch ($script) {
        case 'services.php':
            $graph[] = publicSchemaServicesPage();
            break;
        case 'faq.php':
            $graph[] = publicSchemaFaqPage(publicFaqAllPageItems(), publicSeoCanonicalPath('faq.php'));
            break;
        case 'corporate-services.php':
            $graph[] = publicSchemaCorporateServicesPage();
            break;
        case 'solutions.php':
            $graph[] = publicSchemaSolutionsPage();
            break;
        case 'blockchain-web3.php':
            $graph[] = publicSchemaBlockchainWeb3Page();
            break;
        case 'about.php':
            $graph[] = publicSchemaAboutPage();
            break;
        case 'contact.php':
            $graph[] = publicSchemaContactPage();
            break;
    }

    return $graph;
}

function renderPublicStructuredData(): void
{
    static $rendered = false;
    if ($rendered) {
        return;
    }
    $rendered = true;

    $graph = publicSchemaGraphForCurrentPage();
    if ($graph === []) {
        return;
    }

    $payload = [
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
    ];

    $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return;
    }
    echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
}

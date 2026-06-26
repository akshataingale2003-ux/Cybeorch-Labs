<?php
declare(strict_types=1);

/** Core blockchain & Web3 service offerings for blockchain-web3.php. */
function blockchainWeb3CoreServices(): array
{
    return [
        [
            'id'           => 'smart-contract-development',
            'icon'         => 'fa-file-contract',
            'title'        => 'Smart Contract Development',
            'intro'        => 'CYBEORCH develops secure smart contracts for financial workflows, marketplaces, treasury operations, token distribution, and blockchain-based automation.',
            'projects'     => [
                'Escrow Smart Contracts',
                'Marketplace Smart Contracts',
                'DAO Governance Contracts',
                'Staking Contracts',
                'Vesting Contracts',
                'Revenue Sharing Contracts',
                'Subscription Smart Contracts',
                'Multi-Signature Treasury Contracts',
            ],
            'target_label' => 'Target Clients',
            'targets'      => ['Startups', 'FinTech Companies', 'Web3 Companies'],
        ],
        [
            'id'           => 'rwa-tokenization',
            'icon'         => 'fa-building-columns',
            'title'        => 'RWA (Real World Asset) Tokenization',
            'intro'        => 'CYBEORCH builds tokenization platforms that convert real-world assets into structured digital assets for investment, ownership, and global access.',
            'projects'     => [
                'Real Estate Tokenization',
                'Gold Tokenization',
                'Carbon Credit Tokenization',
                'Renewable Energy Tokenization',
                'Art & Collectibles Tokenization',
                'Commodity Tokenization',
            ],
            'target_label' => 'Target Markets',
            'targets'      => ['UAE', 'Singapore', 'Europe', 'USA'],
        ],
        [
            'id'           => 'enterprise-blockchain',
            'icon'         => 'fa-industry',
            'title'        => 'Enterprise Blockchain Solutions',
            'intro'        => 'CYBEORCH designs enterprise blockchain systems focused on transparency, traceability, workflow automation, compliance, and secure multi-party operations.',
            'projects'     => [
                'Supply Chain Tracking',
                'Product Traceability',
                'Pharmaceutical Tracking',
                'Food Supply Chain Systems',
                'Manufacturing Audit Trails',
                'ESG Reporting Systems',
            ],
            'target_label' => 'Target Clients',
            'targets'      => ['Manufacturing Companies', 'Logistics Companies', 'Governments'],
        ],
        [
            'id'           => 'web3-applications',
            'icon'         => 'fa-globe',
            'title'        => 'Web3 Application Development',
            'intro'        => 'CYBEORCH builds Web3 applications, connected platforms, and community-driven digital ecosystems with wallet connectivity and blockchain-enabled workflows.',
            'projects'     => [
                'Decentralized Applications (DApps)',
                'Wallet-Connected Portals',
                'Web3 Marketplaces',
                'Community Platforms',
                'Membership Platforms',
            ],
            'target_label' => 'Target Clients',
            'targets'      => ['Startups', 'SaaS Companies', 'Creator Economy Brands'],
        ],
        [
            'id'           => 'crypto-wallets',
            'icon'         => 'fa-wallet',
            'title'        => 'Crypto Wallet Development',
            'intro'        => 'CYBEORCH develops secure wallet products for payments, digital asset access, treasury management, and multi-currency operations.',
            'projects'     => [
                'Mobile Wallets',
                'Web Wallets',
                'Custodial Wallets',
                'Non-Custodial Wallets',
                'Multi-Currency Wallets',
                'Corporate Treasury Wallets',
            ],
            'target_label' => 'Target Clients',
            'targets'      => ['Exchanges', 'FinTech Companies', 'Payment Providers'],
        ],
        [
            'id'           => 'exchange-development',
            'icon'         => 'fa-chart-line',
            'title'        => 'Exchange Development',
            'intro'        => 'CYBEORCH engineers trading and exchange platforms for digital assets, liquidity workflows, and modern crypto-financial ecosystems.',
            'projects'     => [
                'Centralized Exchange (CEX)',
                'Decentralized Exchange (DEX)',
                'P2P Exchange',
                'OTC Trading Platform',
                'Crypto Brokerage Platform',
            ],
            'target_label' => 'Target Markets',
            'targets'      => ['UAE', 'Singapore', 'Africa'],
        ],
        [
            'id'           => 'defi-development',
            'icon'         => 'fa-coins',
            'title'        => 'DeFi Development',
            'intro'        => 'CYBEORCH creates DeFi products for staking, liquidity, lending, yield generation, and token utility ecosystems.',
            'projects'     => [
                'Staking Platforms',
                'Yield Farming Platforms',
                'Liquidity Pools',
                'Lending & Borrowing Platforms',
                'Token Swap Platforms',
            ],
            'target_label' => 'Target Clients',
            'targets'      => ['Crypto Startups', 'Investment Platforms'],
        ],
        [
            'id'           => 'nft-digital-assets',
            'icon'         => 'fa-image',
            'title'        => 'NFT & Digital Asset Platforms',
            'intro'        => 'CYBEORCH builds digital asset ecosystems for memberships, ticketing, gaming, community engagement, and token-based ownership experiences.',
            'projects'     => [
                'NFT Marketplace',
                'Event Ticketing Platforms',
                'Membership NFTs',
                'Gaming NFTs',
                'Real Estate NFTs',
            ],
            'target_label' => 'Target Clients',
            'targets'      => ['Entertainment Brands', 'Sports Organizations', 'Events Platforms'],
        ],
        [
            'id'           => 'blockchain-ai',
            'icon'         => 'fa-brain',
            'title'        => 'Blockchain + AI Solutions',
            'intro'        => 'CYBEORCH combines blockchain engineering with AI automation to create higher-value digital systems, risk controls, and intelligent blockchain operations.',
            'projects'     => [
                'AI-Powered Smart Contracts',
                'AI Compliance Monitoring',
                'Fraud Detection Systems',
                'AI Trading Analytics',
                'AI Risk Assessment',
            ],
            'target_label' => 'Target Positioning',
            'target_note'  => 'This is a premium CYBEORCH differentiator that combines blockchain systems with AI expertise for modern enterprises and advanced digital platforms.',
            'featured'     => true,
        ],
        [
            'id'           => 'energy-sustainability',
            'icon'         => 'fa-leaf',
            'title'        => 'Blockchain for Energy & Sustainability',
            'intro'        => 'CYBEORCH develops blockchain systems for sustainability, carbon accounting, green infrastructure, energy trading, and EV ecosystem operations.',
            'projects'     => [
                'Carbon Credit Platforms',
                'Renewable Energy Certificate Platforms',
                'EV Charging Settlement Systems',
                'Green Energy Trading Platforms',
                'ESG Reporting Platforms',
            ],
            'target_label' => 'Target Clients',
            'targets'      => ['Energy Companies', 'Governments', 'Sustainability Funds'],
        ],
    ];
}

/** Alias for schema and page rendering. */
function blockchainWeb3PublishedServices(): array
{
    return blockchainWeb3CoreServices();
}

function blockchainWeb3PrioritySectionIntro(): string
{
    return 'CYBEORCH focuses on blockchain categories that attract strong enterprise and overseas demand across the UAE, Singapore, Europe, and North America.';
}

/** High-value blockchain offerings for global markets. */
function blockchainWeb3PriorityOfferings(): array
{
    return [
        [
            'icon'  => 'fa-building-columns',
            'title' => 'RWA Tokenization Platforms',
            'desc'  => 'Structured digital asset issuance for real estate, commodities, and regulated investment markets with compliance-ready ownership models.',
        ],
        [
            'icon'  => 'fa-industry',
            'title' => 'Enterprise Blockchain Solutions',
            'desc'  => 'Traceability, audit trails, and multi-party workflow systems for manufacturing, logistics, pharma, and public-sector operations.',
        ],
        [
            'icon'  => 'fa-file-contract',
            'title' => 'Smart Contract Development',
            'desc'  => 'Production-ready contract logic for escrow, treasury, governance, subscriptions, and automated revenue distribution.',
        ],
        [
            'icon'  => 'fa-brain',
            'title' => 'Blockchain + AI Solutions',
            'desc'  => 'Intelligent automation, compliance monitoring, fraud detection, and analytics integrated with blockchain infrastructure.',
        ],
        [
            'icon'  => 'fa-wallet',
            'title' => 'Digital Wallet & Exchange Development',
            'desc'  => 'Secure wallet products and CEX/DEX trading platforms for digital asset access, liquidity, and financial ecosystems.',
        ],
    ];
}

function blockchainWeb3PortfolioIntro(): string
{
    return 'Beyond service capabilities, CYBEORCH builds industry-focused blockchain products, platforms, and enterprise integrations for real-world use cases.';
}

/** Portfolio solution groupings for blockchain-web3.php. */
function blockchainWeb3PortfolioGroups(): array
{
    return [
        [
            'title'    => 'Financial Services',
            'icon'     => 'fa-building-columns',
            'projects' => ['Digital Wallets', 'Crypto Exchanges', 'Remittance Platforms'],
        ],
        [
            'title'    => 'Real Estate',
            'icon'     => 'fa-house',
            'projects' => ['Property Tokenization', 'Fractional Ownership Platforms'],
        ],
        [
            'title'    => 'Supply Chain',
            'icon'     => 'fa-truck-fast',
            'projects' => ['Product Traceability', 'Manufacturing Audit Systems'],
        ],
        [
            'title'    => 'Healthcare',
            'icon'     => 'fa-heart-pulse',
            'projects' => ['Medical Records Blockchain', 'Drug Traceability'],
        ],
        [
            'title'    => 'Energy',
            'icon'     => 'fa-bolt',
            'projects' => ['Carbon Credits', 'Renewable Energy Trading'],
        ],
        [
            'title'    => 'Government',
            'icon'     => 'fa-landmark',
            'projects' => ['Digital Identity', 'Land Registry', 'Smart Licensing'],
        ],
        [
            'title'    => 'Web3',
            'icon'     => 'fa-cubes',
            'projects' => ['NFT Marketplaces', 'DApps', 'DAO Platforms'],
        ],
        [
            'title'    => 'Enterprise',
            'icon'     => 'fa-sitemap',
            'projects' => ['ERP Blockchain Integration', 'CRM Blockchain Integration', 'IoT Blockchain Integration'],
        ],
    ];
}

/** Why CYBEORCH value points for blockchain & Web3. */
function blockchainWeb3WhyPoints(): array
{
    return [
        ['icon' => 'fa-shield-halved', 'title' => 'Security-first blockchain engineering', 'desc' => 'Smart contracts, wallets, and platforms built with secure defaults, audit awareness, and production-grade engineering discipline.'],
        ['icon' => 'fa-lock', 'title' => 'Strong overlap with cybersecurity and cloud expertise', 'desc' => 'Blockchain delivery backed by CYBEORCH\'s cybersecurity, cloud, and infrastructure capabilities for resilient digital asset systems.'],
        ['icon' => 'fa-brain', 'title' => 'AI + blockchain solution capability', 'desc' => 'Combine intelligent automation, compliance monitoring, and analytics with blockchain infrastructure for higher-value platforms.'],
        ['icon' => 'fa-building', 'title' => 'Enterprise and startup project flexibility', 'desc' => 'From MVP launches to enterprise traceability and tokenization programs — scoped for startups, fintech teams, and global businesses.'],
        ['icon' => 'fa-rocket', 'title' => 'Product engineering mindset for MVP to scale', 'desc' => 'Practical architecture, iterative delivery, and a clear path from concept to production-ready blockchain products.'],
        ['icon' => 'fa-globe', 'title' => 'Suitable for global blockchain and digital asset projects', 'desc' => 'Experience aligned with tokenization, Web3, wallets, exchanges, and enterprise blockchain opportunities across international markets.'],
    ];
}

/** Related internal links for the page footer area. */
function blockchainWeb3RelatedLinks(): array
{
    return [
        ['label' => 'Services', 'url' => 'services.php'],
        ['label' => 'Corporate Services', 'url' => 'corporate-services.php'],
        ['label' => 'Start Blockchain Project', 'url' => 'start-blockchain-project.php'],
        ['label' => 'Book a Consultation', 'url' => 'book-consulting.php'],
        ['label' => 'Contact', 'url' => 'contact.php'],
    ];
}

/** Static card fallback when DB services are unavailable. */
function blockchainWeb3StaticServiceCards(): array
{
    return blockchainWeb3CoreServices();
}

/** Additional featured offerings for the homepage Featured Blockchain & Web3 section. */
function blockchainWeb3HomepageFeaturedOfferings(): array
{
    return [];
}

/** @param array<string, mixed> $offering */
function blockchainNormalizeHomepageFeaturedOffering(array $offering): array
{
    return [
        'id'          => (string) ($offering['id'] ?? ''),
        'icon'        => (string) ($offering['icon'] ?? 'fa-cubes'),
        'image'       => '',
        'title'       => (string) ($offering['title'] ?? ''),
        'category'    => '',
        'intro'       => (string) ($offering['intro'] ?? ''),
        'projects'    => [],
        'clients'     => [],
        'markets'     => [],
        'target_note' => '',
        'featured'    => true,
    ];
}

/** Default rows for blockchain_services table seeding. */
function blockchainWeb3DefaultServiceSeedRows(): array
{
    $rows = [];
    foreach (blockchainWeb3CoreServices() as $service) {
        $targetClients = '';
        $targetMarkets = '';
        $targetNote = trim((string) ($service['target_note'] ?? ''));
        $label = (string) ($service['target_label'] ?? 'Target Clients');

        if ($label === 'Target Markets') {
            $targetMarkets = implode("\n", $service['targets'] ?? []);
        } elseif ($targetNote === '') {
            $targetClients = implode("\n", $service['targets'] ?? []);
        }

        $rows[] = [
            'title'             => (string) $service['title'],
            'slug'              => (string) $service['id'],
            'short_description' => (string) $service['intro'],
            'full_description'  => (string) $service['intro'],
            'category'          => (string) $service['title'],
            'icon_class'        => (string) $service['icon'],
            'target_clients'    => $targetClients,
            'target_markets'    => $targetMarkets,
            'target_note'       => $targetNote,
            'project_examples'  => implode("\n", $service['projects'] ?? []),
            'is_featured'       => !empty($service['featured']),
        ];
    }

    return $rows;
}

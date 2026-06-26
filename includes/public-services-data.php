<?php
declare(strict_types=1);

/** Core CYBEORCH service offerings (services.php + structured data). Software-first ordering. */
function publicCybeorchServiceOfferings(): array
{
    $static = [
        [
            'title' => 'Software Development',
            'image' => 'assets/images/Web Development.png',
            'desc'  => 'Mission-critical business software, ERP/CRM, SaaS platforms, APIs, and enterprise systems built for scale, security, and long-term operations.',
            'url'   => 'services.php#software-development',
        ],
        [
            'title' => 'AI Automation',
            'image' => 'assets/images/AI Automation.png',
            'desc'  => 'AI automation implementation — intelligent agents, document processing, analytics dashboards, and enterprise workflow automation.',
            'url'   => 'services.php#ai-solutions',
        ],
        [
            'title' => 'Web Development',
            'image' => 'assets/images/Web Development.png',
            'desc'  => 'Enterprise web applications, portals, dashboards, and product-grade frontends engineered for performance and scalability.',
        ],
        [
            'title' => 'Robotics & IoT',
            'image' => 'assets/images/Interactive Gaming & Engagement Engine.png',
            'desc'  => 'IoT monitoring dashboards, sensor analytics, smart automation, and robotics fleet control for connected operations.',
            'url'   => 'services.php#robotics-iot',
        ],
        [
            'title' => 'Cloud Solutions',
            'image' => 'assets/images/Cloud Solutions.png',
            'desc'  => 'Scalable, secure cloud architecture, DevOps pipelines, migration, and managed infrastructure for production workloads.',
        ],
        [
            'title' => 'Cybersecurity',
            'image' => 'assets/images/Cybersecurity.png',
            'desc'  => 'Threat detection, secure deployment, network security, and cyber resilience for enterprise web and cloud platforms.',
        ],
    ];

    if (function_exists('publicBlockchainServicesCardOffering')) {
        $static[] = publicBlockchainServicesCardOffering();
    } else {
        $static[] = [
            'title' => 'Blockchain Solutions',
            'image' => 'assets/images/Blockchain Solutions.png',
            'desc'  => 'Enterprise blockchain, Web3, tokenization, smart contracts, wallets, and digital asset platforms.',
            'url'   => 'blockchain-web3.php',
        ];
    }

    return $static;
}

/** Top 6 capabilities for homepage — no training, no duplicate web-dev card. */
function publicCybeorchHomepageCoreServices(): array
{
    $all = publicCybeorchServiceOfferings();
    $keep = ['Software Development', 'AI Automation', 'Robotics & IoT', 'Cloud Solutions', 'Cybersecurity'];
    $out = [];
    $blockchain = null;

    foreach ($all as $svc) {
        $title = (string) ($svc['title'] ?? '');
        if (stripos($title, 'blockchain') !== false) {
            $blockchain = $svc;
            continue;
        }
        if (in_array($title, $keep, true)) {
            $out[] = $svc;
        }
    }

    // Insert blockchain after AI Automation
    if ($blockchain !== null) {
        $inserted = false;
        $reordered = [];
        foreach ($out as $svc) {
            $reordered[] = $svc;
            if (!$inserted && ($svc['title'] ?? '') === 'AI Automation') {
                $reordered[] = $blockchain;
                $inserted = true;
            }
        }
        if (!$inserted) {
            array_splice($reordered, 1, 0, [$blockchain]);
        }
        $out = $reordered;
    }

    return $out;
}

/** Cloud + cybersecurity for lower services page section. */
function publicCybeorchInfrastructureServices(): array
{
    return array_values(array_filter(
        publicCybeorchServiceOfferings(),
        static fn (array $svc): bool => in_array((string) ($svc['title'] ?? ''), ['Cloud Solutions', 'Cybersecurity'], true)
    ));
}

/** Training/academy offerings — secondary, shown separately from core services. */
function publicCybeorchAcademyOfferings(): array
{
    return [
        [
            'title' => 'CYBEORCH Academy',
            'image' => 'assets/images/Training & Internship.png',
            'desc'  => 'Secondary learning and talent-development vertical — curated programs separate from core software and enterprise delivery.',
            'url'   => 'bootcamps.php',
        ],
    ];
}

/** CYBEORCH service FAQs (rendered on faq.php + FAQPage schema). */
function publicServicesFaqItems(): array
{
    return [
        [
            'question' => 'What cybersecurity services does CYBEORCH Labs provide?',
            'answer'   => 'CYBEORCH Labs delivers cybersecurity through ' . brandMark() . ' and consulting divisions, including threat detection, data protection, network security, secure access, and cyber resilience for web, cloud, and enterprise platforms.',
        ],
        [
            'question' => 'Does CYBEORCH offer AI automation solutions for businesses?',
            'answer'   => 'Yes. CYBEORCH provides AI automation and intelligent workflows to streamline business processes, alongside AI-enabled product engineering through ' . brandMark() . ' and <span class="brand-cybeorch">CYBEORCH</span> <span class="brand-consult">CONSULTING</span>.',
        ],
        [
            'question' => 'Can CYBEORCH build custom web applications and enterprise software?',
            'answer'   => 'Yes. CYBEORCH builds custom web and mobile applications, SaaS products, APIs, and enterprise integrations through ' . brandMark() . ', <span class="brand-cybeorch">CYBEORCH</span> <span class="brand-studio">STUDIO</span>, and corporate services engagements.',
        ],
        [
            'question' => 'Do you provide blockchain and cloud solutions?',
            'answer'   => 'Yes. CYBEORCH offers blockchain solutions for secure, transparent digital systems and cloud consulting, migration, and managed services for scalable infrastructure.',
        ],
        [
            'question' => 'Does CYBEORCH offer AI automation and robotics solutions for businesses?',
            'answer'   => 'Yes. CYBEORCH builds AI chatbots, intelligent agents, document processing, analytics dashboards, and IoT/robotics monitoring software for enterprise and startup clients through ' . brandMark() . '.',
        ],
        [
            'question' => 'How can I contact CYBEORCH Labs for a project consultation?',
            'answer'   => 'You can reach CYBEORCH via the contact form, Start Your Project brief, or Book a Consultation request on this website, or email info@cybeorch.com to discuss your requirements.',
        ],
    ];
}

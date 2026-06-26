<?php
declare(strict_types=1);

/**
 * Blockchain page content (settings, priority, portfolio, why points).
 * Loaded via includes/blockchain-services.php — do not require this file directly on public pages.
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/blockchain-web3-data.php';

function blockchainUploadDir(): string
{
    return rtrim(CYBEORCH_APP_ROOT, '\\/') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'blockchain';
}

function blockchainEnsureUploadDir(): void
{
    $dir = blockchainUploadDir();
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

/**
 * @return array{ok: bool, path?: string, error?: string}
 */
function blockchainStoreImageUpload(array $file, string $prefix = 'bc'): array
{
    if (empty($file['name'])) {
        return ['ok' => true];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Could not upload image.'];
    }
    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image must be 3 MB or smaller.'];
    }
    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'], true)) {
        return ['ok' => false, 'error' => 'Allowed image types: PNG, JPG, WEBP, GIF, SVG.'];
    }
    blockchainEnsureUploadDir();
    $safe = preg_replace('/[^a-z0-9\-]+/i', '-', $prefix) ?: 'bc';
    $filename = $safe . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = blockchainUploadDir() . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file((string) $file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Failed to save image.'];
    }
    return ['ok' => true, 'path' => 'uploads/blockchain/' . $filename];
}

function blockchainPublicNotTrashedSql(string $alias, string $table): string
{
    require_once __DIR__ . '/admin-actions.php';
    ensureAdminActionsSchema();
    return adminSqlActive($alias, false, $table);
}

function ensureBlockchainPageContentSchema(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    db()->execute("CREATE TABLE IF NOT EXISTS blockchain_page_content (
        id TINYINT UNSIGNED NOT NULL DEFAULT 1,
        hero_intro TEXT DEFAULT NULL,
        services_heading VARCHAR(255) DEFAULT NULL,
        services_subheading TEXT DEFAULT NULL,
        priority_heading VARCHAR(255) DEFAULT NULL,
        priority_intro TEXT DEFAULT NULL,
        portfolio_heading VARCHAR(255) DEFAULT NULL,
        portfolio_intro TEXT DEFAULT NULL,
        why_heading VARCHAR(255) DEFAULT NULL,
        cta_heading VARCHAR(255) DEFAULT NULL,
        cta_body TEXT DEFAULT NULL,
        services_card_title VARCHAR(255) DEFAULT NULL,
        services_card_desc TEXT DEFAULT NULL,
        services_card_image VARCHAR(255) DEFAULT NULL,
        homepage_section_title VARCHAR(255) DEFAULT NULL,
        homepage_section_subtitle TEXT DEFAULT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    db()->execute("CREATE TABLE IF NOT EXISTS blockchain_priority_offerings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        short_description TEXT DEFAULT NULL,
        icon_class VARCHAR(80) DEFAULT 'fa-cubes',
        image_path VARCHAR(255) DEFAULT NULL,
        cta_label VARCHAR(120) DEFAULT NULL,
        cta_url VARCHAR(255) DEFAULT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_bpo_active (is_active, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    db()->execute("CREATE TABLE IF NOT EXISTS blockchain_portfolio_groups (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        subtitle TEXT DEFAULT NULL,
        icon_class VARCHAR(80) DEFAULT 'fa-cubes',
        image_path VARCHAR(255) DEFAULT NULL,
        project_items TEXT DEFAULT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_bpg_active (is_active, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    db()->execute("CREATE TABLE IF NOT EXISTS blockchain_why_points (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        short_text TEXT DEFAULT NULL,
        icon_class VARCHAR(80) DEFAULT 'fa-shield-halved',
        image_path VARCHAR(255) DEFAULT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_bwp_active (is_active, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    blockchainSeedPageContentIfEmpty();
    blockchainSeedPriorityOfferingsIfEmpty();
    blockchainSeedPortfolioGroupsIfEmpty();
    blockchainSeedWhyPointsIfEmpty();
}

function blockchainDefaultPageContent(): array
{
    return [
        'hero_intro'               => 'CYBEORCH builds secure, scalable blockchain, Web3, tokenization, wallet, DeFi, and enterprise blockchain solutions for startups, fintech platforms, global businesses, and digital transformation initiatives. From smart contracts and exchanges to tokenized asset platforms and AI-powered blockchain systems, we help organizations launch high-value blockchain products with strong engineering, security, and business alignment.',
        'services_heading'         => 'Managed Blockchain Services',
        'services_subheading'      => 'Enterprise blockchain offerings, Web3 platforms, and digital asset systems — engineered for security, compliance, and production-scale delivery.',
        'priority_heading'         => 'High-Value Blockchain Offerings for Global Markets',
        'priority_intro'           => blockchainWeb3PrioritySectionIntro(),
        'portfolio_heading'        => 'Blockchain Solutions Portfolio',
        'portfolio_intro'          => blockchainWeb3PortfolioIntro(),
        'why_heading'              => 'Why CYBEORCH for Blockchain & Web3',
        'cta_heading'              => 'Let\'s Build Your Blockchain Product',
        'cta_body'                 => 'Startups, enterprises, fintech companies, and global clients can work with CYBEORCH to discuss tokenization, smart contracts, enterprise blockchain, wallets, exchanges, and AI-powered blockchain systems — with engineering, security, and business alignment from day one.',
        'services_card_title'      => 'Blockchain Solutions',
        'services_card_desc'       => 'Enterprise blockchain, Web3, tokenization, smart contracts, wallets, and digital asset platforms.',
        'services_card_image'      => 'assets/images/Blockchain Solutions.png',
        'homepage_section_title'   => 'Featured Blockchain & Web3',
        'homepage_section_subtitle'=> 'High-value blockchain offerings from CYBEORCH Labs — tokenization, smart contracts, wallets, and enterprise Web3 systems.',
    ];
}

function blockchainSeedPageContentIfEmpty(): void
{
    $row = db()->fetchOne('SELECT id FROM blockchain_page_content WHERE id = 1');
    if ($row) {
        return;
    }
    $d = blockchainDefaultPageContent();
    db()->execute(
        'INSERT INTO blockchain_page_content (id, hero_intro, services_heading, services_subheading, priority_heading, priority_intro, portfolio_heading, portfolio_intro, why_heading, cta_heading, cta_body, services_card_title, services_card_desc, services_card_image, homepage_section_title, homepage_section_subtitle) VALUES (1,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
        array_values($d)
    );
}

function blockchainSeedPriorityOfferingsIfEmpty(): void
{
    if ((int) (db()->fetchOne('SELECT COUNT(*) AS c FROM blockchain_priority_offerings')['c'] ?? 0) > 0) {
        return;
    }
    $order = 0;
    foreach (blockchainWeb3PriorityOfferings() as $row) {
        $order += 10;
        db()->execute(
            'INSERT INTO blockchain_priority_offerings (title, short_description, icon_class, sort_order, is_active) VALUES (?,?,?,?,1)',
            [$row['title'], $row['desc'], $row['icon'], $order]
        );
    }
}

function blockchainSeedPortfolioGroupsIfEmpty(): void
{
    if ((int) (db()->fetchOne('SELECT COUNT(*) AS c FROM blockchain_portfolio_groups')['c'] ?? 0) > 0) {
        return;
    }
    $order = 0;
    foreach (blockchainWeb3PortfolioGroups() as $row) {
        $order += 10;
        db()->execute(
            'INSERT INTO blockchain_portfolio_groups (title, icon_class, project_items, sort_order, is_active) VALUES (?,?,?,?,1)',
            [$row['title'], $row['icon'], implode("\n", $row['projects'] ?? []), $order]
        );
    }
}

function blockchainSeedWhyPointsIfEmpty(): void
{
    if ((int) (db()->fetchOne('SELECT COUNT(*) AS c FROM blockchain_why_points')['c'] ?? 0) > 0) {
        return;
    }
    $order = 0;
    foreach (blockchainWeb3WhyPoints() as $row) {
        $order += 10;
        db()->execute(
            'INSERT INTO blockchain_why_points (title, short_text, icon_class, sort_order, is_active) VALUES (?,?,?,?,1)',
            [$row['title'], $row['desc'], $row['icon'], $order]
        );
    }
}

function getBlockchainPageContent(): array
{
    ensureBlockchainPageContentSchema();
    $row = db()->fetchOne('SELECT * FROM blockchain_page_content WHERE id = 1');
    return $row ?: blockchainDefaultPageContent();
}

function adminSaveBlockchainPageContent(array $data): void
{
    ensureBlockchainPageContentSchema();
    db()->execute(
        'UPDATE blockchain_page_content SET hero_intro=?, services_heading=?, services_subheading=?, priority_heading=?, priority_intro=?, portfolio_heading=?, portfolio_intro=?, why_heading=?, cta_heading=?, cta_body=?, services_card_title=?, services_card_desc=?, services_card_image=?, homepage_section_title=?, homepage_section_subtitle=?, updated_at=NOW() WHERE id=1',
        [
            sanitizeStoredText($data['hero_intro'] ?? ''),
            sanitizeStoredText($data['services_heading'] ?? ''),
            sanitizeStoredText($data['services_subheading'] ?? ''),
            sanitizeStoredText($data['priority_heading'] ?? ''),
            sanitizeStoredText($data['priority_intro'] ?? ''),
            sanitizeStoredText($data['portfolio_heading'] ?? ''),
            sanitizeStoredText($data['portfolio_intro'] ?? ''),
            sanitizeStoredText($data['why_heading'] ?? ''),
            sanitizeStoredText($data['cta_heading'] ?? ''),
            sanitizeStoredText($data['cta_body'] ?? ''),
            sanitizeStoredText($data['services_card_title'] ?? ''),
            sanitizeStoredText($data['services_card_desc'] ?? ''),
            trim((string) ($data['services_card_image'] ?? '')),
            sanitizeStoredText($data['homepage_section_title'] ?? ''),
            sanitizeStoredText($data['homepage_section_subtitle'] ?? ''),
        ]
    );
}

/** @return array<int, array<string, mixed>> */
function adminFetchBlockchainPriorityOfferings(string $status = 'active'): array
{
    ensureBlockchainPageContentSchema();
    require_once __DIR__ . '/admin-actions.php';
    ensureAdminActionsSchema();
    $where = [$status === 'deleted' ? 'deleted_at IS NOT NULL' : blockchainPublicNotTrashedSql('', 'blockchain_priority_offerings')];
    return db()->fetchAll(
        'SELECT * FROM blockchain_priority_offerings WHERE ' . implode(' AND ', $where) . ' ORDER BY sort_order ASC, id ASC'
    );
}

function getBlockchainPriorityOfferingById(int $id): ?array
{
    ensureBlockchainPageContentSchema();
    if ($id < 1) {
        return null;
    }
    return db()->fetchOne('SELECT * FROM blockchain_priority_offerings WHERE id = ?', [$id]) ?: null;
}

function adminSaveBlockchainPriorityOffering(array $data, int $id = 0): int
{
    ensureBlockchainPageContentSchema();
    $title = sanitizeStoredText($data['title'] ?? '');
    if ($title === '') {
        throw new InvalidArgumentException('Title is required.');
    }
    $payload = [
        $title,
        sanitizeStoredText((string) ($data['short_description'] ?? '')),
        trim((string) ($data['icon_class'] ?? 'fa-cubes')) ?: 'fa-cubes',
        trim((string) ($data['image_path'] ?? '')),
        sanitizeStoredText((string) ($data['cta_label'] ?? '')),
        sanitizeStoredText((string) ($data['cta_url'] ?? '')),
        (int) ($data['sort_order'] ?? 0),
        !empty($data['is_active']) ? 1 : 0,
    ];
    if ($id > 0) {
        db()->execute(
            'UPDATE blockchain_priority_offerings SET title=?, short_description=?, icon_class=?, image_path=?, cta_label=?, cta_url=?, sort_order=?, is_active=?, updated_at=NOW() WHERE id=?',
            array_merge($payload, [$id])
        );
        return $id;
    }
    return (int) db()->insert(
        'INSERT INTO blockchain_priority_offerings (title, short_description, icon_class, image_path, cta_label, cta_url, sort_order, is_active) VALUES (?,?,?,?,?,?,?,?)',
        $payload
    );
}

function adminToggleBlockchainPriorityActive(int $id): bool
{
    $row = getBlockchainPriorityOfferingById($id);
    if (!$row) {
        return false;
    }
    $next = !empty($row['is_active']) ? 0 : 1;
    db()->execute('UPDATE blockchain_priority_offerings SET is_active = ?, updated_at = NOW() WHERE id = ?', [$next, $id]);
    return true;
}

/** @return array<int, array<string, mixed>> */
function publicFetchBlockchainPriorityOfferings(): array
{
    ensureBlockchainPageContentSchema();
    $rows = db()->fetchAll(
        'SELECT * FROM blockchain_priority_offerings WHERE is_active = 1 AND ' . blockchainPublicNotTrashedSql('', 'blockchain_priority_offerings') . ' ORDER BY sort_order ASC, id ASC'
    );
    $out = [];
    foreach ($rows as $row) {
        $out[] = [
            'icon'  => (string) ($row['icon_class'] ?? 'fa-cubes'),
            'title' => (string) ($row['title'] ?? ''),
            'desc'  => (string) ($row['short_description'] ?? ''),
            'image' => trim((string) ($row['image_path'] ?? '')),
            'cta_label' => trim((string) ($row['cta_label'] ?? '')),
            'cta_url'   => trim((string) ($row['cta_url'] ?? '')),
        ];
    }
    return $out;
}

/** @return array<int, array<string, mixed>> */
function adminFetchBlockchainPortfolioGroups(string $status = 'active'): array
{
    ensureBlockchainPageContentSchema();
    $where = [$status === 'deleted' ? 'deleted_at IS NOT NULL' : blockchainPublicNotTrashedSql('', 'blockchain_portfolio_groups')];
    return db()->fetchAll(
        'SELECT * FROM blockchain_portfolio_groups WHERE ' . implode(' AND ', $where) . ' ORDER BY sort_order ASC, id ASC'
    );
}

function getBlockchainPortfolioGroupById(int $id): ?array
{
    ensureBlockchainPageContentSchema();
    if ($id < 1) {
        return null;
    }
    return db()->fetchOne('SELECT * FROM blockchain_portfolio_groups WHERE id = ?', [$id]) ?: null;
}

function adminSaveBlockchainPortfolioGroup(array $data, int $id = 0): int
{
    ensureBlockchainPageContentSchema();
    $title = sanitizeStoredText($data['title'] ?? '');
    if ($title === '') {
        throw new InvalidArgumentException('Title is required.');
    }
    $payload = [
        $title,
        sanitizeStoredText((string) ($data['subtitle'] ?? '')),
        trim((string) ($data['icon_class'] ?? 'fa-cubes')) ?: 'fa-cubes',
        trim((string) ($data['image_path'] ?? '')),
        sanitizeStoredText((string) ($data['project_items'] ?? '')),
        (int) ($data['sort_order'] ?? 0),
        !empty($data['is_active']) ? 1 : 0,
    ];
    if ($id > 0) {
        db()->execute(
            'UPDATE blockchain_portfolio_groups SET title=?, subtitle=?, icon_class=?, image_path=?, project_items=?, sort_order=?, is_active=?, updated_at=NOW() WHERE id=?',
            array_merge($payload, [$id])
        );
        return $id;
    }
    return (int) db()->insert(
        'INSERT INTO blockchain_portfolio_groups (title, subtitle, icon_class, image_path, project_items, sort_order, is_active) VALUES (?,?,?,?,?,?,?)',
        $payload
    );
}

function adminToggleBlockchainPortfolioActive(int $id): bool
{
    $row = getBlockchainPortfolioGroupById($id);
    if (!$row) {
        return false;
    }
    $next = !empty($row['is_active']) ? 0 : 1;
    db()->execute('UPDATE blockchain_portfolio_groups SET is_active = ?, updated_at = NOW() WHERE id = ?', [$next, $id]);
    return true;
}

function blockchainContentLinesToList(string $text): array
{
    $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
    $out = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out[] = $line;
        }
    }
    return $out;
}

/** @return array<int, array<string, mixed>> */
function publicFetchBlockchainPortfolioGroups(): array
{
    ensureBlockchainPageContentSchema();
    $rows = db()->fetchAll(
        'SELECT * FROM blockchain_portfolio_groups WHERE is_active = 1 AND ' . blockchainPublicNotTrashedSql('', 'blockchain_portfolio_groups') . ' ORDER BY sort_order ASC, id ASC'
    );
    $out = [];
    foreach ($rows as $row) {
        $out[] = [
            'title'    => (string) ($row['title'] ?? ''),
            'icon'     => (string) ($row['icon_class'] ?? 'fa-cubes'),
            'subtitle' => (string) ($row['subtitle'] ?? ''),
            'projects' => blockchainContentLinesToList((string) ($row['project_items'] ?? '')),
            'image'    => trim((string) ($row['image_path'] ?? '')),
        ];
    }
    return $out;
}

/** @return array<int, array<string, mixed>> */
function adminFetchBlockchainWhyPoints(string $status = 'active'): array
{
    ensureBlockchainPageContentSchema();
    $where = [$status === 'deleted' ? 'deleted_at IS NOT NULL' : blockchainPublicNotTrashedSql('', 'blockchain_why_points')];
    return db()->fetchAll(
        'SELECT * FROM blockchain_why_points WHERE ' . implode(' AND ', $where) . ' ORDER BY sort_order ASC, id ASC'
    );
}

function getBlockchainWhyPointById(int $id): ?array
{
    ensureBlockchainPageContentSchema();
    if ($id < 1) {
        return null;
    }
    return db()->fetchOne('SELECT * FROM blockchain_why_points WHERE id = ?', [$id]) ?: null;
}

function adminSaveBlockchainWhyPoint(array $data, int $id = 0): int
{
    ensureBlockchainPageContentSchema();
    $title = sanitizeStoredText($data['title'] ?? '');
    if ($title === '') {
        throw new InvalidArgumentException('Title is required.');
    }
    $payload = [
        $title,
        sanitizeStoredText((string) ($data['short_text'] ?? '')),
        trim((string) ($data['icon_class'] ?? 'fa-shield-halved')) ?: 'fa-shield-halved',
        trim((string) ($data['image_path'] ?? '')),
        (int) ($data['sort_order'] ?? 0),
        !empty($data['is_active']) ? 1 : 0,
    ];
    if ($id > 0) {
        db()->execute(
            'UPDATE blockchain_why_points SET title=?, short_text=?, icon_class=?, image_path=?, sort_order=?, is_active=?, updated_at=NOW() WHERE id=?',
            array_merge($payload, [$id])
        );
        return $id;
    }
    return (int) db()->insert(
        'INSERT INTO blockchain_why_points (title, short_text, icon_class, image_path, sort_order, is_active) VALUES (?,?,?,?,?,?)',
        $payload
    );
}

function adminToggleBlockchainWhyActive(int $id): bool
{
    $row = getBlockchainWhyPointById($id);
    if (!$row) {
        return false;
    }
    $next = !empty($row['is_active']) ? 0 : 1;
    db()->execute('UPDATE blockchain_why_points SET is_active = ?, updated_at = NOW() WHERE id = ?', [$next, $id]);
    return true;
}

/** @return array<int, array<string, mixed>> */
function publicFetchBlockchainWhyPoints(): array
{
    ensureBlockchainPageContentSchema();
    $rows = db()->fetchAll(
        'SELECT * FROM blockchain_why_points WHERE is_active = 1 AND ' . blockchainPublicNotTrashedSql('', 'blockchain_why_points') . ' ORDER BY sort_order ASC, id ASC'
    );
    $out = [];
    foreach ($rows as $row) {
        $out[] = [
            'icon'  => (string) ($row['icon_class'] ?? 'fa-shield-halved'),
            'title' => (string) ($row['title'] ?? ''),
            'desc'  => (string) ($row['short_text'] ?? ''),
            'image' => trim((string) ($row['image_path'] ?? '')),
        ];
    }
    return $out;
}

/** Services page blockchain card from page content settings. */
function publicBlockchainServicesCardOffering(): array
{
    $page = getBlockchainPageContent();
    return [
        'title' => (string) ($page['services_card_title'] ?? 'Blockchain Solutions'),
        'image' => (string) ($page['services_card_image'] ?? 'assets/images/Blockchain Solutions.png'),
        'desc'  => (string) ($page['services_card_desc'] ?? ''),
        'url'   => 'blockchain-web3.php',
    ];
}

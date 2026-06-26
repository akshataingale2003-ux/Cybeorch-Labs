<?php
declare(strict_types=1);

/**
 * Canonical blockchain module entry point for public pages.
 * Loads db/helpers, seed data, and blockchain-content.php (single include chain).
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/blockchain-web3-data.php';
require_once __DIR__ . '/blockchain-content.php';

function ensureBlockchainServicesSchema(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    db()->execute("CREATE TABLE IF NOT EXISTS blockchain_services (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL,
        short_description TEXT DEFAULT NULL,
        full_description TEXT DEFAULT NULL,
        category VARCHAR(120) DEFAULT NULL,
        icon_class VARCHAR(80) DEFAULT 'fa-cubes',
        image_path VARCHAR(255) DEFAULT NULL,
        target_clients TEXT DEFAULT NULL,
        target_markets TEXT DEFAULT NULL,
        target_note TEXT DEFAULT NULL,
        project_examples TEXT DEFAULT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        is_featured TINYINT(1) NOT NULL DEFAULT 0,
        is_additional TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_blockchain_services_slug (slug),
        INDEX idx_blockchain_services_active (is_active, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if (!adminTableHasColumnSafe('blockchain_services', 'image_path')) {
        try {
            db()->execute('ALTER TABLE blockchain_services ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER icon_class');
        } catch (Throwable $e) {
        }
    }

    blockchainSeedDefaultServicesIfEmpty();
    blockchainSeedFeaturedHomepageServices();
    blockchainRetireRemovedHomepageFeaturedServices();
}

function blockchainRetireRemovedHomepageFeaturedServices(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $retiredSlugs = [
        'smart-contract-development-audits',
        'tokenization-digital-asset-platforms',
        'enterprise-blockchain-integration',
        'nft-marketplace-platform',
        'crypto-payment-gateway',
        'token-vesting-launch-platform',
    ];
    $placeholders = implode(',', array_fill(0, count($retiredSlugs), '?'));
    db()->execute(
        'UPDATE blockchain_services SET is_active = 0, is_featured = 0, updated_at = NOW() WHERE slug IN (' . $placeholders . ')',
        $retiredSlugs
    );
}

function adminTableHasColumnSafe(string $table, string $column): bool
{
    require_once __DIR__ . '/admin-actions.php';
    return adminTableHasColumn($table, $column);
}

function blockchainSeedFeaturedHomepageServices(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $order = (int) (db()->fetchOne('SELECT COALESCE(MAX(sort_order), 0) AS m FROM blockchain_services')['m'] ?? 0);
    foreach (blockchainWeb3HomepageFeaturedOfferings() as $offering) {
        $slug = (string) ($offering['id'] ?? '');
        if ($slug === '') {
            continue;
        }
        $exists = db()->fetchOne('SELECT id FROM blockchain_services WHERE slug = ?', [$slug]);
        if ($exists) {
            continue;
        }
        $order += 10;
        db()->execute(
            'INSERT INTO blockchain_services
            (title, slug, short_description, full_description, category, icon_class, target_clients, target_markets, target_note, project_examples, sort_order, is_active, is_featured, is_additional)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,1,1,0)',
            [
                (string) $offering['title'],
                $slug,
                (string) $offering['intro'],
                (string) $offering['intro'],
                'Featured Offering',
                (string) ($offering['icon'] ?? 'fa-cubes'),
                '',
                '',
                '',
                '',
                $order,
            ]
        );
    }
}

function blockchainSeedDefaultServicesIfEmpty(): void
{
    $count = (int) (db()->fetchOne('SELECT COUNT(*) AS c FROM blockchain_services')['c'] ?? 0);
    if ($count > 0) {
        return;
    }

    $order = 0;
    foreach (blockchainWeb3DefaultServiceSeedRows() as $row) {
        $order += 10;
        db()->execute(
            'INSERT INTO blockchain_services
            (title, slug, short_description, full_description, category, icon_class, target_clients, target_markets, target_note, project_examples, sort_order, is_active, is_featured, is_additional)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,1,?,0)',
            [
                $row['title'],
                $row['slug'],
                $row['short_description'],
                $row['full_description'],
                $row['category'],
                $row['icon_class'],
                $row['target_clients'],
                $row['target_markets'],
                $row['target_note'],
                $row['project_examples'],
                $order,
                !empty($row['is_featured']) ? 1 : 0,
            ]
        );
    }
}

/** @return array<int, array<string, mixed>> */
function adminFetchBlockchainServices(string $status = 'active'): array
{
    ensureBlockchainServicesSchema();
    require_once __DIR__ . '/admin-actions.php';
    ensureAdminActionsSchema();

    if ($status === 'deleted') {
        $where = 'deleted_at IS NOT NULL';
    } else {
        $where = blockchainPublicNotTrashedSql('', 'blockchain_services');
    }

    return db()->fetchAll(
        'SELECT * FROM blockchain_services WHERE ' . $where . ' ORDER BY sort_order ASC, id ASC'
    );
}

function getBlockchainServiceById(int $id): ?array
{
    ensureBlockchainServicesSchema();
    if ($id < 1) {
        return null;
    }
    $row = db()->fetchOne('SELECT * FROM blockchain_services WHERE id = ?', [$id]);
    return $row ?: null;
}

/** Active, non-trashed blockchain services for public pages. */
function publicFetchActiveBlockchainServices(): array
{
    ensureBlockchainServicesSchema();
    return db()->fetchAll(
        'SELECT * FROM blockchain_services WHERE is_active = 1 AND ' . blockchainPublicNotTrashedSql('', 'blockchain_services') . ' ORDER BY sort_order ASC, id ASC'
    );
}

/** @return array<int, array<string, mixed>> */
function publicFetchBlockchainServiceCards(): array
{
    $cards = [];
    foreach (publicFetchActiveBlockchainServices() as $row) {
        $cards[] = blockchainNormalizeServiceRow($row);
    }
    return $cards;
}

/** Featured active services for homepage. */
function publicFetchHomepageBlockchainFeatured(int $limit = 10): array
{
    ensureBlockchainServicesSchema();
    $limit = max(1, min(12, $limit));
    $rows = db()->fetchAll(
        'SELECT * FROM blockchain_services WHERE is_active = 1 AND is_featured = 1 AND ' . blockchainPublicNotTrashedSql('', 'blockchain_services') . ' ORDER BY sort_order ASC, id ASC LIMIT ' . $limit
    );
    $cards = [];
    $seenSlugs = [];
    foreach ($rows as $row) {
        $card = blockchainNormalizeServiceRow($row);
        $cards[] = $card;
        $seenSlugs[(string) $card['id']] = true;
    }

    foreach (blockchainWeb3HomepageFeaturedOfferings() as $offering) {
        if (count($cards) >= $limit) {
            break;
        }
        $slug = (string) ($offering['id'] ?? '');
        if ($slug === '' || isset($seenSlugs[$slug])) {
            continue;
        }
        $cards[] = blockchainNormalizeHomepageFeaturedOffering($offering);
        $seenSlugs[$slug] = true;
    }

    return array_slice($cards, 0, $limit);
}

/** Project type options from active blockchain services. */
function publicBlockchainProjectTypeOptions(): array
{
    $options = [];
    foreach (publicFetchActiveBlockchainServices() as $row) {
        $title = trim((string) ($row['title'] ?? ''));
        if ($title !== '') {
            $options[] = $title;
        }
    }
    if ($options === []) {
        require_once __DIR__ . '/blockchain-enquiries.php';
        return blockchainProjectTypeOptions();
    }
    $options[] = 'Other';
    return array_values(array_unique($options));
}

/** @param array<string, mixed> $row */
function blockchainNormalizeServiceRow(array $row): array
{
    $projects = blockchainLinesToList((string) ($row['project_examples'] ?? ''));
    $clients = blockchainLinesToList((string) ($row['target_clients'] ?? ''));
    $markets = blockchainLinesToList((string) ($row['target_markets'] ?? ''));

    return [
        'id'           => (string) ($row['slug'] ?? ('service-' . ($row['id'] ?? ''))),
        'icon'         => (string) ($row['icon_class'] ?? 'fa-cubes'),
        'image'        => trim((string) ($row['image_path'] ?? '')),
        'title'        => (string) ($row['title'] ?? ''),
        'category'     => trim((string) ($row['category'] ?? '')),
        'intro'        => trim((string) ($row['short_description'] ?? '')) !== ''
            ? trim((string) $row['short_description'])
            : trim((string) ($row['full_description'] ?? '')),
        'projects'     => $projects,
        'clients'      => $clients,
        'markets'      => $markets,
        'target_note'  => trim((string) ($row['target_note'] ?? '')),
        'featured'     => !empty($row['is_featured']),
    ];
}

/** @return list<string> */
function blockchainLinesToList(string $text): array
{
    return blockchainContentLinesToList($text);
}

function blockchainEnsureUniqueServiceSlug(string $slug, int $excludeId = 0): string
{
    $base = slugify($slug);
    if ($base === '') {
        $base = 'blockchain-service';
    }
    $candidate = $base;
    $i = 2;
    while (true) {
        $params = [$candidate];
        $sql = 'SELECT id FROM blockchain_services WHERE slug = ?';
        if ($excludeId > 0) {
            $sql .= ' AND id <> ?';
            $params[] = $excludeId;
        }
        $existing = db()->fetchOne($sql, $params);
        if (!$existing) {
            return $candidate;
        }
        $candidate = $base . '-' . $i;
        $i++;
    }
}

/**
 * @param array<string, mixed> $data
 */
function adminSaveBlockchainService(array $data, int $id = 0): int
{
    ensureBlockchainServicesSchema();
    $title = sanitizeStoredText($data['title'] ?? '');
    if ($title === '') {
        throw new InvalidArgumentException('Title is required.');
    }

    $slug = blockchainEnsureUniqueServiceSlug(trim((string) ($data['slug'] ?? $title)), $id);
    $payload = [
        $title,
        $slug,
        sanitizeStoredText((string) ($data['short_description'] ?? '')),
        sanitizeStoredText((string) ($data['full_description'] ?? '')),
        sanitizeStoredText((string) ($data['category'] ?? '')),
        trim((string) ($data['icon_class'] ?? 'fa-cubes')) ?: 'fa-cubes',
        trim((string) ($data['image_path'] ?? '')),
        sanitizeStoredText((string) ($data['target_clients'] ?? '')),
        sanitizeStoredText((string) ($data['target_markets'] ?? '')),
        sanitizeStoredText((string) ($data['target_note'] ?? '')),
        sanitizeStoredText((string) ($data['project_examples'] ?? '')),
        (int) ($data['sort_order'] ?? 0),
        !empty($data['is_active']) ? 1 : 0,
        !empty($data['is_featured']) ? 1 : 0,
    ];

    if ($id > 0) {
        db()->execute(
            'UPDATE blockchain_services SET title=?, slug=?, short_description=?, full_description=?, category=?, icon_class=?, image_path=?, target_clients=?, target_markets=?, target_note=?, project_examples=?, sort_order=?, is_active=?, is_featured=?, updated_at=NOW() WHERE id=?',
            array_merge($payload, [$id])
        );
        return $id;
    }

    return (int) db()->insert(
        'INSERT INTO blockchain_services (title, slug, short_description, full_description, category, icon_class, image_path, target_clients, target_markets, target_note, project_examples, sort_order, is_active, is_featured, is_additional) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,0)',
        $payload
    );
}

function adminToggleBlockchainServiceActive(int $id): bool
{
    $row = getBlockchainServiceById($id);
    if (!$row) {
        return false;
    }
    $next = !empty($row['is_active']) ? 0 : 1;
    db()->execute('UPDATE blockchain_services SET is_active = ?, updated_at = NOW() WHERE id = ?', [$next, $id]);
    return true;
}

/** Split accent/white styling for blockchain page section headings. */
function renderBlockchainSplitSectionHeading(string $heading, string $type): void
{
    $heading = trim($heading);
    if ($type === 'services') {
        $default = 'Managed Blockchain Services';
        if ($heading === '' || $heading === $default) {
            echo '<span class="accent">Managed</span><span> Blockchain Services</span>';
            return;
        }
    }
    if ($type === 'priority') {
        $default = 'High-Value Blockchain Offerings for Global Markets';
        if ($heading === '' || $heading === $default) {
            echo '<span class="accent">High-Value Blockchain</span><span> Offerings for Global Markets</span>';
            return;
        }
    }
    if ($type === 'portfolio') {
        $default = 'Blockchain Solutions Portfolio';
        if ($heading === '' || $heading === $default) {
            echo '<span class="accent">Blockchain</span><span> Solutions Portfolio</span>';
            return;
        }
    }
    if ($type === 'why') {
        $default = 'Why CYBEORCH for Blockchain & Web3';
        if ($heading === '' || $heading === $default) {
            echo '<span class="accent">Why CYBEORCH</span><span> for </span><span>Blockchain &amp; Web3</span>';
            return;
        }
    }
    if ($type === 'cta') {
        $default = "Let's Build Your Blockchain Product";
        if ($heading === '' || $heading === $default) {
            echo '<span class="accent">Let\'s Build Your</span><span> Blockchain Product</span>';
            return;
        }
    }
    echo escHtml($heading);
}

function renderBlockchainServiceCard(array $service): void
{
    $isFeatured = !empty($service['featured']);
    $cardClass = 'bc-card h-100' . ($isFeatured ? ' bc-card--featured' : '');
    $image = trim((string) ($service['image'] ?? ''));
    ?>
    <article class="<?= htmlspecialchars($cardClass) ?>" id="<?= htmlspecialchars((string) $service['id']) ?>">
      <?php if ($isFeatured): ?>
      <span class="featured-badge">CYBEORCH Differentiator</span>
      <?php endif; ?>
      <?php if ($image !== ''): ?>
      <div class="bc-card-image-wrap mb-3"><img src="<?= htmlspecialchars(url($image)) ?>" alt="<?= escHtml((string) $service['title']) ?>" class="bc-card-image" loading="lazy"></div>
      <?php else: ?>
      <div class="icon-wrap" aria-hidden="true">
        <i class="fas <?= htmlspecialchars((string) $service['icon']) ?>"></i>
      </div>
      <?php endif; ?>
      <?php if (!empty($service['category'])): ?>
      <p class="bc-card-category"><?= escHtml((string) $service['category']) ?></p>
      <?php endif; ?>
      <h3><?= escHtml((string) $service['title']) ?></h3>
      <p class="lead-in"><?= escHtml((string) $service['intro']) ?></p>
      <?php if (!empty($service['projects'])): ?>
      <p class="bc-card-label">Projects We Build</p>
      <ul class="bc-list">
        <?php foreach ($service['projects'] as $project): ?>
        <li><?= escHtml((string) $project) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <?php if (!empty($service['clients'])): ?>
      <div class="bc-target">
        <strong>Target Clients</strong>
        <ul class="bc-list" style="margin-top:.35rem">
          <?php foreach ($service['clients'] as $target): ?>
          <li><?= escHtml((string) $target) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <?php if (!empty($service['markets'])): ?>
      <div class="bc-target">
        <strong>Target Markets</strong>
        <ul class="bc-list" style="margin-top:.35rem">
          <?php foreach ($service['markets'] as $target): ?>
          <li><?= escHtml((string) $target) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <?php if (!empty($service['target_note'])): ?>
      <div class="bc-target">
        <strong>Target Positioning</strong>
        <?= escHtml((string) $service['target_note']) ?>
      </div>
      <?php endif; ?>
    </article>
    <?php
}

function renderHomepageBlockchainFeaturedSection(array $featured, array $pageContent): void
{
    if ($featured === []) {
        return;
    }
    $title = (string) ($pageContent['homepage_section_title'] ?? 'Featured Blockchain & Web3');
    $subtitle = (string) ($pageContent['homepage_section_subtitle'] ?? '');
    ?>
<section class="section pt-0" id="blockchain-featured" aria-labelledby="blockchain-featured-heading">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title" id="blockchain-featured-heading"><?= escHtml($title) ?></h2>
      <div class="divider mx-auto"></div>
      <?php if ($subtitle !== ''): ?>
      <p class="section-subtitle"><?= escHtml($subtitle) ?></p>
      <?php endif; ?>
    </div>
    <div class="row g-4">
      <?php foreach ($featured as $item): ?>
      <div class="col-md-6 col-lg-3 fade-in">
        <article class="bc-home-card h-100">
          <?php if (!empty($item['image'])): ?>
          <div class="bc-home-card-img"><img src="<?= htmlspecialchars(url((string) $item['image'])) ?>" alt="<?= htmlspecialchars((string) $item['title']) ?>" loading="lazy"></div>
          <?php else: ?>
          <div class="bc-home-card-icon"><i class="fas <?= htmlspecialchars((string) ($item['icon'] ?? 'fa-cubes')) ?>"></i></div>
          <?php endif; ?>
          <h3><?= htmlspecialchars((string) $item['title']) ?></h3>
          <p><?= htmlspecialchars((string) $item['intro']) ?></p>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= url('blockchain-web3.php') ?>" class="btn-primary-cyber"><i class="fas fa-cubes me-2"></i>Explore Blockchain &amp; Web3</a>
    </div>
  </div>
</section>
    <?php
}

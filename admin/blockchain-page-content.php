<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../includes/admin-init.php';
requireAdminLogin();

$flash = getFlash();
$page = getBlockchainPageContent();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    try {
        $cardImage = trim((string) ($_POST['existing_services_card_image'] ?? ''));
        if (!empty($_FILES['services_card_image']['name'])) {
            $upload = blockchainStoreImageUpload($_FILES['services_card_image'], 'card');
            if (!$upload['ok']) {
                throw new InvalidArgumentException($upload['error'] ?? 'Upload failed.');
            }
            $cardImage = (string) ($upload['path'] ?? $cardImage);
        }
        adminSaveBlockchainPageContent([
            'hero_intro'               => $_POST['hero_intro'] ?? '',
            'services_heading'         => $_POST['services_heading'] ?? '',
            'services_subheading'      => $_POST['services_subheading'] ?? '',
            'priority_heading'         => $_POST['priority_heading'] ?? '',
            'priority_intro'           => $_POST['priority_intro'] ?? '',
            'portfolio_heading'        => $_POST['portfolio_heading'] ?? '',
            'portfolio_intro'          => $_POST['portfolio_intro'] ?? '',
            'why_heading'              => $_POST['why_heading'] ?? '',
            'cta_heading'              => $_POST['cta_heading'] ?? '',
            'cta_body'                 => $_POST['cta_body'] ?? '',
            'services_card_title'      => $_POST['services_card_title'] ?? '',
            'services_card_desc'       => $_POST['services_card_desc'] ?? '',
            'services_card_image'      => $cardImage !== '' ? $cardImage : trim((string) ($_POST['services_card_image_path'] ?? '')),
            'homepage_section_title'   => $_POST['homepage_section_title'] ?? '',
            'homepage_section_subtitle'=> $_POST['homepage_section_subtitle'] ?? '',
        ]);
        setFlash('success', 'Blockchain page content saved.');
    } catch (Throwable $e) {
        setFlash('error', $e->getMessage());
    }
    header('Location: ' . adminUrl('admin/blockchain-page-content.php'));
    exit;
}

$page = getBlockchainPageContent();

renderAdminPageStart('Blockchain Page Content', 'blockchain-page-content', 'fa-file-lines');
?>

<?php if ($flash): ?><div class="alert alert-<?= ($flash['type'] ?? '') === 'error' ? 'error' : 'success' ?>"><?= escHtml((string) $flash['message']) ?></div><?php endif; ?>

<div class="form-card">
  <div class="form-card-header">Blockchain &amp; Web3 page settings</div>
  <div class="form-card-body">
    <p style="font-size:0.85rem;color:var(--cyber-muted);margin-bottom:1rem">Controls hero copy, section headings, CTA strip, services.php card, and homepage featured section labels on <code>blockchain-web3.php</code>.</p>
    <form method="POST" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRF()) ?>">
      <input type="hidden" name="existing_services_card_image" value="<?= escHtml((string) ($page['services_card_image'] ?? '')) ?>">
      <div class="col-12"><label class="form-label">Hero intro</label><textarea name="hero_intro" class="form-control" rows="4"><?= escHtml((string) ($page['hero_intro'] ?? '')) ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Services section heading</label><input name="services_heading" class="form-control" value="<?= escHtml((string) ($page['services_heading'] ?? '')) ?>"></div>
      <div class="col-md-6"><label class="form-label">Priority section heading</label><input name="priority_heading" class="form-control" value="<?= escHtml((string) ($page['priority_heading'] ?? '')) ?>"></div>
      <div class="col-md-6"><label class="form-label">Services section subheading</label><textarea name="services_subheading" class="form-control" rows="2"><?= escHtml((string) ($page['services_subheading'] ?? '')) ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Priority section intro</label><textarea name="priority_intro" class="form-control" rows="2"><?= escHtml((string) ($page['priority_intro'] ?? '')) ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Portfolio section heading</label><input name="portfolio_heading" class="form-control" value="<?= escHtml((string) ($page['portfolio_heading'] ?? '')) ?>"></div>
      <div class="col-md-6"><label class="form-label">Why section heading</label><input name="why_heading" class="form-control" value="<?= escHtml((string) ($page['why_heading'] ?? '')) ?>"></div>
      <div class="col-12"><label class="form-label">Portfolio section intro</label><textarea name="portfolio_intro" class="form-control" rows="2"><?= escHtml((string) ($page['portfolio_intro'] ?? '')) ?></textarea></div>
      <div class="col-md-6"><label class="form-label">CTA heading</label><input name="cta_heading" class="form-control" value="<?= escHtml((string) ($page['cta_heading'] ?? '')) ?>"></div>
      <div class="col-12"><label class="form-label">CTA body</label><textarea name="cta_body" class="form-control" rows="3"><?= escHtml((string) ($page['cta_body'] ?? '')) ?></textarea></div>
      <div class="col-12"><hr style="border-color:var(--cyber-border)"><strong>Services page card</strong></div>
      <div class="col-md-4"><label class="form-label">Card title</label><input name="services_card_title" class="form-control" value="<?= escHtml((string) ($page['services_card_title'] ?? '')) ?>"></div>
      <div class="col-md-4"><label class="form-label">Card image path (or upload)</label><input name="services_card_image_path" class="form-control" placeholder="assets/images/Blockchain Solutions.png" value="<?= escHtml((string) ($page['services_card_image'] ?? '')) ?>"></div>
      <div class="col-md-4"><label class="form-label">Upload card image</label><input type="file" name="services_card_image" class="form-control" accept="image/*"></div>
      <div class="col-12"><label class="form-label">Card description</label><textarea name="services_card_desc" class="form-control" rows="2"><?= escHtml((string) ($page['services_card_desc'] ?? '')) ?></textarea></div>
      <div class="col-12"><hr style="border-color:var(--cyber-border)"><strong>Homepage featured section</strong></div>
      <div class="col-md-6"><label class="form-label">Homepage section title</label><input name="homepage_section_title" class="form-control" value="<?= escHtml((string) ($page['homepage_section_title'] ?? '')) ?>"></div>
      <div class="col-md-6"><label class="form-label">Homepage section subtitle</label><textarea name="homepage_section_subtitle" class="form-control" rows="2"><?= escHtml((string) ($page['homepage_section_subtitle'] ?? '')) ?></textarea></div>
      <div class="col-12"><button class="btn-submit" type="submit"><i class="fas fa-save me-1"></i>Save Page Content</button></div>
    </form>
  </div>
</div>

<?php renderAdminPageEnd(); ?>

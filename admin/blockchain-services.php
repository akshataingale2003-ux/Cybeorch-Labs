<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../includes/admin-init.php';
require_once __DIR__ . '/../includes/admin-users.php';
requireAdminLogin();

$action = sanitize($_GET['action'] ?? '');
$editId = (int) ($_GET['edit'] ?? 0);
$statusFilter = sanitize($_GET['status'] ?? 'active');
if (!in_array($statusFilter, ['active', 'deleted'], true)) {
    $statusFilter = 'active';
}
$flash = getFlash();
$showForm = ($action === 'add' || $editId > 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $postAction = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($postAction === 'toggle_active' && $id > 0) {
        adminToggleBlockchainServiceActive($id);
        setFlash('success', 'Service status updated.');
        header('Location: ' . adminUrl('admin/blockchain-services.php?status=' . rawurlencode($statusFilter)));
        exit;
    }

    if ($postAction === 'save') {
        try {
            $imagePath = trim((string) ($_POST['existing_image_path'] ?? ''));
            if (!empty($_FILES['image_path']['name'])) {
                $upload = blockchainStoreImageUpload($_FILES['image_path'], 'service');
                if (!$upload['ok']) {
                    throw new InvalidArgumentException($upload['error'] ?? 'Image upload failed.');
                }
                $imagePath = (string) ($upload['path'] ?? $imagePath);
            }
            adminSaveBlockchainService([
                'title'             => $_POST['title'] ?? '',
                'slug'              => $_POST['slug'] ?? '',
                'short_description' => $_POST['short_description'] ?? '',
                'full_description'  => $_POST['full_description'] ?? '',
                'category'          => $_POST['category'] ?? '',
                'icon_class'        => $_POST['icon_class'] ?? 'fa-cubes',
                'image_path'        => $imagePath,
                'target_clients'    => $_POST['target_clients'] ?? '',
                'target_markets'    => $_POST['target_markets'] ?? '',
                'target_note'       => $_POST['target_note'] ?? '',
                'project_examples'  => $_POST['project_examples'] ?? '',
                'sort_order'        => $_POST['sort_order'] ?? 0,
                'is_active'         => !empty($_POST['is_active']),
                'is_featured'       => !empty($_POST['is_featured']),
            ], $id);
            setFlash('success', 'Blockchain service saved.');
        } catch (Throwable $e) {
            setFlash('error', $e->getMessage());
        }
        header('Location: ' . adminUrl('admin/blockchain-services.php?status=' . rawurlencode($statusFilter)));
        exit;
    }
}

$editRow = $editId > 0 ? getBlockchainServiceById($editId) : null;
if ($editId > 0 && !$editRow) {
    setFlash('error', 'Service not found.');
    header('Location: ' . adminUrl('admin/blockchain-services.php'));
    exit;
}

$rows = adminFetchBlockchainServices($statusFilter);

renderAdminPageStart('Blockchain Services', 'blockchain-services', 'fa-cubes');
?>

<?php if ($flash): ?><div class="alert alert-<?= ($flash['type'] ?? '') === 'error' ? 'error' : 'success' ?>"><?= escHtml((string) $flash['message']) ?></div><?php endif; ?>

<div class="section-card mb-4">
  <div class="section-card-header" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <span>Blockchain services / projects</span>
    <a href="<?= adminUrl('admin/blockchain-services.php?action=add') ?>" class="btn-submit" style="width:auto;padding:.55rem 1rem"><i class="fas fa-plus me-1"></i>Add Service</a>
  </div>
  <div class="section-card-body">
    <?php renderAdminListToolbar('admin/blockchain-services.php', $statusFilter, '', ['active' => 'Active', 'deleted' => 'Deleted']); ?>
    <div class="table-responsive">
      <table class="data-table">
        <thead><tr><th>Order</th><th>Title</th><th>Active</th><th>Featured</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if ($rows === []): ?>
          <tr><td colspan="5" style="color:var(--cyber-muted)">No records.</td></tr>
          <?php else: foreach ($rows as $row):
            $inTrash = adminUserRecordStatus($row) === 'deleted';
          ?>
          <tr<?= renderAdminRecordRowAttrs('blockchain_service', (int) $row['id']) ?>>
            <td><?= (int) $row['sort_order'] ?></td>
            <td><?= escHtml((string) $row['title']) ?></td>
            <td><?= !empty($row['is_active']) ? 'Yes' : 'No' ?></td>
            <td><?= !empty($row['is_featured']) ? 'Yes' : 'No' ?></td>
            <td style="white-space:nowrap">
              <a href="<?= adminUrl('admin/blockchain-services.php?edit=' . (int) $row['id']) ?>" class="btn-sm-link">Edit</a>
              <?php if (!$inTrash): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRF()) ?>">
                <input type="hidden" name="action" value="toggle_active">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <button type="submit" class="btn-sm-cyber"><?= !empty($row['is_active']) ? 'Deactivate' : 'Activate' ?></button>
              </form>
              <?php endif; ?>
              <?php renderAdminRecordActions('blockchain_service', (int) $row['id'], false, $inTrash); ?>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php if ($showForm): ?>
<div class="form-card">
  <div class="form-card-header"><?= $editRow ? 'Edit' : 'Add' ?> Blockchain Service</div>
  <div class="form-card-body">
    <form method="POST" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRF()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) ($editRow['id'] ?? 0) ?>">
      <input type="hidden" name="existing_image_path" value="<?= escHtml((string) ($editRow['image_path'] ?? '')) ?>">
      <div class="col-md-8"><label class="form-label">Title *</label><input name="title" class="form-control" required value="<?= escHtml((string) ($editRow['title'] ?? '')) ?>"></div>
      <div class="col-md-4"><label class="form-label">Slug</label><input name="slug" class="form-control" value="<?= escHtml((string) ($editRow['slug'] ?? '')) ?>"></div>
      <div class="col-md-3"><label class="form-label">Category</label><input name="category" class="form-control" value="<?= escHtml((string) ($editRow['category'] ?? '')) ?>"></div>
      <div class="col-md-3"><label class="form-label">Icon class</label><input name="icon_class" class="form-control" value="<?= escHtml((string) ($editRow['icon_class'] ?? 'fa-cubes')) ?>"></div>
      <div class="col-md-3"><label class="form-label">Sort order</label><input type="number" name="sort_order" class="form-control" value="<?= (int) ($editRow['sort_order'] ?? 0) ?>"></div>
      <div class="col-md-3"><label class="form-label">Image (optional)</label><input type="file" name="image_path" class="form-control" accept="image/*"></div>
      <div class="col-12"><label class="form-label">Short description</label><textarea name="short_description" class="form-control" rows="2"><?= escHtml((string) ($editRow['short_description'] ?? '')) ?></textarea></div>
      <div class="col-12"><label class="form-label">Full description</label><textarea name="full_description" class="form-control" rows="3"><?= escHtml((string) ($editRow['full_description'] ?? '')) ?></textarea></div>
      <div class="col-md-4"><label class="form-label">Example projects (one per line)</label><textarea name="project_examples" class="form-control" rows="6"><?= escHtml((string) ($editRow['project_examples'] ?? '')) ?></textarea></div>
      <div class="col-md-4"><label class="form-label">Target clients</label><textarea name="target_clients" class="form-control" rows="6"><?= escHtml((string) ($editRow['target_clients'] ?? '')) ?></textarea></div>
      <div class="col-md-4"><label class="form-label">Target markets</label><textarea name="target_markets" class="form-control" rows="4"><?= escHtml((string) ($editRow['target_markets'] ?? '')) ?></textarea><label class="form-label mt-2">Target note</label><textarea name="target_note" class="form-control" rows="2"><?= escHtml((string) ($editRow['target_note'] ?? '')) ?></textarea></div>
      <div class="col-md-4"><label style="display:flex;gap:.5rem;align-items:center"><input type="checkbox" name="is_active" value="1" <?= !isset($editRow['is_active']) || $editRow['is_active'] ? 'checked' : '' ?>> Active</label></div>
      <div class="col-md-4"><label style="display:flex;gap:.5rem;align-items:center"><input type="checkbox" name="is_featured" value="1" <?= !empty($editRow['is_featured']) ? 'checked' : '' ?>> Featured (homepage + highlight)</label></div>
      <div class="col-12"><button class="btn-submit" type="submit"><i class="fas fa-save me-1"></i>Save</button><a href="<?= adminUrl('admin/blockchain-services.php') ?>" class="btn-cancel ms-2">Back</a></div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php renderAdminPageEnd(); ?>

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
        adminToggleBlockchainPriorityActive($id);
        setFlash('success', 'Status updated.');
        header('Location: ' . adminUrl('admin/blockchain-priority-offerings.php?status=' . rawurlencode($statusFilter)));
        exit;
    }

    if ($postAction === 'save') {
        try {
            $imagePath = trim((string) ($_POST['existing_image_path'] ?? ''));
            if (!empty($_FILES['image_path']['name'])) {
                $upload = blockchainStoreImageUpload($_FILES['image_path'], 'priority');
                if (!$upload['ok']) {
                    throw new InvalidArgumentException($upload['error'] ?? 'Upload failed.');
                }
                $imagePath = (string) ($upload['path'] ?? $imagePath);
            }
            adminSaveBlockchainPriorityOffering([
                'title'             => $_POST['title'] ?? '',
                'short_description' => $_POST['short_description'] ?? '',
                'icon_class'        => $_POST['icon_class'] ?? 'fa-cubes',
                'image_path'        => $imagePath,
                'cta_label'         => $_POST['cta_label'] ?? '',
                'cta_url'           => $_POST['cta_url'] ?? '',
                'sort_order'        => $_POST['sort_order'] ?? 0,
                'is_active'         => !empty($_POST['is_active']),
            ], $id);
            setFlash('success', 'Priority offering saved.');
        } catch (Throwable $e) {
            setFlash('error', $e->getMessage());
        }
        header('Location: ' . adminUrl('admin/blockchain-priority-offerings.php?status=' . rawurlencode($statusFilter)));
        exit;
    }
}

$editRow = $editId > 0 ? getBlockchainPriorityOfferingById($editId) : null;
$rows = adminFetchBlockchainPriorityOfferings($statusFilter);

renderAdminPageStart('Blockchain Priority Offerings', 'blockchain-priority', 'fa-star');
?>

<?php if ($flash): ?><div class="alert alert-<?= ($flash['type'] ?? '') === 'error' ? 'error' : 'success' ?>"><?= escHtml((string) $flash['message']) ?></div><?php endif; ?>

<div class="section-card mb-4">
  <div class="section-card-header" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <span>Priority offerings</span>
    <a href="<?= adminUrl('admin/blockchain-priority-offerings.php?action=add') ?>" class="btn-submit" style="width:auto;padding:.55rem 1rem"><i class="fas fa-plus me-1"></i>Add</a>
  </div>
  <div class="section-card-body">
    <?php renderAdminListToolbar('admin/blockchain-priority-offerings.php', $statusFilter, '', ['active' => 'Active', 'deleted' => 'Deleted']); ?>
    <div class="table-responsive">
      <table class="data-table">
        <thead><tr><th>Order</th><th>Title</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if ($rows === []): ?><tr><td colspan="4" style="color:var(--cyber-muted)">No records.</td></tr>
          <?php else: foreach ($rows as $row): $inTrash = adminUserRecordStatus($row) === 'deleted'; ?>
          <tr<?= renderAdminRecordRowAttrs('blockchain_priority_offering', (int) $row['id']) ?>>
            <td><?= (int) $row['sort_order'] ?></td>
            <td><?= escHtml((string) $row['title']) ?></td>
            <td><?= !empty($row['is_active']) ? 'Yes' : 'No' ?></td>
            <td>
              <a href="<?= adminUrl('admin/blockchain-priority-offerings.php?edit=' . (int) $row['id']) ?>" class="btn-sm-link">Edit</a>
              <?php if (!$inTrash): ?><form method="POST" style="display:inline"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRF()) ?>"><input type="hidden" name="action" value="toggle_active"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button type="submit" class="btn-sm-cyber"><?= !empty($row['is_active']) ? 'Deactivate' : 'Activate' ?></button></form><?php endif; ?>
              <?php renderAdminRecordActions('blockchain_priority_offering', (int) $row['id'], false, $inTrash); ?>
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
  <div class="form-card-header"><?= $editRow ? 'Edit' : 'Add' ?> Priority Offering</div>
  <div class="form-card-body">
    <form method="POST" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRF()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) ($editRow['id'] ?? 0) ?>">
      <input type="hidden" name="existing_image_path" value="<?= escHtml((string) ($editRow['image_path'] ?? '')) ?>">
      <div class="col-md-8"><label class="form-label">Title *</label><input name="title" class="form-control" required value="<?= escHtml((string) ($editRow['title'] ?? '')) ?>"></div>
      <div class="col-md-4"><label class="form-label">Sort order</label><input type="number" name="sort_order" class="form-control" value="<?= (int) ($editRow['sort_order'] ?? 0) ?>"></div>
      <div class="col-md-4"><label class="form-label">Icon class</label><input name="icon_class" class="form-control" value="<?= escHtml((string) ($editRow['icon_class'] ?? 'fa-cubes')) ?>"></div>
      <div class="col-md-4"><label class="form-label">Image (optional)</label><input type="file" name="image_path" class="form-control" accept="image/*"></div>
      <div class="col-md-4"><label style="display:flex;gap:.5rem;align-items:center;margin-top:1.75rem"><input type="checkbox" name="is_active" value="1" <?= !isset($editRow['is_active']) || $editRow['is_active'] ? 'checked' : '' ?>> Active</label></div>
      <div class="col-12"><label class="form-label">Short description</label><textarea name="short_description" class="form-control" rows="3"><?= escHtml((string) ($editRow['short_description'] ?? '')) ?></textarea></div>
      <div class="col-md-6"><label class="form-label">CTA label (optional)</label><input name="cta_label" class="form-control" value="<?= escHtml((string) ($editRow['cta_label'] ?? '')) ?>"></div>
      <div class="col-md-6"><label class="form-label">CTA URL (optional)</label><input name="cta_url" class="form-control" value="<?= escHtml((string) ($editRow['cta_url'] ?? '')) ?>"></div>
      <div class="col-12"><button class="btn-submit" type="submit">Save</button><a href="<?= adminUrl('admin/blockchain-priority-offerings.php') ?>" class="btn-cancel ms-2">Back</a></div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php renderAdminPageEnd(); ?>

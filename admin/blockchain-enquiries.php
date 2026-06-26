<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/../includes/admin-init.php';
require_once __DIR__ . '/../includes/admin-users.php';
requireAdminLogin();

$msg = '';
$msgType = 'success';
$viewId = (int) ($_GET['view'] ?? 0);
$statusFilter = sanitize($_GET['status'] ?? 'active');
if (!in_array($statusFilter, ['active', 'deleted'], true)) {
    $statusFilter = 'active';
}
$searchQ = trim((string) ($_GET['q'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $id = (int) ($_POST['id'] ?? 0);
    $newStatus = sanitize($_POST['status'] ?? 'New');
    $notes = trim((string) ($_POST['admin_notes'] ?? ''));

    if ($id > 0 && updateBlockchainProjectEnquiry($id, $newStatus, $notes)) {
        $msg = 'Enquiry updated.';
        $viewId = $id;
    } else {
        $msg = 'Invalid request.';
        $msgType = 'error';
    }
}

$viewRow = $viewId > 0 ? getBlockchainProjectEnquiryById($viewId) : null;
$rows = adminFetchBlockchainProjectEnquiries(['status' => $statusFilter, 'q' => $searchQ, 'limit' => 300]);
$statusOptions = blockchainEnquiryStatusOptions();

renderAdminPageStart('Blockchain Project Enquiries', 'blockchain-enquiries', 'fa-file-contract');
?>

<?php if ($msg): ?><div class="alert alert-<?= $msgType === 'error' ? 'error' : 'success' ?>"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<?php if ($viewRow):
    $inTrash = adminUserRecordStatus($viewRow) === 'deleted';
?>
<div class="section-card">
  <div class="section-card-header" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between">
    <span>Blockchain enquiry #<?= (int) $viewRow['id'] ?> — <?= htmlspecialchars((string) $viewRow['project_type']) ?></span>
    <?php adminRenderUserStatusBadge($viewRow); ?>
  </div>
  <div class="section-card-body">
    <div class="detail-grid">
      <div class="detail-item"><label>Name</label><span><?= htmlspecialchars((string) $viewRow['full_name']) ?></span></div>
      <div class="detail-item"><label>Company</label><span><?= htmlspecialchars((string) ($viewRow['company_name'] ?: '—')) ?></span></div>
      <div class="detail-item"><label>Email</label><span><a href="mailto:<?= htmlspecialchars((string) $viewRow['email']) ?>" class="btn-sm-link"><?= htmlspecialchars((string) $viewRow['email']) ?></a></span></div>
      <div class="detail-item"><label>Phone</label><span><?= htmlspecialchars((string) $viewRow['phone']) ?></span></div>
      <div class="detail-item"><label>Country</label><span><?= htmlspecialchars((string) ($viewRow['country'] ?: '—')) ?></span></div>
      <div class="detail-item"><label>Project type</label><span><?= htmlspecialchars((string) $viewRow['project_type']) ?></span></div>
      <div class="detail-item"><label>Industry</label><span><?= htmlspecialchars((string) ($viewRow['industry'] ?: '—')) ?></span></div>
      <div class="detail-item"><label>Budget</label><span><?= htmlspecialchars((string) ($viewRow['budget_range'] ?: '—')) ?></span></div>
      <div class="detail-item"><label>Timeline</label><span><?= htmlspecialchars((string) ($viewRow['timeline'] ?: '—')) ?></span></div>
      <div class="detail-item"><label>Preferred contact</label><span><?= htmlspecialchars((string) ($viewRow['preferred_contact_method'] ?: '—')) ?></span></div>
      <div class="detail-item"><label>Status</label><span><?= htmlspecialchars((string) $viewRow['status']) ?></span></div>
      <div class="detail-item"><label>Submitted</label><span><?= date('d M Y, h:i A', strtotime((string) $viewRow['created_at'])) ?></span></div>
      <div class="detail-item"><label>Updated</label><span><?= !empty($viewRow['updated_at']) ? date('d M Y, h:i A', strtotime((string) $viewRow['updated_at'])) : '—' ?></span></div>
    </div>
    <p style="font-size:0.82rem;color:var(--cyber-muted);margin:1rem 0 0.35rem">Project details</p>
    <div class="msg-body mb-3"><?= nl2br(htmlspecialchars((string) $viewRow['project_details'])) ?></div>
    <?php if (!empty($viewRow['attachment_path'])): ?>
    <p><a href="<?= htmlspecialchars(url((string) $viewRow['attachment_path'])) ?>" class="btn-sm-link" target="_blank" rel="noopener"><i class="fas fa-paperclip me-1"></i><?= htmlspecialchars((string) ($viewRow['attachment_original'] ?: 'Download attachment')) ?></a></p>
    <?php endif; ?>

    <form method="POST" class="mt-3">
      <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
      <input type="hidden" name="id" value="<?= (int) $viewRow['id'] ?>">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <?php foreach ($statusOptions as $opt): ?>
            <option value="<?= htmlspecialchars($opt) ?>"<?= ((string) $viewRow['status'] === $opt) ? ' selected' : '' ?>><?= htmlspecialchars($opt) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Admin notes (internal)</label>
          <input type="text" name="admin_notes" class="form-control" value="<?= htmlspecialchars((string) ($viewRow['admin_notes'] ?? '')) ?>" placeholder="Follow-up notes">
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn-submit w-100"><i class="fas fa-save me-1"></i>Save</button>
        </div>
      </div>
    </form>

    <div class="mt-3">
      <?php renderAdminRecordActions('blockchain_project_enquiry', (int) $viewRow['id'], false, $inTrash); ?>
      <a href="<?= adminUrl('admin/blockchain-enquiries.php?status=' . rawurlencode($statusFilter)) ?>" class="btn-cancel ms-2">← Back</a>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="section-card">
  <div class="section-card-header">All blockchain project enquiries (<?= count($rows) ?> shown)</div>
  <div class="section-card-body">
    <p style="font-size:0.85rem;color:var(--cyber-muted);margin-bottom:1rem">Submissions from <code>start-blockchain-project.php</code>.</p>
    <?php renderAdminListToolbar('admin/blockchain-enquiries.php', $statusFilter, $searchQ, [
        'active'  => 'Active',
        'deleted' => 'Deleted',
    ]); ?>
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr><th>Status</th><th>Date</th><th>Name</th><th>Company</th><th>Email</th><th>Phone</th><th>Project Type</th><th>Budget</th><th>Lead Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
          <tr><td colspan="10" style="color:var(--cyber-muted)">No blockchain project enquiries yet.</td></tr>
          <?php else: foreach ($rows as $r):
            $inTrash = adminUserRecordStatus($r) === 'deleted';
          ?>
          <tr<?= renderAdminRecordRowAttrs('blockchain_project_enquiry', (int) $r['id'], false) ?>>
            <td><?php adminRenderUserStatusBadge($r); ?></td>
            <td style="white-space:nowrap"><?= date('d M Y', strtotime((string) $r['created_at'])) ?></td>
            <td><?= htmlspecialchars((string) $r['full_name']) ?></td>
            <td><?= htmlspecialchars((string) ($r['company_name'] ?: '—')) ?></td>
            <td><?= htmlspecialchars((string) $r['email']) ?></td>
            <td><?= htmlspecialchars((string) $r['phone']) ?></td>
            <td><?= htmlspecialchars((string) $r['project_type']) ?></td>
            <td><?= htmlspecialchars((string) ($r['budget_range'] ?: '—')) ?></td>
            <td><?= htmlspecialchars((string) $r['status']) ?></td>
            <td>
              <a href="<?= adminUrl('admin/blockchain-enquiries.php?view=' . (int) $r['id']) ?>" class="btn-sm-link">View</a>
              <?php renderAdminRecordActions('blockchain_project_enquiry', (int) $r['id'], false, $inTrash); ?>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php renderAdminPageEnd(); ?>

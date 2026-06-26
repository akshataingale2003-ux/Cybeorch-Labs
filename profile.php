<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/student-layout.php';

$ctx = studentContext();
$user = $ctx['user'];
$profilePhotoExists = !empty($user['profile_pic']) && userProfileImageUrl($user['profile_pic']) !== null;
$uploadButtonLabel = $profilePhotoExists ? 'Change Photo' : 'Upload Photo';

$profileFlash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $profileFlash = ['type' => 'error', 'message' => 'Invalid request. Please try again.'];
    } elseif (isset($_POST['photo_action']) && $_POST['photo_action'] === 'remove') {
        $result = deleteUserProfileImage((int) $user['id']);
        $profileFlash = ['type' => $result['ok'] ? 'success' : 'error', 'message' => $result['message']];
        if ($result['ok']) {
            $user = db()->fetchOne('SELECT * FROM users WHERE id = ?', [(int) $user['id']]);
            $profilePhotoExists = false;
            $uploadButtonLabel = 'Upload Photo';
        }
    } elseif (!isset($_FILES['profile_image']) || empty($_FILES['profile_image']['name'])) {
        $profileFlash = ['type' => 'error', 'message' => 'Please choose an image to upload.'];
    } else {
        $result = storeUserProfileImage((int) $user['id'], $_FILES['profile_image']);
        $profileFlash = ['type' => $result['ok'] ? 'success' : 'error', 'message' => $result['message']];
        if ($result['ok']) {
            $user = db()->fetchOne('SELECT * FROM users WHERE id = ?', [(int) $user['id']]);
            $profilePhotoExists = !empty($user['profile_pic']) && userProfileImageUrl($user['profile_pic']) !== null;
            $uploadButtonLabel = $profilePhotoExists ? 'Change Photo' : 'Upload Photo';
        }
    }
}

renderStudentHead('Profile');
renderStudentSidebar('profile', $ctx);
?>
<main class="main">
  <?php renderPortalTopbar('Profile'); ?>
  <div class="content">
    <div class="card-panel profile-card">
      <?php if ($profileFlash): ?>
      <div class="alert alert-<?= $profileFlash['type'] ?>" role="alert" style="margin-bottom:1rem;">
        <?= htmlspecialchars($profileFlash['message']) ?>
      </div>
      <?php endif; ?>
      <div class="profile-card-row">
        <div class="profile-avatar-preview">
          <?php if (!empty($user['profile_pic']) && userProfileImageUrl($user['profile_pic']) !== null): ?>
            <img src="<?= htmlspecialchars(userProfileImageUrl($user['profile_pic'])) ?>" alt="<?= htmlspecialchars($user['full_name']) ?> profile image">
          <?php else: ?>
            <span><?= htmlspecialchars(strtoupper(substr(trim($user['full_name']), 0, 1))) ?></span>
          <?php endif; ?>
        </div>
        <div class="profile-card-info">
          <h2><?= htmlspecialchars($user['full_name']) ?></h2>
          <p class="profile-caption">Update your profile image and keep your account secure.</p>
          <div class="photo-action-row">
            <form method="POST" enctype="multipart/form-data" class="profile-upload-form">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRF()) ?>">
              <label class="visually-hidden" for="profileImageInput">Choose profile photo</label>
              <input type="file" name="profile_image" id="profileImageInput" accept="image/jpeg,image/png,image/webp" class="form-control file-input-inline">
              <button type="submit" class="btn-submit btn-upload-photo"><?= htmlspecialchars($uploadButtonLabel) ?></button>
            </form>
            <?php if ($profilePhotoExists): ?>
            <form method="POST" class="profile-remove-form">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRF()) ?>">
              <input type="hidden" name="photo_action" value="remove">
              <button type="submit" class="btn-submit btn-remove-photo" onclick="return confirm('Are you sure you want to remove your profile photo?');">Remove Photo</button>
            </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <hr style="border-color:rgba(255,255,255,0.08);margin:1.5rem 0;">
      <div class="profile-details-grid">
        <div>
          <p class="detail-label">Name</p>
          <p><?= htmlspecialchars($user['full_name']) ?></p>
        </div>
        <div>
          <p class="detail-label">Email</p>
          <p><?= htmlspecialchars($user['email']) ?></p>
        </div>
        <div>
          <p class="detail-label">Phone</p>
          <p><?= htmlspecialchars($user['phone'] ?? '—') ?></p>
        </div>
        <div>
          <p class="detail-label">Referral code</p>
          <p><?= htmlspecialchars($user['referral_code'] ?? '—') ?></p>
        </div>
        <div style="grid-column:1/-1;">
          <p class="detail-label">Member since</p>
          <p><?= date('d M Y', strtotime($user['created_at'])) ?></p>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderStudentLayoutEnd(); ?>

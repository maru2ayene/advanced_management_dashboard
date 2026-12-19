<?php
require_once __DIR__ . '/../config.php';
require_login();

$pdo = db();
$uid = (int)current_user()['id'];
$errors = [];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'profile';

    if ($action === 'profile') {
        $full  = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($full === '') $errors[] = 'Full name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';

        if (!$errors) {
            try {
                $pdo->prepare('UPDATE users SET full_name=?, email=? WHERE id=?')->execute([$full, $email, $uid]);
                $pdo->prepare('INSERT INTO profiles (user_id, phone, address, job_title, website, biography)
                               VALUES (?,?,?,?,?,?)
                               ON DUPLICATE KEY UPDATE phone=VALUES(phone), address=VALUES(address),
                               job_title=VALUES(job_title), website=VALUES(website), biography=VALUES(biography)')
                    ->execute([
                        $uid,
                        trim($_POST['phone'] ?? '') ?: null,
                        trim($_POST['address'] ?? '') ?: null,
                        trim($_POST['job_title'] ?? '') ?: null,
                        trim($_POST['website'] ?? '') ?: null,
                        trim($_POST['biography'] ?? '') ?: null,
                    ]);
                $_SESSION['user']['name']  = $full;
                $_SESSION['user']['email'] = $email;
                log_activity('Profile update', 'Profile details updated');
                header('Location: ' . url('modules/profile.php') . '?saved=1');
                exit;
            } catch (PDOException $e) {
                $errors[] = ((int)($e->errorInfo[1] ?? 0) === 1062)
                    ? 'That email address is already used by another account.'
                    : 'Could not save your profile. Please try again.';
            }
        }
    }

    if ($action === 'password') {
        $cur = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $con = $_POST['confirm_password'] ?? '';
        $st = $pdo->prepare('SELECT password_hash FROM users WHERE id=?');
        $st->execute([$uid]);
        $hash = $st->fetchColumn();

        if (!$hash || !password_verify($cur, $hash)) $errors[] = 'Current password is incorrect.';
        elseif (strlen($new) < 8)                    $errors[] = 'New password must be at least 8 characters.';
        elseif ($new !== $con)                       $errors[] = 'New password and confirmation do not match.';
        else {
            $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $uid]);
            log_activity('Password change', 'Password updated');
            header('Location: ' . url('modules/profile.php') . '?pw=1');
            exit;
        }
    }
}

$st = $pdo->prepare('SELECT u.full_name, u.email, p.phone, p.address, p.job_title, p.website, p.biography, p.avatar
                     FROM users u LEFT JOIN profiles p ON p.user_id = u.id WHERE u.id = ?');
$st->execute([$uid]);
$profile = $st->fetch() ?: [];

require __DIR__ . '/../includes/header.php';
?>
<div class="module-head"><div><p class="eyebrow">YOUR ACCOUNT</p><h1>My Profile</h1><p>Update your photo, details and password.</p></div></div>

<?php if (isset($_GET['saved'])): ?><div class="alert success">Profile saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['pw'])): ?><div class="alert success">Password changed successfully.</div><?php endif; ?>
<?php if ($errors): ?><div class="alert danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

<?php
$av = $_GET['avatar'] ?? '';
$avMsgs = ['ok' => ['success', 'Photo updated.'], 'toolarge' => ['danger', 'Photo is too large (max 2 MB).'],
           'badtype' => ['danger', 'Only JPG, PNG or WEBP images are allowed.'], 'error' => ['danger', 'Upload failed. Please try again.']];
if (isset($avMsgs[$av])): ?><div class="alert <?= $avMsgs[$av][0] ?>"><?= e($avMsgs[$av][1]) ?></div><?php endif; ?>

<div class="panel" style="margin-bottom:20px">
  <div class="panel-heading"><div><h2>Profile photo</h2><p class="muted">JPG, PNG or WEBP, up to 2 MB.</p></div></div>
  <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap">
    <?php if (!empty($profile['avatar'])): ?>
      <img src="<?= e(url('modules/avatar.php?u=' . $uid . '&v=' . $profile['avatar'])) ?>" alt="Profile photo" style="width:96px;height:96px;border-radius:50%;object-fit:cover;display:block">
    <?php else: ?>
      <div class="avatar" style="width:96px;height:96px;font-size:34px"><?= e(strtoupper(substr($profile['full_name'] ?? 'U', 0, 1))) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('modules/upload_avatar.php')) ?>" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp" required>
      <div style="margin-top:10px"><button class="btn primary">Upload photo</button></div>
    </form>
  </div>
</div>

<div class="panel" style="margin-bottom:20px">
  <div class="panel-heading"><div><h2>Personal details</h2></div></div>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="profile">
    <div class="form-grid">
      <div class="field"><label>Full name *</label><input name="full_name" required value="<?= e($profile['full_name'] ?? '') ?>"></div>
      <div class="field"><label>Email *</label><input type="email" name="email" required value="<?= e($profile['email'] ?? '') ?>"></div>
      <div class="field"><label>Phone</label><input name="phone" value="<?= e($profile['phone'] ?? '') ?>"></div>
      <div class="field"><label>Job title</label><input name="job_title" value="<?= e($profile['job_title'] ?? '') ?>"></div>
      <div class="field"><label>Address</label><input name="address" value="<?= e($profile['address'] ?? '') ?>"></div>
      <div class="field"><label>Website</label><input type="url" name="website" value="<?= e($profile['website'] ?? '') ?>"></div>
      <div class="field full-span"><label>Biography</label><textarea name="biography"><?= e($profile['biography'] ?? '') ?></textarea></div>
    </div>
    <div class="form-actions"><button class="btn primary">Save changes</button></div>
  </form>
</div>

<div class="panel">
  <div class="panel-heading"><div><h2>Change password</h2><p class="muted">Use at least 8 characters.</p></div></div>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="password">
    <div class="form-grid">
      <div class="field"><label>Current password *</label><input type="password" name="current_password" required></div>
      <div class="field"><label>New password *</label><input type="password" name="new_password" minlength="8" required></div>
      <div class="field"><label>Confirm new password *</label><input type="password" name="confirm_password" minlength="8" required></div>
    </div>
    <div class="form-actions"><button class="btn primary">Update password</button></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
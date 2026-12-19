<?php
require_once __DIR__ . '/../config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('modules/profile.php'));
    exit;
}
verify_csrf();

function back(string $status): void {
    header('Location: ' . url('modules/profile.php') . '?avatar=' . $status);
    exit;
}

$file = $_FILES['avatar'] ?? null;
if (!$file || $file['error'] !== UPLOAD_ERR_OK) back('error');
if ($file['size'] > 2 * 1024 * 1024) back('toolarge');

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) back('badtype');

$dir = __DIR__ . '/../uploads/avatars';
if (!is_dir($dir)) mkdir($dir, 0755, true);
$deny = $dir . '/.htaccess';
if (!file_exists($deny)) {
    file_put_contents($deny, "<FilesMatch \"\\.(php|phtml|phar|html|htm)$\">\n  Require all denied\n</FilesMatch>\n");
}

$uid  = (int)current_user()['id'];
$name = 'u' . $uid . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) back('error');

$st = db()->prepare('SELECT avatar FROM profiles WHERE user_id=?');
$st->execute([$uid]);
$old = $st->fetchColumn();
if ($old && is_file($dir . '/' . basename($old))) @unlink($dir . '/' . basename($old));

db()->prepare('INSERT INTO profiles (user_id, avatar) VALUES (?,?) ON DUPLICATE KEY UPDATE avatar=VALUES(avatar)')
    ->execute([$uid, $name]);

log_activity('Profile photo', 'Profile photo updated');
back('ok');
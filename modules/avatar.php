<?php
require_once __DIR__ . '/../config.php';
require_login();

$uid = (int)($_GET['u'] ?? 0);
$st = db()->prepare('SELECT avatar FROM profiles WHERE user_id=?');
$st->execute([$uid]);
$file = basename((string)$st->fetchColumn());
$path = __DIR__ . '/../uploads/avatars/' . $file;

if (!$file || !is_file($path)) {
    http_response_code(404);
    exit;
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, max-age=3600');
readfile($path);
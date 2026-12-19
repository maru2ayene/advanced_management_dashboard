<?php
require_once __DIR__.'/../config.php';require_login();if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: profile.php');exit;}verify_csrf();
$st=db()->prepare('SELECT password_hash FROM users WHERE id=?');$st->execute([current_user()['id']]);$hash=$st->fetchColumn();
if(!password_verify($_POST['current_password']??'',$hash)||strlen($_POST['new_password']??'')<8){header('Location: profile.php?password_error=1');exit;}
db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($_POST['new_password'],PASSWORD_DEFAULT),current_user()['id']]);log_activity('Password change','User changed their password');header('Location: profile.php?password_changed=1');exit;

<?php
require_once __DIR__ . '/config.php';
if (current_user()) { header('Location: ' . url('dashboard.php')); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $stmt = db()->prepare("SELECT u.*, r.name AS role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email=? LIMIT 1");
    $stmt->execute([$email]); $user = $stmt->fetch();
    if ($user && $user['status'] === 'Active' && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role']];
        db()->prepare('UPDATE users SET last_login=NOW() WHERE id=?')->execute([$user['id']]);
        log_activity('Login','Successful sign in');
        header('Location: ' . url('dashboard.php')); exit;
    }
    $error = 'Invalid email or password, or this account is suspended.'; // translated on output
}
?>
<?php i18n_start(); ?>
<!doctype html><html lang="<?=e(lang())?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in | <?=e(APP_NAME)?></title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page lang-<?=e(lang())?>"><main class="login-card"><div class="lang-switch login-lang"><a href="<?=e(lang_url('en'))?>" class="<?=lang()==='en'?'active':''?>">EN</a><a href="<?=e(lang_url('am'))?>" class="<?=lang()==='am'?'active':''?>">አማ</a></div><div class="brand-mark">N</div><p class="eyebrow">WORKSPACE PLATFORM</p><h1>Welcome back</h1><p class="muted">Sign in to continue to your workspace.</p>
<?php if($error): ?><div class="alert danger"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email address</label><input type="email" name="email" required value="<?=e($_POST['email']??'')?>"><label>Password</label><input type="password" name="password" required><button class="btn primary full">Sign in</button></form>
</main></body></html>

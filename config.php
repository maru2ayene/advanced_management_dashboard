<?php
define('APP_NAME', 'Nexa Workspace');
define('BASE_URL', '/advanced_management_dashboard'); // must match your htdocs folder name
define('GITHUB_URL', 'https://github.com/maru2ayene/advanced_management_dashboard');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'advanced_dashboard');
define('DB_USER', 'root');
define('DB_PASS', 'NewPass123');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            die('Database connection unavailable. Check database configuration.');
        }
    }
    return $pdo;
}

function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        header('Location: ' . url('login.php'));
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || $sent === '' || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        exit(t('Invalid or expired form token. Go back, refresh and try again.'));
    }
}

function log_activity(string $action, string $details = ''): void {
    try {
        $uid = current_user()['id'] ?? null;
        db()->prepare('INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?,?,?,?)')
            ->execute([$uid, $action, $details, $_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
function require_roles(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('<h2>' . e(t('403 - Access denied')) . '</h2><p>' . e(t('Your role does not have permission to view this page.')) . '</p><a href="' . e(url('dashboard.php')) . '">' . e(t('Back to dashboard')) . '</a>');
    }
}

function has_role(array $roles): bool {
    return in_array(current_user()['role'] ?? '', $roles, true);
}

function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

function flash(?string $message = null, string $type = 'success') {
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function can_manage(): bool {
    return in_array(current_user()['role'] ?? '', ['Super Administrator', 'Administrator', 'Manager'], true);
}

// English / Amharic language support
require_once __DIR__ . '/includes/i18n.php';

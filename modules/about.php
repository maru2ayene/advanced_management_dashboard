<?php
require_once __DIR__ . '/../config.php';
require_login();

// Set your repository link in config.php:  define('GITHUB_URL', 'https://github.com/yourname/yourrepo');
$github = defined('GITHUB_URL') ? GITHUB_URL : '';
$ghOk = (bool)preg_match('#^https://(www\.)?github\.com/[A-Za-z0-9._-]+(/[A-Za-z0-9._-]+)?(/.*)?$#', $github);

$features = [
    ['Authentication & roles', 'Secure sign in with six roles: Super Administrator, Administrator, Manager, Editor, Employee and Viewer.'],
    ['User management', 'Create, update and manage accounts and their access level.'],
    ['Projects & tasks', 'Plan projects, assign tasks to team members and track status, priority and due dates.'],
    ['Employees & departments', 'Keep records of staff, designations and departments.'],
    ['Finance', 'Record income and expenses and see the financial overview on the dashboard.'],
    ['Files, messages & calendar', 'Upload files, send messages to colleagues and schedule events.'],
    ['Notifications & activity logs', 'Stay informed and keep an audit trail of important actions.'],
    ['Reports, search & support', 'Generate reports, search across the workspace and raise support tickets.'],
];
$tech = ['PHP 8', 'MySQL / MariaDB', 'Apache (XAMPP)', 'PDO prepared statements', 'Chart.js', 'Lucide icons'];

require __DIR__ . '/../includes/header.php';
?>
<div class="module-head"><div><p class="eyebrow">ABOUT THE PROJECT</p><h1>About <?= e(APP_NAME) ?></h1>
<p>A management dashboard for running teams, projects and daily operations from one place.</p></div></div>

<div class="panel" style="margin-bottom:20px">
  <div class="panel-heading"><div><h2>Project description</h2></div></div>
  <p><?= e(APP_NAME) ?> is a web-based Advanced Management Dashboard built with PHP and MySQL. It brings together
  user administration, project and task tracking, employee records, finance, file storage, messaging, calendar events,
  reports and support in a single workspace. Access is controlled by roles, so each person only sees and does what
  their role allows, and important actions are written to an activity log.</p>
  <p class="muted">Goal: give small and medium teams a clear, organised and secure place to plan work, manage people and follow progress.</p>
</div>

<div class="panel" style="margin-bottom:20px">
  <div class="panel-heading"><div><h2>Main features</h2></div></div>
  <div class="form-grid">
    <?php foreach ($features as [$name, $text]): ?>
      <div class="field"><b><?= e($name) ?></b><p class="muted" style="margin:4px 0 0"><?= e($text) ?></p></div>
    <?php endforeach; ?>
  </div>
</div>

<div class="panel" style="margin-bottom:20px">
  <div class="panel-heading"><div><h2>Technology</h2></div></div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <?php foreach ($tech as $t): ?><span class="pill"><?= e($t) ?></span><?php endforeach; ?>
  </div>
</div>

<div class="panel">
  <div class="panel-heading"><div><h2>Source code</h2><p class="muted">This project is connected to GitHub.</p></div></div>
  <?php if ($ghOk): ?>
    <a class="btn primary" href="<?= e($github) ?>" target="_blank" rel="noopener noreferrer">View on GitHub</a>
  <?php else: ?>
    <p class="muted">GitHub link not set yet. Add <code>define('GITHUB_URL', 'https://github.com/maru2ayene/advanced_management_dashboard');</code> to config.php.</p>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
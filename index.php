<?php
require_once __DIR__ . '/config.php';
require_login();
header('Location: ' . url('dashboard.php'));
exit;

<?php
// Shared, allow-listed CRUD renderer. Each module supplies its own fixed configuration.
require_once __DIR__ . '/../config.php';
require_login();

if (!function_exists('can_manage')) {
    function can_manage(): bool {
        return in_array(current_user()['role'] ?? '', ['Super Administrator', 'Administrator', 'Manager'], true);
    }
}

function render_crud(array $cfg): void {
    $pdo    = db();
    $table  = $cfg['table'];
    $fields = $cfg['fields'];
    $title  = $cfg['title'];

    $allowedTables = ['users','projects','tasks','employees','departments','transactions','events','support_tickets','invoices'];
    if (!in_array($table, $allowedTables, true)) exit('Unsupported module.');

    // Fields that point to another table are shown as dropdowns of real records.
    $fkMap = [
        'assigned_to'   => ['users', 'full_name'],
        'owner_id'      => ['users', 'full_name'],
        'user_id'       => ['users', 'full_name'],
        'created_by'    => ['users', 'full_name'],
        'project_id'    => ['projects', 'name'],
        'department_id' => ['departments', 'name'],
    ];

    $errors = [];
    $edit   = null;

    if (isset($_GET['edit'])) {
        $st = $pdo->prepare("SELECT * FROM `$table` WHERE id=?");
        $st->execute([(int)$_GET['edit']]);
        $edit = $st->fetch() ?: null;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $action = $_POST['action'] ?? 'save';
        $id     = (int)($_POST['id'] ?? 0);

        if ($action === 'delete') {
            if (!can_manage()) { http_response_code(403); exit(t('Permission denied')); }
            try {
                $st = $pdo->prepare("DELETE FROM `$table` WHERE id=?");
                $st->execute([$id]);
                log_activity('Delete ' . $title, 'Record #' . $id . ' deleted');
                header('Location: ' . $_SERVER['PHP_SELF'] . '?deleted=1');
                exit;
            } catch (PDOException $e) {
                $errors[] = 'This record cannot be deleted because other records depend on it.';
            }
        } else {
            $values = [];
            foreach ($fields as $key => $meta) {
                $v = trim((string)($_POST[$key] ?? ''));
                if (($meta['required'] ?? false) && $v === '') $errors[] = t('%s is required.', t($meta['label']));
                if (($meta['type'] ?? '') === 'number' && $v !== '' && !is_numeric($v)) $errors[] = t('%s must be numeric.', t($meta['label']));
                $values[$key] = $v === '' ? null : $v;
            }

            // Fill in "who created it" automatically when the form does not ask for it.
            if (!$id) {
                if (in_array($table, ['tasks', 'events', 'transactions'], true) && !array_key_exists('created_by', $values)) {
                    $values['created_by'] = current_user()['id'];
                }
                if ($table === 'projects' && !array_key_exists('owner_id', $values)) {
                    $values['owner_id'] = current_user()['id'];
                }
                if ($table === 'support_tickets' && !array_key_exists('user_id', $values)) {
                    $values['user_id'] = current_user()['id'];
                }
            }

            if (!$errors) {
                try {
                    if ($id) {
                        $sets = implode(',', array_map(fn($k) => "`$k`=?", array_keys($values)));
                        $stmt = $pdo->prepare("UPDATE `$table` SET $sets WHERE id=?");
                        $stmt->execute([...array_values($values), $id]);
                        if ($table === 'tasks' && !empty($values['assigned_to']) && (int)$values['assigned_to'] !== (int)current_user()['id']) {
    $pdo->prepare('INSERT INTO notifications (user_id, title, body) VALUES (?,?,?)')
        ->execute([$values['assigned_to'], 'New task assigned', $values['title']]);
}
                        log_activity('Update ' . $title, 'Record #' . $id . ' updated');
                    } else {
                        $keys  = array_keys($values);
                        $cols  = implode(',', array_map(fn($k) => "`$k`", $keys));
                        $marks = implode(',', array_fill(0, count($keys), '?'));
                        $stmt  = $pdo->prepare("INSERT INTO `$table` ($cols) VALUES ($marks)");
                        $stmt->execute(array_values($values));
                        log_activity('Create ' . $title, 'New record created');
                    }
                    header('Location: ' . $_SERVER['PHP_SELF'] . '?saved=1');
                    exit;
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $code = (int)($e->errorInfo[1] ?? 0);
                    if ($code === 1452)      $errors[] = 'One of the selected users/projects/departments does not exist.';
                    elseif ($code === 1062)  $errors[] = 'A record with the same unique value already exists.';
                    else                     $errors[] = 'Could not save the record. Please check your entries.';
                }
            }
            // On error, keep what the user typed so the form is not wiped.
            if ($errors) {
                $edit = array_merge($edit ?? [], $values, ['id' => $id]);
            }
        }
    }

    $rows = $pdo->query("SELECT * FROM `$table` ORDER BY id DESC LIMIT 200")->fetchAll();
    require __DIR__ . '/../includes/header.php';
    ?>
    <div class="module-head"><div><p class="eyebrow">WORKSPACE MODULE</p><h1><?= e($title) ?></h1><p><?= e(t('Manage %s records from one place.', lang() === 'am' ? t($title) : strtolower($title))) ?></p></div></div>

    <?php if (isset($_GET['saved'])): ?><div class="alert success">Record saved successfully.</div>
    <?php elseif (isset($_GET['deleted'])): ?><div class="alert success">Record deleted.</div><?php endif; ?>
    <?php if ($errors): ?><div class="alert danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

    <?php if ($cfg['can_create'] ?? true): ?>
    <div class="panel">
      <div class="panel-heading"><div><h2><?= !empty($edit['id']) ? 'Update record' : 'Create new record' ?></h2><p class="muted">Complete the fields and save your changes.</p></div></div>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">
        <div class="form-grid">
        <?php foreach ($fields as $key => $meta):
            $req  = ($meta['required'] ?? false) ? 'required' : '';
            $cur  = (string)($edit[$key] ?? '');
            $type = $meta['type'] ?? 'text';
        ?>
          <div class="field <?= ($meta['wide'] ?? false) ? 'full-span' : '' ?>">
            <label><?= e(t($meta['label'])) ?><?= $req ? ' *' : '' ?></label>

            <?php if (isset($fkMap[$key])):
                [$ft, $fl] = $fkMap[$key];
                $opts = $pdo->query("SELECT id, `$fl` AS label FROM `$ft` ORDER BY `$fl`")->fetchAll();
            ?>
              <select name="<?= e($key) ?>" <?= $req ?>>
                <option value=""><?= $req ? 'Choose...' : 'None' ?></option>
                <?php foreach ($opts as $o): ?>
                  <option value="<?= e($o['id']) ?>" <?= $cur === (string)$o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php endforeach; ?>
              </select>

            <?php elseif ($type === 'select'): ?>
              <select name="<?= e($key) ?>" <?= $req ?>>
                <option value="">Choose...</option>
                <?php foreach ($meta['options'] as $opt): ?>
                  <option value="<?= e($opt) ?>" <?= $cur === (string)$opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
              </select>

            <?php elseif ($type === 'textarea'): ?>
              <textarea name="<?= e($key) ?>" <?= $req ?>><?= e($cur) ?></textarea>

            <?php else: ?>
              <input type="<?= e($type) ?>" name="<?= e($key) ?>" value="<?= e($cur) ?>" <?= $type === 'number' ? 'step="any"' : '' ?> <?= $req ?>>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
        </div>
        <div class="form-actions">
          <button class="btn primary"><?= !empty($edit['id']) ? 'Update' : 'Save record' ?></button>
          <?php if (!empty($edit['id'])): ?><a class="btn secondary" href="<?= e($_SERVER['PHP_SELF']) ?>">Cancel</a><?php endif; ?>
        </div>
      </form>
    </div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-heading">
        <div><h2><?= e(t('All %s', t($title))) ?></h2><p class="muted"><?= e(t('%d most recent records', count($rows))) ?></p></div>
        <input class="search-input" data-filter="#records" placeholder="Search this table...">
      </div>
      <div class="table-wrap">
        <table id="records">
          <thead><tr><th>#</th><?php foreach ($fields as $meta): ?><th><?= e(t($meta['label'])) ?></th><?php endforeach; ?><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= e($r['id']) ?></td>
              <?php foreach ($fields as $key => $meta): ?><td><?= e($r[$key] ?? '—') ?></td><?php endforeach; ?>
              <td>
                <a class="action-link" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
                <?php if (can_manage()): ?>
                  <form method="post" style="display:inline" onsubmit="return confirm('Delete this record?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="action-link delete" style="border:0;background:none;cursor:pointer">Delete</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?><tr><td colspan="<?= count($fields) + 2 ?>">No records yet. Add your first record above.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php require __DIR__ . '/../includes/footer.php';
}
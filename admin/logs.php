<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

require_admin_page();

$action = array_key_exists($_GET['action'] ?? '', LOG_ACTION_LABELS) ? $_GET['action'] : '';
$logs = array_filter(mock_admin_logs(), fn($l) => $action === '' || $l['action'] === $action);

$pageTitle = '操作紀錄';
$adminNav = 'logs';
require __DIR__ . '/../includes/admin_header.php';
?>

<form class="filter-bar panel" method="get" action="logs.php">
    <div class="form-group form-group--inline">
        <label for="action">動作</label>
        <select id="action" name="action" class="input">
            <option value="">全部</option>
            <?php foreach (LOG_ACTION_LABELS as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $action === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn--primary">篩選</button>
</form>

<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr><th>時間</th><th>操作者</th><th>動作</th><th>對象</th><th>IP</th></tr>
            </thead>
            <tbody>
            <?php if (!$logs): ?>
                <tr><td colspan="5" class="table__empty">沒有符合條件的紀錄</td></tr>
            <?php endif; ?>
            <?php foreach ($logs as $l): ?>
                <tr>
                    <td class="nowrap text-sm"><?= e(fmt_dt($l['created_at'])) ?></td>
                    <td><?= e($l['admin']) ?></td>
                    <td><span class="badge badge--plain"><?= e(LOG_ACTION_LABELS[$l['action']]) ?></span></td>
                    <td><?= e($l['target']) ?></td>
                    <td class="text-sm text-muted"><?= e($l['ip']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

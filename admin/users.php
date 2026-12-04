<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

$me = require_admin_page();

$keyword = trim((string) ($_GET['q'] ?? ''));
$users = array_filter(mock_users(), fn($u) => $keyword === ''
    || mb_stripos($u['account'] . ' ' . $u['nickname'] . ' ' . $u['email'], $keyword) !== false);

$pageTitle = '會員管理';
$adminNav = 'users';
require __DIR__ . '/../includes/admin_header.php';
?>

<form class="filter-bar panel" method="get" action="users.php">
    <div class="form-group form-group--inline form-group--grow">
        <label for="q">搜尋</label>
        <input type="search" id="q" name="q" class="input" value="<?= e($keyword) ?>" placeholder="帳號、暱稱或 Email">
    </div>
    <button type="submit" class="btn btn--primary">搜尋</button>
</form>

<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr><th>帳號</th><th>暱稱</th><th>Email</th><th>角色</th><th>狀態</th><th>註冊時間</th><th>最後登入</th><th>操作</th></tr>
            </thead>
            <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="8" class="table__empty">找不到符合的會員</td></tr>
            <?php endif; ?>
            <?php foreach ($users as $u):
                $isSelf = $u['id'] === $me['id'];
            ?>
                <tr class="<?= $u['is_active'] ? '' : 'is-disabled' ?>">
                    <td><?= e($u['account']) ?><?= $isSelf ? ' <small class="text-muted">(你)</small>' : '' ?></td>
                    <td><?= e($u['nickname']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= $u['role'] === 'admin' ? '<span class="badge badge--member">管理者</span>' : '<span class="badge badge--plain">會員</span>' ?></td>
                    <td><?= $u['is_active'] ? '<span class="badge badge--active"><span class="dot"></span>啟用</span>' : '<span class="badge badge--status-unpublished">停用</span>' ?></td>
                    <td class="nowrap text-sm"><?= e(fmt_dt($u['created_at'], 'Y/m/d')) ?></td>
                    <td class="nowrap text-sm"><?= $u['last_login_at'] ? e(fmt_dt($u['last_login_at'])) : '<span class="text-muted">從未登入</span>' ?></td>
                    <td>
                        <?php if ($isSelf): ?>
                            <span class="text-muted text-sm">無法操作自己</span>
                        <?php else: ?>
                            <div class="actions">
                                <form method="post" action="<?= e(form_action('admin/user_status.php')) ?>"
                                      <?= $u['is_active'] ? 'data-confirm="停用後此會員將無法登入,確定嗎?"' : '' ?>>
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn btn--xs <?= $u['is_active'] ? 'btn--danger' : 'btn--primary' ?>">
                                        <?= $u['is_active'] ? '停用' : '啟用' ?>
                                    </button>
                                </form>
                                <form method="post" action="<?= e(form_action('admin/user_role.php')) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn btn--outline btn--xs">
                                        <?= $u['role'] === 'admin' ? '取消管理者' : '設為管理者' ?>
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

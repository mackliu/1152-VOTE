<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

require_admin_page();
$stats = admin_dashboard_stats();
$recent = array_slice(admin_polls(), 0, 5);

$pageTitle = '總覽';
$adminNav = 'dashboard';
$topbarActions = '<a class="btn btn--accent" href="poll_form.php">+ 新增投票</a>';
require __DIR__ . '/../includes/admin_header.php';
?>

<section class="stat-grid" aria-label="統計數字">
    <div class="stat">
        <span class="stat__label">投票總數</span>
        <span class="stat__num"><?= number_format($stats['polls']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">進行中</span>
        <span class="stat__num stat__num--success"><?= number_format($stats['active']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">會員數</span>
        <span class="stat__num"><?= number_format($stats['members']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">今日投票數</span>
        <span class="stat__num stat__num--accent"><?= number_format($stats['today_votes']) ?></span>
    </div>
</section>

<section class="panel">
    <div class="panel__head">
        <h2 class="panel__title">最近建立的投票</h2>
        <a href="polls.php">查看全部 →</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr><th>標題</th><th>狀態</th><th>階段</th><th class="num">票數</th><th>建立時間</th></tr>
            </thead>
            <tbody>
            <?php foreach ($recent as $p): ?>
                <tr>
                    <td><a href="poll_form.php?id=<?= $p['id'] ?>"><?= e($p['title']) ?></a></td>
                    <td><?= status_badge($p['status']) ?></td>
                    <td><?= $p['status'] === 'published' ? phase_badge(poll_phase($p)) : '<span class="text-muted">—</span>' ?></td>
                    <td class="num"><?= number_format($p['ballots']) ?></td>
                    <td><?= e(fmt_dt($p['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

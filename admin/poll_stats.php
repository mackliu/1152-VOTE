<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

require_admin_page();

$id = (int) ($_GET['id'] ?? 0);
$poll = find_poll($id);
if (!$poll) {
    render_not_found();
}

$results = build_results(poll_options($id), $poll['ballots']);
$myOptionIds = [];
$split = poll_voter_split($poll);
$daily = poll_daily_votes($poll);
$dailyMax = $daily ? max(1, max(array_column($daily, 'votes'))) : 1;

$pageTitle = '投票統計';
$adminNav = 'polls';
$topbarActions = '<a class="btn btn--outline" href="poll_form.php?id=' . $id . '">編輯投票</a>'
    . ' <a class="btn btn--primary" href="' . e(form_action('admin/poll_export.php?id=' . $id)) . '">⬇ 匯出 CSV</a>';
require __DIR__ . '/../includes/admin_header.php';
?>

<a class="back-link" href="polls.php">← 回投票管理</a>

<section class="panel">
    <div class="badges">
        <?= status_badge($poll['status']) ?>
        <?php if ($poll['status'] === 'published'): ?><?= phase_badge(poll_phase($poll)) ?><?php endif; ?>
        <?= access_badge($poll['access_type']) ?>
        <?= choice_badge($poll) ?>
        <span class="badge badge--plain">結果:<?= e(VISIBILITY_LABELS[$poll['result_visibility']]) ?></span>
    </div>
    <h2 class="stats-title"><?= e($poll['title']) ?></h2>
    <p class="text-muted">
        投票期間:<?= $poll['start_at'] ? e(fmt_dt($poll['start_at'])) : '上架即開始' ?>
        ~ <?= $poll['end_at'] ? e(fmt_dt($poll['end_at'])) : '不限期' ?>
    </p>
</section>

<section class="stat-grid" aria-label="投票統計">
    <div class="stat">
        <span class="stat__label">總投票人數</span>
        <span class="stat__num"><?= number_format($poll['ballots']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">會員票</span>
        <span class="stat__num"><?= number_format($split['member']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">訪客票</span>
        <span class="stat__num"><?= number_format($split['guest']) ?></span>
    </div>
    <div class="stat">
        <span class="stat__label">選項數</span>
        <span class="stat__num"><?= count($results) ?></span>
    </div>
</section>

<div class="stats-grid">
    <section class="panel">
        <h2 class="panel__title">各選項得票</h2>
        <?php if ($poll['ballots'] === 0): ?>
            <p class="text-muted">尚無投票資料。</p>
        <?php else: ?>
            <?php require __DIR__ . '/../includes/partials/result_bars.php'; ?>
            <?php if ($poll['choice_type'] === 'multiple'): ?>
                <p class="form-hint">※ 複選題百分比以投票人數為分母。</p>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2 class="panel__title">最近 7 天投票數</h2>
        <?php if (!$daily): ?>
            <p class="text-muted">尚無投票資料。</p>
        <?php else: ?>
            <ul class="daily">
                <?php foreach ($daily as $d): ?>
                    <li class="daily__row">
                        <span class="daily__date"><?= e(date('m/d', strtotime($d['date']))) ?></span>
                        <span class="bar bar--thin"><span class="bar__fill" style="--pct: <?= round($d['votes'] / $dailyMax * 100, 1) ?>%"></span></span>
                        <span class="daily__num"><?= number_format($d['votes']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

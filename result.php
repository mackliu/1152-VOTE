<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$poll = find_public_poll($id);
if (!$poll) {
    render_not_found();
}

$user = current_user();
$phase = poll_phase($poll);
$ballot = my_ballot($id);
$canView = can_view_results($poll, $ballot, $user);
$results = build_results(poll_options($id), $poll['ballots']);
$myOptionIds = $ballot['option_ids'] ?? [];

$pageTitle = $poll['title'] . ' 投票結果';
$navActive = $phase === 'ended' ? 'ended' : 'polls';
require __DIR__ . '/includes/header.php';
?>

<a class="back-link" href="<?= e(url('index.php' . ($phase === 'ended' ? '?tab=ended' : ''))) ?>">← 回投票列表</a>

<article class="panel result-panel">
    <header class="result-panel__head">
        <div>
            <div class="badges">
                <?= phase_badge($phase) ?>
                <?= access_badge($poll['access_type']) ?>
                <?= choice_badge($poll) ?>
            </div>
            <h1 class="poll-detail__title"><?= e($poll['title']) ?></h1>
            <p class="text-muted">
                <?= $phase === 'ended' ? '最終結果 · 已於 ' . e(fmt_dt($poll['end_at'])) . ' 截止' : '結果即時更新' ?>
            </p>
        </div>
        <div class="total">
            <span class="total__num"><?= number_format($poll['ballots']) ?></span>
            <span class="total__label">總投票人數</span>
        </div>
    </header>

    <?php if (!$canView): ?>
        <div class="notice notice--primary">
            <strong>🔒 結果尚未公開</strong>
            <p><?= e(results_locked_message($poll)) ?></p>
        </div>
        <?php if (!$ballot && $phase === 'active'): ?>
            <a class="btn btn--accent" href="<?= e(url('poll.php?id=' . $id)) ?>">前往投票</a>
        <?php endif; ?>

    <?php elseif ($poll['ballots'] === 0): ?>
        <div class="empty-state">
            <div class="empty-state__icon" aria-hidden="true">📭</div>
            <p>目前還沒有人投票。</p>
        </div>

    <?php else: ?>
        <?php if ($user && $user['role'] === 'admin' && !can_view_results($poll, $ballot, null)): ?>
            <p class="notice notice--warning">您以管理者身分檢視,一般使用者目前還看不到此結果。</p>
        <?php endif; ?>

        <?php require __DIR__ . '/includes/partials/result_bars.php'; ?>

        <?php if ($poll['choice_type'] === 'multiple'): ?>
            <p class="form-hint">※ 複選題的百分比以投票人數為分母,總和可能超過 100%。</p>
        <?php endif; ?>
    <?php endif; ?>

    <footer class="btn-row result-panel__actions">
        <?php if (!$ballot && $phase === 'active' && $canView): ?>
            <a class="btn btn--accent" href="<?= e(url('poll.php?id=' . $id)) ?>">我也要投票</a>
        <?php endif; ?>
        <a class="btn btn--outline" href="<?= e(url('index.php')) ?>">回投票列表</a>
        <button type="button" class="btn btn--outline js-only" data-copy-url>🔗 複製分享連結</button>
    </footer>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>

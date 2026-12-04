<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

$user = require_login_page();
$history = my_ballot_history();

$pageTitle = '我的投票紀錄';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <h1>我的投票紀錄</h1>
    <p class="text-muted">共參與 <?= count($history) ?> 個投票</p>
</div>

<?php if (!$history): ?>
    <div class="panel empty-state">
        <div class="empty-state__icon" aria-hidden="true">📝</div>
        <h2>還沒有投票紀錄</h2>
        <p>到投票列表找一個有興趣的議題吧!</p>
        <a class="btn btn--accent" href="<?= e(url('index.php')) ?>">去投票</a>
    </div>
<?php else: ?>
    <ul class="history">
        <?php foreach ($history as $h):
            $poll = $h['poll'];
            $phase = poll_phase($poll);
            $canView = can_view_results($poll, ['option_ids' => []], $user);
        ?>
            <li class="panel history__item">
                <div class="history__main">
                    <div class="badges">
                        <?= phase_badge($phase) ?>
                        <?= access_badge($poll['access_type']) ?>
                    </div>
                    <h2 class="history__title"><?= e($poll['title']) ?></h2>
                    <p class="history__choice">
                        我的選擇:
                        <?php foreach ($h['choices'] as $c): ?><span class="chip"><?= e($c) ?></span><?php endforeach; ?>
                    </p>
                    <p class="text-muted history__time">投票時間 <?= e(fmt_dt($h['created_at'])) ?></p>
                </div>
                <div class="history__action">
                    <?php if ($canView): ?>
                        <a class="btn btn--outline btn--sm" href="<?= e(url('result.php?id=' . $poll['id'])) ?>">看結果</a>
                    <?php else: ?>
                        <span class="text-muted" title="<?= e(results_locked_message($poll)) ?>">🔒 結果尚未公布</span>
                    <?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>

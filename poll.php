<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$poll = find_public_poll($id);
if (!$poll) {
    render_not_found();
}

$user = current_user();
$phase = poll_phase($poll);
$options = poll_options($id);
$ballot = my_ballot($id);
[$deadline, $urgent] = deadline_info($poll);
$isMultiple = $poll['choice_type'] === 'multiple';
$needsLogin = $poll['access_type'] === 'member' && !$user;

$pageTitle = $poll['title'];
$navActive = 'polls';
require __DIR__ . '/includes/header.php';
?>

<a class="back-link" href="<?= e(url('index.php')) ?>">← 回投票列表</a>

<article class="panel poll-detail">
    <header class="poll-detail__head">
        <div class="badges">
            <?= phase_badge($phase) ?>
            <?= access_badge($poll['access_type']) ?>
            <?= choice_badge($poll) ?>
        </div>
        <h1 class="poll-detail__title"><?= e($poll['title']) ?></h1>
        <?php if ($poll['description']): ?>
            <p class="poll-detail__desc"><?= nl2br(e($poll['description'])) ?></p>
        <?php endif; ?>
        <ul class="poll-meta">
            <li class="<?= $urgent ? 'is-urgent' : '' ?>"><?= e($deadline) ?></li>
            <?php if ($poll['end_at'] && $phase !== 'ended'): ?>
                <li>截止時間 <?= e(fmt_dt($poll['end_at'])) ?></li>
            <?php endif; ?>
            <li><span aria-hidden="true">👥</span> <?= number_format($poll['ballots']) ?> 人已投票</li>
        </ul>
    </header>

    <?php if ($phase === 'upcoming'): ?>
        <div class="notice notice--warning">
            <strong>投票尚未開始</strong>
            <p>將於 <?= e(fmt_dt($poll['start_at'])) ?> 開放投票,屆時再回來吧!</p>
        </div>
        <ul class="option-preview">
            <?php foreach ($options as $o): ?><li><?= e($o['label']) ?></li><?php endforeach; ?>
        </ul>

    <?php elseif ($phase === 'ended'): ?>
        <div class="notice notice--muted">
            <strong>投票已結束</strong>
            <p>此投票已於 <?= e(fmt_dt($poll['end_at'])) ?> 截止。</p>
        </div>
        <a class="btn btn--primary" href="<?= e(url('result.php?id=' . $id)) ?>">看結果</a>

    <?php elseif ($ballot): ?>
        <?php $chosen = array_filter($options, fn($o) => in_array($o['id'], $ballot['option_ids'], true)); ?>
        <div class="notice notice--success">
            <strong>✓ 您已投過此投票</strong>
            <p>您於 <?= e(fmt_dt($ballot['created_at'])) ?> 投給了:</p>
            <ul class="chip-list">
                <?php foreach ($chosen as $o): ?><li class="chip"><?= e($o['label']) ?></li><?php endforeach; ?>
            </ul>
        </div>
        <a class="btn btn--primary" href="<?= e(url('result.php?id=' . $id)) ?>">看結果</a>

    <?php elseif ($needsLogin): ?>
        <ul class="option-preview">
            <?php foreach ($options as $o): ?><li><?= e($o['label']) ?></li><?php endforeach; ?>
        </ul>
        <div class="notice notice--primary login-prompt">
            <strong>🔒 此投票限會員參與</strong>
            <p>登入會員後即可投票,登入完成會自動回到這一頁。</p>
            <div class="btn-row">
                <a class="btn btn--primary" href="<?= e(url('login.php?redirect=' . rawurlencode('poll.php?id=' . $id))) ?>">登入</a>
                <a class="btn btn--outline" href="<?= e(url('register.php?redirect=' . rawurlencode('poll.php?id=' . $id))) ?>">註冊會員</a>
            </div>
        </div>

    <?php else: ?>
        <form class="vote-form" method="post" action="<?= e(form_action('vote.php')) ?>"
              <?= $isMultiple ? 'data-max-choices="' . (int) $poll['max_choices'] . '"' : '' ?>>
            <?= csrf_field() ?>
            <input type="hidden" name="poll_id" value="<?= $id ?>">

            <fieldset class="option-list">
                <legend class="option-list__legend">
                    <?= $isMultiple ? '請選擇(最多 ' . (int) $poll['max_choices'] . ' 項)' : '請選擇一個選項' ?>
                </legend>
                <?php foreach ($options as $o): ?>
                    <label class="option">
                        <input type="<?= $isMultiple ? 'checkbox' : 'radio' ?>" name="option_ids[]" value="<?= $o['id'] ?>" <?= $isMultiple ? '' : 'required' ?>>
                        <span class="option__mark" aria-hidden="true"></span>
                        <span class="option__label"><?= e($o['label']) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <div class="vote-form__footer">
                <button type="submit" class="btn btn--accent btn--lg">送出投票</button>
                <p class="form-hint">
                    <?php if ($isMultiple): ?>
                        已選 <span data-choice-count>0</span> / <?= (int) $poll['max_choices'] ?> 項 ·
                    <?php endif; ?>
                    投出後無法修改
                </p>
            </div>
        </form>
    <?php endif; ?>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
/** 投票卡片;需要變數 $poll */
$cardPhase = poll_phase($poll);
$cardBallot = my_ballot($poll['id']);
[$cardDeadline, $cardUrgent] = deadline_info($poll);
?>
<article class="poll-card">
    <div class="badges">
        <?= phase_badge($cardPhase) ?>
        <?= access_badge($poll['access_type']) ?>
    </div>
    <h3 class="poll-card__title">
        <a href="<?= e(url('poll.php?id=' . $poll['id'])) ?>"><?= e($poll['title']) ?></a>
    </h3>
    <p class="poll-card__desc"><?= e($poll['description']) ?></p>
    <ul class="poll-card__meta">
        <li class="<?= $cardUrgent ? 'is-urgent' : '' ?>"><?= e($cardDeadline) ?></li>
        <li><span aria-hidden="true">👥</span> <?= number_format($poll['ballots']) ?> 人已投票</li>
    </ul>
    <div class="poll-card__action">
        <?php if ($cardPhase === 'upcoming'): ?>
            <a class="btn btn--outline btn--block" href="<?= e(url('poll.php?id=' . $poll['id'])) ?>">查看詳情</a>
        <?php elseif ($cardPhase === 'ended'): ?>
            <a class="btn btn--outline btn--block" href="<?= e(url('result.php?id=' . $poll['id'])) ?>">看結果</a>
        <?php elseif ($cardBallot): ?>
            <a class="btn btn--outline btn--block" href="<?= e(url('result.php?id=' . $poll['id'])) ?>">已投票 ✓ 看結果</a>
        <?php else: ?>
            <a class="btn btn--accent btn--block" href="<?= e(url('poll.php?id=' . $poll['id'])) ?>">我要投票</a>
        <?php endif; ?>
    </div>
</article>

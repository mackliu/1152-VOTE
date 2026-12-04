<?php
/**
 * 結果長條圖
 * 需要變數:$results(build_results() 的回傳)、$myOptionIds(本人選擇的選項 id,可為空陣列)
 */
?>
<ol class="results">
    <?php foreach ($results as $r):
        $mine = in_array($r['id'], $myOptionIds, true);
    ?>
        <li class="result <?= $r['is_top'] ? 'result--top' : '' ?>">
            <div class="result__head">
                <span class="result__label">
                    <?php if ($r['is_top']): ?><span aria-label="最高票">🏆</span><?php endif; ?>
                    <?= e($r['label']) ?>
                    <?php if ($mine): ?><span class="badge badge--mine">你的選擇</span><?php endif; ?>
                </span>
                <span class="result__num"><strong><?= number_format($r['votes']) ?></strong> 票 · <?= e(number_format($r['pct'], 1)) ?>%</span>
            </div>
            <div class="bar" role="img" aria-label="<?= e($r['label'] . ' ' . $r['pct'] . '%') ?>">
                <div class="bar__fill" style="--pct: <?= e(min(100, $r['pct'])) ?>%"></div>
            </div>
        </li>
    <?php endforeach; ?>
</ol>

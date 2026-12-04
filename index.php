<?php
require __DIR__ . '/includes/bootstrap.php';

$tabs = ['active' => '進行中', 'upcoming' => '即將開始', 'ended' => '已結束'];
$tab = array_key_exists($_GET['tab'] ?? '', $tabs) ? $_GET['tab'] : 'active';
$keyword = trim((string) ($_GET['q'] ?? ''));

$counts = [];
foreach (array_keys($tabs) as $t) {
    $counts[$t] = count(public_polls($t, $keyword));
}
[$polls, $pages, $page] = paginate(public_polls($tab, $keyword), 12);

$pageTitle = $tab === 'ended' ? '已結束的投票' : '投票列表';
$navActive = $tab === 'ended' ? 'ended' : 'polls';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>大家都在投什麼?</h1>
    <p>選一個你關心的議題,投下你的一票</p>
    <form class="search" method="get" action="index.php" role="search">
        <input type="hidden" name="tab" value="<?= e($tab) ?>">
        <label for="q" class="sr-only">搜尋投票</label>
        <input type="search" id="q" name="q" value="<?= e($keyword) ?>" placeholder="🔍 搜尋投票標題…">
        <button type="submit" class="btn btn--primary">搜尋</button>
    </form>
</section>

<nav class="tabs" aria-label="投票分類">
    <?php foreach ($tabs as $key => $label): ?>
        <a href="<?= e(query_url(['tab' => $key, 'page' => null])) ?>"
           class="tabs__item <?= $tab === $key ? 'is-active' : '' ?>"
           <?= $tab === $key ? 'aria-current="page"' : '' ?>>
            <?= e($label) ?> <span class="tabs__count"><?= $counts[$key] ?></span>
        </a>
    <?php endforeach; ?>
</nav>

<?php if ($keyword !== ''): ?>
    <p class="search-summary">
        「<?= e($keyword) ?>」的搜尋結果:共 <?= $counts[$tab] ?> 筆
        · <a href="<?= e(query_url(['q' => null, 'page' => null])) ?>">清除搜尋</a>
    </p>
<?php endif; ?>

<?php if (!$polls): ?>
    <div class="panel empty-state">
        <div class="empty-state__icon" aria-hidden="true">🗳</div>
        <h2><?= $keyword !== '' ? '找不到符合的投票' : '目前沒有' . e($tabs[$tab]) . '的投票' ?></h2>
        <p>過一陣子再回來看看吧!</p>
    </div>
<?php else: ?>
    <div class="poll-grid">
        <?php foreach ($polls as $poll) {
            require __DIR__ . '/includes/partials/poll_card.php';
        } ?>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="分頁">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a href="<?= e(query_url(['page' => $i])) ?>" class="<?= $i === $page ? 'is-current' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

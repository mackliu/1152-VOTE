<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

require_admin_page();

$status = array_key_exists($_GET['status'] ?? '', STATUS_LABELS) ? $_GET['status'] : '';
$keyword = trim((string) ($_GET['q'] ?? ''));
[$polls, $pages, $page] = paginate(admin_polls($status, $keyword), 15);

$pageTitle = '投票管理';
$adminNav = 'polls';
$topbarActions = '<a class="btn btn--accent" href="poll_form.php">+ 新增投票</a>';
require __DIR__ . '/../includes/admin_header.php';
?>

<form class="filter-bar panel" method="get" action="polls.php">
    <div class="form-group form-group--inline">
        <label for="status">狀態</label>
        <select id="status" name="status" class="input">
            <option value="">全部</option>
            <?php foreach (STATUS_LABELS as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group form-group--inline form-group--grow">
        <label for="q">搜尋</label>
        <input type="search" id="q" name="q" class="input" value="<?= e($keyword) ?>" placeholder="投票標題">
    </div>
    <button type="submit" class="btn btn--primary">篩選</button>
    <?php if ($status !== '' || $keyword !== ''): ?>
        <a href="polls.php" class="btn btn--outline">清除</a>
    <?php endif; ?>
</form>

<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>標題</th><th>資格</th><th>狀態</th><th>階段</th><th>投票期間</th><th class="num">票數</th><th>操作</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$polls): ?>
                <tr><td colspan="7" class="table__empty">沒有符合條件的投票</td></tr>
            <?php endif; ?>
            <?php foreach ($polls as $p):
                $hasVotes = $p['ballots'] > 0;
                $isPublished = $p['status'] === 'published';
            ?>
                <tr>
                    <td class="table__title">
                        <a href="poll_form.php?id=<?= $p['id'] ?>"><?= e($p['title']) ?></a>
                        <small class="text-muted"><?= $p['choice_type'] === 'multiple' ? '複選' : '單選' ?> · <?= e(VISIBILITY_LABELS[$p['result_visibility']]) ?></small>
                    </td>
                    <td><?= access_badge($p['access_type']) ?></td>
                    <td><?= status_badge($p['status']) ?></td>
                    <td><?= $isPublished ? phase_badge(poll_phase($p)) : '<span class="text-muted">—</span>' ?></td>
                    <td class="nowrap text-sm">
                        <?= $p['start_at'] ? e(fmt_dt($p['start_at'], 'Y/m/d')) : '上架即開始' ?>
                        <br>~ <?= $p['end_at'] ? e(fmt_dt($p['end_at'], 'Y/m/d H:i')) : '不限期' ?>
                    </td>
                    <td class="num"><?= number_format($p['ballots']) ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn--outline btn--xs" href="poll_form.php?id=<?= $p['id'] ?>">編輯</a>
                            <a class="btn btn--outline btn--xs" href="poll_stats.php?id=<?= $p['id'] ?>">統計</a>
                            <form method="post" action="<?= e(form_action('admin/poll_status.php')) ?>"
                                  <?= $isPublished ? 'data-confirm="下架後使用者將無法看到此投票,確定嗎?"' : '' ?>>
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="status" value="<?= $isPublished ? 'unpublished' : 'published' ?>">
                                <button type="submit" class="btn btn--xs <?= $isPublished ? 'btn--danger' : 'btn--primary' ?>">
                                    <?= $isPublished ? '下架' : '上架' ?>
                                </button>
                            </form>
                            <?php if (!$hasVotes): ?>
                                <form method="post" action="<?= e(form_action('admin/poll_delete.php')) ?>"
                                      data-confirm="確定要刪除「<?= e($p['title']) ?>」嗎?此動作無法復原。">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn--danger btn--xs">刪除</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="分頁">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a href="<?= e(query_url(['page' => $i])) ?>" class="<?= $i === $page ? 'is-current' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

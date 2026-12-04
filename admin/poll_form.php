<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

require_admin_page();

$id = (int) ($_GET['id'] ?? 0);
$isEdit = $id > 0;
if ($isEdit) {
    $poll = find_poll($id);
    if (!$poll) {
        render_not_found();
    }
    $options = poll_options($id);
} else {
    $poll = [
        'id' => 0, 'title' => '', 'description' => '', 'access_type' => 'public',
        'choice_type' => 'single', 'max_choices' => 2, 'result_visibility' => 'always',
        'guest_ip_limit' => 0, 'status' => 'draft', 'start_at' => null, 'end_at' => null, 'ballots' => 0,
    ];
    $options = array_fill(0, 5, ['id' => '', 'label' => '']);
}

// 有人投票後,選項、單/複選、參與資格、開始時間鎖定
$locked = $poll['ballots'] > 0;
$lockAttr = $locked ? 'disabled' : '';
$lockNote = '已有 ' . number_format($poll['ballots']) . ' 票,無法修改';

$pageTitle = $isEdit ? '修改投票' : '新增投票';
$adminNav = 'polls';
$topbarActions = $isEdit ? '<a class="btn btn--outline" href="poll_stats.php?id=' . $id . '">查看統計</a>' : '';
require __DIR__ . '/../includes/admin_header.php';
?>

<a class="back-link" href="polls.php">← 回投票管理</a>

<?php if ($isEdit): ?>
    <div class="edit-summary">
        <?= status_badge($poll['status']) ?>
        <?php if ($poll['status'] === 'published'): ?><?= phase_badge(poll_phase($poll)) ?><?php endif; ?>
        <span class="text-muted">建立於 <?= e(fmt_dt($poll['created_at'])) ?> · 目前 <?= number_format($poll['ballots']) ?> 票</span>
    </div>
<?php endif; ?>

<?php if ($locked): ?>
    <div class="notice notice--warning">
        <strong>🔒 此投票已有人投票</strong>
        <p>為確保結果公正,選項、單/複選、參與資格與開始時間已鎖定;仍可修改標題、說明、結束時間與結果公開方式。</p>
    </div>
<?php endif; ?>

<form class="poll-form" method="post" action="<?= e(form_action('admin/poll_save.php')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">

    <!-- 基本資料 -->
    <section class="panel form-section">
        <h2 class="panel__title">基本資料</h2>
        <div class="form-group">
            <label for="title">投票題目 <span class="required">*</span></label>
            <input type="text" id="title" name="title" class="input" maxlength="150" required value="<?= e($poll['title']) ?>" placeholder="例:期末聚餐要吃什麼?">
        </div>
        <div class="form-group">
            <label for="description">說明</label>
            <textarea id="description" name="description" class="input" rows="4" placeholder="投票的背景、注意事項等(選填)"><?= e($poll['description']) ?></textarea>
        </div>
    </section>

    <!-- 選項 -->
    <section class="panel form-section">
        <h2 class="panel__title">選項 <?= $locked ? '<span class="lock-tag">🔒 ' . e($lockNote) . '</span>' : '' ?></h2>
        <?php if (!$locked): ?>
            <p class="field-hint">至少 2 個、最多 20 個,空白的欄位會自動忽略。</p>
        <?php endif; ?>

        <ol class="option-editor" data-options-editor data-min="2" data-max="20">
            <?php foreach ($options as $i => $o): ?>
                <li class="option-row">
                    <span class="option-row__num" aria-hidden="true"><?= $i + 1 ?></span>
                    <input type="hidden" name="option_ids[]" value="<?= e($o['id']) ?>" <?= $lockAttr ?>>
                    <label class="sr-only" for="option-<?= $i ?>">選項 <?= $i + 1 ?></label>
                    <input type="text" id="option-<?= $i ?>" name="option_labels[]" class="input" maxlength="100"
                           value="<?= e($o['label']) ?>" placeholder="選項內容" <?= $lockAttr ?>>
                    <?php if (!$locked): ?>
                        <button type="button" class="btn btn--icon js-only" data-remove-option aria-label="移除此選項">×</button>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
        <?php if (!$locked): ?>
            <template data-option-template>
                <li class="option-row">
                    <span class="option-row__num" aria-hidden="true"></span>
                    <input type="hidden" name="option_ids[]" value="">
                    <input type="text" name="option_labels[]" class="input" maxlength="100" placeholder="選項內容" aria-label="選項">
                    <button type="button" class="btn btn--icon" data-remove-option aria-label="移除此選項">×</button>
                </li>
            </template>
            <button type="button" class="btn btn--outline btn--sm js-only" data-add-option>+ 新增選項</button>
        <?php endif; ?>
    </section>

    <!-- 投票設定 -->
    <section class="panel form-section">
        <h2 class="panel__title">投票設定</h2>

        <div class="form-row">
            <fieldset class="form-group">
                <legend>參與資格 <?= $locked ? '<span class="lock-tag">🔒</span>' : '' ?></legend>
                <label class="choice"><input type="radio" name="access_type" value="public" <?= $poll['access_type'] === 'public' ? 'checked' : '' ?> <?= $lockAttr ?>> 免登入(任何人皆可投票)</label>
                <label class="choice"><input type="radio" name="access_type" value="member" <?= $poll['access_type'] === 'member' ? 'checked' : '' ?> <?= $lockAttr ?>> 🔒 會員限定(需登入)</label>
            </fieldset>

            <fieldset class="form-group">
                <legend>選擇方式 <?= $locked ? '<span class="lock-tag">🔒</span>' : '' ?></legend>
                <label class="choice"><input type="radio" name="choice_type" value="single" <?= $poll['choice_type'] === 'single' ? 'checked' : '' ?> <?= $lockAttr ?>> 單選</label>
                <label class="choice choice--with-input">
                    <input type="radio" name="choice_type" value="multiple" <?= $poll['choice_type'] === 'multiple' ? 'checked' : '' ?> <?= $lockAttr ?>> 複選,最多
                    <input type="number" name="max_choices" class="input input--xs" min="2" max="20" value="<?= (int) max(2, $poll['max_choices']) ?>" aria-label="最多可選幾項" <?= $lockAttr ?>> 項
                </label>
            </fieldset>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="start_at">開始時間 <?= $locked ? '<span class="lock-tag">🔒</span>' : '' ?></label>
                <input type="datetime-local" id="start_at" name="start_at" class="input" value="<?= e(fmt_input_dt($poll['start_at'])) ?>" <?= $lockAttr ?>>
                <p class="field-hint">留空表示上架後立即開始</p>
            </div>
            <div class="form-group">
                <label for="end_at">結束時間</label>
                <input type="datetime-local" id="end_at" name="end_at" class="input" value="<?= e(fmt_input_dt($poll['end_at'])) ?>">
                <p class="field-hint">留空表示不自動結束;設為現在可提前結束投票</p>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="result_visibility">結果公開方式</label>
                <select id="result_visibility" name="result_visibility" class="input">
                    <?php foreach (VISIBILITY_LABELS as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $poll['result_visibility'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="guest_ip_limit">同一 IP 最多票數(免登入投票適用)</label>
                <input type="number" id="guest_ip_limit" name="guest_ip_limit" class="input" min="0" max="9999" value="<?= (int) $poll['guest_ip_limit'] ?>" <?= $lockAttr ?>>
                <p class="field-hint">0 表示不限制。教室、公司常共用 IP,請謹慎設定</p>
            </div>
        </div>
    </section>

    <div class="form-actions">
        <a href="polls.php" class="btn btn--outline">取消</a>
        <?php if ($isEdit): ?>
            <button type="submit" name="action" value="save" class="btn btn--primary">儲存變更</button>
        <?php else: ?>
            <button type="submit" name="action" value="draft" class="btn btn--outline">儲存為草稿</button>
            <button type="submit" name="action" value="publish" class="btn btn--accent">儲存並上架</button>
        <?php endif; ?>
    </div>
</form>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

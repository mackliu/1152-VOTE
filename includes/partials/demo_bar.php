<?php
/** 展示模式的身分切換列;串接資料庫、移除 mock.php 後即不再顯示 */
if (defined('DEMO_MODE') && DEMO_MODE):
    $demoAs = $_SESSION['mock_as'] ?? 'guest';
    $demoRoles = ['guest' => '訪客', 'member' => '會員', 'admin' => '管理者'];
?>
<div class="demo-bar" role="note">
    <span class="demo-bar__label">展示模式 · 目前身分:</span>
    <?php foreach ($demoRoles as $key => $label): ?>
        <a href="<?= e(query_url(['as' => $key])) ?>" class="<?= $demoAs === $key ? 'is-current' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

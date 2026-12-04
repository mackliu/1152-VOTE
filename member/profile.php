<?php
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

$user = require_login_page();

$pageTitle = '個人資料';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <h1>個人資料</h1>
    <p class="text-muted">註冊於 <?= e(fmt_dt($user['created_at'], 'Y/m/d')) ?></p>
</div>

<div class="profile-grid">
    <section class="panel">
        <h2 class="panel__title">基本資料</h2>
        <form method="post" action="<?= e(form_action('member/profile_save.php')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="account">帳號</label>
                <input type="text" id="account" class="input" value="<?= e($user['account']) ?>" disabled>
                <p class="field-hint">帳號註冊後不可修改</p>
            </div>
            <div class="form-group">
                <label for="nickname">暱稱</label>
                <input type="text" id="nickname" name="nickname" class="input" value="<?= e($user['nickname']) ?>" maxlength="30" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="input" value="<?= e($user['email']) ?>" required>
            </div>
            <button type="submit" class="btn btn--primary">儲存變更</button>
        </form>
    </section>

    <section class="panel">
        <h2 class="panel__title">修改密碼</h2>
        <form method="post" action="<?= e(form_action('member/password_save.php')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="current_password">目前密碼</label>
                <input type="password" id="current_password" name="current_password" class="input" autocomplete="current-password" required>
            </div>
            <div class="form-group">
                <label for="new_password">新密碼</label>
                <input type="password" id="new_password" name="new_password" class="input" autocomplete="new-password" required>
                <p class="field-hint">至少 8 字,需包含英文與數字</p>
            </div>
            <div class="form-group">
                <label for="new_password_confirm">確認新密碼</label>
                <input type="password" id="new_password_confirm" name="new_password_confirm" class="input" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn--primary">更新密碼</button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

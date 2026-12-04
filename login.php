<?php
require __DIR__ . '/includes/bootstrap.php';

$redirect = safe_redirect_target($_GET['redirect'] ?? $_POST['redirect'] ?? null);

if (current_user()) {
    redirect(url($redirect));
}

// TODO: 串接後端 — 驗證 CSRF、password_verify()、檢查 is_active、session_regenerate_id()
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    flash('info', '展示模式:登入功能尚未串接後端,請使用頁面底部的展示列切換身分。');
    redirect('login.php?redirect=' . rawurlencode($redirect));
}

$pageTitle = '會員登入';
require __DIR__ . '/includes/header.php';
?>

<section class="panel auth-card">
    <h1>會員登入</h1>
    <p class="text-muted">登入後即可參與會員限定的投票</p>

    <form method="post" action="login.php" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

        <div class="form-group">
            <label for="login">帳號或 Email</label>
            <input type="text" id="login" name="login" class="input" autocomplete="username" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">密碼</label>
            <input type="password" id="password" name="password" class="input" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">登入</button>
    </form>

    <p class="auth-card__switch">
        還沒有帳號?<a href="<?= e(url('register.php?redirect=' . rawurlencode($redirect))) ?>">立即註冊</a>
    </p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

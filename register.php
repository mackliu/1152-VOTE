<?php
require __DIR__ . '/includes/bootstrap.php';

$redirect = safe_redirect_target($_GET['redirect'] ?? $_POST['redirect'] ?? null);

if (current_user()) {
    redirect(url($redirect));
}

$old = ['account' => '', 'email' => '', 'nickname' => ''];
$errors = [];

// TODO: 串接後端 — 驗證規則見 docs/03-資料表設計.md 第 4 節,成功後 password_hash() 寫入並自動登入
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = array_map(fn($k) => trim((string) ($_POST[$k] ?? '')), ['account' => 'account', 'email' => 'email', 'nickname' => 'nickname']);

    // 示範:前端顯示錯誤的樣式(正式驗證由後端完成)
    if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $old['account'])) {
        $errors['account'] = '帳號需為 4–30 字的英文、數字或底線';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email 格式不正確';
    }
    if ($old['nickname'] === '' || mb_strlen($old['nickname']) > 30) {
        $errors['nickname'] = '請輸入 1–30 字的暱稱';
    }
    $pw = (string) ($_POST['password'] ?? '');
    if (strlen($pw) < 8 || strlen($pw) > 72 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) {
        $errors['password'] = '密碼需為 8–72 字,並同時包含英文與數字';
    } elseif ($pw !== ($_POST['password_confirm'] ?? '')) {
        $errors['password_confirm'] = '兩次輸入的密碼不一致';
    }
    if (!$errors) {
        flash('info', '展示模式:資料格式正確,但註冊功能尚未串接後端。');
    }
}

$pageTitle = '註冊會員';
require __DIR__ . '/includes/header.php';

$field = function (string $name, string $label, string $type = 'text', string $hint = '', string $autocomplete = '') use ($old, $errors) {
    $hasError = isset($errors[$name]);
    $value = ($type === 'password') ? '' : ($old[$name] ?? '');
    ?>
    <div class="form-group <?= $hasError ? 'has-error' : '' ?>">
        <label for="<?= e($name) ?>"><?= e($label) ?></label>
        <input type="<?= e($type) ?>" id="<?= e($name) ?>" name="<?= e($name) ?>" class="input"
               value="<?= e($value) ?>" <?= $autocomplete ? 'autocomplete="' . e($autocomplete) . '"' : '' ?>
               <?= $hasError ? 'aria-invalid="true" aria-describedby="' . e($name) . '-error"' : '' ?> required>
        <?php if ($hasError): ?>
            <p class="field-error" id="<?= e($name) ?>-error"><?= e($errors[$name]) ?></p>
        <?php elseif ($hint): ?>
            <p class="field-hint"><?= e($hint) ?></p>
        <?php endif; ?>
    </div>
    <?php
};
?>

<section class="panel auth-card">
    <h1>註冊會員</h1>
    <p class="text-muted">加入會員,參與更多投票</p>

    <form method="post" action="register.php" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

        <?php
        $field('account', '帳號', 'text', '4–30 字,英文、數字或底線,註冊後不可修改', 'username');
        $field('email', 'Email', 'email', '', 'email');
        $field('nickname', '暱稱', 'text', '顯示在網站上的名稱', 'nickname');
        $field('password', '密碼', 'password', '至少 8 字,需包含英文與數字', 'new-password');
        $field('password_confirm', '確認密碼', 'password', '', 'new-password');
        ?>

        <button type="submit" class="btn btn--primary btn--block btn--lg">註冊</button>
    </form>

    <p class="auth-card__switch">
        已經有帳號了?<a href="<?= e(url('login.php?redirect=' . rawurlencode($redirect))) ?>">登入</a>
    </p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

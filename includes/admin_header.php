<?php
/**
 * 後台共用頁首(需先呼叫 require_admin_page())
 * 可用變數:$pageTitle、$adminNav('dashboard' / 'polls' / 'users' / 'logs')、$topbarActions(HTML)
 */
$user = current_user();
$adminNav = $adminNav ?? '';
$adminLinks = [
    'dashboard' => ['index.php', '📊 總覽'],
    'polls'     => ['polls.php', '🗳 投票管理'],
    'users'     => ['users.php', '👥 會員管理'],
    'logs'      => ['logs.php',  '📜 操作紀錄'],
];
?>
<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($pageTitle ?? '後台') . ' | ' . SITE_NAME . ' 後台') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin">
<a class="skip-link" href="#main">跳到主要內容</a>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar__top">
            <a class="sidebar__logo" href="<?= e(url('admin/index.php')) ?>"><span aria-hidden="true">🗳</span> <?= e(SITE_NAME) ?> <small>後台</small></a>
            <input type="checkbox" id="side-toggle" class="nav-toggle">
            <label for="side-toggle" class="nav-burger nav-burger--light" aria-label="開關選單"><span></span></label>

            <nav class="sidebar__nav" aria-label="後台選單">
                <?php foreach ($adminLinks as $key => [$href, $label]): ?>
                    <a href="<?= e(url('admin/' . $href)) ?>" class="<?= $adminNav === $key ? 'is-active' : '' ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
                <hr>
                <a href="<?= e(url('index.php')) ?>">↩ 回前台</a>
                <form method="post" action="<?= e(form_action('logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit">⏻ 登出</button>
                </form>
                <p class="sidebar__user">登入身分:<?= e($user['nickname']) ?></p>
            </nav>
        </div>
    </aside>

    <main id="main" class="admin-main">
        <header class="admin-topbar">
            <h1><?= e($pageTitle ?? '') ?></h1>
            <?php if (!empty($topbarActions)): ?>
                <div class="admin-topbar__actions"><?= $topbarActions ?></div>
            <?php endif; ?>
        </header>
        <?php require __DIR__ . '/partials/flashes.php'; ?>

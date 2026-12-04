<?php
/**
 * 前台共用頁首
 * 可用變數:$pageTitle(頁面標題)、$navActive('polls' / 'ended' / 'member')
 */
$user = current_user();
$navActive = $navActive ?? '';
?>
<!doctype html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(!empty($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main">跳到主要內容</a>

<header class="site-header">
    <div class="container nav">
        <a class="logo" href="<?= e(url('index.php')) ?>"><span aria-hidden="true">🗳</span> <?= e(SITE_NAME) ?></a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-burger" aria-label="開關選單"><span></span></label>

        <nav class="nav-menu" aria-label="主選單">
            <ul class="nav-links">
                <li><a href="<?= e(url('index.php')) ?>" class="<?= $navActive === 'polls' ? 'is-active' : '' ?>">投票列表</a></li>
                <li><a href="<?= e(url('index.php?tab=ended')) ?>" class="<?= $navActive === 'ended' ? 'is-active' : '' ?>">已結束</a></li>
            </ul>

            <div class="nav-user">
                <?php if (!$user): ?>
                    <a class="btn btn--outline btn--sm" href="<?= e(url('login.php')) ?>">登入</a>
                    <a class="btn btn--primary btn--sm" href="<?= e(url('register.php')) ?>">註冊</a>
                <?php else: ?>
                    <?php if ($user['role'] === 'admin'): ?>
                        <a class="nav-admin" href="<?= e(url('admin/index.php')) ?>">⚙ 後台管理</a>
                    <?php endif; ?>
                    <details class="user-menu">
                        <summary><span class="avatar" aria-hidden="true"><?= e(mb_substr($user['nickname'], 0, 1)) ?></span><?= e($user['nickname']) ?></summary>
                        <div class="user-menu__panel">
                            <a href="<?= e(url('member/votes.php')) ?>">我的投票紀錄</a>
                            <a href="<?= e(url('member/profile.php')) ?>">個人資料</a>
                            <form method="post" action="<?= e(form_action('logout.php')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit">登出</button>
                            </form>
                        </div>
                    </details>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<main id="main" class="site-main">
    <div class="container">
        <?php require __DIR__ . '/partials/flashes.php'; ?>

<?php
/**
 * 每個頁面最先載入的檔案。
 * 子目錄的頁面(member/、admin/)在 require 前先設定 $base = '../';
 */
declare(strict_types=1);

date_default_timezone_set('Asia/Taipei');

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

$base = $base ?? '';

require __DIR__ . '/helpers.php';
// TODO: 串接資料庫後改為 require db.php / auth.php,並移除 mock.php
require __DIR__ . '/mock.php';

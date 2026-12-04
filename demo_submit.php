<?php
/**
 * 展示模式專用:接住尚未實作的表單送出目標,顯示提示後導回原頁。
 * 所有處理程式完成後即可刪除此檔(form_action() 會自動改送到正式程式)。
 */
require __DIR__ . '/includes/bootstrap.php';

$to = basename(explode('?', (string) ($_GET['to'] ?? ''))[0]);
flash('info', '展示模式:「' . $to . '」尚未串接後端,資料未儲存。');

$back = 'index.php';
$referer = $_SERVER['HTTP_REFERER'] ?? '';
if ($referer !== '' && parse_url($referer, PHP_URL_HOST) === parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
    $back = $referer;
}
redirect($back);

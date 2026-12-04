<?php
declare(strict_types=1);

const SITE_NAME = '投票趣';

const PHASE_LABELS = [
    'upcoming' => '即將開始',
    'active'   => '進行中',
    'ended'    => '已結束',
];

const STATUS_LABELS = [
    'draft'       => '草稿',
    'published'   => '上架',
    'unpublished' => '下架',
];

const VISIBILITY_LABELS = [
    'always'     => '隨時公開',
    'after_vote' => '投票後可看',
    'after_end'  => '結束後公布',
    'admin_only' => '僅管理者可看',
];

/** HTML 跳脫輸出 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** 產生相對於專案根目錄的網址 */
function url(string $path = ''): string
{
    return ($GLOBALS['base'] ?? '') . $path;
}

function asset(string $path): string
{
    return url('assets/' . $path);
}

/**
 * 表單送出的目標($path 為相對專案根目錄的路徑,例如 'admin/poll_save.php')。
 * 處理程式尚未建立時,先導到 demo_submit.php 顯示提示;
 * 檔案建立後自動改送到正式程式,頁面不用修改。
 */
function form_action(string $path): string
{
    $file = dirname(__DIR__) . '/' . explode('?', $path)[0];
    if (is_file($file)) {
        return url($path);
    }
    return url('demo_submit.php') . '?to=' . rawurlencode($path);
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/** 只允許站內相對路徑,避免 Open Redirect */
function safe_redirect_target(?string $target, string $default = 'index.php'): string
{
    $target = (string) $target;
    if ($target === '' || str_starts_with($target, '/') || str_starts_with($target, '\\')
        || preg_match('#^[a-z][a-z0-9+.-]*:#i', $target)) {
        return $default;
    }
    return $target;
}

/** 目前頁面相對專案根目錄的路徑(含查詢字串),供登入後導回 */
function current_relative_url(): string
{
    $root = str_replace('\\', '/', dirname(__DIR__));
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
    $rel = ltrim(substr($script, strlen($root)), '/');
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    return $rel . ($qs !== '' ? '?' . $qs : '');
}

/* ---------- Flash 訊息 ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/* ---------- 日期 ---------- */

function fmt_dt(?string $dt, string $format = 'Y/m/d H:i'): string
{
    return $dt ? date($format, strtotime($dt)) : '';
}

/** 給 <input type="datetime-local"> 的值 */
function fmt_input_dt(?string $dt): string
{
    return $dt ? date('Y-m-d\TH:i', strtotime($dt)) : '';
}

/* ---------- 投票狀態 ---------- */

/** 前台顯示階段:upcoming / active / ended */
function poll_phase(array $poll): string
{
    $now = time();
    if ($poll['start_at'] && strtotime($poll['start_at']) > $now) {
        return 'upcoming';
    }
    if ($poll['end_at'] && strtotime($poll['end_at']) <= $now) {
        return 'ended';
    }
    return 'active';
}

/** 回傳 [文字, 是否即將截止] */
function deadline_info(array $poll): array
{
    $phase = poll_phase($poll);
    if ($phase === 'upcoming') {
        return ['⏰ ' . fmt_dt($poll['start_at']) . ' 開始', false];
    }
    if (!$poll['end_at']) {
        return ['⏳ 不限期', false];
    }
    $diff = strtotime($poll['end_at']) - time();
    if ($diff <= 0) {
        return ['已於 ' . fmt_dt($poll['end_at']) . ' 結束', false];
    }
    if ($diff < 86400) {
        return ['⏰ 剩 ' . max(1, (int) ceil($diff / 3600)) . ' 小時', true];
    }
    if ($diff < 7 * 86400) {
        return ['⏰ 剩 ' . (int) ceil($diff / 86400) . ' 天', false];
    }
    return ['截止 ' . fmt_dt($poll['end_at'], 'm/d H:i'), false];
}

function phase_badge(string $phase): string
{
    return '<span class="badge badge--' . e($phase) . '"><span class="dot"></span>' . e(PHASE_LABELS[$phase]) . '</span>';
}

function access_badge(string $accessType): string
{
    return $accessType === 'member'
        ? '<span class="badge badge--member">🔒 會員限定</span>'
        : '<span class="badge badge--public">免登入</span>';
}

function choice_badge(array $poll): string
{
    $text = $poll['choice_type'] === 'multiple' ? '複選(最多 ' . (int) $poll['max_choices'] . ' 項)' : '單選';
    return '<span class="badge badge--plain">' . e($text) . '</span>';
}

function status_badge(string $status): string
{
    return '<span class="badge badge--status-' . e($status) . '">' . e(STATUS_LABELS[$status]) . '</span>';
}

/** 依結果公開設定判斷目前使用者能否看結果 */
function can_view_results(array $poll, ?array $ballot, ?array $user): bool
{
    if ($user && $user['role'] === 'admin') {
        return true;
    }
    $ended = poll_phase($poll) === 'ended';
    return match ($poll['result_visibility']) {
        'always'     => true,
        'after_vote' => $ballot !== null || $ended,
        'after_end'  => $ended,
        default      => false,
    };
}

function results_locked_message(array $poll): string
{
    return match ($poll['result_visibility']) {
        'after_vote' => '投下你的一票後,就可以查看目前的統計結果。',
        'after_end'  => $poll['end_at']
            ? '結果將於 ' . fmt_dt($poll['end_at']) . ' 投票結束後公布。'
            : '結果將於投票結束後公布。',
        default      => '此投票的結果不對外公開。',
    };
}

/* ---------- 權限 ---------- */

function require_login_page(): array
{
    $user = current_user();
    if (!$user) {
        flash('info', '請先登入會員');
        redirect(url('login.php') . '?redirect=' . rawurlencode(current_relative_url()));
    }
    return $user;
}

function require_admin_page(): array
{
    $user = require_login_page();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        $pageTitle = '權限不足';
        require __DIR__ . '/header.php';
        require __DIR__ . '/partials/forbidden.php';
        require __DIR__ . '/footer.php';
        exit;
    }
    return $user;
}

function render_not_found(): never
{
    http_response_code(404);
    $pageTitle = '找不到此投票';
    require __DIR__ . '/header.php';
    require __DIR__ . '/partials/not_found.php';
    require __DIR__ . '/footer.php';
    exit;
}

/** 計算結果長條圖資料:依票數排序並算出百分比 */
function build_results(array $options, int $totalBallots): array
{
    usort($options, fn($a, $b) => [$b['votes'], $a['sort_order']] <=> [$a['votes'], $b['sort_order']]);
    $max = $options ? max(array_column($options, 'votes')) : 0;
    foreach ($options as &$o) {
        $o['pct'] = $totalBallots ? round($o['votes'] / $totalBallots * 100, 1) : 0;
        $o['is_top'] = $max > 0 && $o['votes'] === $max;
    }
    return $options;
}

/** 簡易分頁:回傳 [本頁資料, 總頁數, 目前頁] */
function paginate(array $items, int $perPage = 12): array
{
    $pages = max(1, (int) ceil(count($items) / $perPage));
    $page = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
    return [array_slice($items, ($page - 1) * $perPage, $perPage), $pages, $page];
}

/** 保留目前查詢參數並覆寫部分參數 */
function query_url(array $override): string
{
    $params = array_filter(array_merge($_GET, $override), fn($v) => $v !== null && $v !== '');
    return '?' . http_build_query($params);
}

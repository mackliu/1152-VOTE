<?php
/**
 * 展示用假資料(尚未串接資料庫)。
 * 這裡的函式名稱與回傳格式,就是之後要以 PDO 查詢實作的介面;
 * 串接資料庫時,只要用相同函式名稱改寫成查詢即可,頁面不需更動。
 *
 * 展示模式可在網址加上 ?as=guest|member|admin 切換身分(頁面底部也有切換列)。
 */
declare(strict_types=1);

const DEMO_MODE = true;

function rel_time(string $modifier): string
{
    return date('Y-m-d H:i:s', strtotime($modifier));
}

/* ---------- 使用者 ---------- */

function mock_users(): array
{
    return [
        1 => ['id' => 1, 'account' => 'admin',  'email' => 'admin@example.com', 'nickname' => '系統管理員', 'role' => 'admin',  'is_active' => 1, 'created_at' => rel_time('-90 days'), 'last_login_at' => rel_time('-10 minutes')],
        2 => ['id' => 2, 'account' => 'amy',    'email' => 'amy@example.com',   'nickname' => '小艾',       'role' => 'member', 'is_active' => 1, 'created_at' => rel_time('-30 days'), 'last_login_at' => rel_time('-2 hours')],
        3 => ['id' => 3, 'account' => 'bob_c',  'email' => 'bob@example.com',   'nickname' => '阿伯',       'role' => 'member', 'is_active' => 1, 'created_at' => rel_time('-25 days'), 'last_login_at' => rel_time('-1 day')],
        4 => ['id' => 4, 'account' => 'cindy',  'email' => 'cindy@example.com', 'nickname' => 'Cindy',      'role' => 'admin',  'is_active' => 1, 'created_at' => rel_time('-20 days'), 'last_login_at' => rel_time('-3 days')],
        5 => ['id' => 5, 'account' => 'david88','email' => 'david@example.com', 'nickname' => '大衛',       'role' => 'member', 'is_active' => 0, 'created_at' => rel_time('-15 days'), 'last_login_at' => rel_time('-12 days')],
        6 => ['id' => 6, 'account' => 'eva',    'email' => 'eva@example.com',   'nickname' => '伊娃',       'role' => 'member', 'is_active' => 1, 'created_at' => rel_time('-3 days'),  'last_login_at' => null],
    ];
}

/** 目前登入者;未登入回傳 null */
function current_user(): ?array
{
    if (isset($_GET['as']) && in_array($_GET['as'], ['guest', 'member', 'admin'], true)) {
        $_SESSION['mock_as'] = $_GET['as'];
    }
    $users = mock_users();
    return match ($_SESSION['mock_as'] ?? 'guest') {
        'member' => $users[2],
        'admin'  => $users[1],
        default  => null,
    };
}

/* ---------- 投票 ---------- */

function mock_polls(): array
{
    $polls = [
        ['id' => 1, 'title' => '期末聚餐要吃什麼?', 'description' => "請選出你最想吃的料理,票數最高者為本學期聚餐地點。\n聚餐預計在最後一堂課結束後舉行,費用均分。",
         'access_type' => 'public', 'choice_type' => 'single', 'max_choices' => 1, 'result_visibility' => 'always', 'guest_ip_limit' => 0,
         'status' => 'published', 'start_at' => rel_time('-3 days'), 'end_at' => rel_time('+14 days'), 'ballots' => 128, 'created_at' => rel_time('-4 days'),
         'options' => [['火鍋', 40], ['燒肉', 56], ['義大利麵', 22], ['日式料理', 10]]],
        ['id' => 2, 'title' => '你最常使用的程式語言', 'description' => '最多可以選 3 項,幫助我們規劃下學期的課程內容。',
         'access_type' => 'member', 'choice_type' => 'multiple', 'max_choices' => 3, 'result_visibility' => 'after_vote', 'guest_ip_limit' => 0,
         'status' => 'published', 'start_at' => rel_time('-10 days'), 'end_at' => null, 'ballots' => 35, 'created_at' => rel_time('-11 days'),
         'options' => [['PHP', 24], ['JavaScript', 28], ['Python', 19], ['Java', 8], ['C#', 6]]],
        ['id' => 3, 'title' => '班代選舉', 'description' => "請從以下候選人中選出一位班代。\n結果將於投票結束後公布。",
         'access_type' => 'member', 'choice_type' => 'single', 'max_choices' => 1, 'result_visibility' => 'after_end', 'guest_ip_limit' => 0,
         'status' => 'published', 'start_at' => rel_time('-2 days'), 'end_at' => rel_time('+5 hours'), 'ballots' => 27, 'created_at' => rel_time('-3 days'),
         'options' => [['王小明', 12], ['李小華', 9], ['陳大同', 6]]],
        ['id' => 4, 'title' => '校外教學地點票選', 'description' => '下個月的校外教學,你最想去哪裡?',
         'access_type' => 'public', 'choice_type' => 'single', 'max_choices' => 1, 'result_visibility' => 'always', 'guest_ip_limit' => 0,
         'status' => 'published', 'start_at' => rel_time('+3 days'), 'end_at' => rel_time('+10 days'), 'ballots' => 0, 'created_at' => rel_time('-1 day'),
         'options' => [['台北市立動物園', 0], ['國立科學工藝博物館', 0], ['九份老街', 0]]],
        ['id' => 5, 'title' => '你最喜歡哪個季節?', 'description' => '輕鬆的小調查,看看大家的喜好。',
         'access_type' => 'public', 'choice_type' => 'single', 'max_choices' => 1, 'result_visibility' => 'always', 'guest_ip_limit' => 0,
         'status' => 'published', 'start_at' => rel_time('-20 days'), 'end_at' => rel_time('-2 days'), 'ballots' => 212, 'created_at' => rel_time('-21 days'),
         'options' => [['春天', 48], ['夏天', 39], ['秋天', 87], ['冬天', 38]]],
        ['id' => 6, 'title' => '下學期想開的選修課', 'description' => '最多可選 2 門。',
         'access_type' => 'public', 'choice_type' => 'multiple', 'max_choices' => 2, 'result_visibility' => 'after_end', 'guest_ip_limit' => 3,
         'status' => 'published', 'start_at' => rel_time('-30 days'), 'end_at' => rel_time('-15 days'), 'ballots' => 64, 'created_at' => rel_time('-31 days'),
         'options' => [['網頁設計', 41], ['資料庫', 30], ['行動 App 開發', 25], ['資訊安全', 22]]],
        ['id' => 7, 'title' => '午休時間調整意見', 'description' => '草稿,尚未公開。',
         'access_type' => 'public', 'choice_type' => 'single', 'max_choices' => 1, 'result_visibility' => 'always', 'guest_ip_limit' => 0,
         'status' => 'draft', 'start_at' => null, 'end_at' => null, 'ballots' => 0, 'created_at' => rel_time('-5 hours'),
         'options' => [['12:00–13:00', 0], ['12:30–13:30', 0]]],
        ['id' => 8, 'title' => '舊版課程滿意度調查', 'description' => '已下架的投票。',
         'access_type' => 'member', 'choice_type' => 'single', 'max_choices' => 1, 'result_visibility' => 'admin_only', 'guest_ip_limit' => 0,
         'status' => 'unpublished', 'start_at' => rel_time('-60 days'), 'end_at' => rel_time('-40 days'), 'ballots' => 41, 'created_at' => rel_time('-61 days'),
         'options' => [['非常滿意', 15], ['滿意', 18], ['普通', 6], ['不滿意', 2]]],
    ];
    return array_column($polls, null, 'id');
}

/** 後台用:取得任一狀態的投票 */
function find_poll(int $id): ?array
{
    return mock_polls()[$id] ?? null;
}

/** 前台用:只取得上架中的投票 */
function find_public_poll(int $id): ?array
{
    $poll = find_poll($id);
    return ($poll && $poll['status'] === 'published') ? $poll : null;
}

/** 前台列表:依頁籤(active / upcoming / ended)與關鍵字篩選 */
function public_polls(string $phase, string $keyword = ''): array
{
    $list = array_filter(mock_polls(), function ($p) use ($phase, $keyword) {
        return $p['status'] === 'published'
            && poll_phase($p) === $phase
            && ($keyword === '' || mb_stripos($p['title'], $keyword) !== false);
    });
    usort($list, match ($phase) {
        'upcoming' => fn($a, $b) => strcmp($a['start_at'], $b['start_at']),
        'ended'    => fn($a, $b) => strcmp($b['end_at'], $a['end_at']),
        default    => fn($a, $b) => [$a['end_at'] === null, $a['end_at']] <=> [$b['end_at'] === null, $b['end_at']],
    });
    return $list;
}

/** 後台列表:全部投票,可依狀態與關鍵字篩選 */
function admin_polls(string $status = '', string $keyword = ''): array
{
    $list = array_filter(mock_polls(), fn($p) =>
        ($status === '' || $p['status'] === $status)
        && ($keyword === '' || mb_stripos($p['title'], $keyword) !== false));
    usort($list, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
    return $list;
}

/** 投票的選項(含票數) */
function poll_options(int $pollId): array
{
    $poll = find_poll($pollId);
    if (!$poll) {
        return [];
    }
    $options = [];
    foreach ($poll['options'] as $i => [$label, $votes]) {
        $options[] = ['id' => $pollId * 100 + $i + 1, 'label' => $label, 'sort_order' => $i + 1, 'votes' => $votes];
    }
    return $options;
}

/** 目前使用者在此投票的選票;未投過回傳 null */
function my_ballot(int $pollId): ?array
{
    $user = current_user();
    $ballots = $user
        ? [1 => [[102], '-1 day'], 2 => [[201, 202, 203], '-6 days'], 5 => [[503], '-10 days']]
        : [5 => [[501], '-12 days']];
    if (!isset($ballots[$pollId])) {
        return null;
    }
    [$optionIds, $when] = $ballots[$pollId];
    return ['option_ids' => $optionIds, 'created_at' => rel_time($when)];
}

/** 會員的投票紀錄 */
function my_ballot_history(): array
{
    $history = [];
    foreach (mock_polls() as $poll) {
        $ballot = my_ballot($poll['id']);
        if (!$ballot) {
            continue;
        }
        $labels = array_column(array_filter(poll_options($poll['id']), fn($o) => in_array($o['id'], $ballot['option_ids'], true)), 'label');
        $history[] = ['poll' => $poll, 'created_at' => $ballot['created_at'], 'choices' => $labels];
    }
    usort($history, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
    return $history;
}

/* ---------- 後台統計 ---------- */

function admin_dashboard_stats(): array
{
    $polls = mock_polls();
    return [
        'polls'        => count($polls),
        'active'       => count(array_filter($polls, fn($p) => $p['status'] === 'published' && poll_phase($p) === 'active')),
        'members'      => count(mock_users()),
        'today_votes'  => 47,
    ];
}

/** 會員票 / 訪客票 */
function poll_voter_split(array $poll): array
{
    $member = $poll['access_type'] === 'member' ? $poll['ballots'] : (int) round($poll['ballots'] * 0.3);
    return ['member' => $member, 'guest' => $poll['ballots'] - $member];
}

/** 每日投票數(最近 7 天) */
function poll_daily_votes(array $poll): array
{
    if ($poll['ballots'] === 0) {
        return [];
    }
    $weights = [5, 9, 14, 22, 18, 12, 20];
    $sum = array_sum($weights);
    $days = [];
    $left = $poll['ballots'];
    foreach ($weights as $i => $w) {
        $n = $i === 6 ? $left : (int) floor($poll['ballots'] * $w / $sum);
        $left -= $n;
        $days[] = ['date' => date('Y-m-d', strtotime('-' . (6 - $i) . ' days')), 'votes' => $n];
    }
    return $days;
}

function mock_admin_logs(): array
{
    return [
        ['admin' => '系統管理員', 'action' => 'poll_create',    'target' => '午休時間調整意見',   'ip' => '192.168.1.10', 'created_at' => rel_time('-5 hours')],
        ['admin' => 'Cindy',      'action' => 'poll_publish',   'target' => '校外教學地點票選',   'ip' => '192.168.1.22', 'created_at' => rel_time('-1 day')],
        ['admin' => '系統管理員', 'action' => 'poll_update',    'target' => '班代選舉',           'ip' => '192.168.1.10', 'created_at' => rel_time('-2 days')],
        ['admin' => '系統管理員', 'action' => 'user_disable',   'target' => 'david88',            'ip' => '192.168.1.10', 'created_at' => rel_time('-3 days')],
        ['admin' => 'Cindy',      'action' => 'poll_unpublish', 'target' => '舊版課程滿意度調查', 'ip' => '192.168.1.22', 'created_at' => rel_time('-5 days')],
        ['admin' => '系統管理員', 'action' => 'user_promote',   'target' => 'cindy',              'ip' => '192.168.1.10', 'created_at' => rel_time('-20 days')],
    ];
}

const LOG_ACTION_LABELS = [
    'poll_create'    => '新增投票',
    'poll_update'    => '修改投票',
    'poll_publish'   => '上架投票',
    'poll_unpublish' => '下架投票',
    'poll_delete'    => '刪除投票',
    'user_disable'   => '停用會員',
    'user_enable'    => '啟用會員',
    'user_promote'   => '設為管理者',
];

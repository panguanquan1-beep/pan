<?php
header('Content-type: text/html; charset=utf-8');
require_once dirname(__DIR__) . '/autoload.php';
if (!class_exists('GmOffice', false)) {
    class_exists('GmOffice');
}
if (!class_exists('GmDesk', false)) {
    class_exists('GmDesk');
}
if (!class_exists('ItemDb', false)) {
    class_exists('ItemDb');
}
require_once dirname(__DIR__) . '/Legacy/gm_auth.php';
if (session_id() === '') {
    @session_start();
}

function gm_h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function gm_same_site()
{
    if (empty($_SERVER['HTTP_SEC_FETCH_SITE'])) {
        return true;
    }
    $site = (string)$_SERVER['HTTP_SEC_FETCH_SITE'];
    return $site === 'same-origin' || $site === 'none';
}
function gm_token()
{
    if (empty($_SESSION['gm_office_token'])) {
        if (function_exists('openssl_random_pseudo_bytes')) {
            $_SESSION['gm_office_token'] = bin2hex(openssl_random_pseudo_bytes(16));
        } else {
            $_SESSION['gm_office_token'] = md5(uniqid((string)mt_rand(), true));
        }
    }
    return $_SESSION['gm_office_token'];
}
function gm_token_state()
{
    $posted = isset($_POST['desk_token']) ? (string)$_POST['desk_token'] : '';
    $now = isset($_SESSION['gm_office_token']) ? (string)$_SESSION['gm_office_token'] : '';
    if ($posted !== '' && $now !== '' && $posted === $now) {
        return 'ok';
    }
    $used = isset($_SESSION['gm_office_used']) ? (string)$_SESSION['gm_office_used'] : '';
    if ($posted !== '' && $used !== '' && $posted === $used) {
        return 'used';
    }
    return 'bad';
}
function gm_token_spend()
{
    $_SESSION['gm_office_used'] = isset($_SESSION['gm_office_token']) ? $_SESSION['gm_office_token'] : '';
    $_SESSION['gm_office_token'] = '';
}
function gm_url($page, $extra)
{
    $url = 'gm.php?page=' . rawurlencode($page);
    if ($extra !== '') {
        $url .= '&' . $extra;
    }
    return $url;
}
function gm_css()
{
    echo '<style>
    body{margin:0;background:#f3efe6;color:#1c1915;font:16px/1.5 "Songti SC","Noto Serif SC",Georgia,serif}
    a{color:#8c3a2f}
    .wrap{max-width:880px;margin:0 auto;padding:18px 16px 40px}
    header{display:flex;justify-content:space-between;gap:12px;align-items:flex-end;flex-wrap:wrap;border-bottom:1px solid #e4dccb;padding-bottom:10px}
    header b{font-size:22px}
    nav a{display:inline-block;margin:8px 14px 0 0}
    .card{background:#fffdf8;border:1px solid #e4dccb;border-radius:14px;padding:16px 16px 18px;margin-top:14px}
    label{display:block;margin-top:12px;font-size:14px}
    input[type=text],input[type=password],input[type=number],select,textarea{width:100%;box-sizing:border-box;padding:9px 10px;border:1px solid #d9d0c1;border-radius:8px;background:#fff;font:16px/1.4 inherit}
    textarea{min-height:88px}
    button{font:16px/1.2 inherit;background:#8c3a2f;color:#fff;border:0;border-radius:8px;padding:9px 14px;margin:12px 8px 0 0}
    button.ghost{background:#efe8dc;color:#1c1915}
    .ok{color:#0d6b32}
    .bad{color:#a40000}
    .muted{color:#675d52;font-size:14px}
    .row{display:flex;gap:10px;flex-wrap:wrap}
    .row a,.hit{display:block;padding:8px 0;border-bottom:1px solid #f0e8da}
    </style>';
}
function gm_head($title)
{
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . gm_h($title) . '</title>';
    gm_css();
    echo '</head><body><div class="wrap">';
}
function gm_foot()
{
    echo '</div></body></html>';
}
function gm_nav($page)
{
    $items = array('home' => '首页', 'player' => '玩家', 'desk' => '任务掉落', 'notice' => '公告', 'house' => '房屋');
    echo '<header><div><b>GM 后台</b><div class="muted">登录之后再操作，链接里不再带密码。</div></div><nav>';
    foreach ($items as $key => $label) {
        $mark = $page === $key ? ' style="font-weight:700"' : '';
        echo '<a href="' . gm_h(gm_url($key, '')) . '"' . $mark . '>' . gm_h($label) . '</a>';
    }
    echo '<a href="' . gm_h(gm_url('home', 'out=1')) . '">退出</a></nav></header>';
}

if (isset($_GET['out'])) {
    $_SESSION = array();
    if (session_id() !== '') {
        @session_destroy();
    }
    header('Location: gm.php');
    exit;
}

$gmLoginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gm_login'])) {
    if (!gm_same_site()) {
        $gmLoginError = '请从本页重新登录。';
    } else {
        $gmLoginError = GmOffice::login(isset($_POST['username']) ? $_POST['username'] : '', isset($_POST['password']) ? $_POST['password'] : '');
        if ($gmLoginError === '') {
            header('Location: gm.php?page=home');
            exit;
        }
    }
}

$gmId = gm_check();
if (!$gmId) {
    gm_head('GM 登录');
    echo '<header><b>GM 后台</b></header>';
    echo '<div class="card"><p>用原来的管理员账号登录。密码只留在这一页，不会写进网址。</p>';
    if ($gmLoginError !== '') {
        echo '<p class="bad">' . gm_h($gmLoginError) . '</p>';
    }
    echo '<form method="post" action="gm.php">';
    echo '<label>账号</label><input type="text" name="username" autocomplete="username">';
    echo '<label>密码</label><input type="password" name="password" autocomplete="current-password">';
    echo '<button type="submit" name="gm_login" value="1">登录</button></form></div>';
    gm_foot();
    exit;
}

if (isset($_GET['pass']) || isset($_GET['wjid'])) {
    $keep = isset($_GET['page']) ? (string)$_GET['page'] : 'home';
    if (isset($_GET['gid']) && (string)$_GET['gid'] === '64') {
        $keep = 'house';
    }
    header('Location: ' . gm_url($keep, ''));
    exit;
}

$page = isset($_GET['page']) ? (string)$_GET['page'] : 'home';
if (isset($_GET['gid']) && (string)$_GET['gid'] === '64') {
    $page = 'house';
}
$pages = array('home' => 1, 'player' => 1, 'desk' => 1, 'notice' => 1, 'house' => 1);
if (!isset($pages[$page])) {
    $page = 'home';
}

$gmDb = class_exists('ItemDb', false) ? ItemDb::conn() : null;
if ($gmDb) {
    $gmDb->set_charset('utf8mb4');
}
$gmPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$gmBad = '';
$gmOk = array();
if ($gmPost && $page !== 'house') {
    if (!gm_same_site()) {
        $gmBad = '这次提交被拦下了，请从本页重新操作。';
        $gmPost = false;
    } else {
        $state = gm_token_state();
        if ($state === 'used') {
            $gmBad = '刚才已经保存过了，没有重复执行。';
            $gmPost = false;
        } elseif ($state !== 'ok') {
            $gmBad = '页面已过期，请再点一次。';
            $gmPost = false;
        }
    }
}

gm_head('GM 后台');
gm_nav($page);
if ($gmBad !== '') {
    echo '<p class="bad">' . gm_h($gmBad) . '</p>';
}

if ($page === 'player') {
    include __DIR__ . '/Gm/page_player.php';
} elseif ($page === 'desk') {
    include __DIR__ . '/Gm/page_desk.php';
} elseif ($page === 'notice') {
    include __DIR__ . '/Gm/page_notice.php';
} elseif ($page === 'house') {
    echo '<div class="card">';
    $houseFile = dirname(dirname(__DIR__)) . '/public/admin/gm64.php';
    if (!is_file($houseFile)) {
        echo '<p class="bad">房屋管理文件不在。</p>';
    } else {
        if (!defined('XY_GM_ROUTER_AUTH')) {
            define('XY_GM_ROUTER_AUTH', true);
        }
        include $houseFile;
    }
    echo '</div>';
} else {
    include __DIR__ . '/Gm/page_home.php';
}
gm_foot();

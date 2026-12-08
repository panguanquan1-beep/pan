<?php
include_once("./Front/page_bootstrap.php");
// 主页菜单的静态/简易页面（按参考 pages/047~139 排版）。npc = 页面键
include_once("./Item/item_view.php");
include_once(__DIR__ . "/xy750_gongneng.php");
include_once("./Item/player_view.php");
class_exists('QuestDb');
if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
$pp = explode('_', (string)$npcc, 2);
$key = $pp[0]; $arg = isset($pp[1]) ? $pp[1] : '';
$na = function ($t) use ($key) { return iv_link($t, 746, '750_' . $key); };
$back = iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
$backScene = $back . iv_link('返回场景', 2, 0) . "<br/>";
$eq = "=====================<br/>";

// 任务说明里的 <br/> 需要当成换行输出，不能再被转义成原文。
$qh = function ($s) use ($wjid) {
    $nm = '';
    $info = pv_info($wjid);
    if ($info && isset($info['玩家名字'])) $nm = $info['玩家名字'];
    return str_replace(array('&lt;br/&gt;', '&lt;br&gt;', '&lt;br /&gt;'), '<br/>', iv_h(QuestDb::sub($s, $nm)));
};


// 功能子页用完整 npc 键（含下划线），避免被 explode("_", 2) 拆开
$__gn = (string)$npcc;
$__gnDone = false;
if ($__gn === 'gongneng') { gn_page_gongneng(); $__gnDone = true; }
elseif ($__gn === 'cunshu') { gn_page_cunshu(); $__gnDone = true; }
elseif ($__gn === 'xianshi') { gn_page_xianshi(); $__gnDone = true; }
elseif ($__gn === 'xs_set') { gn_do_xs_set(); $__gnDone = true; }
elseif ($__gn === 'chat_off') { gn_do_chat(0); $__gnDone = true; }
elseif ($__gn === 'chat_on') { gn_do_chat(1); $__gnDone = true; }
elseif ($__gn === 'gift_off') { gn_do_gift(0); $__gnDone = true; }
elseif ($__gn === 'gift_on') { gn_do_gift(1); $__gnDone = true; }
elseif ($__gn === 'phone') { gn_page_phone(); $__gnDone = true; }
elseif ($__gn === 'phone_set') { gn_do_phone(); $__gnDone = true; }
elseif ($__gn === 'qkl') { gn_page_qkl(); $__gnDone = true; }
elseif ($__gn === 'qkl_set') { gn_do_qkl_set(); $__gnDone = true; }
elseif ($__gn === 'qkl_v') { if (isset($_POST['qklpass']) || (isset($_POST['submit']) && isset($_POST['qklpass']))) gn_do_verify(); else gn_page_verify(); $__gnDone = true; }
elseif ($__gn === 'logout') { gn_do_logout(); $__gnDone = true; }
elseif ($__gn === 'heiming') { gn_page_heiming(); $__gnDone = true; }
elseif (strpos($__gn, 'xs_on_') === 0) { gn_do_xs_flag(substr($__gn, 6), 1); $__gnDone = true; }
elseif (strpos($__gn, 'xs_off_') === 0) { gn_do_xs_flag(substr($__gn, 7), 0); $__gnDone = true; }
elseif (strpos($__gn, 'hm_del_') === 0) { gn_do_hm_del((int)substr($__gn, 7)); $__gnDone = true; }
if ($__gnDone) {
    // already rendered
} elseif (in_array($key, \Hxxy\Module\Quest\QuestBoard::JIAN, true)) {
    $html = \Hxxy\Module\Quest\QuestBoard::hua($key, (string) $arg);
    if ($html === null) {
        return;
    }
    include dirname(__DIR__, 3) . '/src/Module/Quest/views/board.php';
} else
switch ($key) {
case 'gongneng': // 065 功能（对照参考服，去掉阵营|成就）
    gn_page_gongneng();
    break;
case 'cunshu':
    gn_page_cunshu();
    break;
case 'xianshi':
    gn_page_xianshi();
    break;
case 'phone':
    gn_page_phone();
    break;
case 'qkl':
    gn_page_qkl();
    break;
case 'logout':
    gn_do_logout();
    break;
case 'heiming':
    gn_page_heiming();
    break;

case 'xiulian': // 067 修炼
    echo "这里可以进行角色修炼<br/>";
    echo $na('金丹') . "|" . $na('道行') . "<br/>";
    echo $na('如意精灵') . "|超级金丹<br/>";
    echo $na('【修炼金刚之力】') . "<br/>";
    echo $na('【修炼佛印之力】') . "<br/>";
    echo $na('【修炼玄武之力】') . "<br/>";
    echo $na('【修炼心法-重伤】') . "<br/>";
    echo "=====================<br/>" . $eq . $backScene;
    break;
case 'yule': // 073 娱乐
    echo "★★★西游娱乐大厅★★★<br/>===============<br/>";
    echo "〖金豆〗猜真假<br/>你可以金豆选择放在你的左/右手，如果别人猜中了〖金豆〗归他，反之别人会将输给你同样多数量的〖金豆〗！<br/>";
    echo $na('放〖金豆〗到左手') . "|" . $na('放〖金豆〗到右手') . "<br/>============<br/>" . $na('打地鼠（消耗【游乐券】x1）') . "<br/>============<br/>" . $backScene;
    break;
case 'gonglve': // 075 攻略
    echo "在这里可以学习一些游戏攻略，方便更好的在西游行走！<br/>";
    echo $na('【等级升级篇】再梦西游快速升级攻略！') . "<br/>" . iv_link('【武器装备篇】再梦西游武器装备宝典！', 406, 0) . "<br/>";
    echo $na('【法宝坐骑篇】再梦西游法宝坐骑指南！') . "<br/>" . $na('【婚饰徽章篇】再梦西游婚饰徽章指引！') . "<br/>" . $na('【门派转职篇】再梦西游门派转职详解！') . "<br/>";
    echo "==========================<br/>" . $backScene;
    break;
case 'tianfu': // 077 天赋
    echo "西游天赋，可以大幅提升你！<br/>你当前有共0天赋点" . $na('修炼') . "已分配0天赋点" . $na('重置') . "<br/>";
    echo "武功|" . $na('法术') . "|" . $na('奇门') . "<br/>";
    foreach (array('神龙护体', '兵器精通', '金甲战神', '法师克星', '拼命三郎', '嗜血', '坚韧') as $t) echo "{$t}（未学习）<br/>";
    echo "=========<br/>" . $backScene;
    break;
case 'baobao': // 139 宝宝
    echo "[宝宝]<br/>这里可以查看你的宝宝。<br/>你当前还没有宝宝。<br/>============<br/>" . $backScene;
    break;
case 'seen': // 134 你看到
    $me = pv_pos($wjid);
    echo "你周围的玩家有：<br/>";
    $n = 0;
    if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}
    foreach (pv_all_ids() as $id) {
        if ($id == $wjid || !xy_player_is_online($id) || pv_pos($id) !== $me) continue;
        $p = pv_info($id); if (!$p) continue;
        $vip = (int)RuyiDb::getVipLevel($id);
        $img = '';
        if ($vip > 0) {
            $img = '<img src="' . RuyiDb::vipImg($vip) . '" alt="VIP' . $vip . '" style="width:18px;height:18px;vertical-align:middle;"/>';
        }
        echo $img . iv_link((++$n) . '.' . iv_h($p['玩家名字']), 742, $id) . "<br/>";
    }
    if (!$n) echo "暂无其他玩家<br/>";
    echo $back;
    break;
case 'map': // 127 查看地图
    $pos = explode(',', pv_pos($wjid));
    if (!class_exists('MapStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MapStore');
}
    $loc = MapStore::loc((int)$pos[0], (int)$pos[1]);
    if (!$loc) $loc = array('name' => '未知地点');
    if (!class_exists('RefImg', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RefImg');
}
    $mm = RefImg::minimap(preg_replace('/\(危\)/u', '', strip_tags($loc['name']))); // 参考 971：小地图独占首行
    if ($mm !== '') echo $mm . "<br/>";
    echo iv_h($loc['name']) . "<br/>当前位置:(" . (int)$pos[0] . "，" . (int)$pos[1] . ")<br/>";
    $near = array();
    if (!empty($loc['exits'])) foreach ($loc['exits'] as $e) if (!empty($e['name'])) $near[] = iv_h($e['name']) . "（" . (int)$pos[0] . "," . (isset($e['dty']) ? (int)$e['dty'] : 0) . "）";
    echo "区域坐标:" . ($near ? implode('、', $near) : '无') . "<br/>==============<br/>" . $backScene;
    break;
default:
    echo "该功能暂未开放<br/>" . $back;
}

<?php
// 使用物品：结果显示在背包顶部；装备=穿上，回到装备页
include_once("./wp/item_view.php");
include_once("./wj/battle_return.php");
include_once("./core/page_bootstrap.php");
require_once(__DIR__ . "/../../lib/PlayerDb.php"); // 引入玩家数据库类

$ivTopMsg = ''; $ivGo = 701;
if (page_lock()) {
    $r = ItemDb::row($wjid, $npcc);
    if (!$r || $r['location'] !== 'bag') {
        $ivTopMsg = "物品不存在！<br/>";
    } elseif ((int)$r['category_id'] === 1) {
        $res = ItemDb::equip($wjid, $r['id'], iv_player_level($wjid));
        if ($res === true) { iv_refresh_stats($wjid); $ivTopMsg = "你装备了" . iv_name($r, false) . "<br/>"; $ivGo = 709; }
        else $ivTopMsg = iv_h($res) . "！<br/>";
    } elseif ((int)$r['punch_holes'] > 0) {
        $ivTopMsg = iv_h($r['name']) . "不能直接使用<br/>"; $npccCat = 5;
    
    // ======== 【专属拦截通道】 ========
    } elseif ((int)$r['item_id'] === 9302) { // 〖金龙宝箱〗
        ItemDb::consume($wjid, 9302, 1, 'use_box');
        ItemDb::give($wjid, 9540, 1, 'use_box');
        $ivTopMsg = "得到【金龙之息】x1<br/>";
        if (mt_rand(1, 888) == 1) {
            ItemDb::give($wjid, 9541, 1, 'use_box');
            $ivTopMsg .= "得到〖八级魔化五爪金龙召唤箱〗x1<br/>";
        }
        $ivTopMsg .= "失去〖金龙宝箱〗x1<br/>";
    } elseif ((int)$r['item_id'] === 9309) { // 〖八级召唤箱〗
        ItemDb::consume($wjid, 9309, 1, 'use_box');
        include("./template/xy791.php");
        return;
    } elseif ((int)$r['item_id'] === 9311) { // 〖九级召唤箱〗
        include("./template/xy795.php");
        return;
    } elseif ((int)$r['item_id'] === 9312) { // 〖十级召唤箱〗
        include("./template/xy795.php");
        return;
    } elseif ((int)$r['item_id'] === 9314) { // 〖灵气固元心法〗
        $xinfa_lv = (int)PlayerDb::get($wjid, 'lingqi_xinfa_lv', '0');
        if ($xinfa_lv >= 10) {
            $ivTopMsg = "你的心法已经达到最高层（10层）了，无法继续使用！<br/>";
        } else {
            ItemDb::consume($wjid, 9314, 1, 'use_xinfa');
            $xinfa_lv++;
            PlayerDb::set($wjid, 'lingqi_xinfa_lv', (string)$xinfa_lv);
            $ivTopMsg = "恭喜！你成功领悟了【灵气固元心法】第 " . $xinfa_lv . " 层！<br/>";
            if ($xinfa_lv == 1) {
                $ivTopMsg .= "你的灵气石已经激活【永不掉落】属性！<br/>";
            } else {
                $ivTopMsg .= "现在你可以去背包查看灵气石，进行心法打孔了！<br/>";
            }
        }
        // 这里什么都不用加，$ivGo 默认是 701，它会自动往下走去刷新背包
    // ======== 之源宝箱开箱通道 ========
} elseif (in_array((int)$r['item_id'], array(9608, 9609, 9610, 9611, 9612, 9613, 9614, 9615))) {
    $box_id = (int)$r['item_id'];
    
    // 定义宝箱对应的奖池 (ID)
    $prizes = array(
        9608 => array(9584, 9585, 9586), // 一级防具 (攻/防/魔)
        9609 => array(9587, 9588, 9589), // 二级防具
        9610 => array(9590, 9591, 9592), // 三级防具
        9611 => array(9593, 9594, 9595), // 四级防具
        9612 => array(9596, 9597, 9598), // 一级兵器
        9613 => array(9599, 9600, 9601), // 二级兵器
        9614 => array(9602, 9603, 9604), // 三级兵器
        9615 => array(9605, 9606, 9607)  // 四级兵器
    );
    
    // 扣除宝箱
    ItemDb::consume($wjid, $box_id, 1, 'use_box');
    
    // 随机抽取一个奖励
    $win_id = $prizes[$box_id][mt_rand(0, 2)];
    $def = ItemDb::def($win_id);
    $win_name = $def ? $def['name'] : '未知之源';
    
    // 发给玩家
    ItemDb::give($wjid, $win_id, 1, 'use_box');
    
    // 提示
    $ivTopMsg = "恭喜你！打开宝箱获得了 " . $win_name . " x1<br/>";
    $ivTopMsg .= "失去" . iv_h($r['name']) . " x1<br/>";
    // ======== 原有旧物品逻辑，原封不动 ========
    } else {
        ob_start(); include("./wp/item_use.php"); $ivTopMsg = ob_get_clean();
        if (!empty($itemPickPending)) $ivGo = 0;
        if ($r['effect_type'] === 'teleport_menu' && $itemUseOk) $ivGo = 0;
        if ($r['effect_type'] === 'return_town' && $itemUseOk) $ivGo = 2;
    }
    page_unlock();
}

if ($ivGo === 0) { 
    echo $ivTopMsg; 
    echo "----------<br/>" . iv_link('返回列表', 701, 0, iv_context_extra()) . "<br/>" . br_iv_link('0') . "<br/>"; 
} elseif ($ivGo === 2) {
    echo $ivTopMsg;
    include("./template/xy002.php");
} else { 
    // 返回背包时恢复进入详情/使用前的分类，页码 pg 由原请求继续保留。
    $npcc = isset($npccCat) ? $npccCat : (isset($_GET['bagcat']) ? max(0, (int)$_GET['bagcat']) : 0);
    include("./template/xy" . $ivGo . ".php");
}
?>
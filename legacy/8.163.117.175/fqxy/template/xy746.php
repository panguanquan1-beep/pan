<<?php
include_once("./wj/battle_return.php");
// 被动心法综合面板（列表 + 详情）
include_once("./wp/item_view.php");
require_once(__DIR__ . "/../../lib/PlayerDb.php");

$wjid = (int)$wjid;
$param = (string)$npcc; // 接收传过来的参数

// ================= 心法配置中心 =================
$xinfa_list = array(
    'lingqi_xinfa_lv' => array(
        'name' => '〖灵气固元心法〗',
        'desc1' => '死亡掉落【灵气石】的概率降低为0！',
        'desc2' => '每层可以额外给灵气石进行心法打孔+20。'
    ),
    // 以后加新心法，直接在这里加
    // 'attack_xinfa_lv' => array('name' => '...', 'desc1' => '...', 'desc2' => '...'),
);
// ===============================================

// 判断：如果传过来的参数正好是某个心法的 key，说明要看详情
if (isset($xinfa_list[$param])) {
    $config = $xinfa_list[$param];
    $lv = (int)PlayerDb::get($wjid, $param, '0');
    
    echo "<b>" . $config['name'] . "</b><br/>";
    echo "------------------------<br/>";
    echo "当前层数：第 " . $lv . " 层<br/><br/>";
    echo "当前效果：<br/>";
    echo "- 第一层：" . $config['desc1'] . "<br/>";
    
    if ($lv > 1) {
        echo "- 第 " . $lv . " 层：" . $config['desc2'] . "<br/>";
    } else {
        echo "- <font color='#888888'>（领悟第二层可解锁后续效果）</font><br/>";
    }
    echo "------------------------<br/>";
    
    // 返回目录按钮
    echo iv_link('返回心法列表', 746, '12_0') . "<br/>";
    
} else {
    // 否则，显示心法列表
    $has_xinfa = false;
    $output = "";
    
    foreach ($xinfa_list as $key => $config) {
        $lv = (int)PlayerDb::get($wjid, $key, '0');
        if ($lv > 0) {
            $has_xinfa = true;
            // 生成指向当前页面(746)的链接，把心法key传过去
            $output .= iv_link($config['name'] . " 第 " . $lv . " 层", 746, $key) . "<br/>";
        }
    }
    
    if (!$has_xinfa) {
        echo "你尚未领悟任何被动心法。<br/>";
    } else {
        echo "<b>[我的被动心法]</b><br/>";
        echo "------------------------<br/>";
        echo $output;
        echo "------------------------<br/>";
    }
    
    // 原有的返回上级按钮
    $pp = explode('_', $param, 2);
    echo iv_link('返回上一级', (int)$pp[0] ? (int)$pp[0] : 11, isset($pp[1]) ? $pp[1] : 0) . "<br/>";
}

echo br_iv_link('0') . "<br/>";
?>
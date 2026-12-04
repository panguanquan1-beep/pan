<?php
// 八级魔化五爪金龙召唤箱 -> 选择界面
include_once("./Item/item_view.php");

// ================= 顶部：四选一专属区 =================
echo "<div style='background:#f9f9f9; padding:10px; border-bottom:2px dashed #ccc; margin-bottom:10px;'>";
echo "★★★★★请选择一件装备★★★★★<br/>";

$dragons = array(
    9541 => '【八级魔化五爪金龙(攻)】',
    9542 => '【八级魔化五爪金龙(魔)】',
    9543 => '【八级魔化五爪金龙(防)】',
    9544 => '【八级魔化五爪金龙(血)】'
);

$links = array();
foreach ($dragons as $id => $name) {
    $links[] = iv_link($name, 792, $id);
}
echo $links[0] . " | " . $links[1] . "<br/>";
echo $links[2] . " | " . $links[3] . "<br/>";
echo "★★★★★★★★★★";
echo "</div>";
// ========================================================

// ================= 下面：完全复刻 xy701.php 的原版逻辑 =================
$cat = (int)$npcc;
$cats = ItemDB::categories();
if (!isset($cats[$cat])) $cat = 0;
if (!empty($ivTopMsg)) echo $ivTopMsg;

list($bagCap, $whCap) = iv_bag_cap($wjid);
echo "银两:" . iv_money(iv_silver($wjid)) . "<br/>";
echo "负重:" . ItemDB::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
echo "仓库:" . ItemDB::weight($wjid, 'warehouse') . "/" . $whCap . "<br/>";

echo iv_tabs(791, $cat); // 调用系统原版分类标签函数

$kw = isset($_POST['kw']) ? trim($_POST['kw']) : '';
$fid = cmd_link(791, $cat);
echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'><input name='kw' type='text' value=\"".iv_h($kw)."\"/><input name='submit' type='submit' title='物品搜索' value='物品搜索'/></form>";

$list = ItemDB::bagList($wjid, $cat, 'bag', true);

$title = $cat ? ($cat == 1 ? '装备' : ($cat == 5 ? '其它物品' : $cats[$cat])) : '物品';
if ($kw !== '') { 
    $f = array(); 
    foreach ($list as $r) if (strpos($r['name'], $kw) !== false) $f[] = $r; 
    $list = $f; 
}

if (!$list) {
    $empty = $cat ? ($cat == 5 ? '其它物品' : $cats[$cat]) : '物品';
    echo "你身上没有任何".iv_h($empty)."<br/>";
    $from = $sto = 0; $nav = "";
} else {
    echo "你身上有".iv_h($title).":<br/>";
    list($from, $sto, $nav) = iv_pager(count($list), 791, $cat);
}

for ($i = $from; $i < $sto; $i++) {
    $r = $list[$i];
    if ($r['location'] === 'listing') echo '[售]';
    
    // 【核心修改】：把数量 xXXX 跟前面的名字包裹在同一个超链接里
    echo iv_link(($i + 1) . '.' . iv_name($r, false) . ' x' . iv_qty($r['qty']), 702, $r['id']) . ' ' . iv_link('使用', 703, $r['id']) . "<br/>";
}
echo $nav;

echo iv_link('挂牌物品列表', 714, 0) . "<br/>";
echo "----------<br/>";
echo iv_link('我的装备', 709, 0) . "<br/>";
echo iv_link('我的状态', 11, 0) . "<br/>";
echo iv_link('Y币赞助<br/>');
echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
?>
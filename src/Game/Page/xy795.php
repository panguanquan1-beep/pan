<?php
// 九/十级魔化五爪金龙召唤箱 -> 通用开箱页面
include_once("./Item/item_view.php");

// 1. 智能判断当前开的是哪个箱子
$current_box_id = (int)$r['item_id']; 

if ($current_box_id === 9311) {
    $box_id = 9311;
    $dragon_id = 9545;
    $box_name = '〖九级魔化五爪金龙召唤箱〗';
} elseif ($current_box_id === 9312) {
    $box_id = 9312;
    $dragon_id = 9546;
    $box_name = '〖十级魔化五爪金龙召唤箱〗';
} else {
    echo "未知的箱子类型！<br/>";
    return;
}

// 2. 扣除箱子并发放对应的龙
ItemDb::consume($wjid, $box_id, 1, 'use_box');
$def = ItemDb::def($dragon_id);
$dragon_name = $def ? $def['name'] : '未知金龙';
\Hxxy\Player\BagService::kai()->legacyGive($wjid, $dragon_id, 1, 'use_box');

// 3. 输出极简提示 (保持纯净，不搞花里胡哨)
echo "得到" . $dragon_name . " x1<br/>";
echo "失去" . $box_name . "x1<br/>";
echo "------------------------<br/>";

// 4. 无缝衔接背包列表
$cat = (int)$npcc;
$cats = ItemDB::categories();
if (!isset($cats[$cat])) $cat = 0;

list($bagCap, $whCap) = iv_bag_cap($wjid);
echo "银两:" . iv_money(iv_silver($wjid)) . "<br/>";
echo "负重:" . ItemDB::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
echo "仓库:" . ItemDB::weight($wjid, 'warehouse') . "/" . $whCap . "<br/>";

echo iv_tabs(701, $cat); 

$kw = isset($_POST['kw']) ? trim($_POST['kw']) : '';
$fid = cmd_link(701, $cat);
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
    list($from, $sto, $nav) = iv_pager(count($list), 701, $cat); 
}

for ($i = $from; $i < $sto; $i++) {
    $r = $list[$i];
    if ($r['location'] === 'listing') echo '[售]';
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
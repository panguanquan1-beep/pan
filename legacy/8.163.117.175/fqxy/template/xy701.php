<?php
// 背包（参考：银两/负重/仓库/分类标签/搜索/每页20条）
include_once("./wp/item_view.php");
$__bagMem = iv_bag_memory_load();
$__savedPg = $__bagMem[0];
$__savedCat = $__bagMem[1];
$kw = isset($_POST['kw']) ? trim($_POST['kw']) : '';
// 从场景/快捷方式进入（无 pg、无 bagcat、npc 为 0、不是搜索）时恢复上次页码和分类。
// 点分类标签、翻页、从物品详情返回时都带有 pg 或 bagcat 或非 0 的 npc，不走恢复。
$__bagFresh = !isset($_GET['pg']) && !isset($_GET['bagcat']) && (int)$npcc === 0 && $kw === '';
if (isset($_GET['bagcat'])) {
    $cat = (int)$_GET['bagcat'];
} else {
    $cat = (int)$npcc;
}
if ($__bagFresh) {
    $cat = $__savedCat;
    if ($__savedPg > 1) {
        $_GET['pg'] = $__savedPg;
    }
}
$cats = ItemDB::categories();
if (!isset($cats[$cat])) $cat = 0;
if (!empty($ivTopMsg)) echo $ivTopMsg;
list($bagCap, $whCap) = iv_bag_cap($wjid);
echo "银两:" . iv_money(iv_silver($wjid)) . "<br/>";
echo "负重:" . ItemDB::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
echo "仓库:" . ItemDB::weight($wjid, 'warehouse') . "/" . $whCap . "<br/>";
echo iv_tabs(701, $cat);
$fid = cmd_link(701, $cat);
echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'><input name='kw' type='text' value=\"".iv_h($kw)."\"/><input name='submit' type='submit' title='物品搜索' value='物品搜索'/></form>";
$title = $cat ? ($cat == 1 ? '装备' : ($cat == 5 ? '其它物品' : $cats[$cat])) : '物品';
$list = ItemDB::bagList($wjid, $cat, 'bag', true);
if ($kw !== '') { $f = array(); foreach ($list as $r) if (strpos($r['name'], $kw) !== false) $f[] = $r; $list = $f; }
if (!$list) {
    $empty = $cat ? ($cat == 5 ? '其它物品' : $cats[$cat]) : '物品';
    echo "你身上没有任何".iv_h($empty)."<br/>";
    $from = $sto = 0; $nav = "";
} else {
    echo "你身上有".iv_h($title).":<br/>";
    list($from, $sto, $nav) = iv_pager(count($list), 701, $cat);
}
$ivBagExtra = iv_context_extra($cat);
for ($i = $from; $i < $sto; $i++) {
    $r = $list[$i];
    if ($r['location'] === 'listing') echo '[售]';
    echo iv_link(($i + 1) . '.' . iv_name($r, false) . ' x' . iv_qty($r['qty']), 702, $r['id'], $ivBagExtra) . ' ' . iv_link('使用', 703, $r['id'], $ivBagExtra) . "<br/>";
}
echo $nav;
echo iv_link('挂牌物品列表', 714, 0) . "<br/>";
echo "----------<br/>";
echo iv_link('我的装备', 709, 0) . "<br/>";
echo iv_link('我的状态', 11, 0) . "<br/>";
echo iv_link('Y币赞助<br/>');
include_once("./wj/battle_return.php");
echo br_iv_link('0') . "<br/>";
$__bagTotal = isset($list) && is_array($list) ? count($list) : 0;
$__bagPer = iv_page_size();
$__bagPages = max(1, (int)ceil($__bagTotal / $__bagPer));
if ($__bagTotal <= 0) {
    $__bagPg = 1;
} else {
    $__bagPg = isset($_GET['pg']) ? max(1, min($__bagPages, (int)$_GET['pg'])) : 1;
}
iv_bag_memory_save($__bagPg, $cat);
?>
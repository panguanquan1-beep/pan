<?php
// NPC 商店：购买（npc=商店_物品_数量，数量0则读 POST count），完成后回到商品列表
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
require_once __DIR__ . '/../../lib/NpcFunc.php';
$p = explode('_', (string)$npcc);
$shop = NpcFunc::shopKeyFromNpc($npcc);
$iid = isset($p[1]) ? (int)$p[1] : 0;
$n = isset($p[2]) ? (int)$p[2] : 0;
if ($n <= 0 && isset($_POST['count'])) $n = (int)$_POST['count'];
$ivTopMsg = '';
if (page_lock()) {
    $s = NpcFunc::shopGood($shop, $iid);
    list($bagCap) = iv_bag_cap($wjid);
    $total = bcmul((string)($s ? $s['price'] : 0), (string)max(0, $n), 0);
    if (!$s) $ivTopMsg = "没有这个商品！<br/>";
    elseif ($n < 1 || $n > 9999) $ivTopMsg = "请输入正确的购买数量！<br/>";
    elseif (bccomp(iv_silver($wjid), $total) < 0) $ivTopMsg = "你的银两不足！<br/>";
    elseif (ItemDb::weight($wjid, 'bag') + $n * (int)$s['weight'] > $bagCap) $ivTopMsg = "你的负重不足！<br/>";
    elseif (iv_silver_add($wjid, '-' . $total) !== false) {
        if (ItemDb::give($wjid, $iid, $n, 'npc_shop', 'shop:' . $shop) !== false) $ivTopMsg = "你花了" . fmt_silver($total) . "银两购买了" . iv_name($s, false) . "x" . $n . "<br/>";
        else { iv_silver_add($wjid, $total); $ivTopMsg = "购买失败！<br/>"; }
    }
    page_unlock();
}
$npcc = $shop;
include("./template/xy736.php");

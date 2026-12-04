<?php
// 综合超市：挂牌详情 + 购买（POST count）
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");
$r = ItemDb::listingRow((int)$npcc);
if (isset($_POST['count']) && $r) {
    $n = (int)$_POST['count'];
    if (page_lock()) {
        list($bagCap) = iv_bag_cap($wjid);
        $total = bcmul((string)$r['list_price'], (string)max(0, $n), 0);
        if ($n < 1 || $n > iv_qty($r['qty'])) echo "请输入正确的购买数量！<br/>";
        elseif ((int)$r['player_id'] === (int)$wjid) echo "不能购买自己挂出的物品！<br/>";
        elseif (bccomp(iv_silver($wjid), $total) < 0) echo "你的银两不足！<br/>";
        elseif (ItemDb::weight($wjid, 'bag') + $n * (int)$r['weight'] > $bagCap) echo "你的负重不足！<br/>";
        else {
            $res = ItemDb::buyListing($wjid, $r['id'], $n);
            if ($res === true) {
                iv_silver_add($wjid, '-' . $total);
                iv_silver_add($r['player_id'], $total);
                echo "你在综合超市花了" . fmt_silver($total) . "银两从" . iv_h(iv_player_name($r['player_id'])) . "购买了" . iv_name($r, false) . "x" . $n . "<br/>";
            } else echo iv_h($res) . "！<br/>";
        }
        page_unlock();
    }
    $r = ItemDb::listingRow((int)$npcc);
}
if (!$r) {
    echo "该物品已经卖完了<br/>";
} else {
    $d = ItemDb::def($r['item_id']);
    echo iv_name($r, false) . "<br/>";
    echo "道具类别:" . iv_h(ItemDb::typeText($d)) . "<br/>" . iv_bind_prefix($d) . iv_h($d['description']) . "<br/>";
    if ((int)$d['category_id'] === 1) echo "宝石孔：" . (int)$r['holes'] . "<br/>";
    echo iv_attr_lines($d['id'], $r);
    if ((int)$d['level_req'] > 1 || (int)$d['category_id'] === 1) echo "需要等级" . (int)$d['level_req'] . "级<br/>";
    echo "重量:" . (int)$d['weight'] . "<br/>";
    echo "销售价格:" . fmt_silver($r['list_price']) . "<br/>";
    echo "拍卖人:" . iv_h(iv_player_name($r['player_id'])) . "(" . (int)$r['player_id'] . ")<br/>";
    echo "剩余数量:" . iv_qty($r['qty']) . "<br/>";
    list($bagCap) = iv_bag_cap($wjid);
    echo "你的银两:" . iv_money(iv_silver($wjid)) . "<br/>你的负重:" . ItemDb::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
    $fid = cmd_link(734, $r['id']);
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>购买数量:<input name='count' type='text' value='1'/><br/><input name='submit' type='submit' value='购买'/></form>";
}
echo "----------<br/>" . iv_link('返回上级', 733, $r ? $r['item_id'] : 0) . "<br/>" . iv_link('综合超市', 731, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";

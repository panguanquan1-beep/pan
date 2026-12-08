<?php
// 购买别人挂牌的物品。先扣买家银两，物品转过去，再把银两记到卖家账上。
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");
$rid = (int)$npcc;
$r = ItemDb::listingRow($rid);
if (!$r) {
    echo "该物品已被买走或撤消<br/>";
    echo "----------<br/>" . iv_link('返回超市', 730, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
    return;
}
$seller = (int)$r['player_id'];
$back = iv_link('返回摊位', 745, $seller) . "<br/>" . iv_link('返回超市', 730, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
if ((int)$wjid === $seller) {
    echo "不能购买自己挂出的物品<br/>----------<br/>" . $back;
    return;
}
$gone = false;
if (isset($_POST['submit'])) {
    if (!page_lock()) {
        echo "系统繁忙，请稍后再试<br/>----------<br/>" . $back;
        return;
    }
    $qtyIn = isset($_POST['qty']) ? trim((string)$_POST['qty']) : '';
    $r = ItemDb::listingRow($rid);
    if (!$r || (int)$r['player_id'] !== $seller) {
        echo "该物品已被买走或撤消<br/>";
        $gone = true;
    } elseif (!preg_match('/^[1-9]\d{0,17}$/', $qtyIn) || BigQty::gt($qtyIn, $r['qty'])) {
        echo "请输入正确的数量！<br/>";
    } elseif (BigQty::isZero($r['list_price'])) {
        echo "这件物品的售价有误，暂时不能购买<br/>";
    } else {
        $cost = BigQty::mul($r['list_price'], $qtyIn);
        list($cap) = iv_bag_cap($wjid);
        $needW = (int)$r['weight'] * (int)$qtyIn;
        if (BigQty::cmp(iv_silver($wjid), $cost) < 0) {
            echo "银两不足，需要" . fmt_silver($cost) . "<br/>";
        } elseif (ItemDb::weight($wjid, 'bag') + $needW > $cap) {
            echo "背包负重不足<br/>";
        } elseif (iv_silver_add($wjid, '-' . $cost) === false) {
            echo "银两不足，需要" . fmt_silver($cost) . "<br/>";
        } else {
            $ok = ItemDb::buyListing($wjid, $r['id'], $qtyIn);
            if ($ok !== true) {
                iv_silver_add($wjid, $cost);
                echo (is_string($ok) ? iv_h($ok) : "购买失败") . "<br/>";
            } elseif (iv_silver_add($seller, $cost) === false) {
                echo "物品已经买下，卖家银两没有入账，请联系管理员<br/>";
                $gone = true;
            } else {
                echo "你花费" . fmt_silver($cost) . "，买下了" . iv_name($r, false) . "x" . iv_qty($qtyIn) . "<br/>";
                echo "----------<br/>" . $back;
                page_unlock();
                return;
            }
        }
    }
    page_unlock();
}
if ($gone) {
    echo "----------<br/>" . $back;
    return;
}
$fid = cmd_link(734, $rid);
echo iv_name($r, false) . "<br/>";
echo "卖家：" . iv_h(iv_player_name($seller)) . "<br/>";
echo "单价：" . fmt_silver($r['list_price']) . "<br/>";
echo "在售：" . iv_qty($r['qty']) . "<br/>";
echo "你身上有银两:" . fmt_silver(iv_silver($wjid)) . "<br/>";
echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1" . iv_context_extra() . "' method='post'>数量：<input name='qty' type='text' value='1'/><br/>"
   . "<input name='submit' type='submit' value='购买'/></form>";
echo "----------<br/>" . $back;

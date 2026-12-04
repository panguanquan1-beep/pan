<?php
// 挂出销售：整堆挂牌，价格为单价
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");
$r = ItemDb::row($wjid, $npcc);
if (!$r || $r['location'] !== 'bag') { echo "物品不存在！<br/>"; iv_footer_detail(); return; }
if (isset($_POST['price'])) {
    $price = trim($_POST['price']);
    if (page_lock()) {
        if (!preg_match('/^[1-9]\d{0,17}$/', $price)) echo "请输入正确的销售价格！<br/>";
        elseif ($r['locked']) echo "物品已上锁，不能销售！<br/>";
        elseif ($r['bound'] || !$r['can_sell']) echo "该物品已绑定，不能销售！<br/>";
        elseif (ItemDb::listRow($wjid, $r['id'], $price)) {
            echo "已把" . iv_name($r, false) . "挂牌销售列表，销售价格为" . fmt_silver($price) . "银两<br/>";
            echo "----------<br/>" . iv_link('挂牌物品列表', 714, 0) . "<br/>" . iv_link('返回列表', 701, 0, iv_context_extra()) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
            page_unlock();
            return;
        } else echo "挂牌失败！<br/>";
        page_unlock();
    }
}
$fid = cmd_link(712, $r['id']);
$ivContextExtra = iv_context_extra();
echo "请输入" . iv_name($r, false) . "的销售价格(原价" . fmt_silver($r["price"]) . "银两)：<br/>";
echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1$ivContextExtra' method='post'><input name='price' type='text' value='" . (int)$r['price'] . "'/><br/>"
   . "<input name='submit' type='submit' value='挂出销售'/></form>";
iv_footer_detail();

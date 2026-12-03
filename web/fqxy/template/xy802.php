<?php
// VIP3 专属礼包已改为登录时通过系统消息自动发放，不再提供手动领取入口。
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");

echo "<font color=red>VIP3专属好礼已改为登录时自动发放</font><br/>";
echo "<font color=black>如意VIP等级≥3的玩家，登录时会通过系统消息收到【至臻·站岗灵符】x1（不可交易，只能使用一次），并直接放入背包。</font><br/>";
echo "<font color=black>如已发放，可在留言箱查看系统消息；无需在此页面领取。</font><br/>";
echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
echo iv_link('返回场景', 2, 0) . "<br/>";
?>

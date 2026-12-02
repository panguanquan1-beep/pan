<?php
require_once __DIR__ . '/../../lib/Marriage.php';
include_once("./core/page_bootstrap.php");
include_once("./core/helpers.php");

if (page_lock()) {
    $res = Marriage::divorce((int)$wjid);
    echo "[招亲大使 - 离婚登记]<br/>";
    echo "<font color=" . ($res['ok'] ? 'green' : 'red') . ">" . htmlspecialchars($res['msg'], ENT_QUOTES, 'UTF-8') . "</font><br/>";
    echo "离婚后双方恢复单身，婚戒、婚链装备格会自动隐藏。<br/>";
    echo "----------<br/>";
    echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(212, 0) . "&&sid={$a1}'><font color=blue>返回婚姻登记</font></a><br/>";
    echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(2, 0) . "&&sid={$a1}'><font color=blue>返回游戏</font></a><br/>";
    page_unlock();
}
?>

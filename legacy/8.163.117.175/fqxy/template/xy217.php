<?php
require_once __DIR__ . '/../../lib/Marriage.php';
include_once("./core/page_bootstrap.php");
include_once("./core/helpers.php");

if (page_lock()) {
    echo "[长安乐坊 - 招亲大使]<br/>";
    echo "女儿国公主正在招选驸马。花费9金豆即可申请成为女儿国驸马，并激活已婚状态。<br/>";
    echo "----------<br/>";
    $confirmed = isset($_GET['confirm']) && (string)$_GET['confirm'] === '1';
    if (!$confirmed) {
        $confirmCmd = cmd_link(217, 0);
        echo "<a href='xy.php?uid={$wjid}&&cmd={$confirmCmd}&&sid={$a1}&&confirm=1'><font color=blue>确认花费9金豆申请成为女儿国驸马</font></a><br/>";
        echo "点击确认后立即扣除9金豆；若当前已有配偶，将不会扣除。<br/>";
    } else {
        $res = Marriage::marryPrincess((int)$wjid);
        echo "<font color=" . ($res['ok'] ? 'green' : 'red') . ">" . htmlspecialchars($res['msg'], ENT_QUOTES, 'UTF-8') . "</font><br/>";
    }
    echo "----------<br/>";
    echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(709, 0) . "&&sid={$a1}'><font color=blue>我的装备</font></a><br/>";
    echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(216, 0) . "&&sid={$a1}'><font color=blue>我要离婚</font></a><br/>";
    echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(2, 0) . "&&sid={$a1}'><font color=blue>返回游戏</font></a><br/>";
    page_unlock();
}
?>

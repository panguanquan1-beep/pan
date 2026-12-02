<?php
$blzd4 = 1;
// 首页结婚邀请提示：直接读取婚姻申请数据库，不再依赖旧 bl3.ini 邀请缓存。
require_once __DIR__ . '/../../lib/Marriage.php';
include_once(__DIR__ . '/../core/helpers.php');

$__marriageInvites = Marriage::pendingFor((int)$wjid);
if ($__marriageInvites) {
    echo "<font color=black>结婚邀请信息：</font><br>";
    echo "<font color=black>------------------------------</font><br>";
    foreach ($__marriageInvites as $__invite) {
        $__fromName = $__invite['from_name'] !== null ? $__invite['from_name'] : ('玩家' . $__invite['from_id']);
        echo htmlspecialchars($__fromName, ENT_QUOTES, 'UTF-8') . "向你发起了结婚邀请。<br>";
        if (trim((string)$__invite['message']) !== '') {
            echo "留言：" . htmlspecialchars($__invite['message'], ENT_QUOTES, 'UTF-8') . "<br>";
        }
        $__acceptCmd = cmd_link(214, (int)$__invite['id']);
        $__rejectCmd = cmd_link(215, (int)$__invite['id']);
        echo "<a href='xy.php?uid={$wjid}&&cmd={$__acceptCmd}&&sid={$a1}'><font color=blue>接受</font></a><font color=black>|</font>";
        echo "<a href='xy.php?uid={$wjid}&&cmd={$__rejectCmd}&&sid={$a1}'><font color=blue>拒绝</font></a><br>";
    }
    echo "<font color=black>------------------------------</font><br>";
}
?>

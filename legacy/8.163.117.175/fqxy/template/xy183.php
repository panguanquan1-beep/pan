<?php
// 旧住宅参观邀请已停用，避免继续写入旧访客缓存。
echo '<font color=red>旧住宅系统已停用。</font><br>';
echo "<a href='xy.php?uid=" . (int)$wjid . "&&cmd=" . (int)$cmid . "&&sid=" . htmlspecialchars($a1, ENT_QUOTES, 'UTF-8') . "'>返回游戏</a><br>";
?>

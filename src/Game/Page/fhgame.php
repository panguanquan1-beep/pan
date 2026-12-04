<?php
// 参考站页面末尾只有[返回游戏]，不再输出"返回游戏首页"；仅当本页没有返回游戏链接时补一个
if (!isset($clj) || !is_array($clj) || !in_array(2, $clj)) {
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
}
?>

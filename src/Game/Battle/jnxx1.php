<?php
if ($jn >= 8) {
    $__jnLabel = "快捷键" . $jn . "（宠物物品）:";
    $__jnPage = 804;
} else {
    $__jnLabel = "快捷键" . $jn . ":";
    $__jnPage = 15;
    $jn = $jn . '_s';
}
if($jnid>0){
if ((int)$jnid === 3 && in_array((int)$jnfl, array(1, 3), true)) {
    $jnnamex = '捕捉';
}
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$__jnPage;
$npc[]=$jn;
echo "<font color=black>".$__jnLabel."</font><a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>".$jnnamex."</font></a>"."<br>";
}else{
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$__jnPage;
$npc[]=$jn;
echo "<font color=black>".$__jnLabel."</font>"."<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>选择</font></a>"."<br>";
}
?>

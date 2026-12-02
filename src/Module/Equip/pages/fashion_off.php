<?php

/**
 * 时装页已关闭。坐骑仍在装备栏按部位穿上、卸下。
 */

echo '<font color=red>时装玩法已关闭。</font><br/>';
echo '坐骑在我的装备里穿上、卸下，属性加成仍算在装备上。<br/>';
$lian = new \Hxxy\View\Lian();
echo $lian->jiu('我的装备', 709, 0) . '<br/>';
echo $lian->fanHui() . '<br/>';

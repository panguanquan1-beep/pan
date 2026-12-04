<?php
/**
 * 钱庄主页（Phase C 示范重构）
 * UI / 链接 / 玩法与旧版完全一致
 */
include_once("./Front/helpers.php");
include_once("./Front/page_bootstrap.php");

if (page_lock()) {

    include("./State/yl_ini.php");

    echo "<font color=black>钱庄存款：</font></a>";
    include("Item/ckwarehouse.php");

    echo cmd_a("我要存款", 258) . "<br>";
    echo cmd_a("我要取款", 259) . "<br>";

    echo "<font color=black>------</font>"."<br>";

    // 返回上级（NPC 铁算盘）
    echo cmd_a("返回上级", 7, 77) . "<br>";
    echo cmd_a("返回游戏", 2) . "<br>";

    include("fhgame.php");

    page_unlock();
}
?>

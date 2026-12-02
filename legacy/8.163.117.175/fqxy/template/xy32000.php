<?php

include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");

if (!function_exists('cs_h')) {
    function cs_h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}

if (page_lock()) {
    $moShi = 'hall';
    require dirname(__DIR__, 4) . '/src/Module/Faction/pages/country.php';
    page_unlock();
} else {
    $__uid = isset($wjid) ? (int)$wjid : 0;
    $__sid = isset($a1) ? (string)$a1 : '';
    echo "<div style=\"margin:20px;padding:16px;border:1px solid #ccc;background:#fff;color:#333;\">";
    echo "<div style=\"font-size:16px;font-weight:bold;\">国家页面校验失败或已过期</div>";
    echo "<div style=\"margin-top:8px;\">请返回游戏重新打开，或重新登录后再进入。</div>";
    if ($__uid > 0 && $__sid !== '') {
        echo "<div style=\"margin-top:12px;\"><a href=\"xy.php?uid={$__uid}&cmd=2&sid=" . htmlspecialchars($__sid, ENT_QUOTES, 'UTF-8') . "\"><font color=blue>返回游戏</font></a></div>";
    }
    echo "</div>";
}

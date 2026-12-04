<?php
/**
 * 在调用方作用域继续战斗页（不可放到函数里 include，否则 cmd 链接写不进 xy.php 的数组）。
 */
include_once dirname(__FILE__) . '/battle_return.php';
$__brYymid = br_return_id();
if ($__brYymid == 130) {
    include "Page/xy130.php";
} else {
    include "Page/xy010.php";
}
include "./Table/pz01.php";

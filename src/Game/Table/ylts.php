<?php
// 银两数字 → 中文单位（统一用 Front/helpers.php 的 fmt_silver，支持兆；输出 $ylxx，不带“两”）
include_once(__DIR__ . "/../Front/helpers.php");
$ylxx = fmt_silver($yl, false);

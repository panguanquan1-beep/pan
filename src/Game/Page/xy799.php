<?php
// 玄武门【财气宝石升级】
if (!class_exists('Xuanwumen', false)) {
    class_exists('Xuanwumen');
}
Xuanwumen::renderUpgrade(isset($npcc) ? (int)$npcc : 0);

<?php
// 玄武门【财神专属兑换】
if (!class_exists('Xuanwumen', false)) {
    class_exists('Xuanwumen');
}
Xuanwumen::renderCaishen(isset($npcc) ? (int)$npcc : 0);

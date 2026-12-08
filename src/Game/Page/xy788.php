<?php
// 玄武门【每日开宝箱额外礼】
if (!class_exists('Xuanwumen', false)) {
    class_exists('Xuanwumen');
}
Xuanwumen::renderDailyBox(isset($npcc) ? $npcc : 0);

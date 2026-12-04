<?php
/**
 * 上移页面 (cmd = 3)
 * 优先数据驱动，失败自动回退原逻辑
 */
$moveDirection = (isset($npcc) && strpos((string)$npcc, 'go_') === 0) ? substr((string)$npcc, 3) : 'up'; // go_x1 = 非方向出口（进入X）
include(__DIR__ . '/../World/move_handler.php');
?>

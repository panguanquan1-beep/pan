<?php
// 拜师成功：入派礼包
include_once(__DIR__ . "/../Item/item_view.php");
foreach (\Hxxy\Module\Menpai\Gate::join((int)$wjid, (int)$__mpNew) as $__l) echo iv_h($__l) . "<br/>";

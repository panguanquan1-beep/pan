<?php
// 卸下装备（npc=部位）。宝石和这件装备在同一笔事务里回背包，放不下就仍穿在身上。
$jie = \Hxxy\Module\Equip\EquipmentService::kai()->xie((int) $wjid, (int) $npcc);
$ivTopMsg = $jie->html;
require dirname(__DIR__, 3) . '/src/Module/Equip/pages/equip_bar.php';

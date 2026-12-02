<?php

declare(strict_types=1);

namespace Hxxy\Module\Equip;

use Hxxy\View\Lian;

/** 装备栏。旧页只调用这里，画面在 views/equip_bar.php。 */
final class EquipBarPage
{
    public static function xian(): void
    {
        $lan = EquipmentService::kai()->zhuangLan((int) ($GLOBALS['wjid'] ?? 0));
        $lian = new Lian();
        include __DIR__ . '/views/equip_bar.php';
    }
}

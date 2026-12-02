<?php

declare(strict_types=1);

namespace Hxxy\Player;

use Hxxy\Config\AppConfig;
use Hxxy\View\Lian;

/** 物品详情。旧页只调用这里，画面在 views/bag_detail.php。 */
final class BagDetailPage
{
    public static function xian(): void
    {
        $ye = BagService::kai()->xiangqing((int) ($GLOBALS['wjid'] ?? 0), (int) ($GLOBALS['npcc'] ?? 0), $_GET);
        $wen = AppConfig::legacyRoot() . '/fqxy/wj/battle_return.php';
        if (!function_exists('br_target') && is_file($wen)) {
            require_once $wen;
        }
        $huiYou = function_exists('br_target') ? br_target() : ['page' => 2, 'npc' => 0];
        $lian = new Lian();
        $tiShi = isset($GLOBALS['ivTopMsg']) ? (string) $GLOBALS['ivTopMsg'] : '';
        include __DIR__ . '/views/bag_detail.php';
    }
}

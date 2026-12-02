<?php

declare(strict_types=1);

namespace Hxxy\Player;

use Hxxy\View\Lian;

/** 背包列表。旧页只调用这里，画面在 views/bag_list.php。 */
final class BagListPage
{
    public static function xian(): void
    {
        $ye = BagService::kai()->du((int) ($GLOBALS['wjid'] ?? 0), $_GET, $_POST);
        $biaoQian = [];
        if ($ye->category !== 0) {
            $biaoQian[] = ['wen' => '全部', 'ye' => 701, 'npc' => 0, 'ewai' => '&&bagcat=0'];
        }
        foreach (BagService::fenleiShunxu() as $hao) {
            if ($hao === $ye->category || !isset($ye->categories[$hao])) {
                continue;
            }
            $biaoQian[] = ['wen' => $ye->categories[$hao], 'ye' => 701, 'npc' => $hao, 'ewai' => ''];
        }
        $lian = new Lian();
        $tiShi = isset($GLOBALS['ivTopMsg']) ? (string) $GLOBALS['ivTopMsg'] : '';
        $meiYe = BagService::PAGE_SIZE;
        include __DIR__ . '/views/bag_list.php';
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Quest;

/** 渔村主线的潮水螃蟹、未知巢穴大螃蟹；不影响其它同怪物的支线/日常。 */
final class YucunCrab
{
    public static function isTide(array $quest): bool
    {
        return self::isVillageKill($quest)
            && (($quest['name'] ?? '') === '螃蟹泛滥' || self::targets($quest, [336, 90002]));
    }

    public static function isBoss(array $quest): bool
    {
        return self::isVillageKill($quest) && self::targets($quest, [445, 5194]);
    }

    private static function isVillageKill(array $quest): bool
    {
        $id = (int) ($quest['id'] ?? 0);
        return $id >= 1002 && $id <= 1006 && in_array($quest['kind'] ?? '', ['主线', '关键'], true)
            && ($quest['goal_type'] ?? '') === 'kill';
    }

    private static function targets(array $quest, array $ids): bool
    {
        foreach (preg_split('/[,;\s]+/', (string) ($quest['goal_ref'] ?? '')) ?: [] as $target) {
            if (in_array((int) $target, $ids, true)) {
                return true;
            }
        }
        return false;
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Quest;

/** 长安三组活动任务：旧库的 min_level 可能仍为 1，入口统一用这里的门槛。 */
final class StreetQuest
{
    public const MIN_LEVEL = 30;
    public const BOSS_CHALLENGE = 2103;
    public const TRAINER = [2101, 2102, self::BOSS_CHALLENGE];
    public const MERCHANT = [2104, 2105, 2201, 2202, 2203, 2204, 2205, 2206];
    public const DONGTIAN = [2106, 2107];

    /** @return list<int> */
    public static function lockedAt(int $level): array
    {
        return $level < self::MIN_LEVEL ? [...self::TRAINER, ...self::MERCHANT, ...self::DONGTIAN] : [];
    }
}

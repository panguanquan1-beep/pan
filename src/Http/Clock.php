<?php

declare(strict_types=1);

namespace Hxxy\Http;

/**
 * 两套时间都按旧代码的算法，不合并。
 * 进区复用 sid：年月日折算后相差不超过 1200。
 * 游戏内发呆：真实 Unix 时间相差达到 1800 秒就下线。
 * 维护窗：只有 23:50–23:59，起始角色号除外。
 */
final class Clock
{
    public static function coarseSeconds(int $year, int $month, int $day, int $hour, int $minute, int $second): int
    {
        return $year * 86400 * 365
            + $month * 86400 * 30
            + $day * 86400
            + $hour * 3600
            + $minute * 60
            + $second;
    }

    public static function reuseSid(int $elapsedCoarseSeconds): bool
    {
        return $elapsedCoarseSeconds <= 1200;
    }

    public static function sessionAlive(int $elapsedUnixSeconds): bool
    {
        return $elapsedUnixSeconds >= 0 && $elapsedUnixSeconds < 1800;
    }

    public static function isMaintenanceWindow(int $hour, int $minute, int $wjid): bool
    {
        if ($wjid === \Hxxy\Player\IdService::START_PLAYER_ID) {
            return false;
        }
        return $hour >= 23 && $minute >= 50;
    }
}

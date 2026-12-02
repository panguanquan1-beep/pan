<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 账号号和角色号只在这里产生、换算、判断。
 * 新服两边都从 10000 起，一一对应。偏移量是 0，要分开时只改 OFFSET。
 */
final class IdService
{
    public const START_UID = 10000;

    public const START_PLAYER_ID = 10000;

    /** 角色号 = 账号 uid + 偏移。现在是 0，所以两个号相同。 */
    public const OFFSET = 0;

    /** 下一个账号号。传入当前最大 uid，空表传 0。 */
    public static function nextUid(int $currentMax): int
    {
        $next = $currentMax + 1;
        if ($next < self::START_UID) {
            return self::START_UID;
        }

        return $next;
    }

    /** 账号 uid 换成角色号。 */
    public static function playerId(int $uid): int
    {
        return $uid + self::OFFSET;
    }

    /** 角色号换回账号 uid。 */
    public static function uidFromPlayerId(int $playerId): int
    {
        return $playerId - self::OFFSET;
    }

    public static function isValidUid(int $id): bool
    {
        return $id >= self::START_UID;
    }

    public static function isValidPlayerId(int $id): bool
    {
        return $id >= self::START_PLAYER_ID;
    }
}

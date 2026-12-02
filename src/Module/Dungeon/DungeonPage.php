<?php

declare(strict_types=1);

namespace Hxxy\Module\Dungeon;

/** 把仓库结果交给副本结果页。 */
final class DungeonPage
{
    public static function xian(DungeonJieguo $jie): void
    {
        $cheng = !in_array($jie->ma, ['error', 'man', 'mang', 'wu'], true);
        $hang = $jie->hang;
        include __DIR__ . '/views/dungeon_result.php';
    }
}

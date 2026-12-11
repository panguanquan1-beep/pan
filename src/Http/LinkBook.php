<?php

declare(strict_types=1);

namespace Hxxy\Http;

/**
 * 把本页发出的 cmd 编号写回会话。下标算法与旧 xy_write_cmd_links 一致，不能改。
 */
final class LinkBook
{
    /**
     * @param list<mixed> $cdid
     * @param list<mixed> $clj
     * @param list<mixed> $npc
     */
    public static function write(object $iniFile, int $minId, int $maxId, array $cdid, array $clj, array $npc): void
    {
        $links = [];
        $npcs = [];
        if ($minId >= 1) {
            $i = -1;
            $q3 = self::key($cdid[$i + 1] ?? null);
            $links[$q3] = $clj[$i + 1] ?? null;
            $npcs[$q3] = $npc[$i + 1] ?? null;
            $count = $maxId - $minId + 1;
            $i = 1;
            for ($x = 0; $x < $count - 1; $x++) {
                $q3 = self::key($cdid[$i + 1] ?? null);
                $links[$q3] = $clj[$i + 1] ?? null;
                $npcs[$q3] = $npc[$i + 1] ?? null;
                $i++;
            }
        } else {
            $count = $maxId - $minId + 1;
            $i = -1;
            for ($x = 0; $x < $count; $x++) {
                $q3 = self::key($cdid[$i + 1] ?? null);
                $links[$q3] = $clj[$i + 1] ?? null;
                $npcs[$q3] = $npc[$i + 1] ?? null;
                $i++;
            }
        }
        if (method_exists($iniFile, 'replaceCategories')) {
            $iniFile->replaceCategories([
                '超链接值' => $links,
                '超链接npc值' => $npcs,
            ]);
            return;
        }
        $iniFile->delCategory('超链接值');
        $iniFile->delCategory('超链接npc值');
        $iniFile->addCategory('超链接值', $links);
        $iniFile->addCategory('超链接npc值', $npcs);
    }

    /** 空编号按空字符串下标写入，避免 PHP 8 把 null 当数组下标。 */
    private static function key(mixed $id): int|string
    {
        if ($id === null || $id === '') {
            return '';
        }
        if (is_int($id)) {
            return $id;
        }
        if (is_string($id) && preg_match('/^-?\d+$/', $id) === 1) {
            return (int) $id;
        }

        return (string) $id;
    }
}

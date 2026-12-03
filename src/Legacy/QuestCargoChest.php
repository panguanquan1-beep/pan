<?php
/** 张二娘「丢失的货物」：接任务后，海岸(1,1)(1,3)(2,2)(3,1) 出现「？宝箱」。 */
require_once __DIR__ . '/QuestDb.php';
require_once __DIR__ . '/PlayerDb.php';

class QuestCargoChest
{
    const QUEST_ID = 1103;
    const NPC_LEGACY = 90020;
    const NPC_NAME = '？宝箱';
    const KV = 'q1103_got';

    /** dtx=0 的四个海岸格（042 重建后的坐标） */
    public static $TILES = array(33 => '1,1', 35 => '1,3', 37 => '2,2', 39 => '3,1');

    public static function isChestTile($dtx, $dty)
    {
        return (int)$dtx === 0 && isset(self::$TILES[(int)$dty]);
    }

    public static function questActive($pid)
    {
        $s = QuestDb::state((int)$pid, self::QUEST_ID);
        return $s && isset($s['state']) && $s['state'] === 'active';
    }

    public static function got($pid)
    {
        $raw = PlayerDb::get((int)$pid, self::KV, '');
        $o = array();
        foreach (explode(',', (string)$raw) as $p) {
            $d = (int)$p;
            if ($d > 0) $o[$d] = true;
        }
        return $o;
    }

    public static function visible($pid, $dtx, $dty)
    {
        if (!self::isChestTile($dtx, $dty)) return false;
        if (!self::questActive($pid)) return false;
        $got = self::got($pid);
        return empty($got[(int)$dty]);
    }

    public static function isChestNpc($n)
    {
        if (!is_array($n)) return false;
        $id = isset($n['id']) ? (int)$n['id'] : 0;
        $name = isset($n['name']) ? $n['name'] : '';
        return $id === self::NPC_LEGACY || $name === self::NPC_NAME;
    }

    /** 按当前玩家任务状态增删场景里的「？宝箱」，不写入地图缓存。 */
    public static function applyToNpcs($npcs, $pid, $dtx, $dty)
    {
        if (!is_array($npcs)) $npcs = array();
        $out = array();
        $had = false;
        foreach ($npcs as $n) {
            if (self::isChestNpc($n)) {
                $had = true;
                if (self::visible($pid, $dtx, $dty)) $out[] = $n;
                continue;
            }
            $out[] = $n;
        }
        if (!$had && self::visible($pid, $dtx, $dty)) {
            array_unshift($out, array(
                'id' => self::NPC_LEGACY,
                'name' => self::NPC_NAME,
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        return $out;
    }

    public static function onWin($pid, $monsterId, $dtx, $dty)
    {
        if ((int)$monsterId !== self::NPC_LEGACY) return;
        if (!self::isChestTile($dtx, $dty) || !self::questActive($pid)) return;
        $got = self::got($pid);
        $got[(int)$dty] = true;
        PlayerDb::set((int)$pid, self::KV, implode(',', array_keys($got)));
    }

    public static function clear($pid)
    {
        PlayerDb::set((int)$pid, self::KV, '');
    }
}

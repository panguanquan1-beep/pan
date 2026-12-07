<?php
/** 张二娘「丢失的货物」：四个海岸宝箱按路线逐个出现。 */
class_exists('QuestDb');
class_exists('PlayerDb');

class QuestCargoChest
{
    const QUEST_ID = 1103;
    const NPC_LEGACY = 90020;
    const NPC_NAME = '？宝箱';
    const KV = 'q1103_got';

    /** dtx=0 的四个海岸格，数组顺序就是出箱顺序。 */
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

    public static function nextTile($pid)
    {
        if (!self::questActive($pid)) return null;
        $got = self::got($pid);
        foreach (self::$TILES as $tile => $label) {
            if (empty($got[$tile])) return $tile;
        }
        return null;
    }

    public static function visible($pid, $dtx, $dty)
    {
        return self::isChestTile($dtx, $dty) && self::nextTile($pid) === (int)$dty;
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
        $show = self::visible($pid, $dtx, $dty);
        foreach ($npcs as $n) {
            if (self::isChestNpc($n)) {
                if ($show && !$had) $out[] = $n;
                $had = true;
                continue;
            }
            $out[] = $n;
        }
        if (!$had && $show) {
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
        if (!self::visible($pid, $dtx, $dty)) return;
        $got = self::got($pid);
        $got[(int)$dty] = true;
        PlayerDb::set((int)$pid, self::KV, implode(',', array_keys($got)));
    }

    public static function clear($pid)
    {
        PlayerDb::set((int)$pid, self::KV, '');
    }
}

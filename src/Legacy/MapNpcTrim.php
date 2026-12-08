<?php
/**
 * 地图上撤掉指定 NPC。gx 不导 SQL，所以在读地图时删库里的那一行。
 * 只撤喜福会二楼的雾渊道长。清虚观那个（legacy 120）不动。
 */
class MapNpcTrim
{
    public static function ensure()
    {
        static $done = false;
        if ($done) return;
        $flag = 'xifu2_drop_wuyuan';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return;
        }
        class_exists('ItemDb');
        $c = ItemDb::conn();
        if (!$c) return;
        if (class_exists('PatchFlag', false) && PatchFlag::has($c, $flag)) {
            $done = true;
            return;
        }
        $ok = @$c->query("DELETE m FROM map_npc m INNER JOIN npc_def n ON n.id=m.npc_id WHERE m.dtx=1 AND m.dty=49 AND n.name='雾渊道长'");
        if (!$ok) return;
        if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
        $done = true;
        if (class_exists('MapStore', false)) MapStore::forgetZone(1);
    }
}

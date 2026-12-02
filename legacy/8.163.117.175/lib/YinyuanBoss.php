<?php
/**
 * 姻缘考验房【拾得】【寒山】专属规则
 *
 * - 两只怪每天各只能打一次（按“玩家 + 怪物编号 + 日期”记在 player_kv）
 * - 战斗胜利随机掉落 50~100 个【50万夫妻声望】
 *   （monster_drop.qty 只支持固定值，随机数量在结算时掷点）
 *
 * PHP 5.6 兼容。
 */
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/PlayerDb.php';

class YinyuanBoss
{
    /** 怪物编号 => 显示名 */
    public static $MONSTERS = array(
        90035 => '【拾得】',
        90036 => '【寒山】',
    );

    /** 掉落的道具：item_def 11498【50万夫妻声望】 */
    const DROP_ITEM = 11498;
    const DROP_MIN = 50;
    const DROP_MAX = 100;

    public static function isBoss($mid)
    {
        return isset(self::$MONSTERS[(int)$mid]);
    }

    public static function name($mid)
    {
        $mid = (int)$mid;
        return isset(self::$MONSTERS[$mid]) ? self::$MONSTERS[$mid] : ('怪物' . $mid);
    }

    /** 当天是否已经打过 */
    public static function doneToday($pid, $mid)
    {
        return (string)PlayerDb::get($pid, 'yyboss_' . (int)$mid, '') === date('Ymd');
    }

    public static function markToday($pid, $mid)
    {
        PlayerDb::set($pid, 'yyboss_' . (int)$mid, date('Ymd'));
    }

    /** 不能打时返回提示文字，可打时返回 '' */
    public static function blockReason($pid, $mid)
    {
        if (self::doneToday($pid, $mid)) {
            return self::name($mid) . '今天已被你击败，明日 00:00:00 才会重新刷新出现。';
        }
        return '';
    }

    /**
     * 击杀结算：返回 array(array(物品名, 数量), ...)，物品已放入背包。
     * 同一天重复击杀（例如一场战斗连打两只）不再重复给奖励。
     */
    public static function onKill($pid, $mid)
    {
        $mid = (int)$mid;
        $out = array();
        if (!self::isBoss($mid)) return $out;
        if (self::doneToday($pid, $mid)) return $out; // 当天已领过，不重复给

        require_once __DIR__ . '/ItemDb.php';
        $d = ItemDb::def(self::DROP_ITEM);
        if (!$d) return $out;

        $qty = mt_rand(self::DROP_MIN, self::DROP_MAX);
        if (\Hxxy\Player\BagService::kai()->legacyGive($pid, self::DROP_ITEM, $qty, 'drop', 'npc:' . $mid) !== false) {
            // 发放成功才记“今天已打”，失败则怪还在，可再打
            self::markToday($pid, $mid);
            $out[] = array($d['name'], $qty);
        }
        return $out;
    }
}

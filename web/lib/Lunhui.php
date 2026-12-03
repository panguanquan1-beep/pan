<?php
/**
 * 轮回幻境。【轮回石】100 级以下只显示实录那一句；100 级以上可进可打。
 * 内部层数/掉落未录到：3 层可打地图，掉落已有普通材料，不编稀有。
 * PHP 5.6。
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/FuliActive.php';

class Lunhui
{
    const DTX = 94;
    const MIN_LV = 100;

    public static function level($pid)
    {
        $ini = new iniFile('ache/' . (int)$pid . '/zt.ini');
        return (int)$ini->getItem('玩家信息', '等级');
    }

    public static function canEnter($pid)
    {
        return self::level($pid) >= self::MIN_LV;
    }

    public static function denyText()
    {
        return '轮回三世笑看今生！（需要100级以上才能参与）';
    }

    public static function enter($pid, $floor)
    {
        if (!self::canEnter($pid)) return false;
        $floor = (int)$floor;
        if ($floor < 1) $floor = 1;
        if ($floor > 3) $floor = 3;
        $today = date('Y-m-d');
        $used = PlayerDb::get($pid, 'lunhui_day', '');
        /* 活动期间每天可免费进入挑战一次：第一次进入记日，已进过仍允许继续当前层/战斗（不拦在层内） */
        if ($used !== $today) {
            PlayerDb::set($pid, 'lunhui_day', $today);
        }
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => self::DTX, 'y' => $floor - 1));
        return true;
    }
}

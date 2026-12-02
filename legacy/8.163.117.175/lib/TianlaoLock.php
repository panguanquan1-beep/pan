<?php
/**
 * 天牢（长安 dtx=1, dty=46 外牢 / 47 内牢）禁止快捷传送。
 * 离开只能走牢头：罪恶点为 0 后由牢头送回十字街头。
 * PHP 5.6。
 */
class TianlaoLock
{
    public static function inJail($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) {
            return false;
        }
        $path = 'ache/' . $pid . '/user.ini';
        $ini = new iniFile($path);
        $x = (int)$ini->getItem('地图坐标', 'x');
        $y = (int)$ini->getItem('地图坐标', 'y');
        return ($x === 1 && ($y === 46 || $y === 47));
    }

    public static function denyMsg()
    {
        return "<font color=red>天牢中不能使用传送，请找牢头赎罪后再离开。</font><br/>";
    }
}

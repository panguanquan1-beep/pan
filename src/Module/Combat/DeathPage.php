<?php

declare(strict_types=1);

namespace Hxxy\Module\Combat;

/**
 * 被打死。满血满蓝，不扣经验，按地图送回渔村或长安。
 */
final class DeathPage
{
    public static function render(): void
    {
        global $wjid, $npcc, $npjy, $a1, $cmid, $cdid, $clj, $npc, $iniFile, $ininalock, $zsspd, $fp;
        global $nname, $jnmz, $jnidd, $wjxx, $wjxx1, $guaiwu, $dxsh, $dxssh, $wjssh, $mppppd, $cwcz2, $cwidd;
        global $__gbAllKilled, $yymid, $cljpost;
        
        // 死亡页按参考服格式（docs/战斗页参考/06_被打死.html）：生命-0 / X向Y使用了普攻[npc]！ / 你被X打死了 / [返回游戏]
        $__wjName = isset($wjxx['玩家名字']) ? $wjxx['玩家名字'] : '';
        echo "生命-0<br/>";
        echo $nname . "向" . $__wjName . "使用了普攻[npc]！<br/>";
        echo "你被" . $nname . "打死了<br/>";





        //被干死恢复满血满蓝
        include("./ini/zt_ini.php");
        $iniFile->updItem('玩家信息', ['红' => $wjxx1['血'],'蓝' => $wjxx1['蓝']]);



        // 默认：死后回到长安十字街头(1,0)，满血满蓝，不扣经验。
        // 东海渔村（dtx=0，含潮水洞穴等新手区域）必须回渔村广场(0,0)，不能送到长安。
        include("./ini/user_ini.php");
        $__rvX = (int)$iniFile->getItem('地图坐标', 'x');
        $__rvY = (int)$iniFile->getItem('地图坐标', 'y');
        // 传送回城前：若死在噩梦深渊内，灵气清零（不改层数进度）。
        if (!class_exists('EmsyAbyss', false)) {
            $__emsyD = \Hxxy\Config\AppConfig::legacyRoot() . '/lib/EmsyAbyss.php';
            if (is_file($__emsyD)) require_once $__emsyD;
        }
        if (class_exists('EmsyAbyss', false) && method_exists('EmsyAbyss', 'onPlayerDeath')) {
            if (EmsyAbyss::onPlayerDeath(isset($wjid) ? (int)$wjid : 0)) {
                echo "灵气已清零<br/>";
            }
        }
        [$__toX, $__toY] = \Hxxy\Module\Combat\BattlePage::deathReturn($__rvX);
        $iniFile->updItem('地图坐标', array('x' => $__toX, 'y' => $__toY));
        //cmd及超链接值
        $cmid=$cmid+1;
        $cdid[]=$cmid;
        $clj[]=2;
        $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='0'>返回游戏</a><br/>";
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Combat;

/**
 * 普通怪胜利。顺序固定：生命-0、经验、你赢了、击杀任务、掉落，以及仍挂在这一页上的副本和转职钩子。
 */
final class VictoryPage
{
    public static function render(): void
    {
        global $wjid, $npcc, $npjy, $a1, $cmid, $cdid, $clj, $npc, $iniFile, $ininalock, $zsspd, $fp;
        global $nname, $jnmz, $jnidd, $wjxx, $wjxx1, $guaiwu, $dxsh, $dxssh, $wjssh, $mppppd, $cwcz2, $cwidd;
        global $__gbAllKilled, $yymid, $cljpost;
        
        // 胜利页按参考服（西游踏凌霄）格式：生命-0 / 经验+N / 你赢了这场战斗 / 任务:… / 得到… / [返回游戏]
        // 参考页见 docs/战斗页参考/04_胜利.html、05_胜利_双头海龙.html
        echo "生命-0<br/>";
        include("./ini/npc_ini.php");
        $__zhan = \Hxxy\Module\Combat\BattleService::kai();
        $__zhanLingRaw = $iniFile->getItem('战斗令牌', '值');
        $__zhanLing = is_string($__zhanLingRaw) ? $__zhanLingRaw : '';
        if ($__zhanLing === '') {
            $__zhanLing = $__zhan->faLing((int) $wjid);
            include("./ini/npc_ini.php");
            $iniFile->updItem('战斗令牌', ['值' => $__zhanLing]);
        }
        $__zhanYi = $__zhan->yiJing((int) $wjid, $__zhanLing);
        if ($__zhanYi !== null) {
            echo $__zhanYi;
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 2;
            $npc[] = 0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='0'>返回游戏</a><br/>";

            return;
        }
        $zhblq=$npcc;
        // 群战：把其余倒下的怪经验并入本场；掉落和击杀任务按每只结算
        if (!isset($__gbAllKilled) || !is_array($__gbAllKilled) || count($__gbAllKilled) < 1) {
            $__gbAllKilled = array((int)$zhblq);
        }
        if (count($__gbAllKilled) > 1) {
            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/NpcStore.php';
            $__gbExpSkipOne = true; // 第一只的经验已在 $npjy 里，其余每只再加（同名怪 id 相同，不能按 id 跳过）
            foreach ($__gbAllKilled as $__gbKid) {
                if ($__gbExpSkipOne && (int)$__gbKid === (int)$zhblq) { $__gbExpSkipOne = false; continue; }
                $__gbRow = NpcStore::combat((int)$__gbKid);
                if ($__gbRow && isset($__gbRow['exp'])) $npjy = (int)$npjy + (int)$__gbRow['exp'];
                $__gbExpSkipOne = false;
            }
        }



        //区域小boss加时间
        if ($npcc==341||$npcc==344||$npcc==345||$npcc==348||$npcc==350||$npcc==352||$npcc==354||$npcc==356||$npcc==359||$npcc==362||$npcc==368||$npcc==371||$npcc==374||$npcc==377||$npcc==380
        ||$npcc==385||$npcc==388||$npcc==391||$npcc==394||$npcc==397||$npcc==400||$npcc==403||$npcc==408||$npcc==412||$npcc==415||$npcc==418||$npcc==426||$npcc==435||$npcc==437||$npcc==439||$npcc==441||$npcc==444
        ||$npcc==642) {
        include("./ini/user_ini.php");
        # 获取一个分类下某个子项的值
        $dtx=($iniFile->getItem('地图坐标','x'));
        $dty=($iniFile->getItem('地图坐标','y'));
        include("./ini/qyboss_ini.php");
        //写入boss时间
        $enddate=date('Y-m-d H:i:s');

        $iniFile->updItem('boss', [$npcc => $enddate]);	
        } else{
        }

        //区域小boss加时间

        //宠物加时间
        if ($npcc==719||$npcc==720||$npcc==721||$npcc==722||$npcc==723||$npcc==724||$npcc==725||$npcc==726||$npcc==727||$npcc==728||$npcc==729||$npcc==731) {
        include("./ini/user_ini.php");
        # 获取一个分类下某个子项的值
        $bosid=$npcc;
        $dtx=($iniFile->getItem('地图坐标','x'));
        $dty=($iniFile->getItem('地图坐标','y'));
        include("./ini/qycw_ini.php");
        //写入boss时间
        $enddate=date('Y-m-d H:i:s');
        $iniFile->updItem('boss', [$npcc => $enddate]);	


        } else{
        }

        //宠物加时间
        //副本boss
        include("./wj/fbboss.php");







        if ($npcc==638) {//vip练级区域怪物
        include("./ini/zt_ini.php");
        //按照等级区分经验
        $wjdj=($iniFile->getItem('玩家信息','等级'));
        if ($wjdj>=1&&$wjdj<=30) {
        $npjy=20000;//经验
        } elseif ($wjdj>=31&&$wjdj<=60) {
        $npjy=30000;//经验
        } elseif ($wjdj>=61&&$wjdj<=90) {
        $npjy=40000;//经验
        } elseif ($wjdj>=61&&$wjdj<=90) {
        $npjy=50000;//经验
        } elseif ($wjdj>=91&&$wjdj<=120) {
        $npjy=60000;//经验
        } elseif ($wjdj>=121&&$wjdj<=150) {
        $npjy=70000;//经验
        } elseif ($wjdj>=151&&$wjdj<=180) {
        $npjy=80000;//经验
        } elseif ($wjdj>=181&&$wjdj<=200) {
        $npjy=90000;//经验
        } elseif ($wjdj>=201&&$wjdj<=220) {
        $npjy=100000;//经验


        } else{	
        $npjy=1;//经验
        } 
        } else{	
        } 





        //爆装爆物爆经验代码

        //得到经验
        $jy = 0;
        $jyts = '';
        if ($npjy>0) {
        $jy=$npjy;//设置限制使用得到的经验
        //调用zf.ini是否存在
        include("./ini/zf_ini.php");
        //2倍经验
        $wwpid1=398;
        $zfsj=3600;
        include("./pz/pz05.php");
        if ($ztzf==1) {
        $zfjy=$npjy*2;
        $jy=$zfjy;
        $jyts="（小智慧果经验x2）";	
        } else{
        }
        //2倍经验
        //4倍经验
        $wwpid1=399;
        $zfsj=3600;
        include("./pz/pz05.php");
        if ($ztzf==1) {
        $zfjy=$npjy*4+$zfjy;
        $jy=$zfjy;
        $jyts=$jyts."（大智慧果经验x4）";	
        } else{
        }
        //4倍经验
        require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/FuliActive.php';
        $__featMul = FuliActive::expMul($wjid);
        if ($__featMul > 1) {
            $jy = (int)$jy * (int)$__featMul;
            $jyts = (isset($jyts)?$jyts:'') . "（祝福经验x" . (int)$__featMul . "）";
        }
        }
        $__zhanQian = ($jyts !== '') ? ('祝福：' . $jyts . '<br/>') : '';
        $__zhanGuai = array();
        foreach ($__gbAllKilled as $__gbKid) {
            $__zhanGuai[] = (int) $__gbKid;
        }
        $__zhanJie = $__zhan->jieSuan((int) $wjid, $__zhanLing, (string) (int) $jy, '0', $__zhanGuai, $__zhanQian);
        if (!$__zhanJie->ok || !$__zhanJie->shouCi) {
            echo $__zhanJie->jingHtml;
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 2;
            $npc[] = 0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='0'>返回游戏</a><br/>";

            return;
        }
        echo $__zhanJie->jingHtml;
        if ($jy > 0) {
            include("./ini/npc_ini.php");
            $cwcz2 = ($iniFile->getItem('怪物编号', '初始'));
            $cwidd = ($iniFile->getItem('怪物1号属性', '初始'));
            if ($cwcz2 == 2 || $cwcz2 == 3) {
                require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/PetSystem.php';
                include("./wj/cwjfdj.php");
                include("./ini/cw_ini.php");
                $lvl = ($iniFile->getItem('宠物等级', $cwidd));
                $jy1 = ($iniFile->getItem('宠物经验', $cwidd));
                $lvl1 = \PetSystem::expNeed($lvl);
                include("./pz/ini_pz012.php");
            }
        }
        if ($__zhanJie->shengJi > 0) {
            $inina = "ztt.ini";
            $path = './ache/' . $wjid;
            $file = $path . "/" . $inina;
            if (function_exists('_unlink')) {
                _unlink($file);
            }
            include("./wj/ztt.php");
            include("./ini/zt_ini.php");
            $iniFile->updItem('玩家信息', ['红' => $wjxx1['血'], '蓝' => $wjxx1['蓝']]);
        }
        //得到经验


        echo "你赢了这场战斗<br/>";
        $__dropOut = $__zhanJie->diaoHtml;
        // 姻缘考验房【拾得】【寒山】082/084：每天首次击杀随机掉 50~100 个【50万夫妻声望】
        require_once(\Hxxy\Config\AppConfig::legacyRoot() . '/lib/YinyuanBoss.php');
        foreach ($__gbAllKilled as $__gbKid) {
            foreach (YinyuanBoss::onKill($wjid, (int)$__gbKid) as $__ybDrop) {
                $__dropOut .= "得到" . htmlspecialchars($__ybDrop[0], ENT_QUOTES, 'UTF-8') . "x" . (int)$__ybDrop[1] . "<br/>";
            }
        }
        //爆装爆物爆经验代码






        $npcc=$zhblq;

        //杀怪任务
        require_once(\Hxxy\Config\AppConfig::legacyRoot() . '/lib/QuestDb.php');
        require_once(\Hxxy\Config\AppConfig::legacyRoot() . '/lib/PlayerDb.php');
        require_once(\Hxxy\Config\AppConfig::legacyRoot() . '/lib/Zhuanzhi39.php');
        require_once(\Hxxy\Config\AppConfig::legacyRoot() . '/lib/Zhuanzhi79.php');
        require_once(\Hxxy\Config\AppConfig::legacyRoot() . '/lib/QuestCargoChest.php');
        include_once(\Hxxy\Config\AppConfig::fqxyRoot() . '/wp/player_view.php');
        $__gbPos = explode(',', pv_pos($wjid) . ',');
        $__gbSeen = array();
        $__wcsFloorKilled = 0;
        foreach ($__gbAllKilled as $__gbKid) {
            QuestDb::onKill($wjid, (int)$__gbKid);
            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/WucaiTrial.php';
            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/NpcStore.php';
            $__mrow = NpcStore::combat((int)$__gbKid);
            if (WucaiTrial::isTowerNpc((int)$__gbKid)) {
                $__cur = WucaiTrial::currentFloor($wjid);
                foreach (WucaiTrial::onKill($wjid, $__cur) as $__line) echo htmlspecialchars($__line, ENT_QUOTES, "UTF-8") . "<br/>";
                $__wcsFloorKilled = $__cur;
            }
            QuestCargoChest::onWin($wjid, (int)$__gbKid, (int)$__gbPos[0], (int)$__gbPos[1]);
            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/IceTower.php';
            $__ice = IceTower::onKill($wjid, (int)$__gbKid, (int)$__gbPos[0], (int)$__gbPos[1]);
            foreach ($__ice['task'] as $__iceLine) echo htmlspecialchars($__iceLine, ENT_QUOTES, "UTF-8") . "<br/>";
            foreach ($__ice['drops'] as $__iceLine) $__dropOut .= htmlspecialchars($__iceLine, ENT_QUOTES, "UTF-8") . "<br/>";
            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/FubenAlign.php';
            $__fb = FubenAlign::onKill($wjid, (int)$__gbKid, (int)$__gbPos[0], (int)$__gbPos[1]);
            foreach ($__fb['task'] as $__fbLine) echo htmlspecialchars($__fbLine, ENT_QUOTES, "UTF-8") . "<br/>";
            foreach ($__fb['drops'] as $__fbLine) $__dropOut .= htmlspecialchars($__fbLine, ENT_QUOTES, "UTF-8") . "<br/>";
            foreach (Zhuanzhi39::onKill($wjid, (int)$__gbKid) as $__km) echo htmlspecialchars($__km, ENT_QUOTES, "UTF-8") . "<br/>";
            foreach (Zhuanzhi79::onKill($wjid, (int)$__gbKid, (int)$__gbPos[0]) as $__km) echo htmlspecialchars($__km, ENT_QUOTES, "UTF-8") . "<br/>";
        }
        foreach ($__gbAllKilled as $__gbKid) {
            if (isset($__gbSeen[(int)$__gbKid])) continue;
            $__gbSeen[(int)$__gbKid] = 1;
            foreach (QuestDb::killMsgs($wjid, (int)$__gbKid) as $__km) echo htmlspecialchars($__km, ENT_QUOTES, "UTF-8") . "<br/>";
        }
        echo $__dropOut;

        // 伽蓝纳祥套 6 件技能「伽蓝广纳」：本场累计伤害 5% 转银两（打武财神再 +10%）
        require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/WucaiTrial.php';
        $__jl = WucaiTrial::jialanSilver($wjid, $__wcsFloorKilled > 0);
        if (!empty($__jl[1])) echo htmlspecialchars($__jl[1], ENT_QUOTES, "UTF-8") . "<br/>";

        // 武财神试炼场：击杀当层后才出现【进入下一层】（不可返回上一层，无「上一层」入口）
        if ($__wcsFloorKilled > 0 && $__wcsFloorKilled < WucaiTrial::MAX_FLOOR) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 763;
            $npc[] = 'wcs_next';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>【进入下一层】</a><br/>";
        }





        //杀怪通天塔boss重要
        include("./wj/ttt_kill.php");















        //cmd及超链接值
        $cmid=$cmid+1;
        $cdid[]=$cmid;
        $clj[]=2;
        $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='0'>返回游戏</a><br/>";
    }
}

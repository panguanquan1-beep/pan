<?php

declare(strict_types=1);

namespace Hxxy\Module\Combat;

/**
 * 普通怪胜利：末回合战况、经验、胜利、击杀任务、掉落及副本和转职钩子。
 */
final class VictoryPage
{
    public static function render(?array $round = null): void
    {
        global $wjid, $npcc, $npjy, $a1, $cmid, $cdid, $clj, $npc, $iniFile, $ininalock, $zsspd, $fp;
        global $nname, $jnmz, $jnidd, $wjxx, $wjxx1, $guaiwu, $dxsh, $dxssh, $wjssh, $mppppd, $cwcz2, $cwidd;
        global $__gbAllKilled, $yymid, $cljpost;
        
        include("./State/npc_ini.php");
        $__zhan = \Hxxy\Module\Combat\BattleService::kai();
        $__zhanLingRaw = $iniFile->getItem('战斗令牌', '值');
        $__zhanLing = is_string($__zhanLingRaw) ? $__zhanLingRaw : '';
        if ($__zhanLing === '') {
            echo '这场战斗已经结算过了。<br/>';
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 2;
            $npc[] = 0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='0'>返回游戏</a><br/>";

            return;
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
        if ($round !== null) {
            include_once("./Battle/pk_official.php");
            battle_echo_pve_round_result($round, true);
        }
        $zhblq=$npcc;
        // 群战：把其余倒下的怪经验并入本场；掉落和击杀任务按每只结算
        if (!isset($__gbAllKilled) || !is_array($__gbAllKilled) || count($__gbAllKilled) < 1) {
            $__gbAllKilled = array((int)$zhblq);
        }
        if (count($__gbAllKilled) > 1) {
            $__gbExpSkipOne = true; // 第一只的经验已在 $npjy 里，其余每只再加（同名怪 id 相同，不能按 id 跳过）
            foreach ($__gbAllKilled as $__gbKid) {
                if ($__gbExpSkipOne && (int)$__gbKid === (int)$zhblq) { $__gbExpSkipOne = false; continue; }
                $__gbRow = \NpcStore::combat((int)$__gbKid);
                if ($__gbRow && isset($__gbRow['exp'])) $npjy = (int)$npjy + (int)$__gbRow['exp'];
                $__gbExpSkipOne = false;
            }
        }



        //区域小boss加时间
        if ($npcc==341||$npcc==344||$npcc==345||$npcc==348||$npcc==350||$npcc==352||$npcc==354||$npcc==356||$npcc==359||$npcc==362||$npcc==368||$npcc==371||$npcc==374||$npcc==377||$npcc==380
        ||$npcc==385||$npcc==388||$npcc==391||$npcc==394||$npcc==397||$npcc==400||$npcc==403||$npcc==408||$npcc==412||$npcc==415||$npcc==418||$npcc==426||$npcc==435||$npcc==437||$npcc==439||$npcc==441||$npcc==444
        ||$npcc==642) {
        include("./State/user_ini.php");
        # 获取一个分类下某个子项的值
        $dtx=($iniFile->getItem('地图坐标','x'));
        $dty=($iniFile->getItem('地图坐标','y'));
        include("./State/qyboss_ini.php");
        //写入boss时间
        $enddate=date('Y-m-d H:i:s');

        $iniFile->updItem('boss', [$npcc => $enddate]);	
        } else{
        }

        //区域小boss加时间

        //宠物加时间
        if ($npcc==719||$npcc==720||$npcc==721||$npcc==722||$npcc==723||$npcc==724||$npcc==725||$npcc==726||$npcc==727||$npcc==728||$npcc==729||$npcc==731) {
        include("./State/user_ini.php");
        # 获取一个分类下某个子项的值
        $bosid=$npcc;
        $dtx=($iniFile->getItem('地图坐标','x'));
        $dty=($iniFile->getItem('地图坐标','y'));
        include("./State/qycw_ini.php");
        //写入boss时间
        $enddate=date('Y-m-d H:i:s');
        $iniFile->updItem('boss', [$npcc => $enddate]);	


        } else{
        }

        //宠物加时间
        // 旧副本怪物标记和完成奖已关闭，不再写入 fbboss。







        $__vipShu = 0;
        if ((int)$npcc === 638 || (int)$npcc === 31134) {
            $__vipShu = 1;
        }
        if (isset($__gbAllKilled) && is_array($__gbAllKilled)) {
            $__vipN = 0;
            foreach ($__gbAllKilled as $__gbKid) {
                if ((int)$__gbKid === 638 || (int)$__gbKid === 31134) {
                    $__vipN++;
                }
            }
            if ($__vipN > 0) {
                $__vipShu = $__vipN;
            }
        }
        if ($__vipShu > 0) {//vip练级区域怪物，黄金小妖按只数给经验
        include("./State/zt_ini.php");
        //按照等级区分经验
        $wjdj=($iniFile->getItem('玩家信息','等级'));
        if ($wjdj>=1&&$wjdj<=30) {
        $npjy=20000;//经验
        } elseif ($wjdj>=31&&$wjdj<=60) {
        $npjy=30000;//经验
        } elseif ($wjdj>=61&&$wjdj<=90) {
        $npjy=40000;//经验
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
        $npjy = (int)$npjy * $__vipShu;
        } else{	
        } 





        //爆装爆物爆经验代码

        //得到经验
        $jy = 0;
        $jyts = '';
        if ($npjy>0) {
        $jy=$npjy;//设置限制使用得到的经验
        //调用zf.ini是否存在
        include("./State/zf_ini.php");
        //2倍经验
        $wwpid1=398;
        $zfsj=3600;
        include("./Table/pz05.php");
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
        include("./Table/pz05.php");
        if ($ztzf==1) {
        $zfjy=$npjy*4+$zfjy;
        $jy=$zfjy;
        $jyts=$jyts."（大智慧果经验x4）";	
        } else{
        }
        //4倍经验
        $__featMul = \FuliActive::expMul($wjid);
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
            include("./State/npc_ini.php");
            $cwcz2 = ($iniFile->getItem('怪物编号', '初始'));
            $cwidd = ($iniFile->getItem('怪物1号属性', '初始'));
            if ($cwcz2 == 2 || $cwcz2 == 3) {
                include("./Battle/cwjfdj.php");
                include("./State/cw_ini.php");
                $lvl = ($iniFile->getItem('宠物等级', $cwidd));
                $jy1 = ($iniFile->getItem('宠物经验', $cwidd));
                $lvl1 = \PetSystem::expNeed($lvl);
                include("./Table/ini_pz012.php");
            }
        }
        if ($__zhanJie->shengJi > 0) {
            $inina = "ztt.ini";
            $path = './ache/' . $wjid;
            $file = $path . "/" . $inina;
            if (function_exists('_unlink')) {
                _unlink($file);
            }
            include("./Battle/ztt.php");
            include("./State/zt_ini.php");
            $iniFile->updItem('玩家信息', ['红' => $wjxx1['血'], '蓝' => $wjxx1['蓝']]);
        }
        //得到经验


        echo "你赢了这场战斗<br/>";
        $__dropOut = $__zhanJie->diaoHtml . \Hxxy\Module\Quest\QuestService::kai()->jiaoSha((int) $wjid);
        // 姻缘考验房【拾得】【寒山】082/084：每天首次击杀随机掉 50~100 个【50万夫妻声望】
        foreach ($__gbAllKilled as $__gbKid) {
            foreach (\YinyuanBoss::onKill($wjid, (int)$__gbKid) as $__ybDrop) {
                $__dropOut .= "得到" . htmlspecialchars($__ybDrop[0], ENT_QUOTES, 'UTF-8') . "x" . (int)$__ybDrop[1] . "<br/>";
            }
        }
        //爆装爆物爆经验代码






        $npcc=$zhblq;

        //杀怪任务
        include_once(\Hxxy\Config\AppConfig::playRoot() . '/Item/player_view.php');
        $__gbPos = explode(',', pv_pos($wjid) . ',');
        $__wcsFloorKilled = 0;
        foreach ($__gbAllKilled as $__gbKid) {
            $__mrow = \NpcStore::combat((int)$__gbKid);
            if (\WucaiTrial::isTowerNpc((int)$__gbKid)) {
                $__cur = \WucaiTrial::currentFloor($wjid);
                foreach (\WucaiTrial::onKill($wjid, $__cur) as $__line) echo htmlspecialchars($__line, ENT_QUOTES, "UTF-8") . "<br/>";
                $__wcsFloorKilled = $__cur;
            }
            \QuestCargoChest::onWin($wjid, (int)$__gbKid, (int)$__gbPos[0], (int)$__gbPos[1]);
            $__ice = \IceTower::onKill($wjid, (int)$__gbKid, (int)$__gbPos[0], (int)$__gbPos[1]);
            foreach ($__ice['task'] as $__iceLine) echo htmlspecialchars($__iceLine, ENT_QUOTES, "UTF-8") . "<br/>";
            foreach ($__ice['drops'] as $__iceLine) $__dropOut .= htmlspecialchars($__iceLine, ENT_QUOTES, "UTF-8") . "<br/>";
            $__fbJie = \Hxxy\Module\Dungeon\DungeonStore::kai()->jiSha($wjid, (int) $__gbKid, (int) $__gbPos[0], (int) $__gbPos[1]);
            \Hxxy\Module\Dungeon\DungeonPage::xian($__fbJie);
            $__fb = \FubenAlign::onKill($wjid, (int)$__gbKid, (int)$__gbPos[0], (int)$__gbPos[1]);
            foreach ($__fb['task'] as $__fbLine) echo htmlspecialchars($__fbLine, ENT_QUOTES, "UTF-8") . "<br/>";
            foreach ($__fb['drops'] as $__fbLine) $__dropOut .= htmlspecialchars($__fbLine, ENT_QUOTES, "UTF-8") . "<br/>";
            foreach (\Hxxy\Module\Dongtian\DongtianStore::kai()->jiSha((int) $wjid, (int) $__gbKid, (int) $__gbPos[0], (int) $__gbPos[1]) as $__dtLine) {
                $__dropOut .= htmlspecialchars($__dtLine, ENT_QUOTES, 'UTF-8') . '<br/>';
            }
            \Hxxy\Module\Job\JobPage::xianHang(\Zhuanzhi39::onKill($wjid, (int) $__gbKid));
            \Hxxy\Module\Job\JobPage::xianHang(\Zhuanzhi79::onKill($wjid, (int) $__gbKid, (int) $__gbPos[0]));
            \Hxxy\Module\Job\JobPage::xianHang(\Zhuanzhi109::onKill($wjid, (int) $__gbKid, (int) $__gbPos[0]));
        }
        echo $__dropOut;

        // 伽蓝纳祥套 6 件技能「伽蓝广纳」：本场累计伤害 5% 转银两（打武财神再 +10%）
        $__jl = \WucaiTrial::jialanSilver($wjid, $__wcsFloorKilled > 0);
        if (!empty($__jl[1])) echo htmlspecialchars($__jl[1], ENT_QUOTES, "UTF-8") . "<br/>";

        // 武财神试炼场：击杀当层后才出现【进入下一层】（不可返回上一层，无「上一层」入口）
        if ($__wcsFloorKilled > 0 && $__wcsFloorKilled < \WucaiTrial::MAX_FLOOR) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 763;
            $npc[] = 'wcs_next';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>【进入下一层】</a><br/>";
        }





        //杀怪通天塔boss重要
        include("./Battle/ttt_kill.php");















        //cmd及超链接值
        $cmid=$cmid+1;
        $cdid[]=$cmid;
        $clj[]=2;
        $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='0'>返回游戏</a><br/>";
    }
}

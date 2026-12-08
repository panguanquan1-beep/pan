<?php

declare(strict_types=1);

namespace Hxxy\Module\Combat;

/**
 * 出手一回合。伤害仍由 sh01/sh02 计算，这里只负责锁定、群战、宠物，以及胜负分流。
 */
final class RoundPage
{
    public static function render(): void
    {
        global $wjid, $npcc, $npjy, $a1, $a4, $cmdd, $cmid, $cdid, $clj, $npc, $iniFile, $ininalock, $zsspd, $fp;
        global $nname, $jnmz, $jnidd, $wjxx, $wjxx1, $guaiwu, $dxsh, $dxssh, $wjssh, $mppppd, $cwcz2, $cwidd;
        global $__gbAllKilled, $yymid, $cljpost;
        
        //////////pk和死亡
        include("./Invite/yq5.php");	



        //阻塞代码防止出现脏数据
        $ininalock=$wjid."_lock".".txt";
        include("./State/zsini.php");
        if($zsspd==1){












        //人物
        $jnidd=$npcc;	
        include("./State/npc_ini.php");
        $npcc=($iniFile->getItem('怪物编号','1号'));
        //获取返回战斗页面
        include("./State/npc_ini.php");
        $yymid=($iniFile->getItem('怪物2号属性','初始'));
        $cljpost=$yymid;
        //获取返回战斗页面
        $GLOBALS['__skillChiSuo'] = false;
        $GLOBALS['__skillYiKou'] = false;
        if ((int) $cljpost !== 130 && (int) $cljpost !== 389 && (int) $cljpost !== 522) {
            $__hlt = isset($_GET['hlt']) ? (string) $_GET['hlt'] : '';
            $__men = \Hxxy\Module\Skill\SkillService::kai()->kaiMen((int) $wjid, $__hlt, (int) $jnidd);
            if (!$__men->fang) {
                echo $__men->hua;
                $mppppd = 1;
                $dxsh = 0;
                $wjsh = 0;
                self::rangKai();
                include("./Battle/battle_continue.php");
                return;
            }
            $GLOBALS['__skillChiSuo'] = true;
            $GLOBALS['__skillYiKou'] = true;
            $GLOBALS['__skillShxs'] = $__men->shxs;
            $GLOBALS['__skillJnsh'] = $__men->jnsh;
            $GLOBALS['__skillOpts'] = $__men->opts;
            register_shutdown_function(static function () use ($wjid): void {
                if (!empty($GLOBALS['__skillChiSuo'])) {
                    \Hxxy\Module\Skill\SkillService::kai()->fangKai((int) $wjid);
                    $GLOBALS['__skillChiSuo'] = false;
                }
            });
        } elseif ((int)$jnidd === 3) {
            echo '请从战斗快捷栏使用捕捉。<br/>';
            self::rangKai();
            include("./Battle/battle_continue.php");
            return;
        }
        if ($cljpost==130){//世界boss
        include("./Dialogue/bossxx.php");
        } else{	
        include("./Dialogue/npcxx.php");

        }

        include("./Item/jnxx.php");
        $__pveSkillId = (int)$jnidd;
        $__pveSkillName = $jnmz ?? '';

        include("./Battle/sh01.php");//调用怪物和自己基础数据
        include_once("./Battle/group_battle.php");
        include("./State/npc_ini.php");
        $__gbSlots = gb_slots($iniFile);
        $__gbTarget = gb_first_living($__gbSlots);
        if ($__gbTarget < 1) $__gbTarget = 1;
        $GLOBALS['__gbTarget'] = $__gbTarget;
        if ($__gbTarget != 1 && isset($__gbSlots[$__gbTarget]['attr'])) {
            $guaiwu = $__gbSlots[$__gbTarget]['attr'];
        }
        $__gbAliveStart = array();
        foreach ($__gbSlots as $__gbI => $__gbS) {
            if ((int)$__gbS['hp'] > 0) $__gbAliveStart[] = (int)$__gbI;
        }
        $__pveTargetName = $__gbSlots[$__gbTarget]['attr']['名称'] ?? $nname;
        if ($__pveTargetName === '' || (int)$cljpost === 130) $__pveTargetName = $nname;
        // 仅本次请求使用。可累计多次反击，不被最后一击或战后回血覆盖。
        $__pveHpLoss = 0;
        $__pveMonsterLoss = array();
        $__pveMonsterAttacks = array();
        $mppppd = 0;
        include("./Battle/sh02.php");//运算伤害数据（打当前目标槽，并让该槽反击）
        $__pvePlayerCast = $mppppd == 2 && empty($__pvePlayerBlocked);
        include("./Battle/sect_skill_multi.php");//新师门群攻：同步攻击其余目标（熟练度只加一次）
        // 其余仍存活的怪也各打玩家一回合（参考群战 HP:a,b,c）
        foreach ($__gbAliveStart as $__gbI) {
            if ($__gbI == $__gbTarget) continue;
            if (!isset($__gbSlots[$__gbI]['attr'])) continue;
            include("./State/npc_ini.php");
            $__gbCheckAttr = $iniFile->getCategory('怪物' . (int)$__gbI . '号属性');
            if (!isset($__gbCheckAttr['hp']) || (int)$__gbCheckAttr['hp'] <= 0) continue;
            $guaiwu = $__gbCheckAttr;
            include("./Battle/sh03.php");
        }
        //人物


        //宠物
        $__pvePetDamage = 0;
        $__pvePetLoss = 0;
        include("./State/npc_ini.php");
        $cwcz2=($iniFile->getItem('怪物编号','初始'));//宠物出战状态
        //获取宠物属性

        if($cwcz2==2){
        $cwidd=($iniFile->getItem('怪物1号属性','初始'));//宠物出战id
        include("./Battle/cwsh01.php");//调用怪物和宠物基础数据
        include("./Battle/cwsh02.php");//运算伤害数据
        } else{
        } 


        //宠物






        if($mppppd!=1){

        } else{	
        echo "<font color=black>对不起！你的MP不足以使用".$jnmz."</font>"."<br>";
        } 



        include("./State/npc_ini.php");
        $__gbSlotsNow = gb_slots($iniFile);
        $__gbAllDead = gb_all_dead($__gbSlotsNow);
        $__gbAllKilled = array();
        foreach ($__gbSlotsNow as $__gbS) {
            if ((int)$__gbS['id'] > 0) $__gbAllKilled[] = (int)$__gbS['id'];
        }


        include_once("./Battle/battle_return.php");
        br_recover_and_retarget();
        include("./State/npc_ini.php");
        $yymid=($iniFile->getItem('怪物2号属性','初始'));
        $cljpost=$yymid;
        // 世界BOSS血量写在 boss_ini，槽位 hp 可能仍是开场值，不能只用群战全灭判断
        if ($cljpost==130) {
            if ($dxssh!=="" && $dxssh!==null && $dxssh<=0) {
                $__gbAllDead = true;
            } else {
                include("./State/boss_ini.php");
                $__bossHp=($iniFile->getItem('世界BOSS属性','血'));
                if ($__bossHp!=="" && $__bossHp!==null && $__bossHp<=0) {
                    $__gbAllDead = true;
                    if ($dxssh==="" || $dxssh===null) $dxssh=$__bossHp;
                }
                include("./State/npc_ini.php");
            }
        } else {
            include("./State/npc_ini.php");
            $__gbSlotsNow = gb_slots($iniFile);
            $__gbAllDead = gb_all_dead($__gbSlotsNow);
        }

        include("./Battle/battle_regen.php"); // 保命丹类：每回合自动回血（存活且未全歼时）
        include_once("./Battle/pk_official.php");
        $__pveRound = null;
        if ($mppppd == 2 || $__pveMonsterAttacks || $__pveHpLoss > 0) {
            $__pveSelfName = $wjxx['玩家名字'] ?? '';
            $__pveMpCost = 0;
            if (function_exists('combat_official_skill')) {
                $__pveShu = combat_official_skill((int) $__pveSkillId);
                if (is_array($__pveShu) && isset($__pveShu['mp'])) {
                    $__pveMpCost = (int) $__pveShu['mp'];
                }
            }
            $__pveRound = array(
                'action' => $__pvePlayerCast
                    ? battle_pve_action_line($__pveSelfName, $__pveTargetName, $__pveSkillName, $__pveSkillId)
                    : '',
                'monsterActions' => battle_pve_monster_actions($__pveMonsterAttacks, $__pveSelfName),
                'playerLoss' => combat_fmt($__pveHpLoss),
                'petLoss' => combat_fmt($__pvePetLoss),
                'lifeGain' => combat_fmt($GLOBALS['__lifesteal_total'] ?? 0),
                'mpGain' => combat_fmt($GLOBALS['__hunyuan_mp_gain'] ?? 0),
                'mpCost' => $__pvePlayerCast ? (string) $__pveMpCost : '',
            );
            if ($cljpost == 130) {
                $__pveRound['monsterHpLine'] = '体力:(' . $dxssh . '/' . $nmaxhp . ')-' . combat_fmt($__pveMonsterLoss[1] ?? 0);
                if ($__pvePetDamage > 0) $__pveRound['monsterHpLine'] .= ',-' . combat_fmt($__pvePetDamage);
            } else {
                $__pveRound['monsterHpLine'] = gb_hp_line($__gbSlotsNow, $__pveMonsterLoss, $__pvePetDamage, true, $__gbTarget);
            }
        }
        if($wjssh!=""&&$wjssh<=0){//自己死亡
        \Hxxy\Module\Combat\DeathPage::render($__pveRound);
        } elseif ($__gbAllDead){//全部对手倒下才算赢（群战可能打死一只还有下一只）


        //获取返回战斗页面
        include("./State/npc_ini.php");
        $yymid=($iniFile->getItem('怪物2号属性','初始'));
        $cljpost=$yymid;
        //获取返回战斗页面


        if ($cljpost==130){//世界boss




        battle_echo_pve_round_result($__pveRound);
        include(\Hxxy\Config\AppConfig::playRoot() . '/Page/xy387.php');




        } else{	

        \Hxxy\Module\Combat\VictoryPage::render($__pveRound);
        }











        } elseif ($dxssh!=""&&$wjssh!=""&&$wjssh>0&&$dxssh>0) {//正在战斗未分出胜负
        self::rangKai();
        include("./Battle/battle_continue.php");
        } else{	

        if($mppppd==1){
        self::rangKai();
        include("./Battle/battle_continue.php");
        } else{	
        echo "<font color=black>对不起！战斗信息有误！联系GM解决</font>"."<br>";
        //cmd及超链接值
        $cmid=$cmid+1;
        $cdid[]=$cmid;
        $clj[]=2;
        $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
        echo "<br>";
        //cmd及超链接值
        include("fhgame.php");
        }
        } 


        /*
        //记录刷bug玩家

        $bugtime = microtime(true);  
        $ip = $_SERVER['REMOTE_ADDR'];
        include("./State/bug_ini.php");
        $bugtime1=($iniFile->getItem('bug检测','初始'));
        $bugtime3=($bugtime-$bugtime1)*1000;
        if($bugtime3<=1500){

        $inina="bug".$wjid.".ini";
        $path='acher/bug';
        $file = $path."/".$inina;	
        //创建文件
        DbIniStore::filePutContents($file,$ip);


        } else{	
        $iniFile->updItem('bug检测', ['初始' => $bugtime]);
        }


        */






        } else{	

        } 
        //解锁当前使用的ini
        self::rangKai();
        //解锁当前使用的ini
    }

    /** 先放开回合锁，再放开页面文件锁，战斗页才能画出来。令牌已经用过，放开也不会再放一次。 */
    private static function rangKai(): void
    {
        global $wjid, $zsspd, $fp;
        if (!empty($GLOBALS['__skillChiSuo'])) {
            \Hxxy\Module\Skill\SkillService::kai()->fangKai((int) $wjid);
            $GLOBALS['__skillChiSuo'] = false;
            $GLOBALS['__skillYiKou'] = false;
        }
        if ($zsspd == 1 && is_resource($fp)) {
            include("./State/jsini.php");
        }
    }
}

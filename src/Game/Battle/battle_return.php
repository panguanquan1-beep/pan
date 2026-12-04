<?php
/**
 * 战斗中途返回：状态/物品/装备等页的「返回游戏」应回到当前战斗，
 * 而不是场景（clj=2）。逃跑或进入场景时清掉返回页 id，避免城镇背包误回已逃战斗。
 *
 * PHP 5.6：无参数/返回类型，无文件级 static，无 ??。
 */

if (!function_exists('br_battle_ids')) {

    function br_battle_ids()
    {
        return array(10 => 1, 130 => 1, 389 => 1);
    }

    /** 从这些页面点回战斗时，应继续当前场，而不是当作新开打 */
    function br_is_resume_page($yymid)
    {
        $yymid = (int)$yymid;
        $pages = array(
            10 => 1, 11 => 1, 12 => 1, 14 => 1, 15 => 1, 16 => 1, 17 => 1, 19 => 1, 21 => 1,
            130 => 1, 247 => 1, 248 => 1, 249 => 1, 348 => 1, 362 => 1, 365 => 1, 389 => 1, 390 => 1,
            688 => 1, 701 => 1, 702 => 1, 703 => 1, 709 => 1, 710 => 1, 711 => 1, 714 => 1,
            804 => 1, 805 => 1, 806 => 1, 807 => 1, 808 => 1,
            716 => 1, 717 => 1, 724 => 1, 746 => 1,
        );
        return isset($pages[$yymid]);
    }

    function br_is_battle_id($id)
    {
        $ids = br_battle_ids();
        return isset($ids[(int)$id]);
    }

    function br_load_npc_ini()
    {
        global $wjid;
        include "./State/npc_ini.php";
        return isset($iniFile) ? $iniFile : null;
    }

    /** 当前记录的返回战斗页 id（怪物2号属性['初始']），默认 123 */
    function br_return_id()
    {
        $iniFile = br_load_npc_ini();
        if (!$iniFile) {
            return 123;
        }
        $id = $iniFile->getItem('怪物2号属性', '初始');
        if ($id === null || $id === '') {
            return 123;
        }
        return (int)$id;
    }

    function br_player_hp()
    {
        global $wjid;
        include "./State/zt_ini.php";
        if (!isset($iniFile)) {
            return null;
        }
        $hp = $iniFile->getItem('玩家信息', '红');
        if ($hp === null || $hp === '') {
            return null;
        }
        return $hp;
    }

    /** 战斗是否仍在进行：返回页仍是战斗页，且玩家未倒下、对手仍有活口 */
    function br_fight_live()
    {
        global $wjid;
        $page = br_return_id();
        if (!br_is_battle_id($page)) {
            return false;
        }
        $hp = br_player_hp();
        if ($hp !== null && (int)$hp <= 0) {
            return false;
        }
        if ($page == 130) {
            include "./State/boss_ini.php";
            if (isset($iniFile)) {
                $bhp = $iniFile->getItem('世界BOSS属性', '血');
                if ($bhp !== null && $bhp !== '' && (int)$bhp <= 0) {
                    return false;
                }
            }
            return true;
        }
        if ($page == 389) {
            return true;
        }
        include_once dirname(__FILE__) . '/group_battle.php';
        $iniFile = br_load_npc_ini();
        if (!$iniFile) {
            return false;
        }
        $slots = gb_slots($iniFile);
        if (function_exists('gb_all_dead') && gb_all_dead($slots)) {
            return false;
        }
        return gb_first_living($slots) > 0;
    }

    /**
     * 返回游戏的目标页。战斗仍在进行时回到 10/130/389，否则回场景 2。
     * PK 时 npc 用 pkxx_ini 怪物编号 1 号（与 xy016 相同）。
     */
    function br_target()
    {
        global $wjid;
        $page = 2;
        $npc = 0;
        if (br_fight_live()) {
            $page = br_return_id();
            if (!br_is_battle_id($page)) {
                $page = 2;
            } elseif ($page == 389) {
                include "./State/pkxx_ini.php";
                if (isset($iniFile)) {
                    $pk = $iniFile->getItem('怪物编号', '1号');
                    if ($pk === null || $pk === '') {
                        $pk = $iniFile->getItem('怪物编号', '2号');
                    }
                    if ($pk !== null && $pk !== '') {
                        $npc = $pk;
                    }
                }
            }
        }
        return array('page' => (int)$page, 'npc' => $npc);
    }

    function br_iv_link($accesskey = '0')
    {
        if (!function_exists('iv_link')) {
            include_once dirname(__FILE__) . '/../Item/item_view.php';
        }
        $t = br_target();
        return iv_link('返回游戏', $t['page'], $t['npc'], '', $accesskey);
    }

    function br_echo_link()
    {
        global $cmid, $cdid, $clj, $npc, $wjid, $a1;
        $t = br_target();
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $t['page'];
        $npc[] = $t['npc'];
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>" . "<br>";
    }

    /**
     * 进入场景 / 逃跑时调用：把返回页重置为默认 123，并清掉普通怪槽，
     * 避免城镇里「返回游戏」又把已逃的战斗接回去。不改世界 BOSS 血量，不改 PK 对手血量。
     */
    function br_leave_fight()
    {
        global $wjid;
        $iniFile = br_load_npc_ini();
        if (!$iniFile) {
            return;
        }
        $page = $iniFile->getItem('怪物2号属性', '初始');
        if (!br_is_battle_id($page)) {
            return;
        }
        $iniFile->updItem('怪物2号属性', array('初始' => 123));
        if ((int)$page == 389) {
            return;
        }
        $iniFile->updItem('怪物编号', array('1号' => '0', '2号' => '0', '3号' => '0'));
        $blankHp = array('hp' => '0');
        $iniFile->updItem('怪物1号属性', $blankHp);
        $iniFile->updItem('怪物2号属性', $blankHp);
        $iniFile->updItem('怪物3号属性', $blankHp);
    }

    /**
     * 技能结算后若 $wjssh / $dxssh 空缺则从存档重读；
     * 群战当前槽已死但仍有活口时，改打第一只还活着的怪并刷新 $dxssh。
     * 不改伤害公式，只恢复已有状态。
     */
    function br_recover_and_retarget()
    {
        global $wjssh, $dxssh, $guaiwu, $wjid;

        if ($wjssh === '' || $wjssh === null) {
            $hp = br_player_hp();
            if ($hp !== null) {
                $wjssh = $hp;
            }
        }

        $page = br_return_id();
        if ($page == 130) {
            if ($dxssh === '' || $dxssh === null) {
                include "./State/boss_ini.php";
                if (isset($iniFile)) {
                    $bhp = $iniFile->getItem('世界BOSS属性', '血');
                    if ($bhp !== null && $bhp !== '') {
                        $dxssh = $bhp;
                    }
                }
            }
            return;
        }
        if ($page == 389) {
            return;
        }

        include_once dirname(__FILE__) . '/group_battle.php';
        $iniFile = br_load_npc_ini();
        if (!$iniFile) {
            return;
        }
        $slots = gb_slots($iniFile);
        $need = ($dxssh === '' || $dxssh === null || (int)$dxssh <= 0);
        if (!$need) {
            return;
        }
        $living = gb_first_living($slots);
        if ($living < 1) {
            return;
        }
        $GLOBALS['__gbTarget'] = $living;
        $dxssh = $slots[$living]['hp'];
        if (isset($slots[$living]['attr']) && is_array($slots[$living]['attr'])) {
            $guaiwu = $slots[$living]['attr'];
        }
    }
}

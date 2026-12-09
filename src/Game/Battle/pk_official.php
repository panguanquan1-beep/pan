<?php
/**
 * 官方 PK 页用语与共用小函数（PHP 5.6）
 * 不改 cmd 协议，不改伤害/锁/恶名/国战结算。
 */

if (!function_exists('pk_official_action_line')) {

    /**
     * 普攻：「A一拳揍向了B」
     * 其它技能：「A对B使出了一记【技能名】」
     * 技能名本身已带【】〖〗时不再重复加括号。
     */
    function pk_official_action_line($atkName, $defName, $skillName, $jnid)
    {
        $atkName = (string)$atkName;
        $defName = (string)$defName;
        $skillName = trim((string)$skillName);
        $jnid = (int)$jnid;
        if ($skillName === '' && $jnid > 0) {
            $jnidd = $jnid;
            $jnmz = '';
            include dirname(__FILE__) . '/../Item/jnxx.php';
            if (isset($jnmz) && $jnmz !== '') {
                $skillName = $jnmz;
            }
        }
        if ($skillName === '') {
            $skillName = '普攻';
        }
        // 只有真正的普攻（jnid==1，或完全没技能 id 且名字就是普攻）才用「一拳」
        $isPunch = ($jnid === 1) || ($jnid <= 0 && $skillName === '普攻');
        if ($isPunch) {
            return $atkName . '一拳揍向了' . $defName;
        }
        $first = function_exists('mb_substr') ? mb_substr($skillName, 0, 1, 'UTF-8') : substr($skillName, 0, 3);
        if ($first !== '【' && $first !== '〖') {
            $skillName = '【' . $skillName . '】';
        }
        $skillName = '<font color=red>' . $skillName . '</font>';
        return $atkName . '对' . $defName . '使出了一记' . $skillName;
    }

    function pk_official_hp_line($cur, $max, $delta, $showDelta)
    {
        $line = '生命(' . $cur . '/' . $max . ')';
        if ($showDelta) {
            $line .= ' -' . (string)((int)$delta);
        }
        return $line;
    }

    function pk_official_mp_line($cur, $max, $delta, $showDelta)
    {
        $line = '内力(' . $cur . '/' . $max . ')';
        if ($showDelta) {
            $line .= ' -' . (string)((int)$delta);
        }
        return $line;
    }

    /** 把当前 PK 对手 id 写入 pkxx_ini，供物品/状态/快捷键「返回游戏」回到 389 */
    function pk_official_write_opponent($ckid)
    {
        global $wjid, $iniFile;
        $ckid = trim((string)$ckid);
        if ($ckid === '') {
            return;
        }
        include dirname(__FILE__) . '/../State/pkxx_ini.php';
        if (isset($iniFile)) {
            $iniFile->updItem('怪物编号', array('1号' => $ckid, '2号' => $ckid));
        }
    }

    /** 当前出战宠物：array(id,name,hp,maxhp,dead) 或 null */
    function pk_official_out_pet()
    {
        global $wjid, $iniFile;
        include dirname(__FILE__) . '/../State/cw_ini.php';
        if (!isset($iniFile)) {
            return null;
        }
        $cwcz = $iniFile->getCategory('宠物出战状态');
        if (!is_array($cwcz)) {
            return null;
        }
        $cwids = $iniFile->getCategory('宠物id');
        $foundId = '';
        $foundSt = 0;
        foreach ($cwcz as $k => $st) {
            if ($k === '初始') {
                continue;
            }
            if ((int)$st === 2 || (int)$st === 3) {
                $foundSt = (int)$st;
                if (is_array($cwids) && isset($cwids[$k])) {
                    $foundId = $cwids[$k];
                } else {
                    $foundId = $k;
                }
                if ($foundSt === 2) {
                    break;
                }
            }
        }
        if ($foundId === '' || $foundSt === 0) {
            return null;
        }
        $name = $iniFile->getItem('宠物名字', $foundId);
        $hp = $iniFile->getItem('宠物hp', $foundId);
        $maxhp = $iniFile->getItem('宠物maxhp', $foundId);
        $zbid = $foundId;
        $cwidd = $foundId;
        include dirname(__FILE__) . '/cwztt.php';
        if (isset($cwxx1) && is_array($cwxx1) && isset($cwxx1['血'])) {
            $maxhp = $cwxx1['血'];
        } elseif (isset($cwxx1) && is_array($cwxx1) && isset($cwxx1[血])) {
            $maxhp = $cwxx1[血];
        }
        return array(
            'id' => $foundId,
            'name' => $name,
            'hp' => $hp,
            'maxhp' => $maxhp,
            'dead' => ($foundSt === 3 || (float)$hp <= 0) ? 1 : 0,
        );
    }

    /** 玩家药品里可用于战斗恢复（给宠物用）的列表：id => 名字 */
    function pk_official_pet_item_list()
    {
        global $wjid, $iniFile;
        include dirname(__FILE__) . '/../State/dy_ini.php';
        if (!isset($iniFile)) {
            return array();
        }
        $ids = $iniFile->getCategory('丹药id');
        $names = $iniFile->getCategory('丹药名字');
        $qtys = $iniFile->getCategory('丹药数量');
        $out = array();
        if (!is_array($ids)) {
            return $out;
        }
        foreach ($ids as $k => $id) {
            if ($k === '初始' || (int)$id <= 0) {
                continue;
            }
            $qty = 0;
            if (is_array($qtys) && isset($qtys[$id])) {
                $qty = (int)$qtys[$id];
            } elseif (is_array($qtys) && isset($qtys[$k])) {
                $qty = (int)$qtys[$k];
            }
            if ($qty <= 0) {
                continue;
            }
            $nm = '';
            if (is_array($names) && isset($names[$id])) {
                $nm = $names[$id];
            } elseif (is_array($names) && isset($names[$k])) {
                $nm = $names[$k];
            }
            if ($nm === '') {
                $nm = '药品';
            }
            $out[(int)$id] = $nm;
        }
        return $out;
    }

    /**
     * 给当前出战宠物用一瓶恢复药。
     * 返回 array(ok, msg) ；ok=1 时已扣物品并写回宠物血/蓝。
     */
    function pk_official_use_pet_item($itemId)
    {
        global $wjid, $iniFile, $wjxx, $wjxx1, $npcc, $sl, $wwpmz, $xl, $wpzz2, $__healHp, $__healMp;
        $itemId = (int)$itemId;
        $pet = pk_official_out_pet();
        if (!$pet) {
            return array('ok' => 0, 'msg' => '当前没有出战的宠物，无法使用宠物药品');
        }
        if (!empty($pet['dead'])) {
            return array('ok' => 0, 'msg' => '出战宠物已经阵亡，无法使用药品');
        }
        $npcc = $itemId;
        $sl = 1;
        include dirname(__FILE__) . '/dyxx.php';
        $healHp = isset($__healHp) ? (int)$__healHp : 0;
        $healMp = isset($__healMp) ? (int)$__healMp : 0;
        if (isset($xl) && (int)$xl > 0 && isset($wpzz2)) {
            if ($wpzz2 === '蓝') {
                $healMp = (int)$xl;
            } else {
                $healHp = (int)$xl;
            }
        }
        if ($healHp <= 0 && $healMp <= 0) {
            return array('ok' => 0, 'msg' => '此物品不能给宠物在战斗中使用');
        }
        $name = isset($wwpmz) && $wwpmz !== '' ? $wwpmz : '药品';
        // 扣物品：优先新物品系统
        $consumed = 0;
        if (!class_exists('ItemDb', false)) {
            $__root = dirname(__DIR__, 3) . '/src/Legacy/ItemDb.php';
            if (is_file($__root)) {
                require_once $__root;
            }
        }
        if (class_exists('ItemDb', false) && ItemDb::qty($wjid, $itemId, 'bag') >= 1) {
            $left = ItemDb::consume($wjid, $itemId, 1, 'use:pet_heal', 'battle');
            if ($left !== false) {
                $consumed = 1;
                if ((int)$left === 0) {
                    $GLOBALS['jnypsc'] = 2;
                }
                if (class_exists('DbIniStore', false)) {
                    DbIniStore::unlinkPath('ache/' . $wjid . '/dy.ini');
                }
            }
        }
        if (!$consumed) {
            include dirname(__FILE__) . '/../Item/wpxx.php';
            $wwpfl = isset($wpfl) ? $wpfl : 5;
            $wpid = $itemId;
            $wpkc = 1;
            include dirname(__FILE__) . '/../Table/ini_pz01.php';
            include dirname(__FILE__) . '/../Table/ini_pzz04.php';
            $consumed = 1;
        }
        include dirname(__FILE__) . '/../State/cw_ini.php';
        $zbid = $pet['id'];
        $msg = '使用' . $name;
        if ($healHp > 0) {
            $cur = (float)$iniFile->getItem('宠物hp', $zbid);
            $max = (float)$pet['maxhp'];
            $newhp = $cur + $healHp;
            if ($max > 0 && $newhp > $max) {
                $newhp = $max;
            }
            $gain = $newhp - $cur;
            $iniFile->updItem('宠物hp', array($zbid => sprintf('%.0f', $newhp)));
            $msg .= '<br/>生命+' . sprintf('%.0f', $gain > 0 ? $gain : $healHp);
        }
        if ($healMp > 0) {
            $curMp = $iniFile->getItem('宠物mp', $zbid);
            $maxMp = $iniFile->getItem('宠物maxmp', $zbid);
            if ($curMp === null || $curMp === '') {
                $curMp = 0;
            }
            $newmp = (float)$curMp + $healMp;
            if ((float)$maxMp > 0 && $newmp > (float)$maxMp) {
                $newmp = (float)$maxMp;
            }
            $gainMp = $newmp - (float)$curMp;
            $iniFile->updItem('宠物mp', array($zbid => sprintf('%.0f', $newmp)));
            $msg .= '<br/>内力+' . sprintf('%.0f', $gainMp > 0 ? $gainMp : $healMp);
        }
        return array('ok' => 1, 'msg' => $msg);
    }

    function pk_official_return_battle()
    {
        global $wjid, $cmid, $cdid, $clj, $npc, $a1, $iniFile;
        include dirname(__FILE__) . '/../State/npc_ini.php';
        $yymid = 0;
        if (isset($iniFile)) {
            $yymid = (int)$iniFile->getItem('怪物2号属性', '初始');
        }
        if ($yymid == 389) {
            include dirname(__FILE__) . '/../State/pkxx_ini.php';
            $pkwjid = 0;
            if (isset($iniFile)) {
                $pkwjid = $iniFile->getItem('怪物编号', '1号');
                if ($pkwjid === null || $pkwjid === '' || $pkwjid === '0') {
                    $pkwjid = $iniFile->getItem('怪物编号', '2号');
                }
            }
            $GLOBALS['__pkSkipCombat'] = 1;
            if ($pkwjid) {
                $GLOBALS['__pkResumeCkid'] = $pkwjid;
                $npcc = $pkwjid;
            }
            include dirname(__FILE__) . '/../Page/xy389.php';
            include dirname(__FILE__) . '/../Table/pz01.php';
            return;
        }
        if ($yymid == 130) {
            include dirname(__FILE__) . '/../Page/xy130.php';
            include dirname(__FILE__) . '/../Table/pz01.php';
            return;
        }
        if ($yymid == 10) {
            include dirname(__FILE__) . '/../Page/xy010.php';
            include dirname(__FILE__) . '/../Table/pz01.php';
            return;
        }
        include dirname(__FILE__) . '/../Page/xy002.php';
        include dirname(__FILE__) . '/../Table/pz01.php';
    }

    function pk_official_echo_back_link()
    {
        global $wjid, $cmid, $cdid, $clj, $npc, $a1, $iniFile;
        include dirname(__FILE__) . '/../State/npc_ini.php';
        $page = 2;
        $nid = 0;
        if (isset($iniFile)) {
            $rid = (int)$iniFile->getItem('怪物2号属性', '初始');
            if ($rid == 389 || $rid == 10 || $rid == 130) {
                $page = $rid;
            }
        }
        if ($page == 389) {
            include dirname(__FILE__) . '/../State/pkxx_ini.php';
            if (isset($iniFile)) {
                $nid = $iniFile->getItem('怪物编号', '1号');
                if ($nid === null || $nid === '' || $nid === '0') {
                    $nid = $iniFile->getItem('怪物编号', '2号');
                }
            }
        }
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npc[] = $nid;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
    }

    /** 技能全名：门派技能优先用 name，否则用传入的 fallback */
    function battle_skill_full_name($jnid, $fallback)
    {
        $jnid = (int)$jnid;
        $name = trim((string)$fallback);
        if (!class_exists('MenpaiSkillSystem', false)) {
            (static function () {
                $d = __DIR__;
                for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                    $p = dirname($d);
                    if ($p === $d) break;
                    $d = $p;
                }
                if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
            })();
            class_exists('MenpaiSkillSystem');
        }
        if (class_exists('MenpaiSkillSystem', false) && method_exists('MenpaiSkillSystem', 'isSectSkill')
            && MenpaiSkillSystem::isSectSkill($jnid)) {
            $d = MenpaiSkillSystem::skill($jnid);
            if (is_array($d)) {
                if (!empty($d['name'])) {
                    $name = $d['name'];
                } elseif ($name === '' && !empty($d['short'])) {
                    $name = $d['short'];
                }
            }
        }
        return $name;
    }

    /** 打怪页出招语：普攻一拳，其它招式显示技能名。 */
    function battle_pve_action_line($atkName, $defName, $skillName, $jnid)
    {
        return pk_official_action_line(
            htmlspecialchars((string)$atkName, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars((string)$defName, ENT_QUOTES, 'UTF-8'),
            battle_skill_full_name($jnid, $skillName),
            $jnid
        );
    }

    function battle_pve_monster_actions($attackers, $defName)
    {
        $html = '';
        $defName = htmlspecialchars((string)$defName, ENT_QUOTES, 'UTF-8');
        foreach ($attackers as $attacker) {
            $html .= htmlspecialchars((string)$attacker, ENT_QUOTES, 'UTF-8') . "向" . $defName . "使用了普攻[npc]！<br/>";
        }
        return $html;
    }

    /** 参考服回合顶：生命+、内力+、内力-。没有的项不写。 */
    function battle_echo_pve_gains($round)
    {
        if (!is_array($round)) {
            return;
        }
        if (!empty($round['lifeGain'])) {
            echo '生命+' . $round['lifeGain'] . '<br/>';
        }
        if (!empty($round['mpGain'])) {
            echo '内力+' . $round['mpGain'] . '<br/>';
        }
        if (isset($round['mpCost']) && $round['mpCost'] !== '') {
            echo '内力-' . $round['mpCost'] . '<br/>';
        }
    }

    function battle_echo_pve_round_result($round, $victory = false)
    {
        if ($round === null) return;
        if ($victory) {
            battle_echo_pve_gains($round);
            if ($round['action'] !== '') echo $round['action'] . "<br/>";
            return;
        }
        if ($round['action'] !== '') echo $round['action'] . "<br/>";
        echo $round['monsterHpLine'] . "<br/>";
        echo $round['monsterActions'];
        echo "生命-" . $round['playerLoss'] . "<br/>";
    }

    /** 角色吸血百分比。没有吸血或为 0 时返回 0。 */
    function battle_lifesteal_pct($wjxx1)
    {
        $v = 0;
        if (is_array($wjxx1)) {
            if (isset($wjxx1['吸血'])) {
                $v = $wjxx1['吸血'];
            } elseif (isset($wjxx1[吸血])) {
                $v = $wjxx1[吸血];
            }
        }
        return (int)$v;
    }

    /** 仅当该角色真正有吸血（百分比>0）时显示官方提示行 */
    function battle_echo_lifesteal_tip($wjxx1)
    {
        $pct = battle_lifesteal_pct($wjxx1);
        if ($pct > 0) {
            echo "<font color=red>【吸血】</font>每次战斗将会获得上一回合" . $pct . "%对敌伤害生命恢复<br/>";
        }
    }

    function battle_mark_heal_echoed()
    {
        $GLOBALS['__battle_heal_echoed'] = 1;
    }

    /** 中场顶部：若本回合已有生命+/内力+，不再写死 生命-0 / 内力-0 */
    function battle_echo_round_top($isRound)
    {
        if (!$isRound) {
            return;
        }
        if (!empty($GLOBALS['__battle_heal_echoed'])) {
            return;
        }
        echo "生命-0<br/>内力-0<br/>";
    }


    /** PK 结束后清掉战斗标记，避免点「返回游戏」又被拉回战斗或马上复活页 */
    function pk_official_clear_after_battle($pid)
    {
        global $iniFile, $wjid;
        $pid = (int)$pid;
        if ($pid <= 0) {
            return;
        }
        $keepIni = isset($iniFile) ? $iniFile : null;
        $keepWj = isset($wjid) ? $wjid : null;
        $wjid = $pid;
        $pkbl = 'ache/' . $pid . '/pkbl.ini';
        if (class_exists('DbIniStore', false)) {
            DbIniStore::unlinkPath($pkbl);
        } elseif (is_file($pkbl)) {
            @unlink($pkbl);
        }
        include dirname(__FILE__) . '/../State/pkbl_ini.php';
        include dirname(__FILE__) . '/../State/npc_ini.php';
        if (isset($iniFile) && is_object($iniFile)) {
            $iniFile->updItem('怪物2号属性', array('初始' => '2'));
        }
        include dirname(__FILE__) . '/../State/pkxx_ini.php';
        if (isset($iniFile) && is_object($iniFile)) {
            $iniFile->updItem('怪物编号', array('1号' => '', '2号' => ''));
        }
        if ($keepIni !== null) {
            $iniFile = $keepIni;
        }
        if ($keepWj !== null) {
            $wjid = $keepWj;
        }
    }

    /** 战败页：你被对方打死了 + 返回游戏，不再进入马上复活页 */
    function pk_official_echo_lose_page($killerName)
    {
        global $wjid, $cmid, $cdid, $clj, $npc, $a1;
        if (!empty($GLOBALS['__pkActionLine'])) {
            echo $GLOBALS['__pkActionLine'] . '<br/>';
        }
        $killerName = (string)$killerName;
        if ($killerName !== '') {
            echo '你被' . $killerName . '打死了<br/>';
        } else {
            echo '你被对方打死了<br/>';
        }
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
    }

    /** 锁失败或战斗页打不开时，不要空白页 */
    function pk_official_echo_open_fail($msg)
    {
        global $wjid, $cmid, $cdid, $clj, $npc, $a1;
        if ($msg === null || $msg === '') {
            $msg = '战斗信息还没准备好，请再点一次';
        }
        echo '<font color=black>' . $msg . '</font><br/>';
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
    }

    /**
     * 被打死时的装备结算（灵气石/国家耀石），只做一次。
     */
    function pk_official_apply_death_loot($loser, $winner)
    {
        $loser = (int)$loser;
        $winner = (int)$winner;
        class_exists('EmsyAbyss');
        if (class_exists('EmsyAbyss', false) && method_exists('EmsyAbyss', 'onPlayerDeath')) {
            EmsyAbyss::onPlayerDeath($loser);
        }
        if (!xy_is_player_id($loser)) {
            return;
        }
        $itemLib = dirname(__DIR__, 3) . '/src/Legacy/ItemDb.php';
        if (is_file($itemLib)) {
            require_once $itemLib;
        }
        class_exists('PlayerDb');
        if (!class_exists('ItemDb', false) || !class_exists('PlayerDb', false)) {
            return;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $loser;
        $pkbl = dirname(__FILE__) . '/../State/pkbl_ini.php';
        if (is_file($pkbl)) {
            include $pkbl;
        }
        if (isset($iniFile) && is_object($iniFile)) {
            $done = $iniFile->getItem('死亡结算', '初始');
            if ((int)$done === 1) {
                $wjid = $saveWj;
                $iniFile = $saveIni;
                return;
            }
            $iniFile->updItem('死亡结算', array('初始' => '1'));
        }
        $lingqi_eq = ItemDb::one('SELECT player_item_id FROM player_equip WHERE player_id=? AND slot_id=13', 'i', array($loser));
        if ($lingqi_eq) {
            $xinfa_lv = (int)PlayerDb::get($loser, 'lingqi_xinfa_lv', '0');
            if ($xinfa_lv == 0) {
                $eq_id = (int)$lingqi_eq['player_item_id'];
                $conn = ItemDb::conn();
                $conn->query("DELETE FROM player_item_gem WHERE player_item_id = $eq_id");
                $conn->query("DELETE FROM player_equip WHERE player_item_id = $eq_id");
                $conn->query("DELETE FROM player_item WHERE id = $eq_id");
            }
        }
        if ($winner > 0 && $winner != $loser) {
            $dead_char = PlayerDb::char($loser);
            $winner_char = PlayerDb::char($winner);
            $dead_country = $dead_char ? (int)$dead_char['country_id'] : 0;
            $winner_country = $winner_char ? (int)$winner_char['country_id'] : 0;
            if ($dead_country > 0 && $winner_country > 0 && $dead_country != $winner_country) {
                $guojia_eq = ItemDb::one('SELECT player_item_id FROM player_equip WHERE player_id=? AND slot_id=12', 'i', array($loser));
                if ($guojia_eq) {
                    if (mt_rand(1, 100) <= 40) {
                        $eq_id = (int)$guojia_eq['player_item_id'];
                        $conn = ItemDb::conn();
                        $conn->query("DELETE FROM player_equip WHERE player_item_id = $eq_id");
                        $conn->query("UPDATE player_item SET player_id = $winner, location = 'bag', bound = 0, locked = 0 WHERE id = $eq_id");
                        $conn->query("UPDATE player_item_gem SET player_id = $winner WHERE player_item_id = $eq_id");
                    }
                }
            }
        }
        if ($saveIni !== null) {
            $iniFile = $saveIni;
        }
        if ($saveWj !== null) {
            $wjid = $saveWj;
        }
    }

}

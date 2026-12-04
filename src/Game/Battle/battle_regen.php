<?php
/**
 * 战斗每回合自动回血（保命丹类 battle_regen 物品）
 * 在回合模板（xy348/xy386）结算完双方伤害、判定胜负之前 include。
 * 玩家仍存活且尚未全歼对手时：按剩余次数逐个生效，每个物品每回合回复 regen_hp，
 * 不超过 HP 上限；每生效一次扣 1 次（player_stat_bonus.regen_n_<物品ID>）。
 * 依赖调用方变量：$wjid、$wjssh、$wjxx、$wjxx1、$__gbAllDead（可选）。
 */
if (!class_exists('ItemDb', false)) require_once dirname(__DIR__, 3) . '/src/Legacy/ItemDb.php';
$__rgAlive = !isset($wjssh) || $wjssh === '' || $wjssh === null || (float)$wjssh > 0;
$__rgOver = isset($__gbAllDead) && $__gbAllDead;
if ($__rgAlive && !$__rgOver && isset($wjid) && (int)$wjid > 0) {
    $__rgList = ItemDb::regenList($wjid);
    if ($__rgList) {
        include("./State/zt_ini.php");
        $__rgCur = $iniFile->getItem('玩家信息', '红');
        if ($__rgCur !== '' && $__rgCur !== null && (float)$__rgCur > 0) {
            $__rgCur = (float)$__rgCur;
            $__rgMax = (isset($wjxx1) && is_array($wjxx1) && isset($wjxx1['血'])) ? (float)$wjxx1['血'] : 0;
            foreach ($__rgList as $__rgId => $__rgLeft) {
                $__rgD = ItemDb::def($__rgId);
                if (!$__rgD) continue;
                $__rgE = $__rgD['use_effect'] ? json_decode($__rgD['use_effect'], true) : array();
                $__rgHp = (is_array($__rgE) && isset($__rgE['regen_hp'])) ? (int)$__rgE['regen_hp'] : 0;
                if ($__rgHp <= 0) continue;
                if (!ItemDb::regenTake($wjid, $__rgId)) continue;
                $__rgAdd = $__rgHp;
                if ($__rgMax > 0 && $__rgCur + $__rgAdd > $__rgMax) $__rgAdd = max(0, $__rgMax - $__rgCur);
                $__rgCur += $__rgAdd;
                if ($__rgAdd > 0) {
                    echo "生命+" . (int)$__rgAdd . "<br/>";
                    $GLOBALS['__battle_heal_echoed'] = 1;
                }
            }
            $__rgCurS = sprintf('%.0f', $__rgCur);
            include("./State/zt_ini.php");
            $iniFile->updItem('玩家信息', array('红' => $__rgCurS));
            if (isset($wjxx) && is_array($wjxx)) $wjxx['红'] = $__rgCurS;
            if (isset($wjssh) && $wjssh !== '' && $wjssh !== null) $wjssh = $__rgCurS;
        }
    }
}
unset($__rgAlive, $__rgOver, $__rgList, $__rgCur, $__rgMax, $__rgId, $__rgLeft, $__rgD, $__rgE, $__rgHp, $__rgAdd, $__rgCurS);

<?php

declare(strict_types=1);

namespace Hxxy\Module\Quest;

use Hxxy\Config\AppConfig;

/**
 * 任务列表。接和交仍交给 QuestService。
 * 这一页只把原来写在 xy750 里的任务段落挪出来。
 */
final class QuestBoard
{
    /** @var list<string> */
    public const JIAN = ['weijie', 'mq', 'mg', 'qd', 'renwu', 'rg', 'rw', 'wc', 'nq', 'nj'];

    public static function hua(string $key, string $arg): ?string
    {
        global $wjid;
        $eq = "=====================<br/>";
        $back = iv_link('返回游戏', 2, 0, '', '0') . '<br/>';
        $backScene = $back . iv_link('返回场景', 2, 0) . '<br/>';
        $qh = static function ($s) use ($wjid) {
            $nm = '';
            $info = pv_info($wjid);
            if ($info && isset($info['玩家名字'])) {
                $nm = $info['玩家名字'];
            }

            return str_replace(['&lt;br/&gt;', '&lt;br&gt;', '&lt;br /&gt;'], '<br/>', iv_h(\QuestDb::sub($s, $nm)));
        };
        ob_start();
        switch ($key) {
            case 'weijie':
                $lv = (int) pv_info($wjid)['等级'];
                \QuestDb::ensureCurrentMainline($wjid, $lv);
                $kind = isset(\QuestDb::$KINDS[(int) $arg - 1]) && $arg !== '' ? \QuestDb::$KINDS[(int) $arg - 1] : '';
                echo '当前的可接任务有：<br/>' . $eq;
                $list = \QuestDb::available($wjid, $lv, $kind);
                foreach ($list as $k => $q) {
                    $qk = isset($q['kind']) ? $q['kind'] : '';
                    if ($qk === '主线' || $qk === '关键') {
                        continue;
                    }
                    if ($q['tag'] !== '' && !(int) $q['in_menu']) {
                        unset($list[$k]);
                    }
                }
                foreach ($list as $q) {
                    echo ((int) $q['in_menu'] && $q['tag'] !== '' && $q['kind'] !== '主线' && $q['kind'] !== '关键')
                        ? iv_link('（' . iv_h($q['tag']) . '）' . iv_h($q['name']), 750, 'mq_' . $q['id']) . '<br/>'
                        : ((int) $q['giver_npc'] > 0
                            ? iv_h(\QuestDb::title($q)) . '(前往' . iv_h(\QuestDb::npcName($q['giver_npc'])) . '处接取)<br/>'
                            : iv_link(iv_h(\QuestDb::title($q)), 750, 'qd_' . $q['id']) . '<br/>');
                }
                if (!$list) {
                    echo '暂无可接任务<br/>';
                }
                echo $eq;
                $tabs = [];
                foreach (\QuestDb::$KINDS as $i => $k) {
                    $tabs[] = $kind === $k ? $k : iv_link($k, 750, 'weijie_' . ($i + 1));
                }
                echo implode('|', $tabs) . '<br/>' . $eq;
                echo iv_link('【查看已接任务】', 750, 'renwu') . '<br/>' . $eq . $backScene;
                break;
            case 'mq':
                $q = \QuestDb::def($arg);
                if (!$q || !(int) $q['in_menu']) {
                    echo '没有这个任务<br/>';
                } else {
                    echo '任务起始NPC:' . iv_h(\QuestDb::npcName($q['giver_npc'])) . '<br/>所在地点:' . iv_h($q['menu_loc']) . '<br/>' . iv_link('继续', 750, 'mg_' . $q['id']) . '<br/>';
                }
                echo $back;
                break;
            case 'mg':
                $q = \QuestDb::def($arg);
                if ($q && (int) $q['in_menu'] && $q['menu_goto'] !== '') {
                    ob_end_clean();
                    $g = explode(',', $q['menu_goto']);
                    $uf = new \iniFile('ache/' . $wjid . '/user.ini');
                    $uf->updItem('地图坐标', ['x' => (int) $g[0], 'y' => (int) $g[1]]);
                    include AppConfig::fqxyRoot() . '/template/xy002.php';
                    include './ini/jsini.php';

                    return null;
                }
                echo '没有这个任务<br/>' . $back;
                break;
            case 'qd':
                $q = \QuestDb::def($arg);
                if ($q && (int) $q['giver_npc'] > 0) {
                    $q = null;
                }
                if ($q && page_lock()) {
                    $jie = QuestService::kai()->jie((int) $wjid, (int) $q['id'], false);
                    if ($jie->ma === 'zhen') {
                        echo '你还没有加入阵营！' . iv_link('加入阵营', 760, 0) . '<br/>';
                    } elseif ($jie->ma === 'man' || $jie->ma === 'mang') {
                        echo $jie->html;
                    }
                    page_unlock();
                }
                if (!$q) {
                    echo '没有这个任务<br/>';
                } else {
                    echo '【' . iv_h($q['name']) . '】<br/>' . $qh($q['descr']) . '<br/>';
                    $s = \QuestDb::state($wjid, $q['id']);
                    if ($s && $s['state'] === 'active') {
                        echo '（已接受，可在' . iv_link('任务', 750, 'rw_' . $q['id']) . '中查看进度）<br/>';
                    }
                }
                echo iv_link('返回上一级', 750, 'weijie') . '<br/>' . $back;
                break;
            case 'renwu':
                $lv = (int) pv_info($wjid)['等级'];
                \QuestDb::ensureCurrentMainline($wjid, $lv);
                $mainOn = \QuestDb::activeByKind($wjid, '主线');
                $mainOff = \QuestDb::availableMainline($wjid, $lv);
                echo '[我的任务]<br/>【已接主线】<br/>';
                $mainGate = $mainOn ? [] : \QuestDb::gatedMainline($wjid, $lv);
                if ($mainOn) {
                    foreach ($mainOn as $i => $q) {
                        echo iv_link(($i + 1) . '.' . iv_h(\QuestDb::progressLabel($q)), 750, 'rw_' . $q['id']) . '<br/>';
                    }
                } elseif ($mainGate) {
                    foreach ($mainGate as $i => $q) {
                        $qian = \QuestDb::gatePrev($wjid, $q);
                        $biao = \QuestDb::title($q);
                        $mu = $qian ? \QuestDb::objective($qian) : '';
                        if ($mu !== '') {
                            $biao .= ' 【' . $mu . '】';
                        }
                        echo iv_link(($i + 1) . '.' . iv_h($biao), 750, 'rg_' . $q['id']) . '<br/>';
                    }
                } else {
                    echo '暂无已接主线<br/>';
                }
                echo '【未接主线】<br/>';
                if ($mainOff) {
                    foreach ($mainOff as $q) {
                        echo (int) $q['giver_npc'] > 0
                            ? iv_h(\QuestDb::title($q)) . '(前往' . iv_h(\QuestDb::npcName($q['giver_npc'])) . '处接取)<br/>'
                            : iv_link(iv_h(\QuestDb::title($q)), 750, 'qd_' . $q['id']) . '<br/>';
                    }
                } else {
                    echo '暂无未接主线<br/>';
                }
                echo '----------<br/>';
                $other = [];
                foreach (\QuestDb::active($wjid) as $q) {
                    $zhong = isset($q['kind']) ? $q['kind'] : '';
                    if ($zhong !== '主线' && $zhong !== '关键') {
                        $other[] = $q;
                    }
                }
                $pg = max(0, (int) $arg);
                $per = 20;
                if ($other) {
                    echo '【其他已接】<br/>';
                    foreach (array_slice($other, $pg * $per, $per) as $i => $q) {
                        echo iv_link(($pg * $per + $i + 1) . '.' . iv_h(\QuestDb::title($q)), 750, 'rw_' . $q['id']) . '<br/>';
                    }
                    $nav = [];
                    if ($pg > 0) {
                        $nav[] = iv_link('上.页', 750, 'renwu_' . ($pg - 1));
                    }
                    if (count($other) > ($pg + 1) * $per) {
                        $nav[] = iv_link('下.页', 750, 'renwu_' . ($pg + 1));
                    }
                    if ($nav) {
                        echo implode(' ', $nav) . '<br/>';
                    }
                }
                echo '----------<br/>' . $back;
                break;
            case 'rg':
                $lv = (int) pv_info($wjid)['等级'];
                $q = null;
                foreach (\QuestDb::gatedMainline($wjid, $lv) as $hou) {
                    if ((int) $hou['id'] === (int) $arg) {
                        $q = $hou;
                    }
                }
                echo '[我的任务]<br/>';
                if (!$q) {
                    echo '没有这个任务<br/>';
                } else {
                    $qian = \QuestDb::gatePrev($wjid, $q);
                    echo iv_h(\QuestDb::title($q)) . '<br/>' . ($q['area'] !== '' ? iv_h($q['area']) . '<br/>' : '');
                    if ($qian) {
                        echo $qh($qian['descr']) . '<br/>';
                    }
                    echo '<font color=red>系统：[主线]' . iv_h(\QuestDb::gateHint($q)) . '</font><br/>';
                }
                echo iv_link('返回任务列表', 750, 'renwu') . '<br/>----------<br/>' . $back;
                break;
            case 'rw':
            case 'wc':
                $q = \QuestDb::def($arg);
                echo '[我的任务]<br/>';
                if ($key === 'wc' && $q && (int) $q['giver_npc'] > 0) {
                    $q = null;
                }
                if ($key === 'wc' && $q && page_lock()) {
                    $jie = QuestService::kai()->jiao((int) $wjid, (int) $q['id']);
                    page_unlock();
                    echo $jie->yeMian((string) $q['name']);
                    echo iv_link('返回任务列表', 750, 'renwu') . '<br/>----------<br/>' . $back;
                    break;
                }
                $s = $q ? \QuestDb::state($wjid, $q['id']) : null;
                if (!$q || !$s || $s['state'] !== 'active') {
                    echo '没有这个任务<br/>';
                } elseif ($q['kind'] === '转职') {
                    require_once AppConfig::legacyRoot() . '/lib/Zhuanzhi79.php';
                    if ((int) $q['id'] === (int) \Zhuanzhi79::QID) {
                        echo iv_h(\QuestDb::title($q)) . '<br/>' . \Zhuanzhi79::detail($wjid);
                    } else {
                        require_once AppConfig::legacyRoot() . '/lib/Zhuanzhi39.php';
                        echo iv_h(\QuestDb::title($q)) . '<br/>' . \Zhuanzhi39::detail($wjid);
                    }
                } else {
                    echo iv_h(\QuestDb::title($q)) . '<br/>' . ($q['area'] !== '' ? iv_h($q['area']) . '<br/>' : '') . $qh($q['descr']) . '<br/>';
                    require_once AppConfig::legacyRoot() . '/lib/FeatQuest.php';
                    $n = \QuestDb::progress($wjid, $q);
                    if (\FeatQuest::isMulti($q)) {
                        echo iv_h(\FeatQuest::progressText($wjid, $q)) . '<br/>';
                    } elseif (!in_array($q['goal_type'], ['none', 'skill'], true)) {
                        echo iv_h(\QuestDb::goalName($q)) . 'x' . (int) $q['goal_qty'] . ',已完成x' . $n . ';<br/>';
                    }
                    if ($q['tag'] !== '') {
                    } elseif ((int) $q['giver_npc'] > 0) {
                        echo ($n >= (int) $q['goal_qty'] ? '任务已完成，' : '') . '前往' . iv_h(\QuestDb::npcName(\QuestDb::turnInNpc($q))) . '处交任务<br/>';
                    } elseif ($n >= (int) $q['goal_qty']) {
                        echo iv_link('完成任务', 750, 'wc_' . $q['id']) . '<br/>';
                    }
                    if ($n < (int) $q['goal_qty'] && ($lu = \QuestTravel::get($q)) !== null) {
                        echo iv_link('快速进行任务(' . $lu['fee'] . '两)', 313, 'q_' . (int) $q['id']) . '<br/>';
                    }
                }
                echo iv_link('返回任务列表', 750, 'renwu') . '<br/>----------<br/>' . $back;
                break;
            case 'nq':
            case 'nj':
                $ap = explode('_', $arg);
                $q = \QuestDb::def($ap[0]);
                $nid = isset($ap[1]) ? (int) $ap[1] : 0;
                $pos = explode(',', pv_pos($wjid) . ',');
                $here = $q && $nid && \QuestDb::npcHere($nid, (int) $pos[0], (int) $pos[1]);
                echo '<font color=red>' . iv_h(\QuestDb::npcName($nid)) . '</font><br/>';
                if (!$here) {
                    echo '这里没有这个任务<br/>';
                } elseif ($key === 'nq') {
                    if ((int) $q['giver_npc'] === $nid && page_lock()) {
                        $jie = QuestService::kai()->jie((int) $wjid, (int) $q['id'], false);
                        if ($jie->ma === 'man' || $jie->ma === 'mang' || $jie->ma === 'zhen') {
                            echo $jie->html;
                        }
                        page_unlock();
                    }
                    $s = \QuestDb::state($wjid, $q['id']);
                    echo '【' . iv_h($q['name']) . '】<br/>' . $qh($q['descr']) . '<br/>';
                    echo ($s && $s['state'] === 'active') ? '（已接受，可在' . iv_link('任务', 750, 'rw_' . $q['id']) . '中查看进度）<br/>' : '你现在还不能接这个任务<br/>';
                } else {
                    $jie = null;
                    if (\QuestDb::turnInNpc($q) === $nid && page_lock()) {
                        $jie = QuestService::kai()->jiao((int) $wjid, (int) $q['id']);
                        page_unlock();
                    }
                    echo $jie === null ? '任务尚未完成！<br/>' : $jie->yeMian((string) $q['name']);
                    if ($jie !== null && $q['next_id'] && ($xia = \QuestDb::def($q['next_id'])) && (int) $xia['giver_npc'] === $nid) {
                        echo iv_link(iv_h(\QuestDb::title($xia)) . '(可接)', 750, 'nq_' . $xia['id'] . '_' . $nid) . '<br/>';
                    }
                }
                echo '----------<br/>' . $backScene;
                break;
        }
        $wen = ob_get_clean();

        return $wen === false ? '' : $wen;
    }
}

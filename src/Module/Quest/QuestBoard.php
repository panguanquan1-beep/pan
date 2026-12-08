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

    private static function shownInAvailable(array $quest): bool
    {
        return \QuestDb::isMainlineKind($quest) || $quest['tag'] === '' || (int) $quest['in_menu'] !== 0;
    }

    /** 已激活、还没领奖的副本。进度库连不上时任务页仍显示其它已接任务。 */
    private static function dungeonQuests(int $pid): array
    {
        try {
            $rows = \FubenAlign::acceptedQuestRows($pid);

            return is_array($rows) ? $rows : [];
        } catch (Throwable $e) {
            error_log('dungeon quests: ' . $e->getMessage());

            return [];
        }
    }

    /** 详情和跳转都沿用可接列表的等级、前置任务等条件。 */
    private static function availableDetail(int $pid, int $qid): ?array
    {
        foreach (\QuestDb::available($pid, \QuestDb::level($pid)) as $quest) {
            if ((int) $quest['id'] === $qid && self::shownInAvailable($quest)) {
                return $quest;
            }
        }

        return null;
    }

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
                $lv = \QuestDb::level($wjid);
                $kind = isset(\QuestDb::$KINDS[(int) $arg - 1]) && $arg !== '' ? \QuestDb::$KINDS[(int) $arg - 1] : '';
                echo '当前的可接任务有：<br/>' . $eq;
                $list = array_filter(\QuestDb::available($wjid, $lv, $kind), self::shownInAvailable(...));
                foreach ($list as $q) {
                    $title = !\QuestDb::isMainlineKind($q) && $q['tag'] !== ''
                        ? '（' . $q['tag'] . '）' . $q['name'] : \QuestDb::title($q);
                    echo iv_link(iv_h($title), 750, 'mq_' . $q['id']) . '<br/>';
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
                $q = self::availableDetail((int) $wjid, (int) $arg);
                if (!$q) {
                    echo '当前没有这个可接任务<br/>';
                } else {
                    $npc = (int) $q['giver_npc'];
                    $loc = trim((string) ($q['menu_loc'] ?? '')) ?: trim((string) ($q['area'] ?? ''));
                    echo iv_h(\QuestDb::title($q)) . '<br/>' . $eq;
                    if ($npc > 0) {
                        echo '任务起始NPC：' . iv_h(\QuestDb::npcName($npc)) . '<br/>';
                    }
                    if ($loc !== '') {
                        echo '所在地点：' . iv_h($loc) . '<br/>';
                    }
                    if (trim((string) $q['descr']) !== '') {
                        echo $qh($q['descr']) . '<br/>';
                    }
                    echo $eq;
                    if ((int) $q['in_menu'] !== 0 && !empty($q['menu_goto'])) {
                        echo iv_link('前往任务地点', 750, 'mg_' . $q['id']) . '<br/>';
                    }
                    if ($npc <= 0) {
                        echo iv_link('接受任务', 750, 'qd_' . $q['id']) . '<br/>';
                    }
                }
                echo iv_link('返回可接任务', 750, 'weijie') . '<br/>' . $back;
                break;
            case 'mg':
                $q = self::availableDetail((int) $wjid, (int) $arg);
                if ($q && (int) $q['in_menu'] && !empty($q['menu_goto'])) {
                    ob_end_clean();
                    $g = explode(',', $q['menu_goto']);
                    $uf = new \iniFile('ache/' . $wjid . '/user.ini');
                    $uf->updItem('地图坐标', ['x' => (int) $g[0], 'y' => (int) $g[1]]);
                    include AppConfig::playRoot() . '/Page/xy002.php';
                    include './State/jsini.php';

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
                $lv = \QuestDb::level($wjid);
                \QuestDb::ensureCurrentMainline($wjid, $lv);
                $active = \QuestDb::active($wjid); // accepted_at 正序，同一时刻按任务 ID 稳定排序
                foreach (self::dungeonQuests((int) $wjid) as $q) {
                    $active[] = $q;
                }
                $per = 20;
                $pg = min(max(0, (int) $arg), intdiv(max(0, count($active) - 1), $per));
                echo '[我的任务]<br/>';
                if (!$active) {
                    echo '暂无已接任务<br/>';
                }
                foreach (array_slice($active, $pg * $per, $per) as $i => $q) {
                    $title = \QuestDb::isMainlineKind($q) ? \QuestDb::progressLabel($q) : \QuestDb::title($q);
                    if (!empty($q['fb_ready'])) {
                        $title .= '（可领奖）';
                    }
                    echo iv_link(($pg * $per + $i + 1) . '.' . iv_h($title), 750, 'rw_' . $q['id']) . '<br/>';
                }
                $nav = [];
                if ($pg > 0) {
                    $nav[] = iv_link('上.页', 750, 'renwu_' . ($pg - 1));
                }
                if (count($active) > ($pg + 1) * $per) {
                    $nav[] = iv_link('下.页', 750, 'renwu_' . ($pg + 1));
                }
                if ($nav) {
                    echo implode(' ', $nav) . '<br/>';
                }
                if (!array_filter($active, \QuestDb::isMainlineKind(...))) {
                    foreach (\QuestDb::gatedMainline($wjid, $lv) as $q) {
                        echo iv_link('主线等级提示：' . iv_h(\QuestDb::title($q)), 750, 'rg_' . $q['id']) . '<br/>';
                    }
                }
                echo '----------<br/>' . iv_link('查看可接任务', 750, 'weijie') . '<br/>' . $back;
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
                if (str_starts_with((string) $arg, 'fb_')) {
                    echo '[我的任务]<br/>';
                    $hit = null;
                    foreach (self::dungeonQuests((int) $wjid) as $row) {
                        if ((string) $row['id'] === (string) $arg) {
                            $hit = $row;
                        }
                    }
                    if (!$hit) {
                        echo '没有这个任务<br/>';
                    } else {
                        echo iv_h(\QuestDb::title($hit)) . '<br/>' . str_replace("\n", '<br/>', $qh((string) $hit['descr'])) . '<br/>';
                    }
                    echo iv_link('返回任务列表', 750, 'renwu') . '<br/>----------<br/>' . $back;
                    break;
                }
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
                    if ((int) $q['id'] === (int) \Zhuanzhi79::QID) {
                        echo iv_h(\QuestDb::title($q)) . '<br/>' . \Zhuanzhi79::detail($wjid);
                    } else {
                        echo iv_h(\QuestDb::title($q)) . '<br/>' . \Zhuanzhi39::detail($wjid);
                    }
                } else {
                    echo iv_h(\QuestDb::title($q)) . '<br/>' . ($q['area'] !== '' ? iv_h($q['area']) . '<br/>' : '') . $qh($q['descr']) . '<br/>';
                    $ren = QuestService::kai();
                    $n = \QuestDb::progress($wjid, $q);
                    if ($ren->shiDuo($q)) {
                        echo iv_h($ren->duoWen((int) $wjid, $q)) . '<br/>';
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

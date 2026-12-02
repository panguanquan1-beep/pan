<?php
/** 新任务系统 NPC 提示标记，供旧地图过渡文件调用。PHP 5.6 兼容。 */
require_once __DIR__ . '/QuestDb.php';

class QuestNpcUi
{
    /**
     * 返回任务标记 HTML：未接=叹号，已接未完成=问号，已完成待交=叹号。
     * 不改变任务状态，只读取数据库状态。
     */
    public static function markerHtml($pid, $npcId, $imageMode)
    {
        $pid = (int)$pid;
        $npcId = (int)$npcId;
        if ($pid <= 0 || $npcId <= 0) return '';

        $type = 0;
        // 未接叹号、进行中问号、完成待交再变回叹号
        if (QuestDb::completableAt($pid, $npcId)) {
            $type = 1;
        } else {
            $level = QuestDb::level($pid);
            if (QuestDb::availableAt($pid, $level, $npcId)) {
                $type = 1;
            } elseif (method_exists('QuestDb', 'gatedAt') && QuestDb::gatedAt($pid, $level, $npcId)) {
                $type = 1; // mainline-level-gate：官方等级未到也给主线下一环 NPC 打叹号（如 30 级时的被打书生）
            } else {
                foreach (QuestDb::active($pid) as $q) {
                    if ((int)$q['giver_npc'] === $npcId
                        || QuestDb::turnInNpc($q) === $npcId
                        || ($q['goal_type'] === 'talk' && QuestDb::talkTarget($q) === $npcId)) {
                        $type = 2;
                        break;
                    }
                }
            }
        }

        return self::typeHtml($type, $imageMode);
    }

    /** 1=叹号(未接/完成待交) 2=问号(已接未完成) -> HTML；0 返回 '' */
    public static function typeHtml($type, $imageMode)
    {
        $type = (int)$type;
        if ($type !== 1 && $type !== 2) return '';
        if ((int)$imageMode === 1) {
            return '<img src="./pic/ts/ts' . $type . '.png" alt="任务提示" />';
        }
        return '<font color=black>' . ($type === 1 ? '！' : '？') . '</font>';
    }

    private static $questNpcs = null;
    /** 任务系统里出现过的 NPC（发布/交付/对话目标），用来避免每个 NPC 都查任务表 */
    private static function questNpcSet()
    {
        if (self::$questNpcs !== null) return self::$questNpcs;
        self::$questNpcs = array();
        foreach (QuestDb::questNpcRows() as $r) {
            foreach (array($r['giver_npc'], $r['turnin_npc']) as $v) if ((int)$v > 0) self::$questNpcs[(int)$v] = true;
            if ($r['goal_type'] === 'talk' && (int)$r['goal_ref'] > 0) self::$questNpcs[(int)$r['goal_ref']] = true;
        }
        return self::$questNpcs;
    }

    /**
     * 地图上的 NPC 任务标记（MapRenderer 用）：$legacy = 地图链接里的 NPC 编号(npc_def.legacy_id)。
     * 普通任务走 markerHtml；转职走 Zhuanzhi79 / Zhuanzhi39::markType（先 79 再 39）。
     */
    public static function markerAt($pid, $legacy, $dtx, $dty, $imageMode)
    {
        $pid = (int)$pid; $legacy = (int)$legacy;
        if ($pid <= 0 || $legacy <= 0) return '';
        $nid = QuestDb::npcAt($legacy, (int)$dtx, (int)$dty);
        if ($nid <= 0) return '';
        require_once __DIR__ . '/Zhuanzhi79.php';
        require_once __DIR__ . '/Zhuanzhi39.php';
        $zz79 = Zhuanzhi79::markType($pid, $legacy, $nid);
        if ($zz79 > 0) return self::typeHtml($zz79, $imageMode);
        $zz = Zhuanzhi39::markType($pid, $legacy, $nid);
        if ($zz > 0) return self::typeHtml($zz, $imageMode);
        $set = self::questNpcSet();
        if (!isset($set[$nid])) return '';
        return self::markerHtml($pid, $nid, $imageMode);
    }
}

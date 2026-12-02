<?php
/**
 * 多目标每日/赏金任务进度（goal_ref 形如 363:15,30291:15）。
 * 进度存在 player_quest.progress_json；并在完成时记福利活跃度。
 * PHP 5.6。
 */
require_once __DIR__ . '/QuestDb.php';
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/FuliActive.php';

class FeatQuest
{
    public static function isMulti($q)
    {
        $ref = isset($q['goal_ref']) ? (string)$q['goal_ref'] : '';
        return strpos($ref, ':') !== false;
    }

    /** 返回 array( array('id'=>,'qty'=>,'name'=>), ... ) */
    public static function goals($q)
    {
        $ref = isset($q['goal_ref']) ? (string)$q['goal_ref'] : '';
        $o = array();
        if ($ref === '') return $o;
        $parts = preg_split('/[,;]+/', $ref);
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p === '') continue;
            $id = 0; $qty = 1; $name = '';
            if (strpos($p, ':') !== false) {
                $a = explode(':', $p);
                $id = (int)$a[0];
                $qty = isset($a[1]) ? (int)$a[1] : 1;
                if (isset($a[2]) && $a[2] !== '') $name = $a[2];
            } else {
                $id = (int)$p;
                $qty = isset($q['goal_qty']) ? (int)$q['goal_qty'] : 1;
            }
            if ($qty < 1) $qty = 1;
            if ($name === '') $name = self::goalUnitName($q, $id);
            $o[] = array('id' => $id, 'qty' => $qty, 'name' => $name);
        }
        return $o;
    }

    public static function goalUnitName($q, $id)
    {
        $id = (int)$id;
        if ($q['goal_type'] === 'item') {
            $d = ItemDb::def($id);
            return $d ? $d['name'] : '物品';
        }
        if ($q['goal_type'] === 'kill') {
            require_once __DIR__ . '/NpcStore.php';
            $m = NpcStore::combat($id);
            if ($m && !empty($m['name'])) return ltrim($m['name'], '*');
            $st = ItemDb::conn()->prepare('SELECT name FROM npc_def WHERE legacy_id=? LIMIT 1');
            if ($st) {
                $st->bind_param('i', $id);
                $st->execute();
                $res = $st->get_result();
                $row = $res ? $res->fetch_assoc() : null;
                $st->close();
                if ($row) return $row['name'];
            }
            return '怪物';
        }
        return '目标';
    }

    public static function json($pid, $qid)
    {
        $s = QuestDb::state($pid, $qid);
        if (!$s) return array();
        $raw = isset($s['progress_json']) ? $s['progress_json'] : '';
        if ($raw === '' || $raw === null) return array();
        $j = json_decode($raw, true);
        return is_array($j) ? $j : array();
    }

    public static function saveJson($pid, $qid, $data)
    {
        $pid = (int)$pid; $qid = (int)$qid;
        $js = json_encode($data);
        $sum = 0;
        foreach ($data as $v) $sum += (int)$v;
        $st = ItemDb::conn()->prepare('UPDATE player_quest SET progress=?, progress_json=? WHERE player_id=? AND quest_id=?');
        if (!$st) return false;
        $st->bind_param('isii', $sum, $js, $pid, $qid);
        $ok = $st->execute();
        $st->close();
        return $ok;
    }

    public static function counts($pid, $q)
    {
        $js = self::json($pid, $q['id']);
        $o = array();
        foreach (self::goals($q) as $g) {
            $c = 0;
            if ($q['goal_type'] === 'item') {
                $c = ItemDb::qty($pid, $g['id']);
            } else {
                $c = isset($js[(string)$g['id']]) ? (int)$js[(string)$g['id']] : 0;
                if (isset($js[$g['id']])) $c = max($c, (int)$js[$g['id']]);
            }
            if ($c > $g['qty']) $c = $g['qty'];
            $o[] = array('id' => $g['id'], 'qty' => $g['qty'], 'name' => $g['name'], 'done' => $c);
        }
        return $o;
    }

    public static function progressSum($pid, $q)
    {
        $n = 0;
        foreach (self::counts($pid, $q) as $c) $n += $c['done'];
        return $n;
    }

    public static function needSum($q)
    {
        $n = 0;
        foreach (self::goals($q) as $g) $n += $g['qty'];
        return $n;
    }

    public static function allDone($pid, $q)
    {
        foreach (self::counts($pid, $q) as $c) {
            if ($c['done'] < $c['qty']) return false;
        }
        $goals = self::goals($q);
        return count($goals) > 0;
    }

    public static function progressText($pid, $q)
    {
        $parts = array();
        foreach (self::counts($pid, $q) as $c) {
            $parts[] = $c['name'] . 'x' . $c['qty'] . ',已完成x' . $c['done'] . ';';
        }
        return implode('', $parts);
    }

    public static function onKill($pid, $monsterId)
    {
        $pid = (int)$pid;
        $monsterId = (int)$monsterId;
        require_once __DIR__ . '/NpcStore.php';
        $row = NpcStore::combat($monsterId);
        $mname = $row && !empty($row['name']) ? ltrim($row['name'], '*') : '';
        foreach (QuestDb::active($pid) as $q) {
            if ($q['goal_type'] !== 'kill' || !self::isMulti($q)) continue;
            $js = self::json($pid, $q['id']);
            $changed = false;
            foreach (self::goals($q) as $g) {
                $hit = ($g['id'] === $monsterId);
                if (!$hit && $mname !== '' && $g['name'] === $mname) $hit = true;
                if (!$hit) continue;
                $k = (string)$g['id'];
                $cur = isset($js[$k]) ? (int)$js[$k] : 0;
                if ($cur < $g['qty']) {
                    $js[$k] = $cur + 1;
                    $changed = true;
                }
            }
            if ($changed) self::saveJson($pid, $q['id'], $js);
        }
    }

    public static function onComplete($pid, $q)
    {
        if (!is_array($q) || !isset($q['kind'])) return;
        if ($q['kind'] === '每日') FuliActive::addSource($pid, 'daily');
        /* 参考号同一天交两条赏金都显示【活跃度】+5 */
        if ($q['kind'] === '赏金') FuliActive::addPoints($pid, 5);
        $tag = isset($q['tag']) ? $q['tag'] : '';
        if ($tag === '洞天') FuliActive::addSource($pid, 'dongtian');
    }
}

<?php
// 丢弃1个 / (705) 丢弃全部
// 先展示确认页，用户点击“确认丢弃”后才真正扣减，防止误点直接丢失物品。
// 确认令牌只可使用一次；刷新确认页或重复提交不会再次扣物品。
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");

if (!function_exists('drop_confirm_issue')) {
    function drop_confirm_issue($pid)
    {
        $token = md5(uniqid(mt_rand(), true));
        $pid = (int)$pid;
        $m = ItemDb::conn();
        $sql = "INSERT INTO player_state_kv (player_id,domain,section_name,field_name,field_value,seq)
                VALUES ($pid,'dropcfm','token','0','$token'," . time() . ")
                ON DUPLICATE KEY UPDATE field_value=VALUES(field_value),seq=VALUES(seq)";
        $m->query($sql);
        return $token;
    }

    function drop_confirm_consume($pid, $token)
    {
        $pid = (int)$pid;
        $token = preg_replace('/[^a-f0-9]/i', '', (string)$token);
        if (strlen($token) !== 32) return false;
        $m = ItemDb::conn();
        $q = $m->query("SELECT field_value,seq FROM player_state_kv WHERE player_id=$pid AND domain='dropcfm' AND section_name='token' LIMIT 1");
        $r = $q ? $q->fetch_assoc() : null;
        if (!$r) return false;
        if (time() - (int)$r['seq'] > 600) {
            $m->query("DELETE FROM player_state_kv WHERE player_id=$pid AND domain='dropcfm' AND section_name='token'");
            return false;
        }
        if (!hash_equals((string)$r['field_value'], $token)) return false;
        $m->query("DELETE FROM player_state_kv WHERE player_id=$pid AND domain='dropcfm' AND section_name='token'");
        return true;
    }
}

if (page_lock()) {
    $r = ItemDb::row($wjid, $npcc);
    $all = ((int)$cmdd === 705);
    if (!$r || $r['location'] !== 'bag') {
        echo "物品不存在！<br/>";
    } elseif ($r['locked']) {
        echo "物品已上锁，不能丢弃！<br/>";
    } elseif (!$r['can_drop']) {
        echo "该物品不能丢弃！<br/>";
    } else {
        $extra = iv_context_extra();
        $confirmed = isset($_GET['confirm']) && (string)$_GET['confirm'] === '1';
        if (!$confirmed) {
            $n = $all ? iv_qty($r['qty']) : 1;
            $token = drop_confirm_issue($wjid);
            echo "<font color=red>请确认是否丢弃：</font><br/>";
            echo iv_name($r) . " × " . $n . "<br/>";
            if ($all) {
                echo "丢弃全部后，该格物品将全部消失，无法找回。<br/>";
                echo iv_link('确认丢弃全部', 705, $r['id'], '&&confirm=1&&token=' . $token . $extra) . "<br/>";
            } else {
                echo "本次只丢弃1个，剩余数量会保留。<br/>";
                echo iv_link('确认丢弃', 704, $r['id'], '&&confirm=1&&token=' . $token . $extra) . "<br/>";
            }
            echo iv_link('取消，返回物品详情', 702, $r['id'], $extra) . "<br/>";
        } else {
            $token = isset($_GET['token']) ? (string)$_GET['token'] : '';
            if (!drop_confirm_consume($wjid, $token)) {
                echo "<font color=red>本次丢弃确认已失效，请返回物品详情重新操作。</font><br/>";
            } else {
                $n = $all ? iv_qty($r['qty']) : 1;
                if (ItemDb::consumeRow($wjid, $r['id'], $n, $all ? 'drop_all' : 'drop') !== false) {
                    echo "你丢弃了" . iv_name($r, false) . "x" . $n . "！<br/>";
                } else {
                    echo "丢弃失败！<br/>";
                }
            }
        }
    }
    echo "----------<br/>" . iv_link('返回列表', 701, 0, iv_context_extra()) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
    page_unlock();
}

<?php
// 存入(728) / 取出(729)：参考服式「单物品数量页」——输入数量或点“全部”，再回列表
// npc 参数：<实例ID>_<分类>[_page|_all|<数量>]；实例ID=-1 表示批量整类（分类=0 表示全部物品）
include_once("./Front/helpers.php");
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");
$p = explode('_', (string)$npcc);
$rowId = isset($p[0]) ? (int)$p[0] : 0;
$cat = isset($p[1]) ? (int)$p[1] : 0;
$mode = isset($p[2]) ? (string)$p[2] : '';
$deposit = ((int)$cmdd === 728);
$act = $deposit ? '存入' : '取出';
$listPage = $deposit ? 727 : 726;
$ivTopMsg = '';

$renderDetail = function ($r, $msg = '') use ($wjid, $a1, $cat, $deposit, $rowId, $act, $listPage) {
    list($bagCap, $whCap) = iv_bag_cap($wjid);
    $def = ItemDb::def((int)$r['item_id']);
    echo "[仓库]<br/>[我的物品]<br/>";
    if ($msg !== '') echo $msg;
    echo iv_name($r, false) . "<br/>";
    echo "道具类别:" . (isset($def['category_name']) ? $def['category_name'] : '') . "<br/>";
    if (!empty($def['desc'])) {
        foreach (explode("\n", (string)$def['desc']) as $line) echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . "<br/>";
    }
    echo "重量:" . (int)$r['weight'] . "<br/>";
    echo "你的仓库容量:" . ItemDb::weight($wjid, 'warehouse') . "/" . $whCap . "<br/>";
    echo "你的负重:" . ItemDb::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
    echo "请输入你要" . $act . "的数量(共" . iv_qty($r['qty']) . "):<br/>";
    $fid = cmd_link($deposit ? 728 : 729, $rowId . '_' . $cat . '_page');
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
    echo "<input name=\"num\" type=\"text\" maxlength=\"10\" value=\"1\"/><br/>";
    echo "<input name=\"submit\" type=\"submit\" value=\"" . $act . "\"/></form>";
    echo iv_link($act . '全部', $deposit ? 728 : 729, $rowId . '_' . $cat . '_all') . "<br/>";
    echo "----------<br/>";
    echo iv_link('返回列表', $listPage, $cat) . "<br/>";
    echo iv_link('返回仓库', 726, $cat) . "<br/>";
    echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
};

if (page_lock()) {
    list($bagCap, $whCap) = iv_bag_cap($wjid);

    // 批量：整类或全部（保留为兼容入口）
    if ($rowId === -1) {
        $fromLoc = $deposit ? 'bag' : 'warehouse';
        $toLoc   = $deposit ? 'warehouse' : 'bag';
        $rows = ItemDb::bagList($wjid, $cat, $fromLoc);
        $totalW = 0;
        foreach ($rows as $rr) $totalW += (int)$rr['qty'] * (int)$rr['weight'];
        if ($deposit && ItemDb::weight($wjid, 'warehouse') + $totalW > $whCap) {
            $ivTopMsg = "仓库容量不足，批量存入失败！<br/>";
        } elseif (!$deposit && ItemDb::weight($wjid, 'bag') + $totalW > $bagCap) {
            $ivTopMsg = "你的负重不足，批量取出失败！<br/>";
        } else {
            $kinds = 0; $total = 0;
            foreach ($rows as $rr) {
                if (ItemDb::moveRow($wjid, (int)$rr['id'], $toLoc, $deposit ? 'deposit' : 'withdraw', 'batch')) {
                    $kinds++; $total += (int)$rr['qty'];
                }
            }
            $ivTopMsg = ($deposit ? "批量存入" : "批量取出") . $kinds . "种，共" . $total . "件<br/>";
        }
        page_unlock();
    } elseif ($mode === 'page') {
        // 参考服式数量页：输入数量 / 全部
        $r = ItemDb::row($wjid, $rowId);
        if (!$r || $r['location'] !== ($deposit ? 'bag' : 'warehouse')) {
            $ivTopMsg = "物品不存在！<br/>";
            page_unlock();
        } else {
            $qty = iv_qty($r['qty']);
            if (isset($_POST['num'])) {
                $n = (int)$_POST['num'];
                $w = $n * (int)$r['weight'];
                if ($n < 1 || $n > $qty) {
                    $ivTopMsg = "请输入正确的数量（1-" . $qty . "）！<br/>";
                    $renderDetail($r, $ivTopMsg);
                    page_unlock();
                    return;
                } elseif ($deposit && ItemDb::weight($wjid, 'warehouse') + $w > $whCap) {
                    $ivTopMsg = "仓库容量不足！<br/>";
                    $renderDetail($r, $ivTopMsg);
                    page_unlock();
                    return;
                } elseif (!$deposit && ItemDb::weight($wjid, 'bag') + $w > $bagCap) {
                    $ivTopMsg = "你的负重不足！<br/>";
                    $renderDetail($r, $ivTopMsg);
                    page_unlock();
                    return;
                }
                if ($n >= $qty) {
                    $ok = ItemDb::moveRow($wjid, (int)$r['id'], $deposit ? 'warehouse' : 'bag', $deposit ? 'deposit' : 'withdraw');
                } else {
                    $ok = ItemDb::moveQty($wjid, (int)$r['id'], $n, $deposit ? 'warehouse' : 'bag', $deposit ? 'deposit' : 'withdraw');
                }
                $ivTopMsg = $ok ? ("你" . $act . iv_name($r, false) . "x" . $n . "<br/>") : "操作失败！<br/>";
                page_unlock();
            } else {
                $renderDetail($r, '');
                page_unlock();
                return;
            }
        }
    } else {
        // 兼容旧链接：不带 _page 时按 1 件或 _all 整堆执行
        $r = ItemDb::row($wjid, $rowId);
        $moveN = ($mode === 'all') ? ($r ? iv_qty($r['qty']) : 0) : ($mode === '' ? 1 : max(1, (int)$mode));
        if ($r && $moveN > iv_qty($r['qty'])) $moveN = iv_qty($r['qty']);
        $w = $r ? $moveN * (int)$r['weight'] : 0;
        if (!$r || $r['location'] !== ($deposit ? 'bag' : 'warehouse')) $ivTopMsg = "物品不存在！<br/>";
        elseif ($moveN < 1) $ivTopMsg = "数量不足！<br/>";
        elseif ($deposit && ItemDb::weight($wjid, 'warehouse') + $w > $whCap) $ivTopMsg = "仓库容量不足！<br/>";
        elseif (!$deposit && ItemDb::weight($wjid, 'bag') + $w > $bagCap) $ivTopMsg = "你的负重不足！<br/>";
        else {
            if ($moveN >= iv_qty($r['qty'])) {
                $ok = ItemDb::moveRow($wjid, (int)$r['id'], $deposit ? 'warehouse' : 'bag', $deposit ? 'deposit' : 'withdraw');
            } else {
                $ok = ItemDb::moveQty($wjid, (int)$r['id'], $moveN, $deposit ? 'warehouse' : 'bag', $deposit ? 'deposit' : 'withdraw');
            }
            $ivTopMsg = $ok ? ("你" . $act . iv_name($r, false) . "x" . $moveN . "<br/>") : "操作失败！<br/>";
        }
        page_unlock();
    }
}
$npcc = $cat;
include("./Page/xy" . $listPage . ".php");

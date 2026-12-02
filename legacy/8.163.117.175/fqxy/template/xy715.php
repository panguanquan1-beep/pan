<?php
// [打孔+1]：直接打孔，自动选用打孔器（打孔器→强化→高级→特级，每件装备每档最多2个，每个+1孔）
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
$out = '';
$rowId = (int)$npcc;
if (page_lock()) {
    $r = ItemDb::row($wjid, $rowId);
    $tools = ItemDb::punchItems();
    $tid = $r ? ItemDb::nextPunchTool($r['id']) : 0;
    if (!$r || (int)$r['category_id'] !== 1 || $r['location'] !== 'bag' || !$tid) $out = "物品不存在！<br/>";
    elseif (ItemDb::consume($wjid, $tid, 1, 'punch') === false) $out = "打孔需要" . iv_h($tools[$tid]['name']) . "！<br/>";
    else {
        $splitId = ItemDb::splitOne($wjid, $r['id']);
        if ($splitId > 0) {
            $rowId = $splitId;
            $r = ItemDb::row($wjid, $rowId);
        }
        ItemDb::addHoles($wjid, $r['id'], 1);
        ItemDb::addPunchUsed($r['id'], $tid);
        $out = "打孔成功！" . iv_h($r['name']) . "增加一个宝石孔位！<br/>(在背包查看装备详情将会自动获得最高的打孔数)<br/>失去" . iv_h($tools[$tid]['name']) . "x1<br/>";
    }
    page_unlock();
}
echo $out . iv_link('返回上一级', 702, $rowId) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";

<?php
// [活动]超级打孔（限免2）：每件装备限一次，临时+3孔（穿上后失效，背包查看恢复最高打孔数）
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
$out = '';
$rowId = (int)$npcc;
if (page_lock()) {
    $r = ItemDb::row($wjid, $rowId);
    if (!$r || (int)$r['category_id'] !== 1 || $r['location'] !== 'bag' || ItemDb::superPunchUsed($r['id'])) $out = "物品不存在！<br/>";
    else {
        $splitId = ItemDb::splitOne($wjid, $r['id']);
        if ($splitId > 0) {
            $rowId = $splitId;
            $r = ItemDb::row($wjid, $rowId);
        }
        ItemDb::addHoles($wjid, $r['id'], 3, true);
        ItemDb::addPunchUsed($r['id'], ItemDb::SUPER_PUNCH_TOOL);
        $out = "打孔成功！" . iv_h($r['name']) . "增加3个宝石孔位！<br/>(在背包查看装备详情将会自动获得最高的打孔数)<br/>";
    }
    page_unlock();
}
echo $out . iv_link('返回上一级', 702, $rowId) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";

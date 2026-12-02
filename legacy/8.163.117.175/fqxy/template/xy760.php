<?php
include_once("./core/page_bootstrap.php");
// 阵营（阐教/截教）：加入、阵营贡献值、阵营任务。参考：状态页 ID 后 {red:(截教)}、任务【阵营】、声望·阵营贡献值
include_once("./core/helpers.php");
include_once("./wp/item_view.php");
require_once(__DIR__ . "/../../lib/AchieveDb.php");
$__a = (string)$npcc;
echo "[阵营]<br/>";
if (strpos($__a, 'join_') === 0 && page_lock()) {
    $__n = AchieveDb::$CAMPS[(int)substr($__a, 5) % 2];
    echo AchieveDb::joinCamp($wjid, $__n) ? "你加入了【" . $__n . "】！<br/>" : "你已经有阵营了！<br/>";
    page_unlock();
}
$__c = AchieveDb::camp($wjid);
if ($__c === '') {
    echo "你还没有加入阵营，请选择：<br/>";
    foreach (AchieveDb::$CAMPS as $__i => $__n) echo iv_link('加入' . $__n, 760, 'join_' . $__i) . "<br/>";
    echo "（可在天宫接引殿接引仙子处退出阵营）<br/>";
} else {
    echo "所属阵营：<font color=\"red\">" . $__c . "</font><br/>";
    echo "阵营贡献值：" . (int)PlayerDb::get($wjid, 'camp_gx', '0') . "<br/>";
    echo iv_link('阵营任务', 750, 'weijie_6') . "<br/>";
    if (strpos($__a, 'ref_') === 0 && page_lock()) {
        $__r = AchieveDb::campRefineUp($wjid, (int)substr($__a, 4));
        echo ($__r === true ? "精炼成功！" : $__r . "！") . "<br/>";
        page_unlock();
    }
    echo "阵营精炼：" . AchieveDb::campRefineSquares($wjid) . "<br/>";
    foreach (AchieveDb::campRefine($wjid) as $__k => $__lv) {
        $__d = AchieveDb::$REFINE_SLOTS[$__k]; $__t = AchieveDb::$REFINE_TIERS[$__lv];
        echo $__k . "." . $__t[0] . "（" . $__d[1] . "+" . ($__lv * $__d[2]) . "）";
        $__c = AchieveDb::campRefineCost($__lv);
        echo $__c ? iv_link('精炼', 760, 'ref_' . $__k) . "(贡献" . $__c . ")" : "已满";
        echo "<br/>";
    }
}
echo "============<br/>" . iv_link('返回游戏', 2, 0) . "<br/>" . iv_link('返回场景', 1, 0) . "<br/>";

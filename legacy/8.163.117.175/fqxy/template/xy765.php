<?php
// 房间内已摆放家具点击详情：星级名称 + 累计属性。
include_once("./wp/item_view.php");
require_once(__DIR__ . "/../../lib/HouseFurniture.php");
require_once(__DIR__ . "/../../lib/HouseFurnitureCatalog.php");
require_once(__DIR__ . "/../../lib/HouseButler.php");
$code = isset($npcc) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string)$npcc) : '';
$hall = HouseFurniture::clickText($code);
$cat = HouseFurnitureCatalog::itemByCode($code);
if ($cat) {
    $lv = 1;
    $owned = HouseButler::ownedRow((int)$wjid, $cat['orig_id']);
    if ($owned) $lv = (int)$owned['furniture_level'];
    echo "<font color=red>" . HouseButler::e(HouseFurnitureCatalog::starName($cat['name'], $lv)) . "</font><br/>";
    if (HouseFurnitureCatalog::isScepter($cat)) {
        foreach (HouseFurnitureCatalog::scepterAttrDetailLines($lv) as $line) {
            echo "<font color=black>" . HouseButler::e($line) . "</font><br/>";
        }
    } else {
        echo "<font color=black>" . HouseButler::e(HouseButler::attrText($cat, $lv)) . "</font><br/>";
    }
} else {
    echo htmlspecialchars($hall, ENT_QUOTES, 'UTF-8') . "<br/>";
}
echo iv_link('返回游戏', 2, 0) . "<br/>";
echo iv_link('返回场景', 2, 0) . "<br/>";

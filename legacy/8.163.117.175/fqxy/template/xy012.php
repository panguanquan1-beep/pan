<?php
include_once("./wj/battle_return.php");
include_once("./core/page_bootstrap.php");
include_once("./wp/item_view.php");

$fu = \Hxxy\Module\Skill\SkillService::kai();
$wanJia = (int) $wjid;
$sel = (string) $npcc;
if (strpos($sel, 'def_') === 0) {
    $fu->sheMoRen($wanJia, (int) substr($sel, 4));
    $sel = (string) (int) substr($sel, 4);
}
$lie = $fu->lieBiao($wanJia);
$def = $fu->moRen($wanJia);
$anId = array();
foreach ($lie as $hang) {
    $anId[(int) $hang['id']] = $hang;
}
if (!isset($anId[$def])) {
    $def = 0;
    foreach ($anId as $id => $hang) {
        if ($id !== 15 && $id !== 3) {
            $def = $id;
            break;
        }
    }
}
$sel = (int) $sel;
if (!isset($anId[$sel])) {
    $sel = $def;
}
echo "[我的技能]<br/>";
if (!$anId) {
    echo "你还没有学会任何技能<br/>";
} else {
    $hang = $anId[$sel];
    $jnidd = $sel;
    $jnmz = $hang['name'];
    $jnms = '';
    ob_start();
    include("./wp/jnxx.php");
    ob_end_clean();
    echo iv_h($jnmz) . "<br/>";
    if ($jnms !== '') {
        echo iv_h($jnms) . "<br/>";
    }
    if (!empty($hang['sect'])) {
        echo "攻击类型:" . (!empty($hang['qun']) ? '群攻（同场全部目标，最多3只）' : '单体') . "<br/>";
        echo "兵器类型:" . iv_h((string) $hang['weapon']) . "<br/>";
    }
    if ((int) $hang['mp'] > 0) {
        echo "消耗魔力:" . (int) $hang['mp'] . "<br/>";
    } else {
        echo "消耗魔力:不消耗<br/>";
    }
    echo "伤害倍率:" . $hang['bei'] . "<br/>";
    if ($sel !== 3 && $sel !== 15) {
        echo "技能等级:" . (int) $hang['level'] . "<br/>";
        echo "技能熟练度:" . (int) $hang['proficiency'] . "<br/>";
    }
    echo iv_link('查看被动心法', 746, '12_0') . "<br/>=====================<br/>";
    echo ($sel === $def ? '默认技能' : iv_link('设为默认', 12, 'def_' . $sel)) . " " . iv_link('废除', 746, '12_' . $sel) . "<br/>";
    echo iv_link('自创新技能', 746, '12_0') . "<br/>----------<br/>";
    $i = 0;
    foreach ($anId as $id => $hang) {
        $i++;
        $t = ($id === 3 || $id === 15) ? $hang['name'] : $hang['name'] . '(' . (int) $hang['level'] . ')';
        if ($id === $def) {
            $t .= '(默认)';
        }
        echo $i . '.' . iv_link(iv_h($t), 12, $id) . "<br/>";
    }
}
echo "----------<br/>" . iv_link('我的状态', 11, 0) . "<br/>" . br_iv_link('0') . "<br/>";

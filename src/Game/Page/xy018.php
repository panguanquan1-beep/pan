<?php
/**
 * 遇怪页（cmd=18）：场景里点可攻击怪物先进入本页，再点「攻击XX」才进战斗（xy010）。
 * 布局严格按参考服 3674_ent.html / 3678_ent.html / 3723_ent.html / 3717_ent.html。
 */
include_once("./Front/helpers.php");
include_once("./Battle/group_battle.php");
include_once("./Item/player_view.php");
if (!class_exists('MapStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MapStore');
}
if (!class_exists('RefImg', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RefImg');
}

class_exists('WucaiTrial');
// 场景在试炼场时，点击任何守卫都归一到塔怪编号，避免旧链接/旧缓存带 9314、31120 等编号进来。
if (WucaiTrial::onTowerMap(isset($wjid) ? (int)$wjid : 0) && !WucaiTrial::isTowerNpc($npcc)) {
    $npcc = WucaiTrial::NPC_ID;
}
$npcc = (int)$npcc;
$row = NpcStore::combat($npcc);
$nname = '';
$ntake = '';
if ($row !== null) {
    $nname = isset($row['name']) ? $row['name'] : '';
    $ntake = isset($row['talk']) ? $row['talk'] : '';
}
if ($nname === '') {
    include("./Dialogue/npcxx.php");
}

$pos = explode(',', pv_pos($wjid) . ',');
$loc = MapStore::loc((int)$pos[0], (int)$pos[1]);
$sceneName = ($loc && isset($loc['name'])) ? $loc['name'] : '';
// 参考遇怪页不带「(危)」：沙滩(2,1)、潮水洞穴(2,1)、未知巢穴
$sceneName = preg_replace('/\(危\)/u', '', $sceneName);

$intro = gb_encounter_intro($npcc, $nname);
$speaker = gb_talk_speaker($npcc, $nname);
$imgName = gb_img_lookup($npcc, $nname);
$img = RefImg::npc($imgName);
if ($img === '' && $imgName !== $nname) {
    $img = RefImg::npc($nname);
}

// 武财神试炼场：遇怪页直接按当前层显示全名，清掉 monster_def 的旧「武财神」称呼/旧头像，
// 避免第一次点守卫看到旧「灵气固元心法」相关界面。
class_exists('WucaiTrial');
if (WucaiTrial::isTowerNpc($npcc)) {
    $__wcs = WucaiTrial::stats(WucaiTrial::currentFloor((int)$wjid));
    $nname = $__wcs['name'];
    $ntake = '';
    $intro = '一只' . $nname . '～';
    $speaker = $nname;
    $img = '';
}

$atkId = cmd_link(10, $npcc);
$backId = cmd_link(2, 0);

if ($sceneName !== '') {
    echo $sceneName . "<br/>\n";
}
echo $intro . "<br/>\n";
echo "<a href='xy.php?uid=$wjid&&cmd=$atkId&&sid=$a1'>攻击" . $nname . "</a><br/>\n";
if ($img !== '') {
    echo $img . "<br/>\n";
}
echo "<br/>\n";
if ($ntake !== '' && $ntake !== '（占位属性）') {
    echo $speaker . "：" . $ntake . "<br/>\n";
}
echo "=====================<br/>\n";
echo "<br/>\n";
echo "<a href='xy.php?uid=$wjid&&cmd=$backId&&sid=$a1' accesskey=\"0\">返回游戏</a><br/>\n";

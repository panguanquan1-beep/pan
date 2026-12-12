<?php
// NPC 对话页：参考服(西游踏凌霄)式任务对话——点 NPC 时若有可交/可接任务，直接显示任务对话页（代替 NPC 普通页）
class_exists('QuestDb');
if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
include_once(__DIR__ . "/../Item/item_view.php");
include_once(__DIR__ . "/../Item/player_view.php");
$__qHandled = false;
$__pos = explode(',', pv_pos($wjid) . ',');
// 旧地图在部分 NPC 上仍使用旧编号；按实际区域/地点映射到数据库 NPC ID。
// 只匹配这些明确的坐标组合，不影响其它地图和 NPC。
// dtx0 东海渔村已按参考服重建（042），NPC 链接直接带 npc_def.legacy_id，不再需要旧 xsc/dhyc 坐标别名；
// 旧别名按坐标硬映射，现在 (0,0) 是渔村广场等，会把别的 NPC 错认成村长，已删除。
$__npcAliases = array(
    '1,96,146' => 1423,    // 长安南城客栈：店小二
    '1,96,696' => 1446,    // 长安南城客栈：黑衣客商（任务刷出；勿用 1424，该 id 是房屋管理员）
    '1,96,5196' => 1447,   // 旧主线链接：醉道士
    '1,96,30324' => 1447,
    '1,98,5197' => 1448,   // 旧主线链接：睡房黑衣客人
    '1,98,30325' => 1448,
    '1,99,149' => 1036,    // 董记当铺：董朴升（与「董朴升（每日）」同一人，避免再放一个）
    '1,22,54' => 1449,     // 回春药店：杨中顺
    '1,88,697' => 1450,    // 仙泉：采集仙露
    '1,88,1601' => 1601,   // 仙泉：渌水罗衣（点击编号是 npc_def.id）
    '1,88,30401' => 1601,
    '1,88,1602' => 1602,   // 仙泉：泉中少女
    '1,88,30402' => 1602,
    '1,88,1603' => 1603,   // 仙泉：放下衣服走开
    '1,88,30403' => 1603,
    '1,88,1604' => 1604,   // 仙泉：一片狼藉。。
    '1,88,30404' => 1604,
    '1,88,30330' => 1455,  // 仙泉：清清（30330 与【赤尾】撞号，必须按地点分开）
    '1,88,1455' => 1455,
    '21,25,30330' => 1455, // 高家庄：清清（30330 与【赤尾】撞号）
    '21,25,1455' => 1455,
    '16,0,1605' => 1605,   // 城南荒野：跟醉道士学法术
    '16,0,30405' => 1605,
    '1,96,30326' => 1451,  // 南城客栈：一阵忙碌之后
    '1,96,30327' => 1452,  // 南城客栈：你突然想起…
    '16,0,30324' => 1447,  // 城南荒野：醉道士
    '16,0,5196' => 1447,
    '16,0,30328' => 1453,  // 城南荒野：练习仙法
    '1,98,30329' => 1454,  // 客栈睡房：大麻布口袋
    '1,98,30330' => 1455,  // 客栈睡房：清清
    '1,98,30331' => 1456,  // 客栈睡房：黑衣大汉（对话）
    '1,88,30332' => 1458,  // 仙泉：婆婆
    '1,88,30333' => 1459,  // 仙泉：将婆婆的尸体掩埋
    '1,88,30334' => 1460,  // 仙泉：师傅之墓
    '1,6,32' => 1461,      // 朱雀大街：疥顶小僧
    // 059 起主线事件 / 常驻对话别名
    '1,11,451' => 1468,  // 李捕头
    '1,45,463' => 1481,  // 太守
    '1,49,84' => 1486,  // 老板娘
    '1,51,91' => 1488,  // 小男孩
    '1,52,91' => 1488,  // 小男孩（北边歪柳巷，往城隍庙）
    '1,51,30360' => 1488,
    '1,52,30360' => 1488,
    '1,51,30330' => 1455,  // 清清
    '1,91,142' => 1522,  // 总镖头萧升
    '1,93,143' => 1525,  // 兵马俑
    '1,114,456' => 1537,  // 村长吴文（村口 cac114.php 常驻链接）
    '1,114,1537' => 1537,  // 村长吴文（npc_def.id）
    '1,116,163' => 1544,  // 渔夫李定
    '10,1,202' => 1553,  // 扫地道童
    '21,0,220' => 1577,  // 看门大爷老余头（传送）
    '21,8,221' => 1579,  // 酒鬼
    '21,8,222' => 1587,  // 小乞丐（街道常驻，legacy 222）
    '21,8,1587' => 1587,
    '21,8,30439' => 1587,  // 兼容旧 legacy
    // mainline-gaojia-chain：本服实际的高家庄西街道是 21,22、村口是 21,24（从城南荒野进入高家庄走到的就是这两格）
    '21,22,221' => 1579,  // 酒鬼
    '21,22,1579' => 1579,
    '21,22,222' => 1587,  // 小乞丐（常驻）
    '21,22,1587' => 1587,
    '21,22,30439' => 1587,
    '21,22,713' => 1578,  // 教训酒鬼
    '21,24,456' => 1537,  // 村口 村长吴文（常驻）
    '21,24,1537' => 1537,
    '21,24,30400' => 1536,  // 村口 霜儿（1265）
    '21,24,1536' => 1536,
    '21,24,1455' => 1455,  // 村口 清清（天法长老：吴文说完霜儿被抓走后点她）
    '21,24,30330' => 1455,  // 清清 legacy（30330 与【赤尾】撞号，必须按地点分开）
    '21,25,30402' => 1538,  // 农舍 昏迷的少女
    '21,25,1538' => 1538,
    '21,25,30403' => 1539,  // 农舍 村长吴文
    '21,25,1539' => 1539,
    '21,25,30404' => 1540,  // 农舍 霜儿
    '21,25,1540' => 1540,
    '21,25,30405' => 1541,  // 你和晓月离开后
    '21,25,1541' => 1541,
    '21,25,30406' => 1542,  // 农舍 萧晓月
    '21,25,1542' => 1542,
    '1,96,30393' => 1528,  // 黑衣头领
    '1,96,699' => 1529,  // 教训黑衣头领
    '1,0,30335' => 1462,  // 萧晓月
    '1,0,20' => 1006,     // 李白(国家传送) 寻找清清 1376
    '1,0,1006' => 1006,
    '1,7,30337' => 1464,  // 飞贼背影
    '1,8,30338' => 1465,  // 飞贼背影
    '1,9,30339' => 1466,  // 飞贼背影
    '1,11,30340' => 1467,  // 萧晓月
    '1,12,30342' => 1469,  // 点点蓝光
    '1,12,30343' => 1470,  // 游方僧人
    '1,12,30344' => 1471,  // 被打书生
    '1,12,30345' => 1472,  // 众酒客
    '1,12,702' => 1473,  // 教训众酒客
    '1,12,30346' => 1474,  // 算命仙
    '1,13,30347' => 1475,  // 点点蓝光
    '1,13,30348' => 1476,  // 相似的背影
    '1,13,30349' => 1477,  // 飞贼背影（旧坐标，保留兼容）
    '1,51,30349' => 1477,  // 飞贼背影 1395 歪柳巷
    '1,51,1477' => 1477,
    '1,14,30350' => 1478,  // 胆小的书生
    '1,17,30351' => 1479,  // 萧晓月
    '1,45,30352' => 1480,  // 萧晓月
    '1,48,30354' => 1482,  // 点点蓝光
    '1,49,30355' => 1483,  // 殷净年
    '1,49,30356' => 1484,  // 偷偷抹上磷粉
    '1,49,30357' => 1485,  // 舞娘
    '1,51,30359' => 1487,  // 点点蓝光
    '1,52,701' => 1489,  // 教训野蛮丫头
    '1,52,30361' => 1490,  // 萧晓月
    '1,52,30362' => 1491,  // 银花
    '1,52,30363' => 1492,  // 挨打的丫环（歪柳巷，不在城隍庙）
    '1,52,1492' => 1492,
    '1,52,30365' => 1494,  // 打人的野蛮丫头
    '1,52,1494' => 1494,
    '1,52,30366' => 1495,  // 萧晓月
    '1,52,1495' => 1495,
    '1,52,30368' => 1497,  // 小流氓
    '1,52,1497' => 1497,
    '1,52,700' => 1498,  // 教训小流氓
    '1,52,1498' => 1498,
    '1,53,30363' => 1492,  // 兼容旧坐标
    '1,53,30364' => 1493,  // 烧香许愿（城隍庙）
    '1,53,30365' => 1494,
    '1,53,30366' => 1495,
    '1,53,30367' => 1496,  // 远远传来一声尖叫（城隍庙）
    '1,53,30368' => 1497,
    '1,53,700' => 1498,
    '1,57,30369' => 1499,  // 点点蓝光
    '1,57,30370' => 1500,  // 舞娘
    '1,57,30371' => 1501,  // 绿衣女子
    '1,57,30372' => 1502,  // 飞花教教主
    '1,57,704' => 1503,  // 教训凌月
    '1,57,705' => 1504,  // 杀死绿衣女子
    '1,57,706' => 1505,  // 教训飞贼
    '1,57,30373' => 1506,  // 衙役
    '1,57,30374' => 1507,  // 跟衙役回衙门
    '1,57,30375' => 1508,  // 萧晓月
    '1,57,30376' => 1509,  // 飞贼
    '1,58,30377' => 1510,  // 飞贼背影（旧坐标 1,58 进不去，保留兼容）
    '1,13,30377' => 1510,  // 飞贼背影 1394 白虎大街西段
    '1,13,1510' => 1510,
    '1,59,30378' => 1511,  // 飞贼背影
    '1,61,30379' => 1512,  // 飞贼背影
    '1,16,30380' => 1513,  // 萧晓月（镖局门口）
    '1,16,1513' => 1513,
    '1,83,30380' => 1513,  // 兼容旧坐标（望南街）
    '1,85,30381' => 1514,  // 萧晓月
    '1,91,30382' => 1515,  // 殷净年
    '1,91,30383' => 1516,  // 擂台上
    '1,91,30384' => 1517,  // 萧晓月
    '1,91,30385' => 1518,  // 秋香
    '1,91,30386' => 1519,  // 算命仙
    '1,91,30387' => 1520,  // 上擂台比武
    '1,91,707' => 1521,  // 打败萧晓月
    '1,93,714' => 1523,  // 打倒守门兵俑
    '1,93,30389' => 1524,  // 萧晓月
    '1,96,30391' => 1526,  // 客栈古董商
    '1,96,30392' => 1527,  // 飞贼
    '1,96,706' => 1505,  // 教训飞贼
    '1,96,30394' => 1530,  // 一动不动的黑衣人
    '1,98,30395' => 1531,  // 呜呜～呜～
    '1,98,30396' => 1532,  // 外面传来…
    '1,102,30397' => 1533,  // 摊贩
    '1,102,30398' => 1534,  // 胆小的书生
    '1,111,30399' => 1535,  // 胆小的书生
    '1,114,30400' => 1536,  // 霜儿
    '1,115,30402' => 1538,  // 昏迷的少女
    '1,115,30403' => 1539,  // 村长吴文
    '1,115,30404' => 1540,  // 霜儿
    '1,115,30405' => 1541,  // 你和晓月离开后
    '1,115,30406' => 1542,  // 萧晓月
    '1,116,30407' => 1543,  // 钓鲤鱼～
    '1,129,30409' => 1545,  // 萧晓月
    '3,0,30410' => 1546,  // 萧晓月
    '3,0,712' => 1547,  // 杀死赤血龙王
    '3,0,30411' => 1548,  // 赤血龙王
    '3,0,711' => 1549,  // 杀死喽罗
    '3,0,30412' => 1550,  // 血池
    '10,1,30413' => 1551,  // 萧晓月
    '10,1,30414' => 1552,  // 晓风
    '10,9,30416' => 1554,  // 江少云
    '10,9,30417' => 1555,  // 恢复神志的众道士
    '10,9,30418' => 1556,  // 晓风
    '10,9,708' => 1557,  // 教训清风道长
    '10,9,30419' => 1558,  // 清风道长
    '10,9,30420' => 1559,  // 大胡子道长
    '10,14,210' => 1585,    // 方寸山下：猎户。点了才算「与猎户对话」
    '10,14,30440' => 1585,  // 任务刷出的猎户
    '11,11,30421' => 1560,  // 松树林(1，2)：雄鹿
    '11,9,30421' => 1560,  // 旧格子(3，2)，点了仍算雄鹿
    '11,4,30422' => 1561,  // 松树林(1，3)：鹿蹄印
    '11,10,30422' => 1561,  // 旧格子(2，2)
    '11,4,30423' => 1562,  // 松树林(1，3)：被夹住的雄鹿
    '11,10,30423' => 1562,  // 旧格子(2，2)
    '11,5,30424' => 1563,  // 松树林(2，3)：受惊的雄鹿
    '11,13,30424' => 1563,  // 旧格子(2，1)
    '11,10,30425' => 1564,  // 松树林(2，2)：受惊的雄鹿
    '11,14,30425' => 1564,  // 旧格子(3，1)
    '11,5,30426' => 1565,  // 松树林(2，3)：捕兽夹
    '11,15,30426' => 1565,  // 旧格子(4，1)，点了仍算捕兽夹
    '11,5,30441' => 1586,  // 松树林(2，3)：捡起银杏果
    '11,5,30270' => 1586,  // 旧点击号，点了仍算捡起银杏果
    '17,10,30427' => 1566,  // 蛇妖男
    '17,10,30428' => 1567,  // 晓慧
    '17,10,710' => 1568,  // 杀死蛇妖男
    '17,15,30429' => 1569,  // 狐妖女
    '17,15,30430' => 1570,  // 萧晓月
    '17,15,709' => 1571,  // 杀死狐妖女
    '19,0,30431' => 1572,  // 村长吴文
    '19,0,30432' => 1573,  // 项长老
    '19,0,703' => 1574,  // 被项长老攻击～
    '19,0,30433' => 1575,  // 霜儿
    '21,0,30434' => 1576,  // 被救少女们
    '21,8,713' => 1578,  // 教训酒鬼
    '1,49,30438' => 1581,  // 雾渊道长
    '1,49,30330' => 1455,  // 清清
    '1,52,30330' => 1455,  // 清清
    '1,53,30330' => 1455,  // 清清
    '1,91,30330' => 1455,  // 清清
    '1,93,30330' => 1455,  // 清清
    '1,96,30330' => 1455,  // 清清
    '1,114,30330' => 1455,  // 清清
    '1,115,30330' => 1455,  // 清清
    '3,0,30330' => 1455,  // 清清
    '10,1,30330' => 1455,  // 清清
);
// [返回XX] 链接带 npcplain=1：参考服点「返回村长（…）」显示 NPC 本身的页面（介绍/菜单），不再进任务对话
if (!empty($_GET['npcplain'])) $__pos = array(-1, -1);
$__aliasKey = (int)$__pos[0] . ',' . (int)$__pos[1] . ',' . (int)$npcc;
$__nid = !empty($_GET['npcplain']) ? 0 : (isset($__npcAliases[$__aliasKey]) ? (int)$__npcAliases[$__aliasKey] : QuestDb::npcAt($npcc, (int)$__pos[0], (int)$__pos[1]));
// 歪柳巷小男孩：地图上固定用点击号 91。任务库里的编号不一定是 1488，按名字找真正要对话的那个。
if (empty($_GET['npcplain']) && (int)$__pos[0] === 1 && ((int)$__pos[1] === 51 || (int)$__pos[1] === 52)
    && in_array((int)$npcc, array(91, 30360, 1488), true)) {
    class_exists('QuestHeiyi');
    if (class_exists('QuestHeiyi', false)) {
        $__boy = QuestHeiyi::wailiuBoyId();
        if ($__boy > 0) $__nid = $__boy;
    }
}
// 动态挂上的仙泉/荒野任务 NPC：就算库里暂时没有 npc_def 行，点击编号 1601-1605 本身就是任务里的 NPC id
if (!$__nid && empty($_GET['npcplain']) && (int)$npcc >= 1601 && (int)$npcc <= 1605) $__nid = (int)$npcc;
if (!$__nid && empty($_GET['npcplain']) && (int)$npcc >= 91910 && (int)$npcc <= 91982) $__nid = (int)$npcc;
// 方寸山（dtx 10）上的猎户就是 1265「和猎户说话」。旧点击号 210 / 30440 和格子对不上时也算这个人。
if (empty($_GET['npcplain']) && (int)$__pos[0] === 10) {
    $__hunterClick = in_array((int)$npcc, array(210, 30440, 1585), true);
    $__hunterName = (!$__hunterClick && $__nid) ? QuestDb::rows2name($__nid) : '';
    if ($__hunterClick || $__hunterName === '猎户') $__nid = 1585;
}
// 79 / 39 级转职：先试 Zhuanzhi79 再 Zhuanzhi39。云阳真人按阶段分派（zhuanzhi=0 走 39，已 39 未 79 走 79 菜单）。
// 79 师傅处必须点 NPC 页菜单【转职-门派称谓】才出对白（zz79=1），不在这里自动接任。
if ($__nid) {
    class_exists('Zhuanzhi79');
    class_exists('Zhuanzhi39');
    $__zz = null;
    class_exists('Zhuanzhi109');
    if (!empty($_GET['zz109'])) {
        $__zz = Zhuanzhi109::handleTalk($wjid, $npcc, $__nid);
    } elseif (!empty($_GET['zz79'])) {
        $__zz = Zhuanzhi79::handleTalk($wjid, $npcc, $__nid);
    } else {
        $__zz = Zhuanzhi79::handleNpc($wjid, $npcc, $__nid);
        if ($__zz === null) $__zz = Zhuanzhi39::handleNpc($wjid, $npcc, $__nid);
        if ($__zz === null) $__zz = Zhuanzhi109::handleNpc($wjid, $npcc, $__nid);
    }
    if ($__zz === '__ZZ79_GO__') {
        $__qHandled = true;
        $npcNoFooter = true;
        $__zz79Go = true;
    } elseif ($__zz !== null) { echo $__zz; $__qHandled = true; }
}
if ($__nid && !$__qHandled) {
    $__lv = QuestDb::level($wjid); $__me = pv_info($wjid); $__nm = $__me['玩家名字'];
    $__full = QuestDb::rows2name($__nid);
    $__h = function ($s) use ($__nm) { return str_replace('&lt;br/&gt;', '<br/>', iv_h(QuestDb::sub($s, $__nm))); };
$__foot = iv_link('返回' . iv_h($__full), 7, $npcc, '&&npcplain=1') . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
    $__area = function ($q) { return $q['area'] !== '' ? iv_h($q['area']) . "<br/>" : ''; };
    // 0442：80 级后第一次点李白，当场谈话并完成引导（优先于开天门入口 / 国家传送页）
    if (!$__qHandled && empty($_GET['ktm']) && empty($_GET['npcplain'])) {
        if (!class_exists('LibaiCampGuide', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('LibaiCampGuide');
}
        if (LibaiCampGuide::render($wjid, $npcc, $__nid, $__lv, $__nm)) {
            $__qHandled = true;
        }
    }
    // 同一个 NPC 还有下一句时用「继续」。说完、或下一句要找别人时才返回游戏。
    $__moreDialogue = function (int $skipId = 0) use ($wjid, $__lv, $__nid): bool {
        $pending = QuestDb::talkPending($wjid, $__nid);
        if (is_array($pending) && (int)$pending['id'] !== $skipId) return true;
        foreach (QuestDb::completableAt($wjid, $__nid) as $q) {
            if (!empty($q['done_level']) && $__lv < (int)$q['done_level']) continue;
            return true;
        }
        foreach (QuestDb::availableAt($wjid, $__lv, $__nid) as $q) {
            if ((int)$q['id'] === $skipId) continue;
            return true;
        }
        foreach (QuestDb::activeAt($wjid, $__nid) as $q) {
            if ((int)$q['id'] === $skipId) continue;
            $need = max(1, (int)($q['goal_qty'] ?? 1));
            if ((int)($q['progress'] ?? 0) >= $need) continue;
            return true;
        }
        return false;
    };
    // KAITIANMEN_QUEST_HOOK
    if (!class_exists('KaitianmenQuest', false)) {
        class_exists('KaitianmenQuest');
    }
    if (!$__qHandled && !empty($_GET['ktm']) && KaitianmenQuest::renderTalk($wjid, $npcc, $__nid, $__lv)) {
        $__qHandled = true;
    }
    $__ktmHold = (!$__qHandled && empty($_GET['ktm']) && KaitianmenQuest::plainNpc($wjid, $__nid, $__lv)) ? true : false;
    // 开天门：普通点李白不要自动进【关键】开天门（官方是 NPC 页上的 ❗ 入口）。
    // 但主线对话也挂在李白(1006)上时（1376 寻找清清「小仙卿～看你两眼无神」）必须直接出对白，
    // 否则会只剩国家传送菜单。有这类主线时放开 hold，开天门入口不受影响。
    if ($__ktmHold && $__nid) {
        $__ktmMain = false;
        if (method_exists('QuestDb', 'availableAt')) {
            foreach (QuestDb::availableAt($wjid, $__lv, $__nid) as $__qm) { $__ktmMain = true; break; }
        }
        if (!$__ktmMain && method_exists('QuestDb', 'completableAt')) {
            foreach (QuestDb::completableAt($wjid, $__nid) as $__qm) { $__ktmMain = true; break; }
        }
        if (!$__ktmMain && method_exists('QuestDb', 'activeAt')) {
            foreach (QuestDb::activeAt($wjid, $__nid) as $__qm) { $__ktmMain = true; break; }
        }
        if (!$__ktmMain && method_exists('QuestDb', 'active')) {
            foreach (QuestDb::active($wjid) as $__qm) {
                if ((int)$__qm['giver_npc'] === (int)$__nid
                    || (int)$__qm['turnin_npc'] === (int)$__nid
                    || ((isset($__qm['goal_type']) && $__qm['goal_type'] === 'talk') && (int)$__qm['goal_ref'] === (int)$__nid)) {
                    $__ktmMain = true;
                    break;
                }
            }
        }
        if ($__ktmMain) $__ktmHold = false;
    }

    // 127：高家庄村口霜儿 — 官方硬门槛，转职完成前不得进入 1265 后续
    if ((int)$__nid === 1536) {
        class_exists('Zhuanzhi39');
        $__zzdone = class_exists('Zhuanzhi39') ? (int)Zhuanzhi39::zhuanzhi($wjid) : 0;
        if ($__zzdone <= 0) {
            $__has1265 = false;
            if (method_exists('QuestDb', 'availableAt')) {
                foreach (QuestDb::availableAt($wjid, $__lv, $__nid) as $__qgate) {
                    if ((int)$__qgate['id'] === 1265) $__has1265 = true;
                }
            }
            if (!$__has1265 && method_exists('QuestDb', 'activeAt')) {
                foreach (QuestDb::activeAt($wjid, $__nid) as $__qgate) {
                    if ((int)$__qgate['id'] === 1265) $__has1265 = true;
                }
            }
            if ($__has1265) {
                echo "<font color=red>你必须要完成39级师门转职才能进行后续任务！</font><br/>";
                echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
                $__qHandled = true;
            }
        }
    }
    // mainline-level-gate：主线下一环在这个 NPC 处、只差等级（如 被打书生 / 患难之交 需 35 级）——官方提示后不推进
    if (!$__qHandled && method_exists('QuestDb', 'gatedAt') && !QuestDb::activeAt($wjid, $__nid) && !QuestDb::availableAt($wjid, $__lv, $__nid)) {
        $__gq = QuestDb::gatedAt($wjid, $__lv, $__nid);
        if ($__gq) {
            echo "<font color=red>系统：[主线]" . iv_h(QuestDb::gateHint($__gq[0])) . "</font><br/>";
            echo $__foot;
            $__qHandled = true;
        }
    }
    // 128：村口吴文是 1537（legacy 456，cac114.php 常驻）。
    // mainline-gaojia-chain：本服玩家实际走到的村口是 21,24（map_npc 常驻 1537），1,114 旧格也保留。
    // tianfa：凡是 giver/turnin/goal_ref 指向 1537 的主线对话都能在村口交，不再写死 1252/1253。
    // 没有这类任务时才出风味对白（「吴村长虽不是本地人……百姓遭殃！」）。
    if (!$__qHandled && (int)$__nid === 1537 && (((int)$__pos[0] === 1 && (int)$__pos[1] === 114) || ((int)$__pos[0] === 21 && (int)$__pos[1] === 24))) {
        $__wuQuest = false;
        if (method_exists('QuestDb', 'availableAt')) {
            foreach (QuestDb::availableAt($wjid, $__lv, $__nid) as $__qw) {
                $__wuQuest = true;
                break;
            }
        }
        if (!$__wuQuest && method_exists('QuestDb', 'completableAt')) {
            foreach (QuestDb::completableAt($wjid, $__nid) as $__qw) {
                $__wuQuest = true;
                break;
            }
        }
        if (!$__wuQuest && method_exists('QuestDb', 'activeAt')) {
            foreach (QuestDb::activeAt($wjid, $__nid) as $__qw) {
                $__wuQuest = true;
                break;
            }
        }
        // availableAt/activeAt 只看 giver；goal/turnin 是 1537、giver 不是时也要放行
        if (!$__wuQuest && method_exists('QuestDb', 'active')) {
            foreach (QuestDb::active($wjid) as $__qw) {
                if ((int)$__qw['giver_npc'] === (int)$__nid
                    || (int)$__qw['turnin_npc'] === (int)$__nid
                    || ((isset($__qw['goal_type']) && $__qw['goal_type'] === 'talk') && (int)$__qw['goal_ref'] === (int)$__nid)) {
                    $__wuQuest = true;
                    break;
                }
            }
        }
        if (!$__wuQuest) {
            echo "吴村长虽不是本地人，却深受村民爱戴。<br/>";
            echo "吴文：现在看似天下太平～其实妖魔，盗贼四起，百姓遭殃！<br/>";
            echo $__foot;
            $__qHandled = true;
        }
    }
    // 128：松树林(2，3) ？捡起银杏果（官方物品名 银杏果，不是任务必点【五彩神鹿】）
    if (!$__qHandled && ($__full === '？捡起银杏果' || (int)$__nid === 1586)) {
        class_exists('PlayerDb');
        if (PlayerDb::get($wjid, 'pick_yinxingguo', '') !== '1') {
            $__yxg = 0;
            $__dbx = ItemDb::conn();
            if ($__dbx) {
                $__st = $__dbx->query("SELECT id FROM item_def WHERE name='银杏果' LIMIT 1");
                if ($__st) {
                    $__row = $__st->fetch_row();
                    if ($__row) $__yxg = (int)$__row[0];
                    $__st->free();
                }
            }
            if ($__yxg <= 0) $__yxg = 9438;
            if (\Hxxy\Player\BagService::kai()->legacyGive($wjid, $__yxg, 1, 'quest', 'pick_yinxingguo') !== false) {
                PlayerDb::set($wjid, 'pick_yinxingguo', '1');
                echo "你从树上摘下一枚银杏果～<br/>得到银杏果x1<br/>";
            }
        }
        echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
        $__qHandled = true;
    }
    // 1) talk 目标 NPC 的专属对话（如 小海龟欢欢）；多段对白未到最后一页时不推进度、不发奖
    if (empty($__ktmHold) && ($__tq = QuestDb::talkPending($wjid, $__nid)) !== null) { // KAITIANMEN_HOLD_PENDING
        $__pv = QuestDb::talkPageView($__tq['talk_text'], $__tq['id'], 'talk');
        if (!$__pv['last']) {
            echo "东海渔村<br/>" . $__h($__pv['text']) . "<br/>";
            echo iv_link('继续', 7, $npcc, $__pv['extra']) . "<br/>";
            $__qHandled = true;
        } else {
            $__shuo = \Hxxy\Module\Quest\QuestService::kai()->shuo((int) $wjid, (int) $__tq['id']);
            $__t = array($__pv['text'] !== '' ? $__pv['text'] : $__tq['talk_text'], $__shuo->html);
            echo "东海渔村<br/>" . $__h($__t[0]) . "<br/>";
            echo $__t[1];
            echo $__moreDialogue() ? iv_link('继续', 7, $npcc) . "<br/>" : $__foot;
            $__qHandled = true;
        }
    }
    if (!$__qHandled && empty($__ktmHold)) { // KAITIANMEN_HOLD_ONTALK
        // yucun-chuanpiao：码头船夫(1393)——「前往长安城」已完成却没拿到船票的玩家，在这里补发 1007 的接取物品（船票/村长的信等），只发一次
        $__preLines = ((int)$__nid === 1393 && method_exists('QuestDb', 'repairSailTicket')) ? QuestDb::repairSailTicket($wjid) : array();
        $__preOut = function () use (&$__preLines) {
            foreach ($__preLines as $__pl) {
                if (is_string($__pl) && strpos($__pl, '<') !== false) echo $__pl;
                else echo iv_h($__pl) . '<br/>';
            }
            $__preLines = array();
        };
        if ((int)$__nid === 1585 && method_exists('QuestDb', 'onTalk')) {
            QuestDb::onTalk($wjid, 1585);
        }
        \Hxxy\Module\Quest\QuestService::kai()->biao((int) $wjid, (int) $__nid);
        $__qc = QuestDb::completableAt($wjid, $__nid);
        foreach ($__qc as $__k => $__q) if (!empty($__q['done_level']) && $__lv < (int)$__q['done_level']) unset($__qc[$__k]);
        $__qa = $__qc ? array() : QuestDb::availableAt($wjid, $__lv, $__nid);
        $__active = QuestDb::activeAt($wjid, $__nid);
        if ($__qc) {
            $__q = reset($__qc);
            // bwzq：已接（含「我的任务」自动接取）的对话环节没有 done_text 时，交任务页显示该环对白（descr），
            // 以前会走「无对白交接」分支，接着在本 NPC 找不到下一环，掉回普通页只显示「被打书生。」，要重进房间才看到众酒客。
            $__doneSrc = (isset($__q['done_text']) && $__q['done_text'] !== '') ? $__q['done_text'] : (($__q['goal_type'] === 'talk' && ((int)$__q['goal_ref'] <= 0 || (int)$__q['goal_ref'] === (int)$__q['giver_npc']) && trim((string)$__q['descr']) !== '') ? (string)$__q['descr'] : '');
            $__pvDone = QuestDb::talkPageView($__doneSrc, $__q['id'], 'done');
            if ($__doneSrc !== '' && !$__pvDone['last']) {
                echo $__area($__q); $__preOut(); echo $__h($__pvDone['text']) . "<br/>";
                echo iv_link('继续', 7, $npcc, $__pvDone['extra']) . "<br/>";
                $__qHandled = true;
            } else {
            $__jiao = \Hxxy\Module\Quest\QuestService::kai()->jiao((int) $wjid, (int) $__q['id']);
            $__r = ($__jiao->shouCi || $__jiao->ma === 'jiao' || $__jiao->ma === 'man' || $__jiao->ma === 'kou' || $__jiao->ma === 'mang') ? ($__jiao->html === '' ? array() : array($__jiao->html)) : false;
            $__tideTurnIn = \Hxxy\Module\Quest\YucunCrab::isTide($__q);
            $__sailTurnIn = (int)$__q['id'] === \Hxxy\Module\Menpai\Gate::SAIL_QUEST;
            if ($__r !== false && $__doneSrc === '' && !$__r && !$__tideTurnIn && !$__sailTurnIn) { // 无对白的交接环节：直接进入下一环
                $__qc = array(); $__qa = QuestDb::availableAt($wjid, $__lv, $__nid);
            } elseif ($__r !== false) {
                $__doneShow = $__pvDone['text'] !== '' ? $__pvDone['text'] : $__q['done_text'];
                // yucun-chuanpiao：自动接取的无目标环节（如 1007 前往长安城）没有交任务对白，交时显示任务说明（村长：这是给你的船票…）
                if ($__doneShow === '' && $__q['goal_type'] === 'none' && trim((string)$__q['descr']) !== '') {
                    $__pgN = QuestDb::talkPages($__q['descr']);
                    $__doneShow = $__pgN ? $__pgN[count($__pgN) - 1] : $__q['descr'];
                }
                if (($__tideTurnIn || $__sailTurnIn) && $__jiao->ok && $__doneShow === '') {
                    $__doneShow = '完成任务【' . $__q['name'] . '】';
                }
                echo $__area($__q); $__preOut(); echo ($__doneShow !== '' ? $__h($__doneShow) . "<br/>" : '');
                foreach ($__r as $__l) echo $__l;
                if ($__sailTurnIn && $__jiao->ok) {
                    echo iv_link('南城客栈（免费）', 20, 500) . "<br/>";
                }
                // 下一句还是这个 NPC 说的，就继续；换人时才提示去找谁。
                if ($__moreDialogue()) {
                    echo iv_link('继续', 7, $npcc) . "<br/>";
                } else {
                    // 大螃蟹的下一环是村长当场发完的「前往长安城」（没有目标，当场交掉）。
                    // 再下一环才换到船夫，所以要顺着跳过这些当场交掉的环节，提示去找船夫。
                    if ($__jiao->ok) {
                        $__cursor = $__q;
                        $__hintNpc = 0;
                        $__passedNone = ($__q['goal_type'] ?? '') === 'none';
                        for ($__i = 0; $__i < 6 && !empty($__cursor['next_id']); $__i++) {
                            $__next = QuestDb::def($__cursor['next_id']);
                            if (!is_array($__next)) {
                                break;
                            }
                            $__nextNpc = (int)($__next['giver_npc'] ?? 0);
                            if ($__nextNpc <= 0) {
                                $__nextNpc = (int)($__next['turnin_npc'] ?? 0);
                            }
                            if (($__next['goal_type'] ?? '') === 'none') {
                                $__passedNone = true;
                                $__cursor = $__next;
                                continue;
                            }
                            if ($__nextNpc > 0 && $__nextNpc !== (int)$__nid) {
                                $__hintNpc = $__nextNpc;
                            } else {
                                $__turn = (int)($__next['turnin_npc'] ?? 0);
                                if ($__turn > 0 && $__turn !== (int)$__nid) {
                                    $__hintNpc = $__turn;
                                }
                            }
                            break;
                        }
                        if ($__hintNpc > 0 && ($__tideTurnIn || $__passedNone || \Hxxy\Module\Quest\YucunCrab::isBoss($__q))) {
                            echo '下一步：去找' . iv_h(QuestDb::npcName($__hintNpc)) . "。<br/>";
                        }
                    }
                    echo $__foot;
                }
                $__qHandled = true;
            }
            }
        }
        // 别让这个 NPC 身上的其它进行中任务挡住大螃蟹的接取页。
        $__bossAvailable = false;
        if (!$__qHandled) {
            foreach ($__qa as $__candidate) {
                if (\Hxxy\Module\Quest\YucunCrab::isBoss($__candidate)) {
                    $__qa = array($__candidate);
                    $__bossAvailable = true;
                    break;
                }
            }
        }
        // 已接取但尚未完成的任务，在 NPC 页面显示进度；不再掉回“普通 NPC”对话。
        if (!$__qHandled && !$__bossAvailable) {
            $__active = QuestDb::activeAt($wjid, $__nid);
            if ($__active) {
                $__q = reset($__active);
                $__progress = QuestDb::progress($wjid, $__q);
                $__pagesD = QuestDb::talkPages($__q['descr']);
                echo $__area($__q) . $__h($__pagesD ? $__pagesD[count($__pagesD) - 1] : $__q['descr']) . "<br/>";
                // yucun-chuanpiao：在发布 NPC 处补发自动接取时没发的接取奖励（经验/物品），船夫处再列出补发的船票
                $__bu = \Hxxy\Module\Quest\QuestService::kai()->buFa((int) $wjid, (int) $__nid);
                if ($__bu !== '') $__preLines[] = $__bu;
                $__preOut();
                $__progress = QuestDb::progress($wjid, $__q);
                if ($__q['goal_type'] !== 'none' && $__q['goal_type'] !== 'skill') {
                    $__need = QuestDb::needQty($__q);
                    $__gn = QuestDb::goalName($__q);
                    if ($__gn !== '') echo iv_h($__gn) . "：" . $__progress . "/" . $__need . "<br/>";
                }
                echo "任务已接取，继续完成目标后再回来。<br/>";
                // 快速前往只提供付费传送，不会自动完成目标或推进任务进度。
                if ($__progress < QuestDb::needQty($__q) && ($__qt = QuestTravel::get($__q)) !== null) {
                    // 与接任务页同样的格式：快速进行任务 放在两条分隔线中间
                    echo "-----------------------------<br/>" . iv_link('快速进行任务(' . $__qt['fee'] . '两)', 313, 'q_' . (int)$__q['id']) . "<br/>-----------------------------<br/>";
                }
                echo $__foot;
                $__qHandled = true;
            }
        }
        if (!$__qHandled && $__qa) {
            $__q = reset($__qa);
            $__pvAcc = QuestDb::talkPageView($__q['descr'], $__q['id'], 'accept');
            if (trim((string)$__q['descr']) !== '' && !$__pvAcc['last']) {
                // 多段接任务对白：未到最后一页先不接取
                echo $__area($__q) . $__h($__pvAcc['text']) . "<br/>";
                echo iv_link('继续', 7, $npcc, $__pvAcc['extra']) . "<br/>";
                $__qHandled = true;
            } else {
            $__jie = \Hxxy\Module\Quest\QuestService::kai()->jie((int) $wjid, (int) $__q['id'], true);
            $__r = $__jie->ok ? ($__jie->html === '' ? array() : array($__jie->html)) : false;
            // 只有「没有任务说明、也没有奖励」的纯交接环节才直接跳到下一环；
            // 以前只看 done_text，1001 村长的担心、1004 打猎心得 这种有说明没奖励的任务会被吞掉、页面什么都不显示。
            $__bossAccept = \Hxxy\Module\Quest\YucunCrab::isBoss($__q);
            if ($__r !== false && trim((string)$__q['descr']) === '' && $__q['done_text'] === '' && !$__r && !$__bossAccept) { // 无对白的交接环节：直接进入下一环
                $__qc = array(); $__qa = QuestDb::availableAt($wjid, $__lv, $__nid);
            } elseif ($__r !== false) {
                $__talkDone = false;
                if ($__q['goal_type'] === 'talk' && QuestDb::talkTarget($__q) === (int)$__nid) {
                    \Hxxy\Module\Quest\QuestService::kai()->biao((int) $wjid, (int) $__nid);
                    $__c = \Hxxy\Module\Quest\QuestService::kai()->jiao((int) $wjid, (int) $__q['id']);
                    if ($__c->shouCi || $__c->ma === 'man' || $__c->ma === 'kou') { $__r[] = $__c->html; $__talkDone = $__c->shouCi || $__c->ma === 'jiao'; }
                }
                // 参考服：把桂花酒交给醉道士时自动失去，不需要先在背包里使用；有酒则接取后立刻进入对白。
                if ((int)$__q['id'] === 1021 && $__q['goal_type'] === 'item' && QuestDb::progress($wjid, $__q) >= QuestDb::needQty($__q)) {
                    $__c = \Hxxy\Module\Quest\QuestService::kai()->jiao((int) $wjid, (int) $__q['id']);
                    if ($__c->shouCi || $__c->ma === 'man' || $__c->ma === 'kou') { $__r[] = $__c->html; $__talkDone = $__c->shouCi; }
                }
                // 已在交任务 NPC 处、且物品已在包里：接取后立刻交（如回春药店交仙露）。
                if (!$__talkDone && $__q['goal_type'] === 'item' && QuestDb::turnInNpc($__q) === (int)$__nid
                    && QuestDb::progress($wjid, $__q) >= QuestDb::needQty($__q)) {
                    $__c = \Hxxy\Module\Quest\QuestService::kai()->jiao((int) $wjid, (int) $__q['id']);
                    if ($__c->shouCi || $__c->ma === 'man' || $__c->ma === 'kou') { $__r[] = $__c->html; $__talkDone = $__c->shouCi; }
                }
                $__accShow = $__pvAcc['text'] !== '' ? $__pvAcc['text'] : $__q['descr'];
                if ($__talkDone) {
                    $__pvDoneT = QuestDb::talkPageView(isset($__q['done_text']) ? $__q['done_text'] : '', $__q['id'], 'done');
                    if ($__pvDoneT['text'] !== '') $__accShow = $__pvDoneT['text'];
                    elseif (isset($__q['done_text']) && $__q['done_text'] !== '') $__accShow = $__q['done_text'];
                }
                echo $__area($__q); $__preOut(); echo $__h($__accShow) . "<br/>";
                foreach ($__r as $__l) echo $__l;
                if ($__talkDone && (int)$__q['id'] === \Hxxy\Module\Menpai\Gate::SAIL_QUEST) {
                    echo iv_link('南城客栈（免费）', 20, 500) . "<br/>";
                }
                if ($__bossAccept && $__accShow === '') {
                    echo "任务已接取，去未知巢穴挑战【大螃蟹】。<br/>";
                }
                if ($__moreDialogue((int)$__q['id'])) {
                    echo iv_link('继续', 7, $npcc) . "<br/>";
                } else {
                    // 进行中任务的「快速进行任务(N两)」放在两条分隔线中间（参考服有；目的地见 quest_def.quick_*）
                    // 参考服：只有带快速进行任务的页面才有这两条线（如 023/161/225），对话类任务（147）没有
                    $__qt = QuestTravel::get($__q);
                    echo ($__qt !== null ? "-----------------------------<br/>" . iv_link('快速进行任务(' . $__qt['fee'] . '两)', 313, 'q_' . (int)$__q['id']) . "<br/>-----------------------------<br/>" : '')
                        . $__foot;
                }
                $__qHandled = true;
            }
            }
        }
        if (!$__qHandled && $__preLines) $__preOut(); // yucun-chuanpiao：补发的船票等在船夫普通页上方列出
    }
}

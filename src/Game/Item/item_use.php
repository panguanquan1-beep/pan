<?php
/**
 * 使用一次物品（include 方式，共享模板变量作用域，腾云符菜单需要 $cmid 等）
 * 入参: $r(ItemDb::row) $wjid ; 出参: $itemUseOk(bool) 并已输出提示
 * 先校验 → 原子扣减 → 执行效果（失败则退回）
 */
$itemUseOk = false;
$itemPickPending = false;
// 背包「使用」是单独一次请求，不会先加载物品页函数。缺了 iv_player_level 会直接中断，页面只剩「使用失败！」。
if (!function_exists('iv_player_level')) {
    include_once __DIR__ . '/item_view.php';
}
if (!class_exists('TitleDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('TitleDb');
}
class_exists('QuestDb');
class_exists('PlayerDb');
if (!class_exists('CountrySystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CountrySystem');
}
class_exists('PetSystem');
if (!class_exists('PlayerBless', false)) {
    if (!class_exists('PlayerBless', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerBless');
}
}
PlayerBless::ensureItems();
if (!class_exists('SchoolBook', false)) {
    class_exists('SchoolBook');
}
if (class_exists('SchoolBook', false)) {
    SchoolBook::ensureItems();
}
class_exists('EmsyAbyss');
if (class_exists('EmsyAbyss', false) && method_exists('EmsyAbyss', 'ensureLingshiPacks')) {
    EmsyAbyss::ensureLingshiPacks();
}
$__d = ItemDb::def($r['item_id']);
if ($__d && class_exists('ItemUsePatch', false)) {
    $__fqSw = ItemUsePatch::coupleScrollAmount(isset($__d['name']) ? $__d['name'] : '');
    if ($__fqSw > 0) {
        $__d['effect_type'] = 'sw_bonus';
        $__d['effect_value'] = $__fqSw;
        $__d['usable'] = 1;
        $__d['consume_on_use'] = 1;
    }
}
if ($__d && PlayerBless::isBlessItemDef($__d) && (empty($__d['effect_type']) || $__d['effect_type'] === '')) {
    $__d['effect_type'] = 'player_bless';
    $__d['usable'] = 1;
    $__d['consume_on_use'] = 1;
}
if ($__d && class_exists('SchoolBook', false) && SchoolBook::specOf($__d)) {
    $__d['effect_type'] = 'school_book';
    $__d['usable'] = 1;
    $__d['consume_on_use'] = 1;
}
if ($__d && class_exists('ItemUsePatch', false)) {
    $__pill = ItemUsePatch::pillStats(isset($__d['name']) ? $__d['name'] : '');
    if ($__pill) {
        $__d['effect_type'] = 'stat_bonus';
        $__d['usable'] = 1;
        $__d['consume_on_use'] = 1;
        $__d['use_effect'] = json_encode($__pill);
    }
}
$__capName = ($__d && isset($__d['name'])) ? (string)$__d['name'] : '';
if ($__capName !== '' && (strpos($__capName, '天道飞升丹') !== false || strpos($__capName, '渡厄丹') !== false)) {
    $__d['effect_type'] = 'level_cap';
    $__d['usable'] = 1;
    $__d['consume_on_use'] = 1;
    $__d['effect_x'] = (strpos($__capName, '渡厄丹') !== false) ? 139 : 109;
}
$__eff = $__d['use_effect'] ? json_decode($__d['use_effect'], true) : array();
if (!is_array($__eff)) $__eff = array();
$__pickPool = !empty($__eff['pick']) ? iv_effect_ids($__eff['pick']) : array();
$__pickId = 0;
if ($__pickPool && isset($_GET['ipick'])) {
    $__cand = (int)$_GET['ipick'];
    if ($__cand > 0 && in_array($__cand, $__pickPool)) $__pickId = $__cand;
}
$__lv = iv_player_level($wjid);
if (!function_exists('iv_rand_amount')) {
    /** 数值或区间「a-b」→ 本次实际数值（字符串，支持超过 32 位的银两） */
    function iv_rand_amount($v)
    {
        $v = trim((string)$v);
        if (preg_match('/^(\d+)\s*-\s*(\d+)$/', $v, $m)) {
            $a = (float)$m[1]; $b = (float)$m[2];
            if ($a > $b) { $t = $a; $a = $b; $b = $t; }
            $x = $a + floor((mt_rand() / (mt_getrandmax() + 1.0)) * ($b - $a + 1));
            return sprintf('%.0f', $x);
        }
        return preg_replace('/\D/', '', $v);
    }
    /** 属性键 → 使用提示里的名称（元素属性区分攻/防） */
    function iv_attr_label($k)
    {
        $m = array('atk_ice' => '攻击元素冰', 'atk_fire' => '攻击元素火', 'atk_thunder' => '攻击元素雷',
            'def_ice' => '防御元素冰', 'def_fire' => '防御元素火', 'def_thunder' => '防御元素雷',
            'crit_rate' => '暴击几率%', 'dodge_rate' => '闪避几率%', 'hit_rate' => '命中几率%', 'crit_resist' => '抗暴击率%', 'crit_dmg' => '爆伤上限%');
        if (isset($m[$k])) return $m[$k];
        return isset(ItemDb::$ATTRS[$k]) ? ItemDb::$ATTRS[$k] : $k;
    }
    /** 永久属性：只认 ItemDb::$ATTRS 里的键，返回提示片段 */
    function iv_apply_stats($wjid, $stats)
    {
        $msg = array();
        if (!is_array($stats)) return $msg;
        foreach ($stats as $k => $v) {
            if (!isset(ItemDb::$ATTRS[$k]) || (int)$v == 0) continue;
            ItemDb::addBonus($wjid, $k, (int)$v);
            $msg[] = iv_attr_label($k) . ((int)$v > 0 ? '+' : '') . (int)$v;
        }
        return $msg;
    }
    /** 保命丹类：同一物品可继续叠加次数；其它不写「可叠加」的回血效果在用完前不能再用别的 */
    function iv_regen_conflict($wjid, $d)
    {
        $e = $d['use_effect'] ? json_decode($d['use_effect'], true) : array();
        if (is_array($e) && !empty($e['regen_stack'])) return '';
        foreach (ItemDb::regenList($wjid) as $id => $left) {
            if ((int)$id === (int)$d['id']) continue;
            $o = ItemDb::def($id);
            $oe = ($o && $o['use_effect']) ? json_decode($o['use_effect'], true) : array();
            if (is_array($oe) && !empty($oe['regen_stack'])) continue;
            return '你身上的' . ($o ? $o['name'] : '回血效果') . '还剩' . (int)$left . '次，用完后才能使用' . $d['name'] . '！';
        }
        return '';
    }
}
$__scepterDeny = '';
$__emzNow = 0;
if (isset($__d['effect_type']) && $__d['effect_type'] === 'reduce_emz') {
    include dirname(__DIR__) . '/State/zt_ini.php';
    $__emzNow = (int)$iniFile->getItem('玩家信息', '恶名值');
}
if (isset($__d['effect_type']) && $__d['effect_type'] === 'house_scepter') {
    if (!class_exists('HouseFurniture', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('HouseFurniture');
}
    $__scepterDeny = HouseFurniture::useScepterPrecheck($wjid);
}
if (!$__d['usable'] || $__d['effect_type'] === '') {
    echo "该物品不能直接使用！<br/>";
} elseif ($r['locked']) {
    echo "物品已上锁，请先解锁！<br/>";
} elseif ($__lv < (int)$__d['level_req']) {
    echo "等级不足，需要等级" . (int)$__d['level_req'] . "级！<br/>";
} elseif (($__limitMsg = ItemDb::useBlockReason($wjid, $__d, $__eff)) !== '') {
    echo iv_h($__limitMsg) . "<br/>"; // 总次数 / 每日次数 / 系列共用次数，均不消耗物品
} elseif ($__d['effect_type'] === 'battle_regen' && ($__rgOther = iv_regen_conflict($wjid, $__d)) !== '') {
    echo iv_h($__rgOther) . "<br/>";
} elseif ($__d['effect_type'] === 'title' && ($__te = TitleDb::checkUse($wjid, (int)$__d['effect_value'])) !== '') {
    echo iv_h($__te) . "<br/>"; // 单次称号重复使用：拒绝，不消耗物品
} elseif ($__d['effect_type'] === 'learn_skill' && QuestDb::hasSkill($wjid, (int)$__d['effect_x'])) {
    echo "你已经掌握了该技能，无需再学习！<br/>";
} elseif ($__d['effect_type'] === 'house_scepter' && $__scepterDeny !== '') {
    echo iv_h($__scepterDeny) . "<br/>";
} elseif ($__d['effect_type'] === 'bag_capacity' && (int)$__d['effect_x'] <= 0) {
    echo "该扩容物品的增加数值配置错误，暂时无法使用！<br/>";
} elseif ($__d['effect_type'] === 'guard_token' && ($__gtDeny = GuardToken::usePrecheck($wjid)) !== '') {
    echo iv_h($__gtDeny) . "<br/>";
} elseif ($__d['effect_type'] === 'guard_token_zhizhen' && ($__gtZDeny = GuardToken::zhizhenPrecheck($wjid)) !== '') {
    echo iv_h($__gtZDeny) . "<br/>";
} elseif ($__d['effect_type'] === 'pet_egg') {
    $__hatch = \Hxxy\Module\Pet\PetService::kai()->fuHua((int)$wjid, (int)$r['id'], (int)$__d['effect_x']);
    echo $__hatch->hua;
} elseif ($__d['effect_type'] === 'player_bless' && ($__blessDeny = PlayerBless::usePrecheck($wjid, $__d)) !== '') {
    echo iv_h($__blessDeny) . "<br/>";
} elseif ($__d['effect_type'] === 'reduce_emz' && $__emzNow <= 0) {
    echo "你没有罪恶值，无需使用！<br/>";
} elseif ($__d['effect_type'] === 'level_cap' && ($__capDeny = PlayerDb::levelCapPillDeny($wjid, (int)$__d['effect_x'])) !== '') {
    echo iv_h($__capDeny) . "<br/>";
} elseif ($__d['effect_type'] === 'school_book' && ($__sbDeny = SchoolBook::usePrecheck($wjid, $__d)) !== '') {
    echo iv_h($__sbDeny) . "<br/>";
} elseif ($__d['effect_type'] === 'gift' && $__pickPool && $__pickId <= 0) {
    echo "请选择要召唤的物品：<br/>";
    foreach ($__pickPool as $__pid) {
        $__pd = ItemDb::def($__pid);
        $__pn = $__pd ? $__pd['name'] : ('物品' . $__pid);
        echo iv_link(iv_h($__pn), 703, (int)$r['id'], iv_context_extra() . '&&ipick=' . (int)$__pid) . "<br/>";
    }
    $itemPickPending = true;
} elseif (ItemDb::consumeRow($wjid, $r['id'], 1, 'use:' . $__d['effect_type']) === false) {
    echo "你没有" . iv_h($__d['name']) . "！<br/>";
} else {
    switch ($__d['effect_type']) {
        case 'player_bless':
            $__blessMsg = PlayerBless::useItem($wjid, $__d);
            $__blessFail = ($__blessMsg === '' || $__blessMsg === '使用失败！' || $__blessMsg === '该物品无法使用！');
            if ($__blessFail) {
                \Hxxy\Player\BagService::kai()->legacyGive($wjid, (int)$__d['id'], 1, 'bless_refund');
                echo "使用失败，物品已退回！<br/>";
            } else {
                echo "失去" . iv_h($__d['name']) . "x1<br/>";
                echo iv_h($__blessMsg) . "<br/>";
                $itemUseOk = true;
            }
            break;
        case 'guard_token':
            // 〖站岗符〗：召唤一名金甲神；未与玩家组队、且未满4名时才能使用。
            $__gtErr = GuardToken::summon($wjid);
            if ($__gtErr === '') {
                $__gtPer = GuardToken::perShenPercents($wjid);
                $__gtN = GuardToken::count($wjid);
                $__gtTot = GuardToken::bonusPercents($wjid);
                echo "失去" . iv_h($__d['name']) . "x1<br/>";
                echo "召唤成功！金甲神已为你组队站岗（" . $__gtN . "/" . GuardToken::MAX_SHEN . "名）。<br/>";
                echo "每名金甲神：物攻/魔攻+" . GuardToken::fmtPct($__gtPer['atk']) . "%，防御+" . GuardToken::fmtPct($__gtPer['def']) . "%。<br/>";
                echo "当前累计：物攻/魔攻+" . GuardToken::fmtPct($__gtTot['atk']) . "%，防御+" . GuardToken::fmtPct($__gtTot['def']) . "%。<br/>";
                $itemUseOk = true;
            } else {
                echo iv_h($__gtErr) . "<br/>";
            }
            break;
        case 'guard_token_zhizhen':
            // 【至臻·站岗灵符】：一次性使用，使用后金甲神加成永久翻倍。
            $__gtZMsg = GuardToken::useZhizhen($wjid);
            if (strpos($__gtZMsg, '使用成功') === 0) {
                echo "失去" . iv_h($__d['name']) . "x1<br/>" . $__gtZMsg . "<br/>";
                $itemUseOk = true;
            } else {
                echo iv_h($__gtZMsg) . "<br/>";
            }
            break;
        case 'return_town':
            $__f = new iniFile('ache/' . $wjid . '/user.ini');
            $__fromX = (int)$__f->getItem('地图坐标', 'x');
            $__fromY = (int)$__f->getItem('地图坐标', 'y');
            // 张果老（npc 1005）能传送到的地点，快速回城统一回十字街头(1,0)；其它地点回本区域中心(dty=0)
            if (!class_exists('QuickReturn', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuickReturn');
}
            list($__toX, $__toY) = QuickReturn::target($__fromX, $__fromY, isset($wjid) ? $wjid : 0);
            $__f->updItem('地图坐标', array('x' => $__toX, 'y' => $__toY));
            echo "失去" . iv_h($__d['name']) . "x1<br/>";
            if ($__toX === 1 && $__toY === 0 && !($__fromX === 1 && $__fromY === 0)) {
                echo "你回到了十字街头！<br/>";
            } elseif ($__toX === 0 && $__toY === 0 && !($__fromX === 0 && $__fromY === 0)) {
                echo "你回到了渔村广场！<br/>";
            }
            $itemUseOk = true;
            break;
        case 'learn_skill':
            if (QuestDb::learnSkill($wjid, (int)$__d['effect_x'])) {
                echo "失去" . iv_h($__d['name']) . "x1<br/>" . iv_h($__d['use_message']) . "<br/>";
                $itemUseOk = true;
            } else {
                echo "学习技能失败！<br/>";
            }
            break;
        case 'heal':
            $__zf = new iniFile('ache/' . $wjid . '/zt.ini');
            $__addHp = (int)$__d['effect_x']; $__addMp = (int)$__d['effect_y'];
            if (!empty($__eff['hp_pct']) || !empty($__eff['mp_pct'])) {
                // 百分比回复：按状态页的 HP/MP 上限（ztt.ini 血/蓝）计算
                $__zt = new iniFile('ache/' . $wjid . '/ztt.ini');
                $__mxHp = (float)$__zt->getItem('玩家信息', '血'); $__mxMp = (float)$__zt->getItem('玩家信息', '蓝');
                if (($__mxHp <= 0 && !empty($__eff['hp_pct'])) || ($__mxMp <= 0 && !empty($__eff['mp_pct']))) {
                    echo "请先打开一次状态页，再使用" . iv_h($__d['name']) . "！<br/>";
                    break;
                }
                if (!empty($__eff['hp_pct'])) $__addHp += (int)floor($__mxHp * (int)$__eff['hp_pct'] / 100);
                if (!empty($__eff['mp_pct'])) $__addMp += (int)floor($__mxMp * (int)$__eff['mp_pct'] / 100);
            }
            $__zf->updItem('玩家信息', array('红' => (int)$__zf->getItem('玩家信息', '红') + $__addHp, '蓝' => (int)$__zf->getItem('玩家信息', '蓝') + $__addMp));
            iv_refresh_stats($wjid); // 重算状态时 HP/MP 会钳到上限
            $__hl = array();
            if ($__addHp > 0) $__hl[] = 'hp+' . $__addHp;
            if ($__addMp > 0) $__hl[] = 'mp+' . $__addMp;
            echo "使用了" . iv_h($__d['name']) . ($__hl ? '，恢复' . implode(' ', $__hl) : '') . "<br/>";
            $itemUseOk = true;
            break;
        case 'battle_regen':
            // 保命丹类：记录剩余回合次数，战斗回合结算时（Battle/battle_regen.php）回血并扣次数
            $__rgN = isset($__eff['regen_n']) ? (int)$__eff['regen_n'] : 0;
            $__rgHp = isset($__eff['regen_hp']) ? (int)$__eff['regen_hp'] : 0;
            if ($__rgN <= 0 || $__rgHp <= 0) {
                echo "该物品暂无使用效果！<br/>";
                break;
            }
            ItemDb::regenAdd($wjid, $__d['id'], $__rgN);
            echo "使用成功！战斗时每回合自动回复hp" . $__rgHp . "点，剩余" . (int)ItemDb::regenLeft($wjid, $__d['id']) . "次<br/>";
            $itemUseOk = true;
            break;
        case 'teleport_menu':
            echo "你祭出一道" . iv_h($__d['name']) . "，纵身踏在云彩之上<br/>失去" . iv_h($__d['name']) . "x1<br/>要移动到哪里呢<br/>";
            include(__DIR__ . "/teleport_menu.php");
            $itemUseOk = true;
            break;
        case 'bag_capacity':
            // X 参数为本次永久增加的背包负重上限；容量主数据写入 all_zt.bbrl。
            class_exists('PlayerDb');
            $__bagAdd = (int)$__d['effect_x'];
            if (PlayerDb::addBagCapacity($wjid, $__bagAdd)) {
                echo "使用了" . iv_h($__d['name']) . "，背包容量+" . $__bagAdd . "！<br/>";
                $itemUseOk = true;
            } else {
                echo "背包容量增加失败，请稍后重试！<br/>";
            }
            break;
        case 'item_hp':
            $__zf = new iniFile('ache/' . $wjid . '/zt.ini');
            $curHp = (int)$__zf->getItem('玩家信息', '红');
            $__zf->updItem('玩家信息', array('红' => $curHp + (int)$__d['effect_x']));
            ItemDb::addBonus($wjid, 'hp', (int)$__d['effect_x']);
            iv_refresh_stats($wjid);
            echo "使用了" . iv_h($__d['name']) . "，HP上限+" . (int)$__d['effect_x'] . "<br/>";
            $itemUseOk = true;
            break;
        case 'add_hp':
        case 'stat_bonus':
            $__msg = iv_apply_stats($wjid, $__eff);
            if (!$__msg) {
                echo "该物品暂无使用效果！<br/>";
                break;
            }
            iv_refresh_stats($wjid); // use_<id> 计数统一在下方成功后累加一次（原来这里也加，限用物品会被算两次）
            echo "使用成功！永久提升" . implode(' ', $__msg) . "<br/>";
            $itemUseOk = true;
            break;
        case 'gift':
            class_exists('QuestDb');
            class_exists('PlayerDb');
            $__lines = array('失去' . iv_h($__d['name']) . 'x1');
            if (!empty($__eff['stats'])) {
                $__sm = iv_apply_stats($wjid, $__eff['stats']);
                if ($__sm) { iv_refresh_stats($wjid); $__lines[] = '永久提升' . implode(' ', $__sm); }
            }
            if (!empty($__eff['silver'])) {
                $__sv = iv_rand_amount($__eff['silver']); // 支持「最少-最多」区间
                if ($__sv !== '' && $__sv !== '0') { PlayerDb::addSilver($wjid, $__sv); $__lines[] = '银两+' . $__sv; }
            }
            if (!empty($__eff['exp'])) {
                $__ex = iv_rand_amount($__eff['exp']);
                if (!empty($__eff['exp_free'])) {
                    // 详情未写「一次最多升1级」：经验全部计入，可连续升级
                    $__up = PlayerDb::addExp($wjid, $__ex, 0, false);
                    if ($__up === false) $__lines[] = '经验发放失败：角色数据库记录不存在或写入失败。';
                    else { $__lines[] = '经验+' . $__ex; if ($__up) $__lines[] = '升级了，你目前为' . $__up . '级！'; }
                } else {
                    // 默认（含详情写明「一次最多升1级」）：一次最多升 1 级
                    foreach (QuestDb::giveExp($wjid, $__ex) as $__l) $__lines[] = $__l;
                }
            }
            if (!empty($__eff['items'])) {
                // 数量支持随机区间「物品id:最少-最多」（如财气宝石箱随机10~20个），其余格式照旧
                $__items = preg_replace_callback('/(\d+):(\d+)-(\d+)/', function ($m) {
                    $a = (int)$m[2]; $b = (int)$m[3];
                    if ($a > $b) { $t = $a; $a = $b; $b = $t; }
                    return $m[1] . ':' . mt_rand($a, $b);
                }, (string)$__eff['items']);
                foreach (QuestDb::giveList($wjid, $__items, 'gift:' . $__d['id']) as $__l) $__lines[] = $__l;
            }
            // chance：按详情写明的概率额外获得，格式「物品id:数量:分子/分母」，多个用逗号
            if (!empty($__eff['chance'])) {
                foreach (explode(',', (string)$__eff['chance']) as $__cp) {
                    if (!preg_match('/^(\d+):(\d+):(\d+)\/(\d+)$/', trim($__cp), $__cm)) continue;
                    if ((int)$__cm[4] > 0 && mt_rand(1, (int)$__cm[4]) <= (int)$__cm[3]) {
                        foreach (QuestDb::giveList($wjid, (int)$__cm[1] . ':' . (int)$__cm[2], 'gift:' . $__d['id']) as $__l) $__lines[] = $__l;
                    }
                }
            }
            // pick：玩家自选 1 件（上一页已选定 $__pickId）；random：候选中随机 1 件
            if ($__pickId > 0) {
                foreach (QuestDb::giveList($wjid, $__pickId . ':1', 'gift:' . $__d['id']) as $__l) $__lines[] = $__l;
            } elseif (!empty($__eff['random'])) {
                $__pool = iv_effect_ids($__eff['random']);
                if ($__pool) {
                    $__pid = $__pool[mt_rand(0, count($__pool) - 1)];
                    foreach (QuestDb::giveList($wjid, $__pid . ':1', 'gift:' . $__d['id']) as $__l) $__lines[] = $__l;
                }
            }
// === 新增如意回馈逻辑 ===
if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}
// 1. 加如意积分
if (!empty($__eff['ruyi_points'])) {
    RuyiDb::addPoints($wjid, (int)$__eff['ruyi_points']);
    $__lines[] = '如意积分+' . (int)$__eff['ruyi_points'];
}
// 2. 加单日开箱额度
if (!empty($__eff['daily_amount'])) {
    RuyiDb::addDailyQuota($wjid, (int)$__eff['daily_amount']);
    // 为了不刷屏，额度增加就不在页面上弹红字提示了，静默写入数据库
}
// ========================
            // 参考服 新手礼包（1级）奖励行顺序：银两/饭团/清酒 → 失去礼包 → 10级礼包/宠物经验卷
            if ((int)$__d['id'] === 9430) {
                $__head = array();
                $__lose = '';
                $__tail = array();
                foreach ($__lines as $__l) {
                    if (strpos($__l, '失去') === 0) $__lose = $__l;
                    elseif (strpos($__l, '银两') === 0 || strpos($__l, '经验') === 0 || strpos($__l, '得到饭团') === 0 || strpos($__l, '得到清酒') === 0) $__head[] = $__l;
                    else $__tail[] = $__l;
                }
                $__lines = $__head;
                if ($__lose !== '') $__lines[] = $__lose;
                $__lines = array_merge($__lines, $__tail);
            }
            // 参考服 新手礼包（10级）：银两+12000 → 桂花酒x30 → 失去礼包 → 20级礼包/金创药/回城卷/宠物经验卷/休战符
            if ((int)$__d['id'] === 9431) {
                $__head = array();
                $__wine = array();
                $__lose = '';
                $__tail = array();
                foreach ($__lines as $__l) {
                    if (strpos($__l, '失去') === 0) $__lose = $__l;
                    elseif (strpos($__l, '银两') === 0 || strpos($__l, '经验') === 0) $__head[] = $__l;
                    elseif (strpos($__l, '得到桂花酒') === 0) $__wine[] = $__l;
                    else $__tail[] = $__l;
                }
                $__lines = $__head;
                $__lines = array_merge($__lines, $__wine);
                if ($__lose !== '') $__lines[] = $__lose;
                $__lines = array_merge($__lines, $__tail);
            }
            // 参考服 新手礼包（20级）：银两+28888 → 失去礼包 → 混元丹/剧场票/云南白药/30级礼包/宠物经验卷
            if ((int)$__d['id'] === 9435) {
                $__head = array();
                $__lose = '';
                $__tail = array();
                foreach ($__lines as $__l) {
                    if (strpos($__l, '失去') === 0) $__lose = $__l;
                    elseif (strpos($__l, '银两') === 0 || strpos($__l, '经验') === 0) $__head[] = $__l;
                    else $__tail[] = $__l;
                }
                $__lines = $__head;
                if ($__lose !== '') $__lines[] = $__lose;
                $__lines = array_merge($__lines, $__tail);
            }
            // 参考服 新手礼包（30级）：银两+88888 → 云南白药x80 → 灵丹x30 → 失去礼包 → 其余
            if ((int)$__d['id'] === 9436) {
                $__head = array();
                $__mid = array();
                $__lose = '';
                $__tail = array();
                foreach ($__lines as $__l) {
                    if (strpos($__l, '失去') === 0) $__lose = $__l;
                    elseif (strpos($__l, '银两') === 0 || strpos($__l, '经验') === 0) $__head[] = $__l;
                    elseif (strpos($__l, '得到云南白药') === 0 || strpos($__l, '得到灵丹') === 0) $__mid[] = $__l;
                    else $__tail[] = $__l;
                }
                $__lines = $__head;
                $__lines = array_merge($__lines, $__mid);
                if ($__lose !== '') $__lines[] = $__lose;
                $__lines = array_merge($__lines, $__tail);
            }
            // 参考服 新手礼包（50级）：猕猴桃干/苹果/易容丹/神秘蟠桃 → 失去礼包 → 宠物卷/65级礼包/蟠桃
            if ((int)$__d['id'] === 9437) {
                $__head = array();
                $__lose = '';
                $__tail = array();
                $__ordHead = array('得到猕猴桃干', '得到苹果', '得到【易容丹】', '得到【神秘蟠桃】');
                $__ordTail = array('得到【宠物经验卷】', '得到【宠物经验卷（大）】', '得到新手礼包（65级）', '得到【蟠桃】', '得到【三千年蟠桃】');
                foreach ($__lines as $__l) {
                    if (strpos($__l, '失去') === 0) $__lose = $__l;
                    elseif (strpos($__l, '银两') === 0 || strpos($__l, '经验') === 0) $__head[] = $__l;
                    else $__tail[] = $__l;
                }
                $__sortedHead = array();
                foreach ($__ordHead as $__pfx) {
                    foreach ($__tail as $__i => $__l) {
                        if (strpos($__l, $__pfx) === 0) {
                            $__sortedHead[] = $__l;
                            unset($__tail[$__i]);
                        }
                    }
                }
                $__sortedTail = array();
                foreach ($__ordTail as $__pfx) {
                    foreach ($__tail as $__i => $__l) {
                        if (strpos($__l, $__pfx) === 0) {
                            $__sortedTail[] = $__l;
                            unset($__tail[$__i]);
                        }
                    }
                }
                $__lines = $__head;
                $__lines = array_merge($__lines, $__sortedHead);
                if ($__lose !== '') $__lines[] = $__lose;
                $__lines = array_merge($__lines, $__sortedTail, array_values($__tail));
            }
            // 参考服 新手礼包（65级）：银两 → 77级礼包 → 失去礼包 → 其余（官方说明仍印需要等级50级）
            if ((int)$__d['id'] === 9445) {
                $__head = array();
                $__pack77 = array();
                $__lose = '';
                $__tail = array();
                $__ordTail = array('得到红苹果', '得到【宠物经验卷（大）】', '得到回城卷', '得到【五级防具强化玉】(防)', '得到【三千年蟠桃】', '得到【六千年蟠桃】', '得到【九千年蟠桃】');
                foreach ($__lines as $__l) {
                    if (strpos($__l, '失去') === 0) $__lose = $__l;
                    elseif (strpos($__l, '银两') === 0 || strpos($__l, '经验') === 0) $__head[] = $__l;
                    elseif (strpos($__l, '得到新手礼包（77级）') === 0) $__pack77[] = $__l;
                    else $__tail[] = $__l;
                }
                $__sortedTail = array();
                foreach ($__ordTail as $__pfx) {
                    foreach ($__tail as $__i => $__l) {
                        if (strpos($__l, $__pfx) === 0) {
                            $__sortedTail[] = $__l;
                            unset($__tail[$__i]);
                        }
                    }
                }
                $__lines = $__head;
                $__lines = array_merge($__lines, $__pack77);
                if ($__lose !== '') $__lines[] = $__lose;
                $__lines = array_merge($__lines, $__sortedTail, array_values($__tail));
            }
            echo implode('<br/>', array_map('iv_h', $__lines)) . '<br/>';
            $itemUseOk = true;
            break;
        case 'level_cap':
            class_exists('PlayerDb');
            $__kai = PlayerDb::raiseLevelCap($wjid, (int)$__d['effect_x']);
            if ($__kai) {
                echo "失去" . iv_h($__d['name']) . "x1<br/>";
                echo "等级上限已解开到" . (int)$__d['effect_x'] . "级！<br/>";
                if (is_int($__kai)) {
                    echo "恭喜你！升级了（目前等级：" . $__kai . "级）<br/>";
                }
                $itemUseOk = true;
            } else {
                echo "使用失败！<br/>";
            }
            break;
        case 'house_scepter':
            if (!class_exists('HouseFurniture', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('HouseFurniture');
}
            if (HouseFurniture::useScepterPlace($wjid)) {
                echo "失去" . iv_h($__d['name']) . "x1<br/>【帝王权杖】已放置在主人房。<br/>";
                $itemUseOk = true;
            } else {
                echo "使用失败！<br/>";
            }
            break;
        case 'sw_bonus': // 084：夫妻声望卷类（effect_value 为单个使用增加的夫妻声望）
            $__swAdd = (int)$__d['effect_value'];
            if ($__swAdd <= 0) {
                echo "该物品暂无使用效果！<br/>";
                break;
            }
            if (!class_exists('CouplePrestige', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CouplePrestige');
}
            if (CouplePrestige::add($wjid, $__swAdd)) {
                echo "失去" . iv_h($__d['name']) . "x1<br/>获得" . $__swAdd . "夫妻声望！！<br/>";
                $itemUseOk = true;
            } else {
                echo "发放夫妻声望失败，请稍后再试！<br/>";
            }
            break;
        case 'ruyi_privilege':
            class_exists('FuliActive');
            $__ryDays = (int)$__d['effect_x'];
            if ($__ryDays < 1) $__ryDays = 28;
            FuliActive::grantRuyi($wjid, $__ryDays);
            echo "使用成功！获得" . $__ryDays . "天如意特权祝福。<br/>";
            echo "祝福剩余：" . FuliActive::ruyiLeftText($wjid) . "<br/>";
            $itemUseOk = true;
            break;
        case 'hunyuan_bless':
            class_exists('HunyuanBless');
            $__hyMin = HunyuanBless::apply($wjid, 1);
            if ($__hyMin <= 0) {
                echo "使用失败，请稍后再试！<br/>";
                break;
            }
            echo HunyuanBless::useMessage($__hyMin, 1) . "<br/>";
            $itemUseOk = true;
            break;
        case 'reduce_emz':
            include dirname(__DIR__) . '/State/zt_ini.php';
            $__emz = (int)$iniFile->getItem('玩家信息', '恶名值');
            if ($__emz <= 0) {
                echo "你没有罪恶值，无需使用！<br/>";
                break;
            }
            $__emz = $__emz - 1;
            if ($__emz < 0) {
                $__emz = 0;
            }
            $iniFile->updItem('玩家信息', array('恶名值' => $__emz));
            echo "失去" . iv_h($__d['name']) . "x1<br/>罪恶值-1（当前罪恶点：" . $__emz . "）<br/>";
            $itemUseOk = true;
            break;
        case 'title': // 称号物品：获得/升级称号，加成由 TitleDb::effect 计入状态与战力
            $__td = TitleDb::def((int)$__d['effect_value']);
            if ($__td) {
                $__tl = TitleDb::grant($wjid, $__td['id']);
                iv_refresh_stats($wjid);
                echo "使用成功！获得称号" . TitleDb::html($__td, $__tl) . "<br/>" . TitleDb::$ATTR_NAME[$__td['attr']] . "+" . (int)$__td['per_use'] . "<br/>";
                $itemUseOk = true;
            }
            break;
        case 'country_resource_pack':
            $__packLines = CountrySystem::openResourcePack($wjid);
            if (!$__packLines) {
                echo "打开〖城镇资源礼包〗，本次没有获得材料。<br/>";
            } else {
                echo "打开〖城镇资源礼包〗，获得：" . implode("、", $__packLines) . "<br/>";
            }
            $itemUseOk = true;
            break;
        case 'pet_egg':
            echo "孵化没有完成，蛋会退回。<br/>";
            break;
        case 'school_book':
            $__sbMsg = SchoolBook::apply($wjid, $__d);
            if ($__sbMsg === '') {
                echo "学习失败，请稍后再试！<br/>";
                break;
            }
            foreach (explode("\n", $__sbMsg) as $__sbLine) {
                echo iv_h($__sbLine) . "<br/>";
            }
            if (function_exists('iv_refresh_stats')) iv_refresh_stats($wjid);
            $itemUseOk = true;
            break;
        case 'ywdt_bless':
            class_exists('FubenAlign');
            FubenAlign::grantYwdtBless($wjid);
            echo "你已经获得进入【斗法演武图】的祝福加持，效果保留一天<br/>";
            echo "失去" . iv_h($__d['name']) . "x1<br/>";
            $itemUseOk = true;
            break;
        default:
            echo "该物品暂无使用效果！<br/>";
    }
    if ($itemUseOk) {
    // 总使用次数（max_use）；永久属性类无论是否限用都记一次（与旧版一致，但只记一次）
    if (!empty($__d['max_use']) || $__d['effect_type'] === 'stat_bonus' || $__d['effect_type'] === 'add_hp') {
        ItemDb::addBonus($wjid, 'use_' . (int)$__d['id'], 1);
    }
    // 系列道具共用次数（use_effect.grp）
    if (!empty($__eff['grp'])) {
        ItemDb::addGroupUse($wjid, (string)$__eff['grp']);
    }
    // 每日次数（daily_max）
    if (!empty($__d['daily_max']) && (int)$__d['daily_max'] > 0) {
        ItemDb::addDailyUse($wjid, $__d['id']);
    }
}
if (!$itemUseOk) \Hxxy\Player\BagService::kai()->legacyGive($wjid, $__d['id'], 1, 'use_refund');
}

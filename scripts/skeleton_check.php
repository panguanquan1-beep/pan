<?php

declare(strict_types=1);

/**
 * 不连数据库，核对骨架里已经定下来的规则。
 * 用法：php scripts/skeleton_check.php
 */

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Auth\AccountService;
use Hxxy\Auth\AuthService;
use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use Hxxy\Player\PlayerItem;
use Hxxy\Player\ShopConfig;
use Hxxy\Module\Combat\BattlePage;
use Hxxy\Config\AppConfig;
use Hxxy\Http\Clock;
use Hxxy\Http\LinkBook;
use Hxxy\Http\PageRouter;
use Hxxy\Infrastructure\Legacy\LegacySource;

Hxxy\Bootstrap::init();

$failed = 0;

function expect(bool $ok, string $name): void
{
    global $failed;
    if ($ok) {
        echo "通过  {$name}\n";
        return;
    }
    $failed++;
    echo "失败  {$name}\n";
}

$root = AppConfig::legacyRoot();
$fqxy = AppConfig::fqxyRoot();
$play = AppConfig::playRoot();
DbIniStore::setRoot($root);

$gameKey = DbIniStore::pathKey($play . '/ache/10000001/user.ini');
$loginKey = DbIniStore::pathKey($root . '/ache/10000001/user.ini');
expect($gameKey === 'fqxy/ache/10000001/user.ini', '游戏会话路径键 fqxy/ache');
expect($loginKey === 'ache/10000001/user.ini', '登录凭证路径键 ache');
expect($gameKey !== $loginKey, '两套 user.ini 不是同一条记录');

expect(PageRouter::resolve(319)['action'] === 'house_off', '319 仍是停用的旧房屋页');
expect(PageRouter::resolve(607)['action'] === 'activity_off', '天降秘宝页已关闭');
expect(!is_file($play . '/Page/xy607.php'), '天降秘宝模板已删除');
expect(!is_file($play . '/Page/_archive/xy607.php'), '关闭的活动页不再留档');
expect(!is_file($root . '/lib/Dongtian.php'), '洞天旧类已删除');
expect(!is_file($root . '/lib/FeatQuest.php'), '多目标任务旧类已删除');
$__dong = file_get_contents(dirname(__DIR__) . '/src/Module/Dongtian/DongtianStore.php');
expect(is_string($__dong) && !str_contains($__dong, 'legacyRoot') && !str_contains($__dong, '/lib/'), '洞天仓库不再引用旧库');
$__zai = file_get_contents(dirname(__DIR__) . '/src/autoload.php');
expect(is_string($__zai) && str_contains($__zai, "\$class === 'Dongtian'") && str_contains($__zai, "\$class === 'FeatQuest'"), '自动加载不再去旧库找这两个类');
foreach ([
    'InnSleep.php' => '客栈睡觉旧类已删除',
    'NpcFunc.php' => 'NPC 功能旧类已删除',
    'NpcBuy.php' => 'NPC 购买旧类已删除',
    'PlayerInit.php' => '进游戏补档旧类已删除',
    'MenpaiGate.php' => '门派门槛旧类已删除',
    'HouseButler.php' => '房屋管家旧类已删除',
    'HouseFurnitureCatalog.php' => '家具表旧类已删除',
] as $__wen => $__hua) {
    expect(!is_file($root . '/lib/' . $__wen), $__hua);
}
foreach ([
    'src/Module/Npc/InnRest.php',
    'src/Module/Npc/NpcDesk.php',
    'src/Module/Npc/NpcShop.php',
    'src/Auth/PlayerBootstrap.php',
    'src/Module/Menpai/Gate.php',
    'src/Module/House/HouseKeeper.php',
    'src/Module/House/FurnitureBook.php',
] as $__wen) {
    $__nei = file_get_contents(dirname(__DIR__) . '/' . $__wen);
    expect(is_string($__nei) && !str_contains($__nei, 'legacyRoot') && !str_contains($__nei, '/lib/'), $__wen . ' 不再引用旧库');
}
expect(is_file(dirname(__DIR__) . '/src/Module/House/furniture_items.php'), '家具表在 src');
expect(is_string($__zai) && str_contains($__zai, "\$class === 'HouseButler'") && str_contains($__zai, "\$class === 'HouseFurnitureCatalog'"), '自动加载不再去旧库找管家和家具表');
$__wu = file_get_contents(dirname(__DIR__) . '/src/Legacy/ItemDb.php');
expect(is_string($__wu) && str_contains($__wu, 'function conn') && str_contains($__wu, 'function def') && !str_contains($__wu, 'function give') && !str_contains($__wu, 'legacyRoot('), '物品类只保留查库，发放不再在这里');
$__yin = file_get_contents(dirname(__DIR__) . '/src/Legacy/CurrencyDb.php');
expect(is_string($__yin) && !str_contains($__yin, 'class CurrencyDb'), '银两旧类已不再定义');
expect(method_exists(\Hxxy\Player\BagService::class, 'legacyGive') && method_exists(\Hxxy\Player\BagService::class, 'legacyAdjust'), '发放和银两走背包服务');
$__jing = file_get_contents(dirname(__DIR__) . '/src/Legacy/PlayerDb.php');
expect(is_string($__jing) && str_contains($__jing, 'faJingYanXian'), '经验转到新背包');
expect(!is_file($root . '/lib/ItemDb.php'), '网站目录不再留物品空文件');
expect(is_string($__zai) && str_contains($__zai, '/Legacy/'), '自动加载先找代理');
$__yeGen = dirname(__DIR__) . '/src/Game/Page/';
expect(PageRouter::resolve(2105)['template'] === $__yeGen . 'xy787.php', '2101–2122 转到 xy787');
expect(PageRouter::resolve(1)['template'] === $__yeGen . 'xy001.php', '页号 1 仍是 xy001');
expect(str_ends_with((string) PageRouter::resolve(32000)['template'], 'src/Module/Faction/pages/hall.php'), '32000 直接打开国家页');
expect(PageRouter::resolve(0)['action'] === 'missing', '页号 0 拦截');
expect(PageRouter::resolve(10000)['action'] === 'missing', '页号 10000 拦截');
expect(PageRouter::resolve(334)['action'] === 'missing', '旧的非法刷新拦截页已移除');
expect(!class_exists('CurrencyDb') && class_exists('ItemDb') && method_exists('ItemDb', 'conn') && !method_exists('ItemDb', 'give'), '银两旧类不再加载，物品类只查库');
expect(BattlePage::deathReturn(0) === [0, 0], '渔村死亡回渔村广场');
expect(BattlePage::deathReturn(1) === [1, 0], '其他地图死亡回长安十字街头');
expect(BattlePage::formatExpLine('<font color=black>获得：16经验</font><br>') === '经验+16<br/>', '胜利页经验行');
expect(BattlePage::formatExpLine('恭喜你！升级了<br>') === '恭喜你！升级了<br>', '升级句子保持原样');
expect(BattlePage::Round->value === 348, '出手页号仍是 348');
expect(BattlePage::Victory->value === 350, '胜利页号仍是 350');
expect(BattlePage::Death->value === 349, '死亡页号仍是 349');
expect(BattlePage::Scene->value === 2, '逃跑仍回场景页');

require_once $play . '/Battle/combat/DamageCalculator.php';
require_once $play . '/Battle/pk_official.php';
require_once $play . '/Battle/group_battle.php';
expect(combat_official_skill(3) === null && combat_official_skill(4)['name'] === '排山', '捕捉不是攻击技能，排山仍为 4 号');
expect(battle_pve_action_line('玩家', '螃蟹', '普攻', 1) === '玩家一拳揍向了螃蟹', '打怪出招显示普攻');
expect(str_contains(battle_pve_action_line('玩家', '螃蟹', '排山', 4), '【排山】'), '打怪出招显示实际技能');
$hpAfterHit = combat_settle_hp(17, 100, 200, []);
expect(combat_hp_removed(17, $hpAfterHit['new_hp_s']) === 17.0, '致命一击只显示实际失去的生命');
$mobs = [1 => ['hp' => '0'], 2 => ['hp' => '100'], 3 => ['hp' => '38000000000']];
expect(gb_hp_line($mobs, [1 => 17, 2 => 10], 5, true, 2) === 'HP:100,38000000000', '群战只列出还活着的怪的当前血');
expect(gb_hp_line($mobs, [1 => 17, 2 => 10], 5, false, 2) === 'HP:100,38000000000', '非出手页同样只列存活怪的当前血');

$oldCapture = static function (bool $pk) use ($play): array {
    $wjid = 10000; $a1 = 'test'; $cmid = 0; $jn = 1; $jnfor = 1;
    $jnid = 3; $jnfl = 1; $jnnamex = '排山倒海'; $yymid = $pk ? 522 : 10;
    $npcc = 90008; $ckid = 10001;
    $GLOBALS['__huiHeLing'] = 'test-round';
    ob_start();
    include $play . '/Battle/jnxx.php';
    $html = ob_get_clean();
    unset($GLOBALS['__huiHeLing']);
    return [$html, $clj[0], $npc[0]];
};
[$captureHtml, $capturePage, $captureTarget] = $oldCapture(false);
expect(str_contains($captureHtml, '捕捉') && str_contains($captureHtml, 'hlt=test-round')
    && $capturePage === 249 && $captureTarget === 90008, '旧捕捉快捷发送到原宠物捕获页并带上回合令牌');
[$capturePkHtml, $capturePkPage, $capturePkTarget] = $oldCapture(true);
expect(str_contains($capturePkHtml, '捕捉') && $capturePkPage === 807 && $capturePkTarget === 10001, '对玩家的捕捉仍进入无效提示页');
$itemShortcut = static function () use ($play): string {
    $wjid = 10000; $a1 = 'test'; $cmid = 0; $jn = 1;
    $jnid = 3; $jnfl = 2; $jnnamex = '测试药品';
    ob_start();
    include $play . '/Battle/jnxx1.php';
    return ob_get_clean();
};
expect(str_contains($itemShortcut(), '测试药品'), '相同编号的药品快捷仍显示药品名');

expect(Clock::isMaintenanceWindow(23, 50, 10000002), '23:50 维护');
expect(!Clock::isMaintenanceWindow(23, 49, 10000002), '23:49 不维护');
expect(!Clock::isMaintenanceWindow(0, 10, 10000002), '零点不维护');
expect(!Clock::isMaintenanceWindow(23, 55, IdService::START_PLAYER_ID), '起始角色号不受维护窗限制');
expect(Clock::reuseSid(1200) && !Clock::reuseSid(1201), '进区复用 sid 的窗口是 1200');
expect(Clock::sessionAlive(1799) && !Clock::sessionAlive(1800), '游戏内发呆 1800 秒下线');

expect(AccountService::hash('abc') === md5('abcALL_PS'), '密码仍是 md5(明文+ALL_PS)');
expect(AccountService::validate('ab', '123456', true)['ok'] === false, '注册账号短于 3 位拒绝');
expect(AccountService::validate('abc', '12345', true)['ok'] === false, '注册密码短于 6 位拒绝');
expect(AccountService::validate('abc_01', '123456', true)['ok'] === true, '合法注册名通过');
$hash = AuthService::jm('abc12345');
expect(AuthService::yz('abc12345', $hash), '新密码能用 password_verify 对上');
expect(!AuthService::yz('wrong-pass', $hash), '错误密码对不上');
expect(!str_starts_with($hash, md5('abc12345')), '新密码不再是 md5');
expect(AuthService::jy('ab', '12345678', true) === '账号只能为3-30位字母、数字或下划线', '新注册拒绝过短账号');
expect(AuthService::jy('abc', '12345', true) !== null, '新注册密码短于 6 位拒绝');
expect(AuthService::jy('abc', '123456', true) === null, '新注册 6 位密码通过');
expect(AuthService::jy('abc_01', '12345678', true) === null, '新注册格式通过');
expect(IdService::nextUid(0) === IdService::START_UID, '空表时账号从起始号起');
expect(IdService::nextUid(IdService::START_UID) === IdService::START_UID + 1, '下一个账号由 IdService 给出');
expect(IdService::playerId(IdService::START_UID) === IdService::START_PLAYER_ID, '角色号与账号一一对应');
expect(IdService::uidFromPlayerId(IdService::START_PLAYER_ID) === IdService::START_UID, '角色号能换回账号');
expect(IdService::isValidPlayerId(IdService::START_PLAYER_ID), '起始角色号合法');
class_exists('PlayerStore');
$__wuQian = PlayerStore::match($play . '/ache/' . IdService::START_PLAYER_ID . '/zt.ini');
expect(is_array($__wuQian) && (int) $__wuQian[0] === IdService::START_PLAYER_ID && $__wuQian[1] === 'zt', '五位数角色号的状态记在玩家库');
expect(PlayerStore::match($play . '/ache/9999/zt.ini') === null, '不足五位的号码不记成角色状态');
expect(!IdService::isValidPlayerId(IdService::START_PLAYER_ID - 1), '比起始号小的不是角色');
$wu = PlayerItem::fromRow([
    'id' => 7,
    'player_id' => 10000,
    'item_id' => 3,
    'name' => '蟹钳',
    'color' => 'red',
    'qty' => '2',
    'location' => 'listing',
    'enhance_lv' => 3,
]);
expect($wu->onSale(), '挂牌中的物品标记为在售');
expect($wu->label() === '+3<font color="red">蟹钳</font>', '背包名字带强化和颜色');
expect($wu->qtyText() === '2', '数量按原数字显示');
$beiBaoYe = (string) file_get_contents(dirname(__DIR__) . '/src/Player/pages/bag_list.php');
expect(!str_contains($beiBaoYe, 'mysql_query'), '背包页不再写 mysql_query');
expect(!str_contains($beiBaoYe, '10000000'), '背包页不再判断一千万');
expect(BagService::huiYichu('99', '2', '100') === true, '超过堆叠上限算溢出');
expect(BagService::huiYichu('99', '1', '100') === false, '刚好到上限不算溢出');
expect(BagService::gou('10', '11') === false, '银两不够不能扣');
expect(BagService::gou('11', '10') === true, '银两够可以扣');
expect(BagService::xianciWen(3, 3, 0, 0, 0, 0, 0, 0, '') === '该物品已达使用上限3次！', '总次数挡下');
expect(BagService::xianciWen(0, 0, 2, 2, 0, 0, 0, 0, '') === '该物品今日已达使用上限2次！', '每日次数挡下');
expect(BagService::xianciWen(0, 0, 0, 0, 5, 5, 0, 0, '丹') === '〖丹〗系列道具已达累计使用上限5次！', '系列总次数挡下');
expect(BagService::xianciWen(0, 0, 0, 0, 0, 0, 1, 1, '丹') === '〖丹〗系列道具今日已达使用上限1次！', '系列每日次数挡下');
expect(BagService::xianciWen(0, 0, 0, 0, 0, 0, 0, 0, '') === '', '没到上限可以用');
foreach (['xy702.php', 'xy703.php', 'xy704.php', 'xy705.php'] as $yeMing) {
    $lu = dirname(__DIR__) . '/src/Game/Page/' . $yeMing;
    if ($yeMing === 'xy702.php' && !is_file($lu)) {
        expect(str_ends_with((string) PageRouter::resolve(702)['template'], 'bag_detail.php'), '物品详情页已改道');
        continue;
    }
    $wen = (string) file_get_contents($lu);
    expect(!str_contains($wen, 'mysql_query'), $yeMing . ' 不再写 mysql_query');
    expect(!str_contains($wen, '10000000'), $yeMing . ' 不再判断一千万');
}
$mai = ShopConfig::fen('2_10078_5');
expect($mai !== null && $mai['mai'] === false && $mai['shop'] === '2' && $mai['arg'] === 10078 && $mai['qty'] === 5, '买入参数拆成商店、物品、数量');
$nMai = ShopConfig::fen('n1128');
expect($nMai !== null && $nMai['kind'] === 'func' && $nMai['id'] === 1128 && $nMai['shop'] === 'n1128', 'n 开头是这个 NPC 自己的货架');
$chu = ShopConfig::fen('mai_n1128_9_0');
expect($chu !== null && $chu['mai'] === true && $chu['shop'] === 'n1128' && $chu['arg'] === 9 && $chu['qty'] === 0, '卖出参数带 mai_，数量 0 留给表单');
expect(ShopConfig::fen('0') === null && ShopConfig::fen('mai_') === null && ShopConfig::fen('') === null, '空的商店参数不认');
expect(ShopConfig::qian('100000.00') === '100000', '价钱去掉小数尾，不当成多出来的零');
expect(method_exists(BagService::class, 'maiRu') && method_exists(BagService::class, 'maiChu') && method_exists(BagService::class, 'huiGou'), '商店买入、卖出、回购都在 BagService');
foreach (['xy736.php', 'xy737.php', 'xy738.php', 'xy739.php'] as $yeMing) {
    $wen = file_get_contents(dirname(__DIR__) . '/src/Game/Page/' . $yeMing);
    expect(!str_contains($wen, 'mysql_query'), $yeMing . ' 不再写 mysql_query');
    expect(!str_contains($wen, '10000000'), $yeMing . ' 不再判断一千万');
    expect(!str_contains($wen, 'CurrencyDb'), $yeMing . ' 不再调用 CurrencyDb');
    expect(!str_contains($wen, 'ItemDb'), $yeMing . ' 不再调用 ItemDb');
    expect(!str_contains($wen, 'buy_price'), $yeMing . ' 不再读 buy_price');
    expect(!str_contains($wen, 'iv_silver'), $yeMing . ' 不再用旧的银两读写');
}
expect(is_file(dirname(__DIR__) . '/src/Module/Combat/BattleService.php'), '普通怪结算有 BattleService');
expect(method_exists(\Hxxy\Module\Combat\BattleService::class, 'jieSuan') && method_exists(\Hxxy\Module\Combat\BattleService::class, 'faLing'), '战斗令牌和单事务结算都在 BattleService');
$shengLi = file_get_contents(dirname(__DIR__) . '/src/Module/Combat/VictoryPage.php');
expect(is_string($shengLi) && !str_contains($shengLi, 'DropRoll::roll') && !str_contains($shengLi, 'ItemDb::give') && !str_contains($shengLi, 'ini_pzz023.php'), '胜利页不再各自发放经验和掉落');
expect(str_contains($shengLi, 'jieSuan'), '胜利页走一次性结算');
$chuShou = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy348.php');
expect(is_string($chuShou) && str_contains($chuShou, 'RoundPage::render'), '出手页仍负责这一回合');
$siWang = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy349.php');
expect(is_string($siWang) && str_contains($siWang, 'DeathPage::render'), '死亡页仍是满血送回');
$yuGuai = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy010.php');
expect(is_string($yuGuai) && str_contains($yuGuai, 'faLing'), '新的一场战斗才发令牌');
expect(is_file(dirname(__DIR__) . '/src/Module/Quest/QuestService.php'), '任务结算有 QuestService');
expect(method_exists(\Hxxy\Module\Quest\QuestService::class, 'jiao') && method_exists(\Hxxy\Module\Quest\QuestService::class, 'jiShaNei'), '交任务和杀怪进度都在 QuestService');
$jiaoYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy750.php');
expect(is_string($jiaoYe) && !str_contains($jiaoYe, 'QuestDb::complete') && str_contains($jiaoYe, 'QuestBoard'), '任务列表的接和交走任务板');
$jieYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy007_quest.php');
expect(is_string($jieYe) && !str_contains($jieYe, 'QuestDb::complete') && !str_contains($jieYe, 'QuestDb::acceptRef') && str_contains($jieYe, 'QuestService'), 'NPC 对话的接取和交任务走 QuestService');
$shengLiRen = file_get_contents(dirname(__DIR__) . '/src/Module/Combat/VictoryPage.php');
expect(is_string($shengLiRen) && !str_contains($shengLiRen, 'QuestDb::onKill'), '杀怪进度不在胜利页里另记一笔');
expect(is_file(dirname(__DIR__) . '/src/Module/Equip/EquipmentService.php'), '穿脱装备有 EquipmentService');
expect(method_exists(\Hxxy\Module\Equip\EquipmentService::class, 'ruKou') && method_exists(\Hxxy\Module\Equip\EquipmentService::class, 'xie'), '穿上和卸下都在 EquipmentService');
$zhuangBei = new \Hxxy\Module\Equip\EquipJieguo(true, '', '你装备了布衣', 709);
expect($zhuangBei->chengYong(1)->next === 701 && $zhuangBei->chengYong(1)->category === 1, '背包穿戴后留在原分类');
expect($zhuangBei->chengYong(0, true)->next === 709, '装备栏选装备后仍返回装备栏');
$chuanDai = file_get_contents(dirname(__DIR__) . '/src/Module/Equip/EquipmentService.php');
expect(is_string($chuanDai) && str_contains($chuanDai, 'faDaoJu') && str_contains($chuanDai, 'cheHuiWu') && str_contains($chuanDai, 'ztt.ini'), '宝石回包和清属性缓存都在穿脱事务里');
expect(is_string($chuanDai) && !str_contains($chuanDai, 'UPDATE player_char') && !str_contains($chuanDai, 'INSERT INTO player_char'), '穿脱不写角色属性');
$beiBaoDong = file_get_contents(dirname(__DIR__) . '/src/Player/BagDongzuo.php');
expect(is_string($beiBaoDong) && str_contains($beiBaoDong, 'EquipmentService') && !str_contains($beiBaoDong, 'unsocket'), '背包使用穿装备不再在事务外拆宝石');
$yongYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy703.php');
expect(is_string($yongYe) && str_contains($yongYe, 'EquipmentService'), '背包使用页的穿装备走 EquipmentService');
$xieYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy710.php');
expect(is_string($xieYe) && str_contains($xieYe, 'EquipmentService') && !str_contains($xieYe, 'ItemDb'), '卸下页不再走 ItemDb');
expect(is_file(dirname(__DIR__) . '/src/Module/Skill/SkillService.php'), '技能有 SkillService');
expect(method_exists(\Hxxy\Module\Skill\SkillService::class, 'xue') && method_exists(\Hxxy\Module\Skill\SkillService::class, 'kouLan') && method_exists(\Hxxy\Module\Skill\SkillService::class, 'beiLv'), '学会、扣蓝、倍率都在 SkillService');
$jiNeng = file_get_contents(dirname(__DIR__) . '/src/Module/Skill/SkillService.php');
expect(is_string($jiNeng) && !str_contains($jiNeng, '10000000') && !str_contains($jiNeng, 'ItemDb') && !str_contains($jiNeng, 'PlayerDb'), '技能服务不卡旧角色号，也不走旧库');
$kou = (new ReflectionClass(\Hxxy\Module\Skill\SkillService::class))->newInstanceWithoutConstructor();
expect($kou->kouLan(10, 2) === 8 && $kou->kouLan(1, 2) === null && $kou->kouLan(0, 0) === 0, '蓝够才扣，不够不扣');
$pu = $kou->beiLv(1, 5, false);
$hui = $kou->beiLv(2, 2, false);
$she = $kou->beiLv(101, 1, false);
expect(is_array($pu) && $pu['mp'] === 0 && $pu['shxs'] === 1.0 && $pu['basic'] === true, '普攻不耗蓝，倍率是 1');
expect(is_array($hui) && $hui['mp'] === 2 && abs($hui['shxs'] - 1.3) < 0.001 && abs($hui['jnsh'] - 1.1) < 0.001, '挥砍按固定蓝和等级倍率');
expect(is_array($she) && $she['mp'] === 8 && abs($she['shxs'] - 1.35) < 0.001 && $she['jnsh'] === 1.0, '师门倍率含等级，打怪不算 PK 加成');
$jiNengYe = (string) PageRouter::resolve(12)['template'];
$jiNengYeXin = file_get_contents(dirname(__DIR__) . '/src/Module/Skill/SkillListPage.php');
expect(str_ends_with($jiNengYe, 'skill_list.php') && is_file($jiNengYe) && is_string($jiNengYeXin) && str_contains($jiNengYeXin, 'SkillService'), '技能列表走 SkillService，页号直接打开新页');
expect($kou->shuoMing(1) === '对单个目标造成普通伤害' && $kou->shuoMing(3) === '战斗中使用可将对手收为宠物（对玩家无效）', '技能说明仍是原来的句子');
foreach ([
    'src/Player/views/bag_list.php',
    'src/Player/views/bag_detail.php',
    'src/Module/Skill/views/skill_list.php',
] as $shiTu) {
    $wen = file_get_contents(dirname(__DIR__) . '/' . $shiTu);
    expect(is_string($wen) && !str_contains($wen, 'mysql_query') && !str_contains($wen, 'ItemDb') && !str_contains($wen, 'BagService') && !str_contains($wen, 'SkillService'), $shiTu . ' 只负责画，不查库');
}
expect(str_ends_with((string) PageRouter::resolve(701)['template'], 'pages/bag_list.php'), '背包列表页号直接打开新页');
expect(str_ends_with((string) PageRouter::resolve(702)['template'], 'pages/bag_detail.php'), '物品详情页号直接打开新页');
expect(method_exists(\Hxxy\Module\Equip\EquipmentService::class, 'zhuangLan'), '装备栏有只读数组');
expect(str_ends_with((string) PageRouter::resolve(709)['template'], 'pages/equip_bar.php'), '装备栏页号直接打开新页');
expect(method_exists(\Hxxy\Module\Attribute\StatusPage::class, 'getStatusViewData'), '状态页数据集中在 getStatusViewData');
expect(\Hxxy\Module\Attribute\StatusPage::chengHaoPai('甲[超级大富豪]乙') === '[超级大富豪]甲乙', '超级大富豪称号排在最前');
expect(str_ends_with((string) PageRouter::resolve(11)['template'], 'pages/status.php'), '状态页号直接打开新页');
foreach ([
    'src/Module/Equip/views/equip_bar.php',
    'src/Module/Attribute/views/status.php',
] as $shiTu) {
    $wen = file_get_contents(dirname(__DIR__) . '/' . $shiTu);
    expect(is_string($wen) && !str_contains($wen, 'mysql_query') && !str_contains($wen, 'ItemDb') && !str_contains($wen, 'PlayerDb') && !str_contains($wen, 'RuyiDb'), $shiTu . ' 只负责画，不查库');
}
expect(is_string($yuGuai) && str_contains($yuGuai, 'faHuiHe'), '战斗页发出回合令牌');
$kuaiJie = file_get_contents(dirname(__DIR__) . '/src/Game/Battle/jnxx.php');
expect(is_string($kuaiJie) && str_contains($kuaiJie, 'hlt'), '打怪技能链接带回合令牌');
$huiHe = file_get_contents(dirname(__DIR__) . '/src/Module/Combat/RoundPage.php');
expect(is_string($huiHe) && str_contains($huiHe, 'kaiMen'), '出手页先消耗回合令牌');
$kouLanYe = file_get_contents(dirname(__DIR__) . '/src/Game/Battle/sh05.php');
expect(is_string($kouLanYe) && str_contains($kouLanYe, '__skillYiKou'), '已经扣过的蓝不会在旧公式里再扣一次');
$xueShu = file_get_contents(dirname(__DIR__) . '/src/Legacy/QuestDb.php');
$xuePian = substr($xueShu, (int) strpos($xueShu, 'function learnSkill'), 240);
expect(str_contains($xuePian, 'SkillService') && !str_contains($xuePian, '10000000'), '学会技能走 SkillService，不再卡角色号');

expect(is_file(dirname(__DIR__) . '/src/Module/Pet/PetService.php'), '宠物有 PetService');
expect(method_exists(\Hxxy\Module\Pet\PetService::class, 'buHuo') && method_exists(\Hxxy\Module\Pet\PetService::class, 'fuHua') && method_exists(\Hxxy\Module\Pet\PetService::class, 'huiShou'), '捕获、孵蛋、回收都在 PetService');
$chong = file_get_contents(dirname(__DIR__) . '/src/Module/Pet/PetService.php');
expect(is_string($chong) && str_contains($chong, 'suoWan') && str_contains($chong, 'xy_player_cw') && str_contains($chong, 'xy_player_cw_seq'), '宠物在锁里写入统一表，行号单独递增');
expect(is_string($chong) && !str_contains($chong, 'MAX(id)') && !str_contains($chong, '10000000') && !str_contains($chong, 'ItemDb') && !str_contains($chong, 'PlayerDb') && !str_contains($chong, 'UPDATE player_char') && !str_contains($chong, 'INSERT INTO player_char'), '宠物不拿最大编号当行号，也不写人物属性');
$buYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy249.php');
expect(is_string($buYe) && str_contains($buYe, 'PetService') && !str_contains($buYe, 'xy360.php'), '捕获页走 PetService，不再走旧的抓宠写入');
$chuYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy363.php');
$xiuYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy364.php');
$huiYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy818.php');
expect(is_string($chuYe) && str_contains($chuYe, 'PetService') && is_string($xiuYe) && str_contains($xiuYe, 'PetService') && is_string($huiYe) && str_contains($huiYe, 'PetService'), '出战、休息、回收都走 PetService');
expect(is_string($huiYe) && str_contains($huiYe, 'huiShou'), '回收页会检查背包再决定退不退装备');
$chuanChong = file_get_contents(dirname(__DIR__) . '/src/Legacy/PetEquipSystem.php');
expect(is_string($chuanChong) && str_contains($chuanChong, "location='pet'"), '宠物装备使用专用位置');
expect(is_string($kuaiJie) && str_contains($kuaiJie, '__hltBu'), '捕捉链接带回合令牌');
$dan = file_get_contents(dirname(__DIR__) . '/src/Game/Item/item_use.php');
expect(is_string($dan) && str_contains($dan, 'PetService') && !str_contains($dan, 'hatchEgg'), '孵蛋在扣蛋之前交给 PetService');

expect(is_file(dirname(__DIR__) . '/src/Module/Attribute/AttributeService.php'), '人物属性有 AttributeService');
$shuXing = file_get_contents(dirname(__DIR__) . '/src/Module/Attribute/AttributeService.php');
expect(is_string($shuXing) && !str_contains($shuXing, 'ztt.ini') && !str_contains($shuXing, 'ItemDb') && !str_contains($shuXing, 'PlayerDb'), '属性服务只算数字，不读写缓存，也不去旧库取数');
$mian = new \Hxxy\Module\Attribute\AttributeService();
$jiang = $mian->diShu(1, 1);
$long = $mian->diShu(1, 2);
$yue = $mian->diShu(1, 3);
$fangCun = $mian->diShu(1, 4);
$pu = $mian->diShu(1, 5);
$bai = $mian->diShu(1, 0);
expect($jiang['hp'] === 512.0 && $jiang['mp'] === 163.0 && $jiang['atk'] === 324.0 && $jiang['def'] === 208.0 && $jiang['matk'] === 318.0, '将军府 1 级底数');
expect($long['atk'] === 318.0 && $long['def'] === 212.0 && $long['hp'] === 512.0 && $long['matk'] === 318.0, '龙宫攻击系数是 3，300 在乘号外面');
expect($yue['hp'] === 1024.0 && $yue['atk'] === 318.0, '月宫血系数是 4');
expect($fangCun['matk'] === 324.0 && $fangCun['hp'] === 512.0, '方寸山魔攻系数是 4');
expect($pu['hp'] === 768.0 && $pu['matk'] === 324.0, '普陀山血系数是 3，魔攻系数是 4');
expect($bai['hp'] === 512.0 && $bai['atk'] === 318.0 && $bai['def'] === 208.0 && $bai['matk'] === 318.0, '无门派用中性系数');
$kongJia = $mian->suan($jiang, ['deng' => 1]);
expect($kongJia['max攻击'] === 324.0 && $kongJia['攻击'] === 250.0 && $kongJia['血'] === 512.0, '没有加成时上限是底数，下限是上限除以 1.3 再向上取整');
$jiaDui = $mian->suan($jiang, ['deng' => 1, 'dui' => ['atk' => 10]]);
expect($jiaDui['max攻击'] === 356 && $jiaDui['攻击'] === 274.0, '站岗和组队的百分比在加成之后乘上');
$zttWen = file_get_contents(dirname(__DIR__) . '/src/Game/Battle/ztt.php');
expect(is_string($zttWen) && str_contains($zttWen, 'AttributeService') && str_contains($zttWen, 'ztt.ini') && !str_contains($zttWen, '($wjxx[等级]+1)*($wjxx[等级]+2)*4+300'), '属性页改成垫片，门派公式只留在 AttributeService');
$chongYe = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy362.php');
expect(is_string($chongYe) && str_contains($chongYe, 'getPetListViewData') && str_contains($chongYe, 'pet_list.php') && !str_contains($chongYe, 'echoMainPage'), '宠物列表页改走新视图');
expect(is_file(dirname(__DIR__) . '/src/Module/Pet/views/pet_list.php'), '宠物列表视图文件在');

$rewritten = LegacySource::quoteBareKeys('<?php $row = ["ip" => "ok"]; $got = $row[ip];');
expect(str_contains($rewritten, "\$row['ip']"), '未加引号的键会补上引号');
$kept = LegacySource::quoteBareKeys('<?php $mode = $row[MYSQL_ASSOC];');
expect(str_contains($kept, '$row[MYSQL_ASSOC]'), '全大写常量名保持原样');
$asString = LegacySource::quoteBareKeys('<?php $bag = ["dcmid值" => a5];');
expect(str_contains($asString, "=> 'a5'"), '未定义常量按 PHP 5 变成同名字符串');
$typed = LegacySource::quoteBareKeys('<?php function foo(Bar $b) {}');
expect(str_contains($typed, 'Bar $b'), '参数类型不被改成字符串');
$classRef = LegacySource::quoteBareKeys('<?php $a = Foo::bar();');
expect(str_contains($classRef, 'Foo::bar'), '类名保持原样');
$inString = LegacySource::quoteBareKeys('<?php echo "$row[wjid]";');
expect(str_contains($inString, '{$row[\'wjid\']}'), '双引号里的数组键改成花括号写法');
expect(LegacySource::shouldRewrite($play . '/Page/xy002.php', 'r'), '玩家页面里的旧写法仍会在引入时补引号');
expect(LegacySource::shouldRewrite(dirname(__DIR__) . '/src/Legacy/PlayerDb.php', 'r'), '搬进 src 的旧类仍会在引入时补引号');
expect(!LegacySource::shouldRewrite(dirname(__DIR__) . '/src/Http/game_front.php', 'r'), '新入口不被当成旧页面改写');

$bare = $play . '/_skel_bare.php';
file_put_contents($bare, "<?php\n\$row = ['ip' => 'ok'];\n\$got = \$row[ip];\n");
ob_start();
include $bare;
$fromInclude = ob_get_clean();
@unlink($bare);
expect($got === 'ok', '玩家目录里的旧写法能被 include');
$constFile = $play . '/_skel_const.php';
file_put_contents($constFile, "<?php\n\$bag = ['dcmid值' => a5];\n");
include $constFile;
@unlink($constFile);
expect(($bag['dcmid值'] ?? null) === 'a5', '未定义常量在运行时是它的名字');
$pz01 = file_get_contents($play . '/Table/pz01.php');
expect(is_string($pz01) && str_contains($pz01, "'dcmid值' => \$a5"), '开局页保存链接编号时使用变量 $a5');

$lockDir = $play . '/acher/hdjc';
$lockFile = $lockDir . '/all_ip';
@unlink($lockFile);
if (is_dir($lockDir)) {
    @rmdir($lockDir);
}
$acher = $play . '/acher';
if (is_dir($acher)) {
    $left = array_diff(scandir($acher) ?: [], ['.', '..']);
    if ($left === []) {
        @rmdir($acher);
    }
}
$back = getcwd();
chdir($play);
$lock = @fopen('acher/hdjc/all_ip', 'w+');
$locked = is_resource($lock) && flock($lock, LOCK_EX | LOCK_NB);
if (is_resource($lock)) {
    flock($lock, LOCK_UN);
    fclose($lock);
}
$readMissing = @fopen('acher/no_such_read/missing.txt', 'r');
if (is_resource($readMissing)) {
    fclose($readMissing);
}
chdir($back === false ? $play : $back);
expect($locked && is_file($lockFile), '缺目录时仍能打开活动锁并加锁');
expect($readMissing === false && !is_dir($play . '/acher/no_such_read'), '只读打开不会顺手建目录');
@unlink($lockFile);
@rmdir($lockDir);
if (is_dir($acher)) {
    $left = array_diff(scandir($acher) ?: [], ['.', '..']);
    if ($left === []) {
        @rmdir($acher);
    }
}

$portal = file_get_contents(dirname(__DIR__) . '/.env.example');
expect(is_string($portal) && str_contains($portal, 'DB_HOST'), '环境变量样例仍能读到');

$book = new class {
    public array $cats = [];
    public function replaceCategories(array $categories): void
    {
        $this->cats = $categories;
    }
};
LinkBook::write($book, 10, 12, [10, '', 11, 12], [2, '', 3, 4], [0, '', 9, 8]);
expect(
    ($book->cats['超链接值'][10] ?? null) === 2
    && ($book->cats['超链接值'][11] ?? null) === 3
    && ($book->cats['超链接值'][12] ?? null) === 4
    && !array_key_exists('', $book->cats['超链接值']),
    '链接下标仍跳过中间那个空位'
);

$needles = ['123456'];
$hits = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__) . '/src', FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    if (str_contains($file->getPathname(), DIRECTORY_SEPARATOR . 'Game' . DIRECTORY_SEPARATOR)) {
        continue;
    }
    $text = file_get_contents($file->getPathname());
    if ($text !== false && str_contains($text, '123456')) {
        $hits[] = $file->getPathname();
    }
}
foreach (glob(dirname(__DIR__) . '/public/*.php') ?: [] as $file) {
    $text = file_get_contents($file);
    if ($text !== false && str_contains($text, '123456')) {
        $hits[] = $file;
    }
}
expect($hits === [], '新代码里没有补账号用的 123456');

$front = file_get_contents(dirname(__DIR__) . '/src/Http/game_front.php');
$quiet = '';
if (is_string($front)) {
    $depth = 0;
    $on = false;
    foreach (explode("\n", $front) as $line) {
        if (!$on && str_contains($line, 'function xy_quiet_legacy_notice')) {
            $on = true;
        }
        if (!$on) {
            continue;
        }
        $quiet .= $line . "\n";
        $depth += substr_count($line, '{') - substr_count($line, '}');
        if ($depth === 0 && str_contains($quiet, '{')) {
            break;
        }
    }
}
expect($quiet !== '', '入口收起原来的 Notice');
if ($quiet !== '') {
    eval($quiet);
    expect(xy_quiet_legacy_notice(E_WARNING, 'Undefined array key "玩家名字"') === true, '未定义数组键不打到页面');
    expect(xy_quiet_legacy_notice(E_WARNING, 'Undefined variable $cmid') === true, '未定义变量不打到页面');
    expect(xy_quiet_legacy_notice(E_WARNING, 'include(./wj/ztt.php): Failed to open stream: No such file or directory') === false, '文件打不开仍然显示');
}

$liBao = file_get_contents(dirname(__DIR__) . '/src/Legacy/GuardToken.php');
$liBaoPian = '';
if (is_string($liBao)) {
    $qi = strpos($liBao, 'function deliverVipGift');
    $zhi = strpos($liBao, 'function claimVipGift');
    if ($qi !== false && $zhi !== false && $zhi > $qi) {
        $liBaoPian = substr($liBao, $qi, $zhi - $qi);
    }
}
expect(str_contains($liBaoPian, 'suoWan') && str_contains($liBaoPian, 'kaiShiWu') && str_contains($liBaoPian, 'faDaoJu') && str_contains($liBaoPian, 'FOR UPDATE') && !str_contains($liBaoPian, 'ItemDb::give'), 'VIP 礼包在锁里的同一笔事务发货并写标记');
foreach ([
    'QuestCargoChest',
    'YinyuanBoss',
    'Party',
    'NpcStore',
    'GuardToken',
    'GongnengSet',
] as $__lei) {
    $__xin = file_get_contents(dirname(__DIR__) . '/src/Legacy/' . $__lei . '.php');
    expect(is_string($__xin) && str_contains($__xin, 'class ' . $__lei), $__lei . ' 的实现在 src');
    expect(!is_file(dirname(__DIR__) . '/web/lib/' . $__lei . '.php'), $__lei . ' 不再留在网站目录');
}
$__yinYuan = file_get_contents(dirname(__DIR__) . '/src/Legacy/YinyuanBoss.php');
$__guai = file_get_contents(dirname(__DIR__) . '/src/Legacy/NpcStore.php');
expect(is_string($__yinYuan) && !str_contains($__yinYuan, 'ItemDb::') && str_contains($__yinYuan, 'wuPinMing'), '姻缘怪不再调用 ItemDb');
expect(is_string($__guai) && !str_contains($__guai, 'ItemDb::') && str_contains($__guai, 'gameMysqli'), '怪物表改走游戏库连接');
foreach ([
    'AchieveDb', 'ChatStore', 'EmsyAbyss', 'FubenAlign', 'FuliActive', 'HunyuanBless',
    'IceTower', 'KaitianmenQuest', 'PetSystem', 'PkBattle', 'PlayerDb', 'QuestDb',
    'StreetFeat', 'WucaiTrial', 'XianhunUpgrade', 'Zhuanzhi39', 'Zhuanzhi79',
    'PlayerStore', 'PlayerStateDb', 'TianlaoLock', 'Lunhui', 'PatchFlag', 'BigQty',
    'PlayerSqlCompat', 'VipLjZone',
    'BailpiaoFurnace', 'CaishenBless', 'CombatControl', 'ConditionalBadgeDb', 'CountrySystem',
    'CouplePrestige', 'DropRoll', 'EveningLogin', 'FactionCamp', 'FactionCampItems', 'FactionCampShop',
    'FubenAlignNeed', 'FubenAutoAtk', 'HouseDb', 'HouseFurniture', 'HundunEggNotice', 'ItemBatchUse',
    'LevelGift', 'LibaiCampGuide', 'MapExitRepair', 'MapStore', 'MenpaiSkillSystem', 'PetEquipSystem',
    'PlayerBless', 'PlayerGift', 'PrestigeExchange', 'QuestHeiyi', 'QuestMainlineVis', 'QuestNpcUi',
    'QuestTravel', 'QuickReturn', 'RefImg', 'RuyiDb', 'SceneMenu', 'TengyunDest', 'TiangongItems',
    'TiangongMap', 'TiangongReward', 'TitleDb', 'TttOfficial', 'TttOfficialData', 'VipIcon',
    'VipPackCorrect', 'WushengExchange', 'Xuanwumen',
] as $__lei) {
    expect(class_exists($__lei), $__lei . ' 从 src 自动加载');
    expect(!is_file($root . '/lib/' . $__lei . '.php'), $__lei . ' 不再留在网站目录');
}
foreach ([
    'src/Http/game_front.php',
    'src/Auth/EnterService.php',
    'src/Module/Combat/VictoryPage.php',
    'src/Module/Quest/QuestService.php',
] as $__ru) {
    $__nei = file_get_contents(dirname(__DIR__) . '/' . $__ru);
    expect(is_string($__nei) && !str_contains($__nei, '/lib/Party.php') && !str_contains($__nei, '/lib/GongnengSet.php') && !str_contains($__nei, '/lib/GuardToken.php') && !str_contains($__nei, '/lib/NpcStore.php') && !str_contains($__nei, '/lib/YinyuanBoss.php') && !str_contains($__nei, '/lib/QuestCargoChest.php'), $__ru . ' 不再打开这六个旧类文件');
}
expect(\Hxxy\Module\Sign\SignInService::xinNian('202501', '202601') && !\Hxxy\Module\Sign\SignInService::xinNian('202601', '202601') && !\Hxxy\Module\Sign\SignInService::xinNian('', '202601'), '签到跨年会清零，同年月不清');
expect(\Hxxy\Module\Sign\SignInService::LEI[1]['tian'] === 2 && \Hxxy\Module\Sign\SignInService::LEI[5]['tian'] === 25 && \Hxxy\Module\Sign\SignInService::HUO_DIAN === [20, 50, 100, 200, 300, 500, 700], '签到五档和活跃度档位保持原门槛');
$qianFu = file_get_contents(dirname(__DIR__) . '/src/Module/Sign/SignInService.php');
expect(is_string($qianFu) && str_contains($qianFu, 'suoWan') && str_contains($qianFu, 'FOR UPDATE') && str_contains($qianFu, 'faDaoJu') && str_contains($qianFu, 'faYinLiang') && str_contains($qianFu, 'cheHuiWu'), '签到和活跃度在锁里发放，失败就回滚');
foreach ([
    'src/Module/Sign/views/sign_in.php',
    'src/Module/Sign/views/active.php',
    'src/Module/Sign/views/fuli.php',
] as $shiTu) {
    $wen = file_get_contents(dirname(__DIR__) . '/' . $shiTu);
    expect(is_string($wen) && !str_contains($wen, 'mysql_query') && !str_contains($wen, 'ItemDb') && !str_contains($wen, 'PlayerDb') && !str_contains($wen, 'FuliActive'), $shiTu . ' 只负责画，不查库');
}
expect(str_ends_with((string) PageRouter::resolve(307)['template'], 'pages/fuli.php'), '福利中心页号直接打开新页');
expect(str_ends_with((string) PageRouter::resolve(411)['template'], 'pages/sign_tier.php'), '累计签到页号直接打开新领取');
expect(str_ends_with((string) PageRouter::resolve(763)['template'], 'pages/street.php'), '福利动作页号直接打开新分发');
expect(str_contains((string) file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy302.php'), 'pages/sign_day.php') && !str_contains((string) file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy302.php'), 'qd_pz.php'), '每日签到不再走旧的签到脚本');
$duanFu = file_get_contents(dirname(__DIR__) . '/src/Module/Forge/ForgeService.php');
expect(is_string($duanFu) && str_contains($duanFu, 'suoWan') && str_contains($duanFu, 'kaiShiWu') && str_contains($duanFu, 'cheHuiWu') && str_contains($duanFu, 'kouWuPin') && str_contains($duanFu, 'faDaoJu') && str_contains($duanFu, 'FOR UPDATE') && !str_contains($duanFu, 'ItemDb') && !str_contains($duanFu, 'PlayerDb'), '锻造在锁里改孔和扣物品，不调用旧库');
expect(\Hxxy\Module\Forge\ForgeService::DA_KONG === [8, 10, 11, 12] && \Hxxy\Module\Forge\ForgeService::MEI_DANG === 2 && \Hxxy\Module\Forge\ForgeService::CHAO_KONG === 3 && \Hxxy\Module\Forge\ForgeService::JING_DING === 20 && \Hxxy\Module\Forge\ForgeService::XIN_FA_KONG === 20 && \Hxxy\Module\Forge\ForgeService::XIN_FA_YIN === '10000000', '打孔档位、精炼上限和心法费用保持原数');
foreach ([
    'src/Module/Forge/views/gem_list.php',
    'src/Module/Forge/views/refine.php',
    'src/Module/Forge/views/forge_result.php',
    'src/Module/Forge/views/xinfa_result.php',
] as $shiTu) {
    $wen = file_get_contents(dirname(__DIR__) . '/' . $shiTu);
    expect(is_string($wen) && !str_contains($wen, 'mysql_query') && !str_contains($wen, 'ItemDb') && !str_contains($wen, 'PlayerDb'), $shiTu . ' 只负责画，不查库');
}
foreach ([
    715 => 'pages/punch.php',
    716 => 'pages/unsocket.php',
    717 => 'pages/gems.php',
    718 => 'pages/socket.php',
    719 => 'pages/super_punch.php',
    713 => 'pages/refine.php',
    723 => 'pages/refine_do.php',
    724 => 'pages/auto_socket.php',
    796 => 'pages/xinfa.php',
] as $yeHao => $yeWen) {
    $mo = (string) PageRouter::resolve($yeHao)['template'];
    expect(str_ends_with($mo, $yeWen) && is_file($mo), '页 ' . $yeHao . ' 直接打开新锻造页');
}
expect(\Hxxy\Module\Faction\CampStore::YING === ['阐教', '截教'] && \Hxxy\Module\Faction\CampStore::jingFei(0) === 100 && \Hxxy\Module\Faction\CampStore::jingFei(3) === 400 && \Hxxy\Module\Faction\CampStore::jingFei(4) === 0, '阵营只有阐教截教，精炼贡献按原档');
expect(\Hxxy\Module\Faction\CountryStore::juanYinShu(1) === '15000000000' && \Hxxy\Module\Faction\CountryStore::juanYinShu(2) === '30000000000' && \Hxxy\Module\Faction\CountryStore::XUAN_TIE === 11104 && \Hxxy\Module\Faction\CountryStore::JIAN_GUO_LING === 50, '建国令牌和捐银数量保持原数');
expect(preg_match('/^\d{4}-\d{2}$/', \Hxxy\Module\Faction\CountryStore::zhouJian(gmmktime(12, 0, 0, 6, 15, 2026))) === 1, '城战周键是年加周序号');
$yingFu = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Faction/CampStore.php');
$guoFu = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Faction/CountryStore.php');
$lieFu = (string) file_get_contents(dirname(__DIR__) . '/sql_schema/083_country_columns.sql');
expect(str_contains($yingFu, 'suoWan') && str_contains($yingFu, 'kaiShiWu') && str_contains($yingFu, 'cheHuiWu') && str_contains($yingFu, 'FOR UPDATE') && !str_contains($yingFu, 'ItemDb') && !str_contains($yingFu, 'PlayerDb'), '阵营在背包锁里改身份和贡献');
expect(str_contains($guoFu, 'suoWan') && str_contains($guoFu, 'kaiShiWu') && str_contains($guoFu, 'cheHuiWu') && str_contains($guoFu, 'kouWuPin') && str_contains($guoFu, 'faYinLiang') && str_contains($guoFu, 'faDaoJu') && str_contains($guoFu, 'FOR UPDATE') && !str_contains($guoFu, 'ItemDb') && !str_contains($guoFu, 'PlayerDb'), '国家扣物品、银两和改状态在同一笔事务');
expect(str_contains($lieFu, 'country_claim ADD COLUMN qty INT NOT NULL DEFAULT 0') && str_contains($lieFu, 'country_war_city ADD COLUMN last_week VARCHAR(10) NOT NULL DEFAULT'), '国家表补上数量和结算周');
$jianGuo = substr($guoFu, (int) strpos($guoFu, 'function jianGuo'), 1200);
expect(str_contains($jianGuo, '这个国名已经有人用了，玄铁令没有扣除。') && strpos($jianGuo, '这个国名已经有人用了') < strpos($jianGuo, 'kouWuPin'), '重名建国在扣令牌之前返回');
foreach ([
    'src/Module/Faction/pages/country.php',
    'src/Module/Faction/pages/camp_gate.php',
    'src/Module/Faction/pages/camp_board.php',
    'src/Module/Faction/pages/hall.php',
    'src/Module/Faction/pages/war.php',
] as $men) {
    $wen = (string) file_get_contents(dirname(__DIR__) . '/' . $men);
    expect($wen !== '' && !str_contains($wen, 'CountrySystem') && !str_contains($wen, 'FactionCamp') && !str_contains($wen, 'AchieveDb'), $men . ' 不再调用旧的阵营或国家类');
}
$jieYin = (string) file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy772.php');
expect(strpos($jieYin, 'camp_gate.php') !== false && strpos($jieYin, 'camp_gate.php') < strpos($jieYin, "class_exists('FactionCamp')"), '入营退营在加载旧阵营类之前接手');
$daShi = (string) file_get_contents(dirname(__DIR__) . '/src/Legacy/StreetFeat.php');
$daShiPian = substr($daShi, (int) strpos($daShi, 'function guojiaDashi'), 400);
expect(str_contains($daShiPian, 'country.php') && !str_contains($daShiPian, 'CountrySystem'), '玄武大街的国家大使只打开新国家页');
expect(\Hxxy\Module\Faction\CountryStore::xiuFei(0, 1) === 10 && \Hxxy\Module\Faction\CountryStore::xiuFei(0, 2) === 21 && \Hxxy\Module\Faction\CountryStore::xiuYiHua(2) === 21, '修炼声望按原公式累加');
expect(\Hxxy\Module\Faction\CountryStore::yinYi(100) === '10000000000' && \Hxxy\Module\Faction\CountryStore::SHE['flag'][1]['wood'] === 30 && \Hxxy\Module\Faction\CountryStore::SHEN_LING === 5, '战旗第一级费用和攻城令牌保持原数');
$shi = strtotime('2026-06-16 12:00:00');
expect(is_int($shi) && \Hxxy\Module\Faction\CountryStore::zhanTai(2, $shi) === 'apply' && \Hxxy\Module\Faction\CountryStore::zhanTai(3, $shi) === 'idle', '周二中午可以申请攻城');
$dongFu = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Faction/CountryDong.php');
expect(str_contains($dongFu, 'kouWuPin') && str_contains($dongFu, 'faYinLiang') && str_contains($dongFu, 'faDaoJu') && str_contains($dongFu, 'tiJiaoWu') && str_contains($dongFu, 'FOR UPDATE') && !str_contains($dongFu, 'ItemDb') && !str_contains($dongFu, 'CountrySystem'), '设施、修炼、耀石和攻城申请在同一笔事务里');
$guoYe = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Faction/pages/country.php');
expect(str_contains($guoYe, 'shengJi') && str_contains($guoYe, 'xiuLian') && str_contains($guoYe, 'yaoShi') && str_contains($guoYe, 'shenQing') && str_contains($guoYe, 'country_panel.php'), '国家入口把升级、修炼、耀石和申请交给仓库');
$mianFu = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Faction/views/country_panel.php');
expect($mianFu !== '' && !str_contains($mianFu, 'SELECT') && !str_contains($mianFu, 'CountrySystem') && !str_contains($mianFu, 'ItemDb') && !str_contains($mianFu, 'FactionCamp'), '国家面板只负责画');
$hunFu = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Marriage/MarriageStore.php');
expect(\Hxxy\Module\Marriage\MarriageStore::JIN_DOU === 9322 && \Hxxy\Module\Marriage\MarriageStore::FU_MA_DOU === 9 && \Hxxy\Module\Marriage\MarriageStore::GONG_ZHU === 1333 && \Hxxy\Module\Marriage\MarriageStore::HUN_SHI === [9, 10], '驸马金豆和婚饰部位保持原数');
$fuMa = substr($hunFu, (int) strpos($hunFu, 'function fuMa'), 1600);
expect(str_contains($fuMa, '金豆没有扣除') && strpos($fuMa, 'spouse_id') < strpos($fuMa, 'kouWuPin') && strpos($fuMa, 'kouWuPin') < strpos($fuMa, 'tiJiaoWu'), '已有配偶时不扣金豆，扣豆和写驸马在同一笔里');
expect(str_contains($hunFu, 'suoWan') && str_contains($hunFu, 'xieZaiSuo') && str_contains($hunFu, 'FOR UPDATE') && !str_contains($hunFu, 'ItemDb') && !str_contains($hunFu, 'Marriage::'), '婚姻在双方背包锁里改配偶和婚饰');
foreach ([
    'src/Module/Marriage/views/marriage_desk.php',
    'src/Module/Marriage/views/marriage_note.php',
    'src/Module/Marriage/views/marriage_princess.php',
] as $hunShi) {
    $wen = (string) file_get_contents(dirname(__DIR__) . '/' . $hunShi);
    expect($wen !== '' && !str_contains($wen, 'SELECT') && !str_contains($wen, 'ItemDb') && !str_contains($wen, 'Marriage::'), $hunShi . ' 只负责画');
}
$yaoQing = (string) file_get_contents(dirname(__DIR__) . '/src/Game/Invite/yq4.php');
expect(str_contains($yaoQing, 'MarriageStore') && !str_contains($yaoQing, 'Marriage::'), '首页求婚邀请走新仓库');
$ztt = (string) file_get_contents(dirname(__DIR__) . '/src/Game/Battle/ztt.php');
expect(!str_contains($ztt, '星盘') && !str_contains($ztt, 'xpsx.php') && !str_contains($ztt, "'xing'"), '战斗属性不再计算星盘');
$shiZhuang = (string) PageRouter::resolve(615)['template'];
expect(str_ends_with($shiZhuang, 'fashion_off.php') && is_file($shiZhuang) && !is_file(dirname(__DIR__) . '/src/Game/Page/xy615.php'), '时装页已关闭');
expect(str_ends_with((string) PageRouter::resolve(212)['template'], 'pages/desk.php') && str_ends_with((string) PageRouter::resolve(214)['template'], 'pages/accept.php') && str_ends_with((string) PageRouter::resolve(216)['template'], 'pages/divorce.php'), '婚姻页号直接打开新页');
expect(str_ends_with((string) PageRouter::resolve(7)['template'], 'Npc/pages/talk.php') && str_ends_with((string) PageRouter::resolve(174)['template'], 'House/pages/open.php') && str_ends_with((string) PageRouter::resolve(156)['template'], 'House/pages/open.php'), 'NPC 和房屋页号直接打开新页');
$fangShi = (string) file_get_contents(dirname(__DIR__) . '/src/Module/House/views/home.php');
expect($fangShi !== '' && !str_contains($fangShi, 'SELECT') && !str_contains($fangShi, 'HouseButler'), '房屋画面只负责画');
expect(!is_file(dirname(__DIR__) . '/src/Game/Page/xy007.php') && !is_file(dirname(__DIR__) . '/src/Game/Page/xy174.php'), 'NPC 和房屋旧模板已从空壳清单删掉');
$zuoShi = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Equip/views/mount.php');
expect($zuoShi !== '' && !str_contains($zuoShi, 'SELECT') && str_contains($zuoShi, '穿上') && str_contains($zuoShi, '卸下'), '坐骑视图只负责画穿上和卸下');
$menYe = (string) file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy387.php');
$shaYe = (string) file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy523.php');
expect(str_contains($menYe, 'poMen') && !str_contains($menYe, 'CountrySystem') && str_contains($shaYe, 'jiSha') && !str_contains($shaYe, 'CountrySystem'), '攻城破门和击杀积分走 CountryStore');
$qiMen = (string) file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy772.php');
expect(strpos($qiMen, 'camp_shop.php') !== false && strpos($qiMen, 'camp_shop.php') < strpos($qiMen, "class_exists('FactionCampShop')"), '阵营商店在加载旧商店类之前接手');
$shangShi = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Faction/views/camp_shop.php');
expect($shangShi !== '' && !str_contains($shangShi, 'SELECT') && !str_contains($shangShi, 'FactionCamp'), '阵营商店视图只负责画');
$shangKu = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Faction/CampShang.php');
expect(
    str_contains($shangKu, 'kouWuPin') && str_contains($shangKu, 'faYinLiang') && str_contains($shangKu, 'faDaoJu')
    && str_contains($shangKu, 'tiJiaoWu') && str_contains($shangKu, 'FOR UPDATE')
    && !str_contains($shangKu, 'ItemDb') && !str_contains($shangKu, 'FactionCampShop'),
    '阵营兑换扣材料和发货在同一笔里，不调用旧商店类'
);
$fuBen = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Dungeon/DungeonStore.php');
expect(
    str_contains($fuBen, 'suoWan') && str_contains($fuBen, 'kaiShiWu') && str_contains($fuBen, 'tiJiaoWu') && str_contains($fuBen, 'cheHuiWu')
    && str_contains($fuBen, 'FOR UPDATE') && str_contains($fuBen, 'faJiang')
    && !str_contains($fuBen, 'ItemDb') && !str_contains($fuBen, 'PlayerDb') && !str_contains($fuBen, 'FubenAlign') && !str_contains($fuBen, 'FuliActive'),
    '副本扣费、次数、掉落和领奖在背包锁里的同一笔事务'
);
$zhuanFu = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Job/ZhuanzhiStore.php');
expect(
    str_contains($zhuanFu, 'suoWan') && str_contains($zhuanFu, 'kaiShiWu') && str_contains($zhuanFu, 'tiJiaoWu') && str_contains($zhuanFu, '9805')
    && str_contains($zhuanFu, 'FOR UPDATE') && !str_contains($zhuanFu, 'ItemDb') && !str_contains($zhuanFu, 'PlayerDb') && !str_contains($zhuanFu, 'Zhuanzhi39') && !str_contains($zhuanFu, 'Zhuanzhi79'),
    '转职扣冰晶和加属性在同一笔事务里'
);
foreach ([
    'src/Module/Dungeon/views/dungeon_result.php',
    'src/Module/Job/views/zhuanzhi_note.php',
] as $hua) {
    $wen = (string) file_get_contents(dirname(__DIR__) . '/' . $hua);
    expect($wen !== '' && !str_contains($wen, 'SELECT') && !str_contains($wen, 'ItemDb') && !str_contains($wen, 'FubenAlign'), $hua . ' 只负责画');
}
expect(!str_contains($qiMen, 'forceGrant') && !str_contains($qiMen, 'giveNamed') && !str_contains($qiMen, 'consumeNamed') && !str_contains($qiMen, 'zytOnYouhunKill'), '副本页不再直接发奖、扣物品或连算四只幽魂');
expect(!str_contains($shengLi, 'faLing') && !str_contains($shengLi, 'fbboss.php'), '胜利页不再重发令牌，也不再写旧副本标记');
$jiuJiang = (string) file_get_contents(dirname(__DIR__) . '/src/Game/Battle/fbwc.php');
expect(str_contains($jiuJiang, '已经关闭') && strpos($jiuJiang, 'return;') !== false && strpos($jiuJiang, 'return;') < strpos($jiuJiang, 'ini_pzz023.php'), '旧副本完成奖在发经验和英雄牌之前返回');
$bian = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Dungeon/EdgePay.php');
expect(str_contains($bian, 'suoWan') && str_contains($bian, 'kaiShiWu') && str_contains($bian, 'cheHuiWu') && str_contains($bian, 'FOR UPDATE') && !str_contains($bian, 'ItemDb') && !str_contains($bian, 'PlayerDb') && !str_contains($bian, 'FubenAlign'), '边缘击杀和传送在背包锁里入账');
expect(str_contains($qiMen, 'kouChuan') && str_contains((string) file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy313.php'), 'kouChuan'), '炉口、枉死城、双龙桥、地府和任务传送先扣钱再走');
$zhuanDui = (string) file_get_contents(dirname(__DIR__) . '/src/Module/Job/ZhuanzhiStore.php');
expect(str_contains($zhuanDui, 'function tuiJin') && str_contains($zhuanDui, 'function quShui') && str_contains((string) file_get_contents(dirname(__DIR__) . '/src/Legacy/Zhuanzhi39.php'), 'tuiJin'), '转职中途经验和物品跟阶段在同一笔里');
$chong = substr((string) file_get_contents(dirname(__DIR__) . '/src/Legacy/FubenAlign.php'), (int) strpos((string) file_get_contents(dirname(__DIR__) . '/src/Legacy/FubenAlign.php'), 'function resetLjlHard'), 500);
expect(str_contains($chong, 'chongLu') && !str_contains($chong, 'claimed'), '老君炉重置不再清掉已领取');
expect(!is_file(dirname(__DIR__) . '/web/lib/Marriage.php'), '旧婚姻类已从仓库删掉');

if ($failed > 0) {
    echo "合计失败 {$failed} 项\n";
    exit(1);
}
echo "骨架检查通过\n";
exit(0);

<?php

declare(strict_types=1);

namespace Hxxy\Module\Menpai;

use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Module\Skill\SkillService;
use Hxxy\Player\BagService;

/**
 * 长安进城、拜师和头衔。
 * MIN_LEVEL 是弹拜师的等级，ENTER_LEVEL 是进城门槛，两件事不混。
 */
final class Gate
{
    public const CHANGAN_DTX = 1;

    public const MIN_LEVEL = 10;

    public const ENTER_LEVEL = 9;

    public const SAIL_QUEST = 1008;

    /** @var array<int, string> */
    public const NAMES = [1 => '将军府', 2 => '龙宫', 3 => '月宫', 4 => '方寸山', 5 => '普陀山'];

    /** @var array<int, string> */
    private const INIT_CHENGWEI = [1 => '兵勇', 2 => '虾兵', 3 => '仙子', 4 => '道士', 5 => '和尚'];

    /** @var array<int, list<array{min:int,max:int,zhuanzhi:int,cw:string}>> */
    private const RANK_OVERRIDES = [
        1 => [
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '参将'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '小将军'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 3, 'cw' => '散仙'],
        ],
        2 => [
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '提督'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '小龙神'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 3, 'cw' => '散仙'],
        ],
        3 => [
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '玉女'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '仙女'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 3, 'cw' => '散仙'],
        ],
        4 => [
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '小天师'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '真人'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 3, 'cw' => '散仙'],
        ],
        5 => [
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '行者'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '尊者'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 3, 'cw' => '散仙'],
        ],
    ];

    /** @var array<int, array{text:string,items:string,skills:array<int,string>}> */
    private const KIT = [
        4 => [
            'text' => '你已经成功拜入菩提方寸山门下！成为了一名方寸山道士！灵台方寸，斜月三星，这是师门给你的一点礼物，希望你为了方寸山的壮大多多努力！',
            'items' => '9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [105 => '谈笑', 106 => '勇斗'],
        ],
        2 => [
            'text' => '你已经成功拜入东海龙宫门下！成为了一名龙宫虾兵！这是师门给你的一点礼物，希望你为了龙宫的壮大多多努力！',
            'items' => '9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [103 => '风波', 104 => '风叉'],
        ],
        1 => [
            'text' => '你已经成功拜入大唐将军府门下！成为了一名将军府兵勇！这是师门给你的一点礼物，希望你为了将军府的壮大多多努力！',
            'items' => '9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [101 => '灵蛇', 102 => '拔草'],
        ],
        3 => [
            'text' => '你已经成功拜入昆仑月宫门下！成为了一名月宫仙子！这是师门给你的一点礼物，希望你为了月宫的壮大多多努力！',
            'items' => '9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [13 => '迷魂', 14 => '回梦'],
        ],
        5 => [
            'text' => '你已经成功拜入南海普陀山门下！成为了一名普陀山和尚！这是师门给你的一点礼物，希望你为了普陀山的壮大多多努力！',
            'items' => '9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [9 => '佛光', 10 => '如来'],
        ],
    ];

    /**
     * 拜师兵器：10 级是铜兵器，40 级是师门神兵。
     * id 是装备表编号，发放时按名字找到物品。
     *
     * @var array<int, list<array{id:int,name:string,kind:string}>>
     */
    private const ARMS = [
        1 => [
            ['id' => 761, 'name' => '【铜枪】（10级）', 'kind' => '枪'],
            ['id' => 8, 'name' => '【应龙戟】（40）', 'kind' => '枪'],
        ],
        2 => [
            ['id' => 763, 'name' => '【铜叉】（10级）', 'kind' => '叉'],
            ['id' => 22, 'name' => '【五龙叉】（40）', 'kind' => '叉'],
        ],
        3 => [
            ['id' => 767, 'name' => '【铜剑】（10级）', 'kind' => '剑'],
            ['id' => 64, 'name' => '【碧落剑】（40）', 'kind' => '剑'],
        ],
        4 => [
            ['id' => 765, 'name' => '【铜棍】（10级）', 'kind' => '棍'],
            ['id' => 36, 'name' => '【夸父棍】（40）', 'kind' => '棍'],
        ],
        5 => [
            ['id' => 769, 'name' => '【铜杖】（10级）', 'kind' => '杖'],
            ['id' => 50, 'name' => '【般若杖】（40）', 'kind' => '杖'],
        ],
    ];

    public static function isChangan(int $dtx): bool
    {
        return $dtx === self::CHANGAN_DTX;
    }

    public static function hasMenpai(int $mp): bool
    {
        return isset(self::NAMES[$mp]);
    }

    public static function ming(int $mp): string
    {
        return self::NAMES[$mp] ?? '';
    }

    public static function chengwei(int $mp, int $level = 1, int $zhuanzhi = 0): string
    {
        if (!self::hasMenpai($mp)) {
            return '';
        }
        foreach (self::RANK_OVERRIDES[$mp] ?? [] as $r) {
            if ($level >= $r['min'] && $level <= $r['max'] && $r['zhuanzhi'] === $zhuanzhi) {
                return $r['cw'];
            }
        }

        return self::INIT_CHENGWEI[$mp] ?? '';
    }

    public static function touxian(int $mp, int $level = 1, int $zhuanzhi = 0): string
    {
        if (!self::hasMenpai($mp)) {
            return '普通百姓';
        }

        return self::NAMES[$mp] . self::chengwei($mp, $level, $zhuanzhi);
    }

    /** @param int|array<string, mixed> $pidOrInfo */
    public static function touxianOf(int|array $pidOrInfo): string
    {
        if (is_array($pidOrInfo)) {
            $mp = (int) ($pidOrInfo['门派'] ?? 0);
            $lv = (int) ($pidOrInfo['等级'] ?? 1);
            $zz = (int) ($pidOrInfo['转职'] ?? 0);

            return self::touxian($mp, $lv, $zz);
        }
        $db = Database::pdo(ConnectionKind::Game);
        $st = $db->prepare('SELECT menpai, level FROM player_char WHERE player_id = ? LIMIT 1');
        $st->execute([$pidOrInfo]);
        $hang = $st->fetch();
        $mp = is_array($hang) ? (int) $hang['menpai'] : 0;
        $lv = is_array($hang) ? (int) $hang['level'] : 1;
        $kv = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
        $kv->execute([$pidOrInfo, 'zhuanzhi']);
        $zz = $kv->fetchColumn();

        return self::touxian($mp, $lv, $zz === false ? 0 : (int) $zz);
    }

    public static function canSail(int $pid): bool
    {
        $st = Database::pdo(ConnectionKind::Game)->prepare(
            'SELECT state FROM player_quest WHERE player_id = ? AND quest_id = ? LIMIT 1'
        );
        $st->execute([$pid, self::SAIL_QUEST]);
        $state = $st->fetchColumn();

        return $state === 'done';
    }

    /** @return list<string> */
    public static function join(int $pid, int $mp): array
    {
        if (!isset(self::KIT[$mp])) {
            return [];
        }
        $k = self::KIT[$mp];
        $o = [$k['text']];
        $bao = BagService::kai();
        $jing = $bao->faJingYanXian($pid, '13250', 1, true);
        if (!$jing['ok']) {
            $o[] = '经验发放失败：角色数据库记录不存在或写入失败。';
        } else {
            $wen = 'ache/' . $pid . '/zt.ini';
            if (class_exists('DbIniStore', false) && \DbIniStore::isFile($wen)) {
                $ini = new \iniFile($wen);
                $ini->updItem('玩家信息', [
                    '等级' => (int) $jing['level'],
                    '经验' => (string) $jing['exp'],
                    '背包容量' => (int) $jing['bag'],
                ]);
                \DbIniStore::unlinkPath('ache/' . $pid . '/ztt.ini');
            }
            $o[] = '经验+13250';
            if ((int) $jing['up'] > 0) {
                $o[] = '升级了，你目前为' . (int) $jing['level'] . '级！';
            }
        }
        $bao->faYinLiang($pid, '3255');
        $o[] = '银两+3255';
        foreach (array_filter(explode(',', $k['items'])) as $pr) {
            $a = explode(':', $pr);
            $id = (int) $a[0];
            $n = isset($a[1]) ? (int) $a[1] : 1;
            if ($id <= 0 || $n <= 0) {
                continue;
            }
            if ($bao->faDaoJu($pid, $id, (string) $n, 'menpai:' . $mp) !== 'ok') {
                continue;
            }
            $ming = $bao->wuPinMing($id);
            if ($ming !== '') {
                $o[] = '得到' . $ming . 'x' . $n;
            }
        }
        $bing = self::faArms($pid, $mp);
        $o = array_merge($o, $bing['wen']);
        if ($bing['qi'] === count(self::ARMS[$mp])) {
            self::jiArms($pid);
        }
        $ji = SkillService::kai();
        foreach ($k['skills'] as $id => $n) {
            if ($ji->xue($pid, (int) $id)) {
                $o[] = '学会了' . $n;
            }
        }

        return $o;
    }

    /**
     * 每个门派的初始兵器：10 级仙魂，40 级师门神兵。
     *
     * @return array<int, list<array{id:int,name:string,kind:string}>>
     */
    public static function wuQi(): array
    {
        return self::ARMS;
    }

    /** 按物品名字找到兵器编号。库里还没有这件时，按装备表补上一行。 */
    public static function wuQiBianHao(string $name, int $legacy): int
    {
        $name = trim($name);
        if ($name === '') {
            return 0;
        }
        try {
            $db = Database::pdo(ConnectionKind::Game);
            $cha = $db->prepare('SELECT id FROM item_def WHERE name = ? ORDER BY id LIMIT 1');
            $cha->execute([$name]);
            $id = $cha->fetchColumn();
            if ($id !== false && (int) $id > 0) {
                return (int) $id;
            }
            $cha = $db->prepare('SELECT id FROM item_def WHERE id = ? AND name = ? LIMIT 1');
            $cha->execute([$legacy, $name]);
            $id = $cha->fetchColumn();
            if ($id !== false && (int) $id > 0) {
                return (int) $id;
            }
        } catch (\Throwable $e) {
            error_log('menpai arm lookup: ' . $e->getMessage());

            return 0;
        }

        return self::buWuQi($name, $legacy);
    }

    /**
     * 已经拜过师、当时没拿到兵器的角色，回到地图时补一次。
     *
     * @return list<string>
     */
    public static function buQi(int $pid): array
    {
        if ($pid <= 0 || self::yiArms($pid)) {
            return [];
        }
        $mp = self::menpaiNow($pid);
        if (!isset(self::ARMS[$mp])) {
            return [];
        }
        $hang = self::faArms($pid, $mp);
        if ($hang['qi'] === count(self::ARMS[$mp])) {
            self::jiArms($pid);
        }

        return $hang['wen'];
    }

    /** @return array{wen:list<string>,qi:int} */
    private static function faArms(int $pid, int $mp): array
    {
        if (!isset(self::ARMS[$mp])) {
            return ['wen' => [], 'qi' => 0];
        }
        $bao = BagService::kai();
        $o = [];
        $qi = 0;
        foreach (self::ARMS[$mp] as $bing) {
            $id = self::wuQiBianHao($bing['name'], $bing['id']);
            if ($id <= 0) {
                continue;
            }
            if (self::yiYou($pid, $id)) {
                $qi++;
                continue;
            }
            if ($bao->faDaoJu($pid, $id, '1', 'menpai_arm:' . $mp) !== 'ok') {
                continue;
            }
            $ming = $bao->wuPinMing($id);
            $o[] = '得到' . ($ming !== '' ? $ming : $bing['name']) . 'x1';
            $qi++;
        }

        return ['wen' => $o, 'qi' => $qi];
    }

    private static function yiYou(int $pid, int $itemId): bool
    {
        try {
            $cha = Database::pdo(ConnectionKind::Game)->prepare('SELECT id FROM player_item WHERE player_id = ? AND item_id = ? LIMIT 1');
            $cha->execute([$pid, $itemId]);

            return $cha->fetchColumn() !== false;
        } catch (\Throwable) {
            return false;
        }
    }

    private static function menpaiNow(int $pid): int
    {
        $wen = 'ache/' . $pid . '/zt.ini';
        if (class_exists('DbIniStore', false) && \DbIniStore::isFile($wen)) {
            $mp = (int) (new \iniFile($wen))->getItem('玩家信息', '门派');
            if (self::hasMenpai($mp)) {
                return $mp;
            }
        }
        try {
            $cha = Database::pdo(ConnectionKind::Game)->prepare('SELECT menpai FROM player_char WHERE player_id = ? LIMIT 1');
            $cha->execute([$pid]);
            $mp = $cha->fetchColumn();

            return $mp === false ? 0 : (int) $mp;
        } catch (\Throwable) {
            return 0;
        }
    }

    private static function yiArms(int $pid): bool
    {
        try {
            $cha = Database::pdo(ConnectionKind::Game)->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
            $cha->execute([$pid, 'menpai_tong10']);

            return (string) $cha->fetchColumn() === '1';
        } catch (\Throwable) {
            return false;
        }
    }

    private static function jiArms(int $pid): void
    {
        try {
            Database::pdo(ConnectionKind::Game)->prepare(
                'INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)'
            )->execute([$pid, 'menpai_tong10', '1']);
        } catch (\Throwable $e) {
            error_log('menpai arm mark: ' . $e->getMessage());
        }
    }

    private static function youLie(string $lie): bool
    {
        static $you = [];
        if (array_key_exists($lie, $you)) {
            return $you[$lie];
        }
        try {
            $cha = Database::pdo(ConnectionKind::Game)->query('SHOW COLUMNS FROM item_def');
            $you[$lie] = false;
            if ($cha !== false) {
                foreach ($cha->fetchAll() as $hang) {
                    if (($hang['Field'] ?? '') === $lie) {
                        $you[$lie] = true;
                        break;
                    }
                }
            }
        } catch (\Throwable) {
            $you[$lie] = false;
        }

        return $you[$lie];
    }

    private static function buWuQi(string $name, int $legacy): int
    {
        $zhuang = self::zhuangBei($legacy);
        if ($zhuang === null || (string) $zhuang['name'] !== $name) {
            return 0;
        }
        $kind = '';
        foreach (self::ARMS as $dui) {
            foreach ($dui as $bing) {
                if ($bing['name'] === $name) {
                    $kind = $bing['kind'];
                }
            }
        }
        try {
            $db = Database::pdo(ConnectionKind::Game);
            $cao = 1;
            try {
                $zhao = $db->prepare('SELECT slot_id FROM item_def WHERE category_id = 1 AND slot_id > 0 AND name LIKE ? LIMIT 1');
                $zhao->execute(['%' . $kind . '%']);
                $youCao = $zhao->fetchColumn();
                if ($youCao !== false && (int) $youCao > 0) {
                    $cao = (int) $youCao;
                }
            } catch (\Throwable) {
                $cao = 1;
            }
            $lie = [
                'name' => $name,
                'category_id' => 1,
                'slot_id' => $cao,
                'type_text' => $kind,
                'sub_type' => $kind,
                'description' => (string) $zhuang['desc'],
                'weight' => (int) $zhuang['weight'],
                'level_req' => (int) $zhuang['level'],
                'bind' => (int) $zhuang['bind'] === 1 ? 1 : 0,
                'bind_type' => 1,
                'trade_type' => 1,
                'price' => (int) $zhuang['price'],
                'stackable' => 0,
                'max_stack' => 1,
                'usable' => 0,
                'consume_on_use' => 0,
                'can_sell' => 1,
                'can_drop' => 1,
                'enabled' => 1,
                'base_holes' => 0,
            ];
            if (self::youLie('legacy_id')) {
                $lie['legacy_id'] = $legacy;
            }
            $yong = [];
            foreach ($lie as $k => $v) {
                if (self::youLie($k)) {
                    $yong[$k] = $v;
                }
            }
            if (!isset($yong['name'])) {
                return 0;
            }
            $lan = array_keys($yong);
            $wen = 'INSERT INTO item_def (' . implode(',', $lan) . ') VALUES (' . implode(',', array_fill(0, count($lan), '?')) . ')';
            $db->prepare($wen)->execute(array_values($yong));
            $id = (int) $db->lastInsertId();
            if ($id <= 0) {
                return 0;
            }
            self::xieShuXing($id, $zhuang);

            return $id;
        } catch (\Throwable $e) {
            error_log('menpai arm create: ' . $e->getMessage());

            return 0;
        }
    }

    /** @return array<string, int|string>|null */
    private static function zhuangBei(int $id): ?array
    {
        $wen = \Hxxy\Config\AppConfig::playRoot() . '/Item/data/equipment.php';
        if (!is_file($wen)) {
            return null;
        }
        $biao = include $wen;
        if (!is_array($biao) || !isset($biao[$id]) || !is_array($biao[$id])) {
            return null;
        }

        return $biao[$id];
    }

    /** @param array<string, int|string> $zhuang */
    private static function xieShuXing(int $id, array $zhuang): void
    {
        $dui = [
            'hp' => 'hp', 'atk' => 'atk', 'matk' => 'matk', 'def' => 'def',
            'atk_ice' => 'ice_atk', 'atk_fire' => 'fire_atk', 'atk_thunder' => 'thunder_atk',
            'def_ice' => 'ice_def', 'def_fire' => 'fire_def', 'def_thunder' => 'thunder_def',
        ];
        try {
            $db = Database::pdo(ConnectionKind::Game);
            $xie = $db->prepare('INSERT INTO item_attr (item_id, attr_key, min_val, max_val) VALUES (?, ?, ?, ?)');
            foreach ($dui as $jian => $yuan) {
                $shu = (int) ($zhuang[$yuan] ?? 0);
                if ($shu === 0) {
                    continue;
                }
                $xie->execute([$id, $jian, $shu, $shu]);
            }
        } catch (\Throwable $e) {
            error_log('menpai arm attr: ' . $e->getMessage());
        }
    }
}

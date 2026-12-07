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
        ],
        2 => [
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '提督'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '小龙神'],
        ],
        4 => [
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '小天师'],
            ['min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '真人'],
        ],
    ];

    /** @var array<int, array{text:string,items:string,skills:array<int,string>}> */
    private const KIT = [
        4 => [
            'text' => '你已经成功拜入菩提方寸山门下！成为了一名方寸山道士！灵台方寸，斜月三星，这是师门给你的一点礼物，希望你为了方寸山的壮大多多努力！',
            'items' => '9414:1,9415:1,9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [105 => '谈笑', 106 => '勇斗'],
        ],
        2 => [
            'text' => '你已经成功拜入东海龙宫门下！成为了一名龙宫虾兵！这是师门给你的一点礼物，希望你为了龙宫的壮大多多努力！',
            'items' => '9421:1,9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [103 => '风波', 104 => '风叉'],
        ],
        1 => [
            'text' => '你已经成功拜入大唐将军府门下！成为了一名将军府兵勇！这是师门给你的一点礼物，希望你为了将军府的壮大多多努力！',
            'items' => '9422:1,9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [101 => '灵蛇', 102 => '拔草'],
        ],
        3 => [
            'text' => '你已经成功拜入昆仑月宫门下！成为了一名月宫仙子！这是师门给你的一点礼物，希望你为了月宫的壮大多多努力！',
            'items' => '9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [13 => '迷魂心法', 14 => '回梦心法'],
        ],
        5 => [
            'text' => '你已经成功拜入南海普陀山门下！成为了一名普陀山和尚！这是师门给你的一点礼物，希望你为了普陀山的壮大多多努力！',
            'items' => '9416:1,9417:1,9418:1,9419:1,9420:1',
            'skills' => [9 => '佛光普度', 10 => '如来神掌'],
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
            $bao->faDaoJu($pid, $id, (string) $n, 'menpai:' . $mp);
            $o[] = '得到' . $bao->wuPinMing($id) . 'x' . $n;
        }
        $ji = SkillService::kai();
        foreach ($k['skills'] as $id => $n) {
            if ($ji->xue($pid, (int) $id)) {
                $o[] = '学会了' . $n;
            }
        }

        return $o;
    }
}

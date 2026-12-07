<?php

declare(strict_types=1);

namespace Hxxy\Player;

use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use PDO;

/**
 * 背包。列表、详情、使用、丢弃，以及银两商店的买入、卖出、回购，都从这里走。
 */
final class BagService
{
    use BagDongzuo;
    use ShopDongzuo;
    use BagJiu;

    public const PAGE_SIZE = 20;

    /** @var list<int> */
    private const CAT_ORDER = [1, 2, 3, 6, 4, 5];

    public function __construct(private readonly PDO $youxi)
    {
    }

    public static function kai(): self
    {
        return new self(Database::pdo(ConnectionKind::Game));
    }

    /**
     * 身上的物品，含挂牌中的。分类 0 是全部。关键字按名字筛选。
     *
     * @return list<PlayerItem>
     */
    public function getBagList(int $playerId, int $category = 0, string $keyword = ''): array
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return [];
        }
        $sql = 'SELECT p.id, p.player_id, p.item_id, p.location, p.qty, p.enhance_lv, p.holes, p.max_holes,
                       p.refine_lv, p.bound, p.use_count, p.special_json, p.item_level, p.locked,
                       d.name, d.color, d.category_id, d.slot_id, d.weight, d.usable, d.stackable,
                       d.level_req, d.effect_type, d.batch_use, d.can_refine, d.can_drop, d.can_sell,
                       d.price, d.trade_type, d.gem_target, d.bind_type, d.max_use, d.grade_text,
                       d.extra_lines, d.set_id, d.punch_holes,
                       (SELECT COUNT(*) FROM player_item_gem g WHERE g.player_item_id = p.id) AS gem_count
                FROM player_item p
                JOIN item_def d ON d.id = p.item_id
                WHERE p.player_id = ? AND p.location IN (\'bag\', \'listing\') AND p.qty > 0';
        $canshu = [$playerId];
        if ($category > 0) {
            $sql .= ' AND d.category_id = ?';
            $canshu[] = $category;
        }
        $sql .= ' ORDER BY p.created_at, p.id';
        $cha = $this->youxi->prepare($sql);
        $cha->execute($canshu);
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $wu = PlayerItem::fromRow($hang);
            if ($keyword !== '' && !str_contains($wu->name, $keyword)) {
                continue;
            }
            $lie[] = $wu;
        }

        return $lie;
    }

    /**
     * 按这次请求拼出背包页。从场景进来时沿用上次的分类和页码。
     *
     * @param array<string,mixed> $get
     * @param array<string,mixed> $post
     */
    public function du(int $playerId, array $get, array $post): BagYe
    {
        $keyword = isset($post['kw']) ? trim((string) $post['kw']) : '';
        $npc = (int) ($GLOBALS['npcc'] ?? 0);
        $xin = !isset($get['pg']) && !isset($get['bagcat']) && $npc === 0 && $keyword === '';
        [$jiye, $jifen] = $this->jiyi($playerId);
        if (isset($get['bagcat'])) {
            $fenlei = (int) $get['bagcat'];
        } else {
            $fenlei = $npc;
        }
        $fenleiming = $this->fenlei();
        if ($fenlei !== 0 && !isset($fenleiming[$fenlei])) {
            $fenlei = 0;
        }
        if ($xin) {
            $fenlei = isset($fenleiming[$jifen]) || $jifen === 0 ? $jifen : 0;
        }
        $quanbu = $this->getBagList($playerId, $fenlei, $keyword);
        $zong = count($quanbu);
        $yeshu = max(1, (int) ceil($zong / self::PAGE_SIZE));
        $ye = isset($get['pg']) ? (int) $get['pg'] : ($xin ? $jiye : 1);
        if ($ye < 1) {
            $ye = 1;
        }
        if ($ye > $yeshu) {
            $ye = $yeshu;
        }
        if ($zong === 0) {
            $ye = 1;
        }
        $this->jiyiXie($playerId, $ye, $fenlei);
        $qishi = ($ye - 1) * self::PAGE_SIZE;
        $dangqian = array_slice($quanbu, $qishi, self::PAGE_SIZE);
        [$beibao, $cangku] = $this->fuzhong($playerId);
        [$beibaoShang, $cangkuShang] = $this->rongliang($playerId);

        return new BagYe(
            $this->yinliang($playerId),
            $beibao,
            $beibaoShang,
            $cangku,
            $cangkuShang,
            $fenlei,
            $keyword,
            $this->biaoti($fenlei, $fenleiming),
            $this->kong($fenlei, $fenleiming),
            $dangqian,
            $ye,
            $yeshu,
            $zong,
            $fenleiming,
        );
    }

    /** @return array<int,string> */
    public function fenlei(): array
    {
        $cha = $this->youxi->query('SELECT id, name FROM item_category ORDER BY sort, id');
        $ming = [];
        if ($cha !== false) {
            foreach ($cha->fetchAll() as $hang) {
                if (is_array($hang)) {
                    $ming[(int) $hang['id']] = (string) $hang['name'];
                }
            }
        }

        return $ming;
    }

    /** @return list<int> */
    public static function fenleiShunxu(): array
    {
        return self::CAT_ORDER;
    }

    private function yinliang(int $playerId): string
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return '0两';
        }
        $cha = $this->youxi->prepare('SELECT bbyl FROM all_yl WHERE wjid = ? LIMIT 1');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();
        $shu = is_array($hang) ? (string) ($hang['bbyl'] ?? '0') : '0';

        return $this->yinliangWen($shu);
    }

    /** @return array{0:int,1:int} */
    private function fuzhong(int $playerId): array
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return [0, 0];
        }
        $cha = $this->youxi->prepare(
            'SELECT COALESCE(SUM(p.qty * d.weight), 0) AS w
             FROM player_item p JOIN item_def d ON d.id = p.item_id
             WHERE p.player_id = ? AND p.location IN (\'bag\', \'listing\')'
        );
        $cha->execute([$playerId]);
        $bei = $cha->fetch();
        $cha = $this->youxi->prepare(
            'SELECT COALESCE(SUM(p.qty * d.weight), 0) AS w
             FROM player_item p JOIN item_def d ON d.id = p.item_id
             WHERE p.player_id = ? AND p.location = \'warehouse\''
        );
        $cha->execute([$playerId]);
        $cang = $cha->fetch();

        return [
            is_array($bei) ? (int) $bei['w'] : 0,
            is_array($cang) ? (int) $cang['w'] : 0,
        ];
    }

    /** @return array{0:int,1:int} */
    private function rongliang(int $playerId): array
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!class_exists('iniFile', false) || !\DbIniStore::fileExists($wenjian)) {
            return [0, 0];
        }
        $ini = new \iniFile($wenjian);

        return [
            (int) $ini->getItem('玩家信息', '背包容量'),
            (int) $ini->getItem('玩家信息', '仓库容量'),
        ];
    }

    /** @return array{0:int,1:int} */
    private function jiyi(int $playerId): array
    {
        $wenjian = 'ache/' . $playerId . '/yl.ini';
        if (!class_exists('iniFile', false) || !\DbIniStore::fileExists($wenjian)) {
            return [1, 0];
        }
        $ini = new \iniFile($wenjian);
        $ye = (int) $ini->getItem('背包页面', '页码');
        $fen = (int) $ini->getItem('背包页面', '分类');

        return [$ye < 1 ? 1 : $ye, $fen < 0 ? 0 : $fen];
    }

    private function jiyiXie(int $playerId, int $ye, int $fenlei): void
    {
        $wenjian = 'ache/' . $playerId . '/yl.ini';
        if (!class_exists('iniFile', false) || !\DbIniStore::fileExists($wenjian)) {
            return;
        }
        $ini = new \iniFile($wenjian);
        $ini->updItem('背包页面', ['页码' => $ye, '分类' => $fenlei]);
    }

    /** @param array<int,string> $ming */
    private function biaoti(int $fenlei, array $ming): string
    {
        if ($fenlei === 0) {
            return '物品';
        }
        if ($fenlei === 1) {
            return '装备';
        }
        if ($fenlei === 5) {
            return '其它物品';
        }

        return $ming[$fenlei] ?? '物品';
    }

    /** @param array<int,string> $ming */
    private function kong(int $fenlei, array $ming): string
    {
        if ($fenlei === 0) {
            return '物品';
        }
        if ($fenlei === 5) {
            return '其它物品';
        }

        return $ming[$fenlei] ?? '物品';
    }

    private function yinliangWen(string $shu): string
    {
        $s = ltrim(preg_replace('/\D/', '', $shu) ?? '', '0');
        if ($s === '') {
            return '0两';
        }
        $n = strlen($s);
        $liang = (int) substr($s, max(0, $n - 4));
        $wan = $n > 4 ? (int) substr($s, max(0, $n - 8), min(4, $n - 4)) : 0;
        $yi = $n > 8 ? (int) substr($s, max(0, $n - 12), min(4, $n - 8)) : 0;
        $zhao = $n > 12 ? ltrim(substr($s, 0, $n - 12), '0') : '';
        if ($zhao !== '') {
            $wen = $zhao . '兆' . $yi . '亿' . $wan . '万' . $liang;
        } elseif ($yi > 0) {
            $wen = $yi . '亿' . $wan . '万' . $liang;
        } elseif ($wan > 0) {
            $wen = $wan . '万' . $liang;
        } else {
            $wen = (string) $liang;
        }

        return $wen . '两';
    }

    /** 战斗结算要用的同一条连接、同一把锁。事务由调用方开关。 */
    public function suoWan(int $playerId): bool
    {
        return $this->suo($playerId);
    }

    public function jieWan(int $playerId): void
    {
        $this->jiesuo($playerId);
    }

    public function kaiShiWu(): void
    {
        $this->youxi->beginTransaction();
    }

    public function tiJiaoWu(): void
    {
        $this->youxi->commit();
    }

    public function cheHuiWu(): void
    {
        if ($this->youxi->inTransaction()) {
            $this->youxi->rollBack();
        }
    }

    public function lianJie(): PDO
    {
        return $this->youxi;
    }

    /** @return array{ok:bool,up:int,level:int,exp:string,bag:int} */
    public function faJingYan(int $playerId, string $jingYan): array
    {
        return $this->jiaJingyan($playerId, $jingYan, 0, false);
    }

    public function faDaoJu(int $playerId, int $itemId, string $shuLiang, string $yuanYin): string
    {
        return $this->faWu($playerId, $itemId, $shuLiang, $yuanYin);
    }

    public function kouWuPin(int $playerId, int $itemId, string $shuLiang, string $yuanYin): bool
    {
        return $this->kouWuPinNei($playerId, $itemId, $shuLiang, $yuanYin);
    }

    /** @return array{ok:bool,up:int,level:int,exp:string,bag:int} */
    public function faJingYanXian(int $playerId, string $jingYan, int $zuiDuo, bool $diuYu): array
    {
        return $this->jiaJingyan($playerId, $jingYan, $zuiDuo, $diuYu);
    }

    /**
     * 新手任务按当前经验发奖：普通环节仍最多升一级，里程碑可补足到指定等级。
     * @return array{ok:bool,up:int,level:int,exp:string,bag:int,granted?:string}
     */
    public function faJingYanJieDuan(int $playerId, int $jingYan, int $min, int $max, int $carry): array
    {
        return $this->jiaJingyan($playerId, (string) $jingYan, $min > 0 ? 0 : 1, $min === 0, [
            'min' => $min, 'max' => $max, 'carry' => $carry,
        ]);
    }

    public function faYinLiang(int $playerId, string $bian): bool
    {
        return $this->gaiYinliang($playerId, $bian);
    }

    public function xieJingYan(int $playerId, int $dengJi, string $jingYan, int $beiBao): void
    {
        $this->xieDengji($playerId, $dengJi, $jingYan, $beiBao);
    }

    public function wuPinMing(int $itemId): string
    {
        return $this->wuMing($itemId);
    }

    /** 再放进这么多负重会不会超过背包容量。0 不算超。口径和商店买入相同。 */
    public function fuZhongBuGou(int $playerId, string $zaiJia): bool
    {
        return $this->chaoZhong($playerId, $zaiJia);
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Faction;

use Hxxy\Player\BagDongzuo;
use Hxxy\Player\BagService;
use PDO;

/**
 * 阵营奖励兑换。扣贡献、灵气、银两、材料，和发货在同一把背包锁、同一笔事务里。
 */
trait CampShang
{
    public const CHANG_AN_YIN = '200000';

    public const YI = '500000000';

    /** @var array<string,array{gei:string,shu:int,wu?:array<string,int>,gong?:string,yin?:string,ling?:string,ri?:string,riShang?:int}> */
    public const TONG = [
        'camp_ex_lingshibao' => ['gei' => '〖灵石包〗', 'shu' => 1, 'wu' => ['〖金豆〗' => 1]],
        'camp_ex_xiaobao' => ['gei' => '〖小灵石包〗', 'shu' => 1, 'ling' => '150'],
        'camp_ex_mohua' => ['gei' => '【魔化石】', 'shu' => 1, 'ling' => '400'],
        'camp_ex_yellow' => ['gei' => '【黄色记忆卷轴】', 'shu' => 1, 'gong' => '20000', 'yin' => '10000000'],
        'camp_ex_defp' => ['gei' => '〖防御强化精魄〗', 'shu' => 1, 'ling' => '100000'],
        'camp_ex_hpp' => ['gei' => '〖生命强化精魄〗', 'shu' => 1, 'ling' => '100000'],
        'camp_ex_atkp' => ['gei' => '〖物攻强化精魄〗', 'shu' => 1, 'ling' => '120000'],
        'camp_ex_matkp' => ['gei' => '〖魔攻强化精魄〗', 'shu' => 1, 'ling' => '120000'],
        'camp_ex_ruyi' => ['gei' => '〖如意石〗', 'shu' => 1, 'ling' => '350000'],
        'camp_ex_exp50' => ['gei' => '〖五万法宝经验卷轴〗', 'shu' => 1, 'ling' => '350000'],
        'camp_ex_xunyao' => ['gei' => '〖寻妖令〗', 'shu' => 1, 'ling' => '80000'],
        'camp_ex_jieqi' => ['gei' => '〖截气珠〗', 'shu' => 1, 'ling' => '80000'],
        'camp_ex_chanqi' => ['gei' => '〖阐气珠〗', 'shu' => 1, 'ling' => '80000'],
        'camp_ex_xuanyuan' => ['gei' => '〖轩辕石〗', 'shu' => 1, 'ling' => '80000'],
        'camp_ex_yongheng' => ['gei' => '【永恒之心】', 'shu' => 1, 'ling' => '5000000'],
        'camp_ex_fuqi' => ['gei' => '【十五万夫妻声望卷轴】', 'shu' => 1, 'ling' => '5000000', 'ri' => 'camp_fuqi', 'riShang' => 10],
        'camp_ex_lqbox' => ['gei' => '〖充满灵气的灵气石召唤箱〗', 'shu' => 1, 'ling' => '150000000'],
        'camp_ex_tiandao' => ['gei' => '【天道飞升丹】', 'shu' => 1, 'wu' => ['〖灵石〗' => 488]],
        'camp_ex_due' => ['gei' => '【渡厄丹(119)】', 'shu' => 1, 'wu' => ['〖灵石〗' => 5388]],
        'camp_ex_dan_lei_atk' => ['gei' => '〖雷灵丹（攻）〗', 'shu' => 1, 'wu' => ['〖灵丹碎片〗' => 5]],
        'camp_ex_dan_huo_atk' => ['gei' => '〖火灵丹（攻）〗', 'shu' => 1, 'wu' => ['〖灵丹碎片〗' => 5]],
        'camp_ex_dan_bing_atk' => ['gei' => '〖冰灵丹（攻）〗', 'shu' => 1, 'wu' => ['〖灵丹碎片〗' => 5]],
        'camp_ex_dan_lei_def' => ['gei' => '〖雷灵丹（防）〗', 'shu' => 1, 'wu' => ['〖灵丹碎片〗' => 10]],
        'camp_ex_dan_huo_def' => ['gei' => '〖火灵丹（防）〗', 'shu' => 1, 'wu' => ['〖灵丹碎片〗' => 10]],
        'camp_ex_dan_bing_def' => ['gei' => '〖冰灵丹（防）〗', 'shu' => 1, 'wu' => ['〖灵丹碎片〗' => 10]],
    ];

    public function keDui(string $ying, string $dian, int $dtx, int $dty): bool
    {
        if ($ying !== '阐教' && $ying !== '截教') {
            return false;
        }
        if ($dian !== '' && $dian !== $ying) {
            return false;
        }
        if ($dtx === 420) {
            $dtx = 105;
            $dty = 5;
        } elseif ($dtx === 421) {
            $dtx = 105;
            $dty = 17;
        }
        if ($dtx === 105 && $dty === 5) {
            return $ying === '阐教';
        }
        if ($dtx === 105 && $dty === 17) {
            return $ying === '截教';
        }

        return true;
    }

    /** @return list<array{id:string,wen:string,zui:bool}> */
    public function shangDan(string $ying): array
    {
        $lie = [
            ['id' => 'camp_ex_tp_cac', 'wen' => '长安城 （20万两）', 'zui' => false],
            ['id' => 'camp_ex_pass', 'wen' => '免费领取【副本通行证】(99级以上，每日一次)', 'zui' => false],
            ['id' => 'camp_ex_lingshibao', 'wen' => '兑换〖灵石包〗(〖金豆〗x1)', 'zui' => false],
        ];
        foreach (self::TONG as $id => $fang) {
            if ($id === 'camp_ex_lingshibao') {
                continue;
            }
            if ($id === 'camp_ex_yellow') {
                $lie[] = ['id' => $id, 'wen' => '购买【黄色记忆卷轴】（20000阵营贡献值，1000万银两）', 'zui' => false];
                continue;
            }
            if (!isset($fang['ling'])) {
                $lie[] = ['id' => $id, 'wen' => $this->danWen($fang), 'zui' => false];
                continue;
            }
            $lie[] = ['id' => $id, 'wen' => '兑换' . $fang['gei'] . '(' . $fang['ling'] . '点灵气)', 'zui' => true];
        }
        foreach ($this->faBao($ying) as $id => $fang) {
            $lie[] = ['id' => $id, 'wen' => $fang['wen'], 'zui' => false];
        }
        foreach ($this->zuoQi($ying) as $id => $fang) {
            $lie[] = ['id' => $id, 'wen' => $fang['wen'], 'zui' => false];
        }

        return $lie;
    }

    public function duiHuan(int $playerId, string $id, int $dtx, int $dty): CangJieguo
    {
        $zui = false;
        if (str_ends_with($id, '_batch_max')) {
            $id = substr($id, 0, -10);
            $zui = true;
        } elseif (str_contains($id, '_batch')) {
            return $this->jie(false, 'cuo', '批量兑换请用最大兑换。这一下没有扣东西。');
        }
        if (str_starts_with($id, 'camp_ex_gem_')) {
            return $this->jie(false, 'wu', '兑换消耗未见，没有扣除。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $id, $dtx, $dty, $zui): CangJieguo {
            $db = $dai->lianJie();
            $ying = $this->kv($db, $playerId, 'camp');
            if (!$this->keDui($ying, '', $dtx, $dty)) {
                return $this->jie(false, 'quan', '您的条件不符合！没有扣除。');
            }
            if ($id === 'camp_ex_tp_cac') {
                if (!$dai->faYinLiang($playerId, '-' . self::CHANG_AN_YIN)) {
                    return $this->jie(false, 'shao', '请带上足够银两。银两没有扣除。');
                }
                $dai->tiJiaoWu();

                return $this->jie(true, 'chuan', '已扣除20万两。');
            }
            if ($id === 'camp_ex_pass') {
                $ji = $db->prepare('SELECT level FROM player_char WHERE player_id = ? FOR UPDATE');
                $ji->execute([$playerId]);
                if ((int) $ji->fetchColumn() < 99) {
                    return $this->jie(false, 'quan', '您的条件不符合！通行证没有发。');
                }
                if ($this->kv($db, $playerId, 'camp_pass_day') === $this->jinTian()) {
                    return $this->jie(false, 'yi', '您的条件不符合！今天已经领过，通行证没有再发。');
                }
                $hao = $this->wuHao($db, '【副本通行证】');
                if ($hao <= 0 || $dai->faDaoJu($playerId, $hao, '1', 'camp_pass') !== 'ok') {
                    return $this->jie(false, 'man', '通行证没有发，也没有改领取记录。');
                }
                $this->xie($db, $playerId, 'camp_pass_day', $this->jinTian());
                $dai->tiJiaoWu();

                return $this->jie(true, 'ok', '得到【副本通行证】x1');
            }
            $fang = $this->fangAn($ying)[$id] ?? null;
            if ($fang === null) {
                return $this->jie(false, 'cuo', '您的条件不符合！没有扣除。');
            }
            $ci = 1;
            if ($zui) {
                if (!isset($fang['ling'])) {
                    return $this->jie(false, 'cuo', '这一项不能按最大兑换。没有扣除。');
                }
                $you = $this->shu($this->kv($db, $playerId, 'fb_emsy_lingqi'));
                $ci = (int) $this->chu($you, $fang['ling']);
                if (isset($fang['riShang'])) {
                    $yiYong = $this->riShu($db, $playerId, (string) $fang['ri']);
                    $ci = min($ci, max(0, (int) $fang['riShang'] - $yiYong));
                }
                $ci = min($ci, 10000);
                if ($ci < 1) {
                    return $this->jie(false, 'shao', '灵气或今日次数不够，没有扣除。');
                }
            }
            if (isset($fang['riShang']) && !$zui) {
                $yiYong = $this->riShu($db, $playerId, (string) $fang['ri']);
                if ($yiYong >= (int) $fang['riShang']) {
                    return $this->jie(false, 'yi', '今日次数已满，没有扣除。');
                }
            }
            $hao = [];
            $hao[$fang['gei']] = $this->wuHao($db, $fang['gei']);
            foreach ($fang['wu'] ?? [] as $ming => $shu) {
                $hao[$ming] = $this->wuHao($db, $ming);
                if ($hao[$ming] <= 0) {
                    return $this->jie(false, 'wu', '缺少物品【' . $ming . '】的编号，没有扣除。');
                }
            }
            if ($hao[$fang['gei']] <= 0) {
                return $this->jie(false, 'wu', '缺少物品【' . $fang['gei'] . '】的编号，没有扣除。');
            }
            foreach ($fang['wu'] ?? [] as $ming => $shu) {
                if (!$dai->kouWuPin($playerId, $hao[$ming], (string) ($shu * $ci), 'camp_shop')) {
                    return $this->jie(false, 'shao', '材料不够，没有扣除。');
                }
            }
            if (isset($fang['yin'])) {
                $yin = $this->cheng($fang['yin'], $ci);
                if (!$dai->faYinLiang($playerId, '-' . $yin)) {
                    return $this->jie(false, 'shao', '银两不足，材料没有扣除。');
                }
            }
            if (isset($fang['gong'])) {
                $hua = $this->cheng($fang['gong'], $ci);
                $you = $this->shu($this->kv($db, $playerId, 'camp_gx'));
                if (!BagDongzuo::gou($you, $hua)) {
                    return $this->jie(false, 'shao', '阵营贡献不够，没有扣除。');
                }
                $this->xie($db, $playerId, 'camp_gx', $this->jian($you, $hua));
            }
            if (isset($fang['ling'])) {
                $hua = $this->cheng($fang['ling'], $ci);
                $you = $this->shu($this->kv($db, $playerId, 'fb_emsy_lingqi'));
                if (!BagDongzuo::gou($you, $hua)) {
                    return $this->jie(false, 'shao', '灵气不够，没有扣除。');
                }
                $this->xie($db, $playerId, 'fb_emsy_lingqi', $this->jian($you, $hua));
            }
            if ($dai->faDaoJu($playerId, $hao[$fang['gei']], (string) ((int) $fang['shu'] * $ci), 'camp_shop') !== 'ok') {
                return $this->jie(false, 'man', '背包放不下，材料、银两、贡献和灵气都没有扣除。');
            }
            if (isset($fang['ri'])) {
                $yong = $this->riShu($db, $playerId, (string) $fang['ri']) + $ci;
                $this->xie($db, $playerId, (string) $fang['ri'] . '_day', $this->jinTian());
                $this->xie($db, $playerId, (string) $fang['ri'] . '_n', (string) $yong);
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '得到' . $fang['gei'] . 'x' . ((int) $fang['shu'] * $ci));
        });
    }

    public function duLing(int $playerId): string
    {
        $cha = $this->dai->lianJie()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ?');
        $cha->execute([$playerId, 'fb_emsy_lingqi']);
        $v = $cha->fetchColumn();

        return $this->shu(is_string($v) ? $v : '');
    }

    /** @param array{gei:string,shu:int,wu?:array<string,int>,gong?:string,yin?:string,ling?:string} $fang */
    private function danWen(array $fang): string
    {
        $wen = '兑换' . $fang['gei'];
        if (isset($fang['wu'])) {
            $duan = [];
            foreach ($fang['wu'] as $ming => $shu) {
                $duan[] = $ming . 'x' . $shu;
            }
            $wen .= ' (' . implode('，', $duan) . ')';
        }

        return $wen;
    }

    /** @return array<string,array{gei:string,shu:int,wen:string,wu?:array<string,int>,yin?:string}> */
    private function faBao(string $ying): array
    {
        if ($ying === '阐教') {
            return [
                'camp_ex_fb_jian' => ['gei' => '【仙灵剑】', 'shu' => 1, 'yin' => self::YI, 'wen' => '【仙灵剑】 （5E银两）'],
                'camp_ex_fb_dao' => ['gei' => '【灵道剑】', 'shu' => 1, 'wu' => ['【仙灵剑】' => 1, '〖灵石〗' => 5], 'wen' => '【灵道剑】 （【仙灵剑】x1+〖灵石〗x5）'],
                'camp_ex_fb_up1' => ['gei' => '【碧玉火云阵】', 'shu' => 1, 'wu' => ['【灵道剑】' => 1, '〖灵石〗' => 88, '五彩羽毛' => 77], 'wen' => '【灵道剑】升级为【碧玉火云阵】(〖灵石〗x88，五彩羽毛x77)'],
                'camp_ex_fb_up2' => ['gei' => '【无极破神丁】', 'shu' => 1, 'wu' => ['【碧玉火云阵】' => 1, '〖灵石〗' => 288], 'wen' => '【碧玉火云阵】升级为【无极破神丁】(〖灵石〗x288)'],
                'camp_ex_fb_up3' => ['gei' => '【三宝玉如意】', 'shu' => 1, 'wu' => ['【无极破神丁】' => 1, '〖灵石〗' => 666], 'wen' => '【无极破神丁】升级为【三宝玉如意】(〖灵石〗x666)'],
                'camp_ex_fb_up4' => ['gei' => '【落宝金钱(1级)】', 'shu' => 1, 'wu' => ['【三宝玉如意】' => 1, '〖灵石〗' => 666], 'yin' => self::YI, 'wen' => '【三宝玉如意】升级为【落宝金钱(1级)】(5亿银两，〖灵石〗x666)'],
            ];
        }

        return [
            'camp_ex_fb_jian' => ['gei' => '【魔爆剑】', 'shu' => 1, 'yin' => self::YI, 'wen' => '【魔爆剑】 （5E银两）'],
            'camp_ex_fb_dao' => ['gei' => '【魔魂盾】', 'shu' => 1, 'wu' => ['【魔爆剑】' => 1, '〖灵石〗' => 5], 'wen' => '【魔魂盾】 （【魔爆剑】x1+〖灵石〗x5）'],
            'camp_ex_fb_up1' => ['gei' => '【七彩灵鸿幡】', 'shu' => 1, 'wu' => ['【魔魂盾】' => 1, '〖灵石〗' => 88, '五彩羽毛' => 77], 'wen' => '【魔魂盾】升级为【七彩灵鸿幡】(〖灵石〗x88，五彩羽毛x77)'],
            'camp_ex_fb_up2' => ['gei' => '【紫罗星天】', 'shu' => 1, 'wu' => ['【七彩灵鸿幡】' => 1, '〖灵石〗' => 288], 'wen' => '【七彩灵鸿幡】升级为【紫罗星天】(〖灵石〗x288)'],
            'camp_ex_fb_up3' => ['gei' => '【血色月晶轮】', 'shu' => 1, 'wu' => ['【紫罗星天】' => 1, '〖灵石〗' => 666], 'wen' => '【紫罗星天】升级为【血色月晶轮】(〖灵石〗x666)'],
            'camp_ex_fb_up4' => ['gei' => '【打神金砖(1级)】', 'shu' => 1, 'wu' => ['【血色月晶轮】' => 1, '〖灵石〗' => 666], 'yin' => self::YI, 'wen' => '【血色月晶轮】升级为【打神金砖(1级)】(5亿银两，〖灵石〗x666)'],
        ];
    }

    /** @return array<string,array{gei:string,shu:int,wen:string,wu:array<string,int>}> */
    private function zuoQi(string $ying): array
    {
        if ($ying === '阐教') {
            return [
                'camp_ex_mt_0' => ['gei' => '【白鹤】', 'shu' => 1, 'wu' => ['〖妖气石〗' => 2, '〖灵石〗' => 15], 'wen' => '兑换【白鹤】 （初级坐骑，〖妖气石〗x2，〖灵石〗x15）'],
                'camp_ex_mt_1' => ['gei' => '【仙鹤】', 'shu' => 1, 'wu' => ['【白鹤】' => 1, '〖灵石〗' => 75], 'wen' => '【白鹤】升级为【仙鹤】(〖灵石〗x75)'],
                'camp_ex_mt_2' => ['gei' => '【金毛吼】', 'shu' => 1, 'wu' => ['【仙鹤】' => 1, '〖灵石〗' => 288], 'wen' => '【仙鹤】升级为【金毛吼】(〖灵石〗x288)'],
                'camp_ex_mt_3' => ['gei' => '【碧水金睛兽】', 'shu' => 1, 'wu' => ['【金毛吼】' => 1, '〖灵石〗' => 1000], 'wen' => '【金毛吼】升级为【碧水金睛兽】(〖灵石〗x1000)'],
                'camp_ex_mt_4' => ['gei' => '【五爪金龙】', 'shu' => 1, 'wu' => ['【碧水金睛兽】' => 1, '〖灵石〗' => 3000], 'wen' => '【碧水金睛兽】升级为【五爪金龙】(〖灵石〗x3000)'],
            ];
        }

        return [
            'camp_ex_mt_0' => ['gei' => '【花斑豹】', 'shu' => 1, 'wu' => ['〖妖气石〗' => 2, '〖灵石〗' => 15], 'wen' => '兑换【花斑豹】 （初级坐骑，〖妖气石〗x2，〖灵石〗x15）'],
            'camp_ex_mt_1' => ['gei' => '【金钱豹】', 'shu' => 1, 'wu' => ['【花斑豹】' => 1, '〖灵石〗' => 75], 'wen' => '【花斑豹】升级为【金钱豹】(〖灵石〗x75)'],
            'camp_ex_mt_2' => ['gei' => '【独角兽】', 'shu' => 1, 'wu' => ['【金钱豹】' => 1, '〖灵石〗' => 288], 'wen' => '【金钱豹】升级为【独角兽】(〖灵石〗x288)'],
            'camp_ex_mt_3' => ['gei' => '【墨角玉麒麟】', 'shu' => 1, 'wu' => ['【独角兽】' => 1, '〖灵石〗' => 1000], 'wen' => '【独角兽】升级为【墨角玉麒麟】(〖灵石〗x1000)'],
            'camp_ex_mt_4' => ['gei' => '【五爪金龙】', 'shu' => 1, 'wu' => ['【墨角玉麒麟】' => 1, '〖灵石〗' => 3000], 'wen' => '【墨角玉麒麟】升级为【五爪金龙】(〖灵石〗x3000)'],
        ];
    }

    /** @return array<string,array{gei:string,shu:int,wu?:array<string,int>,gong?:string,yin?:string,ling?:string,ri?:string,riShang?:int,wen?:string}> */
    private function fangAn(string $ying): array
    {
        $lie = self::TONG;
        foreach ($this->faBao($ying) as $id => $fang) {
            unset($fang['wen']);
            $lie[$id] = $fang;
        }
        foreach ($this->zuoQi($ying) as $id => $fang) {
            unset($fang['wen']);
            $lie[$id] = $fang;
        }

        return $lie;
    }

    private function wuHao(PDO $db, string $ming): int
    {
        $cha = $db->prepare('SELECT id FROM item_def WHERE name = ? ORDER BY id ASC LIMIT 1');
        $cha->execute([$ming]);
        $id = $cha->fetchColumn();

        return $id === false ? 0 : (int) $id;
    }

    private function riShu(PDO $db, int $playerId, string $ri): int
    {
        if ($this->kv($db, $playerId, $ri . '_day') !== $this->jinTian()) {
            return 0;
        }

        return (int) $this->kv($db, $playerId, $ri . '_n');
    }

    private function jinTian(): string
    {
        $qu = date_default_timezone_get();
        if ($qu !== 'Asia/Shanghai') {
            return (new DateTime('now', new DateTimeZone('Asia/Shanghai')))->format('Y-m-d');
        }

        return date('Y-m-d');
    }

    private function cheng(string $a, int $ci): string
    {
        $a = $this->shu($a);
        $out = '0';
        for ($i = 0; $i < $ci; $i++) {
            $out = $this->jia($out, $a);
        }

        return $out;
    }

    private function chu(string $a, string $b): string
    {
        $a = $this->shu($a);
        $b = $this->shu($b);
        if ($b === '0' || !BagDongzuo::gou($a, $b)) {
            return '0';
        }
        $shang = '';
        $yu = '0';
        $chang = strlen($a);
        for ($i = 0; $i < $chang; $i++) {
            $yu = $this->shu($yu . $a[$i]);
            $wei = 0;
            while ($wei < 10 && BagDongzuo::gou($yu, $b)) {
                $yu = $this->jian($yu, $b);
                $wei++;
            }
            $shang .= (string) $wei;
        }

        return $this->shu($shang);
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Attribute;

/**
 * 人物面板。只做加减乘除。
 *
 * 门派系数乘在等级项上，+300、+200 在乘号外面。
 * 龙宫攻击系数是 3，写成 (等级+1)×(等级+2)×3+300。
 * 不读写任何缓存文件。调用方自己把结果交还给旧页面。
 */
final class AttributeService
{
    /**
     * 血系数、攻击系数、防御系数、魔攻系数。
     * 蓝全部门派同一条式子，不放在这里。
     *
     * @var array<int, array{xue:int, gong:int, fang:int, mo:int}>
     */
    public const MEN = [
        1 => ['xue' => 2, 'gong' => 4, 'fang' => 2, 'mo' => 3],
        2 => ['xue' => 2, 'gong' => 3, 'fang' => 3, 'mo' => 3],
        3 => ['xue' => 4, 'gong' => 3, 'fang' => 2, 'mo' => 3],
        4 => ['xue' => 2, 'gong' => 3, 'fang' => 2, 'mo' => 4],
        5 => ['xue' => 3, 'gong' => 3, 'fang' => 2, 'mo' => 4],
        0 => ['xue' => 2, 'gong' => 3, 'fang' => 2, 'mo' => 3],
    ];

    public static function kai(): self
    {
        return new self();
    }

    /**
     * 门派底数。0 和无门派用同一套系数，1 到 5 是五个门派。
     *
     * @return array{hp:float, mp:float, atk:float, def:float, matk:float}
     */
    public function diShu(int $dengJi, int $menPai): array
    {
        $xi = self::MEN[$menPai] ?? self::MEN[0];
        $deng = $dengJi;

        return [
            'hp' => (float) (($deng + 15) * ($deng + 15) * $xi['xue']),
            'mp' => (float) ceil(($deng + 30) * ($deng + 20) / 4),
            'atk' => (float) (($deng + 1) * ($deng + 2) * $xi['gong'] + 300),
            'def' => (float) (($deng + 1) * ($deng + 1) * $xi['fang'] + 200),
            'matk' => (float) (($deng + 1) * ($deng + 2) * $xi['mo'] + 300),
        ];
    }

    /**
     * 底数加上每一路加成，得到和状态页同一套键。
     *
     * $jia 里用到的键：dan、tou、zhuang、xiu、tao、xing、jiaju 是固定值，
     * jiajuBai 是家具百分比，cai 是财神，dui 是站岗和组队的百分比，
     * deng 是等级，zhong 是重伤，kuoJu、kuoZhuang 是暴击命中这一类。
     * 国家加成不在这里，留给调用方加到返回的数组上。
     *
     * @param array{hp:float|int, mp:float|int, atk:float|int, def:float|int, matk:float|int} $di
     * @param array<string, mixed> $jia
     * @return array<string, float|int>
     */
    public function suan(array $di, array $jia): array
    {
        $deng = (int) ($jia['deng'] ?? 1);
        if ($deng < 1) {
            $deng = 1;
        }
        $dan = $this->dai($jia, 'dan');
        $tou = $this->dai($jia, 'tou');
        $zhuang = $this->dai($jia, 'zhuang');
        $xiu = $this->dai($jia, 'xiu');
        $tao = $this->dai($jia, 'tao');
        $xing = $this->dai($jia, 'xing');
        $ju = $this->dai($jia, 'jiaju');
        $bai = $this->dai($jia, 'jiajuBai');
        $cai = $this->dai($jia, 'cai');
        $dui = $this->dai($jia, 'dui');

        $jiChu = [
            'hp' => (float) $di['hp'] + $dan['hp'] + $tou['hp'] + $zhuang['hp'] + $xiu['hp'] + $tao['hp'] + $xing['hp'],
            'mp' => (float) $di['mp'] + $dan['mp'],
            'atk' => (float) $di['atk'] + $dan['atk'] + $tou['atk'] + $zhuang['atk'] + $xiu['atk'] + $tao['atk'] + $xing['atk'],
            'matk' => (float) $di['matk'] + $dan['matk'] + $tou['matk'] + $zhuang['matk'] + $xiu['matk'] + $tao['matk'] + $xing['matk'],
            'def' => (float) $di['def'] + $dan['def'] + $tou['def'] + $zhuang['def'] + $xiu['def'] + $tao['def'] + $xing['def'],
            'atk_ice' => $deng + $zhuang['atk_ice'] + $tao['atk_ice'] + $xing['atk_ice'],
            'atk_fire' => $deng + $zhuang['atk_fire'] + $tao['atk_fire'] + $xing['atk_fire'],
            'atk_thunder' => $deng + $zhuang['atk_thunder'] + $tao['atk_thunder'] + $xing['atk_thunder'],
            'def_ice' => $deng + $zhuang['def_ice'] + $tao['def_ice'] + $xing['def_ice'],
            'def_fire' => $deng + $zhuang['def_fire'] + $tao['def_fire'] + $xing['def_fire'],
            'def_thunder' => $deng + $zhuang['def_thunder'] + $tao['def_thunder'] + $xing['def_thunder'],
        ];
        foreach ($bai as $jian => $zhi) {
            if (!isset($jiChu[$jian]) || $zhi == 0.0) {
                continue;
            }
            $ju[$jian] += $jiChu[$jian] * $zhi / 100;
        }

        $xue = $jiChu['hp'] + $ju['hp'] + $cai['hp'];
        $lan = (float) $di['mp'] + $dan['mp'] + $ju['mp'];
        $gong = $jiChu['atk'] + $ju['atk'] + $cai['atk'];
        $mo = $jiChu['matk'] + $ju['matk'] + $cai['matk'];
        $fang = $jiChu['def'] + $ju['def'] + $cai['def'];
        if ($dui['atk'] != 0.0) {
            $gong = (int) round($gong * (1 + $dui['atk'] / 100));
            $mo = (int) round($mo * (1 + $dui['atk'] / 100));
        }
        if ($dui['def'] != 0.0) {
            $fang = (int) round($fang * (1 + $dui['def'] / 100));
        }

        $mian = [
            '血' => $xue,
            '蓝' => $lan,
            '攻击' => ceil($gong / 1.3),
            'max攻击' => $gong,
            '防御' => ceil($fang / 1.3),
            'max防御' => $fang,
            '魔攻' => ceil($mo / 1.3),
            'max魔攻' => $mo,
            '冰攻' => $jiChu['atk_ice'] + $ju['atk_ice'],
            '火攻' => $jiChu['atk_fire'] + $ju['atk_fire'],
            '雷攻' => $jiChu['atk_thunder'] + $ju['atk_thunder'],
            '冰防' => $jiChu['def_ice'] + $ju['def_ice'],
            '火防' => $jiChu['def_fire'] + $ju['def_fire'],
            '雷防' => $jiChu['def_thunder'] + $ju['def_thunder'],
            '重伤' => max(0, min(100, (int) ($jia['zhong'] ?? 0))),
            '等级' => $deng,
        ];
        $this->kuo($mian, $this->dai($jia, 'kuoJu'), true);
        $this->kuo($mian, $this->dai($jia, 'kuoZhuang'), false);

        return $mian;
    }

    /** @param array<string, mixed> $jia @return array<string, float> */
    private function dai(array $jia, string $ming): array
    {
        $kong = [
            'hp' => 0.0, 'mp' => 0.0, 'atk' => 0.0, 'matk' => 0.0, 'def' => 0.0,
            'atk_ice' => 0.0, 'atk_fire' => 0.0, 'atk_thunder' => 0.0,
            'def_ice' => 0.0, 'def_fire' => 0.0, 'def_thunder' => 0.0,
            '暴击' => 0.0, '暴击伤害' => 0.0, '闪避' => 0.0, '命中' => 0.0,
            '抗暴' => 0.0, '吸血' => 0.0, '独立攻击' => 0.0, '独立防御' => 0.0, '速度' => 0.0,
            '暴击_pct' => 0.0, '暴击伤害_pct' => 0.0, '闪避_pct' => 0.0, '命中_pct' => 0.0,
            '抗暴_pct' => 0.0, '吸血_pct' => 0.0, '独立攻击_pct' => 0.0, '独立防御_pct' => 0.0, '速度_pct' => 0.0,
        ];
        $yuan = $jia[$ming] ?? null;
        if (!is_array($yuan)) {
            return $kong;
        }
        foreach ($yuan as $jian => $zhi) {
            $kong[(string) $jian] = (float) $zhi;
        }

        return $kong;
    }

    /**
     * @param array<string, float|int> $mian
     * @param array<string, float> $jia
     */
    private function kuo(array &$mian, array $jia, bool $yongBai): void
    {
        $biao = ['暴击', '暴击伤害', '闪避', '命中', '抗暴', '吸血', '独立攻击', '独立防御', '速度'];
        foreach ($biao as $ming) {
            $ping = $jia[$ming] ?? 0.0;
            $bai = $yongBai ? ($jia[$ming . '_pct'] ?? 0.0) : 0.0;
            if ($ping == 0.0 && $bai == 0.0) {
                continue;
            }
            $yiYou = isset($mian[$ming]) ? (float) $mian[$ming] : 0.0;
            $mian[$ming] = $yiYou + $ping + ($yiYou * $bai / 100);
        }
    }
}

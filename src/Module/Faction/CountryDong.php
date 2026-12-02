<?php

declare(strict_types=1);

namespace Hxxy\Module\Faction;

use Hxxy\Player\BagDongzuo;
use Hxxy\Player\BagService;
use PDO;

/**
 * 设施、修炼、耀石和攻城申请。挂在 CountryStore 上，沿用同一把背包锁和同一笔事务。
 */
trait CountryDong
{
    /** @var array<string,array<int,array{yi:int,gem:int,crystal:int,glaze:int,wood:int,stone:int}>> */
    public const SHE = [
        'flag' => [
            1 => ['yi' => 100, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 30, 'stone' => 30],
            2 => ['yi' => 300, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 80, 'stone' => 80],
            3 => ['yi' => 800, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 200, 'stone' => 200],
            4 => ['yi' => 1600, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 400, 'stone' => 400],
            5 => ['yi' => 3200, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 600, 'stone' => 600],
        ],
        'statue' => [
            1 => ['yi' => 500, 'gem' => 80, 'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 100],
            2 => ['yi' => 1500, 'gem' => 300, 'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 300],
            3 => ['yi' => 3000, 'gem' => 800, 'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 800],
            4 => ['yi' => 5000, 'gem' => 1600, 'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 1600],
            5 => ['yi' => 6400, 'gem' => 2600, 'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 2600],
        ],
        'shield' => [
            1 => ['yi' => 300, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 80, 'stone' => 80],
            2 => ['yi' => 800, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 200, 'stone' => 200],
            3 => ['yi' => 1600, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 350, 'stone' => 350],
            4 => ['yi' => 2400, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 450, 'stone' => 450],
            5 => ['yi' => 3200, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 600, 'stone' => 600],
        ],
    ];

    /** @var array<string,array{ming:string,hp:int,yi:int,wood:int,stone:int}> */
    public const CAO = [
        'fort_red' => ['ming' => '红色广场', 'hp' => 500000, 'yi' => 500, 'wood' => 100, 'stone' => 100],
        'fort_orange' => ['ming' => '橙色广场', 'hp' => 1000000, 'yi' => 1000, 'wood' => 200, 'stone' => 200],
        'fort_yellow' => ['ming' => '黄色广场', 'hp' => 1800000, 'yi' => 2000, 'wood' => 350, 'stone' => 350],
        'fort_green' => ['ming' => '绿色广场', 'hp' => 3000000, 'yi' => 3500, 'wood' => 500, 'stone' => 500],
        'fort_blue' => ['ming' => '蓝色广场', 'hp' => 5000000, 'yi' => 5000, 'wood' => 800, 'stone' => 800],
    ];

    /** @var array<string,array{0:int,1:int,2:string,3:int,4:string}> */
    public const YAO_SHENG = [
        'copper' => [10212, 3, '500000000', 10209, '铜耀石'],
        'silver' => [10209, 3, '1000000000', 10211, '银耀石'],
        'gold' => [10211, 3, '2000000000', 535422, '金耀石'],
        'diamond' => [535422, 3, '4000000000', 10210, '钻耀石'],
        'courage' => [10210, 3, '8000000000', 535423, '勇气耀石'],
        'warrior' => [535423, 3, '16000000000', 535424, '勇士耀石'],
        'brave' => [535424, 3, '32000000000', 535425, '勇者耀石'],
        'master' => [535425, 3, '64000000000', 10208, '宗师耀石'],
        'royal' => [10208, 3, '128000000000', 535426, '王族耀石'],
        'emperor' => [535426, 3, '256000000000', 9572, '皇族耀石'],
    ];

    /** @var array<string,array{0:int,1:string,2:string}> */
    public const YAO_HUI = [
        'gold' => [535422, '27000000000', '金耀石'],
        'diamond' => [10210, '81000000000', '钻耀石'],
        'courage' => [535423, '243000000000', '勇气耀石'],
        'warrior' => [535424, '729000000000', '勇士耀石'],
        'brave' => [535425, '2187000000000', '勇者耀石'],
        'master' => [10208, '6561000000000', '宗师耀石'],
        'royal' => [535426, '19683000000000', '王族耀石'],
        'emperor' => [9572, '59049000000000', '皇族耀石'],
    ];

    public static function yinYi(int $yi): string
    {
        return max(0, $yi) . '00000000';
    }

    public static function xiuFei(int $yiYou, int $dian): int
    {
        $fei = 0;
        $dian = max(0, $dian);
        for ($i = 1; $i <= $dian; $i++) {
            $fei += 9 + $yiYou + $i;
        }

        return $fei;
    }

    public static function xiuYiHua(int $n): int
    {
        $n = max(0, $n);

        return $n * 9 + intdiv($n * ($n + 1), 2);
    }

    public static function zhanTai(int $zhouJi, ?int $shi = null): string
    {
        $shi = $shi ?? time();
        if ((int) date('N', $shi) !== $zhouJi) {
            return 'idle';
        }
        $ke = (int) date('H', $shi) * 100 + (int) date('i', $shi);
        if ($ke < 2025) {
            return 'apply';
        }
        if ($ke <= 2100) {
            return 'battle';
        }

        return 'closed';
    }

    public static function zhouMing(int $n): string
    {
        return [1 => '周一', 2 => '周二', 3 => '周三', 4 => '周四', 5 => '周五', 6 => '周六', 7 => '周日'][$n] ?? '';
    }

    /** @param array<string,mixed> $guo */
    public static function caoXia(array $guo): string
    {
        foreach (array_keys(self::CAO) as $jian) {
            if ((int) ($guo[$jian] ?? 0) <= 0) {
                return $jian;
            }
        }

        return '';
    }

    /** @return array{yi:int,gem:int,crystal:int,glaze:int,wood:int,stone:int}|null */
    public static function sheFei(string $jian, int $xiaYi): ?array
    {
        if (isset(self::SHE[$jian][$xiaYi])) {
            return self::SHE[$jian][$xiaYi];
        }
        if ($xiaYi === 1 && isset(self::CAO[$jian])) {
            $cao = self::CAO[$jian];

            return ['yi' => $cao['yi'], 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => $cao['wood'], 'stone' => $cao['stone']];
        }

        return null;
    }

    public static function sheXiao(string $jian, int $ji): string
    {
        if ($jian === 'flag') {
            $zhi = [0, 200, 500, 800, 1200, 1700];

            return $ji > 0 ? '领取祝福后1小时内冰/火/雷攻 +' . $zhi[min(5, $ji)] : '尚未安放';
        }
        if ($jian === 'statue') {
            $zhi = [0 => [0, 0], 1 => [80000, 68000], 2 => [240000, 204000], 3 => [560000, 476000], 4 => [960000, 816000], 5 => [1600000, 1360000]];
            if ($ji <= 0) {
                return '尚未安放';
            }

            return '国民永久物攻 +' . $zhi[$ji][0] . '，魔攻 +' . $zhi[$ji][1];
        }
        if ($jian === 'shield') {
            $zhi = [0, 100000, 300000, 700000, 1200000, 2000000];

            return $ji > 0 ? '国民永久防御 +' . $zhi[min(5, $ji)] : '尚未安放';
        }
        if (isset(self::CAO[$jian])) {
            return $ji > 0 ? '国民永久HP +' . self::CAO[$jian]['hp'] : '尚未建设';
        }

        return '';
    }

    public static function feiWen(array $fei): string
    {
        $duan = [];
        if ((int) $fei['yi'] > 0) {
            $duan[] = self::yinYi((int) $fei['yi']) . '两';
        }
        foreach (['gem' => '宝石', 'crystal' => '水晶', 'glaze' => '琉璃', 'wood' => '木头', 'stone' => '石头'] as $jian => $ming) {
            if ((int) ($fei[$jian] ?? 0) > 0) {
                $duan[] = $ming . ' x' . (int) $fei[$jian];
            }
        }

        return $duan === [] ? '已满级' : implode('、', $duan);
    }

    public function shengJi(int $playerId, string $jian): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $jian): CangJieguo {
            $wo = $this->wo($dai->lianJie(), $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if ($wo['role'] !== 'monarch') {
                return $this->jie(false, 'quan', '只有君主可以升级国家设施。');
            }
            $xia = 1;
            $lie = '';
            if (isset(self::SHE[$jian])) {
                $lie = $jian . '_lv';
                $dang = (int) $wo[$lie];
                if ($dang >= 5) {
                    return $this->jie(false, 'man', '该设施已满级。');
                }
                $xia = $dang + 1;
            } elseif (isset(self::CAO[$jian])) {
                $gai = self::caoXia($wo);
                if ($gai === '') {
                    return $this->jie(false, 'man', '操场已经全部建成。');
                }
                if ($jian !== $gai) {
                    return $this->jie(false, 'xu', '操场必须逐级建设，当前应先建设' . self::CAO[$gai]['ming'] . '。');
                }
                $lie = $jian;
            } else {
                return $this->jie(false, 'cuo', '设施不存在。');
            }
            $fei = self::sheFei($jian, $xia);
            if ($fei === null) {
                return $this->jie(false, 'cuo', '升级数据异常。');
            }
            $yin = self::yinYi((int) $fei['yi']);
            foreach (['gem', 'crystal', 'glaze', 'wood', 'stone'] as $cai) {
                if ((int) $fei[$cai] > 0 && (int) $wo[$cai] < (int) $fei[$cai]) {
                    return $this->jie(false, 'shao', '国家资源不足：' . self::CAI[$cai]['ming'] . ' 需要 ' . (int) $fei[$cai] . '，现有 ' . (int) $wo[$cai] . '。没有扣除。');
                }
            }
            if (!BagDongzuo::gou($this->shuZi((string) $wo['silver']), $yin)) {
                return $this->jie(false, 'shao', '国家银两不足，没有扣除。');
            }
            $set = ['silver = silver - ?'];
            $zhi = [$yin];
            $tiao = ['id = ?', 'silver >= ?'];
            $hou = [(int) $wo['id'], $yin];
            foreach (['gem', 'crystal', 'glaze', 'wood', 'stone'] as $cai) {
                if ((int) $fei[$cai] <= 0) {
                    continue;
                }
                $set[] = $cai . ' = ' . $cai . ' - ?';
                $zhi[] = (int) $fei[$cai];
                $tiao[] = $cai . ' >= ?';
                $hou[] = (int) $fei[$cai];
            }
            if (isset(self::SHE[$jian])) {
                $set[] = $lie . ' = ?';
                $zhi[] = $xia;
                $tiao[] = $lie . ' = ?';
                $hou[] = $xia - 1;
            } else {
                $set[] = $lie . ' = 1';
                $tiao[] = $lie . ' = 0';
            }
            $geng = $dai->lianJie()->prepare('UPDATE country_nation SET ' . implode(', ', $set) . ' WHERE ' . implode(' AND ', $tiao));
            $geng->execute(array_merge($zhi, $hou));
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'mang', '升级没有写成，国家资源没有扣除。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '设施升级成功！' . self::sheXiao($jian, $xia), (int) $wo['id']);
        });
    }

    public function lingQi(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            $ji = (int) $wo['flag_lv'];
            if ($ji <= 0) {
                return $this->jie(false, 'wu', '国家尚未安放大地战旗。');
            }
            if (!$this->jiRi($db, $playerId, 'flag')) {
                return $this->jie(false, 'yi', '今天已经领取过战旗祝福了。');
            }
            $zhi = [0, 200, 500, 800, 1200, 1700][min(5, $ji)];
            $this->jiFu($db, $playerId, 'flag', 3600, $zhi);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '你领取了大地战旗祝福：1小时内冰/火/雷攻 +' . $zhi . '。');
        });
    }

    public function moBai(int $playerId, string $jue): CangJieguo
    {
        $lan = ['monarch' => 'monarch_id', 'vice' => 'vice_id', 'legion' => 'legion_id'];
        if (!isset($lan[$jue])) {
            return $this->jie(false, 'cuo', '膜拜对象不存在。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $jue, $lan): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if ((int) $wo[$lan[$jue]] <= 0) {
                return $this->jie(false, 'wu', '该位置暂时虚位以待。');
            }
            if (!$this->jiRi($db, $playerId, 'worship_' . $jue)) {
                return $this->jie(false, 'yi', '今天已经膜拜过了。');
            }
            if ($jue === 'monarch') {
                $this->jiFu($db, $playerId, 'worship_monarch', 3600, 5);
                $wen = '膜拜君主成功：1小时内攻击、防御 +5%。';
            } elseif ($jue === 'vice') {
                $this->jiFu($db, $playerId, 'worship_vice', 3600, 10);
                $wen = '膜拜副君主成功：1小时内血量 +10%。';
            } else {
                $this->jiFu($db, $playerId, 'worship_legion', 3600, 5);
                $wen = '膜拜军团长成功：1小时内暴击、抗暴、命中、闪避 +5%，吸血 +2%。';
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', $wen);
        });
    }

    public function xiuLian(int $playerId, string $lei, int $dian): CangJieguo
    {
        $lie = ['hp' => 'hp_pts', 'def' => 'def_pts', 'atk' => 'atk_pts', 'matk' => 'matk_pts'];
        if (!isset($lie[$lei])) {
            return $this->jie(false, 'cuo', '修炼类型不存在。');
        }
        $lan = $lie[$lei];

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $lei, $dian, $lan): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            $hang = $this->xiuSuo($db, $playerId);
            $he = (int) $hang['hp_pts'] + (int) $hang['def_pts'] + (int) $hang['atk_pts'] + (int) $hang['matk_pts'];
            if ($he >= 500) {
                return $this->jie(false, 'man', '修炼点数已达到上限500点。');
            }
            $dian = max(1, min($dian, 500 - $he));
            $fei = self::xiuFei($he, $dian);
            if ((int) $wo['reputation'] < $fei) {
                return $this->jie(false, 'shao', '国家声望不足，需要 ' . $fei . ' 点。没有扣除。');
            }
            $geng = $db->prepare('UPDATE country_nation SET reputation = reputation - ? WHERE id = ? AND reputation >= ?');
            $geng->execute([$fei, (int) $wo['id'], $fei]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'shao', '国家声望不足，没有扣除。');
            }
            $db->prepare("UPDATE country_train SET {$lan} = {$lan} + ? WHERE player_id = ?")->execute([$dian, $playerId]);
            $dai->tiJiaoWu();
            $ming = ['hp' => '血之赐福', 'def' => '防之赐福', 'atk' => '攻之赐福', 'matk' => '魔之赐福'][$lei];

            return $this->jie(true, 'ok', '修炼成功：' . $ming . ' +' . $dian . ' 点，消耗国家声望 ' . $fei . ' 点。');
        });
    }

    public function chongZhi(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            $hang = $this->xiuSuo($db, $playerId);
            $he = (int) $hang['hp_pts'] + (int) $hang['def_pts'] + (int) $hang['atk_pts'] + (int) $hang['matk_pts'];
            if ($he <= 0) {
                return $this->jie(false, 'wu', '你还没有分配修炼赐福点。');
            }
            if (!$dai->kouWuPin($playerId, self::JIN_LONG, '1', 'country_train_reset')) {
                return $this->jie(false, 'shao', '重置需要【金龙之息】x1，物品没有被扣掉。');
            }
            $tui = self::xiuYiHua($he);
            $db->prepare('UPDATE country_nation SET reputation = reputation + ? WHERE id = ?')->execute([$tui, (int) $wo['id']]);
            $db->prepare('DELETE FROM country_train WHERE player_id = ?')->execute([$playerId]);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '已重置修炼赐福点，返还国家声望 ' . $tui . ' 点。');
        });
    }

    public function xuanXin(int $playerId, string $lei): CangJieguo
    {
        $ming = ['atk' => '攻之心', 'matk' => '魔之心', 'hp' => '血之心', 'def' => '防之心'];
        if (!isset($ming[$lei])) {
            return $this->jie(false, 'cuo', '之心类型不存在。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $lei, $ming): CangJieguo {
            $db = $dai->lianJie();
            if ($this->xiuHe($db, $playerId) < 100) {
                return $this->jie(false, 'shao', '点满100点修炼后，才能选择之心。');
            }
            if ($this->kvSuo($db, $playerId, 'country_train_heart_type') !== '') {
                return $this->jie(false, 'yi', '你已经选择过之心，不能重复选择。');
            }
            $this->kvSuo($db, $playerId, 'country_train_heart_stage');
            $this->kvXie($db, $playerId, 'country_train_heart_type', $lei);
            $this->kvXie($db, $playerId, 'country_train_heart_stage', '1');
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '已选择' . $ming[$lei] . '。');
        });
    }

    public function shengXin(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            $lei = $this->kvSuo($db, $playerId, 'country_train_heart_type');
            $jie = (int) $this->kvSuo($db, $playerId, 'country_train_heart_stage');
            if ($lei === '') {
                return $this->jie(false, 'wu', '请先点满100点并选择之心。');
            }
            if ($jie >= 3) {
                return $this->jie(false, 'man', '已经升级到之魂，无法继续升级。');
            }
            $he = $this->xiuHe($db, $playerId);
            $xia = $he >= 500 ? 3 : ($he >= 300 ? 2 : 0);
            if ($xia === 0) {
                return $this->jie(false, 'shao', '点满300点后，才能将之心升级为之福。');
            }
            if ($jie >= $xia) {
                return $this->jie(false, 'shao', '当前修炼点数还不够继续升级。');
            }
            $this->kvXie($db, $playerId, 'country_train_heart_stage', (string) $xia);
            $dai->tiJiaoWu();
            $zi = ['atk' => '攻', 'matk' => '魔', 'hp' => '血', 'def' => '防'][$lei] ?? '';
            $dang = [2 => '之福', 3 => '之魂'][$xia];

            return $this->jie(true, 'ok', '已升级为' . $zi . $dang . '。');
        });
    }

    public function yaoShi(int $playerId, string $dong): CangJieguo
    {
        $duan = explode(':', $dong);
        $zuo = $duan[1] ?? '';

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $duan, $zuo): CangJieguo {
            $db = $dai->lianJie();
            if ($this->wo($db, $playerId) === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if ($zuo === 'buy') {
                return $this->yaoMai($dai, $playerId, (string) ($duan[2] ?? 'silver'), max(1, (int) ($duan[3] ?? 1)));
            }
            if ($zuo === 'up') {
                return $this->yaoSheng($dai, $playerId, (string) ($duan[2] ?? ''), max(1, min(1000000, (int) ($duan[3] ?? 1))));
            }
            if ($zuo === 'recycle') {
                return $this->yaoHui($dai, $playerId, (string) ($duan[2] ?? ''));
            }

            return $this->jie(false, 'cuo', '操作不存在。');
        });
    }

    public function shenQing(int $playerId, int $chengId, string $bian): CangJieguo
    {
        $bian = $bian === 'defend' ? 'defend' : 'attack';

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $chengId, $bian): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if ($wo['role'] !== 'monarch' && $wo['role'] !== 'vice') {
                return $this->jie(false, 'quan', '只有君主或副君主可以提交攻城/守城申请。');
            }
            $cheng = $db->prepare('SELECT * FROM country_war_city WHERE id = ? FOR UPDATE');
            $cheng->execute([$chengId]);
            $hang = $cheng->fetch();
            if (!is_array($hang)) {
                return $this->jie(false, 'wu', '城战目标不存在。');
            }
            $chuang = self::zhanChuang($hang);
            if ($chuang !== '') {
                return $this->jie(false, 'shi', $chuang);
            }
            if ((int) $hang['owner_country_id'] > 0 && (int) $hang['owner_country_id'] === (int) $wo['id']) {
                return $this->jie(false, 'shou', '本国是该城守城方，无需提交申请。');
            }
            if ($bian === 'defend' && (int) $hang['owner_country_id'] === 0) {
                return $this->jie(false, 'wu', '该城尚未被占领，无需协助守城；请直接申请攻城。');
            }
            $zhou = self::zhouJian();
            $yi = $db->prepare('SELECT id FROM country_war_apply WHERE city_id = ? AND country_id = ? AND week_key = ? FOR UPDATE');
            $yi->execute([$chengId, (int) $wo['id'], $zhou]);
            if ($yi->fetch()) {
                return $this->jie(false, 'yi', '本周已经提交过该城的申请了。');
            }
            if (!$dai->kouWuPin($playerId, self::XUAN_TIE, (string) self::SHEN_LING, 'country_war_apply')) {
                return $this->jie(false, 'shao', '每次申请需要递交5个玄铁令，令牌没有扣除。');
            }
            $db->prepare('INSERT INTO country_war_apply (city_id, country_id, side, week_key, created_at) VALUES (?, ?, ?, ?, ?)')
                ->execute([$chengId, (int) $wo['id'], $bian, $zhou, date('Y-m-d H:i:s')]);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '已提交【' . $hang['name'] . '】' . ($bian === 'attack' ? '攻城' : '协助守城') . '申请，消耗玄铁令5个。', $chengId);
        });
    }

    public function keJin(int $playerId, int $chengId): CangJieguo
    {
        $wo = $this->kan($playerId);
        if ($wo === null) {
            return $this->jie(false, 'wu', '你还没有国家。');
        }
        $cha = $this->dai->lianJie()->prepare('SELECT * FROM country_war_city WHERE id = ?');
        $cha->execute([$chengId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return $this->jie(false, 'wu', '城战目标不存在。');
        }
        if (self::zhanTai((int) $hang['weekday']) !== 'battle') {
            return $this->jie(false, 'shi', self::zhanWen($hang) . '，当前不能进入战场。');
        }
        if ((int) $hang['owner_country_id'] === (int) $wo['id']) {
            return $this->jie(true, 'ok', '已进入【' . $hang['name'] . '】攻城战场入口通道。', $chengId);
        }
        $you = $this->dai->lianJie()->prepare('SELECT id FROM country_war_apply WHERE city_id = ? AND country_id = ? AND week_key = ?');
        $you->execute([$chengId, (int) $wo['id'], self::zhouJian()]);
        if (!$you->fetch()) {
            return $this->jie(false, 'wu', '本国既不是守城方，也没有通过本周攻城/协助守城申请。');
        }

        return $this->jie(true, 'ok', '已进入【' . $hang['name'] . '】攻城战场入口通道。', $chengId);
    }

    public function lingRen(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            if ($this->wo($db, $playerId) === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            $ri = date('Ymd');
            $cha = $db->prepare('SELECT player_id FROM country_task WHERE player_id = ? AND day = ? FOR UPDATE');
            $cha->execute([$playerId, $ri]);
            if ($cha->fetch()) {
                return $this->jie(false, 'yi', '你今天已经领取过攻城/守城任务了。');
            }
            $db->prepare('INSERT INTO country_task (player_id, day, progress, target, claimed, updated_at) VALUES (?, ?, 0, 5, 0, ?)')
                ->execute([$playerId, $ri, date('Y-m-d H:i:s')]);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '已领取攻城/守城任务：击杀5次国家神兽，完成后可领取300金豆。');
        });
    }

    public function lingRenJiang(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            $ri = date('Ymd');
            $cha = $db->prepare('SELECT progress, target, claimed FROM country_task WHERE player_id = ? AND day = ? FOR UPDATE');
            $cha->execute([$playerId, $ri]);
            $hang = $cha->fetch();
            if (!is_array($hang)) {
                return $this->jie(false, 'wu', '你还没有领取任务。');
            }
            if ((int) $hang['claimed'] === 1) {
                return $this->jie(false, 'yi', '任务奖励已经领取过了。');
            }
            if ((int) $hang['progress'] < (int) $hang['target']) {
                return $this->jie(false, 'shao', '任务尚未完成：' . (int) $hang['progress'] . '/' . (int) $hang['target'] . '。');
            }
            if ($dai->faDaoJu($playerId, self::JIN_DOU, '300', 'country_task_reward') !== 'ok') {
                return $this->jie(false, 'man', '奖励发放失败，金豆没有发出。');
            }
            $geng = $db->prepare('UPDATE country_task SET claimed = 1, updated_at = ? WHERE player_id = ? AND day = ? AND claimed = 0');
            $geng->execute([date('Y-m-d H:i:s'), $playerId, $ri]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'yi', '任务奖励已经领取过了。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '任务完成，获得金豆 x300。');
        });
    }

    public function maiLong(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if ((int) $wo['reputation'] < 300) {
                return $this->jie(false, 'shao', '国家声望不足300点。没有扣除。');
            }
            $geng = $db->prepare('UPDATE country_nation SET reputation = reputation - 300 WHERE id = ? AND reputation >= 300');
            $geng->execute([(int) $wo['id']]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'shao', '国家声望不足300点。没有扣除。');
            }
            if ($dai->faDaoJu($playerId, self::HEI_LONG, '1', 'country_dragon') !== 'ok') {
                return $this->jie(false, 'man', '黑龙珠发放失败，声望没有扣除。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '已用300国家声望兑换【黑龙珠】x1。');
        });
    }

    /** @return array<string,int|string> */
    public function duXiu(int $playerId): array
    {
        $db = $this->dai->lianJie();
        $cha = $db->prepare('SELECT hp_pts, def_pts, atk_pts, matk_pts FROM country_train WHERE player_id = ?');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();
        $hp = is_array($hang) ? (int) $hang['hp_pts'] : 0;
        $fang = is_array($hang) ? (int) $hang['def_pts'] : 0;
        $gong = is_array($hang) ? (int) $hang['atk_pts'] : 0;
        $mo = is_array($hang) ? (int) $hang['matk_pts'] : 0;
        $he = $hp + $fang + $gong + $mo;
        $xin = $this->xinDu($db, $playerId, $he);

        return [
            'hp' => $hp, 'def' => $fang, 'atk' => $gong, 'matk' => $mo, 'he' => $he,
            'fei1' => $he < 500 ? self::xiuFei($he, 1) : 0,
            'fei10' => $he < 500 ? self::xiuFei($he, min(10, 500 - $he)) : 0,
            'xinLei' => $xin['lei'], 'xinJie' => $xin['jie'], 'xinKe' => $xin['ke'], 'xinMing' => $xin['ming'],
        ];
    }

    /** @return array{vip:int,shang:int,yong:int,sheng:int} */
    public function duYao(int $playerId): array
    {
        $db = $this->dai->lianJie();
        $vip = $db->prepare('SELECT vip FROM all_zt WHERE wjid = ?');
        $vip->execute([$playerId]);
        $ji = max(0, (int) $vip->fetchColumn());
        $shang = $ji * $ji + 1;
        $yongCha = $db->prepare("SELECT COALESCE(SUM(qty), 0) FROM country_claim WHERE player_id = ? AND day = ? AND kind LIKE 'yaoshi_silver%'");
        $yongCha->execute([$playerId, date('Ymd')]);
        $yong = (int) $yongCha->fetchColumn();

        return ['vip' => $ji, 'shang' => $shang, 'yong' => $yong, 'sheng' => max(0, $shang - $yong)];
    }

    /** @return list<array<string,mixed>> */
    public function shenQingLie(): array
    {
        $cha = $this->dai->lianJie()->prepare(
            'SELECT a.side, c.name AS city_name, n.name AS country_name
             FROM country_war_apply a
             JOIN country_war_city c ON c.id = a.city_id
             JOIN country_nation n ON n.id = a.country_id
             WHERE a.week_key = ? ORDER BY a.city_id, a.id'
        );
        $cha->execute([self::zhouJian()]);
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (is_array($hang)) {
                $lie[] = $hang;
            }
        }

        return $lie;
    }

    /** @return array<string,mixed>|null */
    public function duRen(int $playerId): ?array
    {
        $cha = $this->dai->lianJie()->prepare('SELECT progress, target, claimed FROM country_task WHERE player_id = ? AND day = ?');
        $cha->execute([$playerId, date('Ymd')]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @param array<string,mixed> $cheng */
    public static function zhanWen(array $cheng): string
    {
        $tai = self::zhanTai((int) ($cheng['weekday'] ?? 0));
        if ($tai === 'apply') {
            return '今日可申请（20:25截止）';
        }
        if ($tai === 'battle') {
            return '攻城进行中（20:25-21:00）';
        }
        if ($tai === 'closed') {
            return '今日攻城已结束';
        }

        return '今日不是攻城日（' . self::zhouMing((int) ($cheng['weekday'] ?? 0)) . '）';
    }

    /** @param array<string,mixed> $cheng */
    private static function zhanChuang(array $cheng): string
    {
        $tai = self::zhanTai((int) ($cheng['weekday'] ?? 0));
        $ming = (string) ($cheng['name'] ?? '');
        if ($tai === 'idle') {
            return '今日不是【' . $ming . '】攻城日（' . self::zhouMing((int) $cheng['weekday']) . '）';
        }
        if ($tai === 'battle') {
            return '今日【' . $ming . '】攻城已开始，20:25已截止申请';
        }
        if ($tai === 'closed') {
            return '今日【' . $ming . '】攻城活动已结束';
        }

        return '';
    }

    private function yaoMai(BagService $dai, int $playerId, string $fa, int $n): CangJieguo
    {
        $n = min(1000000, $n);
        $db = $dai->lianJie();
        if ($fa === 'silver') {
            $ri = $this->duYao($playerId);
            if ($n > $ri['sheng']) {
                return $this->jie(false, 'shao', '今日银两兑换上限为VIP等级平方+1，共 ' . $ri['shang'] . ' 个；已兑换 ' . $ri['yong'] . ' 个，还可兑换 ' . $ri['sheng'] . ' 个。银两没有扣除。');
            }
            $e = self::juanYinShu($n);
            if (!$dai->faYinLiang($playerId, '-' . $e)) {
                return $this->jie(false, 'shao', '银两不足，没有扣除。');
            }
            if ($dai->faDaoJu($playerId, self::TIE_YAO, (string) $n, 'country_yaoshi') !== 'ok') {
                return $this->jie(false, 'man', '铁耀石发放失败，银两没有扣除。');
            }
            $db->prepare(
                'INSERT INTO country_claim (player_id, kind, day, qty) VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE qty = qty + ?'
            )->execute([$playerId, 'yaoshi_silver', date('Ymd'), $n, $n]);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '兑换成功：铁耀石 x' . $n . '。');
        }
        if ($fa === 'bean') {
            if (!$dai->kouWuPin($playerId, self::JIN_DOU, (string) $n, 'country_yaoshi')) {
                return $this->jie(false, 'shao', '金豆不足，需要 ' . $n . ' 个。金豆没有扣除。');
            }
            if ($dai->faDaoJu($playerId, self::TIE_YAO, (string) $n, 'country_yaoshi') !== 'ok') {
                return $this->jie(false, 'man', '铁耀石发放失败，金豆没有扣除。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '兑换成功：铁耀石 x' . $n . '。');
        }

        return $this->jie(false, 'cuo', '兑换方式不存在。');
    }

    private function yaoSheng(BagService $dai, int $playerId, string $mu, int $ci): CangJieguo
    {
        if (!isset(self::YAO_SHENG[$mu])) {
            return $this->jie(false, 'cuo', '升级目标不存在。');
        }
        [$qian, $mei, $yin, $hou, $ming] = self::YAO_SHENG[$mu];
        $shu = $mei * $ci;
        $e = $this->chengShu($yin, $ci);
        if ($this->shuWuNei($dai->lianJie(), $playerId, $qian) < $shu) {
            return $this->jie(false, 'shao', '需要 ' . $shu . ' 个前置耀石。材料没有扣除。');
        }
        if (!$dai->kouWuPin($playerId, $qian, (string) $shu, 'country_yaoshi_up')) {
            return $this->jie(false, 'shao', '前置耀石扣除失败，材料没有扣除。');
        }
        if (!$dai->faYinLiang($playerId, '-' . $e)) {
            return $this->jie(false, 'shao', '银两不足，材料没有扣除。');
        }
        if ($dai->faDaoJu($playerId, $hou, (string) $ci, 'country_yaoshi_up') !== 'ok') {
            return $this->jie(false, 'man', '升级失败，材料和银两没有扣除。');
        }
        $dai->tiJiaoWu();

        return $this->jie(true, 'ok', '升级成功：获得' . $ming . ' x' . $ci . '。');
    }

    private function yaoHui(BagService $dai, int $playerId, string $mu): CangJieguo
    {
        if (!isset(self::YAO_HUI[$mu])) {
            return $this->jie(false, 'cuo', '回收对象不存在。');
        }
        [$wu, $yin, $ming] = self::YAO_HUI[$mu];
        if (!$dai->kouWuPin($playerId, $wu, '1', 'country_yaoshi_recycle')) {
            return $this->jie(false, 'shao', '你没有' . $ming . '。没有扣除。');
        }
        if (!$dai->faYinLiang($playerId, '+' . $yin)) {
            return $this->jie(false, 'mang', '银两发放失败，耀石没有扣除。');
        }
        $dai->tiJiaoWu();

        return $this->jie(true, 'ok', '已回收' . $ming . '，获得 ' . $yin . ' 两。');
    }

    private function chengShu(string $a, int $ci): string
    {
        $ci = max(0, $ci);
        if ($ci === 0) {
            return '0';
        }
        $jin = 0;
        $out = '';
        for ($i = strlen($a) - 1; $i >= 0; $i--) {
            $he = (int) $a[$i] * $ci + $jin;
            $out = (string) ($he % 10) . $out;
            $jin = intdiv($he, 10);
        }
        while ($jin > 0) {
            $out = (string) ($jin % 10) . $out;
            $jin = intdiv($jin, 10);
        }
        $out = ltrim($out, '0');

        return $out === '' ? '0' : $out;
    }

    private function jiRi(PDO $db, int $playerId, string $lei): bool
    {
        $ri = date('Ymd');
        $cha = $db->prepare('SELECT player_id FROM country_claim WHERE player_id = ? AND kind = ? AND day = ? FOR UPDATE');
        $cha->execute([$playerId, $lei, $ri]);
        if ($cha->fetch()) {
            return false;
        }
        $db->prepare('INSERT INTO country_claim (player_id, kind, day) VALUES (?, ?, ?)')->execute([$playerId, $lei, $ri]);

        return true;
    }

    private function jiFu(PDO $db, int $playerId, string $lei, int $miao, int $zhi): void
    {
        $db->prepare(
            'INSERT INTO country_buff (player_id, kind, expires_at, value) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE expires_at = VALUES(expires_at), value = VALUES(value)'
        )->execute([$playerId, $lei, time() + $miao, $zhi]);
    }

    /** @return array{hp_pts:int,def_pts:int,atk_pts:int,matk_pts:int} */
    private function xiuSuo(PDO $db, int $playerId): array
    {
        $db->prepare('INSERT INTO country_train (player_id) VALUES (?) ON DUPLICATE KEY UPDATE player_id = player_id')->execute([$playerId]);
        $cha = $db->prepare('SELECT hp_pts, def_pts, atk_pts, matk_pts FROM country_train WHERE player_id = ? FOR UPDATE');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? [
            'hp_pts' => (int) $hang['hp_pts'],
            'def_pts' => (int) $hang['def_pts'],
            'atk_pts' => (int) $hang['atk_pts'],
            'matk_pts' => (int) $hang['matk_pts'],
        ] : ['hp_pts' => 0, 'def_pts' => 0, 'atk_pts' => 0, 'matk_pts' => 0];
    }

    private function xiuHe(PDO $db, int $playerId): int
    {
        $hang = $this->xiuSuo($db, $playerId);

        return $hang['hp_pts'] + $hang['def_pts'] + $hang['atk_pts'] + $hang['matk_pts'];
    }

    /** @return array{lei:string,jie:int,ke:int,ming:string} */
    private function xinDu(PDO $db, int $playerId, int $he): array
    {
        $lei = $this->kvDu($db, $playerId, 'country_train_heart_type');
        $jie = (int) $this->kvDu($db, $playerId, 'country_train_heart_stage');
        $ke = $he >= 500 ? 3 : ($he >= 300 ? 2 : ($he >= 100 ? 1 : 0));
        if ($jie > $ke) {
            $jie = $ke;
        }
        $zi = ['atk' => '攻', 'matk' => '魔', 'hp' => '血', 'def' => '防'];
        $dang = ['', '之心', '之福', '之魂'];
        $ming = isset($zi[$lei]) ? $zi[$lei] . ($dang[$jie] ?? '') : '';

        return ['lei' => $lei, 'jie' => $jie, 'ke' => $ke, 'ming' => $ming];
    }

    private function kvDu(PDO $db, int $playerId, string $k): string
    {
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ?');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return is_string($v) ? $v : '';
    }

    private function kvSuo(PDO $db, int $playerId, string $k): string
    {
        $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
            ->execute([$playerId, $k, '']);
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? FOR UPDATE');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return $v === false ? '' : (string) $v;
    }

    private function kvXie(PDO $db, int $playerId, string $k, string $v): void
    {
        $db->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?')->execute([$v, $playerId, $k]);
    }

    private function shuZi(string $v): string
    {
        $s = ltrim(preg_replace('/\D/', '', $v) ?? '', '0');

        return $s === '' ? '0' : $s;
    }
}

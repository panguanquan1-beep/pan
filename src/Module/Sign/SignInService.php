<?php

declare(strict_types=1);

namespace Hxxy\Module\Sign;

use Hxxy\Config\AppConfig;
use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use PDO;
use Throwable;

/**
 * 每日签到、五档累计、活跃度档位。
 * 先提交跨天、跨月的清零，再在下一笔事务里核对日期和标记、发放、写已领。
 * 发放失败只回滚这一笔，当天或该档仍是未领。
 */
final class SignInService
{
    public const HUO_MEN = 35;

    /** @var list<int> */
    public const HUO_DIAN = [20, 50, 100, 200, 300, 500, 700];

    /**
     * 铁魂、打孔器、蟠桃、智慧果、练级卷已经没有了，签到只发经验和银两。
     * 比例与活跃度档位相同：1 点活跃是经验 100、银两 500。每日按签到门槛 35 点。
     */
    public const MEI_JING = 3500;

    public const MEI_YIN = 17500;

    /** @var array<int, array{tian:int, wen:string, jing:int, yin:int}> */
    public const LEI = [
        1 => ['tian' => 2, 'wen' => '2次', 'jing' => 7000, 'yin' => 35000],
        2 => ['tian' => 5, 'wen' => '5次', 'jing' => 17500, 'yin' => 87500],
        3 => ['tian' => 10, 'wen' => '10次', 'jing' => 35000, 'yin' => 175000],
        4 => ['tian' => 15, 'wen' => '15次', 'jing' => 52500, 'yin' => 262500],
        5 => ['tian' => 25, 'wen' => '25次', 'jing' => 87500, 'yin' => 437500],
    ];

    public function __construct(private readonly BagService $bao)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    /** 已存的年月和新的年月不同，就要把次数清掉。空字符串表示还没记过。 */
    public static function xinNian(string $jiu, string $xian): bool
    {
        return $jiu !== '' && $jiu !== $xian;
    }

    /** @return array<string, mixed> */
    public function mian(int $playerId): array
    {
        $kong = $this->kong();
        if (!IdService::isValidPlayerId($playerId) || !$this->bao->suoWan($playerId)) {
            return $kong;
        }
        try {
            $this->bao->kaiShiWu();
            $tai = $this->zhengLi($playerId);
            $this->bao->tiJiaoWu();

            return $tai;
        } catch (Throwable) {
            $this->bao->cheHuiWu();

            return $kong;
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    public function qian(int $playerId): SignJieguo
    {
        return $this->zuo($playerId, function (array $tai) use ($playerId): SignJieguo {
            $jin = date('Y-m-d');
            if ((string) $tai['ri'] === $jin) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'yi', [['se' => 'red', 'wen' => '对不起！你今日已经签到过了']]);
            }
            if ((int) $tai['huo'] < self::HUO_MEN) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'huo', [['se' => 'red', 'wen' => '对不起！活跃值不足35点，还不能签到']]);
            }
            $hang = [['se' => 'red', 'wen' => '恭喜你！签到成功！！']];
            $jing = $this->faJingYin($playerId, self::MEI_JING, self::MEI_YIN, $hang);
            if ($jing === null) {
                $this->bao->cheHuiWu();

                return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => '奖励发放失败，签到未生效']]);
            }
            $tai['ri'] = $jin;
            $tai['ci'] = (int) $tai['ci'] + 1;
            $tai['ym'] = date('Ym');
            $this->xieQian($playerId, $tai);
            $this->tongBu($playerId, $tai);
            $this->bao->tiJiaoWu();
            $this->jiDeng($playerId, $jing);
            $this->guangBo($playerId, '完成了每日签到任务，累计签到有豪礼相送哦！！');

            return new SignJieguo(true, 'ok', $hang);
        });
    }

    public function lingLei(int $playerId, int $dang): SignJieguo
    {
        return $this->zuo($playerId, function (array $tai, bool $gengYue) use ($playerId, $dang): SignJieguo {
            if (!isset(self::LEI[$dang])) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'wu', [['se' => 'red', 'wen' => '没有这个签到奖励']]);
            }
            if ($gengYue) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'yue', [['se' => 'red', 'wen' => '对不起！不能领取上月签到奖励（点击签到后更新）']]);
            }
            $tian = self::LEI[$dang]['tian'];
            $ling = $tai['ling'];
            if (in_array($dang, $ling, true)) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'yi', [['se' => 'red', 'wen' => '对不起！你已领取过' . $tian . '次签到奖励了']]);
            }
            if ((int) $tai['ci'] < $tian) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'cha', [['se' => 'red', 'wen' => '对不起！你的签到次数不足（差' . ($tian - (int) $tai['ci']) . '天）']]);
            }
            $hang = [['se' => 'red', 'wen' => '恭喜你！领取到了' . $tian . '次签到奖励']];
            $jing = $this->faJingYin($playerId, (int) self::LEI[$dang]['jing'], (int) self::LEI[$dang]['yin'], $hang);
            if ($jing === null) {
                $this->bao->cheHuiWu();

                return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => '奖励发放失败，尚未领取']]);
            }
            $ling[] = $dang;
            $tai['ling'] = $ling;
            $this->xieQian($playerId, $tai);
            $this->tongBu($playerId, $tai);
            $this->bao->tiJiaoWu();
            $this->jiDeng($playerId, $jing);
            $this->guangBo($playerId, '领取到了' . $tian . '次签到奖励！！获得了大量奖励！！');

            return new SignJieguo(true, 'ok', $hang);
        });
    }

    public function lingHuo(int $playerId, int $dian): SignJieguo
    {
        return $this->zuo($playerId, function (array $tai) use ($playerId, $dian): SignJieguo {
            if (!in_array($dian, self::HUO_DIAN, true)) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'wu', [['se' => 'red', 'wen' => '没有这个档位！']]);
            }
            $yi = $tai['huoLing'];
            if (in_array($dian, $yi, true)) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'yi', [['se' => 'red', 'wen' => '你已经领取过这个档位的奖励了！']]);
            }
            if ((int) $tai['huo'] < $dian) {
                $this->bao->tiJiaoWu();

                return new SignJieguo(false, 'cha', [['se' => 'red', 'wen' => '你的活跃度不足！']]);
            }
            $jing = $this->bao->faJingYan($playerId, (string) ($dian * 100));
            if (!($jing['ok'] ?? false)) {
                $this->bao->cheHuiWu();

                return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => '奖励发放失败，尚未领取']]);
            }
            if (!$this->bao->faYinLiang($playerId, (string) ($dian * 500))) {
                $this->bao->cheHuiWu();

                return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => '奖励发放失败，尚未领取']]);
            }
            $hang = [['se' => 'black', 'wen' => '经验+' . ($dian * 100)]];
            if ((int) $jing['up'] > 0) {
                $hang[] = ['se' => 'red', 'wen' => '恭喜你！升级了（目前等级：' . (int) $jing['up'] . '级）'];
            }
            $hang[] = ['se' => 'black', 'wen' => '银两+' . ($dian * 500)];
            $tao = $dian >= 100 ? intdiv($dian, 50) : 0;
            $taoId = $tao > 0 ? $this->zhao('【小蟠桃】') : 0;
            if ($taoId > 0 && $this->bao->faDaoJu($playerId, $taoId, (string) $tao, 'fuli') === 'ok') {
                $hang[] = ['se' => 'black', 'wen' => '得到【小蟠桃】x' . $tao];
            }
            $yi[] = $dian;
            $tai['huoLing'] = $yi;
            $this->xieHuo($playerId, $tai);
            $this->bao->tiJiaoWu();
            try {
                $this->bao->xieJingYan($playerId, (int) $jing['level'], (string) $jing['exp'], (int) $jing['bag']);
            } catch (Throwable) {
            }

            return new SignJieguo(true, 'ok', $hang);
        });
    }

    /** @param callable(array<string,mixed>, bool): SignJieguo $ban */
    private function zuo(int $playerId, callable $ban): SignJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return new SignJieguo(false, 'wu', [['se' => 'red', 'wen' => '现在还不能领取']]);
        }
        if (!$this->bao->suoWan($playerId)) {
            return new SignJieguo(false, 'mang', [['se' => 'red', 'wen' => '系统繁忙，请稍后再试！']]);
        }
        try {
            $this->bao->kaiShiWu();
            $zheng = $this->zhengLi($playerId);
            $this->bao->tiJiaoWu();
            $this->bao->kaiShiWu();
            $tai = $this->du($playerId);

            return $ban($tai, (bool) $zheng['gengYue']);
        } catch (Throwable) {
            $this->bao->cheHuiWu();

            return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => '系统繁忙，请稍后再试！']]);
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /** @return array{gengYue:bool,ri:string,ci:int,ym:string,ling:list<int>,huo:int,huoLing:list<int>,huoLai:string} */
    private function zhengLi(int $playerId): array
    {
        $db = $this->bao->lianJie();
        $zhi = $this->suoJian($db, $playerId, ['sign_ym', 'sign_cs', 'sign_ri', 'sign_ling', 'sign_seed', 'fuli_day', 'fuli_pts', 'fuli_src', 'fuli_claimed']);
        $xian = date('Ym');
        $jin = date('Y-m-d');
        $geng = false;
        if ($zhi['sign_seed'] !== '1') {
            $zhong = $this->zhongZi($db, $playerId, $xian, $jin);
            $zhi['sign_ym'] = $zhong['ym'];
            $zhi['sign_cs'] = (string) $zhong['ci'];
            $zhi['sign_ri'] = $zhong['ri'];
            $zhi['sign_ling'] = $this->chuan($zhong['ling']);
            $zhi['sign_seed'] = '1';
            $this->xie($db, $playerId, 'sign_ym', $zhi['sign_ym']);
            $this->xie($db, $playerId, 'sign_cs', $zhi['sign_cs']);
            $this->xie($db, $playerId, 'sign_ri', $zhi['sign_ri']);
            $this->xie($db, $playerId, 'sign_ling', $zhi['sign_ling']);
            $this->xie($db, $playerId, 'sign_seed', '1');
        }
        if (self::xinNian($zhi['sign_ym'], $xian)) {
            $geng = true;
            $zhi['sign_ym'] = $xian;
            $zhi['sign_cs'] = '0';
            $zhi['sign_ri'] = '';
            $zhi['sign_ling'] = '';
            $this->xie($db, $playerId, 'sign_ym', $xian);
            $this->xie($db, $playerId, 'sign_cs', '0');
            $this->xie($db, $playerId, 'sign_ri', '');
            $this->xie($db, $playerId, 'sign_ling', '');
        } elseif ($zhi['sign_ym'] === '') {
            $zhi['sign_ym'] = $xian;
            $this->xie($db, $playerId, 'sign_ym', $xian);
        }
        if ($zhi['fuli_day'] !== $jin) {
            $zhi['fuli_day'] = $jin;
            $zhi['fuli_pts'] = '0';
            $zhi['fuli_src'] = '';
            $zhi['fuli_claimed'] = '';
            $this->xie($db, $playerId, 'fuli_day', $jin);
            $this->xie($db, $playerId, 'fuli_pts', '0');
            $this->xie($db, $playerId, 'fuli_src', '');
            $this->xie($db, $playerId, 'fuli_claimed', '');
        }

        return ['gengYue' => $geng] + $this->tai($zhi);
    }

    /** @return array<string, mixed> */
    private function du(int $playerId): array
    {
        $zhi = $this->suoJian($this->bao->lianJie(), $playerId, ['sign_ym', 'sign_cs', 'sign_ri', 'sign_ling', 'fuli_day', 'fuli_pts', 'fuli_src', 'fuli_claimed']);

        return $this->tai($zhi);
    }

    /**
     * @param array<string, string> $zhi
     * @return array<string, mixed>
     */
    private function tai(array $zhi): array
    {
        return [
            'ym' => $zhi['sign_ym'] ?? '',
            'ci' => (int) ($zhi['sign_cs'] ?? '0'),
            'ri' => $zhi['sign_ri'] ?? '',
            'ling' => $this->chai($zhi['sign_ling'] ?? ''),
            'huo' => (int) ($zhi['fuli_pts'] ?? '0'),
            'huoLai' => $zhi['fuli_src'] ?? '',
            'huoLing' => $this->chai($zhi['fuli_claimed'] ?? ''),
        ];
    }

    /** @param list<string> $jian @return array<string, string> */
    private function suoJian(PDO $db, int $playerId, array $jian): array
    {
        foreach ($jian as $k) {
            $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
                ->execute([$playerId, $k, '']);
        }
        $wen = implode(',', array_fill(0, count($jian), '?'));
        $cha = $db->prepare('SELECT k, v FROM player_kv WHERE player_id = ? AND k IN (' . $wen . ') FOR UPDATE');
        $cha->execute(array_merge([$playerId], $jian));
        $zhi = [];
        foreach ($jian as $k) {
            $zhi[$k] = '';
        }
        while ($hang = $cha->fetch()) {
            if (is_array($hang)) {
                $zhi[(string) $hang['k']] = (string) $hang['v'];
            }
        }

        return $zhi;
    }

    /** @return array{ym:string,ci:int,ri:string,ling:list<int>} */
    private function zhongZi(PDO $db, int $playerId, string $xian, string $jin): array
    {
        $chu = ['ym' => $xian, 'ci' => 0, 'ri' => '', 'ling' => []];
        if (!$this->youBiao($db, 'all_qd')) {
            return $this->buRi($playerId, $chu, $jin);
        }
        $cha = $db->prepare('SELECT qdcs, qd1, qd2, qd3, qd4, qd5, qdsj FROM all_qd WHERE wjid = ? LIMIT 1');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return $this->buRi($playerId, $chu, $jin);
        }
        $sj = (string) ($hang['qdsj'] ?? '');
        $yue = strlen($sj) >= 7 ? substr($sj, 0, 4) . substr($sj, 5, 2) : '';
        if ($yue !== $xian) {
            return $this->buRi($playerId, $chu, $jin);
        }
        $ling = [];
        for ($i = 1; $i <= 5; $i++) {
            if ((int) ($hang['qd' . $i] ?? 0) === 2) {
                $ling[] = $i;
            }
        }
        $chu['ci'] = (int) ($hang['qdcs'] ?? 0);
        $chu['ling'] = $ling;
        $chu['ri'] = substr($sj, 0, 10) === $jin ? $jin : '';

        return $this->buRi($playerId, $chu, $jin);
    }

    /** @param array{ym:string,ci:int,ri:string,ling:list<int>} $chu */
    private function buRi(int $playerId, array $chu, string $jin): array
    {
        if ($chu['ri'] !== '' || !class_exists(\DbIniStore::class, false)) {
            return $chu;
        }
        $wen = 'ache/' . $playerId . '/hd.ini';
        if (!\DbIniStore::fileExists($wen) || !class_exists(\iniFile::class, false)) {
            return $chu;
        }
        $shi = (string) (new \iniFile($wen))->getItem('活动时间', '30');
        if (substr($shi, 0, 10) === $jin) {
            $chu['ri'] = $jin;
        }

        return $chu;
    }

    /** @param array<string, mixed> $tai */
    private function xieQian(int $playerId, array $tai): void
    {
        $db = $this->bao->lianJie();
        $this->xie($db, $playerId, 'sign_ym', (string) $tai['ym']);
        $this->xie($db, $playerId, 'sign_cs', (string) (int) $tai['ci']);
        $this->xie($db, $playerId, 'sign_ri', (string) $tai['ri']);
        $this->xie($db, $playerId, 'sign_ling', $this->chuan($tai['ling']));
    }

    /** @param array<string, mixed> $tai */
    private function xieHuo(int $playerId, array $tai): void
    {
        $this->xie($this->bao->lianJie(), $playerId, 'fuli_claimed', $this->chuan($tai['huoLing']));
    }

    /** @param array<string, mixed> $tai */
    private function tongBu(int $playerId, array $tai): void
    {
        $db = $this->bao->lianJie();
        if (!$this->youBiao($db, 'all_qd')) {
            return;
        }
        $biao = [1 => 1, 2 => 1, 3 => 1, 4 => 1, 5 => 1];
        foreach ($tai['ling'] as $dang) {
            $dang = (int) $dang;
            if (isset($biao[$dang])) {
                $biao[$dang] = 2;
            }
        }
        $shi = (string) $tai['ri'] !== '' ? (string) $tai['ri'] . ' ' . date('H:i:s') : date('Y-m-d H:i:s');
        $db->prepare('UPDATE all_qd SET qdcs = ?, qdy = ?, qd1 = ?, qd2 = ?, qd3 = ?, qd4 = ?, qd5 = ?, qdsj = ? WHERE wjid = ?')
            ->execute([(int) $tai['ci'], (int) date('n'), $biao[1], $biao[2], $biao[3], $biao[4], $biao[5], $shi, $playerId]);
    }

    /**
     * @param list<array{se:string,wen:string}> $hang
     * @return array{ok:bool,up:int,level:int,exp:string,bag:int}|null
     */
    private function faJingYin(int $playerId, int $jing, int $yin, array &$hang): ?array
    {
        if ($jing <= 0 || $yin <= 0) {
            return null;
        }
        $fa = $this->bao->faJingYan($playerId, (string) $jing);
        if (!($fa['ok'] ?? false) || !$this->bao->faYinLiang($playerId, (string) $yin)) {
            return null;
        }
        $hang[] = ['se' => 'black', 'wen' => '经验+' . $jing];
        if ((int) $fa['up'] > 0) {
            $hang[] = ['se' => 'red', 'wen' => '恭喜你！升级了（目前等级：' . (int) $fa['up'] . '级）'];
        }
        $hang[] = ['se' => 'black', 'wen' => '银两+' . $yin];

        return $fa;
    }

    /** @param array{ok:bool,up:int,level:int,exp:string,bag:int} $fa */
    private function jiDeng(int $playerId, array $fa): void
    {
        try {
            $this->bao->xieJingYan($playerId, (int) $fa['level'], (string) $fa['exp'], (int) $fa['bag']);
        } catch (Throwable) {
        }
    }

    /** 只找还在库里、并且开着的物品。找不到就不发，也不另建一条。 */
    private function zhao(string $ming): int
    {
        $cha = $this->bao->lianJie()->prepare('SELECT id FROM item_def WHERE name = ? AND enabled = 1 ORDER BY id ASC LIMIT 1');
        $cha->execute([$ming]);
        $id = $cha->fetchColumn();

        return $id === false ? 0 : (int) $id;
    }

    private function xie(PDO $db, int $playerId, string $k, string $v): void
    {
        $db->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?')->execute([$v, $playerId, $k]);
    }

    private function youBiao(PDO $db, string $biao): bool
    {
        $cha = $db->query("SHOW TABLES LIKE " . $db->quote($biao));

        return $cha !== false && $cha->fetch() !== false;
    }

    /** @param list<int> $lie */
    private function chuan(array $lie): string
    {
        $lie = array_values(array_unique(array_map(static fn ($n): int => (int) $n, $lie)));
        sort($lie);

        return implode(',', array_filter($lie, static fn (int $n): bool => $n > 0));
    }

    /** @return list<int> */
    private function chai(string $wen): array
    {
        if ($wen === '') {
            return [];
        }
        $lie = [];
        foreach (explode(',', $wen) as $ge) {
            $n = (int) $ge;
            if ($n > 0) {
                $lie[] = $n;
            }
        }

        return $lie;
    }

    private function ming(int $playerId): string
    {
        $cha = $this->bao->lianJie()->prepare('SELECT username FROM all_zt WHERE wjid = ? LIMIT 1');
        $cha->execute([$playerId]);
        $ming = $cha->fetchColumn();

        return is_string($ming) && $ming !== '' ? $ming : '少侠';
    }

    private function guangBo(int $playerId, string $wen): void
    {
        try {
            $html = "<font color='red'>[系统]恭喜玩家" . htmlspecialchars($this->ming($playerId) . $wen, ENT_QUOTES, 'UTF-8') . '</font>';
            \ChatStore::appendSys($html);
            \ChatStore::appendQueue($html);
        } catch (Throwable) {
        }
    }

    /** @return array<string, mixed> */
    private function kong(): array
    {
        return [
            'gengYue' => false,
            'ym' => '',
            'ci' => 0,
            'ri' => '',
            'ling' => [],
            'huo' => 0,
            'huoLai' => '',
            'huoLing' => [],
        ];
    }
}

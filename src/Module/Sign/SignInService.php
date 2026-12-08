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

    /** @var array<int, array{tian:int, wen:string, wu:list<array{0:string,1:int}>}> */
    public const LEI = [
        1 => ['tian' => 2, 'wen' => '2次', 'wu' => [['〖打孔器〗', 2], ['〖铁魂〗', 10], ['〖铜魂〗', 10], ['【小蟠桃】', 10], ['【蟠桃】', 10], ['【VIP练级卷】', 1]]],
        2 => ['tian' => 5, 'wen' => '5次', 'wu' => [['〖普通打孔器〗', 2], ['〖铁魂〗', 30], ['〖铜魂〗', 30], ['【小蟠桃】', 20], ['【蟠桃】', 20], ['【VIP练级卷】', 2]]],
        3 => ['tian' => 10, 'wen' => '10次', 'wu' => [['〖普通打孔器〗', 5], ['〖铜魂〗', 50], ['〖银魂〗', 50], ['〖小智慧果〗', 1], ['【蟠桃】', 20], ['【三千年蟠桃】', 20], ['【VIP练级卷】', 5]]],
        4 => ['tian' => 15, 'wen' => '15次', 'wu' => [['〖普通打孔器〗', 8], ['〖银魂〗', 50], ['〖金魂〗', 50], ['〖小智慧果〗', 2], ['【三千年蟠桃】', 20], ['【六千年蟠桃】', 20], ['【VIP练级卷】', 10]]],
        5 => ['tian' => 25, 'wen' => '25次', 'wu' => [['〖高级打孔器〗', 10], ['〖金魂〗', 50], ['〖钻魂〗', 50], ['〖大智慧果〗', 2], ['【六千年蟠桃】', 20], ['【九千年蟠桃】', 20], ['【VIP练级卷】', 10]]],
    ];

    private const TAO = 9408;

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
            $fa = $this->faLie($playerId, $this->meiRi(), $hang, 'sign');
            if ($fa !== 'ok') {
                $this->bao->cheHuiWu();

                return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => $fa === 'man' ? '背包已满，签到未生效' : '奖励发放失败，签到未生效']]);
            }
            $tai['ri'] = $jin;
            $tai['ci'] = (int) $tai['ci'] + 1;
            $tai['ym'] = date('Ym');
            $this->xieQian($playerId, $tai);
            $this->tongBu($playerId, $tai);
            $this->bao->tiJiaoWu();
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
            $fa = $this->faLie($playerId, self::LEI[$dang]['wu'], $hang, 'sign_lei');
            if ($fa !== 'ok') {
                $this->bao->cheHuiWu();

                return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => $fa === 'man' ? '背包已满，奖励未领取' : '奖励发放失败，尚未领取']]);
            }
            $ling[] = $dang;
            $tai['ling'] = $ling;
            $this->xieQian($playerId, $tai);
            $this->tongBu($playerId, $tai);
            $this->bao->tiJiaoWu();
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
            if ($tao > 0) {
                $taoId = $this->queDing('【小蟠桃】');
                if ($taoId <= 0) {
                    $taoId = self::TAO;
                }
                $taoZhong = $this->zhong($taoId) * $tao;
                if ($taoZhong > 0 && $this->bao->fuZhongBuGou($playerId, (string) $taoZhong)) {
                    $this->bao->cheHuiWu();

                    return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => '背包已满，奖励未领取']]);
                }
                $ma = $this->bao->faDaoJu($playerId, $taoId, (string) $tao, 'fuli');
                if ($ma === 'man') {
                    $this->fangKai($taoId);
                    $ma = $this->bao->faDaoJu($playerId, $taoId, (string) $tao, 'fuli');
                }
                if ($ma === 'man') {
                    $this->bao->cheHuiWu();

                    return new SignJieguo(false, 'man', [['se' => 'red', 'wen' => '背包已满，奖励未领取']]);
                }
                if ($ma === 'ok') {
                    $ming = $this->bao->wuPinMing($taoId);
                    $hang[] = ['se' => 'black', 'wen' => '得到' . ($ming !== '' ? $ming : '【小蟠桃】') . 'x' . $tao];
                }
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
     * 按物品名字发放。背包满只看负重和背包容量，和背包页上的数字同一套。
     * 堆叠上限把空负重拦住时，把这件可堆叠物品的上限放开再发一次。
     *
     * @param list<array{0:string,1:int}> $wu
     * @param list<array{se:string,wen:string}> $hang
     * @return 'ok'|'man'|'wu'
     */
    private function faLie(int $playerId, array $wu, array &$hang, string $yuan): string
    {
        $dai = [];
        $jia = 0;
        foreach ($wu as $ge) {
            $ming = (string) $ge[0];
            $n = (int) $ge[1];
            if ($ming === '' || $n <= 0) {
                return 'wu';
            }
            $id = $this->queDing($ming);
            if ($id <= 0) {
                return 'wu';
            }
            $jia += $this->zhong($id) * $n;
            $dai[] = [$id, $n, $ming];
        }
        if ($jia > 0 && $this->bao->fuZhongBuGou($playerId, (string) $jia)) {
            return 'man';
        }
        foreach ($dai as $ge) {
            $id = (int) $ge[0];
            $n = (int) $ge[1];
            $ma = $this->bao->faDaoJu($playerId, $id, (string) $n, $yuan);
            if ($ma === 'man') {
                $this->fangKai($id);
                $ma = $this->bao->faDaoJu($playerId, $id, (string) $n, $yuan);
            }
            if ($ma !== 'ok') {
                return 'wu';
            }
            $hang[] = ['se' => 'black', 'wen' => '获得：' . (string) $ge[2] . 'x' . $n];
        }

        return 'ok';
    }

    /** @return list<array{0:string,1:int}> */
    private function meiRi(): array
    {
        $ku = [
            ['〖铁魂〗', 10],
            ['〖铜魂〗', 10],
            ['〖银魂〗', 50],
            ['〖金魂〗', 50],
            ['〖钻魂〗', 50],
            ['【VIP练级卷】', 1],
        ];

        return [$ku[random_int(0, count($ku) - 1)]];
    }

    /** 按名字找物品。库里没有就补一条可堆叠的，避免用旧分类编号发到别的东西上。 */
    private function queDing(string $ming): int
    {
        $db = $this->bao->lianJie();
        $cha = $db->prepare('SELECT id FROM item_def WHERE name = ? ORDER BY enabled DESC, id ASC LIMIT 1');
        $cha->execute([$ming]);
        $id = $cha->fetchColumn();
        if ($id !== false && (int) $id > 0) {
            $you = (int) $id;
            $db->prepare('UPDATE item_def SET enabled = 1 WHERE id = ? AND enabled <> 1')->execute([$you]);

            return $you;
        }
        $bang = str_starts_with($ming, '【') ? 1 : 0;
        $mai = $bang === 1 ? 0 : 1;
        $jiao = $bang === 1 ? 8 : 1;
        $xie = $db->prepare(
            'INSERT INTO item_def (name,category_id,slot_id,type_text,description,extra_desc,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?, 5, NULL, ?, ?, ?, ?, ?, ?, 1, 1, 1, 999999, 0, 0, ?, 0, 1, 0)'
        );
        $xie->execute([$ming, '其它', '签到奖励', '', $bang, $bang, $jiao, $mai]);
        $xin = (int) $db->lastInsertId();
        if ($xin > 0) {
            return $xin;
        }
        $cha->execute([$ming]);
        $id = $cha->fetchColumn();

        return $id === false ? 0 : (int) $id;
    }

    private function zhong(int $id): int
    {
        $cha = $this->bao->lianJie()->prepare('SELECT weight FROM item_def WHERE id = ?');
        $cha->execute([$id]);
        $zhong = $cha->fetchColumn();

        return max(0, (int) $zhong);
    }

    /** 装备不改。其它可堆叠物品把上限抬到至少 999999，空着的负重才能继续收。 */
    private function fangKai(int $id): void
    {
        $this->bao->lianJie()->prepare(
            'UPDATE item_def SET stackable = 1, enabled = 1, max_stack = GREATEST(max_stack, 999999) WHERE id = ? AND (category_id IS NULL OR category_id <> 1)'
        )->execute([$id]);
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

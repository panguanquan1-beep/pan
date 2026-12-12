<?php

declare(strict_types=1);

namespace Hxxy\Module\Dungeon;

use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use Throwable;

/**
 * 副本的扣费、击杀、掉落和领奖。
 * 数字来自本目录的 catalog.php，不调用旧副本类。
 * 背包锁里先提交跨天清零，再在下一笔里扣费或发奖。发奖失败时这一笔回滚，已经清掉的昨天不会回来。
 */
final class DungeonStore
{
    /** @var array<string,array<string,mixed>>|null */
    private ?array $ce = null;

    /** @var array<string,int> */
    private array $wuHao = [];

    public function __construct(private readonly BagService $dai)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    public function kaiQi(int $playerId, string $id): DungeonJieguo
    {
        if (class_exists('FubenRewardItems')) {
            \FubenRewardItems::ensure();
        }

        return $this->suo($playerId, function () use ($playerId, $id): DungeonJieguo {
            $row = $this->hang($id);
            if ($row === null) {
                return $this->cuo('wu', ['没有这个副本。']);
            }
            $this->qingRi($playerId, [$id]);

            return $this->wu(function () use ($playerId, $id, $row): DungeonJieguo {
                $this->tongBu($playerId, $id);
                if ($this->nengLing($playerId, $id, $row)) {
                    return $this->faJiang($playerId, $id, $row);
                }
                if ($this->yiLing($playerId, $id) && !empty($row['re_activate_item']) && is_array($row['re_activate_item'])) {
                    return $this->zaiKai($playerId, $id, $row);
                }
                if ($this->yiLing($playerId, $id) && !empty($row['reclick_ok_after_claim'])) {
                    return $this->cheng('reclick', $this->wenZhang($row, 'reclick_lines', 'ok_text'));
                }
                if ($this->yiLing($playerId, $id)) {
                    return $this->cheng('done', $this->wenZhang($row, 'done_text', 'done_text'));
                }
                if ($this->zhengKai($playerId, $id)) {
                    $wen = !empty($row['already_use_ok'])
                        ? $this->wenZhang($row, 'ok_lines', 'ok_text')
                        : $this->wenZhang($row, 'already_text', 'already_text');

                    return $this->cheng('already', $wen);
                }

                return $this->kouKai($playerId, $id, $row, false);
            });
        });
    }

    /** 只在已经打完时领奖。没打完不改状态。 */
    public function lingJiang(int $playerId, string $id): DungeonJieguo
    {
        if (class_exists('FubenRewardItems')) {
            \FubenRewardItems::ensure();
        }

        return $this->suo($playerId, function () use ($playerId, $id): DungeonJieguo {
            $row = $this->hang($id);
            if ($row === null) {
                return $this->cuo('wu', ['没有这个副本。']);
            }
            $this->qingRi($playerId, [$id]);

            return $this->wu(function () use ($playerId, $id, $row): DungeonJieguo {
                $this->tongBu($playerId, $id);
                if (!empty($row['no_claim'])) {
                    return $this->cuo('error', ['这个副本不在这里领奖。']);
                }
                if ($this->yiLing($playerId, $id)) {
                    $wen = isset($row['done_text']) ? (string) $row['done_text'] : '今天已经领过了。';

                    return $this->cheng('done', [$wen]);
                }
                if (!$this->nengLing($playerId, $id, $row)) {
                    return $this->cheng('wei', ['还没有打完，奖励没有发放。']);
                }

                return $this->faJiang($playerId, $id, $row);
            });
        });
    }

    /** 老君炉：打完就领；进行中不扣证；否则扣一张通行证再打开。 */
    public function yongZheng(int $playerId, string $id, string $ming, int $shu): DungeonJieguo
    {
        if (class_exists('FubenRewardItems')) {
            \FubenRewardItems::ensure();
        }

        return $this->suo($playerId, function () use ($playerId, $id, $ming, $shu): DungeonJieguo {
            $row = $this->hang($id);
            if ($row === null) {
                return $this->cuo('wu', ['没有这个副本。']);
            }
            $this->qingRi($playerId, [$id]);

            return $this->wu(function () use ($playerId, $id, $row, $ming, $shu): DungeonJieguo {
                $this->tongBu($playerId, $id);
                if ($this->nengLing($playerId, $id, $row)) {
                    return $this->faJiang($playerId, $id, $row);
                }
                if ($this->yiLing($playerId, $id) || ($this->wuPinId($ming) > 0 && $this->shuLiang($playerId, $this->wuPinId($ming)) < $shu && !$this->zhengKai($playerId, $id))) {
                    $wen = isset($row['done_text']) ? (string) $row['done_text'] : '通行证不够，或者今天已经完成了。';

                    return $this->cuo('error', [$wen]);
                }
                if ($this->zhengKai($playerId, $id)) {
                    return $this->cheng('already', $this->wenZhang($row, 'ok_lines', 'ok_text'));
                }
                if (!$this->kouMing($playerId, $ming, $shu)) {
                    return $this->cuo('error', ['通行证不够，没有打开副本。']);
                }
                $this->xie($playerId, $this->jian($id, 'active'), '1');
                $wen = $this->wenZhang($row, 'ok_lines', 'ok_text');
                $wen[] = '失去' . $ming . 'x' . $shu;

                return $this->cheng('ok', $wen);
            });
        });
    }

    /** 只把副本打开，不发奖励。 */
    public function jieRenWu(int $playerId, string $id, string $eWai = ''): DungeonJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $id, $eWai): DungeonJieguo {
            if ($this->hang($id) === null) {
                return $this->cuo('wu', ['没有这个副本。']);
            }
            $this->qingRi($playerId, [$id]);

            return $this->wu(function () use ($playerId, $id, $eWai): DungeonJieguo {
                $this->tongBu($playerId, $id);
                if (!$this->yiLing($playerId, $id)) {
                    $this->xie($playerId, $this->jian($id, 'active'), '1');
                }
                if ($eWai === 'fb_plzz_accept') {
                    $this->xie($playerId, 'fb_plzz_accept', '1');
                }

                return $this->cheng('ok', []);
            });
        });
    }

    /** 只改允许的阶段标记，并打开副本。不发奖励。 */
    public function kaiDuan(int $playerId, string $id, string $k, string $v): DungeonJieguo
    {
        if ($k !== 'fb_psd_h_stage') {
            return $this->cuo('wu', ['不能改这个标记。']);
        }

        return $this->suo($playerId, function () use ($playerId, $id, $k, $v): DungeonJieguo {
            $this->qingRi($playerId, [$id]);

            return $this->wu(function () use ($playerId, $id, $k, $v): DungeonJieguo {
                $this->tongBu($playerId, $id);
                $this->xie($playerId, $this->jian($id, 'active'), '1');
                $this->xie($playerId, $k, $v);

                return $this->cheng('ok', []);
            });
        });
    }

    /** 盘丝困难的阶段奖。1 和 2 是中途，3 是石室结算。 */
    public function panSi(int $playerId, int $duan): DungeonJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $duan): DungeonJieguo {
            $this->qingRi($playerId, ['psd_h', 'psd_h2']);

            return $this->wu(function () use ($playerId, $duan): DungeonJieguo {
                $this->tongBu($playerId, 'psd_h');
                if ($duan === 1) {
                    if ($this->zhi($playerId, 'fb_psd_h_mid') === $this->jin()) {
                        return $this->cheng('already', ['这一阶段已经领过了。']);
                    }
                    if ((int) $this->zhi($playerId, $this->jian('psd_h', 'r1')) < 3 || (int) $this->zhi($playerId, $this->jian('psd_h', 'r2')) < 3) {
                        return $this->cheng('wei', ['第一阶段还没打完，奖励没有发放。']);
                    }

                    return $this->panSiFa($playerId, 'fb_psd_h_mid', '2', 350000000, 350000000, 1000, [
                        '【在洞口进行下一阶段任务】',
                        '朱紫国声望+1000',
                        '银两+350000000',
                        '经验+350000000',
                    ], []);
                }
                if ($duan === 2) {
                    if ($this->zhi($playerId, 'fb_psd_h_mid2') === $this->jin()) {
                        return $this->cheng('already', ['这一阶段已经领过了。']);
                    }
                    foreach ([90219, 90220, 90221] as $mid) {
                        if (!$this->yiSha($playerId, 'psd_h', $mid)) {
                            return $this->cheng('wei', ['第二阶段还没打完，奖励没有发放。']);
                        }
                    }

                    return $this->panSiFa($playerId, 'fb_psd_h_mid2', '4', 350000000, 350000000, 1000, [
                        '【在石室查看情况】',
                        '第二阶段已经完成！请到副本石室查看情况！',
                        '朱紫国声望+1000',
                        '银两+350000000',
                        '经验+350000000',
                    ], []);
                }
                if ($this->zhi($playerId, $this->jian('psd_h', 'claimed')) === $this->jin()) {
                    return $this->cheng('done', ['你今天已经完成本任务了！']);
                }
                if ((int) $this->zhi($playerId, 'fb_psd_h_stage') < 4 || !$this->yiSha($playerId, 'psd_h', 90177)) {
                    return $this->cuo('error', ['没有这个目的地！']);
                }

                return $this->panSiFa($playerId, $this->jian('psd_h', 'claimed'), '', 550000000, 550000000, 10000, [
                    '任务完成！',
                    '你成功清剿了【盘丝洞】(困难)副本！',
                    '朱紫国声望+10000',
                    '经验+550000000',
                    '银两+550000000',
                    '【活跃度】+10',
                    '得到〖朱紫丸〗x2',
                    '得到【盘丝洞宝箱】x1',
                ], [['〖朱紫丸〗', 2], ['【盘丝洞宝箱】', 1]], 10);
            });
        });
    }

    public function jiSha(int $playerId, int $monsterId, int $dtx, int $dty): DungeonJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $monsterId, $dtx, $dty): DungeonJieguo {
            $ids = [];
            foreach ($this->mu() as $id => $row) {
                if ((int) ($row['dtx'] ?? -1) === $dtx) {
                    $ids[] = $id;
                    if (!empty($row['share_kill'])) {
                        $ids[] = (string) $row['share_kill'];
                    }
                }
            }
            $this->qingRi($playerId, array_values(array_unique($ids)));

            return $this->wu(function () use ($playerId, $monsterId, $dtx, $dty, $ids): DungeonJieguo {
                foreach ($ids as $id) {
                    $this->tongBu($playerId, $id);
                }
                $te = $this->teShu($playerId, $monsterId, $dty);
                if (!$te->ok) {
                    return $te;
                }
                if ($te->ma === 'ting') {
                    return $te;
                }
                $hang = $te->hang;
                $hou = $te->hou;
                foreach ($this->mu() as $id => $row) {
                    if ((int) ($row['dtx'] ?? -1) !== $dtx) {
                        continue;
                    }
                    $cun = !empty($row['share_kill']) ? (string) $row['share_kill'] : $id;
                    $biao = null;
                    if (isset($row['bosses'][$monsterId]) && is_array($row['bosses'][$monsterId])) {
                        $biao = $row['bosses'][$monsterId];
                    } elseif (isset($row['optional_bosses'][$monsterId]) && is_array($row['optional_bosses'][$monsterId])) {
                        $biao = $row['optional_bosses'][$monsterId];
                    }
                    if ($biao !== null) {
                        if (!$this->zhengKai($playerId, $cun) && !$this->zhengKai($playerId, $id)) {
                            continue;
                        }
                        if ($this->yiSha($playerId, $cun, $monsterId)) {
                            continue;
                        }
                        $this->biaoSha($playerId, $cun, 'b' . $monsterId);
                        $this->biaoSha($playerId, $cun, 'r' . $dty);
                        if (empty($row['no_task_bosses'][$monsterId])) {
                            $hang[] = '任务：' . (string) ($biao[1] ?? '') . '(1/1)';
                        }
                        $diao = [];
                        if (!empty($row['boss_drops'][$monsterId]) && is_array($row['boss_drops'][$monsterId])) {
                            $diao = $row['boss_drops'][$monsterId];
                        }
                        if (!empty($row['boss_drops_roll'][$monsterId])) {
                            foreach ($this->touDiao($row['boss_drops_roll'][$monsterId]) as $yi) {
                                $diao[] = $yi;
                            }
                        }
                        foreach ($diao as $it) {
                            if (!is_array($it)) {
                                continue;
                            }
                            $gei = $this->faMing($playerId, (string) $it[0], (int) $it[1]);
                            if (!$gei->ok) {
                                return $gei;
                            }
                            $hang[] = '得到' . $it[0] . 'x' . (int) $it[1];
                        }
                        continue;
                    }
                    if (empty($row['mobs'][$dty]) || !is_array($row['mobs'][$dty])) {
                        continue;
                    }
                    if (!$this->zhengKai($playerId, $id) || $this->yiShaJian($playerId, $id, 'r' . $dty)) {
                        continue;
                    }
                    $mo = $row['mobs'][$dty];
                    if ((int) $mo[0] !== $monsterId) {
                        continue;
                    }
                    $jian = $this->jian($id, 'r' . $dty);
                    $shu = (int) $this->zhi($playerId, $jian) + 1;
                    $this->xie($playerId, $jian, (string) $shu);
                    if ($shu >= (int) $mo[1]) {
                        $this->biaoSha($playerId, $id, 'r' . $dty);
                    }
                }
                if ($monsterId === 90180 && $this->zhengKai($playerId, 'psd_h') && (int) $this->zhi($playerId, 'fb_psd_h_stage') === 1) {
                    $this->xie($playerId, $this->jian('psd_h', 'r1'), (string) ((int) $this->zhi($playerId, $this->jian('psd_h', 'r1')) + 1));
                }
                if ($monsterId === 90181 && $this->zhengKai($playerId, 'psd_h') && (int) $this->zhi($playerId, 'fb_psd_h_stage') === 1) {
                    $this->xie($playerId, $this->jian('psd_h', 'r2'), (string) ((int) $this->zhi($playerId, $this->jian('psd_h', 'r2')) + 1));
                }

                return new DungeonJieguo(true, 'ok', $hang, $hou);
            });
        });
    }

    public function cai(int $playerId, string $zhong): DungeonJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $zhong): DungeonJieguo {
            $ids = $zhong === 'xyg' ? ['xyg', 'xyg2'] : ($zhong === 'xyd' ? ['xyd'] : []);
            $this->qingRi($playerId, $ids);

            return $this->wu(function () use ($playerId, $zhong): DungeonJieguo {
                if ($zhong === 'ywdt_diren' || $zhong === 'ywdt_bai') {
                    $ming = $zhong === 'ywdt_diren' ? '地稔根' : '山白芷根';
                    $gei = $this->faMing($playerId, $ming, 2);
                    if (!$gei->ok) {
                        return $gei;
                    }

                    return $this->cheng('ok', [$ming . 'x2']);
                }
                if ($zhong === 'yanfu') {
                    $gei = $this->faMing($playerId, '盐肤木根', 2);
                    if (!$gei->ok) {
                        return $gei;
                    }

                    return $this->cheng('ok', ['得到盐肤木根x2']);
                }
                if ($zhong === 'xyd') {
                    $this->tongBu($playerId, 'xyd');
                    if ($this->zhi($playerId, 'fb_xyd_herb') !== '' && $this->zhi($playerId, 'fb_xyd_herb') !== '0') {
                        return $this->cheng('already', ['地稔根(2)']);
                    }
                    $gei = $this->faMing($playerId, '地稔根', 2);
                    if (!$gei->ok) {
                        return $gei;
                    }
                    $this->xie($playerId, 'fb_xyd_herb', '1');

                    return $this->cheng('ok', ['得到地稔根x2']);
                }
                if ($zhong === 'xyg') {
                    $this->tongBu($playerId, 'xyg');
                    $this->tongBu($playerId, 'xyg2');
                    $n = (int) $this->zhi($playerId, 'fb_xyg_herb');
                    $ke = false;
                    if ($n < 1 && ($this->zhengKai($playerId, 'xyg') || $this->yiLing($playerId, 'xyg'))) {
                        $ke = true;
                    }
                    if ($n === 1 && $this->zhengKai($playerId, 'xyg2') && !$this->yiLing($playerId, 'xyg2')) {
                        $ke = true;
                    }
                    if (!$ke) {
                        return $this->cheng('already', ['山白芷根(2)']);
                    }
                    $gei = $this->faMing($playerId, '山白芷根', 2);
                    if (!$gei->ok) {
                        return $gei;
                    }
                    $this->xie($playerId, 'fb_xyg_herb', (string) ($n + 1));

                    return $this->cheng('ok', ['得到山白芷根x2']);
                }

                return $this->cuo('wu', ['没有这种采集。']);
            });
        });
    }

    public function kaiXiang(int $playerId, string $who): DungeonJieguo
    {
        $dan = [
            'yang' => [90207, [['〖15万法宝经验卷轴〗', 2], ['【1万修炼经验卷轴】', 3]], '你马上打开宝物'],
            'lu' => [90208, [['〖15万法宝经验卷轴〗', 2], ['【1万修炼经验卷轴】', 3]], '你立刻打开宝物'],
            'hu' => [90209, [['〖武器强化珠〗', 3], ['【1万修炼经验卷轴】', 3], ['〖15万法宝经验卷轴〗', 2]], '你赶紧打开宝物'],
        ];
        if (!isset($dan[$who])) {
            return $this->cuo('wu', ['没有这个宝物。']);
        }

        return $this->suo($playerId, function () use ($playerId, $who, $dan): DungeonJieguo {
            $this->qingRi($playerId, ['ywdt']);

            return $this->wu(function () use ($playerId, $who, $dan): DungeonJieguo {
                $this->tongBu($playerId, 'ywdt');
                $yi = $this->xiangYi($playerId);
                if (!$this->yiSha($playerId, 'ywdt', (int) $dan[$who][0]) || isset($yi[$who])) {
                    return $this->cuo('error', ['没有这个宝物！']);
                }
                $hang = [(string) $dan[$who][2]];
                foreach ($dan[$who][1] as $it) {
                    $gei = $this->faMing($playerId, $it[0], (int) $it[1]);
                    if (!$gei->ok) {
                        return $gei;
                    }
                    $hang[] = '得到' . $it[0] . 'x' . $it[1];
                }
                $yi[$who] = true;
                $this->xie($playerId, $this->jian('ywdt', 'chests'), implode('|', array_keys($yi)));

                return $this->cheng('ok', $hang);
            });
        });
    }

    public function qiaoZhong(int $playerId): DungeonJieguo
    {
        return $this->suo($playerId, function () use ($playerId): DungeonJieguo {
            return $this->wu(function () use ($playerId): DungeonJieguo {
                $n = (int) $this->zhi($playerId, 'fb_ly_bell');
                if ($n >= 3) {
                    return $this->cheng('already', []);
                }
                if (!$this->kouMing($playerId, '〖无字经〗', 1)) {
                    return $this->cuo('error', ['你没有〖无字经〗x1！']);
                }
                $this->xie($playerId, 'fb_ly_bell', (string) ($n + 1));

                return $this->cheng('ok', ['┗|｀O′|┛ 嗷~~', '失去〖无字经〗x1']);
            });
        });
    }

    public function jingJuan(int $playerId): DungeonJieguo
    {
        return $this->suo($playerId, function () use ($playerId): DungeonJieguo {
            return $this->wu(function () use ($playerId): DungeonJieguo {
                if ((int) $this->zhi($playerId, 'fb_qfd_jing_at') > 0) {
                    return $this->cheng('already', []);
                }
                if (!$this->kouMing($playerId, '〖无字经〗', 20)) {
                    return $this->cuo('error', ['你没有〖无字经〗x20！']);
                }
                $this->xie($playerId, 'fb_qfd_jing_at', (string) time());

                return $this->cheng('ok', ['佛陀：感谢你为千佛殿的捐赠，大慧力王佛将会在1分钟后在力王殿对你进行考验（存在一分钟）！', '失去〖无字经〗x20']);
            });
        });
    }

    public function shuiGuo(int $playerId): DungeonJieguo
    {
        $xu = ['豆蔻仙子的精气', '茉莉仙子的精气', '月季仙子的精气', '荷花仙子的精气'];

        return $this->suo($playerId, function () use ($playerId, $xu): DungeonJieguo {
            return $this->wu(function () use ($playerId, $xu): DungeonJieguo {
                foreach ($xu as $ming) {
                    $id = $this->wuPinId($ming);
                    if ($id <= 0 || $this->shuLiang($playerId, $id) < 1) {
                        return $this->cuo('error', ['你没有' . $ming . 'x1！']);
                    }
                }
                $ri = $this->zhi($playerId, 'fb_gsw_pick_day');
                if ($ri !== $this->jin()) {
                    $this->xie($playerId, 'fb_gsw_pick_day', $this->jin());
                    $this->xie($playerId, 'fb_gsw_pick', '0');
                }
                $n = (int) $this->zhi($playerId, 'fb_gsw_pick');
                if ($n >= 3) {
                    return $this->cheng('already', ['今天采摘果实次数：3/3']);
                }
                foreach ($xu as $ming) {
                    if (!$this->kouMing($playerId, $ming, 1)) {
                        return $this->cuo('error', ['材料没有扣成，果实没有发放。']);
                    }
                }
                $gei = $this->faMing($playerId, '【琅玕神树的果实】', 1);
                if (!$gei->ok) {
                    return $gei;
                }
                $this->xie($playerId, 'fb_gsw_pick', (string) ($n + 1));
                $hang = [];
                foreach ($xu as $ming) {
                    $hang[] = '失去' . $ming . 'x1';
                }
                $hang[] = '得到【琅玕神树的果实】x1';

                return $this->cheng('ok', $hang);
            });
        });
    }

    public function kouYaoShi(int $playerId): DungeonJieguo
    {
        return $this->suo($playerId, function () use ($playerId): DungeonJieguo {
            $this->qingRi($playerId, ['smgd']);

            return $this->wu(function () use ($playerId): DungeonJieguo {
                if (!$this->yiSha($playerId, 'smgd', 90321)) {
                    return $this->cheng('wei', []);
                }
                if (!$this->kouMing($playerId, '〖乾坤钥匙〗', 1)) {
                    return $this->cuo('error', ['你没有〖乾坤钥匙〗x1！']);
                }

                return $this->cheng('ok', ['失去〖乾坤钥匙〗x1']);
            });
        });
    }

    /** @param callable():DungeonJieguo $ban */
    private function suo(int $playerId, callable $ban): DungeonJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->cuo('wu', ['玩家不正确。']);
        }
        if (!$this->dai->suoWan($playerId)) {
            return $this->cuo('mang', ['系统繁忙，请稍后再试。（背包锁没拿到）']);
        }
        try {
            $jie = $ban();
            if ($jie->ok && $jie->hou !== null) {
                try {
                    $this->xieDeng($playerId, $jie->hou);
                } catch (Throwable $e) {
                    error_log('dungeon mirror: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
                }
            }

            return $jie;
        } catch (Throwable $e) {
            $this->dai->cheHuiWu();
            error_log('dungeon: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
            $wen = $this->dai->kuanCuo();

            return $this->cuo('mang', [$this->duan($wen !== '' ? $wen : $e->getMessage())]);
        } finally {
            $this->dai->jieWan($playerId);
        }
    }

    /** @param callable():DungeonJieguo $ban */
    private function wu(callable $ban): DungeonJieguo
    {
        $cuo = '系统繁忙，请稍后再试。';
        $shang = '';
        for ($i = 0; $i < 4; $i++) {
            try {
                $this->dai->kaiShiWu();
                $jie = $ban();
                if (!$jie->ok) {
                    $this->dai->cheHuiWu();

                    return new DungeonJieguo(false, $jie->ma, $jie->hang);
                }
                $this->dai->tiJiaoWu();

                return $jie;
            } catch (Throwable $e) {
                $this->dai->cheHuiWu();
                error_log('dungeon: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
                $cuo = $e->getMessage();
                if ($cuo === $shang || !$this->dai->xiuLie($cuo)) {
                    $xiu = $this->dai->kuanCuo();
                    if ($xiu !== '') {
                        $cuo = $xiu;
                    }
                    break;
                }
                $shang = $cuo;
            }
        }

        return $this->cuo('mang', [$this->duan($cuo)]);
    }

    /** @param list<string> $ids */
    private function qingRi(int $playerId, array $ids): void
    {
        if ($ids === []) {
            return;
        }
        $jie = $this->wu(function () use ($playerId, $ids): DungeonJieguo {
            foreach ($ids as $id) {
                if ($this->hang($id) !== null) {
                    $this->tongBu($playerId, $id);
                }
            }

            return $this->cheng('tong', []);
        });
        if (!$jie->ok) {
            $wen = isset($jie->hang[0]) ? (string) $jie->hang[0] : '系统繁忙，请稍后再试。';
            throw new \RuntimeException($wen);
        }
    }

    private function tongBu(int $playerId, string $id): void
    {
        $row = $this->hang($id);
        if ($row === null) {
            return;
        }
        $ri = $this->jian($id, 'day');
        if ($this->zhi($playerId, $ri) === $this->jin()) {
            return;
        }
        $this->xie($playerId, $ri, $this->jin());
        $this->xie($playerId, $this->jian($id, 'active'), '0');
        $this->xie($playerId, $this->jian($id, 'killed'), '');
        $this->xie($playerId, $this->jian($id, 'claimed'), '');
        $this->xie($playerId, $this->jian($id, 'cd_room'), '-1');
        $this->xie($playerId, $this->jian($id, 'cd_start'), '0');
        if (!empty($row['mobs']) && is_array($row['mobs'])) {
            foreach ($row['mobs'] as $dty => $tmp) {
                $this->xie($playerId, $this->jian($id, 'r' . (int) $dty), '0');
            }
        }
        $e = [
            'psd_h' => ['fb_psd_h_stage' => '0', 'fb_psd_h_mid' => '', 'fb_psd_h_mid2' => '', 'fb_psd_h_story' => ''],
            'ywdt' => [$this->jian($id, 'chests') => ''],
            'bjd_h' => ['fb_bjd_honghai_at' => '0'],
            'xyg' => ['fb_xyg_herb' => '0'],
            'xyd' => ['fb_xyd_herb' => '0'],
            'xyd_h' => ['fb_xyd_herb' => '0'],
            'ly' => ['fb_ly_bell' => '0'],
            'ly_h' => ['fb_ly_bell' => '0'],
            'qfd' => ['fb_qfd_jing_at' => '0'],
            'qfd_h' => ['fb_qfd_jing_at' => '0'],
            'ylgc' => ['fb_ylgc_kuang' => '0', 'fb_ylgc_heiyi' => '0', 'fb_gsw_pick' => '0'],
            'smgd' => ['fb_smgd_first' => '0'],
            'plzz' => ['fb_plzz_accept' => '0'],
        ];
        if ($id === 'cbd' || $id === 'cbd_h') {
            $this->xie($playerId, $this->jian($id, 'kills'), '0');
            $this->xie($playerId, $this->jian($id, 'tile'), '0');
        }
        foreach ($e[$id] ?? [] as $k => $v) {
            $this->xie($playerId, (string) $k, (string) $v);
        }
    }

    /** @param array<string,mixed> $row */
    private function nengLing(int $playerId, string $id, array $row): bool
    {
        if (!empty($row['no_claim'])) {
            return false;
        }

        return $this->zhengKai($playerId, $id) && $this->bossQi($playerId, $id, $row) && !$this->yiLing($playerId, $id);
    }

    /** @param array<string,mixed> $row */
    private function bossQi(int $playerId, string $id, array $row): bool
    {
        if (!empty($row['kill_need'])) {
            return (int) $this->zhi($playerId, $this->jian($id, 'kills')) >= (int) $row['kill_need'];
        }
        $boss = $this->bossMen($id);
        if ($boss === []) {
            return false;
        }
        $cun = !empty($row['share_kill']) ? (string) $row['share_kill'] : $id;
        foreach ($boss as $mid => $def) {
            if (!$this->yiSha($playerId, $cun, (int) $mid)) {
                return false;
            }
        }

        return true;
    }

    /** @return array<int,mixed> */
    private function bossMen(string $id): array
    {
        $row = $this->hang($id);
        $out = [];
        if ($row !== null && !empty($row['bosses']) && is_array($row['bosses'])) {
            foreach ($row['bosses'] as $mid => $def) {
                $out[(int) $mid] = $def;
            }
        }
        foreach ($this->mu() as $oid => $orow) {
            if (!empty($orow['share_kill']) && $orow['share_kill'] === $id && !empty($orow['bosses']) && is_array($orow['bosses'])) {
                foreach ($orow['bosses'] as $mid => $def) {
                    $out[(int) $mid] = $def;
                }
            }
        }

        return $out;
    }

    /** @param array<string,mixed> $row */
    private function faJiang(int $playerId, string $id, array $row): DungeonJieguo
    {
        if (class_exists('FubenRewardItems')) {
            \FubenRewardItems::ensure();
        }
        $hou = $this->faShu($playerId, $row);
        if (!$hou->ok) {
            return $hou;
        }
        if (!empty($row['reward_items']) && is_array($row['reward_items'])) {
            foreach ($row['reward_items'] as $it) {
                if (!is_array($it)) {
                    continue;
                }
                $gei = $this->faMing($playerId, (string) $it[0], (int) $it[1]);
                if (!$gei->ok) {
                    return $gei;
                }
            }
        }
        $this->xie($playerId, $this->jian($id, 'claimed'), $this->jin());
        if ($id === 'xyg') {
            $this->tongBu($playerId, 'xyg2');
            $this->xie($playerId, $this->jian('xyg2', 'active'), '1');
            $this->xie($playerId, $this->jian('xyg2', 'killed'), '');
            $this->xie($playerId, $this->jian('xyg2', 'claimed'), '');
        }
        $wen = isset($row['claim_lines']) && is_array($row['claim_lines']) ? $this->wenLie($row['claim_lines']) : ['副本完成！'];

        return new DungeonJieguo(true, 'claimed', $wen, $hou->hou);
    }

    /** @param array<string,mixed> $row */
    private function zaiKai(int $playerId, string $id, array $row): DungeonJieguo
    {
        $ming = (string) $row['re_activate_item'][0];
        $shu = (int) $row['re_activate_item'][1];
        if (!$this->kouMing($playerId, $ming, $shu)) {
            $wen = isset($row['need_item_fail']) ? (string) $row['need_item_fail'] : ('你没有' . $ming . 'x' . $shu . '！');

            return $this->cuo('error', [$wen]);
        }
        $this->xie($playerId, $this->jian($id, 'active'), '1');
        $this->xie($playerId, $this->jian($id, 'killed'), '');
        $this->xie($playerId, $this->jian($id, 'claimed'), '');
        $wen = isset($row['re_ok_text']) ? [(string) $row['re_ok_text']] : $this->wenZhang($row, 'ok_lines', 'ok_text');
        $wen[] = '失去' . $ming . 'x' . $shu;

        return $this->cheng('ok_cost', $wen);
    }

    /** @param array<string,mixed> $row */
    private function kouKai(int $playerId, string $id, array $row, bool $zai): DungeonJieguo
    {
        unset($zai);
        if (!empty($row['need_item']) && is_array($row['need_item'])) {
            $idWu = $this->wuPinId((string) $row['need_item'][0]);
            if ($idWu <= 0 || $this->shuLiang($playerId, $idWu) < (int) $row['need_item'][1]) {
                $wen = isset($row['need_item_fail']) ? (string) $row['need_item_fail'] : ('你没有' . $row['need_item'][0] . 'x' . (int) $row['need_item'][1] . '！');

                return $this->cuo('error', [$wen]);
            }
        }
        if (!empty($row['need_silver'])) {
            $yin = $this->shuZi($row['need_silver']);
            if (!$this->dai->faYinLiang($playerId, '-' . $yin)) {
                $wen = isset($row['need_silver_fail']) ? (string) $row['need_silver_fail'] : '银两不足！';

                return $this->cuo('error', [$wen]);
            }
        }
        if (!empty($row['need_item']) && is_array($row['need_item']) && !$this->kouMing($playerId, (string) $row['need_item'][0], (int) $row['need_item'][1])) {
            return $this->cuo('error', ['材料没有扣成，副本没有打开。']);
        }
        $this->xie($playerId, $this->jian($id, 'active'), '1');
        if (!empty($row['ok_cost_lines']) && is_array($row['ok_cost_lines'])) {
            $wen = $this->wenZhang($row, 'ok_lines', 'ok_text');
            foreach ($row['ok_cost_lines'] as $line) {
                $wen[] = (string) $line;
            }

            return $this->cheng('ok_cost', $wen);
        }

        return $this->cheng('ok', $this->wenZhang($row, 'ok_lines', 'ok_text'));
    }

    /**
     * @param list<string> $wen
     * @param list<array{0:string,1:int}> $wu
     */
    private function panSiFa(int $playerId, string $biao, string $jieDuan, int $jing, int $yin, int $sheng, array $wen, array $wu, int $huo = 0): DungeonJieguo
    {
        $row = [
            'reward_exp' => $jing,
            'reward_silver' => $yin,
            'reward_prestige' => [17, $sheng, '朱紫国声望'],
            'reward_active' => $huo,
        ];
        $hou = $this->faShu($playerId, $row);
        if (!$hou->ok) {
            return $hou;
        }
        foreach ($wu as $it) {
            $gei = $this->faMing($playerId, $it[0], $it[1]);
            if (!$gei->ok) {
                return $gei;
            }
        }
        $this->xie($playerId, $biao, $this->jin());
        if ($jieDuan !== '') {
            $this->xie($playerId, 'fb_psd_h_stage', $jieDuan);
        }

        return new DungeonJieguo(true, 'claimed', $wen, $hou->hou);
    }

    private function teShu(int $playerId, int $monsterId, int $dty): DungeonJieguo
    {
        unset($dty);
        if ($monsterId === 90268) {
            $gei = $this->faMing($playerId, '野兔骨', 2);
            if (!$gei->ok) {
                return $gei;
            }

            return $this->cheng('ok', ['得到野兔骨x2']);
        }
        if ($monsterId === 90315 || $monsterId === 90316) {
            $fid = $monsterId === 90316 ? 'cbd_h' : 'cbd';
            if (!$this->zhengKai($playerId, $fid) || $this->yiLing($playerId, $fid)) {
                return $this->cheng('ting', []);
            }
            $n = (int) $this->zhi($playerId, $this->jian($fid, 'kills')) + 1;
            if ($n > 5) {
                $n = 5;
            }
            $this->xie($playerId, $this->jian($fid, 'kills'), (string) $n);
            $this->xie($playerId, $this->jian($fid, 'tile'), '0');
            $shi = $fid === 'cbd_h' ? [5, 4, 2, 3, 3] : [1, 3, 3, 3, 2];
            $hang = [];
            $gei = $this->faMing($playerId, '〖大渡灵宝箱〗', 1);
            if (!$gei->ok) {
                return $gei;
            }
            $hang[] = '得到〖大渡灵宝箱〗x1';
            $liang = (int) $shi[$n - 1];
            $gei = $this->faMing($playerId, '〖因果石〗', $liang);
            if (!$gei->ok) {
                return $gei;
            }
            $hang[] = '得到〖因果石〗x' . $liang;
            $hang[] = '任务:' . ($fid === 'cbd_h' ? '*【渡灵】(困难)' : '*【渡灵】') . '(' . $n . '/5)';

            return $this->cheng('ting', $hang);
        }
        if ($monsterId === 90328) {
            if ($this->zhi($playerId, 'fb_anku_wei_exp') === '1') {
                return $this->cheng('ting', []);
            }
            $jing = $this->dai->faJingYan($playerId, '267200');
            if (!$jing['ok']) {
                return $this->cuo('error', ['经验没有加上，击杀没有记下。']);
            }
            $this->xie($playerId, 'fb_anku_wei_exp', '1');

            return new DungeonJieguo(true, 'ting', ['经验+267200'], [
                'level' => (int) $jing['level'],
                'exp' => (string) $jing['exp'],
                'bag' => (int) $jing['bag'],
            ]);
        }
        if ($monsterId === 90326) {
            $n = (int) $this->zhi($playerId, 'fb_ylgc_kuang');
            if ($n < 3) {
                $this->xie($playerId, 'fb_ylgc_kuang', (string) ($n + 1));
            }

            return $this->cheng('ting', []);
        }
        if ($monsterId === 90324) {
            $n = (int) $this->zhi($playerId, 'fb_ylgc_heiyi');
            if ($n >= 2) {
                return $this->cheng('ting', []);
            }
            $n++;
            $liang = $n === 1 ? 14 : 7;
            $gei = $this->faMing($playerId, '古树精气（碎片）', $liang);
            if (!$gei->ok) {
                return $gei;
            }
            $this->xie($playerId, 'fb_ylgc_heiyi', (string) $n);

            return $this->cheng('ting', ['得到古树精气（碎片）x' . $liang, '任务:浊气黑衣贼(' . $n . '/4)']);
        }

        return $this->cheng('ok', []);
    }

    /** @param array<string,mixed> $row */
    private function faShu(int $playerId, array $row): DungeonJieguo
    {
        $hou = null;
        if (!empty($row['reward_active'])) {
            $this->jiaHuo($playerId, (int) $row['reward_active']);
        }
        if (!empty($row['reward_exp'])) {
            $jing = $this->dai->faJingYan($playerId, $this->shuZi($row['reward_exp']));
            if (!$jing['ok']) {
                return $this->cuo('error', ['经验没有加上，奖励没有发放。']);
            }
            $hou = ['level' => (int) $jing['level'], 'exp' => (string) $jing['exp'], 'bag' => (int) $jing['bag']];
        }
        if (!empty($row['reward_silver']) && !$this->dai->faYinLiang($playerId, $this->shuZi($row['reward_silver']))) {
            return $this->cuo('error', ['银两没有加上，奖励没有发放。']);
        }
        if (!empty($row['reward_prestige']) && is_array($row['reward_prestige'])) {
            $pr = $row['reward_prestige'];
            $shengMing = isset($pr[2]) ? (string) $pr[2] : '';
            if (!$this->jiaSheng($playerId, (int) $pr[0], (int) $pr[1], $shengMing)) {
                return $this->cuo('error', ['声望没有加上，奖励没有发放。']);
            }
        }

        return new DungeonJieguo(true, 'shu', [], $hou);
    }

    private function jiaHuo(int $playerId, int $n): void
    {
        if ($n <= 0) {
            return;
        }
        $ri = $this->zhi($playerId, 'fuli_day');
        if ($ri !== $this->jin()) {
            $this->xie($playerId, 'fuli_day', $this->jin());
            $this->xie($playerId, 'fuli_pts', '0');
            $this->xie($playerId, 'fuli_src', '');
            $this->xie($playerId, 'fuli_claimed', '');
        }
        $this->xie($playerId, 'fuli_pts', (string) ((int) $this->zhi($playerId, 'fuli_pts') + $n));
    }

    private function jiaSheng(int $playerId, int $swid, int $delta, string $name = ''): bool
    {
        if ($delta === 0) {
            return true;
        }
        $db = $this->dai->lianJie();
        $cha = $db->prepare('SELECT swzz FROM xy_player_sw WHERE swid = ? AND wjid = ? FOR UPDATE');
        $cha->execute([$swid, $playerId]);
        $you = $cha->fetch();
        if (!is_array($you)) {
            $db->prepare('INSERT INTO xy_player_sw (swid, swzz, wjid) VALUES (?, 0, ?)')->execute([$swid, $playerId]);
        }
        $db->prepare('UPDATE xy_player_sw SET swzz = swzz + ? WHERE swid = ? AND wjid = ?')->execute([$delta, $swid, $playerId]);
        $du = $db->prepare('SELECT swzz FROM xy_player_sw WHERE swid = ? AND wjid = ?');
        $du->execute([$swid, $playerId]);
        $now = $du->fetchColumn();
        $this->xieShengYe($playerId, $name, $delta, $now === false ? 0 : (int) $now);

        return true;
    }

    /** 声望页读 sw.ini。领奖只写 xy_player_sw 时，页面一直是 0。 */
    private function xieShengYe(int $playerId, string $name, int $delta, int $sqlNow): void
    {
        if ($name === '') {
            return;
        }
        try {
            class_exists('DbIniStore');
            $file = 'ache/' . $playerId . '/sw.ini';
            // 本文件在 Hxxy\Module\Dungeon 里。不写前导反斜杠会去找本命名空间的类，领奖事务被回滚。
            if (!class_exists('DbIniStore', false) || !\DbIniStore::isFile($file)) {
                return;
            }
            if (!class_exists('iniFile', false)) {
                $p = dirname(__DIR__, 2) . '/Game/Runtime/iniclass.php';
                if (is_file($p)) {
                    require_once $p;
                }
            }
            if (!class_exists('iniFile', false)) {
                return;
            }
            $f = new \iniFile($file);
            $old = $f->getItem('声望值', $name);
            $old = ($old === null || $old === '') ? 0 : (int) $old;
            $show = $sqlNow;
            $raised = $old + $delta;
            if ($raised > $show) {
                $show = $raised;
            }
            if ($show !== $old) {
                $f->updItem('声望值', [$name => $show]);
            }
        } catch (Throwable $e) {
            error_log('dungeon prestige: ' . $e->getMessage());
        }
    }

    private function faMing(int $playerId, string $ming, int $shu): DungeonJieguo
    {
        if ($shu <= 0) {
            return $this->cheng('ok', []);
        }
        $id = $this->wuPinId($ming);
        if ($id <= 0) {
            return $this->cuo('error', [$ming . '还没有入库，奖励没有发放。']);
        }
        $zhong = $this->zhongLiang($id, $shu);
        if ($zhong !== '0' && $this->dai->fuZhongBuGou($playerId, $zhong)) {
            return $this->cuo('man', ['背包放不下，奖励没有发放。']);
        }
        $ma = $this->dai->faDaoJu($playerId, $id, (string) $shu, 'fuben');
        if ($ma !== 'ok') {
            return $this->cuo('man', ['背包放不下，奖励没有发放。']);
        }

        return $this->cheng('ok', []);
    }

    private function kouMing(int $playerId, string $ming, int $shu): bool
    {
        $id = $this->wuPinId($ming);
        if ($id <= 0 || $shu <= 0) {
            return false;
        }

        return $this->dai->kouWuPin($playerId, $id, (string) $shu, 'fuben');
    }

    private function wuPinId(string $ming): int
    {
        if (isset($this->wuHao[$ming])) {
            return $this->wuHao[$ming];
        }
        $cha = $this->dai->lianJie()->prepare('SELECT id FROM item_def WHERE name = ? ORDER BY id ASC LIMIT 1');
        $cha->execute([$ming]);
        $id = $cha->fetchColumn();
        $hao = $id === false ? 0 : (int) $id;
        if ($hao <= 0 && class_exists('FubenRewardItems')) {
            \FubenRewardItems::ensure();
            $cha->execute([$ming]);
            $id = $cha->fetchColumn();
            $hao = $id === false ? 0 : (int) $id;
        }
        $this->wuHao[$ming] = $hao;

        return $this->wuHao[$ming];
    }

    private function shuLiang(int $playerId, int $itemId): int
    {
        $cha = $this->dai->lianJie()->prepare("SELECT COALESCE(SUM(qty), 0) FROM player_item WHERE player_id = ? AND item_id = ? AND location = 'bag'");
        $cha->execute([$playerId, $itemId]);

        return (int) $cha->fetchColumn();
    }

    private function zhongLiang(int $itemId, int $shu): string
    {
        $cha = $this->dai->lianJie()->prepare('SELECT weight FROM item_def WHERE id = ?');
        $cha->execute([$itemId]);
        $zhong = (int) $cha->fetchColumn();
        if ($zhong <= 0 || $shu <= 0) {
            return '0';
        }

        return (string) ($zhong * $shu);
    }

    private function zhengKai(int $playerId, string $id): bool
    {
        return $this->zhi($playerId, $this->jian($id, 'active')) === '1';
    }

    private function yiLing(int $playerId, string $id): bool
    {
        return $this->zhi($playerId, $this->jian($id, 'claimed')) === $this->jin();
    }

    private function yiSha(int $playerId, string $id, int $monsterId): bool
    {
        return $this->yiShaJian($playerId, $id, 'b' . $monsterId);
    }

    private function yiShaJian(int $playerId, string $id, string $jian): bool
    {
        $s = $this->zhi($playerId, $this->jian($id, 'killed'));
        if ($s === '') {
            return false;
        }

        return in_array($jian, explode('|', trim($s, '|')), true);
    }

    private function biaoSha(int $playerId, string $id, string $jian): void
    {
        if ($this->yiShaJian($playerId, $id, $jian)) {
            return;
        }
        $k = $this->jian($id, 'killed');
        $s = trim($this->zhi($playerId, $k), '|');
        $this->xie($playerId, $k, $s === '' ? $jian . '|' : $s . '|' . $jian . '|');
    }

    /** @return array<string,bool> */
    private function xiangYi(int $playerId): array
    {
        $s = $this->zhi($playerId, $this->jian('ywdt', 'chests'));
        $out = [];
        foreach ($s === '' ? [] : explode('|', $s) as $who) {
            if ($who !== '') {
                $out[$who] = true;
            }
        }

        return $out;
    }

    /** @param mixed $pool @return list<array{0:string,1:int}> */
    private function touDiao(mixed $pool): array
    {
        if (!is_array($pool)) {
            $chi = [
                'ql_common' => [
                    ['〖蓝玫瑰〗', 75, 100, 1, 3],
                    ['〖白玫瑰〗', 50, 100, 1, 2],
                    ['〖蕴神丹〗', 75, 100, 1, 3],
                    ['【1万法宝经验卷轴】', 40, 100, 3, 5],
                    ['【暴戾符文】', 100, 100, 1, 2],
                ],
                'ql_heiqi' => [
                    ['〖蕴神丹〗', 75, 100, 1, 3],
                    ['〖5万法宝经验卷轴〗', 60, 100, 3, 5],
                    ['【暴戾符文】', 100, 100, 1, 2],
                    ['【黑麒将军战利品】', 100, 100, 1, 1],
                    ['〖10万法宝经验卷轴〗', 60, 100, 3, 5],
                    ['【仙灵丹】', 60, 100, 3, 5],
                ],
            ];
            $pool = $chi[(string) $pool] ?? [];
        }
        $out = [];
        foreach ($pool as $d) {
            if (!is_array($d)) {
                continue;
            }
            $mu = max(1, (int) $d[2]);
            if (mt_rand(1, $mu) > (int) $d[1]) {
                continue;
            }
            $lo = max(1, (int) $d[3]);
            $hi = max($lo, (int) $d[4]);
            $out[] = [(string) $d[0], mt_rand($lo, $hi)];
        }

        return $out;
    }

    /** @param array{level:int,exp:string,bag:int} $hou */
    private function xieDeng(int $playerId, array $hou): void
    {
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false)) {
            return;
        }
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!\DbIniStore::fileExists($wenjian)) {
            return;
        }
        $ini = new \iniFile($wenjian);
        $ini->updItem('玩家信息', ['等级' => (int) $hou['level'], '经验' => (string) $hou['exp'], '背包容量' => (int) $hou['bag']]);
        if (class_exists('DbIniStore', false)) {
            \DbIniStore::unlinkPath('ache/' . $playerId . '/ztt.ini');
        }
    }

    /** @return array<string,array<string,mixed>> */
    private function mu(): array
    {
        if ($this->ce !== null) {
            return $this->ce;
        }
        $rows = require __DIR__ . '/catalog.php';
        $this->ce = [];
        if (is_array($rows)) {
            foreach ($rows as $row) {
                if (is_array($row) && isset($row['id'])) {
                    $this->ce[(string) $row['id']] = $row;
                }
            }
        }

        return $this->ce;
    }

    /** @return array<string,mixed>|null */
    private function hang(string $id): ?array
    {
        $mu = $this->mu();

        return $mu[$id] ?? null;
    }

    private function jian(string $id, string $hou): string
    {
        return 'fb_' . $id . '_' . $hou;
    }

    private function zhi(int $playerId, string $k): string
    {
        $db = $this->dai->lianJie();
        $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
            ->execute([$playerId, $k, '']);
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? FOR UPDATE');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    private function xie(int $playerId, string $k, string $v): void
    {
        $this->zhi($playerId, $k);
        $this->dai->lianJie()->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?')->execute([$v, $playerId, $k]);
    }

    /** @param array<string,mixed> $row @return list<string> */
    private function wenZhang(array $row, string $lie, string $wen): array
    {
        if ($lie !== $wen && !empty($row[$lie]) && is_array($row[$lie])) {
            return $this->wenLie($row[$lie]);
        }
        $yuan = isset($row[$wen]) ? (string) $row[$wen] : '';
        if ($yuan === '') {
            return [];
        }

        return array_values(array_filter(explode(' / ', $yuan), static fn (string $s): bool => $s !== ''));
    }

    /** @param array<mixed> $lie @return list<string> */
    private function wenLie(array $lie): array
    {
        $out = [];
        foreach ($lie as $line) {
            $out[] = (string) $line;
        }

        return $out;
    }

    private function shuZi(mixed $n): string
    {
        if (is_int($n)) {
            return (string) $n;
        }
        if (is_float($n)) {
            return sprintf('%.0f', $n);
        }
        $s = preg_replace('/\D/', '', (string) $n);

        return $s === null || $s === '' ? '0' : $s;
    }

    private function jin(): string
    {
        return date('Y-m-d');
    }

    /** @param list<string> $hang */
    private function cheng(string $ma, array $hang, ?array $hou = null): DungeonJieguo
    {
        return new DungeonJieguo(true, $ma, $hang, $hou);
    }

    /** @param list<string> $hang */
    private function cuo(string $ma, array $hang): DungeonJieguo
    {
        return new DungeonJieguo(false, $ma, $hang);
    }

    /** 页面上带上数据库原文。已经是给玩家看的那句就不再包一层。 */
    private function duan(string $wen): string
    {
        $wen = trim(preg_replace('/\s+/', ' ', $wen) ?? '');
        if ($wen === '' || preg_match('//u', $wen) !== 1) {
            return '系统繁忙，请稍后再试。';
        }
        if (strlen($wen) > 180) {
            $wen = substr($wen, 0, 180);
            if (preg_match('//u', $wen) !== 1) {
                $wen = substr($wen, 0, 120);
            }
        }
        if (str_starts_with($wen, '系统繁忙')) {
            return $wen;
        }

        return '系统繁忙，请稍后再试。（' . $wen . '）';
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Dungeon;

use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use Throwable;

/**
 * 边缘击杀、传送和一次性消耗。
 * 调用方只负责算出要发什么。扣钱、发物品和写标记都在背包锁的同一笔事务里。
 */
final class EdgePay
{
    private ?array $deng = null;

    /** @var array<string,int> */
    private array $wuHao = [];

    public function __construct(private readonly BagService $dai)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    /** @param callable(self):DungeonJieguo $ban */
    public function zhiXing(int $playerId, callable $ban): DungeonJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->cuo('wu', ['玩家不正确。']);
        }
        if (!$this->dai->suoWan($playerId)) {
            return $this->cuo('mang', ['系统繁忙，请稍后再试。']);
        }
        $this->deng = null;
        try {
            $this->dai->kaiShiWu();
            try {
                $jie = $ban($this);
                if (!$jie->ok) {
                    $this->dai->cheHuiWu();

                    return new DungeonJieguo(false, $jie->ma, $jie->hang);
                }
                $this->dai->tiJiaoWu();
            } catch (Throwable $e) {
                $this->dai->cheHuiWu();
                error_log('dungeon: ' . $e->getMessage());

                return $this->cuo('mang', ['系统繁忙，请稍后再试。']);
            }
            $hou = $jie->hou ?? $this->deng;
            if ($hou !== null && (int) ($hou['level'] ?? 0) > 0) {
                try {
                    $this->dai->xieJingYan($playerId, (int) $hou['level'], (string) $hou['exp'], (int) $hou['bag']);
                } catch (Throwable) {
                }
            }

            return $hou === $jie->hou ? $jie : new DungeonJieguo(true, $jie->ma, $jie->hang, $hou);
        } catch (Throwable $e) {
            $this->dai->cheHuiWu();
            error_log('dungeon: ' . $e->getMessage());

            return $this->cuo('mang', ['系统繁忙，请稍后再试。']);
        } finally {
            $this->dai->jieWan($playerId);
        }
    }

    /** 两秒内同一目的地只扣一次。第二次直接放行，不再扣银两。 */
    public function kouChuan(int $playerId, string $yin, string $biao): DungeonJieguo
    {
        $shu = ltrim($yin, '+-');
        if ($shu === '' || $shu === '0') {
            return $this->cuo('error', ['传送费用不对。']);
        }

        return $this->zhiXing($playerId, function (self $p) use ($playerId, $shu, $biao): DungeonJieguo {
            $jiu = $p->zhi($playerId, 'chuan_biao');
            $shi = (int) $p->zhi($playerId, 'chuan_at');
            if ($jiu === $biao && $shi > 0 && (time() - $shi) < 2) {
                return $p->cheng('already', []);
            }
            if (!$this->dai->faYinLiang($playerId, '-' . $shu)) {
                return $p->cuo('error', ['银两不足，没有传送。']);
            }
            $p->xie($playerId, 'chuan_biao', $biao);
            $p->xie($playerId, 'chuan_at', (string) time());

            return $p->cheng('ok', ['银两-' . $shu]);
        });
    }

    /** 同一只怪两秒内只扣一副芭蕉骨。下一场战斗仍然要扣。 */
    public function guGu(int $playerId, int $mid): DungeonJieguo
    {
        return $this->zhiXing($playerId, function (self $p) use ($playerId, $mid): DungeonJieguo {
            if ($p->zhi($playerId, 'fb_bjd_h_active') !== '1' || $p->zhi($playerId, 'fb_bjd_h_claimed') === $p->jin()) {
                return $p->cheng('skip', []);
            }
            $k = 'fb_bjd_bone_' . $mid;
            $shi = (int) $p->zhi($playerId, $k);
            if ($shi > 0 && (time() - $shi) < 2) {
                return $p->cheng('already', []);
            }
            if (!$p->kouMing($playerId, '芭蕉骨', 15)) {
                return $p->cheng('skip', []);
            }
            $p->xie($playerId, $k, (string) time());

            return $p->cheng('ok', ['失去芭蕉骨x15']);
        });
    }

    /** 金豆和进度一起改。已领取标记不动，不能靠重置再领一次。 */
    public function chongLu(int $playerId): DungeonJieguo
    {
        return $this->zhiXing($playerId, function (self $p) use ($playerId): DungeonJieguo {
            if (!$p->kouMing($playerId, '〖金豆〗', 1)) {
                return $p->cuo('error', ['你没有〖金豆〗x1！']);
            }
            $p->xie($playerId, 'fb_ljl_h_active', '0');
            $p->xie($playerId, 'fb_ljl_h_killed', '');

            return $p->cheng('ok', ['失去〖金豆〗x1']);
        });
    }

    public function jiaCi(int $playerId, int $hdid): DungeonJieguo
    {
        if ($hdid <= 0) {
            return $this->cuo('wu', []);
        }

        return $this->zhiXing($playerId, function (self $p) use ($playerId, $hdid): DungeonJieguo {
            $biao = 'hd' . $playerId;
            $db = $this->dai->lianJie();
            $db->prepare('UPDATE `' . $biao . '` SET hdcs = hdcs + 1 WHERE hdid = ?')->execute([$hdid]);
            $cha = $db->prepare('SELECT hdcs FROM `' . $biao . '` WHERE hdid = ? LIMIT 1');
            $cha->execute([$hdid]);
            $n = $cha->fetchColumn();

            return $p->cheng('ok', [$n === false ? '0' : (string) $n]);
        });
    }

    public function zhi(int $playerId, string $k): string
    {
        $db = $this->dai->lianJie();
        $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
            ->execute([$playerId, $k, '']);
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? FOR UPDATE');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    public function xie(int $playerId, string $k, string $v): void
    {
        $this->zhi($playerId, $k);
        $this->dai->lianJie()->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?')->execute([$v, $playerId, $k]);
    }

    public function faJingYan(int $playerId, int $shu): DungeonJieguo
    {
        if ($shu <= 0) {
            return $this->cheng('ok', []);
        }
        $r = $this->dai->faJingYan($playerId, (string) $shu);
        if (!$r['ok']) {
            return $this->cuo('error', ['经验没有加上，这一笔已退回。']);
        }
        if ((int) $r['level'] > 0) {
            $this->deng = ['level' => (int) $r['level'], 'exp' => (string) $r['exp'], 'bag' => (int) $r['bag']];
        }
        $hang = ['经验+' . $shu];
        if ((int) $r['up'] > 0) {
            $hang[] = '恭喜你！升级了（目前等级：' . (int) $r['up'] . '级）';
        }

        return $this->cheng('ok', $hang);
    }

    public function faYin(int $playerId, int $shu): DungeonJieguo
    {
        if ($shu === 0) {
            return $this->cheng('ok', []);
        }
        $bian = $shu > 0 ? (string) $shu : (string) $shu;
        if (!$this->dai->faYinLiang($playerId, $bian)) {
            return $this->cuo('error', ['银两没有加上，这一笔已退回。']);
        }

        return $this->cheng('ok', [$shu > 0 ? '银两+' . $shu : '银两' . $shu]);
    }

    public function faMing(int $playerId, string $ming, int $shu, bool $keQue = false): DungeonJieguo
    {
        if ($shu <= 0) {
            return $this->cheng('ok', []);
        }
        $id = $this->wuPinId($ming);
        if ($id <= 0) {
            return $keQue ? $this->cheng('ok', []) : $this->cuo('error', [$ming . '还没有入库，奖励没有发放。']);
        }
        $zhong = $this->zhongLiang($id, $shu);
        if ($zhong !== '0' && $this->dai->fuZhongBuGou($playerId, $zhong)) {
            return $this->cuo('man', ['背包放不下，奖励没有发放。']);
        }
        if ($this->dai->faDaoJu($playerId, $id, (string) $shu, 'edge') !== 'ok') {
            return $this->cuo('man', ['背包放不下，奖励没有发放。']);
        }

        return $this->cheng('ok', ['得到' . $ming . 'x' . $shu]);
    }

    public function kouMing(int $playerId, string $ming, int $shu): bool
    {
        $id = $this->wuPinId($ming);
        if ($id <= 0 || $shu <= 0) {
            return false;
        }

        return $this->dai->kouWuPin($playerId, $id, (string) $shu, 'edge');
    }

    public function jiaHuo(int $playerId, int $n): void
    {
        if ($n === 0) {
            return;
        }
        $ri = $this->zhi($playerId, 'fuli_day');
        if ($ri !== $this->jin()) {
            $this->xie($playerId, 'fuli_day', $this->jin());
            $this->xie($playerId, 'fuli_pts', '0');
        }
        $this->xie($playerId, 'fuli_pts', (string) ((int) $this->zhi($playerId, 'fuli_pts') + $n));
    }

    public function jin(): string
    {
        return date('Y-m-d');
    }

    /** @param list<string> $hang */
    public function cheng(string $ma, array $hang, ?array $hou = null): DungeonJieguo
    {
        return new DungeonJieguo(true, $ma, $hang, $hou);
    }

    /** @param list<string> $hang */
    public function cuo(string $ma, array $hang): DungeonJieguo
    {
        return new DungeonJieguo(false, $ma, $hang);
    }

    private function wuPinId(string $ming): int
    {
        if (isset($this->wuHao[$ming])) {
            return $this->wuHao[$ming];
        }
        $cha = $this->dai->lianJie()->prepare('SELECT id FROM item_def WHERE name = ? ORDER BY id ASC LIMIT 1');
        $cha->execute([$ming]);
        $id = $cha->fetchColumn();
        $this->wuHao[$ming] = $id === false ? 0 : (int) $id;

        return $this->wuHao[$ming];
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
}

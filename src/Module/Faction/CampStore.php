<?php

declare(strict_types=1);

namespace Hxxy\Module\Faction;

use Hxxy\Player\BagDongzuo;
use Hxxy\Player\BagService;
use PDO;
use Throwable;

/**
 * 阐教 / 截教。身份和贡献只写 player_kv。
 * 入营、退营、加减贡献、升一格精炼，都在玩家背包锁里的同一笔事务里完成。
 */
final class CampStore
{
    use CampShang;

    /** @var list<string> */
    public const YING = ['阐教', '截教'];

    public function __construct(private readonly BagService $dai)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    /** 当前档位升一档要扣的贡献。已满 4 档时是 0。 */
    public static function jingFei(int $dang): int
    {
        if ($dang < 0 || $dang >= 4) {
            return 0;
        }

        return 100 * ($dang + 1);
    }

    public function duGong(int $playerId): string
    {
        $cha = $this->dai->lianJie()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ?');
        $cha->execute([$playerId, 'camp_gx']);
        $v = $cha->fetchColumn();
        $s = ltrim(preg_replace('/\D/', '', is_string($v) ? $v : '') ?? '', '0');

        return $s === '' ? '0' : $s;
    }

    /** @return array<int,int> */
    public function duLian(int $playerId): array
    {
        $chu = [];
        $cha = $this->dai->lianJie()->prepare('SELECT k, v FROM player_kv WHERE player_id = ? AND k IN (?, ?, ?, ?)');
        $cha->execute([$playerId, 'camp_ref1', 'camp_ref2', 'camp_ref3', 'camp_ref4']);
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $ge = (int) substr((string) $hang['k'], -1);
            if ($ge >= 1 && $ge <= 4) {
                $chu[$ge] = max(0, min(4, (int) $hang['v']));
            }
        }
        for ($i = 1; $i <= 4; $i++) {
            if (!isset($chu[$i])) {
                $chu[$i] = 0;
            }
        }

        return $chu;
    }

    public function duYing(int $playerId): string
    {
        $cha = $this->dai->lianJie()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ?');
        $cha->execute([$playerId, 'camp']);
        $v = $cha->fetchColumn();

        return is_string($v) ? $v : '';
    }

    public function ruYing(int $playerId, string $ying): CangJieguo
    {
        if (!in_array($ying, self::YING, true)) {
            return $this->jie(false, 'cuo', '没有这个阵营。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $ying): CangJieguo {
            $db = $dai->lianJie();
            $xian = $this->kv($db, $playerId, 'camp');
            if ($xian !== '') {
                return $this->jie(false, 'you', '您的条件不符合！');
            }
            $this->kv($db, $playerId, 'camp_gx');
            $this->xie($db, $playerId, 'camp', $ying);
            $this->xie($db, $playerId, 'camp_gx', '0');
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '你已加入' . $ying . '。');
        });
    }

    public function tuiYing(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            $xian = $this->kv($db, $playerId, 'camp');
            if ($xian === '') {
                return $this->jie(false, 'wu', '您的条件不符合！');
            }
            $this->kv($db, $playerId, 'camp_gx');
            $this->xie($db, $playerId, 'camp', '');
            $this->xie($db, $playerId, 'camp_gx', '0');
            $dai->tiJiaoWu();
            $ce = $xian === '截教' ? '魔' : '仙';

            return $this->jie(true, 'ok', '你已经退出呢了' . $ce . '阵营，阵营贡献值清空，祝你好运！');
        });
    }

    public function jiaGong(int $playerId, int $n): CangJieguo
    {
        if ($n <= 0) {
            return $this->jie(false, 'cuo', '贡献数量不正确。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $n): CangJieguo {
            $db = $dai->lianJie();
            if ($this->kv($db, $playerId, 'camp') === '') {
                return $this->jie(false, 'wu', '请先加入阵营。');
            }
            $you = $this->shu($this->kv($db, $playerId, 'camp_gx'));
            $xin = $this->jia($you, (string) $n);
            $this->xie($db, $playerId, 'camp_gx', $xin);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '阵营贡献增加 ' . $n . '，现有 ' . $xin . '。');
        });
    }

    public function kouGong(int $playerId, int $n): CangJieguo
    {
        if ($n <= 0) {
            return $this->jie(false, 'cuo', '贡献数量不正确。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $n): CangJieguo {
            $db = $dai->lianJie();
            if ($this->kv($db, $playerId, 'camp') === '') {
                return $this->jie(false, 'wu', '请先加入阵营。');
            }
            $you = $this->shu($this->kv($db, $playerId, 'camp_gx'));
            if (!BagDongzuo::gou($you, (string) $n)) {
                return $this->jie(false, 'shao', '阵营贡献值不足（需要' . $n . '）。');
            }
            $xin = $this->jian($you, (string) $n);
            $this->xie($db, $playerId, 'camp_gx', $xin);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '阵营贡献减少 ' . $n . '，现有 ' . $xin . '。');
        });
    }

    /** 四格里的一格升一档。格号 1 到 4。贡献不够时这一格不变。 */
    public function jingLian(int $playerId, int $ge): CangJieguo
    {
        if ($ge < 1 || $ge > 4) {
            return $this->jie(false, 'cuo', '参数错误。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $ge): CangJieguo {
            $db = $dai->lianJie();
            if ($this->kv($db, $playerId, 'camp') === '') {
                return $this->jie(false, 'wu', '请先加入阵营。');
            }
            $jian = 'camp_ref' . $ge;
            $dang = max(0, min(4, (int) $this->kv($db, $playerId, $jian)));
            $fei = self::jingFei($dang);
            if ($fei === 0) {
                return $this->jie(false, 'man', '已达到最高精炼等级。');
            }
            $you = $this->shu($this->kv($db, $playerId, 'camp_gx'));
            if (!BagDongzuo::gou($you, (string) $fei)) {
                return $this->jie(false, 'shao', '阵营贡献值不足（需要' . $fei . '）。');
            }
            $this->xie($db, $playerId, 'camp_gx', $this->jian($you, (string) $fei));
            $this->xie($db, $playerId, $jian, (string) ($dang + 1));
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '第 ' . $ge . ' 格升到 ' . ($dang + 1) . ' 档。');
        });
    }

    /** @param callable(BagService):CangJieguo $ban */
    private function zuo(int $playerId, callable $ban): CangJieguo
    {
        if (!$this->dai->suoWan($playerId)) {
            return $this->jie(false, 'mang', '系统繁忙，请稍后再试。');
        }
        try {
            $this->dai->kaiShiWu();
            $jie = $ban($this->dai);
            if ($this->dai->lianJie()->inTransaction()) {
                $this->dai->cheHuiWu();
            }

            return $jie;
        } catch (Throwable) {
            $this->dai->cheHuiWu();

            return $this->jie(false, 'mang', '系统繁忙，请稍后再试。');
        } finally {
            $this->dai->jieWan($playerId);
        }
    }

    private function kv(PDO $db, int $playerId, string $k): string
    {
        $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
            ->execute([$playerId, $k, '']);
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? FOR UPDATE');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return $v === false ? '' : (string) $v;
    }

    private function xie(PDO $db, int $playerId, string $k, string $v): void
    {
        $db->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?')->execute([$v, $playerId, $k]);
    }

    private function shu(string $v): string
    {
        $s = ltrim(preg_replace('/\D/', '', $v) ?? '', '0');

        return $s === '' ? '0' : $s;
    }

    private function jia(string $a, string $b): string
    {
        $a = $this->shu($a);
        $b = $this->shu($b);
        $i = strlen($a) - 1;
        $j = strlen($b) - 1;
        $jin = 0;
        $out = '';
        while ($i >= 0 || $j >= 0 || $jin > 0) {
            $x = $i >= 0 ? (int) $a[$i] : 0;
            $y = $j >= 0 ? (int) $b[$j] : 0;
            $he = $x + $y + $jin;
            $out = (string) ($he % 10) . $out;
            $jin = intdiv($he, 10);
            $i--;
            $j--;
        }

        return $this->shu($out);
    }

    private function jian(string $a, string $b): string
    {
        $a = $this->shu($a);
        $b = $this->shu($b);
        $i = strlen($a) - 1;
        $j = strlen($b) - 1;
        $jie = 0;
        $out = '';
        while ($i >= 0) {
            $x = (int) $a[$i] - $jie;
            $y = $j >= 0 ? (int) $b[$j] : 0;
            if ($x < $y) {
                $x += 10;
                $jie = 1;
            } else {
                $jie = 0;
            }
            $out = (string) ($x - $y) . $out;
            $i--;
            $j--;
        }

        return $this->shu($out);
    }

    private function jie(bool $ok, string $ma, string $wen, int $bian = 0): CangJieguo
    {
        return new CangJieguo($ok, $ma, $wen, $bian);
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Dongtian;

use Hxxy\Player\BagService;

/**
 * 洞天福地的祝福、进层和小兽爪。
 * 费用和物品仍按原来的规则。连点交给全站刷新校验。
 */
final class DongtianStore
{
    public const QU = 93;

    public function __construct(private readonly BagService $bao)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    public static function zhuFuWen(int $ceng): string
    {
        if ($ceng === 6) {
            return '领取通天福地第六层祝福';
        }

        return '领取洞天福地第' . self::zhongWen($ceng) . '层祝福';
    }

    public static function cengWen(int $ceng): string
    {
        $biao = [
            1 => '【洞天福地】第一层（1万两）',
            2 => '【洞天福地】第二层（2万两）',
            3 => '【洞天福地】第三层（3万两）',
            4 => '【洞天福地】第四层（4万两）',
            5 => '【洞天福地】第五层（10万两）',
            6 => '【洞天福地】第六层（100万两）',
        ];

        return $biao[$ceng] ?? '';
    }

    /** 每一层打死一只怪都掉这些银两。层数越高，掉得越多。 */
    public static function cengYin(int $ceng): int
    {
        $biao = [
            1 => 8000,
            2 => 15000,
            3 => 25000,
            4 => 40000,
            5 => 80000,
            6 => 150000,
        ];

        return $biao[$ceng] ?? 8000;
    }

    /**
     * 铜钱小妖、金钱小妖：每只都掉银两，并掉一块【宝物碎片】。
     *
     * @return list<string>
     */
    public function jiSha(int $playerId, int $monsterId, int $dtx, int $dty): array
    {
        if ($monsterId !== 31101 && $monsterId !== 31102) {
            return [];
        }
        $ceng = ($dtx === self::QU && $dty >= 0 && $dty <= 5) ? $dty + 1 : ($monsterId === 31102 ? 2 : 1);
        $hang = [];
        $yin = self::cengYin($ceng);
        if ($this->bao->faYinLiang($playerId, (string) $yin)) {
            $hang[] = '银两+' . $yin;
        }
        $sui = $this->wuHao('【宝物碎片】');
        if ($sui > 0 && $this->bao->faDaoJu($playerId, $sui, '1', 'dongtian:drop') === 'ok') {
            $hang[] = '得到【宝物碎片】x1';
        }

        return $hang;
    }

    public static function cengFei(int $ceng): string
    {
        $fei = [
            1 => '10000',
            2 => '20000',
            3 => '30000',
            4 => '40000',
            5 => '100000',
            6 => '1000000',
        ];

        return $fei[$ceng] ?? '0';
    }

    /** @return array{qu:string,wen:string} */
    public function dian(int $playerId, string $dai): array
    {
        if (str_starts_with($dai, 'dtfd_bless_')) {
            $guo = $this->ling($playerId, (int) substr($dai, 11));

            return ['qu' => 'wen', 'wen' => $guo === 'ok' ? '你已经领取了20分钟洞天福地祝福！' : '领取失败！'];
        }
        if (str_starts_with($dai, 'dtfd_go_')) {
            $guo = $this->jin($playerId, (int) substr($dai, 8));
            if ($guo === 'ok') {
                return ['qu' => 'scene', 'wen' => ''];
            }

            return ['qu' => 'wen', 'wen' => $guo === 'need_silver' ? '银两不足！' : '请先领取对应层的洞天福地祝福再进入！'];
        }
        if ($dai === 'dtfd_buyclaw') {
            $guo = $this->maiZhua($playerId);

            return ['qu' => 'wen', 'wen' => $guo === 'need' ? '购买需要1亿银两和【宝物碎片】x100' : '你购买了【小兽爪】！'];
        }
        if ($dai === 'dtfd_upclaw') {
            $guo = $this->shengZhua($playerId);

            return ['qu' => 'wen', 'wen' => $guo === 'need' ? '升级需要30亿银两和【宝物碎片】x500' : '【小兽爪】升级成功！'];
        }

        return ['qu' => 'wen', 'wen' => '没有这个洞天操作。'];
    }

    public function ling(int $playerId, int $ceng): string
    {
        if ($ceng < 1 || $ceng > 6) {
            return '没有这一层！';
        }
        $this->xie($playerId, 'dtfd_bless_floor', (string) $ceng);
        $this->xie($playerId, 'dtfd_bless_until', date('Y-m-d H:i:s', time() + 20 * 60));

        return 'ok';
    }

    public function jin(int $playerId, int $ceng): string
    {
        if ($ceng < 1 || $ceng > 6) {
            return 'no_floor';
        }
        if (!$this->keJin($playerId, $ceng)) {
            return 'need_bless';
        }
        $fei = self::cengFei($ceng);
        if ($fei !== '0' && !$this->bao->faYinLiang($playerId, '-' . $fei)) {
            return 'need_silver';
        }
        $this->xieCeng($playerId, $ceng);

        return 'ok';
    }

    public function maiZhua(int $playerId): string
    {
        $sui = $this->wuHao('【宝物碎片】');
        $zhua = $this->wuHao('【小兽爪】');
        if ($sui <= 0 || $zhua <= 0 || !BagService::gou($this->shuLiang($playerId, $sui), '100')) {
            return 'need';
        }
        if (!$this->bao->faYinLiang($playerId, '-100000000')) {
            return 'need';
        }
        if (!$this->bao->kouWuPin($playerId, $sui, '100', 'dongtian:buy_claw')) {
            $this->bao->faYinLiang($playerId, '100000000');

            return 'need';
        }
        $this->bao->faDaoJu($playerId, $zhua, '1', 'dongtian:buy_claw');

        return 'ok';
    }

    public function shengZhua(int $playerId): string
    {
        $sui = $this->wuHao('【宝物碎片】');
        $zhua = $this->wuHao('【小兽爪】');
        $sheng = $this->wuHao('【小兽爪（升级）】');
        if ($sui <= 0 || $zhua <= 0 || !BagService::gou($this->shuLiang($playerId, $sui), '500') || !BagService::gou($this->shuLiang($playerId, $zhua), '1')) {
            return 'need';
        }
        if (!$this->bao->faYinLiang($playerId, '-3000000000')) {
            return 'need';
        }
        if (!$this->bao->kouWuPin($playerId, $sui, '500', 'dongtian:up_claw')) {
            $this->bao->faYinLiang($playerId, '3000000000');

            return 'need';
        }
        if ($sheng > 0) {
            $this->bao->kouWuPin($playerId, $zhua, '1', 'dongtian:up_claw');
            $this->bao->faDaoJu($playerId, $sheng, '1', 'dongtian:up_claw');
        }

        return 'ok';
    }

    private function keJin(int $playerId, int $ceng): bool
    {
        $dao = $this->du($playerId, 'dtfd_bless_until');
        $cengYi = (int) $this->du($playerId, 'dtfd_bless_floor');
        if ($dao === '' || $dao < date('Y-m-d H:i:s')) {
            return false;
        }

        return $cengYi === $ceng || $cengYi >= $ceng;
    }

    private function xieCeng(int $playerId, int $ceng): void
    {
        if (!class_exists('iniFile', false)) {
            return;
        }
        $ini = new \iniFile('ache/' . $playerId . '/user.ini');
        $ini->updItem('地图坐标', ['x' => self::QU, 'y' => $ceng - 1]);
    }

    private function wuHao(string $ming): int
    {
        $cha = $this->bao->lianJie()->prepare('SELECT id FROM item_def WHERE name = ? LIMIT 1');
        $cha->execute([$ming]);
        $id = $cha->fetchColumn();

        return $id === false ? 0 : (int) $id;
    }

    private function shuLiang(int $playerId, int $wu): string
    {
        $cha = $this->bao->lianJie()->prepare(
            "SELECT CAST(COALESCE(SUM(qty),0) AS CHAR) FROM player_item WHERE player_id = ? AND location = 'bag' AND item_id = ?"
        );
        $cha->execute([$playerId, $wu]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '0' : (string) $v;
    }

    private function du(int $playerId, string $jian): string
    {
        $cha = $this->bao->lianJie()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
        $cha->execute([$playerId, $jian]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    private function xie(int $playerId, string $jian, string $zhi): void
    {
        $this->bao->lianJie()->prepare(
            'INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)'
        )->execute([$playerId, $jian, $zhi]);
    }

    private static function zhongWen(int $n): string
    {
        $biao = [1 => '一', 2 => '二', 3 => '三', 4 => '四', 5 => '五', 6 => '六'];

        return $biao[$n] ?? (string) $n;
    }
}

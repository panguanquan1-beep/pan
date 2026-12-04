<?php

declare(strict_types=1);

namespace Hxxy\Module\Npc;

use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Player\BagService;
use PDO;

/**
 * 几个对照过的 NPC 买卖：蟠桃园、碧水霓裳、击晕书。
 * 对照记录里没有写数量的兑换，不扣东西。
 */
final class NpcShop
{
    public const BLESS_KEY = 'pantao_yuan_bless_until';

    public const BLESS_SEC = 1800;

    public const GARDEN_DTX = 32;

    public const GARDEN_DTY = 3;

    public const GARDEN_MIN_LV = 35;

    public static function kai(): self
    {
        return new self();
    }

    private function ku(): PDO
    {
        return Database::pdo(ConnectionKind::Game);
    }

    /** @return array<int, int> */
    private function duiZhao(): array
    {
        return [
            30096 => 1128,
            30137 => 1180,
            451 => 1468,
            37 => 1161,
            101 => 1203,
            83 => 1050,
            30031 => 1038,
            30064 => 1090,
            119 => 1108,
        ];
    }

    public function owns(int $legacy): bool
    {
        return isset($this->duiZhao()[$legacy]);
    }

    public function remainingMinutes(int $pid): int
    {
        $st = $this->ku()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
        $st->execute([$pid, self::BLESS_KEY]);
        $until = $st->fetchColumn();
        if ($until === false || $until === '') {
            return 0;
        }
        $t = strtotime((string) $until);
        if ($t === false) {
            return 0;
        }
        $left = $t - time();
        if ($left <= 0) {
            return 0;
        }

        return (int) ceil($left / 60);
    }

    public function renderStatusLine(int $pid): void
    {
        $m = $this->remainingMinutes($pid);
        if ($m > 0) {
            echo '祝福状态：蟠桃园祝福还剩余' . $m . '分钟<br/>';
        }
    }

    /** @return true|string */
    public function handle(int $pid, int $legacy, string $nact): bool|string
    {
        if (!$this->owns($legacy)) {
            return '';
        }
        $npcId = $this->duiZhao()[$legacy];
        if ($nact === 'nb_garden') {
            return $this->jinYuan($pid, $npcId);
        }
        if ($nact === 'nb_bless') {
            return $this->lingZhuFu($pid, $npcId);
        }
        if ($nact === 'nb_nishang') {
            return $this->maiNiShang($pid, $npcId);
        }
        if ($nact === 'nb_stun') {
            return $this->chouShu($pid, $npcId);
        }
        if ($nact === 'nb_ex_small' || $nact === 'nb_ex_mystery' || $nact === 'nb_ex_mystery_vip' || $nact === 'nb_ex_3k') {
            if ($npcId !== 1128) {
                return '这里不能兑换。';
            }
            if ($nact === 'nb_ex_mystery_vip' && !$this->shiVip($pid)) {
                return '只有VIP才能使用这个兑换。';
            }

            return '这个兑换的数量还没对照到官方，先不能换。';
        }

        return '';
    }

    public function renderActions(int $pid, int $legacy): void
    {
        if (!$this->owns($legacy)) {
            return;
        }
        if (!function_exists('iv_link')) {
            include_once \Hxxy\Config\AppConfig::playRoot() . '/Item/item_view.php';
        }
        $npcId = $this->duiZhao()[$legacy];
        $lv = NpcDesk::kai()->playerLevel($pid);
        if ($npcId === 1128) {
            if ($lv >= self::GARDEN_MIN_LV) {
                echo iv_link('蟠桃园（35级）', 7, $legacy, '&&nact=nb_garden') . '<br>';
                echo iv_link('领取蟠桃园祝福', 7, $legacy, '&&nact=nb_bless') . '<br>';
            }
            echo iv_link('【小蟠桃】兑换【蟠桃】', 7, $legacy, '&&nact=nb_ex_small') . '<br>';
            echo iv_link('【神秘蟠桃】兑换【妖气石】', 7, $legacy, '&&nact=nb_ex_mystery') . '<br>';
            echo iv_link('【神秘蟠桃】兑换【妖气石】(VIP)', 7, $legacy, '&&nact=nb_ex_mystery_vip') . '<br>';
            echo iv_link('【蟠桃】兑换【三千年蟠桃】', 7, $legacy, '&&nact=nb_ex_3k') . '<br>';

            return;
        }
        if ($npcId === 1180) {
            echo iv_link('购买碧水霓裳（【金豆】x2）', 7, $legacy, '&&nact=nb_nishang') . '<br>';
            echo '<font color=black>姚富贵：人靠衣装，佛靠金装，买衣服来我这里就对了！</font><br>';

            return;
        }
        if ($npcId === 1468) {
            echo iv_link('抽取『击晕书』（【戾气结晶】x10、【如意石】x10、10亿银两）', 7, $legacy, '&&nact=nb_stun') . '<br>';
        }
    }

    /** @return true|string */
    private function jinYuan(int $pid, int $npcId): bool|string
    {
        if ($npcId !== 1128) {
            return '这里无法进入蟠桃园。';
        }
        if (NpcDesk::kai()->playerLevel($pid) < self::GARDEN_MIN_LV) {
            return '等级达到35级才能进入蟠桃园！';
        }
        if ($this->remainingMinutes($pid) <= 0) {
            return '需要先领取蟠桃园祝福才能进入！';
        }
        $ini = new \iniFile('ache/' . $pid . '/user.ini');
        $ini->updItem('地图坐标', ['x' => self::GARDEN_DTX, 'y' => self::GARDEN_DTY]);

        return true;
    }

    private function lingZhuFu(int $pid, int $npcId): string
    {
        if ($npcId !== 1128) {
            return '这里不能领取祝福。';
        }
        if (NpcDesk::kai()->playerLevel($pid) < self::GARDEN_MIN_LV) {
            return '等级达到35级才能领取蟠桃园祝福！';
        }
        $left = $this->remainingMinutes($pid);
        if ($left > 0) {
            return '你已经有蟠桃园祝福了，还剩余' . $left . '分钟。';
        }
        $dao = date('Y-m-d H:i:s', time() + self::BLESS_SEC);
        $this->ku()->prepare(
            'INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)'
        )->execute([$pid, self::BLESS_KEY, $dao]);

        return '你已获得蟠桃园区域30分钟祝福，可以进入蟠桃园任一区域！';
    }

    private function maiNiShang(int $pid, int $npcId): string
    {
        if ($npcId !== 1180) {
            return '这里不能买这件衣服。';
        }
        $beanId = $this->anMing('〖金豆〗');
        $itemId = $this->anMing('碧水霓裳');
        if ($beanId <= 0 || $itemId <= 0) {
            return '商品还没有准备好。';
        }
        if ($this->shuLiang($pid, $beanId) < 2) {
            return '你的【金豆】不足！';
        }
        $bao = BagService::kai();
        if (!$bao->kouWuPin($pid, $beanId, '2', 'yaofugui:nishang')) {
            return '扣除金豆失败！';
        }
        if ($bao->faDaoJu($pid, $itemId, '1', 'yaofugui:nishang') !== 'ok') {
            $bao->faDaoJu($pid, $beanId, '2', 'yaofugui:nishang_refund');

            return '购买失败！';
        }

        return '得到碧水霓裳x1';
    }

    private function chouShu(int $pid, int $npcId): string
    {
        if ($npcId !== 1468) {
            return '这里不能抽取。';
        }
        $cryId = $this->anMing('【戾气结晶】');
        $ruyiId = $this->anMing('【如意石】');
        $bookId = $this->anMing('『击晕书』');
        if ($cryId <= 0 || $ruyiId <= 0 || $bookId <= 0) {
            return '抽取所需的物品还没有准备好。';
        }
        $cost = '1000000000';
        if ($this->shuLiang($pid, $cryId) < 10) {
            return '你的【戾气结晶】不足！';
        }
        if ($this->shuLiang($pid, $ruyiId) < 10) {
            return '你的【如意石】不足！';
        }
        $bao = BagService::kai();
        $yin = $this->yinLiang($pid);
        if (!BagService::gou($yin, $cost)) {
            return '你的银两不足！';
        }
        if (!$bao->faYinLiang($pid, '-' . $cost)) {
            return '扣银两失败！';
        }
        if (!$bao->kouWuPin($pid, $cryId, '10', 'libutou:stun')) {
            $bao->faYinLiang($pid, $cost);

            return '扣除【戾气结晶】失败！';
        }
        if (!$bao->kouWuPin($pid, $ruyiId, '10', 'libutou:stun')) {
            $bao->faDaoJu($pid, $cryId, '10', 'libutou:stun_refund');
            $bao->faYinLiang($pid, $cost);

            return '扣除【如意石】失败！';
        }
        if ($bao->faDaoJu($pid, $bookId, '1', 'libutou:stun') !== 'ok') {
            $bao->faDaoJu($pid, $cryId, '10', 'libutou:stun_refund');
            $bao->faDaoJu($pid, $ruyiId, '10', 'libutou:stun_refund');
            $bao->faYinLiang($pid, $cost);

            return '抽取失败！';
        }

        return '得到『击晕书』x1';
    }

    private function shiVip(int $pid): bool
    {
        $st = $this->ku()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
        $st->execute([$pid, 'ruyi_vip_lv']);
        $v = $st->fetchColumn();

        return $v !== false && (int) $v > 0;
    }

    private function anMing(string $name): int
    {
        $st = $this->ku()->prepare('SELECT id FROM item_def WHERE name = ? AND enabled = 1 ORDER BY id LIMIT 1');
        $st->execute([$name]);
        $id = $st->fetchColumn();

        return $id === false ? 0 : (int) $id;
    }

    private function shuLiang(int $pid, int $itemId): int
    {
        $st = $this->ku()->prepare(
            "SELECT CAST(COALESCE(SUM(qty),0) AS CHAR) q FROM player_item WHERE player_id = ? AND location = 'bag' AND item_id = ?"
        );
        $st->execute([$pid, $itemId]);
        $q = $st->fetchColumn();

        return $q === false ? 0 : (int) $q;
    }

    private function yinLiang(int $pid): string
    {
        $st = $this->ku()->prepare('SELECT bbyl FROM all_yl WHERE wjid = ? LIMIT 1');
        $st->execute([$pid]);
        $v = $st->fetchColumn();

        return $v === false ? '0' : (string) $v;
    }
}

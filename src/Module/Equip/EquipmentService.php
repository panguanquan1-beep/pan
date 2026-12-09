<?php

declare(strict_types=1);

namespace Hxxy\Module\Equip;

use Hxxy\Config\AppConfig;
use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use Hxxy\Player\UseJieguo;
use PDO;
use Throwable;

/**
 * 一次穿上或卸下的结果。
 * ok 为真才改了装备位置。ma=man 表示背包放不下，身上的装备没动。
 */
final readonly class EquipJieguo
{
    public function __construct(
        public bool $ok,
        public string $ma,
        public string $html,
        public int $next = 701,
    ) {
    }

    /** 背包里的操作回到原分类；从装备栏挑选时才返回装备栏。 */
    public function chengYong(int $category, bool $fromEquipment = false): UseJieguo
    {
        return new UseJieguo($this->html, $fromEquipment ? $this->next : 701, $category);
    }
}

/**
 * 玩家自己的穿上和卸下。
 *
 * 和背包共用 hxbag 这一把锁、同一笔事务：挪的是同一行 player_item，不复制装备。
 * 换下来或卸下来的宝石也在这笔事务里放回背包。背包放不下就整笔回滚，孔和装备都保持原样。
 * 攻防血不写进 player_char。提交之后只删掉 ztt.ini，下一场战斗由 ztt.php 重算。
 */
final class EquipmentService
{
    private ?bool $youCao = null;

    public function __construct(private readonly BagService $bao)
    {
    }

    public static function kai(?BagService $bao = null): self
    {
        return new self($bao ?? BagService::kai());
    }

    /**
     * 背包使用页进来时先问一句。不是装备就返回 null，调用方继续按普通物品使用。
     * 是装备就在这一把锁里穿上。
     */
    public function ruKou(int $playerId, int $rowId): ?EquipJieguo
    {
        if (!IdService::isValidPlayerId($playerId) || $rowId <= 0) {
            return null;
        }
        $kan = $this->kanHang($playerId, $rowId);
        if ($kan === null || !$this->keChuan($kan)) {
            return null;
        }
        if (!$this->bao->suoWan($playerId)) {
            return new EquipJieguo(false, 'mang', '系统繁忙，请稍后再试！<br/>');
        }
        try {
            $jie = $this->chuanZaiSuo($playerId, $rowId);
            if ($jie->ma === 'fei' || $jie->ma === 'que') {
                return null;
            }

            return $jie;
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /**
     * 调用方已经拿着 hxbag。背包里点使用走这里，避免再抢一次锁。
     */
    public function chuanZaiSuo(int $playerId, int $rowId): EquipJieguo
    {
        return $this->luoDi($playerId, fn (): EquipJieguo => $this->chuanNei($playerId, $rowId), '穿戴失败！<br/>');
    }

    /**
     * 调用方已经拿着 hxbag，并且已经开了这一笔事务。
     * 离婚收回婚饰走这里，避免再开一笔、把金豆和婚约拆开。
     */
    public function xieZaiSuo(int $playerId, int $slot): EquipJieguo
    {
        if (!IdService::isValidPlayerId($playerId) || $slot <= 0) {
            return new EquipJieguo(false, 'wu', '该部位没有装备！<br/>');
        }

        return $this->xieNei($playerId, $slot);
    }

    /** 提交之后才清战斗缓存。回滚时不要调用。 */
    public function qingHuanCun(int $playerId): void
    {
        try {
            $this->qing($playerId);
        } catch (Throwable) {
        }
    }

    /** 卸下某个部位。部位号来自装备栏。 */
    public function xie(int $playerId, int $slot): EquipJieguo
    {
        if (!IdService::isValidPlayerId($playerId) || $slot <= 0) {
            return new EquipJieguo(false, 'wu', '该部位没有装备！<br/>');
        }
        if (!$this->bao->suoWan($playerId)) {
            return new EquipJieguo(false, 'mang', '系统繁忙，请稍后再试！<br/>');
        }
        try {
            return $this->luoDi($playerId, fn (): EquipJieguo => $this->xieNei($playerId, $slot), '卸下失败！<br/>');
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /** @param callable():EquipJieguo $nei */
    private function luoDi(int $playerId, callable $nei, string $bai): EquipJieguo
    {
        $jie = new EquipJieguo(false, 'bai', $bai);
        $this->bao->kaiShiWu();
        try {
            $de = $nei();
            if (!$de->ok) {
                $this->bao->cheHuiWu();

                return $de;
            }
            $this->bao->tiJiaoWu();
            $jie = $de;
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('equip: ' . $e->getMessage());

            return new EquipJieguo(false, 'bai', $bai);
        }
        try {
            $this->qing($playerId);
        } catch (Throwable $e) {
            error_log('equip cache: ' . $e->getMessage());
        }

        return $jie;
    }

    private function chuanNei(int $playerId, int $rowId): EquipJieguo
    {
        $db = $this->bao->lianJie();
        $xin = $this->suoHang($db, $playerId, $rowId);
        if ($xin === null) {
            return new EquipJieguo(false, 'que', '');
        }
        if (!$this->keChuan($xin)) {
            return new EquipJieguo(false, 'fei', '');
        }
        if ((int) $xin['slot_id'] <= 0) {
            return new EquipJieguo(false, 'wu', '这不是装备！<br/>');
        }
        if ((string) $xin['location'] !== 'bag') {
            return new EquipJieguo(false, 'wu', '物品不存在！<br/>');
        }
        if ($this->dengji($playerId) < (int) $xin['level_req']) {
            return new EquipJieguo(false, 'deng', '等级不足，需要等级' . (int) $xin['level_req'] . '级！<br/>');
        }
        $cao = (int) $xin['slot_id'];
        $jiuId = $this->suoCao($db, $playerId, $cao);
        $gems = [];
        if ($jiuId > 0 && $jiuId !== (int) $xin['id']) {
            $jiu = $this->suoHang($db, $playerId, $jiuId);
            if ($jiu !== null) {
                $gems = $this->suoBaoShi($db, $jiuId);
            }
            if ($this->fangBuXia($playerId, $jiu, $gems, $xin)) {
                return new EquipJieguo(false, 'man', '背包已经放不下换下来的装备或宝石，请清理背包后再穿。身上的装备没变。<br/>');
            }
            $tui = $this->tuiBaoShi($playerId, $db, $jiuId, $gems);
            if ($tui !== null) {
                return new EquipJieguo(false, 'man', '背包已经放不下换下来的装备或宝石，请清理背包后再穿。身上的装备没变。<br/>');
            }
            if ($jiu !== null) {
                $geng = $db->prepare("UPDATE player_item SET location = 'bag' WHERE id = ? AND player_id = ?");
                $geng->execute([$jiuId, $playerId]);
                if ($geng->rowCount() !== 1 && (string) $jiu['location'] !== 'bag') {
                    return new EquipJieguo(false, 'bai', '穿戴失败！<br/>');
                }
                $this->jiLu($db, $playerId, (int) $jiu['item_id'], $jiuId, 'bag', 'unequip');
            }
            $db->prepare('DELETE FROM player_equip WHERE player_id = ? AND slot_id = ?')->execute([$playerId, $cao]);
        }
        $bang = ((int) $xin['bind_type'] & 2) ? 1 : (int) $xin['bound'];
        $geng = $db->prepare("UPDATE player_item SET location = 'equip', bound = ?, holes = IFNULL(max_holes, holes) WHERE id = ? AND player_id = ? AND location = 'bag'");
        $geng->execute([$bang, (int) $xin['id'], $playerId]);
        if ($this->duanWei($db, $playerId, (int) $xin['id']) !== 'equip') {
            return new EquipJieguo(false, 'bai', '穿戴失败！<br/>');
        }
        if ($jiuId !== (int) $xin['id']) {
            $db->prepare('INSERT INTO player_equip (player_id, slot_id, player_item_id) VALUES (?, ?, ?)')->execute([$playerId, $cao, (int) $xin['id']]);
        }
        try {
            $this->jiLu($db, $playerId, (int) $xin['item_id'], (int) $xin['id'], 'equip', 'equip');
        } catch (Throwable $e) {
            error_log('equip log: ' . $e->getMessage());
        }
        $html = '你装备了' . $this->ming($xin) . '<br/>';
        if ($gems !== []) {
            $html .= '换下来的宝石已放回背包。<br/>';
        }

        return new EquipJieguo(true, '', $html, 709);
    }

    private function xieNei(int $playerId, int $slot): EquipJieguo
    {
        $db = $this->bao->lianJie();
        $jiuId = $this->suoCao($db, $playerId, $slot);
        if ($jiuId <= 0) {
            return new EquipJieguo(false, 'wu', '该部位没有装备！<br/>');
        }
        $jiu = $this->suoHang($db, $playerId, $jiuId);
        if ($jiu === null) {
            return new EquipJieguo(false, 'wu', '该部位没有装备！<br/>');
        }
        $gems = $this->suoBaoShi($db, $jiuId);
        if ($this->fangBuXia($playerId, $jiu, $gems, null)) {
            return new EquipJieguo(false, 'man', '背包已经放不下卸下来的装备或宝石，请清理背包后再卸。这件装备还在身上。<br/>');
        }
        if ($this->tuiBaoShi($playerId, $db, $jiuId, $gems) !== null) {
            return new EquipJieguo(false, 'man', '背包已经放不下卸下来的装备或宝石，请清理背包后再卸。这件装备还在身上。<br/>');
        }
        $geng = $db->prepare("UPDATE player_item SET location = 'bag' WHERE id = ? AND player_id = ?");
        $geng->execute([$jiuId, $playerId]);
        if ($geng->rowCount() !== 1 && (string) $jiu['location'] !== 'bag') {
            return new EquipJieguo(false, 'bai', '卸下失败！<br/>');
        }
        $db->prepare('DELETE FROM player_equip WHERE player_id = ? AND slot_id = ?')->execute([$playerId, $slot]);
        $this->jiLu($db, $playerId, (int) $jiu['item_id'], $jiuId, 'bag', 'unequip');
        $html = '你卸下了' . $this->ming($jiu) . '<br/>';
        if ($gems !== []) {
            $html .= '镶嵌的宝石已放回背包。<br/>';
        }

        return new EquipJieguo(true, '', $html, 709);
    }

    /**
     * 换下来的那件若还没算在背包负重里，就要把它和宝石的重量加进去。
     * 新穿上的那件会离开背包，它的重量要减掉。减完仍超容量就返回真。
     *
     * @param array<string,mixed>|null $jin 要进背包的那件
     * @param list<array<string,mixed>> $gems
     * @param array<string,mixed>|null $chu 要离开背包的那件
     */
    private function fangBuXia(int $playerId, ?array $jin, array $gems, ?array $chu): bool
    {
        $jia = 0;
        if ($jin !== null && !$this->zaiBei($jin)) {
            $jia = $this->leiJia($jia, $this->jianZhong($jin));
        }
        foreach ($gems as $g) {
            $jia = $this->leiJia($jia, max(0, (int) ($g['weight'] ?? 0)));
        }
        if ($chu !== null && $this->zaiBei($chu)) {
            $jian = $this->jianZhong($chu);
            $jia = $jia > $jian ? $jia - $jian : 0;
        }
        if ($jia <= 0) {
            return false;
        }

        return $this->bao->fuZhongBuGou($playerId, (string) $jia);
    }

    /**
     * 先把宝石放进背包，再删孔。任一件放不进就返回非空，调用方整笔回滚。
     * 只删已经放回去的那些孔，避免把事务期间新镶上的宝石直接删掉。
     *
     * @param list<array<string,mixed>> $gems
     */
    private function tuiBaoShi(int $playerId, PDO $db, int $rowId, array $gems): ?string
    {
        if ($gems === []) {
            return null;
        }
        $ids = [];
        foreach ($gems as $g) {
            $ma = $this->bao->faDaoJu($playerId, (int) $g['gem_item_id'], '1', 'unsocket');
            if ($ma !== 'ok') {
                return $ma;
            }
            $ids[] = (int) $g['id'];
        }
        $wen = implode(',', array_fill(0, count($ids), '?'));
        $shan = $db->prepare('DELETE FROM player_item_gem WHERE player_item_id = ? AND id IN (' . $wen . ')');
        $shan->execute(array_merge([$rowId], $ids));

        return null;
    }

    /** 不锁行，只用来判断这次该穿还是该用。 */
    private function kanHang(int $playerId, int $rowId): ?array
    {
        try {
            return $this->duHang($this->bao->lianJie(), $playerId, $rowId, false);
        } catch (Throwable $e) {
            error_log('equip peek: ' . $e->getMessage());

            return null;
        }
    }

    /** @return array<string,mixed>|null */
    private function suoHang(PDO $db, int $playerId, int $rowId): ?array
    {
        try {
            return $this->duHang($db, $playerId, $rowId, true);
        } catch (Throwable $e) {
            error_log('equip lock row: ' . $e->getMessage());

            return $this->duHang($db, $playerId, $rowId, false);
        }
    }

    /** @return array<string,mixed>|null */
    private function duHang(PDO $db, int $playerId, int $rowId, bool $suo): ?array
    {
        $wei = $suo ? ' FOR UPDATE' : '';
        $cha = $db->prepare(
            'SELECT id, item_id, location, qty, bound, enhance_lv
             FROM player_item
             WHERE id = ? AND player_id = ?' . $wei
        );
        $cha->execute([$rowId, $playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return null;
        }
        $ding = $db->prepare(
            'SELECT d.name, d.color, d.category_id, d.slot_id, d.level_req, d.bind_type, d.weight,
                    d.usable, d.effect_type, d.type_text, d.description, s.name AS slot_name
             FROM item_def d
             LEFT JOIN equip_slot s ON s.id = d.slot_id
             WHERE d.id = ?'
        );
        $ding->execute([(int) $hang['item_id']]);
        $def = $ding->fetch();
        if (!is_array($def)) {
            return null;
        }

        return array_merge($hang, $def);
    }

    /** 装备栏里有没有登记过部位。没有这张表时，仍按物品自己的部位号穿。 */
    private function biaoYouCao(): bool
    {
        if ($this->youCao !== null) {
            return $this->youCao;
        }
        try {
            $n = $this->bao->lianJie()->query('SELECT id FROM equip_slot LIMIT 1')->fetchColumn();
            $this->youCao = $n !== false && $n !== null;
        } catch (Throwable) {
            $this->youCao = false;
        }

        return $this->youCao;
    }

    /** 分类是装备、部位在装备栏里，并且不是丹药卷轴这类拿来用的物品。 */
    private function keChuan(array $xin): bool
    {
        if ((int) ($xin['category_id'] ?? 0) !== 1) {
            return false;
        }
        if ((int) ($xin['slot_id'] ?? 0) <= 0) {
            return false;
        }
        if (trim((string) ($xin['slot_name'] ?? '')) === '' && $this->biaoYouCao()) {
            return false;
        }
        if ($this->shiYongPin($xin)) {
            return false;
        }

        return true;
    }

    /** @param array<string,mixed> $xin */
    private function shiYongPin(array $xin): bool
    {
        $type = (string) ($xin['type_text'] ?? '');
        if (in_array($type, ['消耗品', '丹药', '书籍', '书卷', '任务物品', '任务', '宝箱', '材料', '商城', '农场'], true)) {
            return true;
        }
        if (trim((string) ($xin['effect_type'] ?? '')) !== '') {
            return true;
        }
        $name = (string) ($xin['name'] ?? '');
        try {
            if (!class_exists('ItemUsePatch', false)) {
                class_exists('ItemUsePatch');
            }
            if (class_exists('ItemUsePatch', false)) {
                if (\ItemUsePatch::pillStats($name) !== []) {
                    return true;
                }
                if (\ItemUsePatch::coupleScrollAmount($name) > 0) {
                    return true;
                }
            }
            if (!class_exists('SchoolBook', false)) {
                class_exists('SchoolBook');
            }
            if (class_exists('SchoolBook', false) && \SchoolBook::specByName($name) !== null) {
                return true;
            }
        } catch (Throwable) {
        }
        foreach (['银两', '宝箱', '礼包', '礼盒', '卷轴', '声望卷', '神丹', '元丹', '灵丹', '仙丹'] as $ci) {
            if ($name !== '' && str_contains($name, $ci)) {
                return true;
            }
        }
        $desc = (string) ($xin['description'] ?? '');

        return (int) ($xin['usable'] ?? 0) === 1 && $desc !== '' && str_contains($desc, '使用');
    }

    private function duanWei(PDO $db, int $playerId, int $rowId): string
    {
        $cha = $db->prepare('SELECT location FROM player_item WHERE id = ? AND player_id = ?');
        $cha->execute([$rowId, $playerId]);
        $wei = $cha->fetchColumn();

        return is_string($wei) ? $wei : '';
    }

    private function suoCao(PDO $db, int $playerId, int $slot): int
    {
        $cha = $db->prepare('SELECT player_item_id FROM player_equip WHERE player_id = ? AND slot_id = ? FOR UPDATE');
        $cha->execute([$playerId, $slot]);
        $hang = $cha->fetch();

        return is_array($hang) ? (int) $hang['player_item_id'] : 0;
    }

    /** @return list<array<string,mixed>> */
    private function suoBaoShi(PDO $db, int $rowId): array
    {
        $cha = $db->prepare(
            'SELECT id, gem_item_id
             FROM player_item_gem
             WHERE player_item_id = ?
             ORDER BY id
             FOR UPDATE'
        );
        $cha->execute([$rowId]);
        $lie = [];
        $hao = [];
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $lie[] = $hang;
            $hao[] = (int) $hang['gem_item_id'];
        }
        if ($hao === []) {
            return [];
        }
        $wen = implode(',', array_fill(0, count($hao), '?'));
        $zhong = $db->prepare('SELECT id, weight FROM item_def WHERE id IN (' . $wen . ')');
        $zhong->execute($hao);
        $biao = [];
        foreach ($zhong->fetchAll() as $hang) {
            if (is_array($hang)) {
                $biao[(int) $hang['id']] = (int) $hang['weight'];
            }
        }
        foreach ($lie as $i => $hang) {
            $lie[$i]['weight'] = $biao[(int) $hang['gem_item_id']] ?? 0;
        }

        return $lie;
    }

    /** @param array<string,mixed> $hang */
    private function zaiBei(array $hang): bool
    {
        return in_array((string) ($hang['location'] ?? ''), ['bag', 'listing'], true);
    }

    /** @param array<string,mixed> $hang */
    private function jianZhong(array $hang): int
    {
        $zhong = max(0, (int) ($hang['weight'] ?? 0));
        $liang = (string) ($hang['qty'] ?? '1');
        if ($zhong === 0 || preg_match('/^\d+$/', $liang) !== 1) {
            return 0;
        }
        if (strlen($liang) > 9) {
            return PHP_INT_MAX;
        }
        $n = (int) $liang;
        if ($n === 0) {
            return 0;
        }
        if ($n > intdiv(PHP_INT_MAX, $zhong)) {
            return PHP_INT_MAX;
        }

        return $zhong * $n;
    }

    private function leiJia(int $yiYou, int $zaiJia): int
    {
        if ($zaiJia <= 0) {
            return $yiYou;
        }
        if ($yiYou >= PHP_INT_MAX - $zaiJia) {
            return PHP_INT_MAX;
        }

        return $yiYou + $zaiJia;
    }

    private function jiLu(PDO $db, int $playerId, int $itemId, int $rowId, string $loc, string $reason): void
    {
        $db->prepare(
            'INSERT INTO item_log (player_id, item_id, player_item_id, location, delta, qty_after, reason, operator)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([$playerId, $itemId, $rowId, $loc, '0', '1', $reason, '']);
    }

    /**
     * 身上装备的属性总和。含宝石、强化和套装，再加 player_stat_bonus。
     * 强化每级加该属性最大值的 3%，只加在血、攻、防、魔攻上，宝石不吃这 3%。
     *
     * @return array<string, int>
     */
    public static function equipTotals(int $playerId): array
    {
        $jian = [
            'hp', 'mp', 'atk', 'def', 'matk', 'ind_atk', 'ind_def',
            'crit_dmg', 'crit_rate', 'dodge_rate', 'hit_rate', 'crit_resist', 'lifesteal',
            'stun_rate', 'stun_resist', 'freeze_rate', 'paralyze_rate', 'paralyze_resist',
            'atk_ice', 'atk_fire', 'atk_thunder', 'def_ice', 'def_fire', 'def_thunder',
        ];
        $he = array_fill_keys($jian, 0);
        if ($playerId <= 0) {
            return $he;
        }
        $db = BagService::kai()->lianJie();
        $chuan = $db->prepare(
            'SELECT p.id, p.item_id, p.enhance_lv, d.set_id
             FROM player_equip e
             JOIN player_item p ON p.id = e.player_item_id
             JOIN item_def d ON d.id = p.item_id
             WHERE e.player_id = ?'
        );
        $chuan->execute([$playerId]);
        $hang = $chuan->fetchAll();
        if (!is_array($hang)) {
            $hang = [];
        }
        $baoShi = [];
        $ids = [];
        $rowIds = [];
        foreach ($hang as $row) {
            if (!is_array($row)) {
                continue;
            }
            $ids[(int) $row['item_id']] = true;
            $rowIds[] = (int) $row['id'];
        }
        if ($rowIds !== []) {
            $wen = implode(',', array_fill(0, count($rowIds), '?'));
            $gst = $db->prepare("SELECT player_item_id, gem_item_id FROM player_item_gem WHERE player_item_id IN ($wen)");
            $gst->execute($rowIds);
            foreach ($gst->fetchAll() as $g) {
                if (!is_array($g)) {
                    continue;
                }
                $rid = (int) $g['player_item_id'];
                $gid = (int) $g['gem_item_id'];
                $baoShi[$rid][] = $gid;
                $ids[$gid] = true;
            }
        }
        $shuXing = [];
        if ($ids !== []) {
            $idList = array_keys($ids);
            $wen = implode(',', array_fill(0, count($idList), '?'));
            $ast = $db->prepare("SELECT item_id, attr_key, max_val FROM item_attr WHERE item_id IN ($wen)");
            $ast->execute($idList);
            foreach ($ast->fetchAll() as $a) {
                if (!is_array($a) || !isset($he[(string) $a['attr_key']])) {
                    continue;
                }
                $shuXing[(int) $a['item_id']][(string) $a['attr_key']] = (int) $a['max_val'];
            }
        }
        $qiang = ['hp' => true, 'atk' => true, 'def' => true, 'matk' => true];
        $taoShu = [];
        foreach ($hang as $row) {
            if (!is_array($row)) {
                continue;
            }
            $base = $shuXing[(int) $row['item_id']] ?? [];
            $lv = (int) $row['enhance_lv'];
            foreach ($base as $k => $max) {
                $jia = ($lv > 0 && isset($qiang[$k])) ? intdiv($max * $lv * 3, 100) : 0;
                $he[$k] += $max + $jia;
            }
            foreach ($baoShi[(int) $row['id']] ?? [] as $gid) {
                foreach ($shuXing[$gid] ?? [] as $k => $max) {
                    $he[$k] += $max;
                }
            }
            $sid = (int) ($row['set_id'] ?? 0);
            if ($sid > 0) {
                $taoShu[$sid] = ($taoShu[$sid] ?? 0) + 1;
            }
        }
        if ($taoShu !== []) {
            $sidList = array_keys($taoShu);
            $wen = implode(',', array_fill(0, count($sidList), '?'));
            $sst = $db->prepare("SELECT set_id, need, stat, value FROM set_bonus WHERE set_id IN ($wen) ORDER BY need, stat");
            $sst->execute($sidList);
            $dang = [];
            foreach ($sst->fetchAll() as $b) {
                if (!is_array($b)) {
                    continue;
                }
                $dang[(int) $b['set_id']][(int) $b['need']][] = $b;
            }
            foreach ($taoShu as $sid => $n) {
                $act = [];
                foreach ($dang[$sid] ?? [] as $need => $bs) {
                    if ($n >= $need) {
                        $act = $bs;
                    }
                }
                foreach ($act as $b) {
                    if (!is_array($b)) {
                        continue;
                    }
                    $k = (string) ($b['stat'] ?? '');
                    if (isset($he[$k])) {
                        $he[$k] += (int) $b['value'];
                    }
                }
            }
        }
        $yong = $db->prepare('SELECT attr_key, value FROM player_stat_bonus WHERE player_id = ?');
        $yong->execute([$playerId]);
        foreach ($yong->fetchAll() as $r) {
            if (!is_array($r)) {
                continue;
            }
            $k = (string) $r['attr_key'];
            if (isset($he[$k])) {
                $he[$k] += (int) $r['value'];
            }
        }

        return $he;
    }

    /**
     * 装备栏要画的内容。只读，不穿不卸。
     *
     * @return array{tiShi:string,hang:list<array{bu:int,ming:string,kong:bool,wuId:int,wen:string}>,tao:list<string>,jing:string}
     */
    public function zhuangLan(int $playerId): array
    {
        $this->yinJiu();
        $chuan = class_exists(\ItemDb::class, false) ? \ItemDb::equipped($playerId) : [];
        $ziLiao = function_exists('pv_info') ? pv_info($playerId) : null;
        $hun = is_array($ziLiao) && (int) ($ziLiao['配偶id'] ?? 0) > 0;
        $hang = [];
        $buWei = class_exists(\ItemDb::class, false) ? \ItemDb::slots() : [];
        foreach ($buWei as $bu => $ming) {
            $bu = (int) $bu;
            if (($bu === 9 || $bu === 10) && !$hun) {
                continue;
            }
            if (isset($chuan[$bu]) && is_array($chuan[$bu])) {
                $e = $chuan[$bu];
                $baoShi = (int) ($e['gem_count'] ?? 0);
                $hang[] = [
                    'bu' => $bu,
                    'ming' => (string) $ming,
                    'kong' => false,
                    'wuId' => (int) ($e['id'] ?? 0),
                    'wen' => $this->ming($e) . ($baoShi > 0 ? '(' . $baoShi . ')' : ''),
                ];
            } else {
                $hang[] = ['bu' => $bu, 'ming' => (string) $ming, 'kong' => true, 'wuId' => 0, 'wen' => ''];
            }
        }
        $tao = [];
        if (class_exists(\ItemDb::class)) {
            foreach (\ItemDb::setStatus($chuan) as $st) {
                if (is_array($st)) {
                    $tao[] = (string) \ItemDb::setLine($st);
                }
            }
        }
        $jing = (string) \AchieveDb::campRefineSquares($playerId);

        return [
            'tiShi' => isset($GLOBALS['ivTopMsg']) ? (string) $GLOBALS['ivTopMsg'] : '',
            'hang' => $hang,
            'tao' => $tao,
            'jing' => $jing,
        ];
    }

    private function yinJiu(): void
    {
        $gen = AppConfig::playRoot();
        $wu = $gen . '/Item/item_view.php';
        if (is_file($wu)) {
            require_once $wu;
        }
        $ren = $gen . '/Item/player_view.php';
        if (!function_exists('pv_info') && is_file($ren)) {
            require_once $ren;
        }
        class_exists(\ItemDb::class);
    }

    /** @param array<string,mixed> $hang */
    private function ming(array $hang): string
    {
        $name = htmlspecialchars((string) ($hang['name'] ?? ''), ENT_QUOTES, 'UTF-8');
        if ((string) ($hang['color'] ?? '') !== '') {
            $name = '<font color="' . htmlspecialchars((string) $hang['color'], ENT_QUOTES, 'UTF-8') . '">' . $name . '</font>';
        }
        if ((int) ($hang['enhance_lv'] ?? 0) > 0) {
            $name = '+' . (int) $hang['enhance_lv'] . $name;
        }

        return $name;
    }

    private function dengji(int $playerId): int
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return 1;
        }
        $n = (int) (new \iniFile($wenjian))->getItem('玩家信息', '等级');

        return $n > 0 ? $n : 1;
    }

    /** 提交之后才清。回滚时缓存还是原来的属性。 */
    private function qing(int $playerId): void
    {
        if (!class_exists('DbIniStore', false)) {
            return;
        }
        \DbIniStore::unlinkPath('ache/' . $playerId . '/ztt.ini');
    }
}

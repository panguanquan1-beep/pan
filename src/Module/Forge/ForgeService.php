<?php

declare(strict_types=1);

namespace Hxxy\Module\Forge;

use Hxxy\Player\BagService;
use PDO;
use Throwable;

/**
 * 打孔、镶嵌、卸石、精炼、心法打孔。
 * 只走背包服务的同一条连接和 hxbag 锁，不调用旧的物品库、角色库或旧页面。
 */
final class ForgeService
{
    /** @var list<int> 打孔器、强化、高级、特级。每档每件最多用两次。 */
    public const DA_KONG = [8, 10, 11, 12];

    public const MEI_DANG = 2;

    public const CHAO_GONG = 0;

    public const CHAO_KONG = 3;

    public const JING_DING = 20;

    public const MEI_YE = 20;

    public const XIN_FA_KONG = 20;

    public const XIN_FA_YIN = '10000000';

    /** @var array{0:int,1:string}|null */
    private ?array $chongWu = null;

    public function __construct(private readonly BagService $dai)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    public function daKong(int $playerId, int $hangId): ForgeJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $hangId): ForgeJieguo {
            $db = $dai->lianJie();
            $hang = $this->zhuang($db, $playerId, $hangId);
            $tid = $hang === null ? 0 : $this->xiaYi($db, (int) $hang['id']);
            if ($hang === null || (int) $hang['category_id'] !== 1 || (string) $hang['location'] !== 'bag' || $tid === 0) {
                return $this->jie(false, '物品不存在！<br/>', $hangId);
            }
            $gong = $this->gongJuMing($db, $tid);
            if (!$dai->kouWuPin($playerId, $tid, '1', 'punch')) {
                return $this->jie(false, '打孔需要' . $this->tao($gong) . '！<br/>', $hangId);
            }
            $xin = $this->fenYi($db, $playerId, (int) $hang['id']);
            if ($xin <= 0 || !$this->jiaKong($db, $playerId, $xin, 1) || !$this->jiGong($db, $xin, $tid)) {
                return $this->jie(false, '打孔失败，请稍后再试！<br/>', $hangId);
            }
            $dai->tiJiaoWu();

            return $this->jie(true, '打孔成功！' . $this->ming($hang) . '增加一个宝石孔位！<br/>(在背包查看装备详情将会自动获得最高的打孔数)<br/>失去' . $this->tao($gong) . 'x1<br/>', $xin);
        });
    }

    public function chaoKong(int $playerId, int $hangId): ForgeJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $hangId): ForgeJieguo {
            $db = $dai->lianJie();
            $hang = $this->zhuang($db, $playerId, $hangId);
            if ($hang === null || (int) $hang['category_id'] !== 1 || (string) $hang['location'] !== 'bag' || $this->chaoYong($db, (int) $hang['id'])) {
                return $this->jie(false, '物品不存在！<br/>', $hangId);
            }
            $xin = $this->fenYi($db, $playerId, (int) $hang['id']);
            if ($xin <= 0 || !$this->jiaKong($db, $playerId, $xin, self::CHAO_KONG) || !$this->jiGong($db, $xin, self::CHAO_GONG)) {
                return $this->jie(false, '打孔失败，请稍后再试！<br/>', $hangId);
            }
            $dai->tiJiaoWu();

            return $this->jie(true, '打孔成功！' . $this->ming($hang) . '增加3个宝石孔位！<br/>(在背包查看装备详情将会自动获得最高的打孔数)<br/>', $xin);
        });
    }

    public function baoShi(int $playerId, int $hangId, int $ye): BaoShiYe
    {
        $kong = new BaoShiYe(false, '', $hangId, [], 1, 1, true);
        $db = $this->dai->lianJie();
        $cha = $db->prepare(
            'SELECT d.category_id, d.slot_id
             FROM player_item p JOIN item_def d ON d.id = p.item_id
             WHERE p.id = ? AND p.player_id = ?'
        );
        $cha->execute([$hangId, $playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang) || (int) $hang['category_id'] !== 1) {
            return $kong;
        }
        $fang = (int) $hang['slot_id'] === 1 ? '兵器' : '防具';
        $lieCha = $db->prepare(
            "SELECT p.id, p.qty, p.enhance_lv, d.name, d.color
             FROM player_item p JOIN item_def d ON d.id = p.item_id
             WHERE p.player_id = ? AND p.location = 'bag' AND d.category_id = 2 AND d.gem_target = ? AND p.locked = 0
             ORDER BY p.id"
        );
        $lieCha->execute([$playerId, $fang]);
        $quan = [];
        foreach ($lieCha->fetchAll() as $row) {
            if (!is_array($row)) {
                continue;
            }
            $wen = $this->shu((string) $row['qty']);
            $quan[] = [
                'html' => $this->ming($row),
                'qtyWen' => $wen,
                'duo' => BagService::gou($wen, '2'),
                'hang' => (int) $row['id'],
            ];
        }
        $yeShu = max(1, (int) ceil(count($quan) / self::MEI_YE));
        $ye = max(1, min($yeShu, $ye));
        $qi = ($ye - 1) * self::MEI_YE;
        $pian = [];
        $i = $qi;
        foreach (array_slice($quan, $qi, self::MEI_YE) as $row) {
            $i++;
            $row['xu'] = $i;
            $pian[] = $row;
        }

        return new BaoShiYe(true, $fang, $hangId, $pian, $ye, $yeShu, $quan === []);
    }

    public function xiang(int $playerId, int $hangId, int $baoHang, int $n): ForgeJieguo
    {
        $n = max(1, $n);

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $hangId, $baoHang, $n): ForgeJieguo {
            $db = $dai->lianJie();
            $zhuang = $this->zhuang($db, $playerId, $hangId);
            $bao = $this->zhuang($db, $playerId, $baoHang);
            if ($zhuang === null || $bao === null) {
                return $this->jie(false, '物品不存在！<br/>', $hangId);
            }
            $fang = (int) $zhuang['slot_id'] === 1 ? '兵器' : '防具';
            if ((string) $bao['gem_target'] !== $fang) {
                return $this->jie(false, '该物品不能镶嵌到' . $fang . '！<br/>', $hangId);
            }
            $cheng = 0;
            for ($i = 0; $i < $n; $i++) {
                if (!$this->xiangYi($db, $playerId, $hangId, $baoHang)) {
                    break;
                }
                $cheng++;
            }
            if ($cheng === 0) {
                return $this->jie(false, '没有空余的宝石孔！<br/>', $hangId);
            }
            $this->tongChong($db, $hangId);
            $dai->tiJiaoWu();
            $this->qing($playerId);

            return $this->jie(true, '镶嵌成功！共镶入' . $cheng . '个<br/>', $hangId);
        });
    }

    public function ziDong(int $playerId, int $hangId): ForgeJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $hangId): ForgeJieguo {
            $db = $dai->lianJie();
            $zhuang = $this->zhuang($db, $playerId, $hangId);
            $html = '';
            if ($zhuang !== null) {
                $fang = (int) $zhuang['slot_id'] === 1 ? '兵器' : '防具';
                $sheng = $this->kongShu($db, $hangId, (int) $zhuang['holes']);
                $lie = $db->prepare(
                    "SELECT p.id, p.qty, d.name
                     FROM player_item p JOIN item_def d ON d.id = p.item_id
                     WHERE p.player_id = ? AND p.location = 'bag' AND d.category_id = 2 AND d.gem_target = ? AND p.locked = 0
                     ORDER BY p.id"
                );
                $lie->execute([$playerId, $fang]);
                foreach ($lie->fetchAll() as $row) {
                    if (!is_array($row) || $sheng <= 0) {
                        break;
                    }
                    $ke = $this->zheng((string) $row['qty']);
                    for ($q = 0; $q < $ke && $sheng > 0; $q++) {
                        if (!$this->xiangYi($db, $playerId, $hangId, (int) $row['id'])) {
                            break;
                        }
                        $html .= '自动镶嵌了' . $this->tao((string) $row['name']) . '<br/>';
                        $sheng--;
                    }
                }
            }
            if ($html === '') {
                $html = '没有可以自动镶嵌的物品！<br/>';
            } else {
                $this->tongChong($db, $hangId);
            }
            $dai->tiJiaoWu();
            $this->qing($playerId);

            return $this->jie($html !== '没有可以自动镶嵌的物品！<br/>', $html, $hangId);
        });
    }

    public function xieShi(int $playerId, int $hangId, int $baoId): ForgeJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $hangId, $baoId): ForgeJieguo {
            $db = $dai->lianJie();
            $cha = $db->prepare(
                'SELECT g.id, g.player_item_id, g.gem_item_id
                 FROM player_item_gem g
                 JOIN player_item p ON p.id = g.player_item_id
                 WHERE g.id = ? AND p.player_id = ?
                 FOR UPDATE'
            );
            $cha->execute([$baoId, $playerId]);
            $hang = $cha->fetch();
            if (!is_array($hang) || (int) $hang['player_item_id'] !== $hangId) {
                return $this->jie(false, '卸下失败！请确认宝石仍镶嵌在这件装备上。<br/>', $hangId);
            }
            $fa = $dai->faDaoJu($playerId, (int) $hang['gem_item_id'], '1', 'unsocket');
            if ($fa !== 'ok') {
                $wen = $fa === 'man' ? '背包已满，宝石还在装备上！<br/>' : '卸下失败！请确认宝石仍镶嵌在这件装备上。<br/>';

                return $this->jie(false, $wen, $hangId);
            }
            $db->prepare('DELETE FROM player_item_gem WHERE id = ?')->execute([$baoId]);
            $this->tongChong($db, $hangId);
            $dai->tiJiaoWu();
            $this->qing($playerId);

            return $this->jie(true, '宝石已卸下，放回背包！<br/>', $hangId);
        });
    }

    public function jingLan(int $playerId, int $hangId): JingLianYe
    {
        $kong = new JingLianYe(false, '', 0, false, [], $hangId);
        $db = $this->dai->lianJie();
        $hang = $this->duZhuang($db, $playerId, $hangId);
        if ($hang === null || !$hang['can_refine']) {
            return $kong;
        }
        $cai = $this->jingCai($db, $playerId, $hang);
        if ($cai === []) {
            return new JingLianYe(true, $this->ming($hang), (int) $hang['refine_lv'], true, [], $hangId);
        }

        return new JingLianYe(true, $this->ming($hang), (int) $hang['refine_lv'], false, $cai, $hangId);
    }

    public function jingLian(int $playerId, int $hangId): ForgeJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $hangId): ForgeJieguo {
            $db = $dai->lianJie();
            $hang = $this->zhuang($db, $playerId, $hangId);
            if ($hang === null || (int) $hang['category_id'] !== 1 || !$hang['can_refine']) {
                return $this->jie(false, '该物品不能精炼！<br/>', $hangId);
            }
            $cai = $this->jingCai($db, $playerId, $hang);
            if ($cai === []) {
                return $this->jie(false, '已达到最高精炼等级！<br/>', $hangId);
            }
            foreach ($cai as $c) {
                if (!BagService::gou($c['you'], (string) $c['qty'])) {
                    return $this->jie(false, '精炼需要' . $c['html'] . 'x' . $c['qty'] . '！<br/>', $hangId);
                }
            }
            foreach ($cai as $c) {
                if (!$dai->kouWuPin($playerId, $c['itemId'], (string) $c['qty'], 'refine')) {
                    return $this->jie(false, '精炼需要' . $c['html'] . 'x' . $c['qty'] . '！<br/>', $hangId);
                }
            }
            $geng = $db->prepare('UPDATE player_item SET refine_lv = refine_lv + 1 WHERE id = ? AND player_id = ? AND refine_lv < ?');
            $geng->execute([$hangId, $playerId, self::JING_DING]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, '已达到最高精炼等级！<br/>', $hangId);
            }
            $dai->tiJiaoWu();
            $this->qing($playerId);

            return $this->jie(true, '精炼成功！<br/>', $hangId);
        });
    }

    public function xinFa(int $playerId, int $hangId): ForgeJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $hangId): ForgeJieguo {
            $db = $dai->lianJie();
            $hang = $this->zhuang($db, $playerId, $hangId);
            if ($hang === null || (int) $hang['slot_id'] !== 13) {
                return $this->jie(false, '物品异常，未找到灵气石！<br/>', $hangId);
            }
            $ceng = (int) $this->kv($db, $playerId, 'lingqi_xinfa_lv', false);
            $yiDa = (int) $this->kv($db, $playerId, 'lingqi_punched_count', true);
            if ($ceng <= 1 || $yiDa >= ($ceng - 1)) {
                return $this->jie(false, '你不满足心法打孔条件或次数已用尽！<br/>', $hangId);
            }
            $yin = $this->yinWen(self::XIN_FA_YIN);
            $yue = $db->prepare('SELECT bbyl FROM all_yl WHERE wjid = ? LIMIT 1 FOR UPDATE');
            $yue->execute([$playerId]);
            $you = $yue->fetchColumn();
            if ($you === false || !BagService::gou($this->shu((string) $you), self::XIN_FA_YIN)) {
                return $this->jie(false, '银两不足，打孔需要 ' . $yin . ' 两！<br/>', $hangId);
            }
            if (!$dai->faYinLiang($playerId, '-' . self::XIN_FA_YIN)) {
                return $this->jie(false, '银两扣除失败，请刷新后重试！<br/>', $hangId);
            }
            if (!$this->jiaKong($db, $playerId, $hangId, self::XIN_FA_KONG)) {
                return $this->jie(false, '打孔失败，银两已退回。<br/>', $hangId);
            }
            $xie = $db->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?');
            $xie->execute([(string) ($yiDa + 1), $playerId, 'lingqi_punched_count']);
            if ($xie->rowCount() !== 1) {
                return $this->jie(false, '打孔失败，银两已退回。<br/>', $hangId);
            }
            $dai->tiJiaoWu();

            return $this->jie(true, '打孔成功！消耗了 ' . $yin . ' 银两。<br/>', $hangId);
        });
    }

    /** @param callable(BagService):ForgeJieguo $ban */
    private function zuo(int $playerId, callable $ban): ForgeJieguo
    {
        $this->chongWu = null;
        if (!$this->dai->suoWan($playerId)) {
            return $this->jie(false, '系统繁忙，请稍后再试！<br/>', 0);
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

            return $this->jie(false, '系统繁忙，请稍后再试！<br/>', 0);
        } finally {
            $this->dai->jieWan($playerId);
        }
    }

    /** @return array<string,mixed>|null */
    private function zhuang(PDO $db, int $playerId, int $hangId): ?array
    {
        $cha = $db->prepare($this->zhuangSql() . ' WHERE p.id = ? AND p.player_id = ? FOR UPDATE');
        $cha->execute([$hangId, $playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @return array<string,mixed>|null */
    private function duZhuang(PDO $db, int $playerId, int $hangId): ?array
    {
        $cha = $db->prepare($this->zhuangSql() . ' WHERE p.id = ? AND p.player_id = ?');
        $cha->execute([$hangId, $playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    private function zhuangSql(): string
    {
        return 'SELECT p.id, p.item_id, p.location, p.qty, p.enhance_lv, p.holes, p.max_holes, p.refine_lv,
                       p.locked, p.bound, p.use_count, p.special_json, p.item_level,
                       d.name, d.color, d.category_id, d.slot_id, d.level_req, d.can_refine, d.gem_target
                FROM player_item p JOIN item_def d ON d.id = p.item_id';
    }

    private function xiaYi(PDO $db, int $hangId): int
    {
        $yong = $this->yongGuo($db, $hangId);
        foreach (self::DA_KONG as $tid) {
            if (($yong[$tid] ?? 0) < self::MEI_DANG) {
                return $tid;
            }
        }

        return 0;
    }

    private function chaoYong(PDO $db, int $hangId): bool
    {
        $yong = $this->yongGuo($db, $hangId);

        return ($yong[self::CHAO_GONG] ?? 0) > 0;
    }

    /** @return array<int,int> */
    private function yongGuo(PDO $db, int $hangId): array
    {
        $cha = $db->prepare('SELECT tool_item_id, used FROM player_item_punch WHERE player_item_id = ?');
        $cha->execute([$hangId]);
        $out = [];
        foreach ($cha->fetchAll() as $row) {
            if (is_array($row)) {
                $out[(int) $row['tool_item_id']] = (int) $row['used'];
            }
        }

        return $out;
    }

    private function gongJuMing(PDO $db, int $tid): string
    {
        $cha = $db->prepare('SELECT name FROM item_def WHERE id = ?');
        $cha->execute([$tid]);
        $ming = $cha->fetchColumn();

        return is_string($ming) && $ming !== '' ? $ming : '打孔器';
    }

    private function fenYi(PDO $db, int $playerId, int $hangId): int
    {
        $cha = $db->prepare('SELECT * FROM player_item WHERE id = ? AND player_id = ? AND qty > 0 FOR UPDATE');
        $cha->execute([$hangId, $playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return 0;
        }
        if (!BagService::gou($this->shu((string) $hang['qty']), '2')) {
            return (int) $hang['id'];
        }
        $geng = $db->prepare('UPDATE player_item SET qty = qty - 1 WHERE id = ? AND qty > 1');
        $geng->execute([(int) $hang['id']]);
        if ($geng->rowCount() !== 1) {
            return 0;
        }
        $jia = $db->prepare(
            'INSERT INTO player_item (player_id, item_id, location, qty, enhance_lv, holes, max_holes, refine_lv, locked, bound, use_count, special_json, item_level)
             VALUES (?, ?, ?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $jia->execute([
            (int) $hang['player_id'],
            (int) $hang['item_id'],
            (string) $hang['location'],
            (int) $hang['enhance_lv'],
            (int) $hang['holes'],
            (int) $hang['max_holes'],
            (int) $hang['refine_lv'],
            (int) $hang['locked'],
            (int) $hang['bound'],
            (int) $hang['use_count'],
            $hang['special_json'],
            (int) $hang['item_level'],
        ]);
        $xin = (int) $db->lastInsertId();
        if ($xin <= 0) {
            return 0;
        }
        $db->prepare(
            'INSERT INTO player_item_punch (player_item_id, tool_item_id, used)
             SELECT ?, tool_item_id, used FROM player_item_punch WHERE player_item_id = ?'
        )->execute([$xin, (int) $hang['id']]);

        return $xin;
    }

    private function jiaKong(PDO $db, int $playerId, int $hangId, int $n): bool
    {
        // 先加孔再抬最高记录。写在同一句里时，后半句会用到已经加过的孔数，活动超级打孔会变成 6 个。
        $geng = $db->prepare('UPDATE player_item SET holes = holes + ? WHERE id = ? AND player_id = ?');
        $geng->execute([$n, $hangId, $playerId]);
        if ($geng->rowCount() !== 1) {
            return false;
        }
        $db->prepare('UPDATE player_item SET max_holes = GREATEST(max_holes, holes) WHERE id = ? AND player_id = ?')->execute([$hangId, $playerId]);

        return true;
    }

    private function jiGong(PDO $db, int $hangId, int $tid): bool
    {
        $db->prepare(
            'INSERT INTO player_item_punch (player_item_id, tool_item_id, used) VALUES (?, ?, 1)
             ON DUPLICATE KEY UPDATE used = used + 1'
        )->execute([$hangId, $tid]);

        return true;
    }

    private function xiangYi(PDO $db, int $playerId, int $hangId, int $baoHang): bool
    {
        $zhuang = $this->zhuang($db, $playerId, $hangId);
        $bao = $this->zhuang($db, $playerId, $baoHang);
        if ($zhuang === null || (int) $zhuang['category_id'] !== 1 || $bao === null || (int) $bao['category_id'] !== 2) {
            return false;
        }
        $yong = [];
        $cha = $db->prepare('SELECT hole_idx FROM player_item_gem WHERE player_item_id = ?');
        $cha->execute([$hangId]);
        foreach ($cha->fetchAll() as $row) {
            if (is_array($row)) {
                $yong[(int) $row['hole_idx']] = 1;
            }
        }
        $kong = 0;
        $shang = (int) $zhuang['holes'];
        for ($i = 1; $i <= $shang; $i++) {
            if (!isset($yong[$i])) {
                $kong = $i;
                break;
            }
        }
        if ($kong === 0 || !$this->kouHang($db, $playerId, $baoHang)) {
            return false;
        }
        $db->prepare('INSERT INTO player_item_gem (player_item_id, hole_idx, gem_item_id) VALUES (?, ?, ?)')
            ->execute([$hangId, $kong, (int) $bao['item_id']]);

        return true;
    }

    private function kouHang(PDO $db, int $playerId, int $hangId): bool
    {
        $geng = $db->prepare("UPDATE player_item SET qty = qty - 1 WHERE id = ? AND player_id = ? AND qty >= 1 AND locked = 0 AND location IN ('bag', 'warehouse')");
        $geng->execute([$hangId, $playerId]);
        if ($geng->rowCount() !== 1) {
            return false;
        }
        $cha = $db->prepare('SELECT item_id, location, qty FROM player_item WHERE id = ? FOR UPDATE');
        $cha->execute([$hangId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return false;
        }
        $sheng = $this->shu((string) $hang['qty']);
        if ($sheng === '0') {
            $db->prepare('DELETE FROM player_item WHERE id = ? AND qty = 0')->execute([$hangId]);
        }
        $db->prepare('INSERT INTO item_log (player_id, item_id, player_item_id, location, delta, qty_after, reason, operator) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$playerId, (int) $hang['item_id'], $hangId, (string) $hang['location'], '-1', $sheng, 'socket', '']);

        return true;
    }

    private function kongShu(PDO $db, int $hangId, int $holes): int
    {
        $cha = $db->prepare('SELECT COUNT(*) FROM player_item_gem WHERE player_item_id = ?');
        $cha->execute([$hangId]);

        return max(0, $holes - (int) $cha->fetchColumn());
    }

    /**
     * 这件装备若在宠物身上，把前五颗宝石写回宠物装备的镜像列。
     */
    private function tongChong(PDO $db, int $hangId): void
    {
        $this->chongWu = null;
        try {
            $cha = $db->prepare('SELECT id, wjid, cwid FROM xy_player_cwzbb WHERE player_item_id = ? LIMIT 1');
            $cha->execute([$hangId]);
            $hang = $cha->fetch();
            if (!is_array($hang)) {
                return;
            }
            $bao = $db->prepare('SELECT gem_item_id FROM player_item_gem WHERE player_item_id = ? ORDER BY hole_idx LIMIT 5');
            $bao->execute([$hangId]);
            $q = [0, 0, 0, 0, 0];
            $i = 0;
            foreach ($bao->fetchAll() as $row) {
                if (!is_array($row) || $i >= 5) {
                    break;
                }
                $q[$i] = (int) $row['gem_item_id'];
                $i++;
            }
            $db->prepare('UPDATE xy_player_cwzbb SET zbxq1 = ?, zbxq2 = ?, zbxq3 = ?, zbxq4 = ?, zbxq5 = ? WHERE id = ? AND wjid = ?')
                ->execute([$q[0], $q[1], $q[2], $q[3], $q[4], (int) $hang['id'], (int) $hang['wjid']]);
            $this->chongWu = [(int) $hang['wjid'], (string) $hang['cwid']];
        } catch (\PDOException $e) {
            if ($e->getCode() !== '42S02') {
                throw $e;
            }
        }
    }

    /**
     * @param array<string,mixed> $hang
     * @return list<array{itemId:int,html:string,qty:int,you:string}>
     */
    private function jingCai(PDO $db, int $playerId, array $hang): array
    {
        if ((int) $hang['refine_lv'] >= self::JING_DING) {
            return [];
        }
        $lv = (int) $hang['level_req'];
        $cha = $db->prepare('SELECT id, name FROM item_def WHERE id BETWEEN 3 AND 7 ORDER BY id');
        $cha->execute();
        $out = [];
        foreach ($cha->fetchAll() as $row) {
            if (!is_array($row)) {
                continue;
            }
            $id = (int) $row['id'];
            $you = $db->prepare("SELECT CAST(COALESCE(SUM(qty), 0) AS CHAR) FROM player_item WHERE player_id = ? AND location = 'bag' AND item_id = ?");
            $you->execute([$playerId, $id]);
            $wen = $you->fetchColumn();
            $out[] = [
                'itemId' => $id,
                'html' => $this->tao((string) $row['name']),
                'qty' => $lv + ($id === 3 ? 30 : 50),
                'you' => $this->shu(is_string($wen) ? $wen : '0'),
            ];
        }

        return $out;
    }

    private function kv(PDO $db, int $playerId, string $k, bool $jian): string
    {
        if ($jian) {
            $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
                ->execute([$playerId, $k, '0']);
        }
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? FOR UPDATE');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return $v === false ? '' : (string) $v;
    }

    private function qing(int $playerId): void
    {
        if (!class_exists(\DbIniStore::class, false)) {
            return;
        }
        try {
            \DbIniStore::unlinkPath('ache/' . $playerId . '/ztt.ini');
            if ($this->chongWu !== null) {
                $chong = $this->chongWu[1];
                \DbIniStore::unlinkPath('ache/' . $playerId . '/cwzbb_' . $chong . '.ini');
                \DbIniStore::unlinkPath('ache/' . $playerId . '/cwztt_' . $chong . '.ini');
                \DbIniStore::unlinkPath('ache/' . $playerId . '/cw_' . $chong . '.ini');
            }
        } catch (Throwable) {
        }
    }

    /** @param array<string,mixed> $hang */
    private function ming(array $hang): string
    {
        $n = $this->tao((string) ($hang['name'] ?? ''));
        $se = (string) ($hang['color'] ?? '');
        if ($se !== '') {
            $n = '<font color="' . $this->tao($se) . '">' . $n . '</font>';
        }
        $qiang = (int) ($hang['enhance_lv'] ?? 0);
        if ($qiang > 0) {
            $n = '+' . $qiang . $n;
        }

        return $n;
    }

    private function yinWen(string $shu): string
    {
        $s = ltrim(preg_replace('/\D/', '', $shu) ?? '', '0');
        if ($s === '') {
            return '0两';
        }
        $n = strlen($s);
        $liang = (int) substr($s, max(0, $n - 4));
        $wan = $n > 4 ? (int) substr($s, max(0, $n - 8), min(4, $n - 4)) : 0;
        $yi = $n > 8 ? (int) substr($s, max(0, $n - 12), min(4, $n - 8)) : 0;
        $zhao = $n > 12 ? ltrim(substr($s, 0, $n - 12), '0') : '';
        if ($zhao !== '') {
            $wen = $zhao . '兆' . $yi . '亿' . $wan . '万' . $liang;
        } elseif ($yi > 0) {
            $wen = $yi . '亿' . $wan . '万' . $liang;
        } elseif ($wan > 0) {
            $wen = $wan . '万' . $liang;
        } else {
            $wen = (string) $liang;
        }

        return $wen . '两';
    }

    private function shu(string $v): string
    {
        $s = ltrim(preg_replace('/\D/', '', $v) ?? '', '0');

        return $s === '' ? '0' : $s;
    }

    private function zheng(string $v): int
    {
        $s = $this->shu($v);
        if (strlen($s) > 9) {
            return 999999999;
        }

        return (int) $s;
    }

    private function tao(string $wen): string
    {
        return htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
    }

    private function jie(bool $ok, string $html, int $hangId): ForgeJieguo
    {
        return new ForgeJieguo($ok, $html, $hangId);
    }
}

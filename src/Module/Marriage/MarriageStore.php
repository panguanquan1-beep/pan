<?php

declare(strict_types=1);

namespace Hxxy\Module\Marriage;

use Hxxy\Module\Equip\EquipmentService;
use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use PDO;
use Throwable;

/**
 * 求婚、接受、拒绝、离婚、驸马。
 * 金豆、婚饰和配偶写在双方背包锁里的同一笔事务里。失败时金豆还在，婚约也不改。
 */
final class MarriageStore
{
    public const JIN_DOU = 9322;

    public const FU_MA_DOU = 5;

    public const GONG_ZHU = 1333;

    public const GONG_ZHU_MING = '女儿国公主';

    /** 婚戒、婚链。离婚时连同孔里的宝石一起退回背包。 */
    public const HUN_SHI = [9, 10];

    public function __construct(
        private readonly BagService $dai,
        private readonly EquipmentService $zhuang,
    ) {
    }

    public static function kai(): self
    {
        $dai = BagService::kai();

        return new self($dai, EquipmentService::kai($dai));
    }

    /** @return array{wo:?array<string,mixed>,lai:list<array<string,mixed>>,qu:list<array<string,mixed>>} */
    public function kan(int $playerId): array
    {
        $db = $this->dai->lianJie();

        return [
            'wo' => $this->duJue($db, $playerId),
            'lai' => $this->daiJie($playerId),
            'qu' => $this->daiChu($playerId),
        ];
    }

    /** @return list<array<string,mixed>> */
    public function daiJie(int $playerId): array
    {
        $cha = $this->dai->lianJie()->prepare(
            'SELECT p.id, p.from_id, p.to_id, p.message, p.created_at, c.name AS from_name
             FROM marriage_proposal p
             LEFT JOIN player_char c ON c.player_id = p.from_id
             WHERE p.to_id = ? AND p.status = 0
             ORDER BY p.id DESC'
        );
        $cha->execute([$playerId]);

        return $this->hangLie($cha->fetchAll());
    }

    /** @return list<array<string,mixed>> */
    public function daiChu(int $playerId): array
    {
        $cha = $this->dai->lianJie()->prepare(
            'SELECT p.id, p.from_id, p.to_id, p.message, p.created_at, c.name AS to_name
             FROM marriage_proposal p
             LEFT JOIN player_char c ON c.player_id = p.to_id
             WHERE p.from_id = ? AND p.status = 0
             ORDER BY p.id DESC'
        );
        $cha->execute([$playerId]);

        return $this->hangLie($cha->fetchAll());
    }

    public function qiu(int $from, int $to, string $hua): MarriageJieguo
    {
        if (!IdService::isValidPlayerId($from) || !IdService::isValidPlayerId($to)) {
            return $this->jie(false, 'cuo', '玩家ID不正确。');
        }
        if ($from === $to) {
            return $this->jie(false, 'cuo', '不能向自己求婚。');
        }
        $hua = $this->hua($hua);

        return $this->zuo([$from, $to], function (BagService $dai) use ($from, $to, $hua): MarriageJieguo {
            $db = $dai->lianJie();
            $a = $this->suoJue($db, $from);
            $b = $this->suoJue($db, $to);
            if ($a === null) {
                return $this->jie(false, 'wu', '你的角色不存在。');
            }
            if ($b === null) {
                return $this->jie(false, 'wu', '没有找到这个玩家，请核对对方ID。');
            }
            if ((int) $a['spouse_id'] > 0) {
                return $this->jie(false, 'yi', '你已经有配偶了，不能再次求婚。');
            }
            if ((int) $b['spouse_id'] > 0) {
                return $this->jie(false, 'yi', '对方已经有配偶了。');
            }
            if (!$this->yiXing($a, $b)) {
                return $this->jie(false, 'xing', ((int) $a['sex'] === 0 || (int) $b['sex'] === 0) ? '角色性别数据异常，暂时不能求婚。' : '只能向异性玩家求婚。');
            }
            $yi = $db->prepare(
                'SELECT id FROM marriage_proposal
                 WHERE status = 0 AND ((from_id = ? AND to_id = ?) OR (from_id = ? AND to_id = ?))
                 LIMIT 1 FOR UPDATE'
            );
            $yi->execute([$from, $to, $to, $from]);
            if ($yi->fetch()) {
                return $this->jie(false, 'yi', '你们之间已有待处理的求婚申请，请先处理。');
            }
            $db->prepare(
                'INSERT INTO marriage_proposal (from_id, to_id, message, status, created_at) VALUES (?, ?, ?, 0, ?)'
            )->execute([$from, $to, $hua, date('Y-m-d H:i:s')]);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '求婚申请已发送，等待对方同意。');
        });
    }

    public function jieShou(int $playerId, int $biao): MarriageJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->jie(false, 'cuo', '玩家ID不正确。');
        }
        $xian = $this->zhaoXian($playerId, $biao);
        if ($xian === null) {
            return $this->jie(false, 'wu', '求婚邀请不存在或已失效。');
        }

        return $this->zuo([$playerId, $xian['from']], function (BagService $dai) use ($playerId, $xian): MarriageJieguo {
            $db = $dai->lianJie();
            $qing = $this->suoQing($db, $xian['id'], $playerId);
            if ($qing === null) {
                return $this->jie(false, 'wu', '求婚邀请已失效。');
            }
            if ((int) $qing['from_id'] !== $xian['from']) {
                return $this->jie(false, 'mang', '系统繁忙，请稍后再试。');
            }
            $a = $this->suoJue($db, (int) $qing['from_id']);
            $b = $this->suoJue($db, $playerId);
            if ($a === null || $b === null) {
                return $this->jie(false, 'wu', '角色不存在。');
            }
            if ((int) $a['spouse_id'] > 0 || (int) $b['spouse_id'] > 0) {
                return $this->jie(false, 'yi', '你们中已有人结婚，无法接受求婚。');
            }
            if (!$this->yiXing($a, $b)) {
                return $this->jie(false, 'xing', '只能与异性玩家结为伴侣。');
            }
            $fromId = (int) $a['player_id'];
            if (!$this->xiePeiOu($db, $playerId, $fromId, (string) $a['name'])) {
                return $this->jie(false, 'mang', '结婚保存失败，婚约没有写成。');
            }
            if (!$this->xiePeiOu($db, $fromId, $playerId, (string) $b['name'])) {
                return $this->jie(false, 'mang', '结婚保存失败，婚约没有写成。');
            }
            $now = date('Y-m-d H:i:s');
            $geng = $db->prepare('UPDATE marriage_proposal SET status = 1, handled_at = ? WHERE id = ? AND status = 0');
            $geng->execute([$now, (int) $qing['id']]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'yi', '求婚邀请已失效。');
            }
            $this->quXiao($db, [$fromId, $playerId], (int) $qing['id']);
            $dai->tiJiaoWu();
            $this->shuaPei($playerId, (string) $a['name'], $fromId);
            $this->shuaPei($fromId, (string) $b['name'], $playerId);

            return $this->jie(true, 'ok', '你接受了' . $a['name'] . '的求婚，你们已成为伴侣。');
        });
    }

    public function juJue(int $playerId, int $biao): MarriageJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->jie(false, 'cuo', '玩家ID不正确。');
        }
        $xian = $this->zhaoXian($playerId, $biao);
        if ($xian === null) {
            return $this->jie(false, 'wu', '求婚邀请不存在或已失效。');
        }

        return $this->zuo([$playerId], function (BagService $dai) use ($playerId, $xian): MarriageJieguo {
            $qing = $this->suoQing($dai->lianJie(), $xian['id'], $playerId);
            if ($qing === null) {
                return $this->jie(false, 'wu', '求婚邀请已失效。');
            }
            $geng = $dai->lianJie()->prepare('UPDATE marriage_proposal SET status = 2, handled_at = ? WHERE id = ? AND status = 0');
            $geng->execute([date('Y-m-d H:i:s'), (int) $qing['id']]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'yi', '求婚邀请已失效。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '你已拒绝这次求婚。');
        });
    }

    public function liHun(int $playerId): MarriageJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->jie(false, 'cuo', '玩家ID不正确。');
        }
        $xian = $this->duJue($this->dai->lianJie(), $playerId);
        if ($xian === null) {
            return $this->jie(false, 'wu', '角色不存在。');
        }
        if ((int) $xian['spouse_id'] <= 0) {
            return $this->jie(false, 'wu', '你还是单身，不需要离婚。');
        }
        $dui = (int) $xian['spouse_id'];
        $suo = [$playerId];
        if (IdService::isValidPlayerId($dui)) {
            $suo[] = $dui;
        }

        return $this->zuo($suo, function (BagService $dai) use ($playerId, $suo): MarriageJieguo {
            $db = $dai->lianJie();
            $a = $this->suoJue($db, $playerId);
            if ($a === null) {
                return $this->jie(false, 'wu', '角色不存在。');
            }
            if ((int) $a['spouse_id'] <= 0) {
                return $this->jie(false, 'wu', '你还是单身，不需要离婚。');
            }
            $ming = (string) $a['spouse_name'];
            $dui = (int) $a['spouse_id'];
            if (IdService::isValidPlayerId($dui) && !in_array($dui, $suo, true)) {
                return $this->jie(false, 'mang', '系统繁忙，请稍后再试。');
            }
            $b = IdService::isValidPlayerId($dui) ? $this->suoJue($db, $dui) : null;
            $hu = $b !== null && (int) $b['spouse_id'] === $playerId;
            if (!$this->qingPei($db, $playerId)) {
                return $this->jie(false, 'mang', '离婚保存失败，婚约没有解除。');
            }
            if ($hu && !$this->qingPei($db, $dui)) {
                return $this->jie(false, 'mang', '离婚保存失败，婚约没有解除。');
            }
            $this->quXiao($db, $hu ? [$playerId, $dui] : [$playerId], 0);
            $tui = $this->tuiShi($playerId);
            if ($tui !== null) {
                return $this->jie(false, 'man', $tui);
            }
            if ($hu) {
                $tui = $this->tuiShi($dui);
                if ($tui !== null) {
                    return $this->jie(false, 'man', '对方背包放不下婚饰或宝石，婚约没有解除，饰品还在身上。');
                }
            }
            $dai->tiJiaoWu();
            $this->shuaPei($playerId, '', 0);
            $this->zhuang->qingHuanCun($playerId);
            if ($hu) {
                $this->shuaPei($dui, '', 0);
                $this->zhuang->qingHuanCun($dui);
            }
            $wen = '你已与' . ($ming !== '' ? $ming : '伴侣') . '解除婚约，双方恢复单身。婚饰已放回背包。';
            if ($hu) {
                $wen .= '对方的婚饰也已放回其背包。';
            }

            return $this->jie(true, 'ok', $wen);
        });
    }

    public function fuMa(int $playerId): MarriageJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->jie(false, 'cuo', '玩家ID不正确。');
        }

        return $this->zuo([$playerId], function (BagService $dai) use ($playerId): MarriageJieguo {
            $db = $dai->lianJie();
            $a = $this->suoJue($db, $playerId);
            if ($a === null) {
                return $this->jie(false, 'wu', '角色不存在。');
            }
            if ((int) $a['spouse_id'] > 0) {
                return $this->jie(false, 'yi', '你已经结婚了。');
            }
            if ((int) $a['sex'] !== 1 || $this->dengJi($playerId) < 40) {
                return $this->jie(false, 'men', '40级以上未婚男性玩家才可以在此与NPC结婚。金豆没有扣除。');
            }
            if (!$dai->kouWuPin($playerId, self::JIN_DOU, (string) self::FU_MA_DOU, 'princess_marriage')) {
                return $this->jie(false, 'shao', '金豆不足，结婚需要〖金豆〗×5。金豆没有扣除。');
            }
            if (!$this->xiePeiOu($db, $playerId, self::GONG_ZHU, self::GONG_ZHU_MING)) {
                return $this->jie(false, 'mang', '结婚没有写成，金豆没有扣除。');
            }
            $this->quXiao($db, [$playerId], 0);
            $dai->tiJiaoWu();
            $this->shuaPei($playerId, self::GONG_ZHU_MING, self::GONG_ZHU);

            return $this->jie(true, 'ok', '恭喜你成为女儿国驸马。失去〖金豆〗x5。你成功结婚了！结婚了，可以穿戴【婚饰】了！可以在月宫【月下老人】处升级婚饰。');
        });
    }

    /** @param list<int> $ren @param callable(BagService):MarriageJieguo $ban */
    private function zuo(array $ren, callable $ban): MarriageJieguo
    {
        $ren = array_values(array_unique(array_filter($ren, static fn (int $id): bool => $id > 0)));
        sort($ren);
        $na = [];
        foreach ($ren as $id) {
            if (!$this->dai->suoWan($id)) {
                foreach ($na as $yi) {
                    $this->dai->jieWan($yi);
                }

                return $this->jie(false, 'mang', '系统繁忙，请稍后再试。');
            }
            $na[] = $id;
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
            foreach ($na as $id) {
                $this->dai->jieWan($id);
            }
        }
    }

    private function dengJi(int $playerId): int
    {
        $lv = 0;
        $db = $this->dai->lianJie();
        $cha = $db->prepare('SELECT level FROM player_char WHERE player_id = ? LIMIT 1');
        $cha->execute([$playerId]);
        $lv = (int) $cha->fetchColumn();
        if (class_exists('iniFile')) {
            try {
                $ini = new \iniFile('ache/' . $playerId . '/zt.ini');
                $z = (int) $ini->getItem('玩家信息', '等级');
                if ($z > $lv) {
                    $lv = $z;
                }
            } catch (\Throwable) {
            }
        }

        return $lv;
    }

    /** @return array<string,mixed>|null */
    private function duJue(PDO $db, int $playerId): ?array
    {
        $cha = $db->prepare('SELECT player_id, name, sex, spouse_id, spouse_name FROM player_char WHERE player_id = ? LIMIT 1');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @return array<string,mixed>|null */
    private function suoJue(PDO $db, int $playerId): ?array
    {
        $cha = $db->prepare('SELECT player_id, name, sex, spouse_id, spouse_name FROM player_char WHERE player_id = ? LIMIT 1 FOR UPDATE');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @return array{id:int,from:int}|null */
    private function zhaoXian(int $playerId, int $biao): ?array
    {
        if ($biao <= 0) {
            return null;
        }
        $db = $this->dai->lianJie();
        $anHao = $db->prepare('SELECT id, from_id FROM marriage_proposal WHERE id = ? AND to_id = ? AND status = 0 LIMIT 1');
        $anHao->execute([$biao, $playerId]);
        $hang = $anHao->fetch();
        if (!is_array($hang) && IdService::isValidPlayerId($biao)) {
            $anRen = $db->prepare('SELECT id, from_id FROM marriage_proposal WHERE to_id = ? AND from_id = ? AND status = 0 ORDER BY id DESC LIMIT 1');
            $anRen->execute([$playerId, $biao]);
            $hang = $anRen->fetch();
        }

        return is_array($hang) ? ['id' => (int) $hang['id'], 'from' => (int) $hang['from_id']] : null;
    }

    /** @return array<string,mixed>|null */
    private function suoQing(PDO $db, int $id, int $playerId): ?array
    {
        $cha = $db->prepare('SELECT * FROM marriage_proposal WHERE id = ? AND to_id = ? FOR UPDATE');
        $cha->execute([$id, $playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang) || (int) $hang['status'] !== 0) {
            return null;
        }

        return $hang;
    }

    /** @param array<string,mixed> $a @param array<string,mixed> $b */
    private function yiXing(array $a, array $b): bool
    {
        $sa = (int) $a['sex'];
        $sb = (int) $b['sex'];

        return $sa !== 0 && $sb !== 0 && $sa !== $sb;
    }

    private function xiePeiOu(PDO $db, int $playerId, int $peiId, string $ming): bool
    {
        $jue = $db->prepare('UPDATE player_char SET spouse_id = ?, spouse_name = ? WHERE player_id = ? AND spouse_id = 0');
        $jue->execute([$peiId, $ming, $playerId]);
        if ($jue->rowCount() !== 1) {
            return false;
        }
        $zhuang = $db->prepare('UPDATE all_zt SET peiou = ?, peiouid = ? WHERE wjid = ?');
        $zhuang->execute([$ming, $peiId, $playerId]);

        return $zhuang->rowCount() === 1;
    }

    private function qingPei(PDO $db, int $playerId): bool
    {
        $jue = $db->prepare("UPDATE player_char SET spouse_id = 0, spouse_name = '' WHERE player_id = ? AND spouse_id > 0");
        $jue->execute([$playerId]);
        if ($jue->rowCount() !== 1) {
            return false;
        }
        $zhuang = $db->prepare("UPDATE all_zt SET peiou = '', peiouid = 0 WHERE wjid = ?");
        $zhuang->execute([$playerId]);

        return $zhuang->rowCount() === 1;
    }

    /** @param list<int> $ren */
    private function quXiao(PDO $db, array $ren, int $chuWai): void
    {
        $ren = array_values(array_unique($ren));
        if ($ren === []) {
            return;
        }
        $wen = implode(',', array_fill(0, count($ren), '?'));
        $zhi = array_merge([date('Y-m-d H:i:s'), $chuWai], $ren, $ren);
        $db->prepare(
            "UPDATE marriage_proposal SET status = 3, handled_at = ?
             WHERE status = 0 AND id <> ? AND (from_id IN ($wen) OR to_id IN ($wen))"
        )->execute($zhi);
    }

    private function tuiShi(int $playerId): ?string
    {
        foreach (self::HUN_SHI as $cao) {
            $jie = $this->zhuang->xieZaiSuo($playerId, $cao);
            if (!$jie->ok && $jie->ma !== 'wu') {
                return '背包放不下婚饰或宝石，婚约没有解除，饰品还在身上。';
            }
        }

        return null;
    }

    private function shuaPei(int $playerId, string $ming, int $peiId): void
    {
        try {
            if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false)) {
                return;
            }
            $wenjian = 'ache/' . $playerId . '/zt.ini';
            if (!\DbIniStore::fileExists($wenjian)) {
                return;
            }
            $ini = new \iniFile($wenjian);
            $ini->updItem('玩家信息', ['配偶名字' => $ming, '配偶id' => $peiId]);
        } catch (Throwable) {
        }
    }

    private function hua(string $hua): string
    {
        $hua = trim(strip_tags($hua));
        if ($hua === '') {
            $hua = '愿与你结为伴侣，携手同行。';
        }

        return function_exists('mb_substr') ? mb_substr($hua, 0, 120, 'UTF-8') : substr($hua, 0, 120);
    }

    /** @param list<mixed> $lie @return list<array<string,mixed>> */
    private function hangLie(array $lie): array
    {
        $chu = [];
        foreach ($lie as $hang) {
            if (is_array($hang)) {
                $chu[] = $hang;
            }
        }

        return $chu;
    }

    private function jie(bool $ok, string $ma, string $wen): MarriageJieguo
    {
        return new MarriageJieguo($ok, $ma, $wen);
    }
}

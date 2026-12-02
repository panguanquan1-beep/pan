<?php

declare(strict_types=1);

namespace Hxxy\Module\Pet;

use Hxxy\Config\AppConfig;
use Hxxy\Module\Combat\BattleService;
use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use Throwable;

/** 一次宠物操作的结果。hua 给页面直接显示。 */
final readonly class ChongJieguo
{
    public function __construct(
        public bool $ok,
        public bool $chongFu,
        public bool $man,
        public bool $zhong,
        public string $hua,
        public string $chongId,
    ) {
    }
}

/**
 * 普通宠物：捕获、孵蛋、出战、休息、回收。
 *
 * 一律先拿 hxbag，在同一笔事务里做完。宠物只写 xy_player_cw。
 * 行号在锁里由 xy_player_cw_seq 加一得到。
 * 不写人物属性，不重算人物攻防血，也不把宠物技能写进人物技能。
 */
final class PetService
{
    public const SHANG_XIAN = 8;

    public const WEI_ZHI = 'pet';

    public function __construct(
        private readonly BagService $bao,
        private readonly BattleService $zhan,
    ) {
    }

    public static function kai(): self
    {
        $bao = BagService::kai();

        return new self($bao, new BattleService($bao));
    }

    /** 表只准备一次。捕获页和宠物缓存都会走到这里。 */
    public function queBao(): void
    {
        $db = $this->bao->lianJie();
        $db->exec(
            "CREATE TABLE IF NOT EXISTS xy_player_cw_seq (
                wjid INT NOT NULL,
                n INT NOT NULL DEFAULT 0,
                PRIMARY KEY (wjid)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        $db->exec(
            "CREATE TABLE IF NOT EXISTS xy_player_cw (
                id INT NOT NULL,
                wjid INT NOT NULL,
                cwid INT NOT NULL DEFAULT 0,
                cwmz VARCHAR(64) NOT NULL DEFAULT '',
                cwdj INT NOT NULL DEFAULT 1,
                cwxj INT NOT NULL DEFAULT 0,
                cwby INT NOT NULL DEFAULT 1,
                cwxb INT NOT NULL DEFAULT 1,
                cwcz INT NOT NULL DEFAULT 1,
                cwjy BIGINT NOT NULL DEFAULT 0,
                cwzy TINYINT NOT NULL DEFAULT 0,
                cwmrjn VARCHAR(64) NOT NULL DEFAULT '',
                PRIMARY KEY (wjid, id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        $you = [];
        foreach ($db->query('SHOW COLUMNS FROM xy_player_cw') as $lie) {
            if (is_array($lie)) {
                $you[strtolower((string) $lie['Field'])] = true;
            }
        }
        $bu = [
            'cwjy' => 'ALTER TABLE xy_player_cw ADD COLUMN cwjy BIGINT NOT NULL DEFAULT 0',
            'cwzy' => 'ALTER TABLE xy_player_cw ADD COLUMN cwzy TINYINT NOT NULL DEFAULT 0',
            'cwmrjn' => "ALTER TABLE xy_player_cw ADD COLUMN cwmrjn VARCHAR(64) NOT NULL DEFAULT ''",
        ];
        foreach ($bu as $ming => $sql) {
            if (!isset($you[$ming])) {
                $db->exec($sql);
            }
        }
        $zhuang = $db->query("SHOW TABLE STATUS LIKE 'xy_player_cw'")->fetch();
        if (is_array($zhuang) && strcasecmp((string) ($zhuang['Engine'] ?? ''), 'InnoDB') !== 0) {
            $db->exec('ALTER TABLE xy_player_cw ENGINE=InnoDB');
        }
        if (!isset($you['wjid'])) {
            $db->exec('ALTER TABLE xy_player_cw ADD COLUMN wjid INT NOT NULL DEFAULT 0');
        }
        $this->queJian($db);
    }

    private function queJian(\PDO $db): void
    {
        $zu = [];
        foreach ($db->query('SHOW INDEX FROM xy_player_cw') as $row) {
            if (!is_array($row)) {
                continue;
            }
            $zu[(string) $row['Key_name']][(int) $row['Seq_in_index']] = strtolower((string) $row['Column_name']);
        }
        foreach ($zu as $lie) {
            ksort($lie);
            $ming = array_values($lie);
            if ($ming === ['wjid', 'id'] || $ming === ['id', 'wjid']) {
                return;
            }
        }
        try {
            $db->exec('ALTER TABLE xy_player_cw ADD UNIQUE KEY uniq_cw_wjid_id (wjid, id)');
        } catch (Throwable) {
        }
    }

    /**
     * 战斗里捕捉。令牌用过就不再生成第二只。
     * 宠物已满时不消耗令牌。
     */
    public function buHuo(int $playerId, string $ling, int $wuZhong, int $gaiLv, string $ming, int $dengJi, int $taoLv): ChongJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->kong('角色不正确，不能捕捉。');
        }
        if ($wuZhong <= 0 || trim($ming) === '') {
            return $this->kong('这个怪物不能捕捉。');
        }
        if (!$this->bao->suoWan($playerId)) {
            return $this->kong('系统繁忙，请稍后再试！');
        }
        try {
            $this->queBao();
            $this->qianYi($playerId);
            $zhuang = $this->zhan->duHuiHe($playerId, $ling);
            if ($zhuang !== 'ke') {
                return $this->kong($zhuang === 'jiu'
                    ? '这一下已经出过手了。连点不会再抓住第二只。'
                    : '这一下的捕捉已经失效。回到战斗页面再试。', true);
            }
            if ($this->zhiShu($playerId) >= self::SHANG_XIAN) {
                return $this->kong('对不起，你的宠物背包已满了！请及时清理，以免错过绝世好宠哦', false, true);
            }
            $chongId = '';
            $this->bao->kaiShiWu();
            try {
                if ($this->zhan->biaoJiHuiHe($playerId, $ling) !== 'xin') {
                    $this->bao->cheHuiWu();

                    return $this->kong('这一下已经出过手了。连点不会再抓住第二只。', true);
                }
                $gaiLv = max(0, min(100, $gaiLv));
                if (mt_rand(1, 100) > $gaiLv) {
                    $this->bao->tiJiaoWu();
                    $taoLv = max(0, min(100, $taoLv));
                    $hua = mt_rand(1, 100) <= $taoLv
                        ? '很遗憾！！捕捉失败了，' . $ming . '居然溜走了！！！'
                        : '你对' . $ming . '使用了捕捉！！但是捕捉失败了！！';

                    return $this->kong($hua);
                }
                [$bian, $pin] = $this->suiJi();
                $hang = $this->xiaYiHang($playerId);
                $dengJi = max(1, $dengJi);
                $this->bao->lianJie()->prepare(
                    'INSERT INTO xy_player_cw (id, wjid, cwid, cwmz, cwdj, cwxj, cwby, cwxb, cwcz, cwjy, cwzy, cwmrjn)
                     VALUES (?, ?, ?, ?, ?, 0, ?, ?, 1, 0, 0, ?)'
                )->execute([$hang, $playerId, $wuZhong, $ming, $dengJi, $bian, $pin, '普攻[npc]']);
                $chongId = $wuZhong . '_' . $hang;
                $this->bao->tiJiaoWu();
            } catch (Throwable $e) {
                $this->bao->cheHuiWu();
                error_log('buHuo: ' . $e->getMessage());

                return $this->kong('捕捉失败，请稍后再试。');
            }
            $this->qingHuan($playerId);
            if ($chongId !== '') {
                $this->buJiNeng($playerId, $chongId);
            }

            return new ChongJieguo(true, false, false, false, $this->zhuWen($ming, $bian, $pin), $chongId);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('buHuo: ' . $e->getMessage());

            return $this->kong('捕捉失败，请稍后再试。');
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /** 使用宠物蛋。扣蛋和生成宠物在同一笔事务里。 */
    public function fuHua(int $playerId, int $danHang, int $wuZhong): ChongJieguo
    {
        if (!IdService::isValidPlayerId($playerId) || $danHang <= 0) {
            return $this->kong('这颗宠物蛋不能使用。');
        }
        $zhong = $this->wuZhong($wuZhong);
        if ($zhong === null) {
            return $this->kong('这颗蛋里的宠物有误，请联系GM。');
        }
        if (!$this->bao->suoWan($playerId)) {
            return $this->kong('系统繁忙，请稍后再试！');
        }
        try {
            $this->queBao();
            $this->qianYi($playerId);
            $chongId = '';
            $this->bao->kaiShiWu();
            try {
                if ($this->zhiShu($playerId) >= self::SHANG_XIAN) {
                    $this->bao->cheHuiWu();

                    return $this->kong('对不起，你的宠物背包已满了！请及时清理，以免错过绝世好宠哦', false, true);
                }
                if (!$this->kouDan($playerId, $danHang)) {
                    $this->bao->cheHuiWu();

                    return $this->kong('你没有这颗宠物蛋！');
                }
                [$bian, $pin] = $this->suiJi();
                $hang = $this->xiaYiHang($playerId);
                $this->bao->lianJie()->prepare(
                    'INSERT INTO xy_player_cw (id, wjid, cwid, cwmz, cwdj, cwxj, cwby, cwxb, cwcz, cwjy, cwzy, cwmrjn)
                     VALUES (?, ?, ?, ?, ?, 0, ?, ?, 1, 0, 0, ?)'
                )->execute([$hang, $playerId, $wuZhong, $zhong['name'], max(1, $zhong['level']), $bian, $pin, '普攻[npc]']);
                $chongId = $wuZhong . '_' . $hang;
                $this->bao->tiJiaoWu();
            } catch (Throwable $e) {
                $this->bao->cheHuiWu();
                error_log('fuHua: ' . $e->getMessage());

                return $this->kong('孵化失败，蛋还在。');
            }
            $this->qingHuan($playerId);
            if ($chongId !== '') {
                $this->buJiNeng($playerId, $chongId);
            }

            return new ChongJieguo(true, false, false, false, '失去宠物蛋x1<br/>' . $this->fuWen($zhong['name'], $bian, $pin), $chongId);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('fuHua: ' . $e->getMessage());

            return $this->kong('孵化失败，蛋还在。');
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /** 放出一只。已经有别的宠物出战时不切换。 */
    public function chuZhan(int $playerId, string $chongId): ChongJieguo
    {
        $hang = $this->hangHao($chongId);
        if (!IdService::isValidPlayerId($playerId) || $hang <= 0) {
            return $this->kong('出战宠物有误！！请联系GM解决此问题');
        }
        if (!$this->bao->suoWan($playerId)) {
            return $this->kong('系统繁忙，请稍后再试！');
        }
        try {
            $this->queBao();
            $this->qianYi($playerId);
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $suo = $db->prepare('SELECT id, cwid, cwcz FROM xy_player_cw WHERE wjid = ? FOR UPDATE');
            $suo->execute([$playerId]);
            $lie = $suo->fetchAll();
            $zhe = null;
            $yiYou = false;
            foreach ($lie as $row) {
                if (!is_array($row)) {
                    continue;
                }
                if ((int) $row['id'] === $hang) {
                    $zhe = $row;
                } elseif ((int) $row['cwcz'] === 2) {
                    $yiYou = true;
                }
            }
            if ($zhe === null || (int) $zhe['cwid'] . '_' . (int) $zhe['id'] !== $chongId) {
                $this->bao->cheHuiWu();

                return $this->kong('出战宠物有误！！请联系GM解决此问题');
            }
            if ((int) $zhe['cwcz'] === 2) {
                $this->bao->tiJiaoWu();

                return $this->kong('这只宠物已经在出战。');
            }
            if ($yiYou) {
                $this->bao->cheHuiWu();

                return $this->kong('你放出的宠物不能超过1个');
            }
            $db->prepare('UPDATE xy_player_cw SET cwcz = 2 WHERE wjid = ? AND id = ?')->execute([$playerId, $hang]);
            $this->bao->tiJiaoWu();

            return new ChongJieguo(true, false, false, false, '<font color=black>你放出了这只宠物。</font><br/>', $chongId);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('chuZhan: ' . $e->getMessage());

            return $this->kong('出战失败，请稍后再试。');
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    public function xiuXi(int $playerId, string $chongId): ChongJieguo
    {
        $hang = $this->hangHao($chongId);
        if (!IdService::isValidPlayerId($playerId) || $hang <= 0) {
            return $this->kong('召回宠物有误！！请联系GM解决此问题');
        }
        if (!$this->bao->suoWan($playerId)) {
            return $this->kong('系统繁忙，请稍后再试！');
        }
        try {
            $this->queBao();
            $this->qianYi($playerId);
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $cha = $db->prepare('SELECT id, cwid, cwmz, cwcz FROM xy_player_cw WHERE wjid = ? AND id = ? FOR UPDATE');
            $cha->execute([$playerId, $hang]);
            $row = $cha->fetch();
            if (!is_array($row) || (int) $row['cwid'] . '_' . (int) $row['id'] !== $chongId) {
                $this->bao->cheHuiWu();

                return $this->kong('召回宠物有误！！请联系GM解决此问题');
            }
            $db->prepare('UPDATE xy_player_cw SET cwcz = 1 WHERE wjid = ? AND id = ?')->execute([$playerId, $hang]);
            $this->bao->tiJiaoWu();
            $ming = trim((string) $row['cwmz']);

            return new ChongJieguo(true, false, false, false, '<font color=black>你收回了' . $this->yi($ming === '' ? '这只宠物' : $ming) . '</font><br/>', $chongId);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('xiuXi: ' . $e->getMessage());

            return $this->kong('召回失败，请稍后再试。');
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /**
     * 回收。玩家借给宠物的装备退回背包。
     * 负重不够就整笔撤回，宠物和装备都还在。
     * 不拆宝石，宝石仍留在那件装备上。
     */
    public function huiShou(int $playerId, string $chongId): ChongJieguo
    {
        $hang = $this->hangHao($chongId);
        if (!IdService::isValidPlayerId($playerId) || $hang <= 0) {
            return $this->kong('宠物有误！！请联系GM解决此问题');
        }
        if (!$this->bao->suoWan($playerId)) {
            return $this->kong('系统繁忙，请稍后再试！');
        }
        try {
            $this->queBao();
            $this->qianYi($playerId);
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $cha = $db->prepare('SELECT id, cwid, cwmz FROM xy_player_cw WHERE wjid = ? AND id = ? FOR UPDATE');
            $cha->execute([$playerId, $hang]);
            $chong = $cha->fetch();
            if (!is_array($chong) || (int) $chong['cwid'] . '_' . (int) $chong['id'] !== $chongId) {
                $this->bao->cheHuiWu();

                return $this->kong('宠物有误！！请联系GM解决此问题');
            }
            $zhuang = $this->tuiZhuang($playerId, $chongId);
            if ($zhuang === 'zhong') {
                $this->bao->cheHuiWu();

                return new ChongJieguo(false, false, false, true, '<font color=black>背包已经放不下这只宠物身上的装备，宠物还在。</font><br/>', $chongId);
            }
            if ($zhuang === 'luan') {
                $this->bao->cheHuiWu();

                return $this->kong('这只宠物身上的装备状态不对，没有回收。');
            }
            foreach (['xy_player_cwzbb', 'xy_player_cwjn', 'xy_player_cw_bonus'] as $biao) {
                try {
                    $db->prepare('DELETE FROM ' . $biao . ' WHERE wjid = ? AND cwid = ?')->execute([$playerId, $chongId]);
                } catch (Throwable) {
                }
            }
            $db->prepare('DELETE FROM xy_player_cw WHERE wjid = ? AND id = ?')->execute([$playerId, $hang]);
            $this->bao->tiJiaoWu();
            $this->qingHuan($playerId, $chongId);
            $ming = trim((string) $chong['cwmz']);

            return new ChongJieguo(true, false, false, false, '<font color=red>你成功将' . $this->yi($ming === '' ? '这只宠物' : $ming) . '回收了！身上的装备已经退回背包。</font><br/>', '');
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('huiShou: ' . $e->getMessage());

            return $this->kong('回收失败，宠物还在。');
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /** @return 'hao'|'zhong'|'luan' */
    private function tuiZhuang(int $playerId, string $chongId): string
    {
        $db = $this->bao->lianJie();
        try {
            $lie = $db->prepare('SELECT player_item_id FROM xy_player_cwzbb WHERE wjid = ? AND cwid = ? AND player_item_id > 0');
            $lie->execute([$playerId, $chongId]);
        } catch (Throwable) {
            return 'hao';
        }
        $jia = 0;
        $tui = [];
        foreach ($lie->fetchAll() as $row) {
            if (!is_array($row)) {
                continue;
            }
            $wid = (int) $row['player_item_id'];
            $wu = $db->prepare('SELECT id, item_id, location, qty FROM player_item WHERE id = ? AND player_id = ? FOR UPDATE');
            $wu->execute([$wid, $playerId]);
            $hang = $wu->fetch();
            if (!is_array($hang)) {
                continue;
            }
            $zhongHang = $db->prepare('SELECT weight FROM item_def WHERE id = ?');
            $zhongHang->execute([(int) $hang['item_id']]);
            $hang['weight'] = $zhongHang->fetchColumn();
            $wei = (string) $hang['location'];
            $chuan = $db->prepare('SELECT 1 FROM player_equip WHERE player_id = ? AND player_item_id = ? LIMIT 1');
            $chuan->execute([$playerId, $wid]);
            if ($chuan->fetch()) {
                continue;
            }
            if ($wei === 'bag') {
                continue;
            }
            if ($wei !== self::WEI_ZHI && $wei !== 'equip') {
                return 'luan';
            }
            $zhong = (int) $hang['weight'];
            $liang = (int) $hang['qty'];
            if ($zhong > 0 && $liang > 0) {
                $jia += $zhong * $liang;
            }
            $tui[] = $wid;
        }
        if ($jia > 0 && $this->bao->fuZhongBuGou($playerId, (string) $jia)) {
            return 'zhong';
        }
        if ($tui !== []) {
            $wen = implode(',', array_fill(0, count($tui), '?'));
            $geng = $db->prepare("UPDATE player_item SET location = 'bag' WHERE player_id = ? AND id IN ($wen)");
            $geng->execute(array_merge([$playerId], $tui));
        }

        return 'hao';
    }

    private function kouDan(int $playerId, int $danHang): bool
    {
        $db = $this->bao->lianJie();
        $geng = $db->prepare("UPDATE player_item SET qty = qty - 1 WHERE id = ? AND player_id = ? AND qty >= 1 AND locked = 0 AND location = 'bag'");
        $geng->execute([$danHang, $playerId]);
        if ($geng->rowCount() !== 1) {
            return false;
        }
        $cha = $db->prepare('SELECT item_id, qty FROM player_item WHERE id = ? FOR UPDATE');
        $cha->execute([$danHang]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return false;
        }
        $sheng = $this->shu((string) $hang['qty']);
        if ($sheng === '0') {
            $db->prepare('DELETE FROM player_item WHERE id = ? AND qty = 0')->execute([$danHang]);
        }
        $db->prepare('INSERT INTO item_log (player_id, item_id, player_item_id, location, delta, qty_after, reason, operator) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$playerId, (int) $hang['item_id'], $danHang, 'bag', '-1', $sheng, 'hatch', '']);

        return true;
    }

    /** 旧的每人一张 cw 表只搬一次缺的行，之后不再写那张表。 */
    public function qianYi(int $playerId): void
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return;
        }
        $biao = 'cw' . $playerId;
        $db = $this->bao->lianJie();
        $you = $db->query('SHOW TABLES LIKE ' . $db->quote($biao))->fetch();
        if ($you === false) {
            return;
        }
        try {
            $lie = $db->query('SELECT * FROM `' . $biao . '`')->fetchAll();
        } catch (Throwable) {
            return;
        }
        $xie = $db->prepare(
            'INSERT INTO xy_player_cw (id, wjid, cwid, cwmz, cwdj, cwxj, cwby, cwxb, cwcz, cwjy, cwzy, cwmrjn)
             SELECT ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
             FROM DUAL
             WHERE NOT EXISTS (SELECT 1 FROM xy_player_cw WHERE wjid = ? AND id = ?)'
        );
        foreach ($lie as $row) {
            if (!is_array($row)) {
                continue;
            }
            $id = (int) ($row['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }
            try {
                $xie->execute([
                    $id,
                    $playerId,
                    (int) ($row['cwid'] ?? 0),
                    (string) ($row['cwmz'] ?? ''),
                    max(1, (int) ($row['cwdj'] ?? 1)),
                    (int) ($row['cwxj'] ?? 0),
                    (int) ($row['cwby'] ?? 1),
                    (int) ($row['cwxb'] ?? 1),
                    (int) ($row['cwcz'] ?? 1) === 2 ? 2 : 1,
                    (int) ($row['cwjy'] ?? 0),
                    (int) ($row['cwzy'] ?? 0),
                    (string) ($row['cwmrjn'] ?? ''),
                    $playerId,
                    $id,
                ]);
            } catch (Throwable) {
            }
        }
    }

    private function xiaYiHang(int $playerId): int
    {
        $db = $this->bao->lianJie();
        $db->prepare('INSERT INTO xy_player_cw_seq (wjid, n) VALUES (?, 0) ON DUPLICATE KEY UPDATE n = n')->execute([$playerId]);
        $zui = $db->prepare('SELECT id FROM xy_player_cw WHERE wjid = ? ORDER BY id DESC LIMIT 1');
        $zui->execute([$playerId]);
        $yiYou = (int) $zui->fetchColumn();
        $db->prepare('UPDATE xy_player_cw_seq SET n = CASE WHEN n < ? THEN ? ELSE n END WHERE wjid = ?')->execute([$yiYou, $yiYou, $playerId]);
        $db->prepare('UPDATE xy_player_cw_seq SET n = LAST_INSERT_ID(n + 1) WHERE wjid = ?')->execute([$playerId]);
        $hang = (int) $db->lastInsertId();
        if ($hang <= 0) {
            throw new \RuntimeException('宠物行号没有生成');
        }

        return $hang;
    }

    private function zhiShu(int $playerId): int
    {
        $cha = $this->bao->lianJie()->prepare('SELECT COUNT(*) FROM xy_player_cw WHERE wjid = ?');
        $cha->execute([$playerId]);

        return (int) $cha->fetchColumn();
    }

    /** @return array{0:int,1:int} 变异，品质。范围 1 到 6。 */
    private function suiJi(): array
    {
        $bian = 1;
        for ($i = 0; $i < 5 && mt_rand(1, 100) <= 50; $i++) {
            $bian++;
        }
        $pin = 1;
        for ($i = 0; $i < 5 && mt_rand(1, 100) <= 50; $i++) {
            $pin++;
        }

        return [$bian, $pin];
    }

    /** @return array{name:string,level:int}|null */
    private function wuZhong(int $wuZhong): ?array
    {
        $mu = getcwd();
        $dir = AppConfig::legacyRoot() . '/fqxy/cw';
        if (!is_dir($dir)) {
            return null;
        }
        chdir($dir);
        $cwid = $wuZhong;
        $nname = '';
        $ndj = 1;
        ob_start();
        include 'cwxx.php';
        ob_end_clean();
        if (is_string($mu) && $mu !== '') {
            chdir($mu);
        }
        $ming = trim((string) $nname);
        if ($ming === '') {
            return null;
        }

        return ['name' => $ming, 'level' => max(1, (int) $ndj)];
    }

    private function buJiNeng(int $playerId, string $chongId): void
    {
        $wen = AppConfig::legacyRoot() . '/lib/PetSystem.php';
        if (!is_file($wen)) {
            return;
        }
        require_once $wen;
        if (class_exists('PetSystem', false)) {
            \PetSystem::grantDefaultSkills($playerId, $chongId);
        }
    }

    private function qingHuan(int $playerId, string $chongId = ''): void
    {
        if (!class_exists('DbIniStore', false)) {
            $wen = AppConfig::legacyRoot() . '/lib/DbIniStore.php';
            if (is_file($wen)) {
                require_once $wen;
            }
        }
        if (!class_exists('DbIniStore', false)) {
            return;
        }
        \DbIniStore::unlinkPath('ache/' . $playerId . '/cw.ini');
        if ($chongId !== '') {
            \DbIniStore::unlinkPath('ache/' . $playerId . '/cwztt_' . $chongId . '.ini');
            \DbIniStore::unlinkPath('ache/' . $playerId . '/cwzbb_' . $chongId . '.ini');
        }
    }

    private function hangHao(string $chongId): int
    {
        $duan = explode('_', $chongId);

        return isset($duan[1]) ? (int) $duan[1] : 0;
    }

    private function zhuWen(string $ming, int $bian, int $pin): string
    {
        $ming = $this->yi($ming);
        $b = $this->bianWen($bian);
        $p = $this->pinWen($pin);
        if ($pin >= 2 && $bian >= 2) {
            return '<font color=red>恭喜你！！抓捕到了' . $b . '的' . $ming . '（' . $p . '）！！</font><br/>';
        }
        if ($pin >= 2) {
            return '<font color=red>恭喜你！！抓捕到了' . $ming . '（' . $p . '）！！</font><br/>';
        }
        if ($bian >= 2) {
            return '<font color=red>恭喜你！！抓捕到了' . $b . '的' . $ming . '！！</font><br/>';
        }

        return '<font color=red>恭喜你！！抓捕到了' . $ming . '！！</font><br/>';
    }

    private function fuWen(string $ming, int $bian, int $pin): string
    {
        $ming = $this->yi($ming);
        $b = $this->bianWen($bian);
        $p = $this->pinWen($pin);
        if ($pin >= 2 && $bian >= 2) {
            return '<font color=red>恭喜你！！获得了' . $b . '的' . $ming . '（' . $p . '）！！</font><br/>';
        }
        if ($pin >= 2) {
            return '<font color=red>恭喜你！！获得了' . $ming . '（' . $p . '）！！</font><br/>';
        }
        if ($bian >= 2) {
            return '<font color=red>恭喜你！！获得了' . $b . '的' . $ming . '！！</font><br/>';
        }

        return '<font color=red>恭喜你！！获得了' . $ming . '！！</font><br/>';
    }

    private function bianWen(int $bian): string
    {
        return match ($bian) {
            2 => '一级变异',
            3 => '二级变异',
            4 => '三级变异',
            5 => '四级变异',
            6 => '五级变异',
            default => '无变异',
        };
    }

    private function pinWen(int $pin): string
    {
        return match ($pin) {
            2 => '极品',
            3 => '灵品',
            4 => '仙品',
            5 => '神品',
            6 => '圣品',
            default => '普品',
        };
    }

    private function kong(string $wen, bool $chongFu = false, bool $man = false): ChongJieguo
    {
        return new ChongJieguo(false, $chongFu, $man, false, '<font color=black>' . $this->yi($wen) . '</font><br/>', '');
    }

    private function yi(string $wen): string
    {
        return htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
    }

    private function shu(string $v): string
    {
        $s = ltrim(preg_replace('/\D/', '', $v) ?? '', '0');

        return $s === '' ? '0' : $s;
    }
}

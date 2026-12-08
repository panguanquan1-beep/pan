<?php

declare(strict_types=1);

namespace Hxxy\Module\Combat;

use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use PDO;
use Throwable;

/**
 * 一场普通怪胜利的结算结果。
 * shouCi 为真才是这次真正入账；再点同一场只回放文字。
 */
final readonly class BattleJieguo
{
    public function __construct(
        public bool $ok,
        public bool $shouCi,
        public string $jingHtml,
        public string $diaoHtml,
        public int $shengJi,
        public int $dengJi,
        public string $jingYan,
        public int $beiBao,
    ) {
    }
}

/**
 * 普通怪胜利结算。
 *
 * 遇怪时发一张结算令牌。经验和掉落、银两在 hxbag 这一把锁里的同一笔事务入账。
 * 令牌用过之后再结算，不再发经验和物品。某件掉落放不下就跳过这一件，经验照常留下。
 *
 * 每一回合另发一张出手令牌，挂在同一场战斗上。放技能只用掉这一回合，不动结算令牌。
 */
final class BattleService
{
    private const YU = 'fight';

    public function __construct(private readonly BagService $bao)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    /** 新的一场战斗。旧令牌作废。 */
    public function faLing(int $playerId): string
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return '';
        }
        $ling = bin2hex(random_bytes(16));
        $db = $this->bao->lianJie();
        $xie = $db->prepare(
            "INSERT INTO player_state_kv (player_id, domain, section_name, field_name, field_value, seq)
             VALUES (?, '" . self::YU . "', 'token', 'id', ?, 0)
             ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), seq = 0"
        );
        $xie->execute([$playerId, $ling]);
        $db->prepare(
            "INSERT INTO player_state_kv (player_id, domain, section_name, field_name, field_value, seq)
             VALUES (?, '" . self::YU . "', 'token', 'jie', '', 0)
             ON DUPLICATE KEY UPDATE field_value = ''"
        )->execute([$playerId]);

        return $ling;
    }

    /** 这张令牌已经入过账时，返回当时的结果；否则返回 null。 */
    public function yiJing(int $playerId, string $ling): ?string
    {
        $ling = $this->ling($ling);
        if ($ling === '' || !IdService::isValidPlayerId($playerId)) {
            return null;
        }
        $cha = $this->bao->lianJie()->prepare(
            "SELECT field_value, seq FROM player_state_kv
             WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'token' AND field_name = 'id'
             LIMIT 1"
        );
        $cha->execute([$playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang) || (int) $hang['seq'] !== 1 || !hash_equals((string) $hang['field_value'], $ling)) {
            return null;
        }
        $wen = $this->bao->lianJie()->prepare(
            "SELECT field_value FROM player_state_kv
             WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'token' AND field_name = 'jie'
             LIMIT 1"
        );
        $wen->execute([$playerId]);
        $cun = $wen->fetchColumn();

        return $cun === false ? '' : (string) $cun;
    }

    /**
     * 入账这一场。$npcIds 里每只怪各掷一次 monster_drop（含 npc_id=0 的通用行）。
     *
     * @param list<int> $npcIds
     */
    public function jieSuan(int $playerId, string $ling, string $jingYan, string $yinLiang, array $npcIds, string $qianZhui): BattleJieguo
    {
        $kong = new BattleJieguo(false, false, '这场战斗结算失败！<br/>', '', 0, 0, '0', 0);
        $ling = $this->ling($ling);
        if ($ling === '' || !IdService::isValidPlayerId($playerId)) {
            return $kong;
        }
        if (class_exists('QuestDb', false) || class_exists('QuestDb')) {
            \QuestDb::ensureShuWei();
        }
        if (class_exists('StreetMaterialDrop', false) || class_exists('StreetMaterialDrop')) {
            \StreetMaterialDrop::ensure();
        }
        if (!$this->bao->suoWan($playerId)) {
            return new BattleJieguo(false, false, '系统繁忙，请稍后再试！<br/>', '', 0, 0, '0', 0);
        }
        $youShang = $this->youLiangShang();
        try {
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $cha = $db->prepare(
                "SELECT field_value, seq FROM player_state_kv
                 WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'token' AND field_name = 'id'
                 LIMIT 1 FOR UPDATE"
            );
            $cha->execute([$playerId]);
            $hang = $cha->fetch();
            if (!is_array($hang) || !hash_equals((string) $hang['field_value'], $ling)) {
                $this->bao->tiJiaoWu();

                return new BattleJieguo(true, false, '这场战斗已经结算过了。<br/>', '', 0, 0, '0', 0);
            }
            if ((int) $hang['seq'] === 1) {
                $wen = $db->prepare(
                    "SELECT field_value FROM player_state_kv
                     WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'token' AND field_name = 'jie'
                     LIMIT 1"
                );
                $wen->execute([$playerId]);
                $cun = $wen->fetchColumn();
                $this->bao->tiJiaoWu();

                return new BattleJieguo(true, false, $cun === false ? '' : (string) $cun, '', 0, 0, '0', 0);
            }
            $jing = $this->bao->faJingYan($playerId, $jingYan);
            if (!$jing['ok']) {
                $this->bao->cheHuiWu();

                return new BattleJieguo(false, false, '经验发放失败！<br/>', '', 0, 0, '0', 0);
            }
            $jingHtml = $qianZhui;
            if ($this->shu($jingYan) !== '0') {
                $jingHtml .= '经验+' . $this->shu($jingYan) . '<br/>';
            }
            if ((int) $jing['up'] > 0) {
                $jingHtml .= '恭喜你！升级了（目前等级：' . (int) $jing['up'] . '级）<br/>';
            } elseif ((int) ($jing['level'] ?? 0) > 0 && class_exists('PlayerDb')) {
                $cap = (int) \PlayerDb::levelCap($playerId);
                if ($cap > 0 && (int) $jing['level'] >= $cap) {
                    $jingHtml .= '当前等级已达到目前未解封等级' . $cap . '级（无法获得经验）<br/>';
                }
            }
            $diaoHtml = '';
            $renWu = new \Hxxy\Module\Quest\QuestService($this->bao);
            foreach ($this->zhiDiao($db, $npcIds, $youShang) as $diao) {
                if (!$this->zhuangDeXia($playerId, $diao['qty'], (int) $diao['weight'])) {
                    $diaoHtml .= '背包负重不足，' . $this->yi($diao['name']) . 'x' . $diao['qty'] . '没能放下<br/>';
                    continue;
                }
                $fang = $this->bao->faDaoJu($playerId, $diao['id'], (string) $diao['qty'], 'drop');
                if ($fang === 'ok') {
                    $diaoHtml .= '得到' . $this->yi($diao['name']) . 'x' . $diao['qty'] . '<br/>';
                    $diaoHtml .= $renWu->diaoJinDu($playerId, [(int) $diao['id']]);
                    continue;
                }
                $diaoHtml .= ($fang === 'man' ? '背包已经堆满，' : '') . $this->yi($diao['name']) . 'x' . $diao['qty'] . '没能放下<br/>';
            }
            $yin = $this->shu($yinLiang);
            if ($yin !== '0' && !$this->bao->faYinLiang($playerId, $yin)) {
                $this->bao->cheHuiWu();

                return new BattleJieguo(false, false, '银两发放失败！<br/>', '', 0, 0, '0', 0);
            }
            $diaoHtml .= $renWu->jiShaNei($playerId, $npcIds);
            $cun = $jingHtml . "你赢了这场战斗<br/>" . $diaoHtml;
            $db->prepare(
                "UPDATE player_state_kv SET seq = 1 WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'token' AND field_name = 'id'"
            )->execute([$playerId]);
            $db->prepare(
                "INSERT INTO player_state_kv (player_id, domain, section_name, field_name, field_value, seq)
                 VALUES (?, '" . self::YU . "', 'token', 'jie', ?, 1)
                 ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), seq = 1"
            )->execute([$playerId, $cun]);
            $this->bao->tiJiaoWu();
            if ((int) $jing['level'] > 0) {
                try {
                    $this->bao->xieJingYan($playerId, (int) $jing['level'], (string) $jing['exp'], (int) $jing['bag']);
                } catch (Throwable $e) {
                    error_log('xieJingYan: ' . $e->getMessage());
                }
            }

            return new BattleJieguo(true, true, $jingHtml, $diaoHtml, (int) $jing['up'], (int) $jing['level'], (string) $jing['exp'], (int) $jing['bag']);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('jieSuan: ' . $e->getMessage());

            return $kong;
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /**
     * @param list<int> $npcIds
     * @return list<array{id:int,qty:int,name:string,weight:int}>
     */
    private function zhiDiao(PDO $db, array $npcIds, bool $youShang): array
    {
        $lie = [];
        $shu = $youShang
            ? 'SELECT m.item_id, m.qty, m.qty_max, m.chance_num, m.chance_den, d.name, d.weight
               FROM monster_drop m JOIN item_def d ON d.id = m.item_id
               WHERE m.npc_id IN (0, ?) AND d.enabled = 1'
            : 'SELECT m.item_id, m.qty, NULL AS qty_max, m.chance_num, m.chance_den, d.name, d.weight
               FROM monster_drop m JOIN item_def d ON d.id = m.item_id
               WHERE m.npc_id IN (0, ?) AND d.enabled = 1';
        $cha = $db->prepare($shu);
        foreach ($npcIds as $npcId) {
            $npcId = (int) $npcId;
            if ($npcId <= 0) {
                continue;
            }
            $cha->execute([$npcId]);
            foreach ($cha->fetchAll() as $hang) {
                if (!is_array($hang)) {
                    continue;
                }
                $mu = max(1, (int) $hang['chance_den']);
                if (mt_rand(1, $mu) > (int) $hang['chance_num']) {
                    continue;
                }
                $liang = max(1, (int) $hang['qty']);
                if ($hang['qty_max'] !== null && (int) $hang['qty_max'] > $liang) {
                    $liang = mt_rand($liang, (int) $hang['qty_max']);
                }
                $lie[] = [
                    'id' => (int) $hang['item_id'],
                    'qty' => $liang,
                    'name' => (string) $hang['name'],
                    'weight' => (int) $hang['weight'],
                ];
            }
        }

        return $lie;
    }

    /**
     * 这一回合的出手令牌。战斗已经结算时返回空串。
     * 战斗页每画一次快捷栏就换一张，所以没有冷却，但旧链接不能再放。
     */
    public function faHuiHe(int $playerId): string
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return '';
        }
        $db = $this->bao->lianJie();
        if (!$this->zhanWeiJie($db, $playerId)) {
            return '';
        }
        $ling = bin2hex(random_bytes(16));
        $db->prepare(
            "INSERT INTO player_state_kv (player_id, domain, section_name, field_name, field_value, seq)
             VALUES (?, '" . self::YU . "', 'round', 'id', ?, 0)
             ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), seq = 0"
        )->execute([$playerId, $ling]);

        return $ling;
    }

    /**
     * 调用方已拿 hxbag。
     * ke 这张还能用；jiu 这张已经出过手；wu 对不上，或这场战斗已经结算。
     */
    public function duHuiHe(int $playerId, string $ling): string
    {
        $ling = $this->ling($ling);
        if ($ling === '' || !IdService::isValidPlayerId($playerId)) {
            return 'wu';
        }
        $db = $this->bao->lianJie();
        if (!$this->zhanWeiJie($db, $playerId)) {
            return 'wu';
        }
        $cha = $db->prepare(
            "SELECT field_value, seq FROM player_state_kv
             WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'round' AND field_name = 'id'
             LIMIT 1"
        );
        $cha->execute([$playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang) || !hash_equals((string) $hang['field_value'], $ling)) {
            return 'wu';
        }

        return (int) $hang['seq'] === 0 ? 'ke' : 'jiu';
    }

    /**
     * 调用方已开事务、已拿 hxbag。只把这一回合标成用过，不动结算令牌。
     * xin 刚刚用掉；jiu 本来就用过；wu 不能用。
     */
    public function biaoJiHuiHe(int $playerId, string $ling): string
    {
        $ling = $this->ling($ling);
        if ($ling === '' || !IdService::isValidPlayerId($playerId)) {
            return 'wu';
        }
        $db = $this->bao->lianJie();
        if (!$this->zhanWeiJie($db, $playerId)) {
            return 'wu';
        }
        $xie = $db->prepare(
            "UPDATE player_state_kv SET seq = 1
             WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'round' AND field_name = 'id'
               AND field_value = ? AND seq = 0"
        );
        $xie->execute([$playerId, $ling]);
        if ($xie->rowCount() === 1) {
            return 'xin';
        }

        return $this->duHuiHe($playerId, $ling) === 'jiu' ? 'jiu' : 'wu';
    }

    private function zhanWeiJie(PDO $db, int $playerId): bool
    {
        $cha = $db->prepare(
            "SELECT seq FROM player_state_kv
             WHERE player_id = ? AND domain = '" . self::YU . "' AND section_name = 'token' AND field_name = 'id'
             LIMIT 1"
        );
        $cha->execute([$playerId]);
        $xu = $cha->fetchColumn();

        return $xu !== false && (int) $xu === 0;
    }

    private function youLiangShang(): bool
    {
        try {
            $kan = $this->bao->lianJie()->query("SHOW COLUMNS FROM monster_drop LIKE 'qty_max'");

            return $kan !== false && $kan->fetch() !== false;
        } catch (Throwable) {
            return false;
        }
    }

    private function zhuangDeXia(int $playerId, int $liang, int $zhong): bool
    {
        if ($zhong <= 0 || $liang <= 0) {
            return true;
        }
        $db = $this->bao->lianJie();
        $yong = $db->prepare(
            "SELECT CAST(COALESCE(SUM(CAST(p.qty AS DECIMAL(65,0)) * d.weight), 0) AS CHAR)
             FROM player_item p JOIN item_def d ON d.id = p.item_id
             WHERE p.player_id = ? AND p.location IN ('bag', 'listing')"
        );
        $yong->execute([$playerId]);
        $yiYong = (int) $yong->fetchColumn();
        $rong = 0;
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (class_exists('iniFile', false) && class_exists('DbIniStore', false) && \DbIniStore::fileExists($wenjian)) {
            $rong = (int) (new \iniFile($wenjian))->getItem('玩家信息', '背包容量');
        }
        if ($rong <= 0) {
            $cha = $db->prepare('SELECT bbrl FROM all_zt WHERE wjid = ? LIMIT 1');
            $cha->execute([$playerId]);
            $rong = (int) $cha->fetchColumn();
        }
        try {
            $kv = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
            $kv->execute([$playerId, 'ruyi_until']);
            $dao = $kv->fetchColumn();
            if (is_string($dao) && $dao !== '' && $dao >= date('Y-m-d H:i:s')) {
                $rong += 10000;
            }
        } catch (Throwable) {
        }
        $jia = $zhong * $liang;

        return $yiYong + $jia <= $rong;
    }

    private function ling(string $ling): string
    {
        $ling = strtolower(preg_replace('/[^a-f0-9]/i', '', $ling) ?? '');

        return strlen($ling) === 32 ? $ling : '';
    }

    private function shu(string $v): string
    {
        $s = ltrim(preg_replace('/\D/', '', $v) ?? '', '0');

        return $s === '' ? '0' : $s;
    }

    private function yi(string $ming): string
    {
        return htmlspecialchars($ming, ENT_QUOTES, 'UTF-8');
    }
}

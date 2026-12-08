<?php

declare(strict_types=1);

namespace Hxxy\Module\Quest;

use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use PDO;
use Throwable;

/**
 * 一次接任务或交任务的结果。
 * shouCi 为真才是这次真正入账。ma=man 表示背包放不下，任务状态没改。
 */
final readonly class QuestJieguo
{
    public function __construct(
        public bool $ok,
        public bool $shouCi,
        public string $ma,
        public string $html,
    ) {
    }

    /** 任务列表上那句交任务结果。 */
    public function yeMian(string $ming): string
    {
        if ($this->ma === 'man' || $this->ma === 'mang' || $this->ma === 'kou') {
            return $this->html;
        }
        if (!$this->ok) {
            return '任务尚未完成！<br/>';
        }
        if (!$this->shouCi) {
            return '这个任务已经交过了。<br/>' . $this->html;
        }

        return '完成任务【' . self::yi($ming) . '】<br/>' . $this->html;
    }

    public static function yi(string $ming): string
    {
        return htmlspecialchars($ming, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * 普通任务的接取、杀怪进度、对话和交任务。
 *
 * 交任务在 hxbag 这一把锁里的同一笔事务：扣物品、发经验、发银两、发奖励。
 * 任一步失败就整笔回滚，任务仍是进行中。杀怪只加进度，加在战斗那一笔事务里。
 */
final class QuestService
{
    private const YU = 'quest';
    private const YUCUN_QUESTS = [9, 1001, 1002, 1003, 1004, 1005, 1006, 1007, 1101, 1102, 1103];
    private const YUCUN_CARRY = 9410; // 9→10 需要 11200；给路上的战斗经验留出余量。

    public function __construct(private readonly BagService $bao)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    /**
     * 接任务。$faJiang 为真时，接取奖励和这次接取放在同一笔事务里。
     * 放不下就整笔取消，任务不会变成已接。
     */
    public function jie(int $playerId, int $questId, bool $faJiang): QuestJieguo
    {
        $kong = new QuestJieguo(false, false, 'wu', '现在还不能接这个任务。<br/>');
        if (!IdService::isValidPlayerId($playerId) || $questId <= 0) {
            return $kong;
        }
        if (!$this->bao->suoWan($playerId)) {
            return new QuestJieguo(false, false, 'mang', '系统繁忙，请稍后再试！<br/>');
        }
        try {
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $q = $this->dingYi($db, $questId);
            if ($q === null || !$this->keJie($db, $playerId, $q)) {
                $this->bao->tiJiaoWu();
                if ($q !== null && ($q['kind'] ?? '') === '阵营' && $this->zhenYing($db, $playerId) === '') {
                    return new QuestJieguo(false, false, 'zhen', '你还没有加入阵营！<br/>');
                }

                return $kong;
            }
            $hang = $this->suoRen($db, $playerId, $questId);
            if (is_array($hang) && (string) $hang['state'] === 'active') {
                $this->bao->tiJiaoWu();

                return new QuestJieguo(true, false, '', '');
            }
            if (is_array($hang)) {
                $db->prepare(
                    "UPDATE player_quest SET state='active', progress=0, progress_json=NULL, accepted_at=NOW(), done_at=NULL
                     WHERE player_id=? AND quest_id=?"
                )->execute([$playerId, $questId]);
            } else {
                $db->prepare(
                    "INSERT INTO player_quest (player_id, quest_id, state, progress, done_at) VALUES (?, ?, 'active', 0, NULL)"
                )->execute([$playerId, $questId]);
            }
            $html = '';
            if ($faJiang) {
                $fa = $this->faJie($playerId, $q);
                if ($fa === null) {
                    $this->bao->cheHuiWu();

                    return new QuestJieguo(false, false, 'man', '背包已经放不下接任务的奖励，请清理背包后再来接。任务还没接上。<br/>');
                }
                $html = $fa;
                if ($this->youJieJiang($q)) {
                    $this->biaoJie($db, $playerId, $questId, '1');
                }
            } elseif ($this->youJieJiang($q)) {
                $this->biaoJie($db, $playerId, $questId, '0');
            }
            $this->bao->tiJiaoWu();
            $this->xieDeng();
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('jie: ' . $e->getMessage());

            return new QuestJieguo(false, false, 'wu', '现在还不能接这个任务。<br/>');
        } finally {
            $this->bao->jieWan($playerId);
        }
        if ($faJiang && is_array($q) && ($q['goal_type'] ?? '') === 'none') {
            $jiao = $this->jiao($playerId, $questId, 0);
            $html .= $jiao->html;
            if ($jiao->ma === 'man' || $jiao->ma === 'kou') {
                return new QuestJieguo(false, true, $jiao->ma, $html);
            }
        }

        return new QuestJieguo(true, true, '', $html);
    }

    /**
     * 交任务。扣物品和发奖励在同一笔事务里。放不下或扣不掉就回滚，状态仍是进行中。
     */
    public function jiao(int $playerId, int $questId, int $shen = 0): QuestJieguo
    {
        $jie = $this->jiaoNei($playerId, $questId);
        if (!$jie->shouCi || $shen >= 8) {
            return $jie;
        }
        $xia = $this->jieXia($playerId, $questId, $shen);

        return $xia === '' ? $jie : new QuestJieguo(true, true, '', $jie->html . $xia);
    }

    /**
     * 战斗事务里调用。只给已经打开的事务加杀怪进度，不发奖励，也不再拿锁。
     *
     * @param list<int> $npcIds
     */
    public function jiShaNei(int $playerId, array $npcIds): string
    {
        $npcIds = array_values(array_filter(array_map(static fn ($id): int => (int) $id, $npcIds), static fn (int $id): bool => $id > 0));
        if (!IdService::isValidPlayerId($playerId) || $npcIds === []) {
            return '';
        }
        $db = $this->bao->lianJie();
        $deng = $this->dengJi($db, $playerId);
        $wen = '';
        foreach ($npcIds as $npcId) {
            foreach ($this->keSha($db, $playerId, $deng, $npcId) as $q) {
                $this->jieYiHang($db, $playerId, $q);
                $jia = $this->jiaSha($db, $playerId, $q, $npcId);
                if ($jia === null) {
                    continue;
                }
                $wen .= '任务:' . QuestJieguo::yi((string) $jia['ming']) . '(' . $jia['jin'] . '/' . $jia['xu'] . ')<br/>';
            }
        }

        return $wen;
    }

    /**
     * 物品掉进背包后补一行进度。参考服：得到鼠尾x1 下面写 任务:鼠尾(1/5)。
     *
     * @param list<int> $dropIds
     */
    public function diaoJinDu(int $playerId, array $dropIds): string
    {
        $drop = [];
        foreach ($dropIds as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $drop[$id] = true;
            }
        }
        if ($drop === [] || !IdService::isValidPlayerId($playerId)) {
            return '';
        }
        $db = $this->bao->lianJie();
        $cha = $db->prepare(
            "SELECT q.* FROM player_quest p JOIN quest_def q ON q.id = p.quest_id
             WHERE p.player_id = ? AND p.state = 'active' AND q.goal_type = 'item'"
        );
        $cha->execute([$playerId]);
        $wen = '';
        $yiXian = [];
        foreach ($cha->fetchAll() as $q) {
            if (!is_array($q)) {
                continue;
            }
            foreach ($this->jiShu($playerId, $q) as $c) {
                $zhong = false;
                foreach ($this->tongKuan($db, (int) $c['id']) as $tid) {
                    if (isset($drop[$tid])) {
                        $zhong = true;
                        break;
                    }
                }
                if (!$zhong) {
                    continue;
                }
                $key = (int) ($q['id'] ?? 0) . ':' . (int) $c['id'];
                if (isset($yiXian[$key])) {
                    continue;
                }
                $yiXian[$key] = true;
                $ming = (string) $c['ming'];
                if ($ming === '动物碎齿') {
                    $ming = '鼠尾';
                }
                $wen .= '任务:' . QuestJieguo::yi($ming) . '(' . (int) $c['wan'] . '/' . (int) $c['qty'] . ')<br/>';
            }
        }

        return $wen;
    }

    /** 胜利页在战斗提交之后调用。需要回 NPC 交付的任务只记进度。 */
    public function jiaoSha(int $playerId): string
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return '';
        }
        $db = $this->bao->lianJie();
        $cha = $db->prepare(
            "SELECT q.* FROM player_quest p JOIN quest_def q ON q.id = p.quest_id
             WHERE p.player_id = ? AND p.state = 'active' AND q.goal_type = 'kill' AND q.kind <> '转职'"
        );
        $cha->execute([$playerId]);
        $wen = '';
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang) || YucunCrab::isTide($hang) || YucunCrab::isBoss($hang)
                || (int) ($hang['id'] ?? 0) === 9 || (string) ($hang['name'] ?? '') === '教训海贼') {
                continue;
            }
            // 每日、赏金要回 NPC 交。胜利页只记进度，不能在这里交掉，否则任务栏空了、奖励也没发。
            $lei = (string) ($hang['kind'] ?? '');
            if ($lei === '每日' || $lei === '赏金') {
                continue;
            }
            $jie = $this->jiao($playerId, (int) $hang['id']);
            if ($jie->shouCi || $jie->ma === 'man' || $jie->ma === 'kou') {
                $wen .= $jie->html;
            }
        }

        return $wen;
    }

    /** 跟任务目标说话：进度记满。奖励仍要交任务才发。 */
    public function biao(int $playerId, int $npcId): void
    {
        if (!IdService::isValidPlayerId($playerId) || $npcId <= 0 || !$this->bao->suoWan($playerId)) {
            return;
        }
        try {
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $cha = $db->prepare(
                "SELECT p.quest_id, q.goal_qty FROM player_quest p JOIN quest_def q ON q.id = p.quest_id
                 WHERE p.player_id = ? AND p.state = 'active' AND q.goal_type = 'talk'
                 AND (q.goal_ref = ? OR ((q.goal_ref IS NULL OR q.goal_ref = '' OR q.goal_ref = '0') AND q.giver_npc = ?))
                 FOR UPDATE"
            );
            $cha->execute([$playerId, (string) $npcId, $npcId]);
            $xie = $db->prepare('UPDATE player_quest SET progress = ? WHERE player_id = ? AND quest_id = ? AND state = \'active\'');
            foreach ($cha->fetchAll() as $hang) {
                if (!is_array($hang)) {
                    continue;
                }
                $xu = max(1, (int) $hang['goal_qty']);
                $xie->execute([$xu, $playerId, (int) $hang['quest_id']]);
            }
            $this->bao->tiJiaoWu();
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('biao: ' . $e->getMessage());
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /**
     * 对话最后一页的物品。同一任务只发一次。
     */
    public function shuo(int $playerId, int $questId): QuestJieguo
    {
        $kong = new QuestJieguo(false, false, 'wei', '');
        if (!IdService::isValidPlayerId($playerId) || $questId <= 0) {
            return $kong;
        }
        if (!$this->bao->suoWan($playerId)) {
            return new QuestJieguo(false, false, 'mang', '系统繁忙，请稍后再试！<br/>');
        }
        try {
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $q = $this->dingYi($db, $questId);
            $hang = $this->suoRen($db, $playerId, $questId);
            if ($q === null || !is_array($hang) || (string) $hang['state'] !== 'active') {
                $this->bao->tiJiaoWu();

                return $kong;
            }
            $xu = max(1, (int) $q['goal_qty']);
            if ((int) $hang['progress'] >= $xu) {
                $this->bao->tiJiaoWu();

                return new QuestJieguo(true, false, 'jiao', $this->duWen($db, $playerId, 'shuo' . $questId));
            }
            $fa = $this->faQing($playerId, (string) ($q['talk_items'] ?? ''), 'quest:' . $questId);
            if ($fa === null) {
                $this->bao->cheHuiWu();

                return new QuestJieguo(false, false, 'man', '背包已经放不下，请清理背包后再来对话。<br/>');
            }
            $db->prepare('UPDATE player_quest SET progress = ? WHERE player_id = ? AND quest_id = ?')->execute([$xu, $playerId, $questId]);
            $this->cunWen($db, $playerId, 'shuo' . $questId, $fa);
            $this->bao->tiJiaoWu();

            return new QuestJieguo(true, true, '', $fa);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('shuo: ' . $e->getMessage());

            return $kong;
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /** 发布 NPC 处补发「接上了但还没发」的接取奖励。放不下就保持待发。 */
    public function buFa(int $playerId, int $npcId): string
    {
        if (!IdService::isValidPlayerId($playerId) || $npcId <= 0) {
            return '';
        }
        $db = $this->bao->lianJie();
        $cha = $db->prepare(
            "SELECT q.* FROM player_quest p JOIN quest_def q ON q.id = p.quest_id
             WHERE p.player_id = ? AND p.state = 'active' AND q.giver_npc = ?"
        );
        $cha->execute([$playerId, $npcId]);
        $wen = '';
        foreach ($cha->fetchAll() as $q) {
            if (!is_array($q) || !$this->youJieJiang($q)) {
                continue;
            }
            $jie = $this->buFaYi($playerId, $q);
            $wen .= $jie;
        }

        return $wen;
    }

    /** @param array<string,mixed> $q */
    private function buFaYi(int $playerId, array $q): string
    {
        $qid = (int) $q['id'];
        if (!$this->bao->suoWan($playerId)) {
            return '';
        }
        try {
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $biao = $this->duBiao($db, $playerId, $qid);
            if ($biao === '1') {
                $this->bao->tiJiaoWu();

                return '';
            }
            if ($biao !== '0' && $this->yiJingFa($db, $playerId, $q)) {
                $this->biaoJie($db, $playerId, $qid, '1');
                $this->bao->tiJiaoWu();

                return '';
            }
            $fa = $this->faJie($playerId, $q);
            if ($fa === null) {
                $this->bao->cheHuiWu();

                return '背包已经放不下接任务的奖励，请清理背包后再来。<br/>';
            }
            $this->biaoJie($db, $playerId, $qid, '1');
            $this->bao->tiJiaoWu();
            $this->xieDeng();

            return $fa;
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('buFa: ' . $e->getMessage());

            return '';
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    private function jiaoNei(int $playerId, int $questId): QuestJieguo
    {
        $wei = new QuestJieguo(false, false, 'wei', '任务尚未完成！<br/>');
        if (!IdService::isValidPlayerId($playerId) || $questId <= 0) {
            return $wei;
        }
        if (!$this->bao->suoWan($playerId)) {
            return new QuestJieguo(false, false, 'mang', '系统繁忙，请稍后再试！<br/>');
        }
        try {
            $this->bao->kaiShiWu();
            $db = $this->bao->lianJie();
            $q = $this->dingYi($db, $questId);
            $hang = $this->suoRen($db, $playerId, $questId);
            if ($q === null || !is_array($hang)) {
                $this->bao->tiJiaoWu();

                return $wei;
            }
            if ((string) $hang['state'] !== 'active') {
                $cun = $this->duWen($db, $playerId, (string) $questId);
                $this->bao->tiJiaoWu();

                return new QuestJieguo(true, false, 'jiao', $cun);
            }
            if (!$this->gou($db, $playerId, $q, $hang)) {
                $this->bao->tiJiaoWu();

                return $wei;
            }
            if ((int) ($q['done_level'] ?? 0) > 0 && $this->dengJi($db, $playerId) < (int) $q['done_level']) {
                $this->bao->tiJiaoWu();

                return $wei;
            }
            $html = '';
            if ($this->duBiao($db, $playerId, $questId) === '0') {
                $bu = $this->faJie($playerId, $q);
                if ($bu === null) {
                    $this->bao->cheHuiWu();

                    return new QuestJieguo(false, false, 'man', '背包已经放不下，请清理背包后再来交这个任务。任务还在。<br/>');
                }
                $html .= $bu;
                $this->biaoJie($db, $playerId, $questId, '1');
            }
            if ((string) ($q['goal_type'] ?? '') === 'item') {
                $kou = $this->kouMu($playerId, $q, $questId);
                if ($kou === null) {
                    $this->bao->cheHuiWu();

                    return new QuestJieguo(false, false, 'kou', '要交的物品不够，这个任务还在。<br/>');
                }
                $html .= $kou;
            }
            $jiang = $this->faJiangLi($playerId, $q);
            if ($jiang === null) {
                $this->bao->cheHuiWu();

                return new QuestJieguo(false, false, 'man', '背包已经放不下奖励，请清理背包后再来交这个任务。任务还在。<br/>');
            }
            $html .= $jiang;
            if ((string) ($q['kind'] ?? '') === '阵营') {
                $this->jiaGong($db, $playerId, 10);
                $html .= '阵营贡献+10<br/>';
            }
            if ((string) ($q['kind'] ?? '') === '赏金') {
                $html .= '【活跃度】+5<br/>';
            }
            $db->prepare("UPDATE player_quest SET state='done', done_at=NOW() WHERE player_id=? AND quest_id=?")->execute([$playerId, $questId]);
            $this->cunWen($db, $playerId, (string) $questId, $html);
            $this->bao->tiJiaoWu();
            $this->xieDeng();
            try {
                $this->wanHou($playerId, $q);
            } catch (Throwable $e) {
                error_log('wanHou: ' . $e->getMessage());
            }

            return new QuestJieguo(true, true, '', $html);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('jiao: ' . $e->getMessage());

            return new QuestJieguo(false, false, 'wu', '这场任务结算失败，请再交一次。<br/>');
        } finally {
            $this->bao->jieWan($playerId);
        }
    }

    /** @param array<string,mixed> $q */
    private function wanHou(int $playerId, array $q): void
    {
        if ((int) ($q['id'] ?? 0) === 1103) {
            \QuestCargoChest::clear($playerId);
        }
        $this->jiHuo($playerId, $q);
    }

    /** goal_ref 里带冒号的，是多个目标拼在一起的每日或赏金。 */
    public function shiDuo(array $q): bool
    {
        return str_contains((string) ($q['goal_ref'] ?? ''), ':');
    }

    /** @param array<string,mixed> $q */
    public function xuYao(array $q): int
    {
        $n = 0;
        foreach ($this->muBiao($q) as $g) {
            $n += $g['qty'];
        }

        return $n;
    }

    /** @param array<string,mixed> $q */
    public function jinDuHe(int $playerId, array $q): int
    {
        $n = 0;
        foreach ($this->jiShu($playerId, $q) as $c) {
            $n += $c['wan'];
        }

        return $n;
    }

    /** @param array<string,mixed> $q */
    public function quanBu(int $playerId, array $q): bool
    {
        $mu = $this->muBiao($q);
        if ($mu === []) {
            return false;
        }
        foreach ($this->jiShu($playerId, $q) as $c) {
            if ($c['wan'] < $c['qty']) {
                return false;
            }
        }

        return true;
    }

    /** @param array<string,mixed> $q */
    public function duoWen(int $playerId, array $q): string
    {
        $wen = '';
        foreach ($this->jiShu($playerId, $q) as $c) {
            $wen .= $c['ming'] . 'x' . $c['qty'] . ',已完成x' . $c['wan'] . ';';
        }

        return $wen;
    }

    public function jiSha(int $playerId, int $monsterId): void
    {
        $db = $this->bao->lianJie();
        $ming = $this->guaiMing($db, $monsterId);
        $cha = $db->prepare(
            "SELECT q.*, p.progress_json FROM player_quest p JOIN quest_def q ON q.id = p.quest_id
             WHERE p.player_id = ? AND p.state = 'active'"
        );
        $cha->execute([$playerId]);
        foreach ($cha->fetchAll() as $q) {
            if (!is_array($q) || (string) ($q['goal_type'] ?? '') !== 'kill' || !$this->shiDuo($q)) {
                continue;
            }
            $js = json_decode((string) ($q['progress_json'] ?? ''), true);
            if (!is_array($js)) {
                $js = [];
            }
            $gai = false;
            foreach ($this->muBiao($q) as $g) {
                $zhong = $g['id'] === $monsterId;
                if (!$zhong && $ming !== '' && $ming !== '怪物' && $g['ming'] === $ming) {
                    $zhong = true;
                }
                if (!$zhong && $g['ming'] === '' && $this->muMing($db, $q, $g['id']) === $ming && $ming !== '怪物') {
                    $zhong = true;
                }
                if (!$zhong) {
                    continue;
                }
                $k = (string) $g['id'];
                $you = (int) ($js[$k] ?? 0);
                if ($you < $g['qty']) {
                    $js[$k] = $you + 1;
                    $gai = true;
                }
            }
            if ($gai) {
                $this->cunJin($db, $playerId, (int) $q['id'], $js);
            }
        }
    }

    /** @param array<string,mixed> $q */
    public function jiHuo(int $playerId, array $q): void
    {
        $lei = (string) ($q['kind'] ?? '');
        if ($lei === '每日') {
            $this->jiaLai($playerId, 'daily', 5);
        }
        if ($lei === '赏金') {
            $this->jiaDian($playerId, 5);
        }
        if ((string) ($q['tag'] ?? '') === '洞天') {
            $this->jiaLai($playerId, 'dongtian', 10);
        }
    }

    /**
     * @param array<string,mixed> $q
     * @return list<array{id:int,qty:int,ming:string,wan:int}>
     */
    private function jiShu(int $playerId, array $q): array
    {
        $db = $this->bao->lianJie();
        $js = $this->duJin($db, $playerId, (int) ($q['id'] ?? 0));
        $lie = [];
        foreach ($this->muBiao($q) as $g) {
            if ((string) ($q['goal_type'] ?? '') === 'item') {
                $wan = 0;
                foreach ($this->tongKuan($db, $g['id']) as $tid) {
                    $wan += (int) $this->baoShuQuan($db, $playerId, $tid);
                }
            } else {
                $wan = (int) ($js[(string) $g['id']] ?? 0);
                if (isset($js[$g['id']])) {
                    $wan = max($wan, (int) $js[$g['id']]);
                }
            }
            if ($wan > $g['qty']) {
                $wan = $g['qty'];
            }
            $ming = $g['ming'] !== '' ? $g['ming'] : $this->muMing($db, $q, $g['id']);
            $lie[] = ['id' => $g['id'], 'qty' => $g['qty'], 'ming' => $ming, 'wan' => $wan];
        }

        return $lie;
    }

    /** @return array<string|int,mixed> */
    private function duJin(PDO $db, int $playerId, int $questId): array
    {
        if ($questId <= 0) {
            return [];
        }
        $cha = $db->prepare('SELECT progress_json FROM player_quest WHERE player_id = ? AND quest_id = ? LIMIT 1');
        $cha->execute([$playerId, $questId]);
        $raw = $cha->fetchColumn();
        if (!is_string($raw) || $raw === '') {
            return [];
        }
        $j = json_decode($raw, true);

        return is_array($j) ? $j : [];
    }

    /** @param array<string|int,mixed> $js */
    private function cunJin(PDO $db, int $playerId, int $questId, array $js): void
    {
        $he = 0;
        foreach ($js as $v) {
            $he += (int) $v;
        }
        $db->prepare('UPDATE player_quest SET progress = ?, progress_json = ? WHERE player_id = ? AND quest_id = ?')
            ->execute([$he, json_encode($js), $playerId, $questId]);
    }

    /** @param array<string,mixed> $q */
    private function muMing(PDO $db, array $q, int $id): string
    {
        $lei = (string) ($q['goal_type'] ?? '');
        if ($lei === 'item') {
            return $this->wuMing($id);
        }
        if ($lei === 'kill') {
            $ming = $this->guaiMing($db, $id);
            if ($ming !== '怪物') {
                return $ming;
            }
            $cha = $db->prepare('SELECT name FROM npc_def WHERE legacy_id = ? LIMIT 1');
            $cha->execute([$id]);
            $v = $cha->fetchColumn();
            if (is_string($v) && $v !== '') {
                return $v;
            }

            return '怪物';
        }

        return '目标';
    }

    private function baoShuQuan(PDO $db, int $playerId, int $itemId): string
    {
        $cha = $db->prepare(
            "SELECT CAST(COALESCE(SUM(qty),0) AS CHAR) FROM player_item WHERE player_id = ? AND location = 'bag' AND item_id = ?"
        );
        $cha->execute([$playerId, $itemId]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '0' : (string) $v;
    }

    private function jiaLai(int $playerId, string $jian, int $dian): void
    {
        $this->queBaoRi($playerId);
        $you = $this->kv($playerId, 'fuli_src');
        $lie = $you === '' ? [] : explode(',', $you);
        if (in_array($jian, $lie, true)) {
            return;
        }
        $lie[] = $jian;
        $this->kvXie($playerId, 'fuli_src', implode(',', $lie));
        $this->kvXie($playerId, 'fuli_pts', (string) ((int) $this->kv($playerId, 'fuli_pts') + $dian));
    }

    private function jiaDian(int $playerId, int $dian): void
    {
        if ($dian <= 0) {
            return;
        }
        $this->queBaoRi($playerId);
        $this->kvXie($playerId, 'fuli_pts', (string) ((int) $this->kv($playerId, 'fuli_pts') + $dian));
    }

    private function queBaoRi(int $playerId): void
    {
        if ($this->kv($playerId, 'fuli_day') === date('Y-m-d')) {
            return;
        }
        $this->kvXie($playerId, 'fuli_day', date('Y-m-d'));
        $this->kvXie($playerId, 'fuli_pts', '0');
        $this->kvXie($playerId, 'fuli_src', '');
        $this->kvXie($playerId, 'fuli_claimed', '');
    }

    private function kv(int $playerId, string $jian): string
    {
        $cha = $this->bao->lianJie()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
        $cha->execute([$playerId, $jian]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    private function kvXie(int $playerId, string $jian, string $zhi): void
    {
        $this->bao->lianJie()->prepare(
            'INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)'
        )->execute([$playerId, $jian, $zhi]);
    }

    private function jieXia(int $playerId, int $questId, int $shen): string
    {
        $q = $this->dingYi($this->bao->lianJie(), $questId);
        if ($q === null) {
            return '';
        }
        $xia = (int) ($q['next_id'] ?? 0);
        if ($xia <= 0) {
            return '';
        }
        $n = $this->dingYi($this->bao->lianJie(), $xia);
        if ($n === null) {
            return '';
        }
        $lei = (string) ($n['kind'] ?? '');
        if ($lei !== '主线' && $lei !== '关键') {
            return '';
        }
        // 大螃蟹留给发布 NPC 的接取页，上一环只结算自己的奖励。
        if (YucunCrab::isBoss($n)) {
            return '';
        }
        $jie = $this->jie($playerId, $xia, false);
        if (!$jie->shouCi) {
            return '';
        }
        if ((string) ($n['goal_type'] ?? '') !== 'none') {
            return '';
        }
        $jiao = $this->jiao($playerId, $xia, $shen + 1);

        return $jiao->html;
    }

    /** @param array<string,mixed> $q */
    private function jieYiHang(PDO $db, int $playerId, array $q): void
    {
        $qid = (int) $q['id'];
        $hang = $this->suoRen($db, $playerId, $qid);
        if (is_array($hang) && (string) $hang['state'] === 'active') {
            return;
        }
        if (is_array($hang) && (string) $hang['state'] === 'done' && (string) ($q['kind'] ?? '') === '每日') {
            $db->prepare(
                "UPDATE player_quest SET state='active', progress=0, progress_json=NULL, accepted_at=NOW(), done_at=NULL
                 WHERE player_id=? AND quest_id=?"
            )->execute([$playerId, $qid]);

            return;
        }
        if (is_array($hang)) {
            return;
        }
        $db->prepare(
            "INSERT INTO player_quest (player_id, quest_id, state, progress, done_at) VALUES (?, ?, 'active', 0, NULL)"
        )->execute([$playerId, $qid]);
        if ($this->youJieJiang($q)) {
            $this->biaoJie($db, $playerId, $qid, '0');
        }
    }

    /**
     * @param array<string,mixed> $q
     * @return array{ming:string,jin:int,xu:int}|null
     */
    private function jiaSha(PDO $db, int $playerId, array $q, int $npcId): ?array
    {
        $qid = (int) $q['id'];
        $hang = $this->suoRen($db, $playerId, $qid);
        if (!is_array($hang) || (string) $hang['state'] !== 'active') {
            return null;
        }
        $ref = (string) ($q['goal_ref'] ?? '');
        if (str_contains($ref, ':')) {
            $js = json_decode((string) ($hang['progress_json'] ?? ''), true);
            if (!is_array($js)) {
                $js = [];
            }
            $gai = false;
            $ming = '怪物';
            $jin = 0;
            $xu = 0;
            foreach ($this->muBiao($q) as $mu) {
                $dui = $mu['id'] === $npcId;
                if (!$dui && $mu['ming'] !== '' && $mu['ming'] === $this->guaiMing($db, $npcId)) {
                    $dui = true;
                }
                if (!$dui) {
                    continue;
                }
                $k = (string) $mu['id'];
                $you = (int) ($js[$k] ?? 0);
                if ($you < $mu['qty']) {
                    $js[$k] = $you + 1;
                    $gai = true;
                }
                $ming = $mu['ming'] !== '' ? $mu['ming'] : $this->guaiMing($db, $mu['id']);
                $jin = (int) $js[$k];
                $xu = $mu['qty'];
            }
            if (!$gai) {
                return null;
            }
            $he = 0;
            foreach ($js as $v) {
                $he += (int) $v;
            }
            $db->prepare('UPDATE player_quest SET progress=?, progress_json=? WHERE player_id=? AND quest_id=?')->execute([$he, json_encode($js, JSON_UNESCAPED_UNICODE), $playerId, $qid]);

            return ['ming' => $ming, 'jin' => $jin, 'xu' => $xu];
        }
        if (!in_array($npcId, $this->guaiHao($ref), true)) {
            return null;
        }
        $xu = max(1, (int) ($q['goal_qty'] ?? 1));
        $jin = min($xu, (int) $hang['progress'] + 1);
        if ($jin === (int) $hang['progress']) {
            return null;
        }
        $db->prepare('UPDATE player_quest SET progress=? WHERE player_id=? AND quest_id=?')->execute([$jin, $playerId, $qid]);
        $hao = $this->guaiHao($ref);

        return ['ming' => $this->guaiMing($db, $hao[0] ?? $npcId), 'jin' => $jin, 'xu' => $xu];
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function keSha(PDO $db, int $playerId, int $deng, int $npcId): array
    {
        $sql = "SELECT q.*, p.state AS player_state FROM quest_def q LEFT JOIN player_quest p ON p.quest_id=q.id AND p.player_id=?
                WHERE q.goal_type='kill' AND q.min_level<=?
                AND (p.quest_id IS NULL OR (q.kind='每日' AND p.state='done' AND DATE(p.done_at)<CURDATE()) OR p.state='active')
                AND NOT EXISTS (SELECT 1 FROM quest_def pre LEFT JOIN player_quest pp ON pp.quest_id=pre.id AND pp.player_id=? WHERE pre.next_id=q.id AND (pp.state IS NULL OR pp.state<>'done')
                                AND NOT (pre.kind IN ('主线','关键') AND pre.in_menu=0 AND pre.id<>1001
                                         AND NOT EXISTS (SELECT 1 FROM quest_def pre3 WHERE pre3.next_id=pre.id)))
                AND NOT (q.kind IN ('主线','关键') AND q.in_menu=0 AND q.id<>1001
                         AND NOT EXISTS (SELECT 1 FROM quest_def pre2 WHERE pre2.next_id=q.id))";
        $cha = $db->prepare($sql);
        $cha->execute([$playerId, $deng, $playerId]);
        $lie = [];
        $locked = StreetQuest::lockedAt($deng);
        foreach ($cha->fetchAll() as $q) {
            if (!is_array($q)) {
                continue;
            }
            if ((string) ($q['kind'] ?? '') === '阵营' && $this->zhenYing($db, $playerId) === '') {
                continue;
            }
            if (($q['player_state'] ?? '') !== 'active') {
                $qid = (int) $q['id'];
                if ($qid === StreetQuest::BOSS_CHALLENGE || YucunCrab::isBoss($q) || in_array($qid, $locked, true)) {
                    continue;
                }
            }
            if ($this->duiGuai($db, $q, $npcId)) {
                $lie[] = $q;
            }
        }

        return $lie;
    }

    /** @param array<string,mixed> $q */
    private function duiGuai(PDO $db, array $q, int $npcId): bool
    {
        $ref = (string) ($q['goal_ref'] ?? '');
        if (str_contains($ref, ':')) {
            foreach ($this->muBiao($q) as $mu) {
                if ($mu['id'] === $npcId) {
                    return true;
                }
                if ($mu['ming'] !== '' && $mu['ming'] === $this->guaiMing($db, $npcId)) {
                    return true;
                }
            }

            return false;
        }

        return in_array($npcId, $this->guaiHao($ref), true);
    }

    /** @param array<string,mixed> $q @param array<string,mixed> $hang */
    private function gou(PDO $db, int $playerId, array $q, array $hang): bool
    {
        $lei = (string) ($q['goal_type'] ?? '');
        if ($lei === 'none') {
            return (int) ($q['goal_qty'] ?? 0) >= 0;
        }
        if ($lei === 'skill') {
            $cha = $db->prepare('SELECT 1 FROM xy_player_jnn WHERE wjid=? AND jnid=? LIMIT 1');
            $cha->execute([$playerId, (int) ($q['goal_ref'] ?? 0)]);

            return (bool) $cha->fetchColumn();
        }
        if ($lei === 'item') {
            $mu = $this->muBiao($q);
            if ($mu === []) {
                $id = (int) ($q['goal_ref'] ?? 0);
                $he = 0;
                foreach ($this->tongKuan($db, $id) as $tid) {
                    $he += (int) $this->baoShu($db, $playerId, $tid);
                }

                return $id > 0 && BagService::gou((string) $he, (string) max(1, (int) ($q['goal_qty'] ?? 1)));
            }
            foreach ($mu as $g) {
                $he = 0;
                foreach ($this->tongKuan($db, $g['id']) as $tid) {
                    $he += (int) $this->baoShu($db, $playerId, $tid);
                }
                if (!BagService::gou((string) $he, (string) $g['qty'])) {
                    return false;
                }
            }

            return true;
        }
        if ($lei === 'kill' && str_contains((string) ($q['goal_ref'] ?? ''), ':')) {
            $js = json_decode((string) ($hang['progress_json'] ?? ''), true);
            if (!is_array($js)) {
                return false;
            }
            $mu = $this->muBiao($q);
            if ($mu === []) {
                return false;
            }
            foreach ($mu as $g) {
                if ((int) ($js[(string) $g['id']] ?? 0) < $g['qty']) {
                    return false;
                }
            }

            return true;
        }
        $xu = $lei === 'talk' || $lei === 'kill' ? max(1, (int) ($q['goal_qty'] ?? 1)) : max(0, (int) ($q['goal_qty'] ?? 0));

        return (int) ($hang['progress'] ?? 0) >= $xu;
    }

    /** @param array<string,mixed> $q */
    private function kouMu(int $playerId, array $q, int $questId): ?string
    {
        $mu = $this->muBiao($q);
        if ($mu === []) {
            $id = (int) ($q['goal_ref'] ?? 0);
            $n = max(1, (int) ($q['goal_qty'] ?? 1));
            $mu = [['id' => $id, 'qty' => $n, 'ming' => '']];
        }
        $wen = '';
        $db = $this->bao->lianJie();
        foreach ($mu as $g) {
            if ($g['id'] <= 0 || !$this->kouTong($playerId, $this->tongKuan($db, $g['id']), (int) $g['qty'], 'quest:' . $questId)) {
                return null;
            }
            $ming = $g['ming'] !== '' ? $g['ming'] : $this->wuMing($g['id']);
            $wen .= '失去' . QuestJieguo::yi($ming) . 'x' . $g['qty'] . '<br/>';
        }

        return $wen;
    }

    /** @param array<string,mixed> $q */
    private function faJiangLi(int $playerId, array $q): ?string
    {
        $wen = '';
        $jing = $this->faRenWuJingYan($playerId, $q, false);
        if ($jing === null) {
            return null;
        }
        $wen .= $jing;
        $yin = (int) ($q['reward_silver'] ?? 0);
        if ($yin > 0 && !$this->bao->faYinLiang($playerId, (string) $yin)) {
            return null;
        }
        if ($yin > 0) {
            $wen .= '银两+' . $yin . '<br/>';
        }
        $biao = trim((string) ($q['tag'] ?? ''));
        if ($biao !== '') {
            $lie = $this->faQing($playerId, (string) ($q['reward_items'] ?? ''), 'quest:' . (int) $q['id']);

            return $lie === null ? null : $wen . $lie;
        }
        $id = (int) ($q['reward_item'] ?? 0);
        $n = (int) ($q['reward_item_qty'] ?? 1);
        if ($id > 0) {
            if ($n < 1) {
                $n = 1;
            }
            $lie = $this->faQing($playerId, $id . ':' . $n, 'quest:' . (int) $q['id']);

            return $lie === null ? null : $wen . $lie;
        }

        return $wen;
    }

    /** @param array<string,mixed> $q */
    private function faJie(int $playerId, array $q): ?string
    {
        $wen = $this->faRenWuJingYan($playerId, $q, true);
        if ($wen === null) {
            return null;
        }
        $yin = (int) ($q['accept_silver'] ?? 0);
        if ($yin > 0) {
            if (!$this->bao->faYinLiang($playerId, (string) $yin)) {
                return null;
            }
            $wen .= '银两+' . $yin . '<br/>';
        }
        $lie = $this->faQing($playerId, (string) ($q['accept_items'] ?? ''), 'quest:' . (int) $q['id']);

        return $lie === null ? null : $wen . $lie;
    }

    /** 发实际奖励并显示入账经验；船夫的接取经验合并到交票时发。 */
    private function faRenWuJingYan(int $playerId, array $q, bool $jie): ?string
    {
        $id = (int) $q['id'];
        $jing = (int) ($q[$jie ? 'accept_exp' : 'reward_exp'] ?? 0);
        $muBiao = !$jie && in_array($id, [1006, 1007], true) ? 9 : 0;
        if ($id === 1008) {
            if ($jie) {
                return '';
            }
            $fa = $this->bao->faJingYanJieDuan($playerId, 0, 10, 10, 0);
        } elseif ($jing <= 0 && $muBiao === 0) {
            return '';
        } elseif (in_array($id, self::YUCUN_QUESTS, true)) {
            $fa = $this->bao->faJingYanJieDuan($playerId, $jing, $muBiao, 9, self::YUCUN_CARRY);
        } else {
            // 西域商人的 100 万经验要全额入账，不按「一次只升一级、多余丢掉」裁掉。
            $man = !$jie && in_array($id, StreetQuest::MERCHANT, true);
            $fa = $this->bao->faJingYanXian($playerId, (string) $jing, $man ? 0 : 1, !$man);
        }
        if (!$fa['ok']) {
            return null;
        }
        $this->jiDeng($playerId, $fa);
        $granted = (string) ($fa['granted'] ?? $jing);

        return ($granted !== '0' ? '经验+' . $granted . '<br/>' : '')
            . ($fa['up'] > 0 ? '升级了，你目前为' . $fa['up'] . '级！<br/>' : '');
    }

    /** 放不下时返回 null，调用方回滚。 */
    private function faQing(int $playerId, string $list, string $yuan): ?string
    {
        $wen = '';
        foreach (array_filter(explode(',', $list)) as $duan) {
            $a = explode(':', $duan);
            $id = (int) $a[0];
            $n = isset($a[1]) ? (int) $a[1] : 1;
            if ($id <= 0 || $n <= 0) {
                continue;
            }
            $ming = $this->wuMing($id);
            $zhong = $this->zhong($id);
            if ($zhong > 0 && !$this->zhuangDeXia($playerId, $n, $zhong)) {
                return null;
            }
            $fang = $this->bao->faDaoJu($playerId, $id, (string) $n, $yuan);
            if ($fang !== 'ok') {
                return null;
            }
            $wen .= '得到' . QuestJieguo::yi($ming) . 'x' . $n . '<br/>';
        }

        return $wen;
    }

    /** @param array<string,mixed> $q */
    private function keJie(PDO $db, int $playerId, array $q): bool
    {
        $deng = $this->dengJi($db, $playerId);
        if ($deng < (int) ($q['min_level'] ?? 0)) {
            return false;
        }
        if ((string) ($q['kind'] ?? '') === '阵营' && $this->zhenYing($db, $playerId) === '') {
            return false;
        }
        $qid = (int) $q['id'];
        $cha = $db->prepare('SELECT state, done_at FROM player_quest WHERE player_id=? AND quest_id=? LIMIT 1');
        $cha->execute([$playerId, $qid]);
        $hang = $cha->fetch();
        if (($hang['state'] ?? '') !== 'active' && in_array($qid, StreetQuest::lockedAt($deng), true)) {
            return false;
        }
        if (is_array($hang)) {
            if ((string) $hang['state'] === 'active') {
                return true;
            }
            if ((string) ($q['kind'] ?? '') === '每日' && (string) $hang['state'] === 'done') {
                $ri = (string) ($hang['done_at'] ?? '');

                return $ri === '' || substr($ri, 0, 10) < date('Y-m-d');
            }

            return false;
        }
        $qian = $db->prepare(
            "SELECT pre.id FROM quest_def pre
             LEFT JOIN player_quest pp ON pp.quest_id=pre.id AND pp.player_id=?
             WHERE pre.next_id=? AND (pp.state IS NULL OR pp.state<>'done')
             AND NOT (pre.kind IN ('主线','关键') AND pre.in_menu=0 AND pre.id<>1001
                      AND NOT EXISTS (SELECT 1 FROM quest_def pre3 WHERE pre3.next_id=pre.id))
             LIMIT 1"
        );
        $qian->execute([$playerId, $qid]);
        if ($qian->fetch()) {
            return false;
        }
        $lei = (string) ($q['kind'] ?? '');
        if (($lei === '主线' || $lei === '关键') && (int) ($q['in_menu'] ?? 0) === 0 && $qid !== 1001) {
            $zhi = $db->prepare('SELECT 1 FROM quest_def WHERE next_id=? LIMIT 1');
            $zhi->execute([$qid]);
            if (!$zhi->fetch()) {
                return false;
            }
        }

        return true;
    }

    /** @return array<string,mixed>|null */
    private function dingYi(PDO $db, int $questId): ?array
    {
        $cha = $db->prepare('SELECT * FROM quest_def WHERE id=? LIMIT 1');
        $cha->execute([$questId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @return array<string,mixed>|null */
    private function suoRen(PDO $db, int $playerId, int $questId): ?array
    {
        $cha = $db->prepare('SELECT * FROM player_quest WHERE player_id=? AND quest_id=? LIMIT 1 FOR UPDATE');
        $cha->execute([$playerId, $questId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @param array<string,mixed> $q */
    private function youJieJiang(array $q): bool
    {
        $lei = (string) ($q['kind'] ?? '');
        if ($lei !== '主线' && $lei !== '关键') {
            return false;
        }

        return (int) ($q['accept_exp'] ?? 0) > 0 || (int) ($q['accept_silver'] ?? 0) > 0 || trim((string) ($q['accept_items'] ?? '')) !== '';
    }

    /** @param array<string,mixed> $q */
    private function yiJingFa(PDO $db, int $playerId, array $q): bool
    {
        $ids = [];
        foreach (array_filter(explode(',', (string) ($q['accept_items'] ?? ''))) as $duan) {
            $id = (int) explode(':', $duan)[0];
            if ($id > 0) {
                $ids[] = $id;
            }
        }
        if ($ids === []) {
            return true;
        }
        $wen = implode(',', $ids);
        $cha = $db->prepare('SELECT COUNT(*) FROM item_log WHERE player_id=? AND operator=? AND delta>0 AND item_id IN (' . $wen . ')');
        $cha->execute([$playerId, 'quest:' . (int) $q['id']]);

        return (int) $cha->fetchColumn() > 0;
    }

    private function biaoJie(PDO $db, int $playerId, int $questId, string $zhi): void
    {
        $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v=VALUES(v)')->execute([$playerId, 'qacc_' . $questId, $zhi]);
    }

    private function duBiao(PDO $db, int $playerId, int $questId): string
    {
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id=? AND k=? LIMIT 1');
        $cha->execute([$playerId, 'qacc_' . $questId]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    private function cunWen(PDO $db, int $playerId, string $ming, string $html): void
    {
        $db->prepare(
            "INSERT INTO player_state_kv (player_id, domain, section_name, field_name, field_value, seq)
             VALUES (?, '" . self::YU . "', 'done', ?, ?, 1)
             ON DUPLICATE KEY UPDATE field_value=VALUES(field_value), seq=1"
        )->execute([$playerId, $ming, $html]);
    }

    private function duWen(PDO $db, int $playerId, string $ming): string
    {
        $cha = $db->prepare(
            "SELECT field_value FROM player_state_kv
             WHERE player_id=? AND domain='" . self::YU . "' AND section_name='done' AND field_name=? LIMIT 1"
        );
        $cha->execute([$playerId, $ming]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    private function zhenYing(PDO $db, int $playerId): string
    {
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id=? AND k=? LIMIT 1');
        $cha->execute([$playerId, 'camp']);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    private function jiaGong(PDO $db, int $playerId, int $n): void
    {
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id=? AND k=? LIMIT 1 FOR UPDATE');
        $cha->execute([$playerId, 'camp_gx']);
        $you = $cha->fetchColumn();
        $xin = (string) ((int) ($you === false ? 0 : $you) + $n);
        $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v=VALUES(v)')->execute([$playerId, 'camp_gx', $xin]);
    }

    private function dengJi(PDO $db, int $playerId): int
    {
        $a = 0;
        $b = 0;
        $cha = $db->prepare('SELECT dj FROM all_zt WHERE wjid=? LIMIT 1');
        $cha->execute([$playerId]);
        $v = $cha->fetchColumn();
        if ($v !== false) {
            $a = (int) $v;
        }
        $cha = $db->prepare('SELECT level FROM player_char WHERE player_id=? LIMIT 1');
        $cha->execute([$playerId]);
        $v = $cha->fetchColumn();
        if ($v !== false) {
            $b = (int) $v;
        }

        return max($a, $b, 1);
    }

    private function baoShu(PDO $db, int $playerId, int $itemId): string
    {
        $cha = $db->prepare(
            "SELECT CAST(COALESCE(SUM(qty),0) AS CHAR) FROM player_item
             WHERE player_id=? AND location='bag' AND item_id=? AND locked=0"
        );
        $cha->execute([$playerId, $itemId]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '0' : (string) $v;
    }

    /**
     * 鼠尾和动物碎齿是同一份药引。大老鼠旧编号和新编号都算进这一个任务。
     *
     * @return list<int>
     */
    private function tongKuan(PDO $db, int $itemId): array
    {
        if ($itemId <= 0) {
            return [];
        }
        $ming = $this->wuMing($itemId);
        if ($ming !== '鼠尾' && $ming !== '动物碎齿') {
            return [$itemId];
        }
        $cha = $db->query("SELECT id FROM item_def WHERE name IN ('鼠尾','动物碎齿')");
        $ids = [];
        if ($cha !== false) {
            foreach ($cha->fetchAll() as $hang) {
                if (!is_array($hang)) {
                    continue;
                }
                $id = (int) ($hang['id'] ?? 0);
                if ($id > 0 && !in_array($id, $ids, true)) {
                    $ids[] = $id;
                }
            }
        }
        if (!in_array($itemId, $ids, true)) {
            array_unshift($ids, $itemId);
        }

        return $ids === [] ? [$itemId] : $ids;
    }

    /** @param list<int> $ids */
    private function kouTong(int $playerId, array $ids, int $n, string $reason): bool
    {
        if ($n <= 0) {
            return false;
        }
        $db = $this->bao->lianJie();
        $sheng = $n;
        foreach ($ids as $id) {
            if ($sheng <= 0) {
                break;
            }
            $you = (int) $this->baoShu($db, $playerId, $id);
            if ($you <= 0) {
                continue;
            }
            $kou = $you < $sheng ? $you : $sheng;
            if (!$this->bao->kouWuPin($playerId, $id, (string) $kou, $reason)) {
                return false;
            }
            $sheng -= $kou;
        }

        return $sheng <= 0;
    }

    private function wuMing(int $itemId): string
    {
        $cha = $this->bao->lianJie()->prepare('SELECT name FROM item_def WHERE id=? LIMIT 1');
        $cha->execute([$itemId]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '物品' : (string) $v;
    }

    private function zhong(int $itemId): int
    {
        $cha = $this->bao->lianJie()->prepare('SELECT weight FROM item_def WHERE id=? LIMIT 1');
        $cha->execute([$itemId]);

        return (int) $cha->fetchColumn();
    }

    private function guaiMing(PDO $db, int $npcId): string
    {
        $cha = $db->prepare('SELECT name FROM monster_def WHERE id=? LIMIT 1');
        $cha->execute([$npcId]);
        $v = $cha->fetchColumn();
        if ($v === false || $v === null || $v === '') {
            return '怪物';
        }

        return ltrim((string) $v, '*');
    }

    /** @return list<int> */
    private function guaiHao(string $ref): array
    {
        $ids = [];
        foreach (preg_split('/[,;\s]+/', $ref) ?: [] as $duan) {
            $id = (int) $duan;
            if ($id > 0 && !in_array($id, $ids, true)) {
                $ids[] = $id;
            }
        }

        return $ids;
    }

    /**
     * @param array<string,mixed> $q
     * @return list<array{id:int,qty:int,ming:string}>
     */
    private function muBiao(array $q): array
    {
        $ref = (string) ($q['goal_ref'] ?? '');
        if ($ref === '') {
            return [];
        }
        $duan = array_values(array_filter(preg_split('/[,;]+/', $ref) ?: []));
        $duo = count($duan) > 1;
        $lie = [];
        foreach ($duan as $yi) {
            $a = explode(':', trim($yi));
            $id = (int) $a[0];
            if ($id <= 0) {
                continue;
            }
            if ($duo) {
                $n = (isset($a[1]) && (int) $a[1] > 0) ? (int) $a[1] : 1;
            } else {
                $n = (isset($a[1]) && (int) $a[1] > 0) ? (int) $a[1] : max(1, (int) ($q['goal_qty'] ?? 1));
            }
            $lie[] = ['id' => $id, 'qty' => $n, 'ming' => isset($a[2]) ? (string) $a[2] : ''];
        }

        return $lie;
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

        return $yiYong + ($zhong * $liang) <= $rong;
    }

    /** @var array{player:int,level:int,exp:string,bag:int}|null */
    private ?array $daiDeng = null;

    /** @param array{ok:bool,up:int,level:int,exp:string,bag:int} $fa */
    private function jiDeng(int $playerId, array $fa): void
    {
        if ((int) $fa['level'] > 0) {
            $this->daiDeng = ['player' => $playerId, 'level' => (int) $fa['level'], 'exp' => (string) $fa['exp'], 'bag' => (int) $fa['bag']];
        }
    }

    private function xieDeng(): void
    {
        if ($this->daiDeng === null) {
            return;
        }
        try {
            $this->bao->xieJingYan($this->daiDeng['player'], $this->daiDeng['level'], $this->daiDeng['exp'], $this->daiDeng['bag']);
        } catch (Throwable $e) {
            error_log('xieDeng: ' . $e->getMessage());
        }
        $this->daiDeng = null;
    }
}

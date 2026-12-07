<?php

declare(strict_types=1);

namespace Hxxy\Module\Skill;

use Hxxy\Config\AppConfig;
use Hxxy\Module\Combat\BattleService;
use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use Throwable;

/**
 * 这一次普通怪出手的结果。fang 为真时，调用方还拿着 hxbag，打完必须 fangKai。
 */
final readonly class FangJieguo
{
    /** @param array<string, float|int|string> $opts */
    public function __construct(
        public bool $fang,
        public bool $meiLan,
        public bool $chiSuo,
        public string $hua,
        public float $shxs,
        public float $jnsh,
        public array $opts,
    ) {
    }
}

/**
 * 普通怪战斗里的技能。
 *
 * 学会、扣蓝、伤害倍率都在这里算。放技能先对上 BattleService 的回合令牌，
 * 令牌用过就不能再放。没有冷却：战斗页重新画出来时会发下一张。
 * 整场胜利的结算令牌不动。不走旧的物品库、角色库和银两库。
 */
final class SkillService
{
    /** @var array<int, string> */
    private const TONG_YONG = [
        11500 => '玄坛金鞭',
        11506 => '镇财关刀',
    ];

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

    /** 学会。已经会了返回 false，新学会返回 true。 */
    public function xue(int $playerId, int $skillId): bool
    {
        return $this->xueYongShu($playerId, $skillId) === 'ok';
    }

    /**
     * 检查重复学习、扣书和写入技能共用一笔事务。无道具的学习入口不用传扣书回调。
     * @param (callable():bool)|null $kouShu 由持有背包锁的调用方提供
     * @return 'ok'|'yi'|'wu'|'bai'
     */
    public function xueYongShu(int $playerId, int $skillId, ?callable $kouShu = null): string
    {
        if (!IdService::isValidPlayerId($playerId) || $skillId <= 0) {
            return 'bai';
        }
        $db = $this->bao->lianJie();
        $ming = 'xyjnn' . $playerId;
        $suo = $db->prepare('SELECT GET_LOCK(?, 5)');
        $suo->execute([$ming]);
        if ((int) $suo->fetchColumn() !== 1) {
            return 'bai';
        }
        try {
            $you = $db->prepare('SELECT id FROM xy_player_jnn WHERE wjid = ? AND jnid = ? LIMIT 1');
            $you->execute([$playerId, $skillId]);
            if ($you->fetch()) {
                return 'yi';
            }
            $this->bao->kaiShiWu();
            if ($kouShu !== null && !$kouShu()) {
                $this->bao->cheHuiWu();

                return 'wu';
            }
            $xia = $db->prepare('SELECT COALESCE(MAX(id), 0) + 1 FROM xy_player_jnn WHERE wjid = ?');
            $xia->execute([$playerId]);
            $next = (int) $xia->fetchColumn();
            if ($next < 1) {
                $next = 1;
            }
            $db->prepare('INSERT INTO xy_player_jnn (id, jnid, jndj, jnjy, wjid) VALUES (?, ?, 1, 0, ?)')
                ->execute([$next, $skillId, $playerId]);
            $this->bao->tiJiaoWu();
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            error_log('xue: ' . $e->getMessage());

            return 'bai';
        } finally {
            $db->prepare('SELECT RELEASE_LOCK(?)')->execute([$ming]);
        }
        try {
            $this->qingJiNeng($playerId);
        } catch (Throwable $e) {
            error_log('xue cache: ' . $e->getMessage());
        }

        return 'ok';
    }

    /** 蓝够就返回扣完之后的数值，不够返回 null。不写存档。 */
    public function kouLan(int $dangQian, int $xiaoHao): ?int
    {
        if ($xiaoHao < 0 || $dangQian < $xiaoHao) {
            return null;
        }

        return $dangQian - $xiaoHao;
    }

    /**
     * 这一下的伤害倍率。不改血。
     * 官方技能：shxs 是基础倍率，jnsh 是等级倍率。普攻两者都是 1。
     * 师门技能：shxs 已经含等级，jnsh 为 1。打怪不算 PK 加成。
     *
     * @return array{shxs:float,jnsh:float,basic:bool,mp:int,name:string,type:string,opts:array<string, float|int|string>,sect:bool}|null
     */
    public function beiLv(int $skillId, int $level, bool $duiWanJia = false): ?array
    {
        $this->zaiGongShi();
        if (class_exists('MenpaiSkillSystem', false) && \MenpaiSkillSystem::isSectSkill($skillId)) {
            $lv = max(1, min(8, $level));
            $info = \MenpaiSkillSystem::skill($skillId);
            if (!is_array($info)) {
                return null;
            }
            $opts = \MenpaiSkillSystem::formulaOpts($skillId, $lv, $duiWanJia);

            return [
                'shxs' => (float) \MenpaiSkillSystem::skillMultiplier($skillId, $lv, $duiWanJia),
                'jnsh' => 1.0,
                'basic' => false,
                'mp' => (int) \MenpaiSkillSystem::manaCost($skillId),
                'name' => (string) $info['short'],
                'type' => (string) $info['type'],
                'opts' => is_array($opts) ? $opts : [],
                'sect' => true,
            ];
        }
        if (!function_exists('combat_official_skill')) {
            return null;
        }
        $shu = combat_official_skill($skillId);
        if (!is_array($shu)) {
            return null;
        }
        $puGong = !empty($shu['basic_attack']);

        return [
            'shxs' => $puGong ? 1.0 : (float) $shu['base_mul'],
            'jnsh' => $puGong ? 1.0 : (float) combat_official_level_mul($level),
            'basic' => $puGong,
            'mp' => (int) $shu['mp'],
            'name' => (string) $shu['name'],
            'type' => (string) ($shu['type'] ?? 'phys'),
            'opts' => [],
            'sect' => false,
        ];
    }

    /**
     * 普通怪这一下能不能放。
     * 蓝不够、没学会、兵器不对：不消耗令牌。
     * 能放：先记下令牌用过、扣蓝、师门熟练度 +1，锁先不放。
     */
    public function kaiMen(int $playerId, string $ling, int $skillId): FangJieguo
    {
        $this->zaiGongShi();
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->hui('角色不正确，不能放技能。');
        }
        if (!$this->bao->suoWan($playerId)) {
            return $this->hui('系统繁忙，请稍后再试！');
        }
        try {
            $zhuang = $this->zhan->duHuiHe($playerId, $ling);
            if ($zhuang !== 'ke') {
                $this->bao->jieWan($playerId);

                return $this->hui($zhuang === 'jiu'
                    ? '这一下已经出过手了。连点不会再放一次，也不会再扣蓝。'
                    : '这一下的出手已经失效。回到战斗页面再放技能。');
            }
            $hui = $this->yiXue($playerId, $skillId);
            if ($hui === null) {
                $this->bao->jieWan($playerId);

                return $this->hui('你尚未学会这项技能，不能使用。');
            }
            $bei = $this->beiLv($skillId, $hui['level'], false);
            if ($bei === null) {
                $this->bao->jieWan($playerId);

                return $this->hui($skillId === 3 ? '请从战斗快捷栏使用捕捉。' : '这个技能不能在打怪时使用。');
            }
            $wuQiHua = '';
            if (!$this->wuQi($playerId, $skillId, $wuQiHua)) {
                $this->bao->jieWan($playerId);

                return $this->hui($wuQiHua);
            }
            $xinLan = $this->kouLan($this->duLan($playerId), (int) $bei['mp']);
            if ($xinLan === null) {
                $this->bao->jieWan($playerId);

                return new FangJieguo(
                    false,
                    true,
                    false,
                    '<font color=black>对不起！你的MP不足以使用' . $this->yi((string) $bei['name']) . '（需要' . (int) $bei['mp'] . '点魔力）</font><br/>',
                    1.0,
                    1.0,
                    [],
                );
            }
            $this->bao->kaiShiWu();
            try {
                $this->jiShuLian($playerId, $skillId, $hui['level'], $hui['proficiency']);
                $biao = $this->zhan->biaoJiHuiHe($playerId, $ling);
                if ($biao !== 'xin') {
                    $this->bao->cheHuiWu();
                    $this->bao->jieWan($playerId);

                    return $this->hui($biao === 'jiu'
                        ? '这一下已经出过手了。连点不会再放一次，也不会再扣蓝。'
                        : '这一下的出手已经失效。回到战斗页面再放技能。');
                }
                $this->bao->tiJiaoWu();
            } catch (Throwable $e) {
                $this->bao->cheHuiWu();
                $this->bao->jieWan($playerId);
                error_log('kaiMen: ' . $e->getMessage());

                return $this->hui('技能数据保存失败，本次技能未发动，也未扣除魔力。');
            }
            $this->xieLan($playerId, $xinLan);
            $this->qingJiNeng($playerId);

            return new FangJieguo(true, false, true, '', (float) $bei['shxs'], (float) $bei['jnsh'], $bei['opts']);
        } catch (Throwable $e) {
            $this->bao->cheHuiWu();
            $this->bao->jieWan($playerId);
            error_log('kaiMen: ' . $e->getMessage());

            return $this->hui('技能释放失败，请稍后再试。');
        }
    }

    public function fangKai(int $playerId): void
    {
        try {
            $this->bao->jieWan($playerId);
        } catch (Throwable) {
        }
    }

    /** @return list<array{id:int,name:string,level:int,proficiency:int,mp:int,bei:string,sect:bool,qun:bool,weapon:string}> */
    public function lieBiao(int $playerId): array
    {
        $this->zaiGongShi();
        if (!IdService::isValidPlayerId($playerId)) {
            return [];
        }
        $cha = $this->bao->lianJie()->prepare(
            'SELECT jnid, jndj, jnjy FROM xy_player_jnn WHERE wjid = ? ORDER BY id'
        );
        $cha->execute([$playerId]);
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $id = (int) $hang['jnid'];
            $lv = max(1, (int) $hang['jndj']);
            $bei = $this->beiLv($id, $lv, false);
            $men = (class_exists('MenpaiSkillSystem', false) && \MenpaiSkillSystem::isSectSkill($id))
                ? \MenpaiSkillSystem::skill($id)
                : null;
            $shxs = $bei === null ? 1.0 : (float) $bei['shxs'];
            $jnsh = $bei === null ? 1.0 : (float) $bei['jnsh'];
            $lie[] = [
                'id' => $id,
                'name' => $this->ming($id, $bei),
                'level' => $lv,
                'proficiency' => (int) $hang['jnjy'],
                'mp' => $bei === null ? 0 : (int) $bei['mp'],
                'bei' => $id === 3 ? '不造成伤害' : $this->beiWen($shxs * $jnsh),
                'sect' => $bei !== null && $bei['sect'],
                'qun' => is_array($men) && !empty($men['multi']),
                'weapon' => is_array($men) ? (string) $men['weapon'] : '任意',
            ];
        }

        return $lie;
    }

    public function moRen(int $playerId): int
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return 0;
        }
        try {
            $cha = $this->bao->lianJie()->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
            $cha->execute([$playerId, 'jn_default']);
            $id = (int) $cha->fetchColumn();
        } catch (Throwable) {
            return 0;
        }
        if ($id <= 0 || $this->yiXue($playerId, $id) === null) {
            return 0;
        }

        return $id;
    }

    /**
     * 技能页要画的内容。点「设为默认」时先记下，再给出当前这门和名单。
     *
     * @return array{kong:bool,dang:?array<string,mixed>,lie:list<array{id:int,wen:string}>}
     */
    public function yeMian(int $playerId, string $xuan): array
    {
        if (str_starts_with($xuan, 'def_')) {
            $this->sheMoRen($playerId, (int) substr($xuan, 4));
            $xuan = (string) (int) substr($xuan, 4);
        }
        $anId = [];
        foreach ($this->lieBiao($playerId) as $hang) {
            $anId[(int) $hang['id']] = $hang;
        }
        $def = $this->moRen($playerId);
        if (!isset($anId[$def])) {
            $def = 0;
            foreach ($anId as $id => $hang) {
                if ($id !== 15 && $id !== 3) {
                    $def = $id;
                    break;
                }
            }
        }
        $sel = (int) $xuan;
        if (!isset($anId[$sel])) {
            $sel = $def;
        }
        $dang = null;
        if (isset($anId[$sel])) {
            $hang = $anId[$sel];
            $dang = [
                'id' => $sel,
                'ming' => (string) $hang['name'],
                'shuo' => $this->shuoMing($sel),
                'men' => !empty($hang['sect']),
                'qun' => !empty($hang['qun']),
                'bing' => (string) $hang['weapon'],
                'lan' => (int) $hang['mp'],
                'bei' => (string) $hang['bei'],
                'xianDeng' => $sel !== 3 && $sel !== 15,
                'deng' => (int) $hang['level'],
                'shu' => (int) $hang['proficiency'],
                'moRen' => $sel === $def,
            ];
        }
        $lie = [];
        foreach ($anId as $id => $hang) {
            $wen = ($id === 3 || $id === 15) ? (string) $hang['name'] : $hang['name'] . '(' . (int) $hang['level'] . ')';
            if ($id === $def) {
                $wen .= '(默认)';
            }
            $lie[] = ['id' => $id, 'wen' => $wen];
        }

        return ['kong' => $anId === [], 'dang' => $dang, 'lie' => $lie];
    }

    /** 技能说明，和原来的技能说明文件同一套句子。 */
    public function shuoMing(int $skillId): string
    {
        $jnidd = $skillId;
        $jnmz = '';
        $jnms = '';
        $wen = AppConfig::playRoot() . '/Item/jnxx.php';
        if (is_file($wen)) {
            include $wen;
        }

        return (string) $jnms;
    }

    public function sheMoRen(int $playerId, int $skillId): bool
    {
        if (!IdService::isValidPlayerId($playerId) || $this->yiXue($playerId, $skillId) === null) {
            return false;
        }
        $this->bao->lianJie()->prepare(
            'INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)'
        )->execute([$playerId, 'jn_default', (string) $skillId]);

        return true;
    }

    /** @return array{level:int,proficiency:int}|null */
    private function yiXue(int $playerId, int $skillId): ?array
    {
        if ($skillId <= 0) {
            return null;
        }
        $cha = $this->bao->lianJie()->prepare(
            'SELECT jndj, jnjy FROM xy_player_jnn WHERE wjid = ? AND jnid = ? ORDER BY id LIMIT 1'
        );
        $cha->execute([$playerId, $skillId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return null;
        }
        $lv = (int) $hang['jndj'];

        return ['level' => $lv < 1 ? 1 : $lv, 'proficiency' => (int) $hang['jnjy']];
    }

    private function jiShuLian(int $playerId, int $skillId, int $level, int $proficiency): void
    {
        if (!class_exists('MenpaiSkillSystem', false) || !\MenpaiSkillSystem::isSectSkill($skillId)) {
            return;
        }
        $exp = $proficiency + 1;
        $xin = max(1, min(8, $level));
        while ($xin < 8) {
            $men = \MenpaiSkillSystem::nextThreshold($xin);
            if ($men === null || $exp < (int) $men) {
                break;
            }
            $xin++;
        }
        $xie = $this->bao->lianJie()->prepare(
            'UPDATE xy_player_jnn SET jnjy = ?, jndj = ? WHERE wjid = ? AND jnid = ?'
        );
        $xie->execute([$exp, $xin, $playerId, $skillId]);
        if ($xie->rowCount() < 1) {
            throw new \RuntimeException('技能熟练度没有写入');
        }
    }

    private function wuQi(int $playerId, int $skillId, string &$hua): bool
    {
        if (!class_exists('MenpaiSkillSystem', false) || !\MenpaiSkillSystem::isSectSkill($skillId)) {
            return true;
        }
        $d = \MenpaiSkillSystem::skill($skillId);
        if (!is_array($d)) {
            return true;
        }
        $cha = $this->bao->lianJie()->prepare(
            'SELECT d.id, d.name, d.type_text, d.sub_type
             FROM player_equip e
             JOIN player_item p ON p.id = e.player_item_id
             JOIN item_def d ON d.id = p.item_id
             WHERE e.player_id = ? AND e.slot_id = 1
             LIMIT 1'
        );
        $cha->execute([$playerId]);
        $weapon = $cha->fetch();
        if (is_array($weapon)) {
            $wid = (int) ($weapon['id'] ?? 0);
            $wname = (string) ($weapon['name'] ?? '');
            $tong = isset(self::TONG_YONG[$wid]);
            if (!$tong && $wname !== '') {
                foreach (self::TONG_YONG as $uname) {
                    if (str_contains($wname, $uname)) {
                        $tong = true;
                        break;
                    }
                }
            }
            if ($tong) {
                return true;
            }
        }
        $qi = (string) $d['weapon'];
        if (!is_array($weapon)) {
            $hua = '该技能只有装备' . $qi . '才能使用！';

            return false;
        }
        $sub = trim((string) ($weapon['sub_type'] ?? ''));
        $typeText = trim((string) ($weapon['type_text'] ?? ''));
        $name = trim((string) ($weapon['name'] ?? ''));
        $matched = false;
        if ($sub !== '' && $sub !== '兵器' && $sub !== '武器') {
            $matched = ($sub === $qi || str_contains($sub, $qi));
        }
        if (!$matched && $typeText !== '') {
            $matched = str_contains($typeText, $qi);
        }
        if (!$matched) {
            if ($qi === '枪') {
                $matched = str_contains($name, '枪');
            } elseif ($qi === '叉') {
                $matched = str_contains($name, '叉');
            } elseif ($qi === '棍') {
                $matched = preg_match('/棍|棒/u', $name) === 1;
            }
        }
        if (!$matched) {
            $hua = '该技能只有装备' . $qi . '才能使用！';

            return false;
        }

        return true;
    }

    private function duLan(int $playerId): int
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return 0;
        }

        return (int) (new \iniFile($wenjian))->getItem('玩家信息', '蓝');
    }

    private function xieLan(int $playerId, int $lan): void
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return;
        }
        (new \iniFile($wenjian))->updItem('玩家信息', ['蓝' => $lan]);
    }

    private function qingJiNeng(int $playerId): void
    {
        if (class_exists('DbIniStore', false)) {
            \DbIniStore::unlinkPath('ache/' . $playerId . '/jn.ini');
        }
    }

    /** @param array{name?:string}|null $bei */
    private function ming(int $skillId, ?array $bei): string
    {
        if ($bei !== null && ($bei['name'] ?? '') !== '') {
            return (string) $bei['name'];
        }
        if ($skillId === 3) {
            return '捕捉';
        }
        if ($skillId === 15) {
            return '查看';
        }

        return '技能' . $skillId;
    }

    private function beiWen(float $v): string
    {
        $s = rtrim(rtrim(sprintf('%.2f', $v), '0'), '.');

        return $s === '' ? '0' : $s;
    }

    private function hui(string $wen): FangJieguo
    {
        return new FangJieguo(false, false, false, '<font color=black>' . $this->yi($wen) . '</font><br/>', 1.0, 1.0, []);
    }

    private function yi(string $wen): string
    {
        return htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
    }

    private function zaiGongShi(): void
    {
        $suan = AppConfig::playRoot() . '/Battle/combat/DamageCalculator.php';
        if (!function_exists('combat_official_skill') && is_file($suan)) {
            require_once $suan;
        }
        class_exists('MenpaiSkillSystem');
    }
}

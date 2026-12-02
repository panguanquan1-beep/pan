<?php

declare(strict_types=1);

namespace Hxxy\Module\Faction;

use Hxxy\Player\BagService;
use PDO;
use Throwable;

/**
 * 国家。国库、成员、城战结算都写 country_* 表。
 * 扣玄铁令、扣银两、发城战奖励，和改国家状态在玩家背包锁里的同一笔事务里。
 * 失败只撤回这一笔，背包和国家一起回到原来的样子。
 */
final class CountryStore
{
    public const XUAN_TIE = 11104;

    public const LI_BAO = 535419;

    public const BAO_XIANG = 10051;

    public const JIN_DOU = 9322;

    public const JUAN_YIN = '15000000000';

    public const JIAN_GUO_LING = 50;

    public const JIN_LONG = 9540;

    public const HEI_LONG = 535421;

    public const TIE_YAO = 10212;

    public const SHEN_LING = 5;

    use CountryDong;

    /**
     * 捐献材料和每件换来的声望。键就是 country_nation 上的列名。
     *
     * @var array<string,array{id:int,ming:string,sheng:int}>
     */
    public const CAI = [
        'gem' => ['id' => 535420, 'ming' => '〖宝石〗', 'sheng' => 35],
        'crystal' => ['id' => 11130, 'ming' => '〖水晶〗', 'sheng' => 35],
        'glaze' => ['id' => 11375, 'ming' => '【琉璃】', 'sheng' => 35],
        'wood' => ['id' => 11194, 'ming' => '〖木头〗', 'sheng' => 15],
        'stone' => ['id' => 11193, 'ming' => '〖石头〗', 'sheng' => 15],
    ];

    public function __construct(private readonly BagService $dai)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    /** 捐一次银两的数量。次数从 1 起，按整数逐位相乘，不走浮点。 */
    public static function juanYinShu(int $ci): string
    {
        $ci = max(0, $ci);
        if ($ci === 0) {
            return '0';
        }
        $a = self::JUAN_YIN;
        $jin = 0;
        $out = '';
        for ($i = strlen($a) - 1; $i >= 0; $i--) {
            $he = (int) $a[$i] * $ci + $jin;
            $out = (string) ($he % 10) . $out;
            $jin = intdiv($he, 10);
        }
        while ($jin > 0) {
            $out = (string) ($jin % 10) . $out;
            $jin = intdiv($jin, 10);
        }
        $out = ltrim($out, '0');

        return $out === '' ? '0' : $out;
    }

    /** 城战周键，沿用原来的公历年加周序号。 */
    public static function zhouJian(?int $shi = null): string
    {
        $shi = $shi ?? time();

        return date('Y', $shi) . '-' . date('W', $shi);
    }

    public function jianGuo(int $playerId, string $ming = ''): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $ming): CangJieguo {
            $db = $dai->lianJie();
            if (!$this->jiaSuo($db, 'hxcountry-name')) {
                return $this->jie(false, 'mang', '系统繁忙，请稍后再试。');
            }
            try {
                if ($this->chengYuan($db, $playerId) !== null) {
                    return $this->jie(false, 'you', '你已经有国家了。');
                }
                $ming = $this->guoMing($db, $playerId, $ming);
                if ($ming === null) {
                    return $this->jie(false, 'chong', '这个国名已经有人用了，玄铁令没有扣除。');
                }
                if ($this->shuWuNei($db, $playerId, self::XUAN_TIE) < self::JIAN_GUO_LING) {
                    return $this->jie(false, 'shao', '建立国家需要递交50个玄铁令，令牌没有扣除。');
                }
                if (!$dai->kouWuPin($playerId, self::XUAN_TIE, (string) self::JIAN_GUO_LING, 'country_found')) {
                    return $this->jie(false, 'shao', '玄铁令扣除失败，国家没有建立。');
                }
                $now = date('Y-m-d H:i:s');
                $db->prepare('INSERT INTO country_nation (name, monarch_id, created_at) VALUES (?, ?, ?)')
                    ->execute([$ming, $playerId, $now]);
                $cid = (int) $db->lastInsertId();
                if ($cid <= 0) {
                    return $this->jie(false, 'mang', '国家建立失败。');
                }
                $db->prepare('INSERT INTO country_member (player_id, country_id, role, joined_at) VALUES (?, ?, ?, ?)')
                    ->execute([$playerId, $cid, 'monarch', $now]);
                $this->yingZi($db, $playerId, $cid, $ming);
                $dai->tiJiaoWu();
                $this->shuaZt($playerId, $cid, $ming);

                return $this->jie(true, 'ok', '建国成功！国名：' . $ming . '。', $cid);
            } finally {
                $this->fangSuo($db, 'hxcountry-name');
            }
        });
    }

    public function jiaRu(int $playerId, int $guoId): CangJieguo
    {
        if ($guoId <= 0) {
            return $this->jie(false, 'cuo', '该国不存在。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $guoId): CangJieguo {
            $db = $dai->lianJie();
            $guo = $this->suoGuo($db, $guoId);
            if ($guo === null) {
                return $this->jie(false, 'wu', '该国不存在。');
            }
            if ($this->chengYuan($db, $playerId) !== null) {
                return $this->jie(false, 'you', '你已经有国家了。');
            }
            $shu = $db->prepare('SELECT COUNT(*) FROM country_member WHERE country_id = ?');
            $shu->execute([$guoId]);
            $ren = (int) $shu->fetchColumn();
            $shang = 60 + (int) $guo['level'] * 20;
            if ($ren >= $shang) {
                return $this->jie(false, 'man', '该国国民已满。');
            }
            $db->prepare('INSERT INTO country_member (player_id, country_id, role, joined_at) VALUES (?, ?, ?, ?)')
                ->execute([$playerId, $guoId, 'member', date('Y-m-d H:i:s')]);
            $ming = (string) $guo['name'];
            $this->yingZi($db, $playerId, $guoId, $ming);
            $dai->tiJiaoWu();
            $this->shuaZt($playerId, $guoId, $ming);

            return $this->jie(true, 'ok', '你已加入【' . $ming . '】。', $guoId);
        });
    }

    public function juanWu(int $playerId, string $cai, int $n): CangJieguo
    {
        if (!isset(self::CAI[$cai])) {
            return $this->jie(false, 'cuo', '捐献材料不存在。');
        }
        if ($n < 1 || $n > 10000000) {
            return $this->jie(false, 'cuo', '单次批量捐献数量过大，请分次捐献。');
        }
        $liao = self::CAI[$cai];

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $cai, $n, $liao): CangJieguo {
            $db = $dai->lianJie();
            $cheng = $this->wo($db, $playerId);
            if ($cheng === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if (!$dai->kouWuPin($playerId, $liao['id'], (string) $n, 'country_donate')) {
                return $this->jie(false, 'shao', '背包中的' . $liao['ming'] . '不足，物资没有被扣掉。');
            }
            $sheng = $n * $liao['sheng'];
            $geng = $db->prepare("UPDATE country_nation SET {$cai} = {$cai} + ?, reputation = reputation + ? WHERE id = ?");
            $geng->execute([$n, $sheng, $cheng['id']]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'mang', '捐献没有写成，物资还在背包里。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '已捐献' . $liao['ming'] . ' x' . $n . '，获得国家声望 ' . $sheng . ' 点。', $cheng['id']);
        });
    }

    public function juanYin(int $playerId, int $ci): CangJieguo
    {
        if ($ci < 1 || $ci > 10000000) {
            return $this->jie(false, 'cuo', '单次批量捐献次数过大，请分次捐献。');
        }
        $e = self::juanYinShu($ci);

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $ci, $e): CangJieguo {
            $db = $dai->lianJie();
            $cheng = $this->wo($db, $playerId);
            if ($cheng === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if (!$dai->faYinLiang($playerId, '-' . $e)) {
                return $this->jie(false, 'shao', '背包银两不足，银两没有被扣掉。');
            }
            $geng = $db->prepare('UPDATE country_nation SET silver = silver + ?, reputation = reputation + ? WHERE id = ?');
            $geng->execute([$e, $ci, $cheng['id']]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'mang', '捐献没有写成，银两还在背包里。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '已捐献银两，获得国家声望 ' . $ci . ' 点。', $cheng['id']);
        });
    }

    public function renMing(int $playerId, string $zhi, int $duiXiang): CangJieguo
    {
        $lie = ['vice' => 'vice_id', 'legion' => 'legion_id'];
        if (!isset($lie[$zhi])) {
            return $this->jie(false, 'cuo', '职位不正确。');
        }
        if ($duiXiang <= 0 || $duiXiang === $playerId) {
            return $this->jie(false, 'cuo', '请选择其他国民。');
        }
        $lan = $lie[$zhi];
        $chengHu = $zhi === 'vice' ? '副君主' : '军团长';

        return $this->zuo($playerId, function (BagService $dai) use ($playerId, $zhi, $duiXiang, $lan, $chengHu): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if ($wo['role'] !== 'monarch') {
                return $this->jie(false, 'quan', '只有君主可以任命官员。');
            }
            $dui = $this->chengYuan($db, $duiXiang);
            if ($dui === null || (int) $dui['country_id'] !== $wo['id']) {
                return $this->jie(false, 'wu', '该玩家不是本国国民。');
            }
            $jiu = (int) $wo[$lan];
            if ($jiu > 0 && $jiu !== $duiXiang) {
                $db->prepare("UPDATE country_member SET role = 'member' WHERE player_id = ? AND country_id = ?")
                    ->execute([$jiu, $wo['id']]);
            }
            $shengJue = $db->prepare('UPDATE country_member SET role = ? WHERE player_id = ? AND country_id = ?');
            $shengJue->execute([$zhi, $duiXiang, $wo['id']]);
            if ($shengJue->rowCount() !== 1 && (string) $dui['role'] !== $zhi) {
                return $this->jie(false, 'mang', '任命失败。');
            }
            $geng = $db->prepare("UPDATE country_nation SET {$lan} = ? WHERE id = ?");
            $geng->execute([$duiXiang, $wo['id']]);
            if ($geng->rowCount() !== 1 && (int) $wo[$lan] !== $duiXiang) {
                return $this->jie(false, 'mang', '任命失败。');
            }
            $dai->tiJiaoWu();
            $ming = $this->wanJiaMing($db, $duiXiang);

            return $this->jie(true, 'ok', '已任命【' . $ming . '】为' . $chengHu . '。', $wo['id']);
        });
    }

    /**
     * 记下权杖积分。到了 21:00 就定占领国，并给胜方留下一条未领取的奖励。
     * 同一座城的两下结算会卡在城池行上，不会各写一次占领。
     */
    public function jieSuan(int $playerId, int $chengId): CangJieguo
    {
        if ($chengId <= 0) {
            return $this->jie(false, 'cuo', '城池不存在。');
        }

        return $this->zuo($playerId, function (BagService $dai) use ($chengId): CangJieguo {
            $db = $dai->lianJie();
            $cheng = $db->prepare('SELECT * FROM country_war_city WHERE id = ? FOR UPDATE');
            $cheng->execute([$chengId]);
            $chengHang = $cheng->fetch();
            if (!is_array($chengHang)) {
                return $this->jie(false, 'wu', '城池不存在。');
            }
            $zhou = self::zhouJian();
            $tai = $db->prepare('SELECT * FROM country_war_state WHERE city_id = ? AND week_key = ? FOR UPDATE');
            $tai->execute([$chengId, $zhou]);
            $taiHang = $tai->fetch();
            if (!is_array($taiHang)) {
                return $this->jie(false, 'wu', '这座城本周还没有攻城记录。');
            }
            if ((int) $taiHang['finalized'] === 1) {
                return $this->jie(false, 'yi', '本周这座城已经结算过了。', $chengId);
            }
            $this->jiFen($db, $chengId, $zhou, $taiHang);
            $jieShu = strtotime(date('Y-m-d 21:00:00'));
            if ($jieShu === false || time() < $jieShu) {
                $dai->tiJiaoWu();

                return $this->jie(true, 'wei', '攻城尚未结束，已记下权杖积分。', $chengId);
            }
            $guan = $db->prepare(
                'SELECT country_id, score FROM country_war_score WHERE city_id = ? AND week_key = ? ORDER BY score DESC, country_id ASC LIMIT 1'
            );
            $guan->execute([$chengId, $zhou]);
            $sheng = $guan->fetch();
            $shengId = 0;
            if (is_array($sheng) && (int) $sheng['score'] > 0) {
                $shengId = (int) $sheng['country_id'];
                $db->prepare('UPDATE country_war_city SET owner_country_id = ?, last_week = ? WHERE id = ?')
                    ->execute([$shengId, $zhou, $chengId]);
                $db->prepare(
                    'INSERT INTO country_war_reward (country_id, week_key, claimed) VALUES (?, ?, 0)
                     ON DUPLICATE KEY UPDATE claimed = claimed'
                )->execute([$shengId, $zhou]);
            }
            $db->prepare('UPDATE country_war_state SET finalized = 1 WHERE city_id = ? AND week_key = ?')
                ->execute([$chengId, $zhou]);
            $dai->tiJiaoWu();
            if ($shengId === 0) {
                return $this->jie(true, 'ok', '本周攻城已结算，没有国家得分。', $chengId);
            }
            $ming = $this->guoMingById($db, $shengId);

            return $this->jie(true, 'ok', '本周攻城已结算，' . $ming . '占领了' . (string) $chengHang['name'] . '。', $shengId);
        });
    }

    /** 君主领取本周城战奖励。三样物品和已领标记同一笔提交，背包放不下就都不发。 */
    public function lingJiang(int $playerId): CangJieguo
    {
        return $this->zuo($playerId, function (BagService $dai) use ($playerId): CangJieguo {
            $db = $dai->lianJie();
            $wo = $this->wo($db, $playerId);
            if ($wo === null) {
                return $this->jie(false, 'wu', '你还没有国家。');
            }
            if ($wo['role'] !== 'monarch') {
                return $this->jie(false, 'quan', '只有君主可以领取城战胜利奖励。');
            }
            $zhou = self::zhouJian();
            $cha = $db->prepare('SELECT claimed FROM country_war_reward WHERE country_id = ? AND week_key = ? FOR UPDATE');
            $cha->execute([$wo['id'], $zhou]);
            $hang = $cha->fetch();
            if (!is_array($hang)) {
                return $this->jie(false, 'wu', '本周没有可领取的城战胜利奖励。');
            }
            if ((int) $hang['claimed'] === 1) {
                return $this->jie(false, 'yi', '本周城战奖励已经领取过了。');
            }
            foreach ([
                [self::LI_BAO, '20'],
                [self::BAO_XIANG, '20'],
                [self::JIN_DOU, '2000'],
            ] as [$wu, $shu]) {
                $fa = $dai->faDaoJu($playerId, $wu, $shu, 'country_war_reward');
                if ($fa !== 'ok') {
                    $wen = $fa === 'man' ? '背包已满，奖励没有发放。' : '奖励发放失败。';

                    return $this->jie(false, 'man', $wen);
                }
            }
            $geng = $db->prepare('UPDATE country_war_reward SET claimed = 1 WHERE country_id = ? AND week_key = ? AND claimed = 0');
            $geng->execute([$wo['id'], $zhou]);
            if ($geng->rowCount() !== 1) {
                return $this->jie(false, 'yi', '本周城战奖励已经领取过了。');
            }
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', '城战胜利奖励已领取：城镇资源礼包x20、财气防具宝石召唤箱x20、金豆x2000。', $wo['id']);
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

    /** @return array<string,mixed>|null */
    private function wo(PDO $db, int $playerId): ?array
    {
        $cha = $db->prepare('SELECT country_id FROM country_member WHERE player_id = ?');
        $cha->execute([$playerId]);
        $cid = $cha->fetchColumn();
        if ($cid === false) {
            return null;
        }
        $guo = $this->suoGuo($db, (int) $cid);
        if ($guo === null) {
            return null;
        }
        $cheng = $this->chengYuan($db, $playerId);
        if ($cheng === null || (int) $cheng['country_id'] !== (int) $guo['id']) {
            return null;
        }
        $guo['role'] = (string) $cheng['role'];

        return $guo;
    }

    /** @return array<string,mixed>|null */
    private function suoGuo(PDO $db, int $guoId): ?array
    {
        $cha = $db->prepare('SELECT * FROM country_nation WHERE id = ? FOR UPDATE');
        $cha->execute([$guoId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @return array<string,mixed>|null */
    private function chengYuan(PDO $db, int $playerId): ?array
    {
        $cha = $db->prepare('SELECT player_id, country_id, role FROM country_member WHERE player_id = ? FOR UPDATE');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** 整理国名。已经有同名国家时返回 null，调用方不得扣令牌。 */
    private function guoMing(PDO $db, int $playerId, string $ming): ?string
    {
        $ming = trim($ming);
        if ($ming === '') {
            $ming = $this->wanJiaMing($db, $playerId) . '国';
        }
        $ming = preg_replace('/[^\x{4e00}-\x{9fa5}A-Za-z0-9]/u', '', $ming) ?? '';
        if ($ming === '') {
            $ming = '无名国';
        }
        if (function_exists('mb_substr')) {
            $ming = mb_substr($ming, 0, 12, 'UTF-8');
        } elseif (strlen($ming) > 32) {
            $ming = substr($ming, 0, 32);
        }
        $cha = $db->prepare('SELECT id FROM country_nation WHERE name = ?');
        $cha->execute([$ming]);
        if ($cha->fetchColumn() !== false) {
            return null;
        }

        return $ming;
    }

    public static function jueSe(string $role): string
    {
        if ($role === 'monarch') {
            return '君主';
        }
        if ($role === 'vice') {
            return '副君主';
        }
        if ($role === 'legion') {
            return '军团长';
        }

        return '国民';
    }

    /** @return array<string,mixed>|null */
    public function kan(int $playerId): ?array
    {
        $cha = $this->dai->lianJie()->prepare(
            'SELECT n.*, m.role FROM country_member m INNER JOIN country_nation n ON n.id = m.country_id WHERE m.player_id = ?'
        );
        $cha->execute([$playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @return list<array<string,mixed>> */
    public function lieBiao(): array
    {
        $cha = $this->dai->lianJie()->query(
            'SELECT n.id, n.name, n.level, COUNT(m.player_id) AS ren
             FROM country_nation n LEFT JOIN country_member m ON m.country_id = n.id
             GROUP BY n.id, n.name, n.level ORDER BY n.id'
        );
        if ($cha === false) {
            return [];
        }
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (is_array($hang)) {
                $lie[] = $hang;
            }
        }

        return $lie;
    }

    /** @return list<array<string,mixed>> */
    public function chengYuanMen(int $guoId): array
    {
        $cha = $this->dai->lianJie()->prepare(
            'SELECT m.player_id, m.role, p.name, p.level
             FROM country_member m LEFT JOIN player_char p ON p.player_id = m.player_id
             WHERE m.country_id = ? ORDER BY m.joined_at'
        );
        $cha->execute([$guoId]);
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (is_array($hang)) {
                $lie[] = $hang;
            }
        }

        return $lie;
    }

    /** @return list<array<string,mixed>> */
    public function chengChi(): array
    {
        $cha = $this->dai->lianJie()->query(
            'SELECT c.id, c.name, c.weekday, c.owner_country_id, c.last_week, n.name AS owner_name
             FROM country_war_city c LEFT JOIN country_nation n ON n.id = c.owner_country_id
             ORDER BY c.id'
        );
        if ($cha === false) {
            return [];
        }
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (is_array($hang)) {
                $lie[] = $hang;
            }
        }

        return $lie;
    }

    public function shuWu(int $playerId, int $itemId): int
    {
        return $this->shuWuNei($this->dai->lianJie(), $playerId, $itemId);
    }

    public function yinLiang(int $playerId): string
    {
        $cha = $this->dai->lianJie()->prepare('SELECT bbyl FROM all_yl WHERE wjid = ?');
        $cha->execute([$playerId]);
        $v = $cha->fetchColumn();
        if (!is_string($v) && !is_numeric($v)) {
            return '0';
        }
        $s = ltrim(preg_replace('/\D/', '', (string) $v) ?? '', '0');

        return $s === '' ? '0' : $s;
    }

    private function shuWuNei(PDO $db, int $playerId, int $itemId): int
    {
        $cha = $db->prepare(
            "SELECT COALESCE(SUM(qty), 0) FROM player_item WHERE player_id = ? AND location = 'bag' AND item_id = ? AND locked = 0"
        );
        $cha->execute([$playerId, $itemId]);

        return (int) $cha->fetchColumn();
    }

    private function wanJiaMing(PDO $db, int $playerId): string
    {
        $cha = $db->prepare('SELECT username FROM all_zt WHERE wjid = ?');
        $cha->execute([$playerId]);
        $ming = $cha->fetchColumn();
        if (is_string($ming) && $ming !== '') {
            return $ming;
        }

        return '玩家' . $playerId;
    }

    private function guoMingById(PDO $db, int $guoId): string
    {
        $cha = $db->prepare('SELECT name FROM country_nation WHERE id = ?');
        $cha->execute([$guoId]);
        $ming = $cha->fetchColumn();

        return is_string($ming) && $ming !== '' ? $ming : ('国家' . $guoId);
    }

    private function yingZi(PDO $db, int $playerId, int $guoId, string $ming): void
    {
        $db->prepare('UPDATE all_zt SET bpid = ?, bpmz = ? WHERE wjid = ?')->execute([$guoId, $ming, $playerId]);
        $db->prepare(
            'INSERT INTO player_char (player_id, country_id, country) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE country_id = VALUES(country_id), country = VALUES(country)'
        )->execute([$playerId, $guoId, $ming]);
    }

    /** @param array<string,mixed> $tai */
    private function jiFen(PDO $db, int $chengId, string $zhou, array $tai): void
    {
        if ((int) ($tai['staff_pid'] ?? 0) <= 0 || (int) ($tai['staff_country_id'] ?? 0) <= 0) {
            return;
        }
        $qi = (string) ($tai['staff_since'] ?? '');
        if ($qi === '') {
            return;
        }
        $jieShu = strtotime(date('Y-m-d 21:00:00'));
        if ($jieShu === false) {
            return;
        }
        $dao = min(time(), $jieShu);
        $shangCi = (string) ($tai['last_tick'] ?? '');
        $cong = strtotime($shangCi !== '' ? $shangCi : $qi);
        if ($cong === false) {
            $cong = $dao;
        }
        if ($dao <= $cong) {
            return;
        }
        $fen = ($dao - $cong) * 10;
        $ke = date('Y-m-d H:i:s', $dao);
        $db->prepare(
            'INSERT INTO country_war_score (city_id, week_key, country_id, score, updated_at) VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE score = score + ?, updated_at = ?'
        )->execute([$chengId, $zhou, (int) $tai['staff_country_id'], $fen, $ke, $fen, $ke]);
        $db->prepare('UPDATE country_war_state SET last_tick = ? WHERE city_id = ? AND week_key = ?')
            ->execute([$ke, $chengId, $zhou]);
    }

    private function shuaZt(int $playerId, int $guoId, string $ming): void
    {
        if (!class_exists(\iniFile::class, false) || !class_exists(\DbIniStore::class, false)) {
            return;
        }
        $wen = 'ache/' . $playerId . '/zt.ini';
        if (!\DbIniStore::fileExists($wen)) {
            return;
        }
        try {
            $ini = new \iniFile($wen);
            $ini->updItem('玩家信息', ['帮派id' => $guoId, '帮派名字' => $ming]);
        } catch (Throwable) {
        }
    }

    private function jiaSuo(PDO $db, string $ming): bool
    {
        $cha = $db->prepare('SELECT GET_LOCK(?, 5)');
        $cha->execute([$ming]);

        return (int) $cha->fetchColumn() === 1;
    }

    private function fangSuo(PDO $db, string $ming): void
    {
        $db->prepare('SELECT RELEASE_LOCK(?)')->execute([$ming]);
    }

    /** 攻城把门打开。boss 页只负责战斗标记，城门状态写在这一笔里。 */
    public function poMen(int $playerId, string $men): CangJieguo
    {
        $lie = $men === 'main' ? 'gate_main' : 'gate_mid';

        return $this->zuo($playerId, function (BagService $dai) use ($lie): CangJieguo {
            $db = $dai->lianJie();
            $cheng = $db->prepare('SELECT * FROM country_war_city WHERE weekday = ? ORDER BY id LIMIT 1 FOR UPDATE');
            $cheng->execute([(int) date('N')]);
            $hang = $cheng->fetch();
            if (!is_array($hang)) {
                return $this->jie(false, 'wu', '今天没有攻城，城门没有改。');
            }
            if (self::zhanTai((int) $hang['weekday']) !== 'battle') {
                return $this->jie(false, 'shi', '现在不是攻城时间，城门没有改。');
            }
            $zhou = self::zhouJian();
            $db->prepare(
                'INSERT INTO country_war_state (city_id, week_key) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE city_id = city_id'
            )->execute([(int) $hang['id'], $zhou]);
            $tai = $db->prepare('SELECT gate_mid, gate_main FROM country_war_state WHERE city_id = ? AND week_key = ? FOR UPDATE');
            $tai->execute([(int) $hang['id'], $zhou]);
            $zhuang = $tai->fetch();
            if (!is_array($zhuang)) {
                return $this->jie(false, 'mang', '城门状态没有写成。');
            }
            if ($lie === 'gate_main' && (int) $zhuang['gate_mid'] !== 1) {
                return $this->jie(false, 'xu', '中门还没打开，大门没有改。');
            }
            $db->prepare('UPDATE country_war_state SET ' . $lie . ' = 1 WHERE city_id = ? AND week_key = ?')
                ->execute([(int) $hang['id'], $zhou]);
            $dai->tiJiaoWu();

            return $this->jie(true, 'ok', ($lie === 'gate_main' ? '大门' : '中门') . '已记入攻城。', (int) $hang['id']);
        });
    }

    /** 攻城地图里击杀敌对玩家，国家积分 +10。不在战场上什么都不写。 */
    public function jiSha(int $sheng, int $bai): CangJieguo
    {
        $kong = $this->jie(false, 'wai', '');
        if ($sheng <= 0 || $bai <= 0 || $sheng === $bai) {
            return $kong;
        }
        $a = $this->diTu($sheng);
        $c = $this->diTu($bai);
        if ($a[0] !== 74 || $c[0] !== 74) {
            return $kong;
        }
        $ren = array_values(array_unique([$sheng, $bai]));
        sort($ren);
        $na = [];
        foreach ($ren as $id) {
            if (!$this->dai->suoWan($id)) {
                foreach ($na as $yi) {
                    $this->dai->jieWan($yi);
                }

                return $this->jie(false, 'mang', '系统繁忙，积分没有加上。');
            }
            $na[] = $id;
        }
        try {
            $this->dai->kaiShiWu();
            $db = $this->dai->lianJie();
            $cheng = $db->prepare('SELECT * FROM country_war_city WHERE weekday = ? ORDER BY id LIMIT 1 FOR UPDATE');
            $cheng->execute([(int) date('N')]);
            $hang = $cheng->fetch();
            if (!is_array($hang) || self::zhanTai((int) $hang['weekday']) !== 'battle') {
                return $kong;
            }
            $guo = [];
            $chaYuan = $db->prepare('SELECT country_id FROM country_member WHERE player_id = ? FOR UPDATE');
            foreach ($ren as $id) {
                $chaYuan->execute([$id]);
                $guo[$id] = (int) $chaYuan->fetchColumn();
            }
            if ($guo[$sheng] <= 0 || $guo[$bai] <= 0 || $guo[$sheng] === $guo[$bai]) {
                return $kong;
            }
            $zhou = self::zhouJian();
            $db->prepare(
                'INSERT INTO country_war_score (city_id, week_key, country_id, score, updated_at)
                 VALUES (?, ?, ?, 10, ?)
                 ON DUPLICATE KEY UPDATE score = score + 10, updated_at = VALUES(updated_at)'
            )->execute([(int) $hang['id'], $zhou, $guo[$sheng], date('Y-m-d H:i:s')]);
            $this->dai->tiJiaoWu();

            return $this->jie(true, 'ok', '击杀敌对玩家，国家积分+10。', (int) $hang['id']);
        } catch (Throwable) {
            $this->dai->cheHuiWu();

            return $this->jie(false, 'mang', '系统繁忙，积分没有加上。');
        } finally {
            if ($this->dai->lianJie()->inTransaction()) {
                $this->dai->cheHuiWu();
            }
            foreach ($na as $id) {
                $this->dai->jieWan($id);
            }
        }
    }

    /** @return array{0:int,1:int} */
    private function diTu(int $playerId): array
    {
        if (!class_exists(\iniFile::class, false)) {
            return [0, 0];
        }
        $wen = 'ache/' . $playerId . '/user.ini';
        if (class_exists(\DbIniStore::class, false) && !\DbIniStore::fileExists($wen)) {
            return [0, 0];
        }
        try {
            $ini = new \iniFile($wen);

            return [(int) $ini->getItem('地图坐标', 'x'), (int) $ini->getItem('地图坐标', 'y')];
        } catch (Throwable) {
            return [0, 0];
        }
    }

    private function jie(bool $ok, string $ma, string $wen, int $bian = 0): CangJieguo
    {
        return new CangJieguo($ok, $ma, $wen, $bian);
    }
}

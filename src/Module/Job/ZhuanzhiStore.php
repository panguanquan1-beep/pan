<?php

declare(strict_types=1);

namespace Hxxy\Module\Job;

use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use Throwable;

/**
 * 39 级和 79 级转职里会改人物的那几笔。
 * 冰晶、属性加成和等级写在背包锁的同一笔事务里。没扣成就不加属性。
 */
final class ZhuanzhiStore
{
    public const BING = 9805;

    public function __construct(private readonly BagService $dai)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    public function wan39(int $playerId): JobJieguo
    {
        return $this->wan($playerId, 1, 20, 1110, false);
    }

    public function wan79(int $playerId): JobJieguo
    {
        return $this->wan($playerId, 2, 7, 9111, true);
    }

    public function kouBing(int $playerId): JobJieguo
    {
        return $this->suo($playerId, function () use ($playerId): JobJieguo {
            return $this->wu(function () use ($playerId): JobJieguo {
                if ((int) $this->zhi($playerId, 'zz79') !== 6 || $this->zhi($playerId, 'zz79_ice_asked') !== '1') {
                    return $this->cuo('error', ['现在还不能交冰晶，冰晶没有扣除。']);
                }
                if (!$this->dai->kouWuPin($playerId, self::BING, '2', 'zhuanzhi')) {
                    return $this->cuo('error', ['冰晶不够，没有扣除。']);
                }
                $this->xie($playerId, 'zz79', '7');

                return $this->cheng('ok', ['失去【冰晶】x2']);
            });
        });
    }

    public function ji39(int $playerId, int $monsterId): JobJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $monsterId): JobJieguo {
            return $this->wu(function () use ($playerId, $monsterId): JobJieguo {
                $s = (int) $this->zhi($playerId, 'zz39');
                if ($monsterId === 90030 && $s === 6) {
                    $this->xie($playerId, 'zz39', '7');

                    return $this->cheng('ok', ['任务:传令官(1/1)']);
                }
                if ($monsterId === 90031 && $s === 17) {
                    $this->xie($playerId, 'zz39', '18');

                    return $this->cheng('ok', ['任务:【双头海龙】(虚弱)(1/1)']);
                }

                return $this->cheng('ok', []);
            });
        });
    }

    public function ji79(int $playerId, int $monsterId, int $dtx): JobJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $monsterId, $dtx): JobJieguo {
            return $this->wu(function () use ($playerId, $monsterId, $dtx): JobJieguo {
                $s = (int) $this->zhi($playerId, 'zz79');
                $hang = [];
                $ming = $this->guaiMing($monsterId);
                $chun = str_replace(['*', '【', '】'], '', $ming);
                if ($s === 2 || $s === 3) {
                    $lian = $monsterId === 414 || $monsterId === 415 || $ming === '雪莲精' || $ming === '【雪莲精】' || $chun === '雪莲精';
                    $bao = $monsterId === 416 || $ming === '雪豹' || $chun === '雪豹';
                    if ($dtx === 44 && $lian) {
                        $n = min(5, (int) $this->zhi($playerId, 'zz79_lj') + 1);
                        $this->xie($playerId, 'zz79_lj', (string) $n);
                        $hang[] = '任务:雪莲精(' . $n . '/5)';
                    } elseif ($dtx === 43 && $bao) {
                        $n = min(5, (int) $this->zhi($playerId, 'zz79_sb') + 1);
                        $this->xie($playerId, 'zz79_sb', (string) $n);
                        $hang[] = '任务:雪豹(' . $n . '/5)';
                    }
                    if ($s === 2 && (int) $this->zhi($playerId, 'zz79_lj') >= 5 && (int) $this->zhi($playerId, 'zz79_sb') >= 5) {
                        $this->xie($playerId, 'zz79', '3');
                    }
                }
                if ($s === 4) {
                    $wei = $monsterId === 90032 ? 1 : ($monsterId === 90033 ? 2 : ($monsterId === 90034 ? 4 : 0));
                    if ($wei !== 0) {
                        $yan = (int) $this->zhi($playerId, 'zz79_my');
                        if (($yan & $wei) === 0) {
                            $yan |= $wei;
                            $this->xie($playerId, 'zz79_my', (string) $yan);
                            $biao = $monsterId === 90032 ? '【梦魇(雷)】' : ($monsterId === 90033 ? '【梦魇(火)】' : '【梦魇(冰)】');
                            $hang[] = '任务:' . $biao . '(1/1)';
                            if ($yan === 7) {
                                $this->xie($playerId, 'zz79', '5');
                            }
                        }
                    }
                }

                return $this->cheng('ok', $hang);
            });
        });
    }

    private function wan(int $playerId, int $dang, int $jieDuan, int $renWu, bool $sheng): JobJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $dang, $jieDuan, $renWu, $sheng): JobJieguo {
            return $this->wu(function () use ($playerId, $dang, $jieDuan, $renWu, $sheng): JobJieguo {
                $ren = $this->ren($playerId);
                if ($ren === null) {
                    return $this->cuo('wu', ['角色不存在。']);
                }
                $yi = (int) $this->zhi($playerId, 'zhuanzhi');
                $duan = (int) $this->zhi($playerId, $dang === 1 ? 'zz39' : 'zz79');
                if ($yi >= $dang || $duan === 99) {
                    return $this->cheng('already', ['你已经完成这次转职了，属性没有再加。']);
                }
                if ($duan !== $jieDuan) {
                    return $this->cuo('error', ['还没做到这一步，属性没有加。']);
                }
                if ($dang === 2 && $yi < 1) {
                    return $this->cuo('error', ['要先完成 39 级转职。']);
                }
                $biao = $this->biao((int) $ren['menpai'], $dang);
                if ($biao === null) {
                    return $this->cuo('error', ['这个门派还不能转职。']);
                }
                if ((int) $ren['level'] < (int) $biao['min_level']) {
                    return $this->cuo('error', ['等级还不够，属性没有加。']);
                }
                $db = $this->dai->lianJie();
                foreach (['hp' => 'bonus_hp', 'atk' => 'bonus_atk', 'def' => 'bonus_def', 'matk' => 'bonus_matk'] as $k => $lie) {
                    $v = (int) $biao[$lie];
                    if ($v === 0) {
                        continue;
                    }
                    $db->prepare('INSERT INTO player_stat_bonus (player_id, attr_key, value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = value + VALUES(value)')
                        ->execute([$playerId, $k, $v]);
                }
                $this->xie($playerId, $dang === 1 ? 'zz39' : 'zz79', '99');
                $this->xie($playerId, 'zhuanzhi', (string) $dang);
                $db->prepare("UPDATE player_quest SET state = 'done', done_at = NOW() WHERE player_id = ? AND quest_id = ?")
                    ->execute([$playerId, $renWu]);
                $hou = ['level' => 0, 'exp' => '', 'bag' => 0, 'zhuan' => $dang];
                $jia = '';
                if ($sheng) {
                    $shengJi = $this->shengYi($playerId, $ren);
                    if ($shengJi !== null) {
                        $hou = $shengJi;
                        $jia = '等级+1';
                    }
                }
                $wen = str_replace('{name}', (string) $ren['name'], (string) $biao['done_text']);
                $hang = [];
                foreach (preg_split("/\r\n|\n/", $wen) ?: [] as $line) {
                    if ($line !== '') {
                        $hang[] = $line;
                    }
                }
                if ($jia !== '') {
                    $hang[] = $jia;
                }

                return new JobJieguo(true, 'ok', $hang, $hou);
            });
        });
    }

    /** @param array<string,mixed> $ren @return array{level:int,exp:string,bag:int,zhuan:int}|null */
    private function shengYi(int $playerId, array $ren): ?array
    {
        $db = $this->dai->lianJie();
        $cha = $db->prepare('SELECT z.dj AS legacy_level, z.bbrl, pc.level, pc.exp FROM all_zt z INNER JOIN player_char pc ON pc.player_id = z.wjid WHERE z.wjid = ? LIMIT 1 FOR UPDATE');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return null;
        }
        $level = max(1, (int) $hang['legacy_level'], (int) $hang['level'], (int) $ren['level']);
        if ($level >= 99) {
            return null;
        }
        $level++;
        $bag = (int) $hang['bbrl'] + 50;
        $zui = 1000000 + 50 * ($level - 1);
        if ($bag < $zui) {
            $bag = $zui;
        }
        $exp = (string) $hang['exp'];
        $db->prepare('UPDATE player_char SET level = ?, exp = ? WHERE player_id = ?')->execute([$level, $exp, $playerId]);
        $db->prepare('UPDATE all_zt SET dj = ?, bbrl = ? WHERE wjid = ?')->execute([$level, $bag, $playerId]);

        return ['level' => $level, 'exp' => $exp, 'bag' => $bag, 'zhuan' => 2];
    }

    /**
     * 阶段必须还是 $yuan 才发奖并改成 $xin。背包满或物品不够，阶段不动。
     *
     * @param list<array{0:int,1:int,2:string}> $gei
     * @param list<array{0:int,1:int,2:string}> $kou
     */
    public function tuiJin(int $playerId, string $jian, int $yuan, int $xin, int $jingYan = 0, int $yin = 0, array $gei = [], array $kou = [], int $renWu = 0): JobJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $jian, $yuan, $xin, $jingYan, $yin, $gei, $kou, $renWu): JobJieguo {
            return $this->wu(function () use ($playerId, $jian, $yuan, $xin, $jingYan, $yin, $gei, $kou, $renWu): JobJieguo {
                if ((int) $this->zhi($playerId, $jian) !== $yuan) {
                    return $this->cuo('already', ['这一步已经做过了，奖励没有再发。']);
                }
                $hang = [];
                $hou = null;
                foreach ($kou as $it) {
                    if (!$this->dai->kouWuPin($playerId, (int) $it[0], (string) (int) $it[1], 'zhuanzhi')) {
                        return $this->cuo('error', [$it[2] . '不够，这一步没有完成。']);
                    }
                    $hang[] = '失去' . $it[2] . 'x' . (int) $it[1];
                }
                if ($jingYan > 0) {
                    $r = $this->dai->faJingYan($playerId, (string) $jingYan);
                    if (!$r['ok']) {
                        return $this->cuo('error', ['经验没有加上，这一步没有完成。']);
                    }
                    $hang[] = '经验+' . $jingYan;
                    if ((int) $r['up'] > 0) {
                        $hang[] = '恭喜你！升级了（目前等级：' . (int) $r['up'] . '级）';
                    }
                    if ((int) $r['level'] > 0) {
                        $hou = ['level' => (int) $r['level'], 'exp' => (string) $r['exp'], 'bag' => (int) $r['bag'], 'zhuan' => 0];
                    }
                }
                if ($yin > 0 && !$this->dai->faYinLiang($playerId, (string) $yin)) {
                    return $this->cuo('error', ['银两没有加上，这一步没有完成。']);
                }
                if ($yin > 0) {
                    $hang[] = '银两+' . $yin;
                }
                foreach ($gei as $it) {
                    $fang = $this->faId($playerId, (int) $it[0], (int) $it[1]);
                    if ($fang !== 'ok') {
                        return $this->cuo('man', ['背包放不下，' . $it[2] . '没有发放。']);
                    }
                    $hang[] = '得到' . $it[2] . 'x' . (int) $it[1];
                }
                if ($renWu > 0) {
                    $this->dai->lianJie()->prepare(
                        "INSERT INTO player_quest (player_id, quest_id, state, progress, done_at) VALUES (?, ?, 'active', 0, NULL)
                         ON DUPLICATE KEY UPDATE state = 'active', done_at = NULL"
                    )->execute([$playerId, $renWu]);
                }
                $this->xie($playerId, $jian, (string) $xin);

                return new JobJieguo(true, 'ok', $hang, $hou);
            });
        });
    }

    /** 四处水源。石头和结晶在同一笔里交换，四处集齐才进入下一阶段。 */
    public function quShui(int $playerId, int $bit): JobJieguo
    {
        return $this->suo($playerId, function () use ($playerId, $bit): JobJieguo {
            return $this->wu(function () use ($playerId, $bit): JobJieguo {
                if ((int) $this->zhi($playerId, 'zz39') !== 13) {
                    return $this->cuo('already', ['这一处已经取过了，结晶没有再发。']);
                }
                $mask = (int) $this->zhi($playerId, 'zz39_src');
                if (($mask & $bit) !== 0) {
                    return $this->cuo('already', ['这一处已经取过了，结晶没有再发。']);
                }
                if (!$this->dai->kouWuPin($playerId, 9800, '1', 'zhuanzhi')) {
                    return $this->cuo('error', ['你身上没有〖妖气石〗！']);
                }
                if ($this->faId($playerId, 9801, 1) !== 'ok') {
                    return $this->cuo('man', ['背包放不下，结晶没有发放。']);
                }
                $mask |= $bit;
                $this->xie($playerId, 'zz39_src', (string) $mask);
                $this->xie($playerId, 'zz39_wsc', '1');
                if ($mask === 15) {
                    $this->xie($playerId, 'zz39', '14');
                    $this->xie($playerId, 'zz39_jdy', '1');
                }

                return $this->cheng($mask === 15 ? 'qi' : 'ok', ['失去〖妖气石〗x1', '得到妖气的结晶x1']);
            });
        });
    }

    private function faId(int $playerId, int $itemId, int $shu): string
    {
        if ($itemId <= 0 || $shu <= 0) {
            return 'wu';
        }
        $cha = $this->dai->lianJie()->prepare('SELECT weight FROM item_def WHERE id = ?');
        $cha->execute([$itemId]);
        $zhong = (int) $cha->fetchColumn();
        if ($zhong > 0 && $this->dai->fuZhongBuGou($playerId, (string) ($zhong * $shu))) {
            return 'man';
        }

        return $this->dai->faDaoJu($playerId, $itemId, (string) $shu, 'zhuanzhi');
    }

    /** @param callable():JobJieguo $ban */
    private function suo(int $playerId, callable $ban): JobJieguo
    {
        if (!IdService::isValidPlayerId($playerId)) {
            return $this->cuo('wu', ['玩家不正确。']);
        }
        if (!$this->dai->suoWan($playerId)) {
            return $this->cuo('mang', ['系统繁忙，请稍后再试。']);
        }
        try {
            $jie = $ban();
            if ($jie->ok) {
                $this->xieZhuan($playerId, $jie);
            }

            return $jie;
        } catch (Throwable) {
            $this->dai->cheHuiWu();

            return $this->cuo('mang', ['系统繁忙，请稍后再试。']);
        } finally {
            $this->dai->jieWan($playerId);
        }
    }

    /** @param callable():JobJieguo $ban */
    private function wu(callable $ban): JobJieguo
    {
        $this->dai->kaiShiWu();
        try {
            $jie = $ban();
            if (!$jie->ok) {
                $this->dai->cheHuiWu();

                return new JobJieguo(false, $jie->ma, $jie->hang);
            }
            $this->dai->tiJiaoWu();

            return $jie;
        } catch (Throwable) {
            $this->dai->cheHuiWu();

            return $this->cuo('mang', ['系统繁忙，请稍后再试。']);
        }
    }

    private function xieZhuan(int $playerId, JobJieguo $jie): void
    {
        if ($jie->hou === null) {
            return;
        }
        $zhuan = (int) $jie->hou['zhuan'];
        $level = (int) $jie->hou['level'];
        if ($zhuan <= 0 && $level <= 0) {
            return;
        }
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false)) {
            return;
        }
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!\DbIniStore::fileExists($wenjian)) {
            return;
        }
        $gai = [];
        if ($zhuan > 0) {
            $gai['转职'] = $zhuan;
        }
        if ($level > 0) {
            $gai['等级'] = $level;
            $gai['经验'] = (string) $jie->hou['exp'];
            $gai['背包容量'] = (int) $jie->hou['bag'];
        }
        (new \iniFile($wenjian))->updItem('玩家信息', $gai);
        \DbIniStore::unlinkPath('ache/' . $playerId . '/ztt.ini');
    }

    /** @return array<string,mixed>|null */
    private function ren(int $playerId): ?array
    {
        $cha = $this->dai->lianJie()->prepare('SELECT name, menpai, level, exp FROM player_char WHERE player_id = ? LIMIT 1 FOR UPDATE');
        $cha->execute([$playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @return array<string,mixed>|null */
    private function biao(int $men, int $dang): ?array
    {
        $cha = $this->dai->lianJie()->prepare('SELECT * FROM zhuanzhi_def WHERE mp = ? AND zz = ? AND enabled = 1 LIMIT 1');
        $cha->execute([$men, $dang]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    private function guaiMing(int $monsterId): string
    {
        $cha = $this->dai->lianJie()->prepare('SELECT name FROM monster_def WHERE id = ? LIMIT 1');
        $cha->execute([$monsterId]);
        $ming = $cha->fetchColumn();

        return $ming === false ? '' : (string) $ming;
    }

    private function zhi(int $playerId, string $k): string
    {
        $db = $this->dai->lianJie();
        $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
            ->execute([$playerId, $k, '']);
        $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? FOR UPDATE');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return $v === false || $v === null ? '' : (string) $v;
    }

    private function xie(int $playerId, string $k, string $v): void
    {
        $this->zhi($playerId, $k);
        $this->dai->lianJie()->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?')->execute([$v, $playerId, $k]);
    }

    /** @param list<string> $hang */
    private function cheng(string $ma, array $hang): JobJieguo
    {
        return new JobJieguo(true, $ma, $hang);
    }

    /** @param list<string> $hang */
    private function cuo(string $ma, array $hang): JobJieguo
    {
        return new JobJieguo(false, $ma, $hang);
    }
}

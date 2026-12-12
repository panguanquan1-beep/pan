<?php

declare(strict_types=1);

namespace Hxxy\Player;

use Hxxy\Config\AppConfig;
use Hxxy\Module\Combat\BattleService;
use Hxxy\Module\Skill\SkillService;
use Throwable;

/**
 * 物品详情、使用、丢弃。页面只拿这里算好的结果去画。
 *
 * 同一次点击先拿玩家锁，再开事务：先拦四档次数和堆叠溢出，再扣物品、改银两、加经验。
 * 任何一步失败都整笔回滚，物品还在背包里。
 */
trait BagDongzuo
{
    private bool $quXiao = false;

    /** 上次把列改宽失败时的数据库原文，领奖页要能看见。 */
    private string $kuanCuo = '';

    /**
     * 领奖写到的列。报错里点了名，就改成装得下的类型再试一次。
     * 第三项为真时，缺这列就补上。
     *
     * @var array<string,array{0:string,1:string,2:bool}>
     */
    private const LIE_XIU = [
        'exp' => ['player_char', 'DECIMAL(30,0) NOT NULL DEFAULT 0', true],
        'silver_bag' => ['player_char', 'DECIMAL(30,0) NOT NULL DEFAULT 0', true],
        'silver_wh' => ['player_char', 'DECIMAL(30,0) NOT NULL DEFAULT 0', true],
        'level' => ['player_char', 'INT NOT NULL DEFAULT 1', false],
        'dj' => ['all_zt', 'INT NOT NULL DEFAULT 1', false],
        'bbrl' => ['all_zt', 'BIGINT NOT NULL DEFAULT 0', false],
        'bbyl' => ['all_yl', 'DECIMAL(30,0) NOT NULL DEFAULT 0', false],
        'ckyl' => ['all_yl', 'DECIMAL(30,0) NOT NULL DEFAULT 0', false],
        'swzz' => ['xy_player_sw', 'BIGINT NOT NULL DEFAULT 0', true],
        'k' => ['player_kv', 'VARCHAR(64) NOT NULL', false],
        'v' => ['player_kv', 'TEXT NULL', false],
        'qty' => ['player_item', 'BIGINT UNSIGNED NOT NULL DEFAULT 1', false],
        'delta' => ['item_log', 'BIGINT NOT NULL DEFAULT 0', true],
        'qty_after' => ['item_log', 'BIGINT NOT NULL DEFAULT 0', true],
        'operator' => ['item_log', "VARCHAR(64) NOT NULL DEFAULT ''", true],
        'reason' => ['item_log', "VARCHAR(255) NOT NULL DEFAULT ''", true],
        'player_item_id' => ['item_log', 'INT NOT NULL DEFAULT 0', true],
        'holes' => ['player_item', 'INT NOT NULL DEFAULT 0', true],
        'max_holes' => ['player_item', 'INT NOT NULL DEFAULT 0', true],
        'bound' => ['player_item', 'TINYINT NOT NULL DEFAULT 0', true],
    ];

    /** @var array<string,mixed> */
    private array $hou = [];

    /** @var list<string> */
    private const ZIJI = ['heal', 'gift', 'stat_bonus', 'add_hp', 'item_hp', 'return_town', 'reduce_emz', 'battle_regen', 'learn_skill'];

    /** @var array<string,string> */
    private const SHU_MING = [
        'hp' => 'HP', 'mp' => 'MP', 'atk' => '攻击', 'def' => '防御', 'matk' => '魔攻',
        'ind_atk' => '独立攻击', 'ind_def' => '独立防御',
        'crit_dmg' => '爆伤增幅', 'crit_rate' => '暴击几率', 'dodge_rate' => '闪避几率',
        'hit_rate' => '命中几率', 'crit_resist' => '抗暴击率', 'lifesteal' => '吸血',
        'stun_rate' => '击晕几率', 'stun_resist' => '抗晕几率', 'freeze_rate' => '冰冻几率',
        'paralyze_rate' => '麻痹几率', 'paralyze_resist' => '抗麻痹几率',
        'atk_ice' => '攻击元素冰', 'atk_fire' => '攻击元素火', 'atk_thunder' => '攻击元素雷',
        'def_ice' => '防御元素冰', 'def_fire' => '防御元素火', 'def_thunder' => '防御元素雷',
    ];

    /** @var list<string> */
    private const JIA_CHENG = ['hp', 'atk', 'def', 'matk'];

    /**
     * 使用背包里的一格。装备会穿上，自选礼包没选定就只返回候选项。
     */
    public function useItem(int $playerId, int $rowId, int $pickId = 0, int $category = 0): UseJieguo
    {
        $this->quXiao = false;
        $this->hou = [];
        if (!IdService::isValidPlayerId($playerId) || $rowId <= 0) {
            return new UseJieguo('物品不存在！<br/>');
        }
        if (!$this->suo($playerId)) {
            return new UseJieguo('系统繁忙，请稍后再试！<br/>');
        }
        try {
            return $this->yongNei($playerId, $rowId, $pickId, $category);
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            error_log('useItem: ' . $e->getMessage());

            return new UseJieguo('使用失败！<br/>', 701, $category);
        } finally {
            $this->jiesuo($playerId);
        }
    }

    /**
     * 丢弃。第一次只发确认令牌，带对令牌的下一次才扣数量。令牌十分钟、只用一次。
     *
     * @param array<string,mixed> $get
     */
    public function dropItem(int $playerId, int $rowId, bool $all, array $get): DropJieguo
    {
        $kong = new DropJieguo('物品不存在！<br/>', false, '', $all, $rowId, '', '0');
        if (!IdService::isValidPlayerId($playerId) || $rowId <= 0) {
            return $kong;
        }
        if (!$this->suo($playerId)) {
            return new DropJieguo('系统繁忙，请稍后再试！<br/>', false, '', $all, $rowId, '', '0');
        }
        try {
            $hang = $this->hang($playerId, $rowId, false);
            if ($hang === null || (string) $hang['location'] !== 'bag') {
                return $kong;
            }
            if ((int) $hang['locked'] === 1) {
                return new DropJieguo('物品已上锁，不能丢弃！<br/>', false, '', $all, $rowId, '', '0');
            }
            if ((int) $hang['can_drop'] !== 1) {
                return new DropJieguo('该物品不能丢弃！<br/>', false, '', $all, $rowId, '', '0');
            }
            $ming = $this->mingHtml($hang);
            $liang = $all ? $this->shu((string) $hang['qty']) : '1';
            $queRen = isset($get['confirm']) && (string) $get['confirm'] === '1';
            if (!$queRen) {
                return new DropJieguo('', true, $this->faLing($playerId), $all, (int) $hang['id'], $ming, $liang);
            }
            $token = isset($get['token']) ? (string) $get['token'] : '';
            if (!$this->yongLing($playerId, $token)) {
                return new DropJieguo('<font color="red">本次丢弃确认已失效，请返回物品详情重新操作。</font><br/>', false, '', $all, (int) $hang['id'], $ming, $liang);
            }
            $this->youxi->beginTransaction();
            $sheng = $this->kou($playerId, (int) $hang['id'], $liang, $all ? 'drop_all' : 'drop');
            if ($sheng === false) {
                $this->youxi->rollBack();

                return new DropJieguo('丢弃失败！<br/>', false, '', $all, (int) $hang['id'], $ming, $liang);
            }
            $this->youxi->commit();

            return new DropJieguo('你丢弃了' . $ming . 'x' . $liang . '！<br/>', false, '', $all, (int) $hang['id'], $ming, $liang);
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            error_log('dropItem: ' . $e->getMessage());

            return new DropJieguo('丢弃失败！<br/>', false, '', $all, $rowId, '', '0');
        } finally {
            $this->jiesuo($playerId);
        }
    }

    /**
     * 详情页要的那一格。背包里孔数低于记录时，先把孔补回去。
     *
     * @param array<string,mixed> $get
     */
    public function xiangqing(int $playerId, int $rowId, array $get): ItemXiang
    {
        if (!IdService::isValidPlayerId($playerId) || $rowId <= 0) {
            return new ItemXiang();
        }
        \ItemDb::ensureTianGongBatch();
        $fromWh = isset($get['whfrom']) && (int) $get['whfrom'] === 726;
        $fromDep = isset($get['whfrom']) && (int) $get['whfrom'] === 727;
        $hang = $this->hang($playerId, $rowId, false);
        if ($hang === null) {
            return new ItemXiang();
        }
        if ((string) $hang['location'] === 'warehouse' && !$fromWh) {
            return new ItemXiang();
        }
        if ((string) $hang['location'] === 'bag' && (int) $hang['holes'] < (int) $hang['max_holes']) {
            $this->youxi->prepare('UPDATE player_item SET holes = max_holes WHERE id = ? AND player_id = ?')->execute([$rowId, $playerId]);
            $hang['holes'] = $hang['max_holes'];
        }
        $extra = '';
        if (isset($get['pg']) && (int) $get['pg'] > 1) {
            $extra .= '&&pg=' . (int) $get['pg'];
        }
        if (isset($get['bagcat']) && (int) $get['bagcat'] > 0) {
            $extra .= '&&bagcat=' . (int) $get['bagcat'];
        }
        $yeE = isset($get['pg']) ? '&&pg=' . max(1, (int) $get['pg']) : '';
        $whCat = isset($get['whcat']) ? max(0, (int) $get['whcat']) : 0;
        $gems = $this->baoShi($rowId);
        $isEq = (int) $hang['category_id'] === 1;
        $worn = (string) $hang['location'] === 'equip';
        $listing = (string) $hang['location'] === 'listing';
        $bag = (string) $hang['location'] === 'bag';
        $yongGuo = $this->daKongYong($rowId);
        $xiaYi = 0;
        foreach ([8, 10, 11, 12] as $dang) {
            if (($yongGuo[$dang] ?? 0) < 2) {
                $xiaYi = $dang;
                break;
            }
        }
        $nengChuan = $isEq && !$worn && !$listing && !$fromWh;
        $xinfa = false;
        if ($isEq && (int) $hang['slot_id'] === 13 && $bag && class_exists('PlayerDb')) {
            $ceng = (int) \PlayerDb::get($playerId, 'lingqi_xinfa_lv', '0');
            $yiDa = (int) \PlayerDb::get($playerId, 'lingqi_punched_count', '0');
            $xinfa = $ceng - 1 - $yiDa > 0;
        }

        return new ItemXiang(
            exists: true,
            id: (int) $hang['id'],
            nameHtml: $this->mingHtml($hang),
            image: (string) ($hang['image'] ?? ''),
            imageAlt: (string) $hang['name'],
            typeText: $this->leiWen($hang),
            bindPrefix: $this->bangQian($hang),
            description: (string) ($hang['description'] ?? ''),
            extraDesc: (string) ($hang['extra_desc'] ?? ''),
            extraLines: (string) ($hang['extra_lines'] ?? ''),
            reqClass: (string) ($hang['req_class'] ?? ''),
            levelReq: (int) $hang['level_req'],
            weight: (int) $hang['weight'],
            isEquip: $isEq,
            worn: $worn,
            listing: $listing,
            warehouse: (string) $hang['location'] === 'warehouse',
            bag: $bag,
            fromWarehouse: $fromWh,
            fromDeposit: $fromDep,
            warehouseCategory: $whCat,
            pageExtra: $yeE,
            contextExtra: $extra,
            locked: (int) $hang['locked'] === 1,
            batchUse: (int) $hang['batch_use'] === 1,
            canRefine: (int) $hang['can_refine'] === 1,
            listPriceText: $this->yinliangWen((string) ($hang['list_price'] ?? '0')),
            holes: (int) $hang['holes'],
            showSuperPunch: $nengChuan && empty($yongGuo[0]),
            showPunch: $nengChuan && $xiaYi > 0,
            xinfaPunch: $xinfa,
            attrHtml: $isEq || $this->shuXing((int) $hang['item_id']) !== [] ? $this->shuXingWen($hang, $gems) : '',
            gems: $gems,
            freeHoles: max(0, (int) $hang['holes'] - count($gems)),
        );
    }

    /** 加上之后会超过堆叠上限。上限小于 1 表示不封顶。 */
    public static function huiYichu(string $yiYou, string $zaiJia, string $shangXian): bool
    {
        $shang = self::shuJing($shangXian);
        if (self::biJing($shang, '1') < 0) {
            $shang = '18446744073709551615';
        }

        return self::biJing(self::jiaJing(self::shuJing($yiYou), self::shuJing($zaiJia)), $shang) > 0;
    }

    /** 余额够不够扣。 */
    public static function gou(string $yue, string $hua): bool
    {
        return self::biJing(self::shuJing($yue), self::shuJing($hua)) >= 0;
    }

    /**
     * 四档：这件的总次数、这件的今日次数、系列总次数、系列今日次数。空字符串表示还能用。
     */
    public static function xianciWen(int $yong, int $shang, int $jinri, int $riShang, int $zuYong, int $zuShang, int $zuJin, int $zuRi, string $biao): string
    {
        if ($shang > 0 && $yong >= $shang) {
            return '该物品已达使用上限' . $shang . '次！';
        }
        if ($riShang > 0 && $jinri >= $riShang) {
            return '该物品今日已达使用上限' . $riShang . '次！';
        }
        if ($zuShang > 0 && $zuYong >= $zuShang) {
            return '〖' . $biao . '〗系列道具已达累计使用上限' . $zuShang . '次！';
        }
        if ($zuRi > 0 && $zuJin >= $zuRi) {
            return '〖' . $biao . '〗系列道具今日已达使用上限' . $zuRi . '次！';
        }

        return '';
    }

    private function yongNei(int $playerId, int $rowId, int $pickId, int $category): UseJieguo
    {
        \ItemDb::ensureTianGongBatch();
        $hang = $this->hang($playerId, $rowId, false);
        if ($hang === null || (string) $hang['location'] !== 'bag') {
            return new UseJieguo('物品不存在！<br/>', 701, $category);
        }
        $shu = $this->yongJiNengShu($playerId, $hang, $category);
        if ($shu !== null) {
            return $shu;
        }
        $dan = $this->yongDan($playerId, $hang, $category);
        if ($dan !== null) {
            return $dan;
        }
        if ((int) $hang['category_id'] === 1) {
            $chuan = (new \Hxxy\Module\Equip\EquipmentService($this))->chuanZaiSuo($playerId, (int) $hang['id']);
            if ($chuan->ma !== 'fei' && $chuan->ma !== 'que') {
                return $chuan->chengYong($category);
            }
        }
        if ((int) $hang['punch_holes'] > 0) {
            return new UseJieguo($this->mingHtml($hang) . '不能直接使用<br/>', 701, 5);
        }
        $te = $this->teShu($playerId, $hang);
        if ($te !== null) {
            return $te;
        }
        $lei = (string) $hang['effect_type'];
        if (!in_array($lei, self::ZIJI, true)) {
            if ((int) $hang['usable'] === 1 && $lei !== '') {
                if ((int) $hang['locked'] === 1) {
                    return new UseJieguo('物品已上锁，请先解锁！<br/>', 701, $category);
                }
                if ($this->dengji($playerId) < (int) $hang['level_req']) {
                    return new UseJieguo('等级不足，需要等级' . (int) $hang['level_req'] . '级！<br/>', 701, $category);
                }
                $xian = $this->xianci($playerId, $hang, $this->xiao($hang));
                if ($xian !== '') {
                    return new UseJieguo(htmlspecialchars($xian, ENT_QUOTES, 'UTF-8') . '<br/>', 701, $category);
                }
            }
            if ($lei === 'ruyi_privilege' && (int) $hang['usable'] === 1) {
                return $this->yongRuYi($playerId, $hang, $category);
            }

            return $this->jiuXiaoguo($playerId, $hang, $category);
        }
        if ((int) $hang['usable'] !== 1 || $lei === '') {
            return new UseJieguo('该物品不能直接使用！<br/>', 701, $category);
        }
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>', 701, $category);
        }
        if ($this->dengji($playerId) < (int) $hang['level_req']) {
            return new UseJieguo('等级不足，需要等级' . (int) $hang['level_req'] . '级！<br/>', 701, $category);
        }
        $eff = $this->xiao($hang);
        $xian = $this->xianci($playerId, $hang, $eff);
        if ($xian !== '') {
            return new UseJieguo(htmlspecialchars($xian, ENT_QUOTES, 'UTF-8') . '<br/>', 701, $category);
        }
        if ($lei === 'learn_skill') {
            return $this->xueJiNeng($playerId, $hang, $eff, $category);
        }
        if ($lei === 'battle_regen') {
            $chong = $this->baoMingChong($playerId, $hang, $eff);
            if ($chong !== '') {
                return new UseJieguo(htmlspecialchars($chong, ENT_QUOTES, 'UTF-8') . '<br/>', 701, $category);
            }
        }
        if ($lei === 'reduce_emz' && $this->eMingZhi($playerId) <= 0) {
            return new UseJieguo('你没有罪恶值，无需使用！<br/>', 701, $category);
        }
        if ($lei === 'gift') {
            $chi = $this->ziXuan($eff['pick'] ?? null);
            if ($chi !== [] && !in_array($pickId, $chi, true)) {
                return new UseJieguo('', 0, $category, $this->xuanMing($chi));
            }
        }
        if ($lei === 'heal') {
            $cha = $this->nengZhiLiao($playerId, $hang, $eff);
            if ($cha !== '') {
                return new UseJieguo($cha, 701, $category);
            }
        }
        $this->youxi->beginTransaction();
        $suo = $this->hang($playerId, $rowId, true);
        if ($suo === null || (string) $suo['location'] !== 'bag' || (int) $suo['locked'] === 1) {
            $this->youxi->rollBack();

            return new UseJieguo('物品不存在！<br/>', 701, $category);
        }
        $jie = $this->zhiXing($playerId, $suo, $eff, $pickId, $category);
        if ($this->quXiao) {
            $this->youxi->rollBack();
            $this->hou = [];

            return $jie;
        }
        $this->youxi->commit();
        $this->shanHou($playerId);

        return $jie;
    }

    /** @param array<string,mixed> $hang @param array<string,mixed> $eff */
    private function xueJiNeng(int $playerId, array $hang, array $eff, int $category): UseJieguo
    {
        $jiNeng = new SkillService($this, new BattleService($this));
        $jie = $jiNeng->xueYongShu($playerId, (int) $hang['effect_x'], function () use ($playerId, $hang, $eff): bool {
            if ($this->kou($playerId, (int) $hang['id'], '1', 'use:learn_skill') === false) {
                return false;
            }
            $this->jiCi($playerId, $hang, $eff);

            return true;
        });
        $wen = match ($jie) {
            'ok' => '失去' . $this->mingHtml($hang) . 'x1<br/>'
                . htmlspecialchars(trim((string) $hang['use_message']) ?: '你学会了该技能！', ENT_QUOTES, 'UTF-8'),
            'yi' => '你已经掌握了该技能，无需再学习！',
            'wu' => '该技能书已不在背包或已上锁！',
            default => '学习技能失败，技能书未扣除。',
        };

        return new UseJieguo($wen . '<br/>', 701, $category);
    }

    /**
     * @param array<string,mixed> $hang
     * @param array<string,mixed> $eff
     */
    private function zhiXing(int $playerId, array $hang, array $eff, int $pickId, int $category): UseJieguo
    {
        $lei = (string) $hang['effect_type'];
        if ($lei === 'gift') {
            return $this->liwu($playerId, $hang, $eff, $pickId, $category);
        }
        if ($lei === 'heal') {
            return $this->zhiLiao($playerId, $hang, $eff, $category);
        }
        if ($lei === 'item_hp') {
            return $this->jiaXueShang($playerId, $hang, $category);
        }
        if ($lei === 'add_hp' || $lei === 'stat_bonus') {
            return $this->yongShu($playerId, $hang, $eff, $category);
        }
        if ($lei === 'return_town') {
            return $this->huiCheng($playerId, $hang, $category);
        }
        if ($lei === 'reduce_emz') {
            return $this->jianEMing($playerId, $hang, $category);
        }
        if ($lei === 'battle_regen') {
            return $this->baoMing($playerId, $hang, $eff, $category);
        }
        $this->quXiao = true;

        return new UseJieguo('该物品暂无使用效果！<br/>', 701, $category);
    }

    /**
     * @param array<string,mixed> $hang
     * @param array<string,mixed> $eff
     */
    private function liwu(int $playerId, array $hang, array $eff, int $pickId, int $category): UseJieguo
    {
        $fa = [];
        $yin = '';
        $jing = '';
        $jingFang = !empty($eff['exp_free']);
        if (!empty($eff['silver'])) {
            $yin = $this->suiJi((string) $eff['silver']);
        }
        if (!empty($eff['exp'])) {
            $jing = $this->suiJi((string) $eff['exp']);
        }
        if (!empty($eff['items'])) {
            $wen = preg_replace_callback('/(\d+):(\d+)-(\d+)/', static function (array $m): string {
                $a = (int) $m[2];
                $b = (int) $m[3];
                if ($a > $b) {
                    [$a, $b] = [$b, $a];
                }

                return $m[1] . ':' . mt_rand($a, $b);
            }, (string) $eff['items']);
            foreach ($this->chaiWu((string) $wen) as $yi) {
                $fa[] = $yi;
            }
        }
        if (!empty($eff['chance'])) {
            foreach (explode(',', (string) $eff['chance']) as $pian) {
                if (!preg_match('/^(\d+):(\d+):(\d+)\/(\d+)$/', trim($pian), $cm)) {
                    continue;
                }
                if ((int) $cm[4] > 0 && mt_rand(1, (int) $cm[4]) <= (int) $cm[3]) {
                    $fa[] = [(int) $cm[1], $this->shu($cm[2])];
                }
            }
        }
        if ($pickId > 0) {
            $fa[] = [$pickId, '1'];
        } elseif (!empty($eff['random'])) {
            $chi = $this->ziXuan($eff['random']);
            if ($chi !== []) {
                $fa[] = [$chi[mt_rand(0, count($chi) - 1)], '1'];
            }
        }
        if ($this->yichu($playerId, $fa)) {
            $this->quXiao = true;

            return new UseJieguo('背包堆叠已满，物品溢出，使用已取消！<br/>', 701, $category);
        }
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:gift') === false) {
            $this->quXiao = true;

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        if ($yin !== '' && $yin !== '0' && !$this->gaiYinliang($playerId, $yin)) {
            $this->quXiao = true;

            return new UseJieguo('银两发放失败，使用已取消！<br/>', 701, $category);
        }
        $jingWen = [];
        if ($jing !== '' && $jing !== '0') {
            $jie = $this->jiaJingyan($playerId, $jing, $jingFang ? 0 : 1, !$jingFang);
            if (!$jie['ok']) {
                $jingWen[] = '经验发放失败：角色数据库记录不存在或写入失败。';
            } else {
                $jingWen[] = '经验+' . $jing;
                if ($jie['up'] > 0) {
                    $jingWen[] = '升级了，你目前为' . $jie['up'] . '级！';
                }
                if ($jie['level'] > 0) {
                    $this->hou['dengji'] = $jie;
                }
            }
        }
        $deDao = [];
        $yuan = 'gift:' . (int) $hang['item_id'];
        foreach ($fa as [$wu, $liang]) {
            $jieGuo = $this->faWu($playerId, $wu, $liang, $yuan);
            if ($jieGuo !== 'ok') {
                $this->quXiao = true;

                return new UseJieguo($jieGuo === 'man' ? '背包堆叠已满，物品溢出，使用已取消！<br/>' : '物品发放失败，使用已取消！<br/>', 701, $category);
            }
            $ming = $this->wuMing($wu);
            $deDao[] = '得到' . ($ming !== '' ? $ming : ('物品' . $wu)) . 'x' . $liang;
        }
        $ti = [];
        if (!empty($eff['stats']) && is_array($eff['stats'])) {
            $sm = $this->jiaShuXing($playerId, $eff['stats']);
            if ($sm !== []) {
                $ti[] = '永久提升' . implode(' ', $sm);
                $this->hou['qing'] = true;
            }
        }
        $ruYi = [];
        if (!empty($eff['ruyi_points'])) {
            $this->hou['ruyi'] = (int) $eff['ruyi_points'];
            $ruYi[] = '如意积分+' . (int) $eff['ruyi_points'];
        }
        if (!empty($eff['daily_amount'])) {
            $this->hou['edu'] = (int) $eff['daily_amount'];
        }
        $lines = array_merge(
            ['失去' . (string) $hang['name'] . 'x1'],
            $ti,
            $yin !== '' && $yin !== '0' ? ['银两+' . $yin] : [],
            $jingWen,
            $deDao,
            $ruYi,
        );
        $lines = $this->paiLiwu((int) $hang['item_id'], $lines);
        $this->jiCi($playerId, $hang, $eff);
        $html = '';
        foreach ($lines as $line) {
            $html .= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '<br/>';
        }

        return new UseJieguo($html, 701, $category);
    }

    /**
     * 点「使用」走这里，和批量使用同一笔如意特权。
     * 不再转去旧效果页，避免那个页面缺函数时整段被吃成「使用失败！」。
     *
     * @param array<string,mixed> $hang
     */
    private function yongRuYi(int $playerId, array $hang, int $category): UseJieguo
    {
        $days = (int) $hang['effect_x'];
        if ($days < 1) {
            $days = 28;
        }
        $this->youxi->beginTransaction();
        $suo = $this->hang($playerId, (int) $hang['id'], true);
        if ($suo === null || (string) $suo['location'] !== 'bag' || (int) $suo['locked'] === 1) {
            $this->youxi->rollBack();

            return new UseJieguo('物品不存在！<br/>', 701, $category);
        }
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:ruyi_privilege') === false) {
            $this->youxi->rollBack();

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        $this->jiCi($playerId, $hang, $this->xiao($hang));
        if (!class_exists('FuliActive', false)) {
            class_exists('FuliActive');
        }
        \FuliActive::grantRuyi($playerId, $days);
        $this->youxi->commit();
        $html = '使用成功！获得' . $days . '天如意特权祝福。<br/>';
        $left = \FuliActive::ruyiLeftText($playerId);
        if ($left !== '') {
            $html .= '祝福剩余：' . htmlspecialchars($left, ENT_QUOTES, 'UTF-8') . '<br/>';
        }

        return new UseJieguo($html, 701, $category);
    }

    /**
     * @param array<string,mixed> $hang
     * @param array<string,mixed> $eff
     */
    private function zhiLiao(int $playerId, array $hang, array $eff, int $category): UseJieguo
    {
        $jiaHp = (int) $hang['effect_x'];
        $jiaMp = (int) $hang['effect_y'];
        if (!empty($eff['hp_pct'])) {
            $jiaHp += (int) floor($this->shangXian($playerId, '血') * (int) $eff['hp_pct'] / 100);
        }
        if (!empty($eff['mp_pct'])) {
            $jiaMp += (int) floor($this->shangXian($playerId, '蓝') * (int) $eff['mp_pct'] / 100);
        }
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:heal') === false) {
            $this->quXiao = true;

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        $this->jiCi($playerId, $hang, $eff);
        $this->hou['hong'] = $jiaHp;
        $this->hou['lan'] = $jiaMp;
        $this->hou['qing'] = true;
        $pian = [];
        if ($jiaHp > 0) {
            $pian[] = 'hp+' . $jiaHp;
        }
        if ($jiaMp > 0) {
            $pian[] = 'mp+' . $jiaMp;
        }
        $wei = $pian !== [] ? '，恢复' . implode(' ', $pian) : '';

        return new UseJieguo('使用了' . $this->mingHtml($hang) . $wei . '<br/>', 701, $category);
    }

    /** @param array<string,mixed> $hang */
    private function jiaXueShang(int $playerId, array $hang, int $category): UseJieguo
    {
        $jia = (int) $hang['effect_x'];
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:item_hp') === false) {
            $this->quXiao = true;

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        $this->jiaShu($playerId, 'hp', $jia);
        $this->jiCi($playerId, $hang, []);
        $this->hou['hong'] = $jia;
        $this->hou['qing'] = true;

        return new UseJieguo('使用了' . $this->mingHtml($hang) . '，HP上限+' . $jia . '<br/>', 701, $category);
    }

    /**
     * @param array<string,mixed> $hang
     * @param array<string,mixed> $eff
     */
    private function yongShu(int $playerId, array $hang, array $eff, int $category): UseJieguo
    {
        $sm = $this->shuXingWenAn($eff);
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:' . $hang['effect_type']) === false) {
            $this->quXiao = true;

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        if ($sm === []) {
            if ($this->faWu($playerId, (int) $hang['item_id'], '1', 'use_refund') !== 'ok') {
                $this->quXiao = true;

                return new UseJieguo('使用失败！<br/>', 701, $category);
            }

            return new UseJieguo('该物品暂无使用效果！<br/>', 701, $category);
        }
        $this->jiaShuXing($playerId, $eff);
        $this->jiCi($playerId, $hang, $eff);
        $this->hou['qing'] = true;

        return new UseJieguo('使用成功！永久提升' . implode(' ', $sm) . '<br/>', 701, $category);
    }

    /** @param array<string,mixed> $hang */
    private function huiCheng(int $playerId, array $hang, int $category): UseJieguo
    {
        $cong = $this->duDitu($playerId);
        $dao = $cong;
        if (class_exists('QuickReturn')) {
            $dao = \QuickReturn::target($cong[0], $cong[1], $playerId);
        }
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:return_town') === false) {
            $this->quXiao = true;

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        $this->jiCi($playerId, $hang, []);
        $this->hou['ditu'] = ['x' => (int) $dao[0], 'y' => (int) $dao[1]];
        $html = '失去' . $this->mingHtml($hang) . 'x1<br/>';
        if ((int) $dao[0] === 1 && (int) $dao[1] === 0 && !($cong[0] === 1 && $cong[1] === 0)) {
            $html .= '你回到了十字街头！<br/>';
        } elseif ((int) $dao[0] === 0 && (int) $dao[1] === 0 && !($cong[0] === 0 && $cong[1] === 0)) {
            $html .= '你回到了渔村广场！<br/>';
        }

        return new UseJieguo($html, 2, $category);
    }

    /** @param array<string,mixed> $hang */
    private function jianEMing(int $playerId, array $hang, int $category): UseJieguo
    {
        $xian = $this->eMingZhi($playerId);
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:reduce_emz') === false) {
            $this->quXiao = true;

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        $xin = max(0, $xian - 1);
        $this->jiCi($playerId, $hang, []);
        $this->hou['emz'] = $xin;

        return new UseJieguo('失去' . $this->mingHtml($hang) . 'x1<br/>罪恶值-1（当前罪恶点：' . $xin . '）<br/>', 701, $category);
    }

    /**
     * @param array<string,mixed> $hang
     * @param array<string,mixed> $eff
     */
    private function baoMing(int $playerId, array $hang, array $eff, int $category): UseJieguo
    {
        $ci = (int) ($eff['regen_n'] ?? 0);
        $xue = (int) ($eff['regen_hp'] ?? 0);
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:battle_regen') === false) {
            $this->quXiao = true;

            return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>', 701, $category);
        }
        if ($ci <= 0 || $xue <= 0) {
            $this->faWu($playerId, (int) $hang['item_id'], '1', 'use_refund');

            return new UseJieguo('该物品暂无使用效果！<br/>', 701, $category);
        }
        $jian = 'regen_n_' . (int) $hang['item_id'];
        $sheng = $this->duShu($playerId, $jian) + $ci;
        $this->jiaShu($playerId, $jian, $ci);
        $this->jiCi($playerId, $hang, $eff);

        return new UseJieguo('使用成功！战斗时每回合自动回复hp' . $xue . '点，剩余' . $sheng . '次<br/>', 701, $category);
    }

    /**
     * 冰火雷神丹、至尊灵丹在背包里直接加永久属性。
     *
     * @param array<string,mixed> $hang
     */
    private function yongDan(int $playerId, array $hang, int $category): ?UseJieguo
    {
        if (!class_exists('ItemUsePatch', false)) {
            class_exists('ItemUsePatch');
        }
        if (!class_exists('ItemUsePatch', false)) {
            return null;
        }
        $jia = \ItemUsePatch::pillStats((string) ($hang['name'] ?? ''));
        if ($jia === []) {
            return null;
        }
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>', 701, $category);
        }
        $xian = $this->xianci($playerId, $hang, []);
        if ($xian !== '') {
            return new UseJieguo(htmlspecialchars($xian, ENT_QUOTES, 'UTF-8') . '<br/>', 701, $category);
        }
        $this->youxi->beginTransaction();
        try {
            if ($this->kou($playerId, (int) $hang['id'], '1', 'use:stat_bonus') === false) {
                $this->youxi->rollBack();

                return new UseJieguo('你没有' . $this->mingHtml($hang) . '！<br/>', 701, $category);
            }
            $wen = $this->jiaShuXing($playerId, $jia);
            $hang['effect_type'] = 'stat_bonus';
            $this->jiCi($playerId, $hang, []);
            $this->youxi->commit();
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }

            return new UseJieguo('使用失败，请稍后再试！<br/>', 701, $category);
        }
        $this->qingZhuangtai($playerId);
        $ti = $wen === [] ? '' : implode(' ', $wen);

        return new UseJieguo('使用成功！永久提升' . $ti . '<br/>', 701, $category);
    }

    /**
     * 进阶、入门、仙体术在背包里直接学。不走装备穿戴，也不转旧使用页。
     *
     * @param array<string,mixed> $hang
     */
    private function yongJiNengShu(int $playerId, array $hang, int $category): ?UseJieguo
    {
        if (!class_exists('SchoolBook', false)) {
            class_exists('SchoolBook');
        }
        if (!class_exists('SchoolBook', false)) {
            return null;
        }
        $name = (string) ($hang['name'] ?? '');
        if (\SchoolBook::specByName($name) === null) {
            return null;
        }
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>', 701, $category);
        }
        $pan = \SchoolBook::prepareUse($playerId, ['name' => $name]);
        if ($pan['err'] !== '') {
            return new UseJieguo(htmlspecialchars($pan['err'], ENT_QUOTES, 'UTF-8') . '<br/>', 701, $category);
        }
        $spec = $pan['spec'];
        $this->youxi->beginTransaction();
        try {
            if ($this->kou($playerId, (int) $hang['id'], '1', 'use:school_book') === false) {
                $this->youxi->rollBack();

                return new UseJieguo('你没有' . $this->mingHtml($hang) . '！<br/>', 701, $category);
            }
            $this->sheShu($playerId, 'sb_' . $spec['kind'], (int) $spec['layer']);
            $this->youxi->commit();
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }

            return new UseJieguo('学习失败，请稍后再试！<br/>', 701, $category);
        }
        \SchoolBook::cacheLayer($playerId, $spec['kind'], (int) $spec['layer']);
        $this->qingZhuangtai($playerId);
        $html = '';
        foreach (explode("\n", \SchoolBook::lines($spec)) as $line) {
            $html .= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '<br/>';
        }

        return new UseJieguo($html, 701, $category);
    }

    /** @param array<string,mixed> $hang */
    private function teShu(int $playerId, array $hang): ?UseJieguo
    {
        $sheng = $this->fuQiJuan($playerId, $hang);
        if ($sheng !== null) {
            return $sheng;
        }
        if (class_exists('Zhuanzhi109')) {
            $zz109 = \Zhuanzhi109::onUse($playerId, (string) ($hang['name'] ?? ''), (int) ($hang['item_id'] ?? 0));
            if ($zz109 !== null) {
                return new UseJieguo($zz109);
            }
        }
        $id = (int) $hang['item_id'];
        if ($id === 9302) {
            return $this->jinLong($playerId, $hang);
        }
        if ($id === 9309) {
            return $this->kaiYe($playerId, $hang, 'xy791.php', true);
        }
        if ($id === 9311 || $id === 9312) {
            return $this->kaiYe($playerId, $hang, 'xy795.php', false);
        }
        if ($id === 9314) {
            return $this->xinFa($playerId, $hang);
        }
        if ($id >= 9608 && $id <= 9615) {
            return $this->zhiYuan($playerId, $hang);
        }

        return null;
    }

    /**
     * 夫妻声望卷按名字加声望。三万的不再加血，一万的也能用。
     *
     * @param array<string,mixed> $hang
     */
    private function fuQiJuan(int $playerId, array $hang): ?UseJieguo
    {
        if (!class_exists('ItemUsePatch', false)) {
            class_exists('ItemUsePatch');
        }
        if (!class_exists('ItemUsePatch', false)) {
            return null;
        }
        $shu = \ItemUsePatch::coupleScrollAmount((string) ($hang['name'] ?? ''));
        if ($shu <= 0) {
            return null;
        }
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>');
        }
        if ($this->kou($playerId, (int) $hang['id'], '1', 'use:sw_bonus') === false) {
            return new UseJieguo('你没有' . $this->mingHtml($hang) . '！<br/>');
        }
        if (!class_exists('CouplePrestige', false)) {
            class_exists('CouplePrestige');
        }
        if (!class_exists('CouplePrestige', false) || !\CouplePrestige::add($playerId, $shu)) {
            $this->faWu($playerId, (int) $hang['item_id'], '1', 'use_refund');

            return new UseJieguo('发放夫妻声望失败，请稍后再试！<br/>');
        }

        return new UseJieguo('失去' . $this->mingHtml($hang) . 'x1<br/>获得' . $shu . '夫妻声望！！<br/>');
    }

    /** @param array<string,mixed> $hang */
    private function jinLong(int $playerId, array $hang): UseJieguo
    {
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>');
        }
        $wai = mt_rand(1, 888) === 1;
        $fa = [[9540, '1']];
        if ($wai) {
            $fa[] = [9541, '1'];
        }
        $this->youxi->beginTransaction();
        try {
            if ($this->yichu($playerId, $fa)) {
                $this->youxi->rollBack();

                return new UseJieguo('背包堆叠已满，物品溢出，使用已取消！<br/>');
            }
            if ($this->kou($playerId, (int) $hang['id'], '1', 'use_box') === false) {
                $this->youxi->rollBack();

                return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>');
            }
            foreach ($fa as [$wu, $liang]) {
                if ($this->faWu($playerId, $wu, $liang, 'use_box') !== 'ok') {
                    $this->youxi->rollBack();

                    return new UseJieguo('物品发放失败，使用已取消！<br/>');
                }
            }
            $this->youxi->commit();
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            throw $e;
        }
        $html = '得到【金龙之息】x1<br/>';
        if ($wai) {
            $html .= '得到〖八级魔化五爪金龙召唤箱〗x1<br/>';
        }
        $html .= '失去〖金龙宝箱〗x1<br/>';

        return new UseJieguo($html);
    }

    /** @param array<string,mixed> $hang */
    private function zhiYuan(int $playerId, array $hang): UseJieguo
    {
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>');
        }
        $chi = [
            9608 => [9584, 9585, 9586],
            9609 => [9587, 9588, 9589],
            9610 => [9590, 9591, 9592],
            9611 => [9593, 9594, 9595],
            9612 => [9596, 9597, 9598],
            9613 => [9599, 9600, 9601],
            9614 => [9602, 9603, 9604],
            9615 => [9605, 9606, 9607],
        ];
        $he = $chi[(int) $hang['item_id']] ?? null;
        if ($he === null) {
            return new UseJieguo('该物品暂无使用效果！<br/>');
        }
        $zhong = $he[mt_rand(0, 2)];
        $this->youxi->beginTransaction();
        try {
            if ($this->yichu($playerId, [[$zhong, '1']])) {
                $this->youxi->rollBack();

                return new UseJieguo('背包堆叠已满，物品溢出，使用已取消！<br/>');
            }
            if ($this->kou($playerId, (int) $hang['id'], '1', 'use_box') === false) {
                $this->youxi->rollBack();

                return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>');
            }
            if ($this->faWu($playerId, $zhong, '1', 'use_box') !== 'ok') {
                $this->youxi->rollBack();

                return new UseJieguo('物品发放失败，使用已取消！<br/>');
            }
            $this->youxi->commit();
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            throw $e;
        }
        $ming = $this->wuMing($zhong);
        if ($ming === '') {
            $ming = '未知之源';
        }

        return new UseJieguo('恭喜你！打开宝箱获得了 ' . htmlspecialchars($ming, ENT_QUOTES, 'UTF-8') . ' x1<br/>失去' . $this->mingHtml($hang) . ' x1<br/>');
    }

    /** @param array<string,mixed> $hang */
    private function xinFa(int $playerId, array $hang): UseJieguo
    {
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>');
        }
        $ceng = class_exists('PlayerDb') ? (int) \PlayerDb::get($playerId, 'lingqi_xinfa_lv', '0') : 0;
        if ($ceng >= 10) {
            return new UseJieguo('你的心法已经达到最高层（10层）了，无法继续使用！<br/>');
        }
        $this->youxi->beginTransaction();
        try {
            if ($this->kou($playerId, (int) $hang['id'], '1', 'use_xinfa') === false) {
                $this->youxi->rollBack();

                return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>');
            }
            $this->youxi->commit();
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            throw $e;
        }
        $ceng++;
        if (class_exists('PlayerDb')) {
            \PlayerDb::set($playerId, 'lingqi_xinfa_lv', (string) $ceng);
        }
        $html = '恭喜！你成功领悟了【灵气固元心法】第 ' . $ceng . ' 层！<br/>';
        $html .= $ceng === 1 ? '你的灵气石已经激活【永不掉落】属性！<br/>' : '现在你可以去背包查看灵气石，进行心法打孔了！<br/>';

        return new UseJieguo($html);
    }

    /** @param array<string,mixed> $hang */
    private function kaiYe(int $playerId, array $hang, string $ye, bool $xianKou): UseJieguo
    {
        if ((int) $hang['locked'] === 1) {
            return new UseJieguo('物品已上锁，请先解锁！<br/>');
        }
        if ($xianKou) {
            $this->youxi->beginTransaction();
            try {
                if ($this->kou($playerId, (int) $hang['id'], '1', 'use_box') === false) {
                    $this->youxi->rollBack();

                    return new UseJieguo('你没有' . htmlspecialchars((string) $hang['name'], ENT_QUOTES, 'UTF-8') . '！<br/>');
                }
                $this->youxi->commit();
            } catch (Throwable $e) {
                if ($this->youxi->inTransaction()) {
                    $this->youxi->rollBack();
                }
                throw $e;
            }
        }
        $mu = getcwd();
        $gen = AppConfig::playRoot();
        if (is_dir($gen)) {
            chdir($gen);
        }
        $r = $hang;
        $wjid = $playerId;
        ob_start();
        include $gen . '/Page/' . $ye;
        $html = (string) ob_get_clean();
        if (is_string($mu) && $mu !== '') {
            chdir($mu);
        }

        return new UseJieguo($html, 0, 0, [], true, $hang);
    }

    /**
     * 称号、宠物、站岗、传送符这类效果仍由原来的效果库执行。
     * 锁还在，页面不再自己去调。
     *
     * @param array<string,mixed> $hang
     */
    private function jiuXiaoguo(int $playerId, array $hang, int $category): UseJieguo
    {
        $wen = AppConfig::playRoot() . '/Item/item_use.php';
        if (!is_file($wen)) {
            return new UseJieguo('该物品暂无使用效果！<br/>', 701, $category);
        }
        $mu = getcwd();
        $gen = AppConfig::playRoot();
        if (is_dir($gen)) {
            chdir($gen);
        }
        $r = $hang;
        $wjid = $playerId;
        $itemUseOk = false;
        $itemPickPending = false;
        ob_start();
        include $wen;
        $html = (string) ob_get_clean();
        if (is_string($mu) && $mu !== '') {
            chdir($mu);
        }
        $next = 701;
        if (!empty($itemPickPending)) {
            $next = 0;
        }
        if ((string) $hang['effect_type'] === 'teleport_menu' && $itemUseOk) {
            $next = 0;
        }
        if ((string) $hang['effect_type'] === 'return_town' && $itemUseOk) {
            $next = 2;
        }

        return new UseJieguo($html, $next, $category);
    }

    private function shanHou(int $playerId): void
    {
        $hou = $this->hou;
        $this->hou = [];
        if (isset($hou['dengji']) && is_array($hou['dengji'])) {
            $d = $hou['dengji'];
            $this->xieDengji($playerId, (int) $d['level'], (string) $d['exp'], (int) $d['bag']);
        }
        if (isset($hou['hong']) || isset($hou['lan'])) {
            $this->jiaXue($playerId, (int) ($hou['hong'] ?? 0), (int) ($hou['lan'] ?? 0));
        }
        if (!empty($hou['qing'])) {
            $this->qingZhuangtai($playerId);
        }
        if (isset($hou['emz'])) {
            $this->xieEMing($playerId, (int) $hou['emz']);
        }
        if (isset($hou['ditu']) && is_array($hou['ditu'])) {
            $this->xieDitu($playerId, (int) $hou['ditu']['x'], (int) $hou['ditu']['y']);
        }
        $dian = (int) ($hou['ruyi'] ?? 0);
        $edu = (int) ($hou['edu'] ?? 0);
        if (($dian > 0 || $edu > 0) && class_exists('RuyiDb')) {
            if ($dian > 0) {
                \RuyiDb::addPoints($playerId, $dian);
            }
            if ($edu > 0) {
                \RuyiDb::addDailyQuota($playerId, $edu);
            }
        }
    }

    /** @param list<array{0:int,1:string}> $fa */
    private function yichu(int $playerId, array $fa): bool
    {
        $lei = [];
        foreach ($fa as [$wu, $liang]) {
            $cha = $this->youxi->prepare('SELECT stackable, max_stack FROM item_def WHERE id = ?');
            $cha->execute([$wu]);
            $def = $cha->fetch();
            if (!is_array($def) || (int) $def['stackable'] !== 1) {
                if (!$this->jinZheng($liang)) {
                    return true;
                }
                continue;
            }
            if (!isset($lei[$wu])) {
                $du = $this->youxi->prepare("SELECT qty FROM player_item WHERE player_id = ? AND location = 'bag' AND item_id = ? ORDER BY id LIMIT 1");
                $du->execute([$playerId, $wu]);
                $you = $du->fetchColumn();
                $lei[$wu] = $you === false ? '0' : $this->shu((string) $you);
            }
            if (self::huiYichu($lei[$wu], $liang, (string) $def['max_stack'])) {
                return true;
            }
            $lei[$wu] = self::jiaJing($lei[$wu], self::shuJing($liang));
        }

        return false;
    }

    /** @return 'ok'|'man'|'wu' */
    protected function faWu(int $playerId, int $itemId, string $n, string $reason): string
    {
        $n = $this->shu($n);
        if ($this->bi($n, '1') < 0) {
            return 'wu';
        }
        $cha = $this->youxi->prepare('SELECT stackable, max_stack, bind_type, base_holes, enabled FROM item_def WHERE id = ?');
        $cha->execute([$itemId]);
        $def = $cha->fetch();
        if (!is_array($def) || (int) $def['enabled'] !== 1) {
            return 'wu';
        }
        $bang = ((int) $def['bind_type'] & 1) ? 1 : 0;
        $kong = (int) $def['base_holes'];
        if ((int) $def['stackable'] === 1) {
            $du = $this->youxi->prepare("SELECT id, qty FROM player_item WHERE player_id = ? AND location = 'bag' AND item_id = ? ORDER BY id LIMIT 1 FOR UPDATE");
            $du->execute([$playerId, $itemId]);
            $you = $du->fetch();
            $yiYou = is_array($you) ? $this->shu((string) $you['qty']) : '0';
            if (self::huiYichu($yiYou, $n, (string) $def['max_stack'])) {
                return 'man';
            }
            $xin = $this->jia($yiYou, $n);
            if (is_array($you)) {
                $this->youxi->prepare('UPDATE player_item SET qty = ? WHERE id = ?')->execute([$xin, (int) $you['id']]);
                $rowId = (int) $you['id'];
            } else {
                $this->youxi->prepare("INSERT INTO player_item (player_id, item_id, location, qty, holes, max_holes, bound) VALUES (?, ?, 'bag', ?, ?, ?, ?)")->execute([$playerId, $itemId, $xin, $kong, $kong, $bang]);
                $rowId = (int) $this->youxi->lastInsertId();
            }
            $this->jiLu($playerId, $itemId, $rowId, 'bag', $n, $xin, $reason);

            return 'ok';
        }
        if (!$this->jinZheng($n)) {
            return 'man';
        }
        $ci = (int) $n;
        for ($i = 0; $i < $ci; $i++) {
            $this->youxi->prepare("INSERT INTO player_item (player_id, item_id, location, qty, holes, max_holes, bound) VALUES (?, ?, 'bag', '1', ?, ?, ?)")->execute([$playerId, $itemId, $kong, $kong, $bang]);
            $this->jiLu($playerId, $itemId, (int) $this->youxi->lastInsertId(), 'bag', '1', '1', $reason);
        }

        return 'ok';
    }

    /** @return string|false 剩下的数量；扣不动返回 false */
    protected function kou(int $playerId, int $rowId, string $n, string $reason): string|false
    {
        $n = $this->shu($n);
        if ($this->bi($n, '1') < 0) {
            return false;
        }
        $geng = $this->youxi->prepare("UPDATE player_item SET qty = qty - ? WHERE id = ? AND player_id = ? AND qty >= ? AND locked = 0 AND location = 'bag'");
        $geng->execute([$n, $rowId, $playerId, $n]);
        if ($geng->rowCount() !== 1) {
            return false;
        }
        $cha = $this->youxi->prepare('SELECT item_id, location, qty FROM player_item WHERE id = ? FOR UPDATE');
        $cha->execute([$rowId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return false;
        }
        $sheng = $this->shu((string) $hang['qty']);
        if ($sheng === '0') {
            $this->youxi->prepare('DELETE FROM player_item WHERE id = ? AND qty = 0')->execute([$rowId]);
        }
        $this->jiLu($playerId, (int) $hang['item_id'], $rowId, (string) $hang['location'], '-' . $n, $sheng, $reason);

        return $sheng;
    }

    /** 按物品号从背包扣。不够、或只有上锁的格子时，一个都不扣。 */
    protected function kouWuPinNei(int $playerId, int $itemId, string $n, string $reason): bool
    {
        $n = $this->shu($n);
        if ($itemId <= 0 || $this->bi($n, '1') < 0) {
            return false;
        }
        $cha = $this->youxi->prepare(
            "SELECT id, qty FROM player_item
             WHERE player_id = ? AND location = 'bag' AND item_id = ? AND locked = 0
             ORDER BY id FOR UPDATE"
        );
        $cha->execute([$playerId, $itemId]);
        $hang = $cha->fetchAll();
        $he = '0';
        foreach ($hang as $row) {
            if (!is_array($row)) {
                continue;
            }
            $he = $this->jia($he, $this->shu((string) $row['qty']));
        }
        if ($this->bi($he, $n) < 0) {
            return false;
        }
        $sheng = $n;
        foreach ($hang as $row) {
            if (!is_array($row) || $this->bi($sheng, '1') < 0) {
                break;
            }
            $you = $this->shu((string) $row['qty']);
            $kou = $this->bi($you, $sheng) <= 0 ? $you : $sheng;
            if ($this->kou($playerId, (int) $row['id'], $kou, $reason) === false) {
                return false;
            }
            $sheng = $this->jian($sheng, $kou);
        }

        return $this->bi($sheng, '0') === 0;
    }

    protected function gaiYinliang(int $playerId, string $delta): bool
    {
        $delta = trim($delta);
        $fu = isset($delta[0]) && $delta[0] === '-';
        $n = $this->shu($fu ? substr($delta, 1) : $delta);
        if ($n === '0') {
            return true;
        }
        $shu = $this->youxi->prepare('SELECT COUNT(*) FROM all_yl WHERE wjid = ?');
        $shu->execute([$playerId]);
        if ((int) $shu->fetchColumn() !== 1) {
            return false;
        }
        $cha = $this->youxi->prepare('SELECT bbyl FROM all_yl WHERE wjid = ? LIMIT 1 FOR UPDATE');
        $cha->execute([$playerId]);
        $yue = $this->shu((string) $cha->fetchColumn());
        if ($fu) {
            if (!self::gou($yue, $n)) {
                return false;
            }
            $xin = $this->jian($yue, $n);
        } else {
            $xin = $this->jia($yue, $n);
        }
        $this->youxi->prepare('UPDATE all_yl SET bbyl = ? WHERE wjid = ?')->execute([$xin, $playerId]);
        $this->youxi->prepare('UPDATE player_char SET silver_bag = ? WHERE player_id = ?')->execute([$xin, $playerId]);

        return true;
    }

    /**
     * @param array{min:int,max:int,carry:int}|null $jieDuan 等级里程碑；只限制本次发的经验，不扣已有经验
     * @return array{ok:bool,up:int,level:int,exp:string,bag:int,granted?:string}
     */
    protected function jiaJingyan(int $playerId, string $n, int $zuiDuo, bool $diuYu, ?array $jieDuan = null): array
    {
        $n = $this->shu($n);
        $kong = ['ok' => false, 'up' => 0, 'level' => 0, 'exp' => '0', 'bag' => 0];
        if (!$this->youxi->inTransaction()) {
            $this->kuanShu();
        }
        if ($n === '0' && $jieDuan === null) {
            return ['ok' => true, 'up' => 0, 'level' => 0, 'exp' => '0', 'bag' => 0];
        }
        $cha = $this->youxi->prepare(
            'SELECT z.dj AS legacy_level, z.bbrl, pc.level, pc.exp
             FROM all_zt z INNER JOIN player_char pc ON pc.player_id = z.wjid
             WHERE z.wjid = ? LIMIT 1'
        );
        $cha->execute([$playerId]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return $kong;
        }
        $iniLevel = 0;
        $iniExp = null;
        $iniBag = 0;
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        try {
            if (class_exists('iniFile', false) && class_exists('DbIniStore', false) && \DbIniStore::fileExists($wenjian)) {
                $ini = new \iniFile($wenjian);
                $iniLevel = (int) $ini->getItem('玩家信息', '等级');
                $expWen = $ini->getItem('玩家信息', '经验');
                $iniExp = $expWen === null ? null : (string) $expWen;
                $iniBag = (int) $ini->getItem('玩家信息', '背包容量');
            }
        } catch (Throwable $e) {
            error_log('exp ini: ' . $e->getMessage());
        }
        $level = max(1, (int) $hang['legacy_level'], (int) $hang['level'], $iniLevel);
        $bag = (int) $hang['bbrl'];
        if ($iniBag > $bag) {
            $bag = $iniBag;
        }
        if ($iniLevel > (int) $hang['level'] && $iniLevel >= (int) $hang['legacy_level'] && $iniExp !== null && $iniExp !== '') {
            $exp = $this->shu($iniExp);
        } else {
            $exp = $this->shu((string) $hang['exp']);
        }
        // 已做过新手阶段的高等级玩家回村补做普通任务，仍领原来的经验。
        if ($jieDuan !== null && $jieDuan['min'] === 0 && $level > $jieDuan['max']) {
            $jieDuan = null;
        }
        if ($jieDuan !== null) {
            $xu = 0;
            $dao = 0;
            for ($lv = $level; $lv < $jieDuan['max']; $lv++) {
                $xu += self::shengJiXuYao($lv);
                if ($lv + 1 <= $jieDuan['min']) {
                    $dao = $xu;
                }
            }
            $shangXian = $level > $jieDuan['max'] ? 0 : $xu + $jieDuan['carry'];
            $max = $this->bi((string) $shangXian, $exp) > 0 ? $this->jian((string) $shangXian, $exp) : '0';
            $min = $this->bi((string) $dao, $exp) > 0 ? $this->jian((string) $dao, $exp) : '0';
            if ($this->bi($n, $min) < 0) $n = $min;
            if ($this->bi($n, $max) > 0) $n = $max;
            if ($n === '0' && $level >= $jieDuan['min']) {
                return ['ok' => true, 'up' => 0, 'level' => $level, 'exp' => $exp, 'bag' => $bag, 'granted' => '0'];
            }
        }
        $exp = $this->jia($exp, $n);
        $up = 0;
        $ci = 0;
        $ding = $this->dengjiDing($playerId);
        if ($jieDuan !== null) $ding = min($ding, $jieDuan['max']);
        // 同一条连接读上限。事务里再去角色库会另开连接改 player_kv，和这里已经锁住的行互相等，领奖就变成系统繁忙。
        $zz = (int) $this->kvZhi($playerId, 'zhuanzhi');
        $shouDong = $zz >= 3 || (int) $this->kvZhi($playerId, 'zz109') >= 99;
        while (!$shouDong && $level < $ding && ($zuiDuo <= 0 || $ci < $zuiDuo)) {
            $xu = (string) self::shengJiXuYao($level);
            if ($this->bi($exp, $xu) < 0) {
                break;
            }
            $exp = $this->jian($exp, $xu);
            $level++;
            $bag += 50;
            $ci++;
            $up = $level;
            if ($diuYu) {
                $exp = '0';
                break;
            }
        }
        $zuiXiao = 1000000 + 50 * ($level - 1);
        if ($bag < $zuiXiao) {
            $bag = $zuiXiao;
        }
        $this->youxi->prepare('UPDATE player_char SET level = ?, exp = ? WHERE player_id = ?')->execute([$level, $exp, $playerId]);
        $this->youxi->prepare('UPDATE all_zt SET dj = ?, bbrl = ? WHERE wjid = ?')->execute([$level, $bag, $playerId]);

        return ['ok' => true, 'up' => $up, 'level' => $level, 'exp' => $exp, 'bag' => $bag, 'granted' => $n];
    }

    private static function shengJiXuYao(int $level): int
    {
        $a = (float) ($level + 1);
        $b = (float) ($level + 2);
        $n = $a * $a * $a * $b + 200.0;
        if (!is_finite($n) || $n >= (float) PHP_INT_MAX) {
            return PHP_INT_MAX;
        }

        return (int) $n;
    }

    /** @param array<string,mixed> $hang @param array<string,mixed> $eff */
    private function xianci(int $playerId, array $hang, array $eff): string
    {
        $id = (int) $hang['item_id'];
        $shang = (int) $hang['max_use'];
        $riShang = (int) $hang['daily_max'];
        $yong = $shang > 0 ? $this->duShu($playerId, 'use_' . $id) : 0;
        $jinri = $riShang > 0 ? $this->jinriCi($playerId, 'daily_use_' . $id, 'daily_use_date_' . $id) : 0;
        $zuYong = 0;
        $zuShang = 0;
        $zuJin = 0;
        $zuRi = 0;
        $biao = '';
        if (!empty($eff['grp'])) {
            $k = sprintf('%08x', crc32((string) $eff['grp']));
            $biao = isset($eff['grp_label']) ? (string) $eff['grp_label'] : (string) $eff['grp'];
            $zuShang = (int) ($eff['grp_max'] ?? 0);
            $zuRi = (int) ($eff['grp_daily'] ?? 0);
            $zuYong = $zuShang > 0 ? $this->duShu($playerId, 'ug_' . $k) : 0;
            $zuJin = $zuRi > 0 ? $this->jinriCi($playerId, 'ugd_' . $k, 'ugdt_' . $k) : 0;
        }

        return self::xianciWen($yong, $shang, $jinri, $riShang, $zuYong, $zuShang, $zuJin, $zuRi, $biao);
    }

    /** @param array<string,mixed> $hang @param array<string,mixed> $eff */
    private function jiCi(int $playerId, array $hang, array $eff): void
    {
        $id = (int) $hang['item_id'];
        $lei = (string) $hang['effect_type'];
        if ((int) $hang['max_use'] > 0 || $lei === 'stat_bonus' || $lei === 'add_hp') {
            $this->jiaShu($playerId, 'use_' . $id, 1);
        }
        if (!empty($eff['grp'])) {
            $k = sprintf('%08x', crc32((string) $eff['grp']));
            $this->chongZhiRi($playerId, 'ugd_' . $k, 'ugdt_' . $k);
            $this->jiaShu($playerId, 'ugd_' . $k, 1);
            $this->jiaShu($playerId, 'ug_' . $k, 1);
        }
        if ((int) $hang['daily_max'] > 0) {
            $this->chongZhiRi($playerId, 'daily_use_' . $id, 'daily_use_date_' . $id);
            $this->jiaShu($playerId, 'daily_use_' . $id, 1);
        }
    }

    private function jinriCi(int $playerId, string $key, string $riKey): int
    {
        if ($this->duShu($playerId, $riKey) !== (int) date('Ymd')) {
            return 0;
        }

        return $this->duShu($playerId, $key);
    }

    private function chongZhiRi(int $playerId, string $key, string $riKey): void
    {
        $jin = (int) date('Ymd');
        if ($this->duShu($playerId, $riKey) === $jin) {
            return;
        }
        $this->sheShu($playerId, $key, 0);
        $this->sheShu($playerId, $riKey, $jin);
    }

    private function duShu(int $playerId, string $key): int
    {
        $cha = $this->youxi->prepare('SELECT value FROM player_stat_bonus WHERE player_id = ? AND attr_key = ?');
        $cha->execute([$playerId, $key]);
        $v = $cha->fetchColumn();

        return $v === false ? 0 : (int) $v;
    }

    private function jiaShu(int $playerId, string $key, int $n): void
    {
        $cha = $this->youxi->prepare('INSERT INTO player_stat_bonus (player_id, attr_key, value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = value + VALUES(value)');
        $cha->execute([$playerId, $key, $n]);
    }

    private function sheShu(int $playerId, string $key, int $n): void
    {
        $cha = $this->youxi->prepare('INSERT INTO player_stat_bonus (player_id, attr_key, value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)');
        $cha->execute([$playerId, $key, $n]);
    }

    /** @param array<string,mixed> $stats @return list<string> */
    private function shuXingWenAn(array $stats): array
    {
        $msg = [];
        foreach ($stats as $k => $v) {
            $k = (string) $k;
            if (!isset(self::SHU_MING[$k]) || (int) $v === 0) {
                continue;
            }
            $msg[] = self::SHU_MING[$k] . ((int) $v > 0 ? '+' : '') . (int) $v;
        }

        return $msg;
    }

    /** @param array<string,mixed> $stats @return list<string> */
    private function jiaShuXing(int $playerId, array $stats): array
    {
        $msg = [];
        foreach ($stats as $k => $v) {
            $k = (string) $k;
            if (!isset(self::SHU_MING[$k]) || (int) $v === 0) {
                continue;
            }
            $this->jiaShu($playerId, $k, (int) $v);
            $msg[] = self::SHU_MING[$k] . ((int) $v > 0 ? '+' : '') . (int) $v;
        }

        return $msg;
    }

    /**
     * @param array<string,mixed> $hang
     * @param array<string,mixed> $eff
     */
    private function baoMingChong(int $playerId, array $hang, array $eff): string
    {
        if (!empty($eff['regen_stack'])) {
            return '';
        }
        $cha = $this->youxi->prepare("SELECT attr_key, value FROM player_stat_bonus WHERE player_id = ? AND attr_key LIKE 'regen\\_n\\_%' AND value > 0");
        $cha->execute([$playerId]);
        foreach ($cha->fetchAll() as $row) {
            if (!is_array($row)) {
                continue;
            }
            $bie = (int) substr((string) $row['attr_key'], 8);
            if ($bie <= 0 || $bie === (int) $hang['item_id']) {
                continue;
            }
            $ming = $this->wuMing($bie);
            $bieEff = [];
            $du = $this->youxi->prepare('SELECT use_effect FROM item_def WHERE id = ?');
            $du->execute([$bie]);
            $raw = $du->fetchColumn();
            if (is_string($raw) && $raw !== '') {
                $jie = json_decode($raw, true);
                $bieEff = is_array($jie) ? $jie : [];
            }
            if (!empty($bieEff['regen_stack'])) {
                continue;
            }

            return '你身上的' . ($ming !== '' ? $ming : '回血效果') . '还剩' . (int) $row['value'] . '次，用完后才能使用' . (string) $hang['name'] . '！';
        }

        return '';
    }

    /**
     * @param array<string,mixed> $hang
     * @param array<string,mixed> $eff
     */
    private function nengZhiLiao(int $playerId, array $hang, array $eff): string
    {
        if (empty($eff['hp_pct']) && empty($eff['mp_pct'])) {
            return '';
        }
        $xue = $this->shangXian($playerId, '血');
        $lan = $this->shangXian($playerId, '蓝');
        if ((!empty($eff['hp_pct']) && $xue <= 0) || (!empty($eff['mp_pct']) && $lan <= 0)) {
            return '请先打开一次状态页，再使用' . $this->mingHtml($hang) . '！<br/>';
        }

        return '';
    }

    private function shangXian(int $playerId, string $jian): int
    {
        $wenjian = 'ache/' . $playerId . '/ztt.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return 0;
        }
        $ini = new \iniFile($wenjian);

        return (int) $ini->getItem('玩家信息', $jian);
    }

    /** @return array{0:int,1:int} */
    private function duDitu(int $playerId): array
    {
        $wenjian = 'ache/' . $playerId . '/user.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return [0, 0];
        }
        $ini = new \iniFile($wenjian);

        return [(int) $ini->getItem('地图坐标', 'x'), (int) $ini->getItem('地图坐标', 'y')];
    }

    private function xieDitu(int $playerId, int $x, int $y): void
    {
        $wenjian = 'ache/' . $playerId . '/user.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return;
        }
        $ini = new \iniFile($wenjian);
        $ini->updItem('地图坐标', ['x' => $x, 'y' => $y]);
    }

    private function eMingZhi(int $playerId): int
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return 0;
        }
        $ini = new \iniFile($wenjian);

        return (int) $ini->getItem('玩家信息', '恶名值');
    }

    private function xieEMing(int $playerId, int $zhi): void
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return;
        }
        $ini = new \iniFile($wenjian);
        $ini->updItem('玩家信息', ['恶名值' => $zhi]);
    }

    private function jiaXue(int $playerId, int $hong, int $lan): void
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !\DbIniStore::fileExists($wenjian)) {
            return;
        }
        $ini = new \iniFile($wenjian);
        $ini->updItem('玩家信息', [
            '红' => (int) $ini->getItem('玩家信息', '红') + $hong,
            '蓝' => (int) $ini->getItem('玩家信息', '蓝') + $lan,
        ]);
    }

    protected function xieDengji(int $playerId, int $level, string $exp, int $bag): void
    {
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        if (class_exists('iniFile', false) && class_exists('DbIniStore', false) && \DbIniStore::fileExists($wenjian)) {
            $ini = new \iniFile($wenjian);
            $ini->updItem('玩家信息', ['等级' => $level, '经验' => $exp, '背包容量' => $bag]);
        }
        $this->qingZhuangtai($playerId);
    }

    private function qingZhuangtai(int $playerId): void
    {
        if (!class_exists('DbIniStore', false)) {
            return;
        }
        \DbIniStore::unlinkPath('ache/' . $playerId . '/ztt.ini');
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

    private function dengjiDing(int $playerId): int
    {
        $zz = (int) $this->kvZhi($playerId, 'zhuanzhi');
        $base = $zz >= 3 ? 119 : ($zz >= 2 ? 99 : 79);
        $opened = (int) $this->kvZhi($playerId, 'level_cap');

        return $opened > $base ? $opened : $base;
    }

    private function kvZhi(int $playerId, string $k): string
    {
        $cha = $this->youxi->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
        $cha->execute([$playerId, $k]);
        $v = $cha->fetchColumn();

        return ($v === false || $v === null || $v === '') ? '0' : (string) $v;
    }

    /**
     * 经验和银两按整数字符串入账。列如果还是普通整数，副本通关那一笔会超出范围，事务里一抛错页面就只剩系统繁忙。
     * 角色库还会把 player_kv.v 改成 TEXT；放在已经锁住这些行的事务里改，两头会一直互相等。锁之前改完。
     */
    private function kuanShu(): void
    {
        static $hao = false;
        if ($hao || $this->youxi->inTransaction()) {
            return;
        }
        $ok = $this->kuanShuLie('player_char', 'exp', 'DECIMAL(30,0) NOT NULL DEFAULT 0');
        $ok = $this->kuanShuLie('player_char', 'silver_bag', 'DECIMAL(30,0) NOT NULL DEFAULT 0') && $ok;
        $ok = $this->kuanShuLie('all_yl', 'bbyl', 'DECIMAL(30,0) NOT NULL DEFAULT 0') && $ok;
        $ok = $this->kuanWenBen('player_kv', 'v') && $ok;
        $ok = $this->kuanJian('player_kv', 'k', 64) && $ok;
        // 领奖会把等级写成当前级，并把背包容量抬到至少一百万。这两列若还是小整数，经验已经加宽后仍会抛错。
        $ok = $this->kuanXiaoZheng('player_char', 'level', 'INT NOT NULL DEFAULT 1') && $ok;
        $ok = $this->kuanXiaoZheng('all_zt', 'dj', 'INT NOT NULL DEFAULT 1') && $ok;
        $ok = $this->kuanDaZheng('all_zt', 'bbrl', 'BIGINT NOT NULL DEFAULT 0') && $ok;
        $ok = $this->jianShengBiao() && $ok;
        $ok = $this->kuanDaZheng('xy_player_sw', 'swzz', 'BIGINT NOT NULL DEFAULT 0') && $ok;
        if ($ok) {
            $hao = true;
        }
    }

    private function kuanShuLie(string $biao, string $lie, string $dingYi): bool
    {
        if (preg_match('/^[a-z0-9_]+$/', $biao) !== 1 || preg_match('/^[a-z0-9_]+$/', $lie) !== 1) {
            return false;
        }
        $type = $this->lieXing($biao, $lie);
        if ($type === '' || !$this->yaoKuanShu($type)) {
            return $type !== '';
        }
        return $this->gaiLie($biao, $lie, $dingYi);
    }

    private function kuanWenBen(string $biao, string $lie): bool
    {
        if (preg_match('/^[a-z0-9_]+$/', $biao) !== 1 || preg_match('/^[a-z0-9_]+$/', $lie) !== 1) {
            return false;
        }
        $type = $this->lieXing($biao, $lie);
        if ($type === '' || str_contains($type, 'text') || str_contains($type, 'blob')) {
            return $type !== '';
        }
        try {
            $this->youxi->exec('ALTER TABLE `' . $biao . '` MODIFY `' . $lie . '` TEXT NULL');
        } catch (Throwable $e) {
            error_log('kuanShu ' . $biao . '.' . $lie . ': ' . $e->getMessage());

            return false;
        }

        return true;
    }

    private function lieXing(string $biao, string $lie): string
    {
        if (preg_match('/^[a-z0-9_]+$/', $biao) !== 1 || preg_match('/^[a-z0-9_]+$/', $lie) !== 1) {
            return '';
        }
        try {
            $cha = $this->youxi->query('SHOW COLUMNS FROM `' . $biao . '` LIKE ' . $this->youxi->quote($lie));
        } catch (Throwable $e) {
            error_log('kuanShu ' . $biao . '.' . $lie . ': ' . $e->getMessage());

            return '';
        }
        if ($cha === false) {
            return '';
        }
        $hang = $cha->fetch();

        return is_array($hang) ? strtolower((string) ($hang['Type'] ?? '')) : '';
    }

    private function yaoKuanShu(string $type): bool
    {
        if (str_contains($type, 'bigint') || str_contains($type, 'text') || str_contains($type, 'blob')) {
            return false;
        }
        if (preg_match('/(?:decimal|numeric)\((\d+)/', $type, $m) === 1) {
            return (int) $m[1] < 30;
        }
        if (preg_match('/(?:var)?char\((\d+)\)/', $type, $m) === 1) {
            return (int) $m[1] < 40;
        }

        return str_contains($type, 'int');
    }

    /** 等级列。普通 INT 已经够用，只放大小整数。缺表时不挡后面的列。 */
    private function kuanXiaoZheng(string $biao, string $lie, string $dingYi): bool
    {
        $type = $this->lieXing($biao, $lie);
        if ($type === '' || !$this->shiXiaoZheng($type)) {
            return true;
        }
        return $this->gaiLie($biao, $lie, $dingYi);
    }

    /** 背包容量和声望。INT 装不下领奖后的新数时，改成 BIGINT。 */
    private function kuanDaZheng(string $biao, string $lie, string $dingYi): bool
    {
        $type = $this->lieXing($biao, $lie);
        if ($type === '' || str_contains($type, 'bigint') || str_contains($type, 'decimal') || str_contains($type, 'text')) {
            return true;
        }
        if (!str_contains($type, 'int')) {
            return true;
        }
        return $this->gaiLie($biao, $lie, $dingYi);
    }

    private function shiXiaoZheng(string $type): bool
    {
        return str_contains($type, 'tinyint') || str_contains($type, 'smallint') || str_contains($type, 'mediumint');
    }

    /** 键名装不下副本标记时加长。已经够长、或不是字符串列时不动。 */
    private function kuanJian(string $biao, string $lie, int $zuiDuan): bool
    {
        $type = $this->lieXing($biao, $lie);
        if ($type === '' || str_contains($type, 'text') || str_contains($type, 'blob')) {
            return $type !== '';
        }
        if (preg_match('/(?:var)?char\((\d+)\)/', $type, $m) !== 1 || (int) $m[1] >= $zuiDuan) {
            return true;
        }

        return $this->gaiLie($biao, $lie, 'VARCHAR(' . $zuiDuan . ') NOT NULL');
    }

    /** 声望表是后来加上的。旧库没有这张表时，带声望的副本领奖会直接抛错。 */
    private function jianShengBiao(): bool
    {
        try {
            $cha = $this->youxi->query("SHOW TABLES LIKE 'xy_player_sw'");
            if ($cha !== false && $cha->fetch() !== false) {
                return true;
            }
            $this->youxi->exec(
                'CREATE TABLE IF NOT EXISTS xy_player_sw (
                    wjid INT NOT NULL,
                    swid INT NOT NULL,
                    swzz BIGINT NOT NULL DEFAULT 0,
                    PRIMARY KEY (wjid, swid)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
            );
        } catch (Throwable $e) {
            error_log('kuanShu xy_player_sw: ' . $e->getMessage());
            $this->kuanCuo = $e->getMessage();

            return false;
        }

        return true;
    }

    private function gaiLie(string $biao, string $lie, string $dingYi): bool
    {
        if (preg_match('/^[a-z0-9_]+$/', $biao) !== 1 || preg_match('/^[a-z0-9_]+$/', $lie) !== 1) {
            return false;
        }
        if (preg_match('/^[A-Z0-9_(), \']+$/i', $dingYi) !== 1) {
            return false;
        }
        try {
            $this->youxi->exec('ALTER TABLE `' . $biao . '` MODIFY `' . $lie . '` ' . $dingYi);

            return true;
        } catch (Throwable $e) {
            $er = preg_replace('/\s+NOT NULL(?:\s+DEFAULT\s+\S+)?/', ' NULL', $dingYi);
            if (is_string($er) && $er !== $dingYi) {
                try {
                    $this->youxi->exec('ALTER TABLE `' . $biao . '` MODIFY `' . $lie . '` ' . $er);

                    return true;
                } catch (Throwable $e2) {
                    $e = $e2;
                }
            }
            error_log('kuanShu ' . $biao . '.' . $lie . ': ' . $e->getMessage());
            $this->kuanCuo = $e->getMessage();

            return false;
        }
    }

    public function kuanCuo(): string
    {
        return $this->kuanCuo;
    }

    /**
     * 领奖事务已经回滚之后调用。按报错把点名的列改宽或补上，调用方再发一次奖。
     * 还在事务里时不改表。
     */
    public function xiuLie(string $cuo): bool
    {
        if ($this->youxi->inTransaction()) {
            return false;
        }
        $this->kuanCuo = '';
        if (stripos($cuo, 'xy_player_sw') !== false && (stripos($cuo, 'exist') !== false || str_contains($cuo, '不存在'))) {
            return $this->jianShengBiao();
        }
        if (preg_match("/(?:column|列|字段)\\s*['`]([a-z0-9_]+)['`]/iu", $cuo, $m) !== 1) {
            return false;
        }
        $lie = strtolower($m[1]);
        $ding = self::LIE_XIU[$lie] ?? null;
        if ($ding === null) {
            return false;
        }
        [$biao, $sql, $jia] = $ding;
        $weiZhi = stripos($cuo, 'unknown column') !== false || str_contains($cuo, '未知');
        if ($weiZhi) {
            if (!$jia || $this->lieXing($biao, $lie) !== '') {
                return $this->lieXing($biao, $lie) !== '' && $this->gaiLie($biao, $lie, $sql);
            }
            try {
                $this->youxi->exec('ALTER TABLE `' . $biao . '` ADD COLUMN `' . $lie . '` ' . $sql);

                return true;
            } catch (Throwable $e) {
                error_log('xiuLie ' . $biao . '.' . $lie . ': ' . $e->getMessage());
                $this->kuanCuo = $e->getMessage();

                return false;
            }
        }
        if ($this->lieXing($biao, $lie) === '') {
            return false;
        }

        return $this->gaiLie($biao, $lie, $sql);
    }

    /** @return array<string,mixed>|null */
    protected function hang(int $playerId, int $rowId, bool $suo): ?array
    {
        $wei = $suo ? ' FOR UPDATE' : '';
        $cha = $this->youxi->prepare(
            'SELECT p.id, p.player_id, p.item_id, p.location, p.qty, p.enhance_lv, p.holes, p.max_holes,
                    p.refine_lv, p.bound, p.item_level, p.locked, p.list_price,
                    d.name, d.color, d.category_id, d.slot_id, d.weight, d.usable, d.stackable,
                    d.level_req, d.effect_type, d.batch_use, d.can_refine, d.can_drop, d.can_sell,
                    d.gem_target, d.bind_type, d.max_use, d.daily_max, d.grade_text, d.extra_lines,
                    d.set_id, d.punch_holes, d.use_effect, d.effect_x, d.effect_y, d.effect_value, d.use_message,
                    d.description, d.extra_desc, d.image, d.type_text, d.sub_type, d.req_class,
                    d.max_stack, d.base_holes, d.enabled, d.grade, d.sell_price, s.name AS slot_name
             FROM player_item p
             JOIN item_def d ON d.id = p.item_id
             LEFT JOIN equip_slot s ON s.id = d.slot_id
             WHERE p.id = ? AND p.player_id = ?' . $wei
        );
        $cha->execute([$rowId, $playerId]);
        $hang = $cha->fetch();

        return is_array($hang) ? $hang : null;
    }

    /** @param list<array{n:int,html:string,gemItemId:int,id:int}> $gems */
    protected function shuXingWen(array $hang, array $gems): string
    {
        $a = [];
        foreach ($this->shuXing((int) $hang['item_id']) as $k => $v) {
            $a[$k] = [$v[0], $v[1], 0];
        }
        if ((int) $hang['category_id'] === 1) {
            $bi = (int) $hang['enhance_lv'] * 3;
            if ($bi > 0) {
                foreach ($a as $k => $v) {
                    if (in_array($k, self::JIA_CHENG, true)) {
                        $a[$k][2] = (int) floor($v[1] * $bi / 100);
                    }
                }
            }
            foreach ($gems as $g) {
                foreach ($this->shuXing($g['gemItemId']) as $k => $v) {
                    if (!isset($a[$k])) {
                        $a[$k] = [0, 0, 0];
                    }
                    $a[$k][0] += $v[0];
                    $a[$k][1] += $v[1];
                }
            }
        }
        $cangHp = false;
        if (class_exists('FactionCampItems') && method_exists('FactionCampItems', 'hideHpLine')) {
            $cangHp = \FactionCampItems::hideHpLine((string) ($hang['extra_desc'] ?? ''));
        }
        $out = '';
        foreach (['hp' => 'HP', 'mp' => 'MP'] as $k => $l) {
            if (!isset($a[$k]) || ($k === 'hp' && $cangHp)) {
                continue;
            }
            $out .= $l . ':' . $a[$k][1] . '(+' . $a[$k][2] . ')<br/>';
        }
        foreach (['atk' => '攻击', 'def' => '防御', 'matk' => '魔攻'] as $k => $l) {
            if (isset($a[$k])) {
                $out .= $l . ':' . $a[$k][0] . '-' . $a[$k][1] . '(+' . $a[$k][2] . ')<br/>';
            }
        }
        foreach (['ind_atk' => '独立攻击', 'ind_def' => '独立防御'] as $k => $l) {
            if (isset($a[$k])) {
                $out .= $l . ':' . $a[$k][1] . '<br/>';
            }
        }
        foreach (['crit_dmg' => '爆伤增幅', 'crit_rate' => '暴击几率', 'dodge_rate' => '闪避几率', 'hit_rate' => '命中几率', 'crit_resist' => '抗暴击率', 'lifesteal' => '吸血'] as $k => $l) {
            if (isset($a[$k])) {
                $out .= $l . ':+' . $a[$k][1] . '%<br/>';
            }
        }
        foreach (['atk' => '攻击元素', 'def' => '防御元素'] as $p => $l) {
            $e = [];
            foreach (['ice' => '冰', 'fire' => '火', 'thunder' => '雷'] as $k => $c) {
                $jian = $p . '_' . $k;
                if (isset($a[$jian]) && $a[$jian][1] != 0) {
                    $e[] = $c . '+' . $a[$jian][1];
                }
            }
            if ($e !== []) {
                $out .= $l . ':' . implode('&nbsp;', $e) . (count($e) === 1 ? '&nbsp;' : '') . '<br/>';
            }
        }

        return $out;
    }

    /** @return array<string,array{0:int,1:int}> */
    private function shuXing(int $itemId): array
    {
        $cha = $this->youxi->prepare('SELECT attr_key, min_val, max_val FROM item_attr WHERE item_id = ?');
        $cha->execute([$itemId]);
        $raw = [];
        foreach ($cha->fetchAll() as $row) {
            if (is_array($row)) {
                $raw[(string) $row['attr_key']] = [(int) $row['min_val'], (int) $row['max_val']];
            }
        }
        $out = [];
        foreach (self::SHU_MING as $k => $_) {
            if (isset($raw[$k])) {
                $out[$k] = $raw[$k];
            }
        }

        return $out;
    }

    /** @return list<array{n:int,html:string,gemItemId:int,id:int}> */
    protected function baoShi(int $rowId): array
    {
        $cha = $this->youxi->prepare(
            'SELECT g.id, g.gem_item_id, d.name, d.color
             FROM player_item_gem g JOIN item_def d ON d.id = g.gem_item_id
             WHERE g.player_item_id = ? ORDER BY g.hole_idx, g.id'
        );
        $cha->execute([$rowId]);
        $lie = [];
        $n = 0;
        foreach ($cha->fetchAll() as $row) {
            if (!is_array($row)) {
                continue;
            }
            $n++;
            $ming = htmlspecialchars((string) $row['name'], ENT_QUOTES, 'UTF-8');
            if ((string) $row['color'] !== '') {
                $ming = '<font color="' . htmlspecialchars((string) $row['color'], ENT_QUOTES, 'UTF-8') . '">' . $ming . '</font>';
            }
            $lie[] = ['n' => $n, 'html' => $ming, 'gemItemId' => (int) $row['gem_item_id'], 'id' => (int) $row['id']];
        }

        return $lie;
    }

    /** @return array<int,int> */
    private function daKongYong(int $rowId): array
    {
        $cha = $this->youxi->prepare('SELECT tool_item_id, used FROM player_item_punch WHERE player_item_id = ?');
        $cha->execute([$rowId]);
        $out = [];
        foreach ($cha->fetchAll() as $row) {
            if (is_array($row)) {
                $out[(int) $row['tool_item_id']] = (int) $row['used'];
            }
        }

        return $out;
    }

    /** @param array<string,mixed> $hang */
    protected function leiWen(array $hang): string
    {
        if ((string) ($hang['type_text'] ?? '') !== '') {
            return (string) $hang['type_text'];
        }

        return match ((int) $hang['category_id']) {
            1 => (int) $hang['slot_id'] === 1
                ? '兵器' . ((string) ($hang['sub_type'] ?? '') !== '' ? '-' . $hang['sub_type'] : '')
                : '防具' . ((string) ($hang['slot_name'] ?? '') !== '' ? '-' . $hang['slot_name'] : ''),
            2 => ((string) ($hang['gem_target'] ?? '') !== '' ? (string) $hang['gem_target'] : '兵器') . '镶物',
            3 => '消耗品',
            4 => '任务物品',
            6 => '书籍',
            default => '其它',
        };
    }

    /** @param array<string,mixed> $hang */
    protected function bangQian(array $hang): string
    {
        $b = (int) ($hang['bind_type'] ?? 0);
        $s = '';
        if (($b & 1) === 1) {
            $s .= '（拾取绑定）';
        }
        if (($b & 2) === 2) {
            $s .= '（装备绑定）';
        }
        if ((string) ($hang['grade'] ?? '') !== '') {
            $s .= '(' . htmlspecialchars((string) $hang['grade'], ENT_QUOTES, 'UTF-8') . '级)';
        }

        return $s;
    }

    /** @param array<string,mixed> $hang */
    protected function mingHtml(array $hang): string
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

    /** @param array<string,mixed> $hang @return array<string,mixed> */
    private function xiao(array $hang): array
    {
        $raw = (string) ($hang['use_effect'] ?? '');
        if ($raw === '') {
            return [];
        }
        $eff = json_decode($raw, true);

        return is_array($eff) ? $eff : [];
    }

    /** @return list<int> */
    private function ziXuan(mixed $raw): array
    {
        if (is_array($raw)) {
            $ids = [];
            foreach ($raw as $v) {
                if ((int) $v > 0) {
                    $ids[] = (int) $v;
                }
            }

            return $ids;
        }
        if ($raw === null || $raw === '') {
            return [];
        }
        $ids = [];
        foreach (explode(',', (string) $raw) as $v) {
            if ((int) $v > 0) {
                $ids[] = (int) $v;
            }
        }

        return $ids;
    }

    /** @param list<int> $ids @return list<array{id:int,name:string}> */
    private function xuanMing(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $wen = implode(',', array_fill(0, count($ids), '?'));
        $cha = $this->youxi->prepare('SELECT id, name FROM item_def WHERE id IN (' . $wen . ')');
        $cha->execute(array_values($ids));
        $ming = [];
        foreach ($cha->fetchAll() as $row) {
            if (is_array($row)) {
                $ming[(int) $row['id']] = (string) $row['name'];
            }
        }
        $out = [];
        foreach ($ids as $id) {
            $out[] = ['id' => $id, 'name' => $ming[$id] ?? ('物品' . $id)];
        }

        return $out;
    }

    /** @return list<array{0:int,1:string}> */
    private function chaiWu(string $list): array
    {
        $out = [];
        foreach (array_filter(explode(',', $list)) as $pian) {
            $a = explode(':', $pian);
            $id = (int) $a[0];
            $n = isset($a[1]) ? $this->shu($a[1]) : '1';
            if ($id > 0 && $this->bi($n, '1') >= 0) {
                $out[] = [$id, $n];
            }
        }

        return $out;
    }

    protected function wuMing(int $id): string
    {
        $cha = $this->youxi->prepare('SELECT name FROM item_def WHERE id = ?');
        $cha->execute([$id]);
        $n = $cha->fetchColumn();

        return $n === false ? '' : (string) $n;
    }

    /** @param list<string> $lines @return list<string> */
    private function paiLiwu(int $itemId, array $lines): array
    {
        $shi = static function (string $line, array $qian): bool {
            foreach ($qian as $p) {
                if (str_starts_with($line, $p)) {
                    return true;
                }
            }

            return false;
        };
        $chai = static function (array $lines, array $tou) use ($shi): array {
            $head = [];
            $lose = '';
            $tail = [];
            foreach ($lines as $line) {
                if (str_starts_with($line, '失去')) {
                    $lose = $line;
                } elseif ($shi($line, $tou)) {
                    $head[] = $line;
                } else {
                    $tail[] = $line;
                }
            }

            return [$head, $lose, $tail];
        };
        if ($itemId === 9430) {
            [$head, $lose, $tail] = $chai($lines, ['银两', '经验', '得到饭团', '得到清酒']);
            $out = $head;
            if ($lose !== '') {
                $out[] = $lose;
            }

            return array_merge($out, $tail);
        }
        if ($itemId === 9431) {
            $head = [];
            $wine = [];
            $lose = '';
            $tail = [];
            foreach ($lines as $line) {
                if (str_starts_with($line, '失去')) {
                    $lose = $line;
                } elseif ($shi($line, ['银两', '经验'])) {
                    $head[] = $line;
                } elseif (str_starts_with($line, '得到桂花酒')) {
                    $wine[] = $line;
                } else {
                    $tail[] = $line;
                }
            }
            $out = array_merge($head, $wine);
            if ($lose !== '') {
                $out[] = $lose;
            }

            return array_merge($out, $tail);
        }
        if ($itemId === 9435) {
            [$head, $lose, $tail] = $chai($lines, ['银两', '经验']);
            $out = $head;
            if ($lose !== '') {
                $out[] = $lose;
            }

            return array_merge($out, $tail);
        }
        if ($itemId === 9436) {
            $head = [];
            $mid = [];
            $lose = '';
            $tail = [];
            foreach ($lines as $line) {
                if (str_starts_with($line, '失去')) {
                    $lose = $line;
                } elseif ($shi($line, ['银两', '经验'])) {
                    $head[] = $line;
                } elseif ($shi($line, ['得到云南白药', '得到灵丹'])) {
                    $mid[] = $line;
                } else {
                    $tail[] = $line;
                }
            }
            $out = array_merge($head, $mid);
            if ($lose !== '') {
                $out[] = $lose;
            }

            return array_merge($out, $tail);
        }
        if ($itemId === 9437 || $itemId === 9445) {
            return $this->paiXinShou($itemId, $lines);
        }

        return $lines;
    }

    /** @param list<string> $lines @return list<string> */
    private function paiXinShou(int $itemId, array $lines): array
    {
        $head = [];
        $lose = '';
        $tail = [];
        $pack77 = [];
        foreach ($lines as $line) {
            if (str_starts_with($line, '失去')) {
                $lose = $line;
            } elseif (str_starts_with($line, '银两') || str_starts_with($line, '经验')) {
                $head[] = $line;
            } elseif ($itemId === 9445 && str_starts_with($line, '得到新手礼包（77级）')) {
                $pack77[] = $line;
            } else {
                $tail[] = $line;
            }
        }
        $qian = $itemId === 9437
            ? ['得到猕猴桃干', '得到苹果', '得到【易容丹】', '得到【神秘蟠桃】']
            : [];
        $hou = $itemId === 9437
            ? ['得到【宠物经验卷】', '得到【宠物经验卷（大）】', '得到新手礼包（65级）', '得到【蟠桃】', '得到【三千年蟠桃】']
            : ['得到红苹果', '得到【宠物经验卷（大）】', '得到回城卷', '得到【五级防具强化玉】(防)', '得到【三千年蟠桃】', '得到【六千年蟠桃】', '得到【九千年蟠桃】'];
        $sortedHead = [];
        foreach ($qian as $pfx) {
            foreach ($tail as $i => $line) {
                if (str_starts_with($line, $pfx)) {
                    $sortedHead[] = $line;
                    unset($tail[$i]);
                }
            }
        }
        $sortedTail = [];
        foreach ($hou as $pfx) {
            foreach ($tail as $i => $line) {
                if (str_starts_with($line, $pfx)) {
                    $sortedTail[] = $line;
                    unset($tail[$i]);
                }
            }
        }
        $out = array_merge($head, $pack77, $sortedHead);
        if ($lose !== '') {
            $out[] = $lose;
        }

        return array_merge($out, $sortedTail, array_values($tail));
    }

    private function suiJi(string $v): string
    {
        $v = trim($v);
        if (preg_match('/^(\d+)\s*-\s*(\d+)$/', $v, $m) === 1) {
            $a = (float) $m[1];
            $b = (float) $m[2];
            if ($a > $b) {
                [$a, $b] = [$b, $a];
            }
            $x = $a + floor((mt_rand() / (mt_getrandmax() + 1.0)) * ($b - $a + 1));

            return $this->shu(sprintf('%.0f', $x));
        }

        return $this->shu($v);
    }

    private function faLing(int $playerId): string
    {
        $token = bin2hex(random_bytes(16));
        $cha = $this->youxi->prepare(
            "INSERT INTO player_state_kv (player_id, domain, section_name, field_name, field_value, seq)
             VALUES (?, 'dropcfm', 'token', '0', ?, ?)
             ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), seq = VALUES(seq)"
        );
        $cha->execute([$playerId, $token, time()]);

        return $token;
    }

    private function yongLing(int $playerId, string $token): bool
    {
        $token = preg_replace('/[^a-f0-9]/i', '', $token) ?? '';
        if (strlen($token) !== 32) {
            return false;
        }
        $this->youxi->beginTransaction();
        try {
            $cha = $this->youxi->prepare("SELECT field_value, seq FROM player_state_kv WHERE player_id = ? AND domain = 'dropcfm' AND section_name = 'token' LIMIT 1 FOR UPDATE");
            $cha->execute([$playerId]);
            $hang = $cha->fetch();
            if (!is_array($hang)) {
                $this->youxi->rollBack();

                return false;
            }
            if (time() - (int) $hang['seq'] > 600) {
                $this->youxi->prepare("DELETE FROM player_state_kv WHERE player_id = ? AND domain = 'dropcfm' AND section_name = 'token'")->execute([$playerId]);
                $this->youxi->commit();

                return false;
            }
            if (!hash_equals((string) $hang['field_value'], $token)) {
                $this->youxi->rollBack();

                return false;
            }
            $this->youxi->prepare("DELETE FROM player_state_kv WHERE player_id = ? AND domain = 'dropcfm' AND section_name = 'token'")->execute([$playerId]);
            $this->youxi->commit();

            return true;
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            throw $e;
        }
    }

    protected function jiLu(int $playerId, int $itemId, int $rowId, string $loc, string $delta, string $after, string $reason): void
    {
        $cha = $this->youxi->prepare('INSERT INTO item_log (player_id, item_id, player_item_id, location, delta, qty_after, reason, operator) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $cha->execute([$playerId, $itemId, $rowId, $loc, $this->shuDai($delta), $this->shu($after), $reason, '']);
    }

    protected function suo(int $playerId): bool
    {
        $this->kuanShu();
        $cha = $this->youxi->prepare('SELECT GET_LOCK(?, 5)');
        $cha->execute(['hxbag' . $playerId]);

        return (int) $cha->fetchColumn() === 1;
    }

    protected function jiesuo(int $playerId): void
    {
        $cha = $this->youxi->prepare('SELECT RELEASE_LOCK(?)');
        $cha->execute(['hxbag' . $playerId]);
    }

    protected function shu(string $v): string
    {
        return self::shuJing($v);
    }

    protected function jia(string $a, string $b): string
    {
        return self::jiaJing($a, $b);
    }

    protected function jian(string $a, string $b): string
    {
        $a = $this->shu($a);
        $b = $this->shu($b);
        $i = strlen($a) - 1;
        $j = strlen($b) - 1;
        $jie = 0;
        $out = '';
        while ($i >= 0) {
            $x = (int) $a[$i] - $jie;
            $y = $j >= 0 ? (int) $b[$j] : 0;
            if ($x < $y) {
                $x += 10;
                $jie = 1;
            } else {
                $jie = 0;
            }
            $out = (string) ($x - $y) . $out;
            $i--;
            $j--;
        }

        return $this->shu($out);
    }

    protected function bi(string $a, string $b): int
    {
        return self::biJing($a, $b);
    }

    private function jinZheng(string $n): bool
    {
        return $this->bi($this->shu($n), (string) PHP_INT_MAX) <= 0;
    }

    private function shuDai(string $v): string
    {
        $fu = isset($v[0]) && $v[0] === '-';
        $n = $this->shu($fu ? substr($v, 1) : $v);

        return $fu ? '-' . $n : $n;
    }

    private static function shuJing(string $v): string
    {
        $s = ltrim(preg_replace('/\D/', '', $v) ?? '', '0');

        return $s === '' ? '0' : $s;
    }

    private static function jiaJing(string $a, string $b): string
    {
        $a = self::shuJing($a);
        $b = self::shuJing($b);
        $i = strlen($a) - 1;
        $j = strlen($b) - 1;
        $jin = 0;
        $out = '';
        while ($i >= 0 || $j >= 0 || $jin > 0) {
            $x = $i >= 0 ? (int) $a[$i] : 0;
            $y = $j >= 0 ? (int) $b[$j] : 0;
            $n = $x + $y + $jin;
            $out = (string) ($n % 10) . $out;
            $jin = intdiv($n, 10);
            $i--;
            $j--;
        }

        return self::shuJing($out);
    }

    private static function biJing(string $a, string $b): int
    {
        $a = self::shuJing($a);
        $b = self::shuJing($b);
        if (strlen($a) !== strlen($b)) {
            return strlen($a) <=> strlen($b);
        }

        return $a <=> $b;
    }
}

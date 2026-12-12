<?php

declare(strict_types=1);

namespace Hxxy\Player;

use PDOException;
use Throwable;

/**
 * 银两商店的买入、卖出、回购。
 *
 * 和背包共用 hxbag 加角色号这把锁。钱和物品在同一笔事务里改，
 * 负重不够或背包放不下就整笔回滚，不会扣了钱却没拿到东西。
 */
trait ShopDongzuo
{
    private const HUI_MIAO = 600;

    public function dian(int $playerId, string $npcc): ShopMian
    {
        $fen = ShopConfig::fen($npcc);
        if ($fen === null || !IdService::isValidPlayerId($playerId)) {
            return $this->kongMian('没有这个商店<br/>');
        }
        if ($fen['mai']) {
            $hang = $this->keMai($playerId, $fen['shop']);
            $mode = 'sell';
            $kong = '身上没有可以卖的东西<br/>';
        } else {
            $hang = [];
            foreach ((new ShopConfig($this->youxi))->huoJia($fen['shop']) as $huo) {
                $hang[] = [
                    'nameHtml' => $this->mingHtml($huo),
                    'price' => (string) $huo['price'],
                    'qty' => '',
                    'npc' => $fen['shop'] . '_' . (int) $huo['item_id'],
                    'note' => '',
                ];
            }
            $mode = 'buy';
            $kong = '这里暂时没有东西卖<br/>';
        }
        [$yin, $yong, $rong] = $this->zhang($playerId);

        return new ShopMian($fen['shop'], $yin, $yong, $rong, $mode, $hang, $hang === [] ? $kong : '', '');
    }

    public function pin(int $playerId, string $npcc): ShopPin
    {
        $fen = ShopConfig::fen($npcc);
        $kong = $this->kongPin(false, '');
        if ($fen === null || !IdService::isValidPlayerId($playerId)) {
            return $kong;
        }
        if ($fen['mai']) {
            if ($fen['arg'] <= 0) {
                return $this->kongPin(true, $fen['shop']);
            }
            $hang = $this->hang($playerId, $fen['arg'], false);
            if ($hang === null || (string) $hang['location'] !== 'bag') {
                return $this->kongPin(true, $fen['shop']);
            }
            $yuan = $this->maiBu($hang);
            if ($yuan !== '') {
                return $this->pinZi($hang, true, $fen['shop'], '0', '', '', '', $yuan);
            }
            $jia = ShopConfig::qian($hang['sell_price'] ?? '0');
            $di = 'mai_' . $fen['shop'] . '_' . (int) $hang['id'];
            $quan = $this->shu((string) $hang['qty']);
            $gai = $this->bi($quan, '9999') > 0 ? '9999' : $quan;

            return $this->pinZi($hang, true, $fen['shop'], $jia, $di . '_0', $di, $di . '_' . $gai);
        }
        if ($fen['arg'] <= 0) {
            return $kong;
        }
        $huo = (new ShopConfig($this->youxi))->shangPin($fen['shop'], $fen['arg']);
        if ($huo === null) {
            return $kong;
        }
        $huo['enhance_lv'] = 0;
        $di = $fen['shop'] . '_' . (int) $huo['item_id'];

        return $this->pinZi($huo, false, $fen['shop'], (string) $huo['price'], $di . '_0', $di, '');
    }

    public function jieSuan(int $playerId, string $npcc, string $postCount): ShopJieguo
    {
        $fen = ShopConfig::fen($npcc);
        if ($fen === null) {
            return new ShopJieguo(false, '没有这个商品！<br/>', '0');
        }
        $liang = $fen['qty'];
        if ($liang <= 0) {
            $wen = trim($postCount);
            if ($wen === '' || !ctype_digit($wen)) {
                $cuo = $fen['mai'] ? '请输入正确的卖出数量！<br/>' : '请输入正确的购买数量！<br/>';

                return new ShopJieguo(false, $cuo, $fen['mai'] ? 'mai_' . $fen['shop'] : $fen['shop']);
            }
            $liang = (int) $wen;
        }
        if ($fen['mai']) {
            return $this->maiChu($playerId, $fen['arg'], $liang, $fen['shop']);
        }

        return $this->maiRu($playerId, $fen['shop'], $fen['arg'], $liang);
    }

    public function huiYe(int $playerId, string $npcc): ShopMian
    {
        $fen = ShopConfig::fen($npcc);
        if ($fen === null || !IdService::isValidPlayerId($playerId)) {
            return $this->kongMian('没有这个商店<br/>');
        }
        $notice = '';
        if ($fen['arg'] > 0) {
            $notice = $this->huiGou($playerId, $fen['arg'])->html;
        }
        if (!$this->suo($playerId)) {
            return new ShopMian($fen['shop'], '0', '0', '0', 'back', [], '系统繁忙，请稍后再试！<br/>', $notice);
        }
        try {
            $this->biao();
            $this->youxi->beginTransaction();
            $this->saoHui($playerId);
            $hang = $this->huiLie($playerId, $fen['shop']);
            $this->youxi->commit();
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            error_log('huiYe: ' . $e->getMessage());
            $hang = [];
            $notice .= '回购列表打不开！<br/>';
        } finally {
            $this->jiesuo($playerId);
        }
        [$yin, $yong, $rong] = $this->zhang($playerId);

        return new ShopMian(
            $fen['shop'],
            $yin,
            $yong,
            $rong,
            'back',
            $hang,
            $hang === [] ? '没有可以回购的东西<br/>' : '',
            $notice
        );
    }

    public function maiRu(int $playerId, string $shopKey, int $itemId, int $qty): ShopJieguo
    {
        $hui = $shopKey === '' ? '0' : $shopKey;
        if (!IdService::isValidPlayerId($playerId)) {
            return new ShopJieguo(false, '没有这个商品！<br/>', $hui);
        }
        if ($qty < 1 || $qty > 9999) {
            return new ShopJieguo(false, '请输入正确的购买数量！<br/>', $hui);
        }
        if (!$this->suo($playerId)) {
            return new ShopJieguo(false, '系统繁忙，请稍后再试！<br/>', $hui);
        }
        try {
            $huo = (new ShopConfig($this->youxi))->shangPin($shopKey, $itemId);
            if ($huo === null) {
                return new ShopJieguo(false, '没有这个商品！<br/>', $hui);
            }
            $this->youxi->beginTransaction();
            $zong = $this->cheng((string) $huo['price'], $qty);
            $zhong = $this->cheng((string) (int) $huo['weight'], $qty);
            if ($this->chaoZhong($playerId, $zhong)) {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '你的负重不足！<br/>', $hui);
            }
            if (!$this->gaiYinliang($playerId, '-' . $zong)) {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '你的银两不足！<br/>', $hui);
            }
            $fa = $this->faWu($playerId, $itemId, (string) $qty, 'npc_shop');
            if ($fa !== 'ok') {
                $this->youxi->rollBack();
                $wen = $fa === 'man' ? '背包放不下这件东西！<br/>' : '购买失败！<br/>';

                return new ShopJieguo(false, $wen, $hui);
            }
            $this->youxi->commit();
            $ming = $this->mingHtml($huo);

            return new ShopJieguo(true, '你花了' . $this->yinWen($zong) . '，购买了' . $ming . 'x' . $qty . '<br/>', $hui);
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            error_log('maiRu: ' . $e->getMessage());

            return new ShopJieguo(false, '购买失败！<br/>', $hui);
        } finally {
            $this->jiesuo($playerId);
        }
    }

    public function maiChu(int $playerId, int $rowId, int $qty, string $shopKey = ''): ShopJieguo
    {
        $hui = $shopKey === '' ? '0' : 'mai_' . $shopKey;
        if (!IdService::isValidPlayerId($playerId) || $rowId <= 0) {
            return new ShopJieguo(false, '没有这件东西！<br/>', $hui);
        }
        if ($qty < 1 || $qty > 9999) {
            return new ShopJieguo(false, '请输入正确的卖出数量！<br/>', $hui);
        }
        if (!$this->suo($playerId)) {
            return new ShopJieguo(false, '系统繁忙，请稍后再试！<br/>', $hui);
        }
        try {
            $this->biao();
            $this->youxi->beginTransaction();
            $hang = $this->hang($playerId, $rowId, true);
            if ($hang === null || (string) $hang['location'] !== 'bag') {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '没有这件东西！<br/>', $hui);
            }
            $bu = $this->maiBu($hang);
            if ($bu !== '') {
                $this->youxi->rollBack();

                return new ShopJieguo(false, $bu, $hui);
            }
            $dan = ShopConfig::qian($hang['sell_price'] ?? '0');
            $you = $this->shu((string) $hang['qty']);
            if ($this->bi((string) $qty, $you) > 0) {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '你没有这么多！<br/>', $hui);
            }
            $du = $this->duTe($hang);
            $liu = 0;
            if ($du) {
                if ($this->bi((string) $qty, $you) !== 0) {
                    $this->youxi->rollBack();

                    return new ShopJieguo(false, '这件东西要整件卖出！<br/>', $hui);
                }
                $geng = $this->youxi->prepare("UPDATE player_item SET location = 'shopback' WHERE id = ? AND player_id = ? AND location = 'bag' AND locked = 0");
                $geng->execute([$rowId, $playerId]);
                if ($geng->rowCount() !== 1) {
                    $this->youxi->rollBack();

                    return new ShopJieguo(false, '出售失败！<br/>', $hui);
                }
                $this->jiLu($playerId, (int) $hang['item_id'], $rowId, 'shopback', '-' . $you, $you, 'npc_sell');
                $liu = $rowId;
            } else {
                $sheng = $this->kou($playerId, $rowId, (string) $qty, 'npc_sell');
                if ($sheng === false) {
                    $this->youxi->rollBack();

                    return new ShopJieguo(false, '出售失败！<br/>', $hui);
                }
            }
            $zong = $this->cheng($dan, $qty);
            if (!$this->gaiYinliang($playerId, $zong)) {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '出售失败！<br/>', $hui);
            }
            $ji = $this->youxi->prepare('INSERT INTO shop_buyback (player_id, item_id, player_item_id, qty, unit_price, created_at, used) VALUES (?, ?, ?, ?, ?, ?, 0)');
            $ji->execute([$playerId, (int) $hang['item_id'], $liu, (string) $qty, $dan, time()]);
            $this->youxi->commit();
            $ming = $this->mingHtml($hang);

            return new ShopJieguo(true, '你卖掉了' . $ming . 'x' . $qty . '，得到' . $this->yinWen($zong) . '<br/>', $hui);
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            error_log('maiChu: ' . $e->getMessage());

            return new ShopJieguo(false, '出售失败！<br/>', $hui);
        } finally {
            $this->jiesuo($playerId);
        }
    }

    public function huiGou(int $playerId, int $jiId): ShopJieguo
    {
        if (!IdService::isValidPlayerId($playerId) || $jiId <= 0) {
            return new ShopJieguo(false, '这件东西已经不能回购了！<br/>', '0');
        }
        if (!$this->suo($playerId)) {
            return new ShopJieguo(false, '系统繁忙，请稍后再试！<br/>', '0');
        }
        try {
            $this->biao();
            $this->youxi->beginTransaction();
            $this->saoHui($playerId);
            $cha = $this->youxi->prepare(
                'SELECT b.id, b.item_id, b.player_item_id, b.qty, b.unit_price, b.created_at, d.name, d.color, d.weight
                 FROM shop_buyback b
                 JOIN item_def d ON d.id = b.item_id
                 WHERE b.id = ? AND b.player_id = ? AND b.used = 0
                 LIMIT 1 FOR UPDATE'
            );
            $cha->execute([$jiId, $playerId]);
            $hang = $cha->fetch();
            if (!is_array($hang) || time() - (int) $hang['created_at'] > self::HUI_MIAO) {
                $this->youxi->commit();

                return new ShopJieguo(false, '这件东西已经不能回购了！<br/>', '0');
            }
            $liang = $this->shu((string) $hang['qty']);
            $dan = ShopConfig::qian($hang['unit_price'] ?? '0');
            $zong = $this->cheng($dan, (int) $liang);
            $zhong = $this->cheng((string) (int) $hang['weight'], (int) $liang);
            if ($this->chaoZhong($playerId, $zhong)) {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '你的负重不足！<br/>', '0');
            }
            if (!$this->gaiYinliang($playerId, '-' . $zong)) {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '你的银两不足！<br/>', '0');
            }
            $liu = (int) $hang['player_item_id'];
            if ($liu > 0) {
                $geng = $this->youxi->prepare("UPDATE player_item SET location = 'bag' WHERE id = ? AND player_id = ? AND location = 'shopback'");
                $geng->execute([$liu, $playerId]);
                if ($geng->rowCount() !== 1) {
                    $this->youxi->rollBack();

                    return new ShopJieguo(false, '回购失败！<br/>', '0');
                }
                $this->jiLu($playerId, (int) $hang['item_id'], $liu, 'bag', $liang, $liang, 'npc_buyback');
            } else {
                $fa = $this->faWu($playerId, (int) $hang['item_id'], $liang, 'npc_buyback');
                if ($fa !== 'ok') {
                    $this->youxi->rollBack();
                    $wen = $fa === 'man' ? '背包放不下这件东西！<br/>' : '回购失败！<br/>';

                    return new ShopJieguo(false, $wen, '0');
                }
            }
            $yong = $this->youxi->prepare('UPDATE shop_buyback SET used = 1 WHERE id = ? AND player_id = ? AND used = 0');
            $yong->execute([$jiId, $playerId]);
            if ($yong->rowCount() !== 1) {
                $this->youxi->rollBack();

                return new ShopJieguo(false, '回购失败！<br/>', '0');
            }
            $this->youxi->commit();
            $ming = $this->mingHtml($hang);

            return new ShopJieguo(true, '你花了' . $this->yinWen($zong) . '，买回了' . $ming . 'x' . $liang . '<br/>', '0');
        } catch (Throwable $e) {
            if ($this->youxi->inTransaction()) {
                $this->youxi->rollBack();
            }
            error_log('huiGou: ' . $e->getMessage());

            return new ShopJieguo(false, '回购失败！<br/>', '0');
        } finally {
            $this->jiesuo($playerId);
        }
    }

    /**
     * @param array<string,mixed> $hang
     */
    private function pinZi(array $hang, bool $sell, string $shop, string $jia, string $form, string $kuai, string $quan, string $reason = ''): ShopPin
    {
        $bao = isset($hang['id']) ? $this->baoShi((int) $hang['id']) : [];

        return new ShopPin(
            true,
            $sell,
            $shop,
            $reason,
            $this->mingHtml($hang),
            $this->leiWen($hang),
            $this->bangQian($hang),
            (string) ($hang['description'] ?? ''),
            (string) ($hang['extra_desc'] ?? ''),
            $this->shuXingWen($hang, $bao),
            (int) ($hang['level_req'] ?? 0),
            (int) ($hang['category_id'] ?? 0),
            (int) ($hang['weight'] ?? 0),
            $jia,
            $form,
            $kuai,
            $quan
        );
    }

    /** @param array<string,mixed> $hang */
    private function maiBu(array $hang): string
    {
        if ((int) ($hang['locked'] ?? 0) === 1) {
            return '物品已上锁，不能出售！<br/>';
        }
        if ((int) ($hang['bound'] ?? 0) === 1) {
            return '绑定的物品不能出售！<br/>';
        }
        if ((int) ($hang['can_sell'] ?? 0) !== 1 || (int) ($hang['enabled'] ?? 1) !== 1) {
            return '店里不收这件东西！<br/>';
        }
        if (ShopConfig::qian($hang['sell_price'] ?? '0') === '0') {
            return '店里不收这件东西！<br/>';
        }

        return '';
    }

    /** @param array<string,mixed> $hang */
    private function duTe(array $hang): bool
    {
        if ((int) ($hang['stackable'] ?? 0) !== 1) {
            return true;
        }
        if ((int) ($hang['holes'] ?? 0) > 0 || (int) ($hang['enhance_lv'] ?? 0) > 0 || (int) ($hang['refine_lv'] ?? 0) > 0) {
            return true;
        }
        if ((int) ($hang['item_level'] ?? 0) > 0) {
            return true;
        }
        $cha = $this->youxi->prepare('SELECT COUNT(*) FROM player_item_gem WHERE player_item_id = ?');
        $cha->execute([(int) $hang['id']]);

        return (int) $cha->fetchColumn() > 0;
    }

    /**
     * @return list<array{nameHtml:string,price:string,qty:string,npc:string,note:string}>
     */
    private function keMai(int $playerId, string $shop): array
    {
        $cha = $this->youxi->prepare(
            "SELECT p.id, p.qty, p.enhance_lv, d.name, d.color, d.sell_price
             FROM player_item p
             JOIN item_def d ON d.id = p.item_id
             WHERE p.player_id = ? AND p.location = 'bag' AND p.qty > 0 AND p.locked = 0 AND p.bound = 0
               AND d.can_sell = 1 AND d.enabled = 1 AND CAST(d.sell_price AS DECIMAL(65,0)) > 0
             ORDER BY p.id"
        );
        $cha->execute([$playerId]);
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $lie[] = [
                'nameHtml' => $this->mingHtml($hang),
                'price' => ShopConfig::qian($hang['sell_price'] ?? '0'),
                'qty' => $this->shu((string) $hang['qty']),
                'npc' => 'mai_' . $shop . '_' . (int) $hang['id'],
                'note' => '',
            ];
        }

        return $lie;
    }

    /**
     * @return list<array{nameHtml:string,price:string,qty:string,npc:string,note:string}>
     */
    private function huiLie(int $playerId, string $shop): array
    {
        $this->biao();
        $xian = time() - self::HUI_MIAO;
        $cha = $this->youxi->prepare(
            'SELECT b.id, b.qty, b.unit_price, b.created_at, b.player_item_id, d.name, d.color, p.enhance_lv
             FROM shop_buyback b
             JOIN item_def d ON d.id = b.item_id
             LEFT JOIN player_item p ON p.id = b.player_item_id
             WHERE b.player_id = ? AND b.used = 0 AND b.created_at >= ?
             ORDER BY b.id DESC'
        );
        $cha->execute([$playerId, $xian]);
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $liang = $this->shu((string) $hang['qty']);
            $dan = ShopConfig::qian($hang['unit_price'] ?? '0');
            $sheng = self::HUI_MIAO - (time() - (int) $hang['created_at']);
            if ($sheng < 0) {
                $sheng = 0;
            }
            $lie[] = [
                'nameHtml' => $this->mingHtml($hang),
                'price' => $this->cheng($dan, (int) $liang),
                'qty' => $liang,
                'npc' => $shop . '_' . (int) $hang['id'],
                'note' => '还剩' . (string) (int) ceil($sheng / 60) . '分钟',
            ];
        }

        return $lie;
    }

    private function saoHui(int $playerId): void
    {
        $this->biao();
        $xian = time() - self::HUI_MIAO;
        $cha = $this->youxi->prepare('SELECT id, player_item_id FROM shop_buyback WHERE player_id = ? AND used = 0 AND created_at < ? FOR UPDATE');
        $cha->execute([$playerId, $xian]);
        $guo = $cha->fetchAll();
        foreach ($guo as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $liu = (int) $hang['player_item_id'];
            if ($liu > 0) {
                $this->youxi->prepare('DELETE FROM player_item_gem WHERE player_item_id = ?')->execute([$liu]);
                $this->youxi->prepare('DELETE FROM player_item_punch WHERE player_item_id = ?')->execute([$liu]);
                $this->youxi->prepare("DELETE FROM player_item WHERE id = ? AND player_id = ? AND location = 'shopback'")->execute([$liu, $playerId]);
            }
            $this->youxi->prepare('UPDATE shop_buyback SET used = 1 WHERE id = ? AND player_id = ?')->execute([(int) $hang['id'], $playerId]);
        }
    }

    private function biao(): void
    {
        if ($this->youxi->inTransaction()) {
            return;
        }
        $this->youxi->exec(
            'CREATE TABLE IF NOT EXISTS shop_buyback (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                player_id INT NOT NULL,
                item_id INT NOT NULL,
                player_item_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
                qty VARCHAR(40) NOT NULL,
                unit_price VARCHAR(40) NOT NULL,
                created_at INT UNSIGNED NOT NULL,
                used TINYINT NOT NULL DEFAULT 0,
                PRIMARY KEY (id),
                KEY idx_shop_bb (player_id, used, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
    }

    /** @return array{0:string,1:string,2:string} */
    private function zhang(int $playerId): array
    {
        return [$this->yin($playerId), $this->yongZhong($playerId), $this->beiBaoRongLiangXianZhi($playerId)];
    }

    private function yin(int $playerId): string
    {
        $cha = $this->youxi->prepare('SELECT bbyl FROM all_yl WHERE wjid = ? LIMIT 1');
        $cha->execute([$playerId]);
        $v = $cha->fetchColumn();

        return $v === false ? '0' : $this->shu((string) $v);
    }

    private function yongZhong(int $playerId): string
    {
        $cha = $this->youxi->prepare(
            "SELECT CAST(COALESCE(SUM(CAST(p.qty AS DECIMAL(65,0)) * d.weight), 0) AS CHAR)
             FROM player_item p
             JOIN item_def d ON d.id = p.item_id
             WHERE p.player_id = ? AND p.location IN ('bag', 'listing')"
        );
        $cha->execute([$playerId]);

        return $this->shu((string) $cha->fetchColumn());
    }

    // 方法名要与 BagService 返回背包、仓库两个容量的方法区分开。
    private function beiBaoRongLiangXianZhi(int $playerId): string
    {
        $iniBag = 0;
        $wenjian = 'ache/' . $playerId . '/zt.ini';
        try {
            if (class_exists('iniFile', false) && class_exists('DbIniStore', false) && \DbIniStore::fileExists($wenjian)) {
                $iniBag = (int) (new \iniFile($wenjian))->getItem('玩家信息', '背包容量');
            }
        } catch (Throwable $e) {
            error_log('bag ini: ' . $e->getMessage());
        }
        if ($iniBag > 0) {
            $bag = $iniBag;
        } else {
            $cha = $this->youxi->prepare('SELECT bbrl FROM all_zt WHERE wjid = ? LIMIT 1');
            $cha->execute([$playerId]);
            $bag = (int) $cha->fetchColumn();
        }
        try {
            $kv = $this->youxi->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1');
            $kv->execute([$playerId, 'ruyi_until']);
            $until = $kv->fetchColumn();
            if (is_string($until) && $until !== '' && $until >= date('Y-m-d H:i:s')) {
                $bag += 10000;
            }
        } catch (PDOException) {
        }

        return (string) max(0, $bag);
    }

    private function chaoZhong(int $playerId, string $zaiJia): bool
    {
        if ($this->bi($zaiJia, '0') <= 0) {
            return false;
        }

        return $this->bi($this->jia($this->yongZhong($playerId), $zaiJia), $this->beiBaoRongLiangXianZhi($playerId)) > 0;
    }

    private function cheng(string $a, int $b): string
    {
        $a = $this->shu($a);
        if ($b <= 0 || $a === '0') {
            return '0';
        }
        if ($b === 1) {
            return $a;
        }
        $jin = 0;
        $out = '';
        for ($i = strlen($a) - 1; $i >= 0; $i--) {
            $x = ((int) $a[$i]) * $b + $jin;
            $out = (string) ($x % 10) . $out;
            $jin = intdiv($x, 10);
        }
        if ($jin > 0) {
            $out = (string) $jin . $out;
        }

        return $this->shu($out);
    }

    private function yinWen(string $v): string
    {
        $s = $this->shu($v);
        if ($s === '0') {
            return '0两';
        }
        $n = strlen($s);
        $yy = (int) substr($s, max(0, $n - 4));
        $w = $n > 4 ? (int) substr($s, max(0, $n - 8), min(4, $n - 4)) : 0;
        $y = $n > 8 ? (int) substr($s, max(0, $n - 12), min(4, $n - 8)) : 0;
        $z = $n > 12 ? ltrim(substr($s, 0, $n - 12), '0') : '';
        if ($z !== '') {
            $out = $z . '兆' . $y . '亿' . $w . '万' . $yy;
        } elseif ($y > 0) {
            $out = $y . '亿' . $w . '万' . $yy;
        } elseif ($w > 0) {
            $out = $w . '万' . $yy;
        } else {
            $out = (string) $yy;
        }

        return $out . '两';
    }

    private function kongMian(string $empty): ShopMian
    {
        return new ShopMian('', '0', '0', '0', 'buy', [], $empty, '');
    }

    private function kongPin(bool $sell, string $shop): ShopPin
    {
        return new ShopPin(false, $sell, $shop, '', '', '', '', '', '', '', 0, 0, 0, '0', '', '', '');
    }
}

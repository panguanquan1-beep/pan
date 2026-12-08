<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 旧页面还在用的发放和银两入口。
 * 成功时的返回值和原来一致：发放返回当前数量，加减银两返回新余额，失败返回 false。
 * 背包发放和背包银两走 faDaoJu、faYinLiang，包在背包自己的事务里。
 */
trait BagJiu
{
    public function legacyGive(mixed $pid, mixed $item, mixed $n, mixed $reason = '', mixed $op = '', mixed $loc = 'bag'): int|string|false
    {
        $pid = (int) $pid;
        $item = (int) $item;
        $liang = $this->shu((string) $n);
        $wei = strtolower(preg_replace('/[^a-z_]/', '', (string) $loc) ?? '');
        if ($wei === '') {
            $wei = 'bag';
        }
        if ($pid <= 0 || $this->bi($liang, '1') < 0) {
            return false;
        }
        $yuan = (string) $reason;
        $cao = (string) $op;
        if ($cao !== '') {
            $yuan .= ':' . $cao;
        }
        $wai = $this->youxi->inTransaction();
        if (!$wai) {
            $this->kaiShiWu();
        }
        try {
            $cheng = $wei === 'bag'
                ? $this->faDaoJu($pid, $item, $liang, $yuan) === 'ok'
                : $this->faKu($pid, $item, $liang, $yuan, $wei);
            if (!$cheng) {
                if (!$wai && $this->youxi->inTransaction()) {
                    $this->cheHuiWu();
                }

                return false;
            }
            $sheng = $this->shuLiang($pid, $item, $wei);
            if (!$wai) {
                $this->tiJiaoWu();
            }

            return $sheng;
        } catch (\Throwable) {
            if (!$wai && $this->youxi->inTransaction()) {
                $this->cheHuiWu();
            }

            return false;
        }
    }

    public function legacyQty(mixed $pid, mixed $item, mixed $loc = 'bag'): int|string
    {
        $pid = (int) $pid;
        $item = (int) $item;
        $wei = strtolower(preg_replace('/[^a-z_]/', '', (string) $loc) ?? '');
        if ($wei === '') {
            $wei = 'bag';
        }
        if ($pid <= 0 || $item <= 0) {
            return 0;
        }

        return $this->shuLiang($pid, $item, $wei);
    }

    public function legacyConsume(mixed $pid, mixed $item, mixed $n, mixed $reason = '', mixed $op = ''): bool
    {
        $pid = (int) $pid;
        $item = (int) $item;
        $liang = $this->shu((string) $n);
        $yuan = (string) $reason;
        $cao = (string) $op;
        if ($cao !== '') {
            $yuan .= ':' . $cao;
        }
        if ($pid <= 0 || $item <= 0 || $this->bi($liang, '1') < 0) {
            return false;
        }
        $wai = $this->youxi->inTransaction();
        if (!$wai) {
            $this->kaiShiWu();
        }
        try {
            $cheng = $this->kouWuPin($pid, $item, $liang, $yuan);
            if (!$cheng) {
                if (!$wai && $this->youxi->inTransaction()) {
                    $this->cheHuiWu();
                }

                return false;
            }
            if (!$wai) {
                $this->tiJiaoWu();
            }

            return true;
        } catch (\Throwable) {
            if (!$wai && $this->youxi->inTransaction()) {
                $this->cheHuiWu();
            }

            return false;
        }
    }

    /** @return array{bag:string,warehouse:string} */
    public function legacyBalances(mixed $pid): array
    {
        $pid = (int) $pid;
        if (!IdService::isValidPlayerId($pid)) {
            return ['bag' => '0', 'warehouse' => '0'];
        }
        $hang = $this->yinHang($pid, false);

        return $hang ?? ['bag' => '0', 'warehouse' => '0'];
    }

    public function legacyBalance(mixed $pid, mixed $wallet = 'bag'): string
    {
        $b = $this->legacyBalances($pid);

        return $this->shiCang($wallet) ? $b['warehouse'] : $b['bag'];
    }

    public function legacySetBalance(mixed $pid, mixed $value, mixed $wallet = 'bag'): string|false
    {
        $pid = (int) $pid;
        if (!IdService::isValidPlayerId($pid)) {
            return false;
        }
        $wen = trim((string) $value);
        if ($wen === '' || !preg_match('/^\d+$/', $wen)) {
            return false;
        }

        return $this->yinGai($pid, $this->shiCang($wallet) ? 'ckyl' : 'bbyl', false, '0', $this->shu($wen));
    }

    public function legacyAdjust(mixed $pid, mixed $delta, mixed $wallet = 'bag'): string|false
    {
        $pid = (int) $pid;
        if (!IdService::isValidPlayerId($pid)) {
            return false;
        }
        $cang = $this->shiCang($wallet);
        $wen = trim((string) $delta);
        $fu = isset($wen[0]) && $wen[0] === '-';
        $n = $this->shu($fu ? substr($wen, 1) : $wen);
        if ($n === '0') {
            return $this->legacyBalance($pid, $cang ? 'warehouse' : 'bag');
        }
        if (!$cang) {
            return $this->yinBao($pid, $fu ? ('-' . $n) : $n);
        }

        return $this->yinGai($pid, 'ckyl', $fu, $n, null);
    }

    /** 旧的 debitWithin 会把数据库连接放在第一个参数。这里只扣背包银两，成功返回 true。 */
    public function legacyDebit(mixed $pid, mixed $amount): bool
    {
        $pid = (int) $pid;
        $n = $this->shu((string) $amount);
        if (!IdService::isValidPlayerId($pid) || $this->bi($n, '1') < 0) {
            return false;
        }

        return $this->yinBao($pid, '-' . $n) !== false;
    }

    /** @return array{bag:string,warehouse:string}|false */
    public function legacyTransfer(mixed $pid, mixed $from, mixed $to, mixed $amount, mixed $targetLimit = null): array|false
    {
        $pid = (int) $pid;
        if (!IdService::isValidPlayerId($pid)) {
            return false;
        }
        $congCang = $this->shiCang($from);
        $daoCang = $this->shiCang($to);
        if ($congCang === $daoCang) {
            return false;
        }
        $n = $this->shu((string) $amount);
        if ($this->bi($n, '1') < 0) {
            return false;
        }
        $wai = $this->youxi->inTransaction();
        if (!$wai) {
            $this->kaiShiWu();
        }
        try {
            $hang = $this->yinHang($pid, true);
            if ($hang === null) {
                if (!$wai && $this->youxi->inTransaction()) {
                    $this->cheHuiWu();
                }

                return false;
            }
            $cong = $congCang ? $hang['warehouse'] : $hang['bag'];
            $dao = $daoCang ? $hang['warehouse'] : $hang['bag'];
            if (!self::gou($cong, $n)) {
                if (!$wai && $this->youxi->inTransaction()) {
                    $this->cheHuiWu();
                }

                return false;
            }
            $xinCong = $this->jian($cong, $n);
            $xinDao = $this->jia($dao, $n);
            if ($targetLimit !== null && $this->bi($xinDao, $this->shu((string) $targetLimit)) > 0) {
                if (!$wai && $this->youxi->inTransaction()) {
                    $this->cheHuiWu();
                }

                return false;
            }
            $dai = $congCang ? $xinDao : $xinCong;
            $ku = $congCang ? $xinCong : $xinDao;
            $this->youxi->prepare('UPDATE all_yl SET bbyl = ?, ckyl = ? WHERE wjid = ?')->execute([$dai, $ku, $pid]);
            $this->youxi->prepare('UPDATE player_char SET silver_bag = ?, silver_wh = ? WHERE player_id = ?')->execute([$dai, $ku, $pid]);
            if (!$wai) {
                $this->tiJiaoWu();
            }

            return ['bag' => $dai, 'warehouse' => $ku];
        } catch (\Throwable) {
            if (!$wai && $this->youxi->inTransaction()) {
                $this->cheHuiWu();
            }

            return false;
        }
    }

    private function shiCang(mixed $wallet): bool
    {
        $wen = (string) $wallet;

        return $wen === 'warehouse' || $wen === 'ckyl';
    }

    private function yinBao(int $pid, string $bian): string|false
    {
        $wai = $this->youxi->inTransaction();
        if (!$wai) {
            $this->kaiShiWu();
        }
        try {
            if (!$this->faYinLiang($pid, $bian)) {
                if (!$wai && $this->youxi->inTransaction()) {
                    $this->cheHuiWu();
                }

                return false;
            }
            $yue = $this->legacyBalance($pid, 'bag');
            if (!$wai) {
                $this->tiJiaoWu();
            }

            return $yue;
        } catch (\Throwable) {
            if (!$wai && $this->youxi->inTransaction()) {
                $this->cheHuiWu();
            }

            return false;
        }
    }

    private function yinGai(int $pid, string $field, bool $fu, string $n, ?string $sheDing): string|false
    {
        if ($field !== 'bbyl' && $field !== 'ckyl') {
            return false;
        }
        $wai = $this->youxi->inTransaction();
        if (!$wai) {
            $this->kaiShiWu();
        }
        try {
            $hang = $this->yinHang($pid, true);
            if ($hang === null) {
                if (!$wai && $this->youxi->inTransaction()) {
                    $this->cheHuiWu();
                }

                return false;
            }
            $old = $field === 'bbyl' ? $hang['bag'] : $hang['warehouse'];
            if ($sheDing !== null) {
                $xin = $this->shu($sheDing);
            } elseif ($fu) {
                if (!self::gou($old, $n)) {
                    if (!$wai && $this->youxi->inTransaction()) {
                        $this->cheHuiWu();
                    }

                    return false;
                }
                $xin = $this->jian($old, $n);
            } else {
                $xin = $this->jia($old, $n);
            }
            $this->youxi->prepare('UPDATE all_yl SET ' . $field . ' = ? WHERE wjid = ?')->execute([$xin, $pid]);
            $jing = $field === 'bbyl' ? 'silver_bag' : 'silver_wh';
            $this->youxi->prepare('UPDATE player_char SET ' . $jing . ' = ? WHERE player_id = ?')->execute([$xin, $pid]);
            if (!$wai) {
                $this->tiJiaoWu();
            }

            return $xin;
        } catch (\Throwable) {
            if (!$wai && $this->youxi->inTransaction()) {
                $this->cheHuiWu();
            }

            return false;
        }
    }

    /** @return array{bag:string,warehouse:string}|null */
    private function yinHang(int $pid, bool $suo): ?array
    {
        $shu = $this->youxi->prepare('SELECT COUNT(*) FROM all_yl WHERE wjid = ?');
        $shu->execute([$pid]);
        if ((int) $shu->fetchColumn() !== 1) {
            return null;
        }
        $sql = 'SELECT bbyl, ckyl FROM all_yl WHERE wjid = ? LIMIT 1' . ($suo ? ' FOR UPDATE' : '');
        $cha = $this->youxi->prepare($sql);
        $cha->execute([$pid]);
        $hang = $cha->fetch();
        if (!is_array($hang)) {
            return null;
        }

        return [
            'bag' => $this->shu((string) $hang['bbyl']),
            'warehouse' => $this->shu((string) $hang['ckyl']),
        ];
    }

    private function shuLiang(int $pid, int $item, string $wei): int|string
    {
        $cha = $this->youxi->prepare('SELECT CAST(COALESCE(SUM(qty),0) AS CHAR) FROM player_item WHERE player_id = ? AND location = ? AND item_id = ?');
        $cha->execute([$pid, $wei, $item]);
        $q = $cha->fetchColumn();

        return $this->jiuLiang($q === false ? '0' : (string) $q);
    }

    private function jiuLiang(string $v): int|string
    {
        $s = $this->shu($v);
        if (strlen($s) < 19) {
            return (int) $s;
        }
        $n = (int) $s;

        return (string) $n === $s ? $n : $s;
    }

    private function faKu(int $pid, int $item, string $n, string $reason, string $wei): bool
    {
        $cha = $this->youxi->prepare('SELECT stackable, max_stack, bind_type, base_holes, enabled FROM item_def WHERE id = ?');
        $cha->execute([$item]);
        $def = $cha->fetch();
        if (!is_array($def) || (int) $def['enabled'] !== 1) {
            return false;
        }
        $bang = ((int) $def['bind_type'] & 1) ? 1 : 0;
        $kong = (int) $def['base_holes'];
        if ((int) $def['stackable'] === 1) {
            $du = $this->youxi->prepare('SELECT id, qty FROM player_item WHERE player_id = ? AND location = ? AND item_id = ? ORDER BY id LIMIT 1 FOR UPDATE');
            $du->execute([$pid, $wei, $item]);
            $you = $du->fetch();
            $yiYou = is_array($you) ? $this->shu((string) $you['qty']) : '0';
            if (self::huiYichu($yiYou, $n, (string) $def['max_stack'])) {
                return false;
            }
            $xin = $this->jia($yiYou, $n);
            if (is_array($you)) {
                $this->youxi->prepare('UPDATE player_item SET qty = ? WHERE id = ?')->execute([$xin, (int) $you['id']]);
                $rowId = (int) $you['id'];
            } else {
                $this->youxi->prepare('INSERT INTO player_item (player_id, item_id, location, qty, holes, max_holes, bound) VALUES (?, ?, ?, ?, ?, ?, ?)')->execute([$pid, $item, $wei, $xin, $kong, $kong, $bang]);
                $rowId = (int) $this->youxi->lastInsertId();
            }
            $this->jiLu($pid, $item, $rowId, $wei, $n, $xin, $reason);

            return true;
        }
        if (!$this->jinZheng($n)) {
            return false;
        }
        $ci = (int) $n;
        for ($i = 0; $i < $ci; $i++) {
            $this->youxi->prepare("INSERT INTO player_item (player_id, item_id, location, qty, holes, max_holes, bound) VALUES (?, ?, ?, '1', ?, ?, ?)")->execute([$pid, $item, $wei, $kong, $kong, $bang]);
            $this->jiLu($pid, $item, (int) $this->youxi->lastInsertId(), $wei, '1', '1', $reason);
        }

        return true;
    }
}

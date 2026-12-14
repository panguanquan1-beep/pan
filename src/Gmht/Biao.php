<?php

declare(strict_types=1);

namespace Hxxy\Gmht;

use PDO;
use PDOException;

/**
 * 按库里真实的列来改一张配置表。一次只动提交的那一行。
 */
final class Biao
{
    /**
     * @param array<string, string> $yun 表名 => 中文
     */
    public static function xian(string $ye, array $yun, string $shuo): void
    {
        $ku = Ku::youxi();
        $you = [];
        foreach ($yun as $biao => $ming) {
            if (Ku::youBiao($ku, $biao)) {
                $you[$biao] = $ming;
            }
        }
        echo '<div class="card"><p>' . Mian::h($shuo) . '</p>';
        if ($you === []) {
            echo '<p class="bad">这些表在当前库里还没有。请先导入游戏库，不要在空库里新建玩法表。</p></div>';

            return;
        }
        $dang = isset($_GET['biao']) ? (string) $_GET['biao'] : (string) array_key_first($you);
        if (!isset($you[$dang])) {
            $dang = (string) array_key_first($you);
        }
        echo '<p>';
        foreach ($you as $biao => $ming) {
            $cu = $biao === $dang ? 'btn' : 'btn ghost';
            echo '<a class="' . $cu . '" href="index.php?ye=' . Mian::h($ye) . '&biao=' . Mian::h($biao) . '">' . Mian::h($ming) . '</a> ';
        }
        echo '</p></div>';
        self::yiBiao($ku, $ye, $dang, $you);
    }

    /**
     * @param array<string, string> $yun
     */
    private static function yiBiao(PDO $ku, string $ye, string $biao, array $yun): void
    {
        $lie = Ku::lie($ku, $biao);
        $zhu = Ku::zhuJian($ku, $biao);
        if ($lie === [] || $zhu === []) {
            echo '<div class="card"><p class="bad">这张表没有主键，后台不直接改，以免误伤整表。</p></div>';

            return;
        }
        $cuo = '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && (string) ($_POST['biao'] ?? '') === $biao) {
            if (!Men::yan() || !isset($yun[$biao])) {
                $cuo = '页面已过期，请再提交一次。';
            } else {
                $dong = (string) ($_POST['dong'] ?? '');
                $cuo = $dong === 'shan' ? self::shan($ku, $biao, $zhu) : self::cun($ku, $biao, $lie, $zhu);
                if ($cuo === '') {
                    $eWai = 'biao=' . rawurlencode($biao);
                    if ($dong !== 'shan' && isset($_POST['yuan']) && is_array($_POST['yuan'])) {
                        $eWai .= self::jianUrl($_POST['yuan']);
                    }
                    Mian::tiao($ye, $eWai);
                }
            }
        }
        $q = trim((string) ($_GET['q'] ?? ''));
        $p = max(1, (int) ($_GET['p'] ?? 1));
        $mei = 20;
        [$zong, $hang] = self::sou($ku, $biao, $lie, $q, $p, $mei);
        echo '<div class="card">';
        if ($cuo !== '') {
            echo '<p class="bad">' . Mian::h($cuo) . '</p>';
        }
        echo '<form method="get" action="index.php"><input type="hidden" name="ye" value="' . Mian::h($ye) . '">';
        echo '<input type="hidden" name="biao" value="' . Mian::h($biao) . '">';
        echo '<label>搜索名称或编号</label><input type="text" name="q" value="' . Mian::h($q) . '">';
        echo '<button type="submit">搜索</button></form>';
        $mingLie = [];
        foreach ($lie as $col) {
            $mingLie[] = (string) $col['Field'];
            if (count($mingLie) >= 8) {
                break;
            }
        }
        $eWai = '&biao=' . rawurlencode($biao) . ($q !== '' ? '&q=' . rawurlencode($q) : '');
        Mian::biao($hang, $mingLie, static function (array $row) use ($ye, $biao, $zhu): string {
            $url = 'index.php?ye=' . rawurlencode($ye) . '&biao=' . rawurlencode($biao) . self::jianUrl($row, $zhu);

            return '<a href="' . Mian::h($url) . '">编辑</a>';
        });
        Mian::fen($ye, $p, $zong, $mei, $eWai);
        echo '</div>';
        $bian = self::duBian($ku, $biao, $zhu);
        self::biaoDan($ye, $biao, $lie, $zhu, $bian);
    }

    /**
     * @param list<array<string, mixed>> $lie
     * @return array{0:int,1:list<array<string,mixed>>}
     */
    private static function sou(PDO $ku, string $biao, array $lie, string $q, int $p, int $mei): array
    {
        $where = '';
        $can = [];
        if ($q !== '') {
            $tiao = [];
            foreach ($lie as $col) {
                $ming = (string) $col['Field'];
                $lei = strtolower((string) ($col['Type'] ?? ''));
                if (str_contains($lei, 'char') || str_contains($lei, 'text')) {
                    $tiao[] = Ku::yin($ming) . ' LIKE ? ESCAPE \'\\\\\'';
                    $can[] = Ku::like($q);
                }
            }
            if (preg_match('/^-?\d+$/', $q) === 1) {
                foreach ($lie as $col) {
                    $ming = (string) $col['Field'];
                    $lei = strtolower((string) ($col['Type'] ?? ''));
                    if (str_contains($lei, 'int')) {
                        $tiao[] = Ku::yin($ming) . ' = ?';
                        $can[] = $q;
                        break;
                    }
                }
            }
            if ($tiao !== []) {
                $where = ' WHERE ' . implode(' OR ', $tiao);
            }
        }
        $zong = Ku::shu($ku, 'SELECT COUNT(*) FROM ' . Ku::yin($biao) . $where, $can);
        $pian = ($p - 1) * $mei;
        $hang = Ku::hang(
            $ku,
            'SELECT * FROM ' . Ku::yin($biao) . $where . ' LIMIT ' . (int) $mei . ' OFFSET ' . (int) $pian,
            $can
        );

        return [$zong, $hang];
    }

    /**
     * @param list<string> $zhu
     * @return array<string, mixed>|null
     */
    private static function duBian(PDO $ku, string $biao, array $zhu): ?array
    {
        if (!isset($_GET['bian'])) {
            return null;
        }
        $where = [];
        $can = [];
        foreach ($zhu as $ming) {
            if (!isset($_GET['k'][$ming])) {
                return null;
            }
            $where[] = Ku::yin($ming) . ' = ?';
            $can[] = (string) $_GET['k'][$ming];
        }
        if ($where === []) {
            return null;
        }

        return Ku::yi($ku, 'SELECT * FROM ' . Ku::yin($biao) . ' WHERE ' . implode(' AND ', $where) . ' LIMIT 1', $can);
    }

    /**
     * @param list<array<string, mixed>> $lie
     * @param list<string> $zhu
     * @param array<string, mixed>|null $bian
     */
    private static function biaoDan(string $ye, string $biao, array $lie, array $zhu, ?array $bian): void
    {
        $xin = $bian === null;
        echo '<div class="card"><h3>' . ($xin ? '新增' : '编辑') . '</h3>';
        echo '<form method="post" action="index.php?ye=' . Mian::h($ye) . '&biao=' . Mian::h($biao) . '">';
        echo Mian::lp();
        echo '<input type="hidden" name="biao" value="' . Mian::h($biao) . '">';
        echo '<input type="hidden" name="dong" value="cun">';
        echo '<div class="grid two">';
        foreach ($lie as $col) {
            $ming = (string) $col['Field'];
            $zi = $bian[$ming] ?? '';
            $ziDong = str_contains(strtolower((string) ($col['Extra'] ?? '')), 'auto_increment');
            if (!$xin && in_array($ming, $zhu, true)) {
                echo '<input type="hidden" name="yuan[' . Mian::h($ming) . ']" value="' . Mian::h($zi) . '">';
            }
            echo '<div><label>' . Mian::h(Mu::zi($ming)) . '（' . Mian::h($ming) . '）</label>';
            if ($biao === 'quest_def' && $ming === 'kind') {
                echo '<select name="zd[' . Mian::h($ming) . ']">';
                $xuan = (string) $zi;
                $xuanXiang = Mu::RW_LX;
                if ($xuan !== '' && !in_array($xuan, $xuanXiang, true)) {
                    array_unshift($xuanXiang, $xuan);
                }
                echo '<option value="">（空）</option>';
                foreach ($xuanXiang as $xiang) {
                    $sel = $xuan === $xiang ? ' selected' : '';
                    echo '<option value="' . Mian::h($xiang) . '"' . $sel . '>' . Mian::h($xiang) . '</option>';
                }
                echo '</select>';
            } else {
                $lei = strtolower((string) ($col['Type'] ?? ''));
                $chang = str_contains($lei, 'text') || (int) ($col['Char'] ?? 0) > 80;
                if ($chang) {
                    echo '<textarea name="zd[' . Mian::h($ming) . ']">' . Mian::h($zi) . '</textarea>';
                } else {
                    $ti = $ziDong && $xin ? '留空则自动编号' : '';
                    echo '<input type="text" name="zd[' . Mian::h($ming) . ']" value="' . Mian::h($zi) . '" placeholder="' . Mian::h($ti) . '">';
                }
            }
            echo '</div>';
        }
        echo '</div><button type="submit">' . ($xin ? '添加' : '保存') . '</button></form>';
        if (!$xin) {
            echo '<form method="post" action="index.php?ye=' . Mian::h($ye) . '&biao=' . Mian::h($biao) . '" onsubmit="return this.queren.value===\'确认\'">';
            echo Mian::lp();
            echo '<input type="hidden" name="biao" value="' . Mian::h($biao) . '">';
            echo '<input type="hidden" name="dong" value="shan">';
            foreach ($zhu as $ming) {
                echo '<input type="hidden" name="yuan[' . Mian::h($ming) . ']" value="' . Mian::h($bian[$ming] ?? '') . '">';
            }
            echo '<label>删除这一行。输入“确认”后再点删除，不会连带动其他玩家的数据。</label>';
            echo '<input type="text" name="queren" placeholder="确认">';
            echo '<button class="danger" type="submit">删除</button></form>';
        }
        echo '</div>';
    }

    /**
     * @param list<array<string, mixed>> $lie
     * @param list<string> $zhu
     */
    private static function cun(PDO $ku, string $biao, array $lie, array $zhu): string
    {
        $zd = $_POST['zd'] ?? null;
        if (!is_array($zd)) {
            return '没有提交内容。';
        }
        $yuan = isset($_POST['yuan']) && is_array($_POST['yuan']) ? $_POST['yuan'] : [];
        $gai = $yuan !== [];
        $mingLie = [];
        $zhi = [];
        $wen = [];
        foreach ($lie as $col) {
            $ming = (string) $col['Field'];
            if (!array_key_exists($ming, $zd)) {
                continue;
            }
            $ziDong = str_contains(strtolower((string) ($col['Extra'] ?? '')), 'auto_increment');
            $yuanWen = trim((string) $zd[$ming]);
            if ($ziDong && $yuanWen === '' && !$gai) {
                continue;
            }
            if ($gai && in_array($ming, $zhu, true)) {
                continue;
            }
            $zhuan = self::zhuan($col, $yuanWen);
            if ($zhuan === false) {
                return Mu::zi($ming) . '填得不对。';
            }
            $mingLie[] = $ming;
            $zhi[] = $zhuan;
            $wen[] = '?';
        }
        if ($mingLie === []) {
            return '没有可保存的字段。';
        }
        try {
            if ($gai) {
                $set = [];
                foreach ($mingLie as $ming) {
                    $set[] = Ku::yin($ming) . ' = ?';
                }
                $where = [];
                foreach ($zhu as $ming) {
                    if (!isset($yuan[$ming]) || (string) $yuan[$ming] === '') {
                        return '缺少原来的编号，没有保存。';
                    }
                    $where[] = Ku::yin($ming) . ' = ?';
                    $zhi[] = (string) $yuan[$ming];
                }
                Ku::zhi(
                    $ku,
                    'UPDATE ' . Ku::yin($biao) . ' SET ' . implode(', ', $set) . ' WHERE ' . implode(' AND ', $where) . ' LIMIT 1',
                    $zhi
                );
                Men::ji('gai', $biao, self::miao($zhu, $yuan));
                Mian::jiHao('已保存。');
            } else {
                $lieMing = [];
                foreach ($mingLie as $ming) {
                    $lieMing[] = Ku::yin($ming);
                }
                Ku::zhi(
                    $ku,
                    'INSERT INTO ' . Ku::yin($biao) . ' (' . implode(',', $lieMing) . ') VALUES (' . implode(',', $wen) . ')',
                    $zhi
                );
                Men::ji('zeng', $biao, '新增一行');
                Mian::jiHao('已添加。');
            }
        } catch (PDOException $e) {
            error_log('gmht cun: ' . $e->getMessage());

            return '没有写进去。编号可能重复，或必填项空着。';
        }

        return '';
    }

    /**
     * @param list<string> $zhu
     */
    private static function shan(PDO $ku, string $biao, array $zhu): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '删除需要在框里输入“确认”。这一行还在。';
        }
        $yuan = isset($_POST['yuan']) && is_array($_POST['yuan']) ? $_POST['yuan'] : [];
        $lan = self::lanShan($ku, $biao, $yuan);
        if ($lan !== '') {
            return $lan;
        }
        $where = [];
        $zhi = [];
        foreach ($zhu as $ming) {
            if (!isset($yuan[$ming]) || (string) $yuan[$ming] === '') {
                return '缺少编号，没有删除。';
            }
            $where[] = Ku::yin($ming) . ' = ?';
            $zhi[] = (string) $yuan[$ming];
        }
        try {
            Ku::zhi($ku, 'DELETE FROM ' . Ku::yin($biao) . ' WHERE ' . implode(' AND ', $where) . ' LIMIT 1', $zhi);
        } catch (PDOException $e) {
            error_log('gmht shan: ' . $e->getMessage());

            return '删不掉。可能还有别的表用着这一行。';
        }
        Men::ji('shan', $biao, self::miao($zhu, $yuan));
        Mian::jiHao('已删除这一行。');

        return '';
    }

    /**
     * @param array<string, mixed> $yuan
     */
    private static function lanShan(PDO $ku, string $biao, array $yuan): string
    {
        $id = (int) ($yuan['id'] ?? 0);
        if ($biao === 'item_def' && $id > 0 && Ku::youBiao($ku, 'player_item')) {
            $n = Ku::shu($ku, 'SELECT COUNT(*) FROM player_item WHERE item_id = ?', [$id]);
            if ($n > 0) {
                return '已经有玩家持有这个物品，不能删除定义。可以先停用。';
            }
        }
        if ($biao === 'quest_def' && $id > 0 && Ku::youBiao($ku, 'player_quest')) {
            $n = Ku::shu($ku, 'SELECT COUNT(*) FROM player_quest WHERE quest_id = ?', [$id]);
            if ($n > 0) {
                return '已经有玩家接到这个任务，不能删除。可以改说明或等级要求。';
            }
        }
        if ($biao === 'monster_def' && $id > 0 && Ku::youBiao($ku, 'monster_drop')) {
            $n = Ku::shu($ku, 'SELECT COUNT(*) FROM monster_drop WHERE npc_id = ?', [$id]);
            if ($n > 0) {
                return '这个怪物还有掉落，请先在掉落页删掉，再删怪物。';
            }
        }
        if ($biao === 'npc_def' && $id > 0 && Ku::youBiao($ku, 'map_npc')) {
            $n = Ku::shu($ku, 'SELECT COUNT(*) FROM map_npc WHERE npc_id = ?', [$id]);
            if ($n > 0) {
                return '这个 NPC 还站在地图上，请先去掉所在位置。';
            }
        }
        if ($biao === 'xy_house_def' && $id > 0 && Ku::youBiao($ku, 'xy_player_house')) {
            $n = Ku::shu($ku, 'SELECT COUNT(*) FROM xy_player_house WHERE house_id = ?', [$id]);
            if ($n > 0) {
                return '已有玩家持有该住宅，不能删除。请停用，不会动玩家的房子。';
            }
        }
        if ($biao === 'xy_furniture_def' && $id > 0) {
            $n = 0;
            if (Ku::youBiao($ku, 'xy_player_furniture')) {
                $n += Ku::shu($ku, 'SELECT COUNT(*) FROM xy_player_furniture WHERE furniture_id = ?', [$id]);
            }
            if (Ku::youBiao($ku, 'xy_house_furniture')) {
                $n += Ku::shu($ku, 'SELECT COUNT(*) FROM xy_house_furniture WHERE furniture_id = ?', [$id]);
            }
            if ($n > 0) {
                return '已有玩家持有或摆放该家具，不能删除。请停用。';
            }
        }

        return '';
    }

    /**
     * @param array<string, mixed> $col
     */
    private static function zhuan(array $col, string $wen): mixed
    {
        if (strlen($wen) > 100000) {
            return false;
        }
        $keKong = strtoupper((string) ($col['Null'] ?? '')) === 'YES';
        if ($wen === '') {
            if ($keKong) {
                return null;
            }
            $leiKong = strtolower((string) ($col['Type'] ?? ''));
            if (str_contains($leiKong, 'int') || str_contains($leiKong, 'decimal') || str_contains($leiKong, 'float') || str_contains($leiKong, 'double')) {
                return '0';
            }

            return '';
        }
        $lei = strtolower((string) ($col['Type'] ?? ''));
        if (str_contains($lei, 'int') || str_contains($lei, 'decimal') || str_contains($lei, 'float') || str_contains($lei, 'double')) {
            $wen = str_replace([',', '，', ' '], '', $wen);
            if (preg_match('/^-?\d+(\.\d+)?$/', $wen) !== 1) {
                return false;
            }
        }

        return $wen;
    }

    /**
     * @param array<string, mixed> $row
     * @param list<string>|null $zhu
     */
    private static function jianUrl(array $row, ?array $zhu = null): string
    {
        $url = '&bian=1';
        $yong = $zhu ?? array_keys($row);
        foreach ($yong as $ming) {
            if (!is_string($ming) || !Ku::mingHeFa($ming)) {
                continue;
            }
            if (!array_key_exists($ming, $row)) {
                continue;
            }
            $url .= '&k[' . rawurlencode($ming) . ']=' . rawurlencode((string) $row[$ming]);
        }

        return $url;
    }

    /**
     * @param list<string> $zhu
     * @param array<mixed> $yuan
     */
    private static function miao(array $zhu, array $yuan): string
    {
        $duan = [];
        foreach ($zhu as $ming) {
            $duan[] = $ming . '=' . (string) ($yuan[$ming] ?? '');
        }

        return implode(',', $duan);
    }
}

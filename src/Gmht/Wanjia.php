<?php

declare(strict_types=1);

namespace Hxxy\Gmht;

use Hxxy\Player\BagService;
use Hxxy\Player\IdService;
use PDO;
use PDOException;
use Throwable;

/**
 * 玩家名单、详情、发放、处罚。只改提交的那一个角色。
 */
final class Wanjia
{
    /** @var list<string> */
    private const JIA = ['hp', 'mp', 'atk', 'def', 'matk', 'ind_atk', 'ind_def', 'atk_ice', 'atk_fire', 'atk_thunder', 'def_ice', 'def_fire', 'def_thunder'];

    public static function xian(): void
    {
        $ku = Ku::youxi();
        if (!Ku::youBiao($ku, 'all_zt')) {
            echo '<div class="card"><p class="bad">游戏库里没有角色表 all_zt。请先导入正在使用的游戏库。</p></div>';

            return;
        }
        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        if ($id > 0) {
            self::xiang($ku, $id);

            return;
        }
        self::lieBiao($ku);
    }

    private static function lieBiao(PDO $ku): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $p = max(1, (int) ($_GET['p'] ?? 1));
        $mei = 30;
        $where = '';
        $can = [];
        if ($q !== '') {
            $tiao = ['username LIKE ? ESCAPE \'\\\\\''];
            $can[] = Ku::like($q);
            if (preg_match('/^\d+$/', $q) === 1) {
                $tiao[] = 'wjid = ?';
                $can[] = (int) $q;
                $lie = self::lieMing($ku, 'all_zt');
                if (isset($lie['lh'])) {
                    $tiao[] = 'lh = ?';
                    $can[] = (int) $q;
                }
            }
            $where = ' WHERE ' . implode(' OR ', $tiao);
        }
        $zong = Ku::shu($ku, 'SELECT COUNT(*) FROM all_zt' . $where, $can);
        $pian = ($p - 1) * $mei;
        $hang = Ku::hang(
            $ku,
            'SELECT wjid, username, dj, sex FROM all_zt' . $where . ' ORDER BY wjid DESC LIMIT ' . $mei . ' OFFSET ' . $pian,
            $can
        );
        echo '<div class="card"><p>这里列出角色。留空搜索就是全部，一页 30 人。点进去可以看背包、装备、任务、宠物和货币，并发放物品。</p>';
        echo '<form method="get" action="index.php"><input type="hidden" name="ye" value="wj">';
        echo '<label>角色名或角色号</label><input type="text" name="q" value="' . Mian::h($q) . '">';
        echo '<button type="submit">搜索</button></form>';
        echo '<p class="muted">共 ' . $zong . ' 人</p>';
        Mian::biao($hang, ['wjid', 'username', 'dj', 'sex'], static function (array $row): string {
            return '<a href="index.php?ye=wj&id=' . (int) $row['wjid'] . '">查看</a>';
        });
        $eWai = $q !== '' ? '&q=' . rawurlencode($q) : '';
        Mian::fen('wj', $p, $zong, $mei, $eWai);
        echo '</div>';
    }

    private static function xiang(PDO $ku, int $id): void
    {
        $shei = Ku::yi($ku, 'SELECT * FROM all_zt WHERE wjid = ? LIMIT 1', [$id]);
        if ($shei === null) {
            echo '<div class="card"><p class="bad">没有这个角色。</p><p><a href="index.php?ye=wj">返回名单</a></p></div>';

            return;
        }
        $cuo = '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && (int) ($_POST['id'] ?? 0) === $id) {
            if (!Men::yan()) {
                $cuo = '页面已过期，请再提交一次。';
            } else {
                $cuo = self::dong($ku, $id, $shei);
                if ($cuo === '') {
                    Mian::tiao('wj', 'id=' . $id);
                }
                $shei = Ku::yi($ku, 'SELECT * FROM all_zt WHERE wjid = ? LIMIT 1', [$id]) ?? $shei;
            }
        }
        $ming = (string) ($shei['username'] ?? '');
        echo '<div class="card"><p><a href="index.php?ye=wj">返回名单</a></p>';
        if ($cuo !== '') {
            echo '<p class="bad">' . Mian::h($cuo) . '</p>';
        }
        echo '<h3>' . Mian::h($ming) . '（' . $id . '）</h3>';
        self::huoBi($id);
        echo '<h4>角色表</h4>';
        self::dui($shei);
        if (Ku::youBiao($ku, 'player_char')) {
            $jue = Ku::yi($ku, 'SELECT * FROM player_char WHERE player_id = ? LIMIT 1', [$id]);
            echo '<h4>角色明细</h4>';
            if ($jue === null) {
                echo '<p class="muted">角色明细表里还没有这一行。进过游戏后会自己补上。</p>';
            } else {
                self::dui($jue);
            }
        }
        self::gaiDeng($shei, $ku, $id);
        self::faFang($id);
        self::chuFa($ku, $id);
        echo '</div>';
        self::beiBao($ku, $id);
        self::renWu($ku, $id);
        self::chong($ku, $id);
        self::jiNeng($ku, $id);
        self::jiaCheng($ku, $id);
        self::qiTa($ku, $id);
    }

    /**
     * @param array<string, mixed> $shei
     */
    private static function dong(PDO $ku, int $id, array $shei): string
    {
        $dong = (string) ($_POST['dong'] ?? '');
        try {
            return match ($dong) {
                'fa' => self::fa($ku, $id, $shei),
                'dj' => self::gaiDj($ku, $id),
                'mp' => self::gaiMp($ku, $id),
                'ming' => self::gaiMing($ku, $id),
                'jc' => self::chu($ku, $id, $shei),
                'ti' => self::ti($id, $shei),
                'song' => self::song($id, $shei),
                'jia' => self::gaiJia($ku, $id),
                'shanwp' => self::shanWu($ku, $id),
                'jiajn' => self::jiaJn($ku, $id),
                'shanjn' => self::shanJn($ku, $id),
                'rwzt' => self::gaiRw($ku, $id),
                'cw' => self::gaiCw($ku, $id),
                default => '不认识这个操作。',
            };
        } catch (Throwable $e) {
            error_log('gmht wj: ' . $e->getMessage());

            return '这次没有写成。数据没有按失败的半截留下。';
        }
    }

    private static function huoBi(int $id): void
    {
        echo '<p>';
        try {
            $yu = BagService::kai()->legacyBalances($id);
            echo '背包银两 ' . Mian::h($yu['bag'] ?? '0') . '，仓库银两 ' . Mian::h($yu['warehouse'] ?? '0') . '。';
        } catch (Throwable) {
            echo '银两暂时读不出。';
        }
        try {
            if (class_exists('RuyiDb', true)) {
                echo ' 西游币 ' . (int) \RuyiDb::getXiyouCoin($id) . '，如意积分 ' . (int) \RuyiDb::getPoints($id) . '。';
            }
        } catch (Throwable) {
            echo ' 西游币暂时读不出。';
        }
        echo '</p>';
        $zuo = self::zuoBiao($id);
        if ($zuo !== '') {
            echo '<p>当前位置：' . Mian::h($zuo) . '</p>';
        }
    }

    private static function zuoBiao(int $id): string
    {
        if (!class_exists('iniFile', true)) {
            return '';
        }
        foreach (['ache/' . $id . '/user.ini', 'fqxy/ache/' . $id . '/user.ini'] as $lu) {
            if (!class_exists('DbIniStore', false) || !\DbIniStore::fileExists($lu)) {
                continue;
            }
            $ini = new \iniFile($lu);
            $x = (int) $ini->getItem('地图坐标', 'x');
            $y = (int) $ini->getItem('地图坐标', 'y');

            return '地图区 ' . $x . '，格子 ' . $y;
        }

        return '';
    }

    /**
     * @param array<string, mixed> $hang
     */
    private static function dui(array $hang): void
    {
        echo '<table><tbody>';
        foreach ($hang as $k => $v) {
            if (!is_string($k)) {
                continue;
            }
            $wen = (string) $v;
            if (function_exists('mb_strlen') && mb_strlen($wen, 'UTF-8') > 200) {
                $wen = mb_substr($wen, 0, 200, 'UTF-8') . '…';
            }
            echo '<tr><th>' . Mian::h(Mu::zi($k)) . '</th><td>' . Mian::h($wen) . '</td></tr>';
        }
        echo '</tbody></table>';
    }

    /**
     * @param array<string, mixed> $shei
     */
    private static function gaiDeng(array $shei, PDO $ku, int $id): void
    {
        $jue = Ku::youBiao($ku, 'player_char')
            ? Ku::yi($ku, 'SELECT * FROM player_char WHERE player_id = ? LIMIT 1', [$id])
            : null;
        $dj = (int) ($jue['level'] ?? $shei['dj'] ?? 1);
        $jy = (string) ($jue['exp'] ?? '0');
        $mp = (int) ($jue['menpai'] ?? 0);
        echo '<h4>改等级、经验和门派</h4>';
        echo '<form method="post">';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="dj">';
        echo '<div class="grid two"><div><label>等级</label><input name="dj" value="' . $dj . '"></div>';
        echo '<div><label>经验（直接写成这个数，不按升级公式重算）</label><input name="jy" value="' . Mian::h($jy) . '"></div></div>';
        echo '<label>输入“确认”后保存</label><input name="queren" placeholder="确认">';
        echo '<button type="submit">保存等级和经验</button></form>';
        echo '<form method="post">';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="mp">';
        echo '<label>门派</label><select name="mp">';
        foreach (Mu::MP as $hao => $ming) {
            $sel = $mp === (int) $hao ? ' selected' : '';
            echo '<option value="' . (int) $hao . '"' . $sel . '>' . Mian::h($ming) . '</option>';
        }
        echo '</select><button type="submit">保存门派</button></form>';
        echo '<form method="post">';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="ming">';
        echo '<label>角色名</label><input name="username" value="' . Mian::h((string) ($shei['username'] ?? '')) . '">';
        if (isset($shei['vip'])) {
            echo '<label>VIP</label><input name="vip" value="' . Mian::h((string) $shei['vip']) . '">';
        }
        echo '<button type="submit">保存名字</button></form>';
    }

    private static function faFang(int $id): void
    {
        echo '<h4>发放</h4><p class="muted">物品走背包发放。银两、西游币、如意积分、经验走游戏原来的入账。扣减请在数量前加负号，并输入“确认”。</p>';
        echo '<form method="post">';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="fa">';
        echo '<label>种类</label><select name="zhong">';
        echo '<option value="wp">物品</option><option value="yl">背包银两</option><option value="ck">仓库银两</option>';
        echo '<option value="xyb">西游币</option><option value="jf">如意积分</option><option value="jy">经验（按升级规则增加）</option>';
        echo '</select>';
        echo '<label>物品编号或完整名字（发物品时填）</label><input name="wp" placeholder="例如 10057 或物品全名">';
        echo '<label>数量</label><input name="sl" value="1">';
        echo '<label>放到</label><select name="wei"><option value="bag">背包</option><option value="warehouse">仓库</option></select>';
        echo '<label>扣减时输入“确认”</label><input name="queren" placeholder="确认">';
        echo '<button type="submit">发放</button></form>';
    }

    private static function chuFa(PDO $ku, int $id): void
    {
        echo '<h4>禁言、封号、踢下线</h4>';
        if (Ku::youBiao($ku, 'all_user')) {
            $lie = Ku::hang($ku, 'SELECT fl, wjtime, utime, yj FROM all_user WHERE wjid = ? AND fl IN (1, 2)', [$id]);
            foreach ($lie as $hang) {
                echo '<p>' . Mian::h(self::chuWen($hang)) . '</p>';
            }
        }
        echo '<form method="post">';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="jc">';
        echo '<label>处罚</label><select name="fa">';
        foreach (self::faAn() as $jian => $an) {
            echo '<option value="' . Mian::h($jian) . '">' . Mian::h($an[3]) . '</option>';
        }
        echo '</select><label>输入“确认”</label><input name="queren" placeholder="确认">';
        echo '<button class="danger" type="submit">执行处罚</button></form>';
        echo '<form method="post">';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="ti">';
        echo '<label>踢下线会换掉他的登录码，当前页面立刻失效。输入“确认”。</label><input name="queren" placeholder="确认">';
        echo '<button class="danger" type="submit">踢下线</button></form>';
        echo '<form method="post">';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="song">';
        echo '<label>送到长安十字街头。输入“确认”。</label><input name="queren" placeholder="确认">';
        echo '<button type="submit">送回城</button></form>';
    }

    /**
     * @param array<string, mixed> $shei
     */
    private static function fa(PDO $ku, int $id, array $shei): string
    {
        $zhong = (string) ($_POST['zhong'] ?? '');
        $sl = trim(str_replace([',', '，', ' '], '', (string) ($_POST['sl'] ?? '')));
        $fu = str_starts_with($sl, '-');
        $shu = $fu ? substr($sl, 1) : $sl;
        if (preg_match('/^\d+$/', $shu) !== 1 || $shu === '') {
            return '数量请填数字。';
        }
        if ($fu && (string) ($_POST['queren'] ?? '') !== '确认') {
            return '扣减要输入“确认”。没有扣。';
        }
        $ming = (string) ($shei['username'] ?? $id);
        if ($zhong === 'wp') {
            if ($fu) {
                return '物品请到下面的背包里删除，不在这里扣成负数。';
            }
            $wp = self::zhaoWu($ku, trim((string) ($_POST['wp'] ?? '')));
            if (is_string($wp)) {
                return $wp;
            }
            $wei = (string) ($_POST['wei'] ?? 'bag') === 'warehouse' ? 'warehouse' : 'bag';
            if (!IdService::isValidPlayerId($id)) {
                return '这个角色号游戏不认，没有发放。';
            }
            $jie = BagService::kai()->legacyGive($id, (int) $wp['id'], $shu, 'gmht', Men::zh(), $wei);
            if ($jie === false) {
                return '没有发放。背包或仓库可能放不下，或物品未启用。';
            }
            Men::ji('fa', (string) $id, $ming . ' 得到' . $wp['name'] . 'x' . $shu);
            Mian::jiHao('已发给' . $ming . '：' . $wp['name'] . 'x' . $shu . '。');

            return '';
        }
        if (strlen($shu) > 12) {
            return '数量太大，单次不要超过 12 位。';
        }
        $n = (int) $shu;
        if ($n < 1) {
            return '数量至少是 1。';
        }
        $dai = $fu ? '-' . $shu : $shu;
        if ($zhong === 'yl' || $zhong === 'ck') {
            $qian = BagService::kai()->legacyAdjust($id, $dai, $zhong === 'ck' ? 'warehouse' : 'bag');
            if ($qian === false) {
                return '银两没改成。可能余额不够。';
            }
            $biao = $zhong === 'ck' ? '仓库银两' : '背包银两';
            Men::ji('fa', (string) $id, $ming . ' ' . $biao . $dai);
            Mian::jiHao($biao . '已改，现在是 ' . $qian . '。');

            return '';
        }
        if ($fu) {
            return '经验和积分的扣减请改用上面的直接填写。这次没有扣。';
        }
        if ($zhong === 'xyb') {
            if (!class_exists('RuyiDb', true)) {
                return '西游币功能没装上。';
            }
            $hou = (int) \RuyiDb::addXiyouCoin($id, $n);
            Men::ji('fa', (string) $id, $ming . ' 西游币+' . $n);
            Mian::jiHao('西游币已增加，现在是 ' . $hou . '。');

            return '';
        }
        if ($zhong === 'jf') {
            if (!class_exists('RuyiDb', true)) {
                return '如意积分功能没装上。';
            }
            $hou = (int) \RuyiDb::addPoints($id, $n);
            Men::ji('fa', (string) $id, $ming . ' 如意积分+' . $n);
            Mian::jiHao('如意积分已增加，现在是 ' . $hou . '。');

            return '';
        }
        if ($zhong === 'jy') {
            if (!class_exists('PlayerDb', true)) {
                return '经验功能没装上。';
            }
            $up = \PlayerDb::addExp($id, $n, 0, false);
            if ($up === false) {
                return '经验没加上。';
            }
            Men::ji('fa', (string) $id, $ming . ' 经验+' . $n);
            Mian::jiHao('已按升级规则增加经验 ' . $n . '。');

            return '';
        }

        return '请选择种类。';
    }

    /**
     * @return array{id:int,name:string}|string
     */
    private static function zhaoWu(PDO $ku, string $wen): array|string
    {
        if ($wen === '') {
            return '请填物品编号或完整名字。';
        }
        if (preg_match('/^\d+$/', $wen) === 1) {
            $hang = Ku::yi($ku, 'SELECT id, name FROM item_def WHERE id = ? LIMIT 1', [(int) $wen]);
            if ($hang === null) {
                return '没有这个物品编号。';
            }

            return ['id' => (int) $hang['id'], 'name' => (string) $hang['name']];
        }
        $hang = Ku::yi($ku, 'SELECT id, name FROM item_def WHERE name = ? ORDER BY id LIMIT 1', [$wen]);
        if ($hang !== null) {
            return ['id' => (int) $hang['id'], 'name' => (string) $hang['name']];
        }
        $lie = Ku::hang($ku, 'SELECT id, name FROM item_def WHERE name LIKE ? ESCAPE \'\\\\\' ORDER BY id LIMIT 8', [Ku::like($wen)]);
        if (count($lie) === 1) {
            return ['id' => (int) $lie[0]['id'], 'name' => (string) $lie[0]['name']];
        }
        if (count($lie) > 1) {
            $ming = [];
            foreach ($lie as $row) {
                $ming[] = $row['id'] . ' ' . $row['name'];
            }

            return '有好几个相近名字：' . implode('，', $ming) . '。请填编号或完整名字。';
        }

        return '库里没有这个物品。';
    }

    private static function gaiDj(PDO $ku, int $id): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '改等级要输入“确认”。没有改。';
        }
        $dj = (int) ($_POST['dj'] ?? 0);
        $jy = trim((string) ($_POST['jy'] ?? '0'));
        if ($dj < 1 || $dj > 9999) {
            return '等级请填 1 到 9999。';
        }
        if (preg_match('/^\d+$/', $jy) !== 1) {
            return '经验请填数字。';
        }
        if (!class_exists('PlayerDb', true)) {
            return '等级功能没装上。';
        }
        \PlayerDb::syncChar($id);
        $dai = Ku::yi($ku, 'SELECT bbrl FROM all_zt WHERE wjid = ? LIMIT 1', [$id]);
        $rl = (int) ($dai['bbrl'] ?? 0);
        if (!\PlayerDb::writeLevelStores($id, $dj, $jy, $rl)) {
            return '等级没写成。';
        }
        Men::ji('dj', (string) $id, '等级' . $dj . ' 经验' . $jy);
        Mian::jiHao('等级和经验已写成指定数字。');

        return '';
    }

    private static function gaiMp(PDO $ku, int $id): string
    {
        $mp = (int) ($_POST['mp'] ?? -1);
        if (!isset(Mu::MP[$mp])) {
            return '请选择门派。';
        }
        if (Ku::youBiao($ku, 'player_char')) {
            \PlayerDb::syncChar($id);
            $lie = self::lieMing($ku, 'player_char');
            if (isset($lie['menpai'])) {
                Ku::zhi($ku, 'UPDATE player_char SET menpai = ? WHERE player_id = ?', [$mp, $id]);
            }
        }
        self::xieMen($id, $mp);
        Men::ji('mp', (string) $id, '门派改为' . Mu::MP[$mp]);
        Mian::jiHao('门派已改为' . Mu::MP[$mp] . '。');

        return '';
    }

    private static function xieMen(int $id, int $mp): void
    {
        if (!class_exists('iniFile', true) || !class_exists('DbIniStore', false)) {
            return;
        }
        foreach (['ache/' . $id . '/zt.ini', 'fqxy/ache/' . $id . '/zt.ini'] as $lu) {
            if (\DbIniStore::fileExists($lu)) {
                $ini = new \iniFile($lu);
                $ini->updItem('玩家信息', ['门派' => $mp]);
            }
        }
    }

    private static function gaiMing(PDO $ku, int $id): string
    {
        $ming = trim((string) ($_POST['username'] ?? ''));
        if ($ming === '' || (function_exists('mb_strlen') ? mb_strlen($ming, 'UTF-8') : strlen($ming)) > 32) {
            return '角色名不能空，也不要超过 32 个字。';
        }
        Ku::zhi($ku, 'UPDATE all_zt SET username = ? WHERE wjid = ?', [$ming, $id]);
        $lieZt = self::lieMing($ku, 'all_zt');
        if (isset($_POST['vip'], $lieZt['vip'])) {
            $vip = (int) $_POST['vip'];
            if ($vip < 0 || $vip > 30) {
                return 'VIP 请填 0 到 30。名字已改，VIP 没改。';
            }
            Ku::zhi($ku, 'UPDATE all_zt SET vip = ? WHERE wjid = ?', [$vip, $id]);
        }
        $lieJue = Ku::youBiao($ku, 'player_char') ? self::lieMing($ku, 'player_char') : [];
        if (isset($lieJue['name'])) {
            Ku::zhi($ku, 'UPDATE player_char SET name = ? WHERE player_id = ?', [$ming, $id]);
        }
        Men::ji('ming', (string) $id, '角色名改为' . $ming);
        Mian::jiHao('角色名已保存。');

        return '';
    }

    /**
     * @param array<string, mixed> $shei
     */
    private static function chu(PDO $ku, int $id, array $shei): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '处罚要输入“确认”。没有执行。';
        }
        if (!Ku::youBiao($ku, 'all_user')) {
            return '没有处罚表 all_user。';
        }
        $an = self::faAn()[(string) ($_POST['fa'] ?? '')] ?? null;
        if ($an === null) {
            return '请选择处罚。';
        }
        $fl = $an[0];
        $miao = $an[1];
        $yj = $an[2];
        $biao = $an[3];
        $ming = (string) ($shei['username'] ?? '');
        Ku::zhi($ku, 'DELETE FROM all_user WHERE wjid = ? AND fl = ?', [$id, $fl]);
        if ($yj !== 0) {
            self::jiChu($ku, $id, $ming, $miao, $fl, $yj);
        }
        self::qingChu($id);
        Men::ji($fl === 1 ? 'jy' : 'fh', (string) $id, $ming . ' ' . $biao);
        Mian::jiHao('已对' . $ming . $biao . '。对方重新进入游戏后生效。');

        return '';
    }

    private static function jiChu(PDO $ku, int $id, string $ming, int $miao, int $fl, int $yj): void
    {
        $now = date('Y-m-d H:i:s');
        $zi = false;
        foreach (Ku::lie($ku, 'all_user') as $col) {
            if ((string) $col['Field'] === 'id' && str_contains(strtolower((string) ($col['Extra'] ?? '')), 'auto_increment')) {
                $zi = true;
            }
        }
        if ($zi || !isset(self::lieMing($ku, 'all_user')['id'])) {
            Ku::zhi(
                $ku,
                'INSERT INTO all_user (wjid, wjname, wjtime, utime, fl, yj) VALUES (?, ?, ?, ?, ?, ?)',
                [$id, $ming, $now, $miao, $fl, $yj]
            );

            return;
        }
        $xin = Ku::shu($ku, 'SELECT IFNULL(MAX(id), 0) + 1 FROM all_user');
        Ku::zhi(
            $ku,
            'INSERT INTO all_user (id, wjid, wjname, wjtime, utime, fl, yj) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$xin, $id, $ming, $now, $miao, $fl, $yj]
        );
    }

    /**
     * @param array<string, mixed> $shei
     */
    private static function ti(int $id, array $shei): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '踢下线要输入“确认”。没有踢。';
        }
        $ma = 'OUT' . random_int(100000, 999999) . time();
        if (!self::xieYan($id, ['玩家游戏码' => $ma])) {
            return '找不到这个人的登录记录，对方可能还没进过游戏。';
        }
        Men::ji('ti', (string) $id, (string) ($shei['username'] ?? '') . ' 踢下线');
        Mian::jiHao('已踢下线。他手里的旧页面不能再点。');

        return '';
    }

    /**
     * @param array<string, mixed> $shei
     */
    private static function song(int $id, array $shei): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '送回城要输入“确认”。没有送。';
        }
        if (class_exists('TianlaoLock', true) && \TianlaoLock::inJail($id)) {
            return '此人在天牢，没有送走。';
        }
        if (!self::xieYan($id, [], ['x' => 1, 'y' => 0])) {
            return '找不到这个人的位置，对方可能还没进过游戏。';
        }
        Men::ji('song', (string) $id, (string) ($shei['username'] ?? '') . ' 送到长安十字街头');
        Mian::jiHao('已送到长安十字街头。对方重新进入场景后生效。');

        return '';
    }

    /**
     * @param array<string, mixed> $yan
     * @param array<string, int> $zuo
     */
    private static function xieYan(int $id, array $yan, array $zuo = []): bool
    {
        if (!class_exists('iniFile', true) || !class_exists('DbIniStore', false)) {
            return false;
        }
        $cheng = false;
        foreach (['ache/' . $id . '/user.ini', 'fqxy/ache/' . $id . '/user.ini'] as $lu) {
            if (!\DbIniStore::fileExists($lu)) {
                continue;
            }
            $ini = new \iniFile($lu);
            if ($yan !== []) {
                $ini->updItem('验证信息', $yan);
            }
            if ($zuo !== []) {
                $ini->updItem('地图坐标', $zuo);
            }
            $cheng = true;
        }

        return $cheng;
    }

    private static function qingChu(int $id): void
    {
        if (!class_exists('DbIniStore', false)) {
            return;
        }
        \DbIniStore::unlinkPath('ache/' . $id . '/all_user.ini');
        if (function_exists('hxxy_wan')) {
            \DbIniStore::unlinkPath(hxxy_wan() . '/fqxy/ache/' . $id . '/all_user.ini');
        }
    }

    private static function shanWu(PDO $ku, int $id): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '删物品要输入“确认”。没有删。';
        }
        $hangId = (int) ($_POST['hang'] ?? 0);
        if ($hangId <= 0 || !Ku::youBiao($ku, 'player_item')) {
            return '没有这一格物品。';
        }
        $hang = Ku::yi($ku, 'SELECT id, item_id, qty, location FROM player_item WHERE id = ? AND player_id = ? LIMIT 1', [$hangId, $id]);
        if ($hang === null) {
            return '这格不是这个角色的，没有删。';
        }
        $ku->beginTransaction();
        try {
            if (Ku::youBiao($ku, 'player_equip')) {
                Ku::zhi($ku, 'DELETE FROM player_equip WHERE player_item_id = ?', [$hangId]);
            }
            if (Ku::youBiao($ku, 'player_item_gem')) {
                Ku::zhi($ku, 'DELETE FROM player_item_gem WHERE player_item_id = ?', [$hangId]);
            }
            if (Ku::youBiao($ku, 'player_item_punch')) {
                Ku::zhi($ku, 'DELETE FROM player_item_punch WHERE player_item_id = ?', [$hangId]);
            }
            Ku::zhi($ku, 'DELETE FROM player_item WHERE id = ? AND player_id = ?', [$hangId, $id]);
            if (Ku::youBiao($ku, 'item_log')) {
                Ku::zhi(
                    $ku,
                    'INSERT INTO item_log (player_id, item_id, player_item_id, location, delta, qty_after, reason, operator) VALUES (?, ?, ?, ?, ?, 0, ?, ?)',
                    [$id, (int) $hang['item_id'], $hangId, (string) $hang['location'], '-' . (string) $hang['qty'], 'gmht', Men::zh()]
                );
            }
            $ku->commit();
        } catch (PDOException $e) {
            if ($ku->inTransaction()) {
                $ku->rollBack();
            }
            error_log('gmht shanwu: ' . $e->getMessage());

            return '这格没删成，已经撤销。';
        }
        Men::ji('shanwp', (string) $id, '删物品格' . $hangId);
        Mian::jiHao('已从该角色身上去掉这一格。');

        return '';
    }

    private static function jiaJn(PDO $ku, int $id): string
    {
        $jn = (int) ($_POST['jnid'] ?? 0);
        if ($jn <= 0 || !Ku::youBiao($ku, 'xy_player_jnn')) {
            return '请填技能号。';
        }
        $you = Ku::yi($ku, 'SELECT id FROM xy_player_jnn WHERE wjid = ? AND jnid = ? LIMIT 1', [$id, $jn]);
        if ($you !== null) {
            return '这个技能已经会了。';
        }
        $xin = Ku::shu($ku, 'SELECT IFNULL(MAX(id), 0) + 1 FROM xy_player_jnn WHERE wjid = ?', [$id]);
        Ku::zhi($ku, 'INSERT INTO xy_player_jnn (id, jnid, jndj, jnjy, wjid) VALUES (?, ?, 1, 0, ?)', [$xin, $jn, $id]);
        Men::ji('jn', (string) $id, '学会技能' . $jn);
        Mian::jiHao('已学会技能 ' . $jn . '。');

        return '';
    }

    private static function shanJn(PDO $ku, int $id): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '删除技能要输入“确认”。';
        }
        $jn = (int) ($_POST['jnid'] ?? 0);
        Ku::zhi($ku, 'DELETE FROM xy_player_jnn WHERE wjid = ? AND jnid = ?', [$id, $jn]);
        Men::ji('jn', (string) $id, '删除技能' . $jn);
        Mian::jiHao('已删除技能 ' . $jn . '。');

        return '';
    }

    private static function gaiRw(PDO $ku, int $id): string
    {
        if ((string) ($_POST['queren'] ?? '') !== '确认') {
            return '改任务进度要输入“确认”。';
        }
        $rw = (int) ($_POST['rwid'] ?? 0);
        $tai = (string) ($_POST['tai'] ?? '');
        if ($rw <= 0 || !in_array($tai, ['active', 'done', 'shan'], true) || !Ku::youBiao($ku, 'player_quest')) {
            return '请选择任务状态。';
        }
        if ($tai === 'shan') {
            Ku::zhi($ku, 'DELETE FROM player_quest WHERE player_id = ? AND quest_id = ?', [$id, $rw]);
            Men::ji('rw', (string) $id, '去掉任务' . $rw);
            Mian::jiHao('已去掉这个角色的该任务记录。任务定义还在。');

            return '';
        }
        $you = Ku::yi($ku, 'SELECT quest_id FROM player_quest WHERE player_id = ? AND quest_id = ? LIMIT 1', [$id, $rw]);
        if ($you === null) {
            $lieRw = self::lieMing($ku, 'player_quest');
            if (isset($lieRw['progress'])) {
                Ku::zhi($ku, 'INSERT INTO player_quest (player_id, quest_id, state, progress) VALUES (?, ?, ?, 0)', [$id, $rw, $tai]);
            } else {
                Ku::zhi($ku, 'INSERT INTO player_quest (player_id, quest_id, state) VALUES (?, ?, ?)', [$id, $rw, $tai]);
            }
        } else {
            Ku::zhi($ku, 'UPDATE player_quest SET state = ? WHERE player_id = ? AND quest_id = ?', [$tai, $id, $rw]);
        }
        Men::ji('rw', (string) $id, '任务' . $rw . ' ' . $tai);
        Mian::jiHao('任务进度已改。');

        return '';
    }

    private static function gaiCw(PDO $ku, int $id): string
    {
        $cid = (int) ($_POST['cid'] ?? 0);
        $dj = (int) ($_POST['cwdj'] ?? 1);
        if ($cid <= 0 || $dj < 1 || $dj > 9999 || !Ku::youBiao($ku, 'xy_player_cw')) {
            return '宠物等级填得不对。';
        }
        Ku::zhi($ku, 'UPDATE xy_player_cw SET cwdj = ? WHERE wjid = ? AND id = ?', [$dj, $id, $cid]);
        Men::ji('cw', (string) $id, '宠物' . $cid . ' 等级' . $dj);
        Mian::jiHao('宠物等级已改。');

        return '';
    }

    private static function gaiJia(PDO $ku, int $id): string
    {
        if (!Ku::youBiao($ku, 'player_stat_bonus')) {
            return '没有属性加成表。';
        }
        $jian = trim((string) ($_POST['jian'] ?? ''));
        $zhi = trim((string) ($_POST['zhi'] ?? '0'));
        if (preg_match('/^[a-z0-9_]{1,24}$/', $jian) !== 1 || preg_match('/^-?\d+$/', $zhi) !== 1) {
            return '属性名或数值不对。';
        }
        if ((string) ($_POST['queren'] ?? '') === '删') {
            Ku::zhi($ku, 'DELETE FROM player_stat_bonus WHERE player_id = ? AND attr_key = ?', [$id, $jian]);
            Men::ji('jia', (string) $id, '去掉加成' . $jian);
            Mian::jiHao('已去掉这项加成。');

            return '';
        }
        Ku::zhi(
            $ku,
            'INSERT INTO player_stat_bonus (player_id, attr_key, value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)',
            [$id, $jian, $zhi]
        );
        Men::ji('jia', (string) $id, $jian . '=' . $zhi);
        Mian::jiHao('属性加成已保存。战斗里会加在装备合计上。');

        return '';
    }

    private static function beiBao(PDO $ku, int $id): void
    {
        if (!Ku::youBiao($ku, 'player_item')) {
            return;
        }
        echo '<div class="card"><h3>背包、仓库、装备</h3>';
        $lian = Ku::youBiao($ku, 'item_def')
            ? 'SELECT p.id, p.item_id, d.name, p.location, p.qty FROM player_item p LEFT JOIN item_def d ON d.id = p.item_id WHERE p.player_id = ? ORDER BY p.location, p.id DESC LIMIT 80'
            : 'SELECT id, item_id, \'\' AS name, location, qty FROM player_item WHERE player_id = ? ORDER BY location, id DESC LIMIT 80';
        $hang = Ku::hang($ku, $lian, [$id]);
        echo '<table><thead><tr><th>格</th><th>物品</th><th>位置</th><th>数量</th><th></th></tr></thead><tbody>';
        foreach ($hang as $row) {
            echo '<tr><td>' . (int) $row['id'] . '</td><td>' . Mian::h((string) ($row['name'] ?? '')) . '（' . (int) $row['item_id'] . '）</td>';
            echo '<td>' . Mian::h((string) $row['location']) . '</td><td>' . Mian::h((string) $row['qty']) . '</td><td>';
            echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="shanwp">';
            echo '<input type="hidden" name="hang" value="' . (int) $row['id'] . '">';
            echo '<input name="queren" placeholder="确认" style="width:4.5em"> <button class="danger" type="submit">删除</button></form></td></tr>';
        }
        if ($hang === []) {
            echo '<tr><td colspan="5">空的</td></tr>';
        }
        echo '</tbody></table><p class="muted">最多显示 80 格。删除只去掉这一格，并写入物品日志。</p></div>';
    }

    private static function renWu(PDO $ku, int $id): void
    {
        if (!Ku::youBiao($ku, 'player_quest')) {
            return;
        }
        echo '<div class="card"><h3>任务进度</h3>';
        $lieRw = self::lieMing($ku, 'player_quest');
        $jin = isset($lieRw['progress']) ? 'q.progress' : '0 AS progress';
        $tai = isset($lieRw['state']) ? 'q.state' : '\'\' AS state';
        $lieDef = Ku::youBiao($ku, 'quest_def') ? self::lieMing($ku, 'quest_def') : [];
        $mingLie = isset($lieDef['name']) ? 'd.name' : '\'\' AS name';
        $leiLie = isset($lieDef['kind']) ? 'd.kind' : '\'\' AS kind';
        $lian = $lieDef === []
            ? 'SELECT quest_id, ' . $tai . ', ' . $jin . ' FROM player_quest q WHERE player_id = ? ORDER BY quest_id DESC LIMIT 80'
            : 'SELECT q.quest_id, ' . $mingLie . ', ' . $leiLie . ', ' . $tai . ', ' . $jin . ' FROM player_quest q LEFT JOIN quest_def d ON d.id = q.quest_id WHERE q.player_id = ? ORDER BY q.quest_id DESC LIMIT 80';
        $hang = Ku::hang($ku, $lian, [$id]);
        Mian::biao($hang, ['quest_id', 'name', 'kind', 'state', 'progress']);
        echo '<form method="post"><p class="muted">改的是这个角色的进度，不改任务定义。删除进度请在状态下选“去掉记录”，并输入“确认”。</p>';
        echo Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="rwzt">';
        echo '<label>任务编号</label><input name="rwid">';
        echo '<label>状态</label><select name="tai"><option value="active">进行中</option><option value="done">已完成</option><option value="shan">去掉记录</option></select>';
        echo '<label>输入“确认”</label><input name="queren" placeholder="确认">';
        echo '<button type="submit">保存进度</button></form></div>';
    }

    private static function chong(PDO $ku, int $id): void
    {
        if (!Ku::youBiao($ku, 'xy_player_cw')) {
            return;
        }
        echo '<div class="card"><h3>宠物</h3>';
        $hang = Ku::hang($ku, 'SELECT * FROM xy_player_cw WHERE wjid = ? ORDER BY id LIMIT 40', [$id]);
        if ($hang === []) {
            echo '<p class="muted">没有宠物。</p></div>';

            return;
        }
        $lie = array_slice(array_keys($hang[0]), 0, 8);
        Mian::biao($hang, $lie);
        echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="cw">';
        echo '<label>宠物行号（上面的编号）</label><input name="cid">';
        echo '<label>等级</label><input name="cwdj" value="1">';
        echo '<button type="submit">改宠物等级</button></form></div>';
    }

    private static function jiNeng(PDO $ku, int $id): void
    {
        if (!Ku::youBiao($ku, 'xy_player_jnn')) {
            return;
        }
        echo '<div class="card"><h3>已学技能</h3>';
        $hang = Ku::hang($ku, 'SELECT id, jnid, jndj, jnjy FROM xy_player_jnn WHERE wjid = ? ORDER BY jnid LIMIT 80', [$id]);
        Mian::biao($hang, ['id', 'jnid', 'jndj', 'jnjy']);
        echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="jiajn">';
        echo '<label>学会技能号</label><input name="jnid"><button type="submit">学会</button></form>';
        echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="shanjn">';
        echo '<label>删除技能号</label><input name="jnid"><label>输入“确认”</label><input name="queren" placeholder="确认">';
        echo '<button class="danger" type="submit">删除技能</button></form>';
        echo '<p class="muted">这里只改这个角色学会了什么。技能伤害公式不在后台改。</p></div>';
    }

    private static function jiaCheng(PDO $ku, int $id): void
    {
        if (!Ku::youBiao($ku, 'player_stat_bonus')) {
            return;
        }
        echo '<div class="card"><h3>属性加成</h3><p class="muted">这是额外加成，会加到装备合计上。门派和等级算出的底数不在这里。</p>';
        $hang = Ku::hang($ku, 'SELECT attr_key, value FROM player_stat_bonus WHERE player_id = ? ORDER BY attr_key', [$id]);
        Mian::biao($hang, ['attr_key', 'value']);
        echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="dong" value="jia">';
        echo '<label>属性</label><select name="jian">';
        foreach (self::JIA as $jian) {
            echo '<option value="' . Mian::h($jian) . '">' . Mian::h(Mu::zi($jian)) . '（' . Mian::h($jian) . '）</option>';
        }
        echo '</select><label>数值（可负）</label><input name="zhi" value="0">';
        echo '<p class="muted">要删掉这项，数值随便填，确认框输入“删”。</p>';
        echo '<input name="queren" placeholder="删">';
        echo '<button type="submit">保存加成</button></form></div>';
    }

    private static function qiTa(PDO $ku, int $id): void
    {
        if (Ku::youBiao($ku, 'player_kv')) {
            echo '<div class="card"><h3>角色键值</h3><p class="muted">副本进度、标记大多在这里。只展示，避免误改进度把副本状态写乱。要改请在对应玩法里处理。</p>';
            $hang = Ku::hang($ku, 'SELECT k, v FROM player_kv WHERE player_id = ? ORDER BY k LIMIT 120', [$id]);
            Mian::biao($hang, ['k', 'v']);
            echo '</div>';
        }
        $yiJing = [
            'all_zt' => true, 'player_char' => true, 'all_yl' => true, 'player_item' => true,
            'player_quest' => true, 'xy_player_cw' => true, 'xy_player_jnn' => true,
            'player_stat_bonus' => true, 'player_kv' => true, 'all_user' => true,
        ];
        $biao = Ku::hang(
            $ku,
            'SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND COLUMN_NAME IN (\'wjid\', \'player_id\')
             ORDER BY TABLE_NAME'
        );
        $lie = [];
        foreach ($biao as $hang) {
            $ming = (string) $hang['TABLE_NAME'];
            if (!Ku::mingHeFa($ming) || isset($yiJing[$ming]) || isset($lie[$ming])) {
                continue;
            }
            $lie[$ming] = (string) $hang['COLUMN_NAME'];
        }
        if ($lie === []) {
            return;
        }
        echo '<div class="card"><h3>其他角色数据</h3><p class="muted">只读。点开看这个角色在别的表里的行。</p><p>';
        foreach ($lie as $ming => $col) {
            $n = 0;
            try {
                $n = Ku::shu($ku, 'SELECT COUNT(*) FROM ' . Ku::yin($ming) . ' WHERE ' . Ku::yin($col) . ' = ?', [$id]);
            } catch (PDOException) {
                continue;
            }
            if ($n < 1) {
                continue;
            }
            echo '<a href="index.php?ye=wj&id=' . $id . '&qt=' . Mian::h($ming) . '">' . Mian::h($ming) . '（' . $n . '）</a> ';
        }
        echo '</p>';
        $kan = (string) ($_GET['qt'] ?? '');
        if ($kan !== '' && isset($lie[$kan]) && Ku::mingHeFa($kan)) {
            $col = $lie[$kan];
            $hang = Ku::hang($ku, 'SELECT * FROM ' . Ku::yin($kan) . ' WHERE ' . Ku::yin($col) . ' = ? LIMIT 30', [$id]);
            echo '<h4>' . Mian::h($kan) . '</h4>';
            if ($hang !== []) {
                Mian::biao($hang, array_slice(array_keys($hang[0]), 0, 8));
            }
        }
        echo '</div>';
    }

    /**
     * @return array<string, true>
     */
    private static function lieMing(PDO $ku, string $biao): array
    {
        $chu = [];
        foreach (Ku::lie($ku, $biao) as $col) {
            $chu[(string) $col['Field']] = true;
        }

        return $chu;
    }

    /**
     * @return array<string, array{0:int,1:int,2:int,3:string}>
     */
    private static function faAn(): array
    {
        return [
            'jy30' => [1, 1800, 1, '禁言30分钟'],
            'jy2' => [1, 7200, 1, '禁言2小时'],
            'jy1' => [1, 86400, 1, '禁言1天'],
            'jy7' => [1, 604800, 1, '禁言7天'],
            'jyyj' => [1, 0, 2, '永久禁言'],
            'jyjc' => [1, 0, 0, '解除禁言'],
            'fh1' => [2, 86400, 1, '封号1天'],
            'fh7' => [2, 604800, 1, '封号7天'],
            'fh30' => [2, 2592000, 1, '封号30天'],
            'fhyj' => [2, 0, 2, '永久封号'],
            'fhjc' => [2, 0, 0, '解除封号'],
        ];
    }

    /**
     * @param array<string, mixed> $hang
     */
    private static function chuWen(array $hang): string
    {
        $lei = (int) ($hang['fl'] ?? 0) === 2 ? '封号' : '禁言';
        if ((int) ($hang['yj'] ?? 0) === 2) {
            return $lei . '：永久';
        }
        $qi = strtotime((string) ($hang['wjtime'] ?? ''));
        $sheng = $qi ? ($qi + (int) ($hang['utime'] ?? 0) - time()) : 0;
        if ($sheng <= 0) {
            return $lei . '：已到期，重新进游戏后会解开';
        }

        return $lei . '：大约还剩 ' . (int) ceil($sheng / 60) . ' 分钟';
    }
}

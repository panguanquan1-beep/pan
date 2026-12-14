<?php

declare(strict_types=1);

namespace Hxxy\Gmht;

use PDOException;
use Throwable;

/**
 * 后台入口。每一页都先确认已经登录。
 */
final class Tai
{
    public static function kai(): void
    {
        Men::kai();
        if (isset($_GET['tui'])) {
            Men::tui();
            header('Location: index.php');
            exit;
        }
        try {
            self::pao();
        } catch (Throwable $e) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            error_log('gmht: ' . $e->getMessage());
            http_response_code(500);
            Mian::kai('GM 后台');
            echo '<div class="card"><p class="bad">后台暂时打不开。请检查 .env 里的数据库账号，以及游戏库是否已经导入。</p></div>';
            Mian::guan();
        }
    }

    private static function pao(): void
    {
        if (!Men::yiDeng()) {
            self::dengLu();

            return;
        }
        Ku::queBao(Ku::youxi());
        ob_start();
        $ye = (string) ($_GET['ye'] ?? 'sy');
        if (!isset(Mu::dao()[$ye])) {
            $ye = 'sy';
        }
        Mian::kai(Mu::dao()[$ye] . ' · GM 后台');
        Mian::dao($ye);
        Mian::xi();
        match ($ye) {
            'wj' => Wanjia::xian(),
            'dl' => self::diaoLuo(),
            'yj' => self::youJian(),
            'jn' => self::jiNeng(),
            'rz' => self::riZhi(),
            'sz' => self::sheZhi(),
            'qt' => self::qiTa(),
            'sy' => self::shouYe(),
            default => self::peiZhi($ye),
        };
        Mian::guan();
    }

    private static function dengLu(): void
    {
        $cuo = '';
        $kong = false;
        try {
            $kong = Men::kongZhang();
        } catch (Throwable $e) {
            error_log('gmht zhang: ' . $e->getMessage());
            $cuo = '账号库连不上。请检查 .env。';
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $cuo === '') {
            if (!Men::yan()) {
                $cuo = '请从本页重新提交。';
            } elseif (isset($_POST['shou'])) {
                $cuo = Men::shouGe((string) ($_POST['zh'] ?? ''), (string) ($_POST['mm'] ?? ''), (string) ($_POST['mm2'] ?? ''));
                if ($cuo === '') {
                    Mian::tiao('sy');
                }
            } else {
                $cuo = Men::deng((string) ($_POST['zh'] ?? ''), (string) ($_POST['mm'] ?? ''));
                if ($cuo === '') {
                    Mian::tiao('sy');
                }
            }
        }
        Mian::kai('GM 登录');
        echo '<header><b>GM 后台</b></header><div class="card">';
        if ($cuo !== '') {
            echo '<p class="bad">' . Mian::h($cuo) . '</p>';
        }
        if ($kong) {
            echo '<p>还没有管理员。在这里设第一个账号和密码，只此一次。密码至少 6 位，之后在设置页可以修改。</p>';
            echo '<form method="post">' . Mian::lp();
            echo '<input type="hidden" name="shou" value="1">';
            echo '<label>账号</label><input name="zh" autocomplete="username">';
            echo '<label>密码</label><input type="password" name="mm" autocomplete="new-password">';
            echo '<label>再输入一次密码</label><input type="password" name="mm2" autocomplete="new-password">';
            echo '<button type="submit">创建并登录</button></form>';
        } else {
            echo '<p>用 GM 账号登录。密码只留在这一页，不会写进网址。</p>';
            echo '<form method="post">' . Mian::lp();
            echo '<label>账号</label><input name="zh" autocomplete="username">';
            echo '<label>密码</label><input type="password" name="mm" autocomplete="current-password">';
            echo '<button type="submit">登录</button></form>';
        }
        echo '</div>';
        Mian::guan();
    }

    private static function shouYe(): void
    {
        $ku = Ku::youxi();
        echo '<div class="card"><p>管角色、任务、物品、掉落、NPC、地图和处罚。改的是库里已有的表，不改战斗公式。</p>';
        echo '<table><tbody>';
        foreach ([
            'all_zt' => '角色',
            'item_def' => '物品',
            'quest_def' => '任务',
            'npc_def' => 'NPC',
            'monster_def' => '怪物',
            'monster_drop' => '掉落',
            'map_loc' => '场景',
        ] as $biao => $ming) {
            $n = Ku::youBiao($ku, $biao) ? Ku::shu($ku, 'SELECT COUNT(*) FROM ' . Ku::yin($biao)) : -1;
            echo '<tr><th>' . Mian::h($ming) . '</th><td>' . ($n < 0 ? '表不在' : (string) $n) . '</td></tr>';
        }
        echo '</tbody></table></div>';
        echo '<div class="card"><h3>最近操作</h3>';
        $hang = Ku::hang($ku, 'SELECT gmzh, czlx, mb, nr, cjsj FROM gm_czrz ORDER BY id DESC LIMIT 12');
        Mian::biao($hang, ['cjsj', 'gmzh', 'czlx', 'mb', 'nr']);
        echo '</div>';
    }

    private static function peiZhi(string $ye): void
    {
        $shuo = [
            'rw' => '任务类型用主线、支线、每日、赏金、副本、关键、阵营、转职。下一步任务号把步骤串起来。接任务NPC、交任务NPC填 NPC 编号。奖励物品写成 物品号:数量，多项用英文逗号隔开。目标编号填要打的怪、要交的物品或要对话的 NPC。已有玩家接到的任务不能删除。',
            'wp' => '物品定义、分类、属性区间和称号。已有玩家持有的物品不能删除定义，可以改启用。使用效果沿用原来的写法，不在这里发明新规则。',
            'gw' => '怪物和首领的战斗属性。有掉落的不能直接删除，先到掉落页去掉。',
            'npc' => 'NPC 名字、对白、站的位置、传送和商店。拜师不在 NPC 表里开关，玩家的门派到玩家页改。任务由谁发放，填在任务的接任务NPC、交任务NPC上。对白表有记录的 NPC，游戏读这里的说明。',
            'dt' => '地图区、场景和四个方向的出口。删出口前请确认玩家还能走回去。',
            'sd' => '商店卖什么、卖多少。功能商店按 NPC 编号，旧商店按商店号。价格是银两。',
            'tz' => '套装名称和件数加成。属性名要用游戏已经认识的，例如 hp、atk、def、matk。',
            'fw' => '住宅和家具的定义。已有玩家持有的不能删除，可以停用。这里不会给玩家发房子。',
            'fb' => '副本走地图。冰晶塔的地图区是 49，在场景里按地图区搜索。每个角色的副本进度在玩家页的角色键值里，只查看。',
            'gj' => '国家和城池。成员名单不在这里整表改，以免误清国家。',
        ];
        $pei = Mu::pei()[$ye] ?? [];
        Biao::xian($ye, $pei, $shuo[$ye] ?? '按表修改。删除要输入“确认”。');
    }

    private static function diaoLuo(): void
    {
        $ku = Ku::youxi();
        echo '<div class="card"><p>怪物、首领和宝箱掉落都在这张表。编号是怪物表里的编号，宝箱怪也写在怪物表。概率 = 分子 / 分母，例如 30 和 100 是 30%。数量在最少和最多之间随机；最多留空则每次都掉最少的那个数。</p>';
        if (!Ku::youBiao($ku, 'monster_drop')) {
            echo '<p class="bad">没有掉落表 monster_drop。</p></div>';

            return;
        }
        $cuo = '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $cuo = Men::yan() ? self::cunDiao($ku) : '页面已过期，请再提交一次。';
            if ($cuo === '') {
                Mian::tiao('dl', 'q=' . rawurlencode(trim((string) ($_POST['q'] ?? ''))));
            }
        }
        if ($cuo !== '') {
            echo '<p class="bad">' . Mian::h($cuo) . '</p>';
        }
        $bianGw = (int) ($_GET['gw'] ?? 0);
        $bianWp = (int) ($_GET['wp'] ?? 0);
        $bian = null;
        if ($bianGw > 0 && $bianWp > 0) {
            $bian = Ku::yi($ku, 'SELECT * FROM monster_drop WHERE npc_id = ? AND item_id = ? LIMIT 1', [$bianGw, $bianWp]);
        }
        echo '<form method="post">' . Mian::lp();
        echo '<input type="hidden" name="dong" value="cun">';
        echo '<div class="grid two">';
        echo '<div><label>怪物或宝箱编号</label><input name="gw" value="' . ($bianGw > 0 ? $bianGw : '') . '"></div>';
        echo '<div><label>物品编号</label><input name="wp" value="' . ($bianWp > 0 ? $bianWp : '') . '"></div>';
        echo '<div><label>最少数量</label><input name="sl" value="' . Mian::h((string) ($bian['qty'] ?? 1)) . '"></div>';
        echo '<div><label>最多数量（可空）</label><input name="sl2" value="' . Mian::h($bian !== null && $bian['qty_max'] !== null ? (string) $bian['qty_max'] : '') . '"></div>';
        echo '<div><label>概率分子</label><input name="fz" value="' . Mian::h((string) ($bian['chance_num'] ?? 30)) . '"></div>';
        echo '<div><label>概率分母</label><input name="fm" value="' . Mian::h((string) ($bian['chance_den'] ?? 100)) . '"></div>';
        echo '</div><button type="submit">保存掉落</button></form>';
        if ($bian !== null) {
            echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="dong" value="shan">';
            echo '<input type="hidden" name="gw" value="' . $bianGw . '"><input type="hidden" name="wp" value="' . $bianWp . '">';
            echo '<label>删除这条掉落，输入“确认”</label><input name="queren" placeholder="确认">';
            echo '<button class="danger" type="submit">删除</button></form>';
        }
        echo '</div>';
        $q = trim((string) ($_GET['q'] ?? ''));
        echo '<div class="card"><form method="get" action="index.php"><input type="hidden" name="ye" value="dl">';
        echo '<label>按怪物名、物品名或编号搜</label><input name="q" value="' . Mian::h($q) . '"><button type="submit">搜索</button></form>';
        $where = '';
        $can = [];
        if ($q !== '') {
            $where = ' WHERE g.name LIKE ? ESCAPE \'\\\\\' OR w.name LIKE ? ESCAPE \'\\\\\'';
            $can = [Ku::like($q), Ku::like($q)];
            if (preg_match('/^\d+$/', $q) === 1) {
                $where .= ' OR d.npc_id = ? OR d.item_id = ?';
                $can[] = (int) $q;
                $can[] = (int) $q;
            }
        }
        $youLiang = false;
        foreach (Ku::lie($ku, 'monster_drop') as $col) {
            if ((string) $col['Field'] === 'qty_max') {
                $youLiang = true;
            }
        }
        $liangLie = $youLiang ? 'd.qty_max' : 'NULL AS qty_max';
        $youGw = Ku::youBiao($ku, 'monster_def');
        $youWp = Ku::youBiao($ku, 'item_def');
        $gwLie = $youGw ? 'g.name' : '\'\'';
        $wpLie = $youWp ? 'w.name' : '\'\'';
        $lian = '';
        if ($youGw) {
            $lian .= ' LEFT JOIN monster_def g ON g.id = d.npc_id';
        }
        if ($youWp) {
            $lian .= ' LEFT JOIN item_def w ON w.id = d.item_id';
        }
        if ($q !== '' && (!$youGw || !$youWp)) {
            $where = preg_match('/^\d+$/', $q) === 1 ? ' WHERE d.npc_id = ? OR d.item_id = ?' : '';
            $can = $where === '' ? [] : [(int) $q, (int) $q];
        }
        $hang = Ku::hang(
            $ku,
            'SELECT d.npc_id, ' . $gwLie . ' AS gw, d.item_id, ' . $wpLie . ' AS wp, d.qty, ' . $liangLie . ', d.chance_num, d.chance_den
             FROM monster_drop d' . $lian . $where . ' ORDER BY d.npc_id, d.item_id LIMIT 50',
            $can
        );
        Mian::biao($hang, ['npc_id', 'gw', 'item_id', 'wp', 'qty', 'qty_max', 'chance_num', 'chance_den'], static function (array $row): string {
            return '<a href="index.php?ye=dl&gw=' . (int) $row['npc_id'] . '&wp=' . (int) $row['item_id'] . '">编辑</a>';
        });
        echo '</div>';
    }

    private static function cunDiao(\PDO $ku): string
    {
        $gw = (int) ($_POST['gw'] ?? 0);
        $wp = (int) ($_POST['wp'] ?? 0);
        $sl = (int) ($_POST['sl'] ?? 0);
        $sl2Wen = trim((string) ($_POST['sl2'] ?? ''));
        $fz = (int) ($_POST['fz'] ?? 0);
        $fm = (int) ($_POST['fm'] ?? 0);
        if ((string) ($_POST['dong'] ?? '') === 'shan') {
            if ((string) ($_POST['queren'] ?? '') !== '确认') {
                return '删除掉落要输入“确认”。';
            }
            Ku::zhi($ku, 'DELETE FROM monster_drop WHERE npc_id = ? AND item_id = ?', [$gw, $wp]);
            Men::ji('dl', $gw . ',' . $wp, '删除掉落');
            Mian::jiHao('这条掉落已删除。');

            return '';
        }
        if ($gw <= 0 || $wp <= 0 || $sl < 1 || $fm < 1 || $fz < 0 || $fz > $fm) {
            return '编号、数量和概率填得不对。分子不能大于分母。';
        }
        $sl2 = null;
        if ($sl2Wen !== '') {
            if (preg_match('/^\d+$/', $sl2Wen) !== 1 || (int) $sl2Wen < $sl) {
                return '最多数量要大于或等于最少数量，或者留空。';
            }
            $sl2 = (int) $sl2Wen;
        }
        $youGw = Ku::youBiao($ku, 'monster_def') && Ku::yi($ku, 'SELECT id FROM monster_def WHERE id = ?', [$gw]);
        $youNpc = Ku::youBiao($ku, 'npc_def') && Ku::yi($ku, 'SELECT id FROM npc_def WHERE id = ?', [$gw]);
        if (!$youGw && !$youNpc) {
            return '怪物表和 NPC 表里都没有这个编号。';
        }
        if (!Ku::yi($ku, 'SELECT id FROM item_def WHERE id = ?', [$wp])) {
            return '没有这个物品。';
        }
        $you = Ku::yi($ku, 'SELECT npc_id FROM monster_drop WHERE npc_id = ? AND item_id = ?', [$gw, $wp]);
        $youLiang = false;
        foreach (Ku::lie($ku, 'monster_drop') as $col) {
            if ((string) $col['Field'] === 'qty_max') {
                $youLiang = true;
            }
        }
        if (!$youLiang && $sl2 !== null) {
            return '数量上限这列还没有。请先导入 sql_schema/085_gmht.sql，这次没有保存。';
        }
        if ($you && $youLiang) {
            Ku::zhi(
                $ku,
                'UPDATE monster_drop SET qty = ?, qty_max = ?, chance_num = ?, chance_den = ? WHERE npc_id = ? AND item_id = ?',
                [$sl, $sl2, $fz, $fm, $gw, $wp]
            );
        } elseif ($you) {
            Ku::zhi(
                $ku,
                'UPDATE monster_drop SET qty = ?, chance_num = ?, chance_den = ? WHERE npc_id = ? AND item_id = ?',
                [$sl, $fz, $fm, $gw, $wp]
            );
        } elseif ($youLiang) {
            Ku::zhi(
                $ku,
                'INSERT INTO monster_drop (npc_id, item_id, qty, qty_max, chance_num, chance_den) VALUES (?, ?, ?, ?, ?, ?)',
                [$gw, $wp, $sl, $sl2, $fz, $fm]
            );
        } else {
            Ku::zhi(
                $ku,
                'INSERT INTO monster_drop (npc_id, item_id, qty, chance_num, chance_den) VALUES (?, ?, ?, ?, ?)',
                [$gw, $wp, $sl, $fz, $fm]
            );
        }
        Men::ji('dl', $gw . ',' . $wp, '掉落 ' . $sl . '-' . ($sl2 === null ? $sl : $sl2) . ' 概率' . $fz . '/' . $fm);
        Mian::jiHao('掉落已保存。');

        return '';
    }

    private static function youJian(): void
    {
        echo '<div class="card"><p>系统公告进聊天里的系统消息。私信进对方留言箱，最长和游戏里一样。</p>';
        $cuo = '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $cuo = Men::yan() ? self::faXin() : '页面已过期，请再提交一次。';
            if ($cuo === '') {
                Mian::tiao('yj');
            }
        }
        if ($cuo !== '') {
            echo '<p class="bad">' . Mian::h($cuo) . '</p>';
        }
        echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="dong" value="gg">';
        echo '<label>系统公告</label><textarea name="wen" maxlength="80"></textarea>';
        echo '<button type="submit">发给全服</button></form>';
        echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="dong" value="sx">';
        echo '<label>角色号</label><input name="id">';
        echo '<label>私信</label><textarea name="wen" maxlength="120"></textarea>';
        echo '<button type="submit">发给这个角色</button></form></div>';
    }

    private static function faXin(): string
    {
        if (!class_exists('ChatStore', true)) {
            return '聊天功能没装上。';
        }
        $wen = trim((string) ($_POST['wen'] ?? ''));
        $wen = str_replace(['<', '>', '&', "\r", "\n"], '', $wen);
        if ($wen === '') {
            return '请填写内容。';
        }
        if ((string) ($_POST['dong'] ?? '') === 'gg') {
            if (function_exists('mb_substr')) {
                $wen = mb_substr($wen, 0, 80, 'UTF-8');
            }
            $html = "<font color='red'>[系统]" . $wen . '</font>';
            \ChatStore::appendSys($html);
            \ChatStore::appendQueue($html);
            Men::ji('gg', '', $wen);
            Mian::jiHao('公告已发出。');

            return '';
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            return '请填角色号。';
        }
        $cheng = \ChatStore::addToIni(\ChatStore::sltFile($id), 0, '系统', 0, $wen, false);
        \ChatStore::addToIni(\ChatStore::slttFile($id), 0, '系统', 0, $wen, true);
        if (!$cheng) {
            return '私信没写进去。';
        }
        Men::ji('yj', (string) $id, $wen);
        Mian::jiHao('私信已放入留言箱。');

        return '';
    }

    private static function jiNeng(): void
    {
        echo '<div class="card"><p>官方技能和门派技能的伤害写在游戏代码里。后台不改公式，避免战斗规则变掉。给某个角色学会或忘掉技能，打开玩家页即可。</p>';
        echo '<p><a href="index.php?ye=wj">去玩家页</a></p></div>';
        $ku = Ku::youxi();
        $you = [];
        foreach (['skill_def', 'jn_def', 'xy_jn_def'] as $biao) {
            if (Ku::youBiao($ku, $biao)) {
                $you[$biao] = $biao;
            }
        }
        if ($you !== []) {
            Biao::xian('jn', $you, '库里如果另有技能定义表，可以在这里改。');
        }
    }

    private static function riZhi(): void
    {
        $ku = Ku::youxi();
        $q = trim((string) ($_GET['q'] ?? ''));
        $p = max(1, (int) ($_GET['p'] ?? 1));
        echo '<div class="card"><h3>GM 操作</h3>';
        echo '<form method="get" action="index.php"><input type="hidden" name="ye" value="rz">';
        echo '<label>按内容或角色号搜</label><input name="q" value="' . Mian::h($q) . '"><button type="submit">搜索</button></form>';
        $where = '';
        $can = [];
        if ($q !== '') {
            $where = ' WHERE nr LIKE ? ESCAPE \'\\\\\' OR mb LIKE ? ESCAPE \'\\\\\' OR gmzh LIKE ? ESCAPE \'\\\\\'';
            $like = Ku::like($q);
            $can = [$like, $like, $like];
        }
        $zong = Ku::shu($ku, 'SELECT COUNT(*) FROM gm_czrz' . $where, $can);
        $hang = Ku::hang($ku, 'SELECT cjsj, gmzh, czlx, mb, nr, ip FROM gm_czrz' . $where . ' ORDER BY id DESC LIMIT 30 OFFSET ' . (($p - 1) * 30), $can);
        Mian::biao($hang, ['cjsj', 'gmzh', 'czlx', 'mb', 'nr', 'ip']);
        Mian::fen('rz', $p, $zong, 30, $q !== '' ? '&q=' . rawurlencode($q) : '');
        echo '</div>';
        if (Ku::youBiao($ku, 'item_log')) {
            echo '<div class="card"><h3>物品变动</h3>';
            try {
                $can = [];
                $where = '';
                if ($q !== '' && preg_match('/^\d+$/', $q) === 1) {
                    $where = ' WHERE player_id = ? OR item_id = ?';
                    $can = [(int) $q, (int) $q];
                }
                $hang = Ku::hang($ku, 'SELECT * FROM item_log' . $where . ' ORDER BY id DESC LIMIT 40', $can);
                if ($hang === []) {
                    echo '<p class="muted">没有记录。</p>';
                } else {
                    Mian::biao($hang, array_slice(array_keys($hang[0]), 0, 8));
                }
            } catch (PDOException $e) {
                error_log('gmht rz: ' . $e->getMessage());
                echo '<p class="muted">物品日志这张表对不上，先跳过。</p>';
            }
            echo '<p class="muted">上面的搜索如果是数字，这里按角色号或物品号过滤。</p></div>';
        }
        if (Ku::youBiao($ku, 'gm_desk_log')) {
            echo '<div class="card"><h3>旧后台留下的记录</h3>';
            $hang = Ku::hang($ku, 'SELECT created_at, kind, ref_a, ref_b, title FROM gm_desk_log ORDER BY id DESC LIMIT 20');
            Mian::biao($hang, ['created_at', 'kind', 'ref_a', 'ref_b', 'title']);
            echo '</div>';
        }
        if (Ku::youBiao($ku, 'shop_buyback')) {
            echo '<div class="card"><h3>商店回购</h3>';
            $hang = Ku::hang($ku, 'SELECT * FROM shop_buyback ORDER BY id DESC LIMIT 20');
            if ($hang !== []) {
                Mian::biao($hang, array_slice(array_keys($hang[0]), 0, 8));
            } else {
                echo '<p class="muted">没有记录。</p>';
            }
            echo '</div>';
        }
    }

    private static function sheZhi(): void
    {
        $ku = Ku::youxi();
        $cuo = '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            if (!Men::yan()) {
                $cuo = '页面已过期，请再提交一次。';
            } else {
                $cuo = self::cunShe($ku);
                if ($cuo === '') {
                    Mian::tiao('sz');
                }
            }
        }
        echo '<div class="card">';
        if ($cuo !== '') {
            echo '<p class="bad">' . Mian::h($cuo) . '</p>';
        }
        echo '<p>PHP ' . Mian::h(PHP_VERSION) . '。维护时间仍是游戏里原来的 23:50 到 23:59，后台不改这条规则。</p>';
        echo '<h3>修改我的密码</h3><form method="post">' . Mian::lp() . '<input type="hidden" name="dong" value="mi">';
        echo '<label>原密码</label><input type="password" name="jiu">';
        echo '<label>新密码</label><input type="password" name="mm">';
        echo '<label>再输入一次</label><input type="password" name="mm2">';
        echo '<button type="submit">修改密码</button></form>';
        echo '<h3>再加一个 GM 账号</h3><form method="post">' . Mian::lp() . '<input type="hidden" name="dong" value="jia">';
        echo '<label>账号</label><input name="zh"><label>密码</label><input type="password" name="mm">';
        echo '<label>再输入一次</label><input type="password" name="mm2">';
        echo '<button type="submit">添加</button></form></div>';
        echo '<div class="card"><h3>服务器备忘</h3><p class="muted">写在这里的文字只有后台看，游戏里的规则不会跟着变。公告请到邮件公告页发。</p>';
        $hang = Ku::hang($ku, 'SELECT j, z, bz FROM gm_fwq ORDER BY j');
        Mian::biao($hang, ['j', 'z', 'bz']);
        echo '<form method="post">' . Mian::lp() . '<input type="hidden" name="dong" value="fwq">';
        echo '<label>键（字母数字）</label><input name="j" placeholder="whsm">';
        echo '<label>内容</label><textarea name="z"></textarea>';
        echo '<label>备注</label><input name="bz">';
        echo '<button type="submit">保存备忘</button></form></div>';
    }

    private static function cunShe(\PDO $ku): string
    {
        $dong = (string) ($_POST['dong'] ?? '');
        if ($dong === 'mi') {
            $cuo = Men::gaiMi((string) ($_POST['jiu'] ?? ''), (string) ($_POST['mm'] ?? ''), (string) ($_POST['mm2'] ?? ''));
            if ($cuo !== '') {
                return $cuo;
            }
            Men::ji('mi', Men::zh(), '修改了自己的密码');
            Mian::jiHao('密码已修改。');

            return '';
        }
        if ($dong === 'jia') {
            $cuo = Men::jiaZhang((string) ($_POST['zh'] ?? ''), (string) ($_POST['mm'] ?? ''), (string) ($_POST['mm2'] ?? ''));
            if ($cuo !== '') {
                return $cuo;
            }
            Men::ji('jia', (string) ($_POST['zh'] ?? ''), '新增 GM 账号');
            Mian::jiHao('已增加 GM 账号。');

            return '';
        }
        if ($dong === 'fwq') {
            $j = trim((string) ($_POST['j'] ?? ''));
            if (preg_match('/^[A-Za-z0-9_]{1,32}$/', $j) !== 1) {
                return '键只用字母、数字和下划线。';
            }
            $z = (string) ($_POST['z'] ?? '');
            if (strlen($z) > 20000) {
                return '内容太长。';
            }
            $bz = trim((string) ($_POST['bz'] ?? ''));
            Ku::zhi(
                $ku,
                'INSERT INTO gm_fwq (j, z, bz) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE z = VALUES(z), bz = VALUES(bz)',
                [$j, $z, function_exists('mb_substr') ? mb_substr($bz, 0, 80, 'UTF-8') : substr($bz, 0, 80)]
            );
            Men::ji('sz', $j, '保存备忘');
            Mian::jiHao('备忘已保存。');

            return '';
        }

        return '不认识这个操作。';
    }

    private static function qiTa(): void
    {
        $ku = Ku::youxi();
        $yiYong = [];
        foreach (Mu::pei() as $zu) {
            foreach ($zu as $biao => $ming) {
                $yiYong[$biao] = true;
            }
        }
        $yiYong['monster_drop'] = true;
        $biao = Ku::hang($ku, 'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = \'BASE TABLE\' ORDER BY TABLE_NAME');
        $ke = [];
        foreach ($biao as $hang) {
            $ming = (string) $hang['TABLE_NAME'];
            if (isset($yiYong[$ming]) || !Ku::mingHeFa($ming)) {
                continue;
            }
            $lie = [];
            foreach (Ku::lie($ku, $ming) as $col) {
                $lie[] = (string) $col['Field'];
            }
            if (Mu::shiWanJiaBiao($ming, $lie)) {
                continue;
            }
            if (Ku::zhuJian($ku, $ming) === []) {
                continue;
            }
            $ke[$ming] = $ming;
        }
        Biao::xian('qt', $ke, '这里是上面各页没单列、又没有角色号的配置表。玩家数据只在玩家页按一个人查看。删除仍要输入“确认”。');
    }
}

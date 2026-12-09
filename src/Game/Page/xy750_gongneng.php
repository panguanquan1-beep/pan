<?php
/**
 * 参考服「功能」菜单子页（一次做完）。由 xy750.php 按 key 调用。
 * 文案只使用已录到的参考页/文档；未录到的界面保持极简，不另写口号。
 */
include_once __DIR__ . '/../Item/item_view.php';

function gn_back_game($ak = '0')
{
    return iv_link('返回游戏', 2, 0, '', $ak) . "<br/>";
}

function gn_back_up()
{
    return iv_link('返回上级', 750, 'gongneng') . "<br/>";
}

function gn_page_gongneng()
{
    global $wjid;
    echo iv_link('排行', 740, 0) . "|" . iv_link('队伍', 111, 0) . "|" . iv_link('黑名', 750, 'heiming') . "<br/>";
    echo iv_link('国家', 172, 0) . "|" . iv_link('物品', 701, 0) . "|" . iv_link('宠物', 362, 0) . "<br/>";
    echo iv_link('任务', 750, 'renwu') . "|" . iv_link('状态', 11, 0) . "|" . iv_link('退出登录', 750, 'logout') . "<br/>";
    echo iv_link('存储数据', 750, 'cunshu') . "|&nbsp;" . iv_link('显示', 750, 'xianshi') . "<br/>";
    echo iv_link('二级密码：西游乾坤锁', 750, 'qkl') . "<br/>";
    echo iv_link('关闭页面聊天信息显示', 750, 'chat_off') . "<br/>";
    echo iv_link('打开页面聊天信息显示', 750, 'chat_on') . "<br/>";
    if (GongnengSet::rejectsGift((int)$wjid)) {
        echo "物品接受开关：" . iv_link('接受赠送', 750, 'gift_on') . "<br/>";
    } else {
        echo "物品接受开关：" . iv_link('拒收赠送', 750, 'gift_off') . "<br/>";
    }
    echo "=============<br/>";
    echo iv_link('手机号码', 750, 'phone') . "<br/>";
    echo gn_back_game();
}

function gn_page_cunshu()
{
    echo "保存数据成功<br/>";
    echo gn_back_up();
    echo gn_back_game('');
}

function gn_page_xianshi()
{
    global $wjid, $a1;
    $st = GongnengSet::load((int)$wjid);
    $rows = array(
        '图片显示' => '显示图片',
        '公共信息' => '公共信息',
        '国家信息' => '国家信息',
        '私聊信息' => '私聊信息',
        '场景公告' => '游戏公告(场景中)',
        '战斗公告' => '游戏公告(战斗中)',
    );
    echo "<p>";
    foreach ($rows as $key => $label) {
        $on = GongnengSet::isOn($st, $key);
        $txt = $on ? '关闭' : '开启';
        $npc = $on ? ('xs_off_' . $key) : ('xs_on_' . $key);
        echo $label . " " . iv_link($txt, 750, $npc) . "<br/>";
    }
    echo "</p>";
    $keep = ((int)$st['保留发送'] !== 0);
    $mc = (int)$st['信息条数'];
    if ($mc < 1 || $mc > 20) $mc = 3;
    $ls = (int)$st['列表行数'];
    if ($ls < 1 || $ls > 40) $ls = 25;
    $fid = cmd_link(750, 'xs_set');
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
    echo "保留最后发送信息：<select name=\"stay_last_send_msg\">";
    echo "<option value=\"1\"" . ($keep ? " selected=\"selected\"" : "") . ">保留</option>";
    echo "<option value=\"0\"" . (!$keep ? " selected=\"selected\"" : "") . ">不保留</option>";
    echo "</select><br/>";
    echo "显示信息条数(1~20)：<input name=\"msg_count\" type=\"text\" value=\"" . $mc . "\" format=\"*N\" style=\"-wap-input-format:*N\" maxlength=\"2\"/><br/>";
    echo "每页列表行数(1~40)：<input name=\"list_size\" type=\"text\" value=\"" . $ls . "\" format=\"*N\" style=\"-wap-input-format:*N\" maxlength=\"2\"/><br/>";
    echo "<input name=\"submit\" type=\"submit\" title=\"设置\" value=\"设置\"/><input name=\"submit\" type=\"hidden\" title=\"设置\" value=\"设置\"/></form><br/>";
    echo gn_back_up();
    echo gn_back_game('');
}

function gn_do_xs_flag($key, $on)
{
    global $wjid;
    $allow = array('图片显示' => 1, '公共信息' => 1, '国家信息' => 1, '私聊信息' => 1, '场景公告' => 1, '战斗公告' => 1);
    if (!isset($allow[$key])) {
        gn_page_xianshi();
        return;
    }
    GongnengSet::setFlag((int)$wjid, $key, $on ? 1 : 2);
    gn_page_xianshi();
}

function gn_do_xs_set()
{
    global $wjid;
    $keep = isset($_POST['stay_last_send_msg']) ? (int)$_POST['stay_last_send_msg'] : 1;
    if ($keep !== 0) $keep = 1;
    $mc = isset($_POST['msg_count']) ? (int)$_POST['msg_count'] : 3;
    if ($mc < 1) $mc = 1;
    if ($mc > 20) $mc = 20;
    $ls = isset($_POST['list_size']) ? (int)$_POST['list_size'] : 25;
    if ($ls < 1) $ls = 1;
    if ($ls > 40) $ls = 40;
    GongnengSet::setFlag((int)$wjid, '保留发送', $keep);
    GongnengSet::setFlag((int)$wjid, '信息条数', $mc);
    GongnengSet::setFlag((int)$wjid, '列表行数', $ls);
    gn_page_xianshi();
}

function gn_do_chat($on)
{
    global $wjid;
    GongnengSet::setFlag((int)$wjid, '页面聊天', $on ? 1 : 2);
    include __DIR__ . "/xy002.php";
}

function gn_page_gift_result($closed)
{
    echo ($closed ? "已关闭！" : "已打开！") . "<br/>";
    echo gn_back_game('');
    echo iv_link('返回场景', 2, 0) . "<br/>";
}

function gn_do_gift($accept)
{
    global $wjid;
    GongnengSet::setGift((int)$wjid, $accept);
    gn_page_gift_result(!$accept);
}

function gn_page_phone()
{
    global $wjid, $a1;
    $tel = GongnengSet::phone((int)$wjid);
    $fid = cmd_link(750, 'phone_set');
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
    echo "填写你的手机号码<input name=\"telPhone\" type=\"text\" maxlength=\"11\"";
    if ($tel !== '') echo " value=\"" . iv_h($tel) . "\"";
    echo "/><br/>";
    echo "<input name=\"submit\" type=\"submit\" title=\"确定\" value=\"确定\"/><input name=\"submit\" type=\"hidden\" title=\"确定\" value=\"确定\"/></form><br/>";
    echo iv_link('返回', 750, 'gongneng') . "<br/>";
}

function gn_do_phone()
{
    global $wjid;
    $raw = isset($_POST['telPhone']) ? $_POST['telPhone'] : '';
    GongnengSet::setPhone((int)$wjid, $raw);
    gn_page_phone();
}

function gn_page_qkl()
{
    global $wjid, $a1;
    $has = GongnengSet::hasQkl((int)$wjid);
    $fid = cmd_link(750, 'qkl_set');
    echo "西游乾坤锁<br/>";
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
    if ($has) {
        echo "原密码<input name=\"oldpass\" type=\"password\" maxlength=\"30\"/><br/>";
        echo "新密码<input name=\"newpass\" type=\"password\" maxlength=\"30\"/><br/>";
    } else {
        echo "密码<input name=\"newpass\" type=\"password\" maxlength=\"30\"/><br/>";
    }
    echo "<input name=\"submit\" type=\"submit\" title=\"确定\" value=\"确定\"/></form><br/>";
    echo gn_back_up();
    echo gn_back_game('');
}

function gn_do_qkl_set()
{
    global $wjid;
    $has = GongnengSet::hasQkl((int)$wjid);
    $new = isset($_POST['newpass']) ? (string)$_POST['newpass'] : '';
    if ($new === '') {
        gn_page_qkl();
        return;
    }
    if ($has) {
        $old = isset($_POST['oldpass']) ? (string)$_POST['oldpass'] : '';
        if (!GongnengSet::checkQkl((int)$wjid, $old)) {
            gn_page_qkl();
            return;
        }
    }
    GongnengSet::setQkl((int)$wjid, $new);
    unset($new);
    if (isset($_POST['newpass'])) unset($_POST['newpass']);
    if (isset($_POST['oldpass'])) unset($_POST['oldpass']);
    gn_page_gongneng();
}

function gn_page_verify()
{
    global $wjid, $a1;
    $fid = cmd_link(750, 'qkl_v');
    echo "请输入○西游乾坤锁●密码进行验证<br/>";
    echo "<br/>";
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
    echo "乾坤锁密码:<input name=\"qklpass\" type=\"text\" maxlength=\"30\"/><br/>";
    echo "<input name=\"submit\" type=\"submit\" title=\"提交\" value=\"提交\"/></form>";
}

function gn_page_verify_ok()
{
    echo "验证成功！<br/>";
    echo "可以进入游戏了！<br/>";
    echo iv_link('返回游戏', 1, 0) . "<br/>";
    echo iv_link('返回场景', 2, 0) . "<br/>";
}

function gn_do_verify()
{
    global $wjid, $a1;
    $p = isset($_POST['qklpass']) ? (string)$_POST['qklpass'] : '';
    if ($p !== '' && GongnengSet::checkQkl((int)$wjid, $p)) {
        GongnengSet::markVerified((int)$wjid, $a1);
        unset($p);
        if (isset($_POST['qklpass'])) unset($_POST['qklpass']);
        gn_page_verify_ok();
        return;
    }
    unset($p);
    if (isset($_POST['qklpass'])) unset($_POST['qklpass']);
    gn_page_verify();
}

function gn_do_logout()
{
    global $wjid, $a1;
    $pid = (int)$wjid;
    GongnengSet::clearVerified($pid);
    $file = 'ache/' . $pid . '/user.ini';
    if (class_exists('iniFile') && class_exists('DbIniStore') && DbIniStore::fileExists($file)) {
        $iniFile = new iniFile($file);
        $iniFile->updItem('验证信息', array('玩家游戏码' => 'OUT' . mt_rand(100000, 999999) . time()));
    }
    $a1 = '';
    if (function_exists('xy_go_login')) {
        xy_go_login('');
    }
    while (ob_get_level() > 0) { ob_end_clean(); }
    if (!headers_sent()) {
        header('Location: login.php');
        exit;
    }
    echo '<meta http-equiv="refresh" content="0;url=login.php" />';
    echo '<a href="login.php">登录</a>';
    exit;
}

function gn_blacklist($pid)
{
    $pid = (int)$pid;
    $list = array();
    $wjid = $pid;
    include_once dirname(__DIR__) . '/State/hy_ini.php';
    $file = 'ache/' . $pid . '/hy.ini';
    if (!class_exists('iniFile')) return $list;
    $iniFile = new iniFile($file);
    $hyfl = $iniFile->getCategory('好友分类');
    $hyidd = $iniFile->getCategory('序列');
    if (!is_array($hyfl) || !is_array($hyidd)) return $list;
    $ids = array();
    foreach ($hyidd as $k => $v) {
        if ($v === '排序' || $k === '初始') continue;
        $ids[] = $v;
    }
    sort($ids);
    $n = 0;
    foreach ($ids as $seq) {
        $fl = $iniFile->getItem('好友分类', $seq);
        if ((int)$fl !== 2) continue;
        $tid = $iniFile->getItem('好友id', $seq);
        $name = $iniFile->getItem('好友名字', $seq);
        $n++;
        $list[] = array('n' => $n, 'seq' => $seq, 'id' => (int)$tid, 'name' => (string)$name);
    }
    return $list;
}

function gn_page_heiming()
{
    global $wjid;
    $zone = GongnengSet::zone((int)$wjid);
    echo "[黑名单]<br/>";
    foreach (gn_blacklist((int)$wjid) as $row) {
        echo $row['n'] . "." . iv_h($row['name']) . "(" . $zone . "·" . (int)$row['id'] . ") ";
        echo iv_link('留言', 108, $row['id']) . " ";
        echo iv_link('删除', 750, 'hm_del_' . (int)$row['id']) . "<br/>";
    }
    echo iv_link('返回聊天频道', 21, 0) . "<br/>";
    echo gn_back_game('');
}

function gn_do_hm_del($tid)
{
    global $wjid;
    $tid = (int)$tid;
    $pid = (int)$wjid;
    if (xy_is_player_id($tid)) {
        include "./State/hy_ini.php";
        $file = 'ache/' . $pid . '/hy.ini';
        $iniFile = new iniFile($file);
        $xlh = $iniFile->getItem('序列', $tid);
        $fl = $xlh ? (int)$iniFile->getItem('好友分类', $xlh) : 0;
        if ($xlh && $fl === 2) {
            if (!class_exists('PlayerSqlCompat', false)) {
                (static function () {
                    $d = __DIR__;
                    for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                        $p = dirname($d);
                        if ($p === $d) break;
                        $d = $p;
                    }
                    if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
                })();
                class_exists('PlayerSqlCompat');
            }
            include "./Sql/mysql.php";
            $q2 = "hy" . $pid;
            $xlh_e = (int)$xlh;
            PlayerSqlCompat::query("delete from $q2 where id=$xlh_e");
            $iniFile->delItem('序列', $tid);
            $iniFile->delItem('好友id', $xlh);
            $iniFile->delItem('好友分类', $xlh);
            $iniFile->delItem('好友名字', $xlh);
        }
    }
    gn_page_heiming();
}

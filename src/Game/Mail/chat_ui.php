<?php
/**
 * 聊天频道页面排版（对照参考页 081_sys_聊天）。
 * 未录到的子页按最近已录页面（返回聊天频道 / 返回游戏）做最小排版。
 */
class_exists('ChatStore');
include_once dirname(__DIR__) . '/Item/item_view.php';
include_once dirname(__DIR__) . '/Battle/battle_return.php';

function chat_h($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function chat_vip_img($vip)
{
    global $wjid;
    if (!GongnengSet::imagesOn((int)$wjid)) return '';
    $vip = (int)$vip;
    if ($vip < 1) return '';

    if (!class_exists('VipIcon', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipIcon');
}
    return VipIcon::tag($vip);
}

function chat_channel_line($cur)
{
    $items = array(
        'pub' => array('玩家', 21, 0),
        'nation' => array('国家', 23, 0),
        'priv' => array('私聊', 24, 0),
    );
    $bits = array();
    foreach ($items as $k => $it) {
        if ($k === $cur) {
            $bits[] = $it[0];
        } else {
            $bits[] = iv_link($it[0], $it[1], $it[2]);
        }
    }
    echo implode(' ', $bits) . "<br/>\n";
}

function chat_footer()
{
    echo iv_link('查看最近玩家信息', 21, 'recent_p') . "<br/>\n";
    echo iv_link('查看最近系统信息', 21, 'recent_s') . "<br/>\n";
    echo iv_link('留言箱', 21, 'mbox') . "<br/>\n";
    echo br_iv_link('0') . "<br/>\n";
}

function chat_back_links()
{
    echo iv_link('返回聊天频道', 21, 0) . "<br/>\n";
    echo br_iv_link('0') . "<br/>\n";
}

function chat_keep_value($wjid)
{
    if (!GongnengSet::keepLast((int)$wjid)) return '';
    return chat_h(GongnengSet::lastMsg((int)$wjid));
}

function chat_form($page, $npcId, $hint, $extraHtml)
{
    global $wjid, $a1;
    $cmd = cmd_link($page, $npcId);
    $keep = chat_keep_value($wjid);
    echo "<p>[聊天频道]<br/>\n";
    if ($hint !== '') {
        echo $hint . "<br/>\n";
    }
    echo "</p>\n";
    echo '<form action="xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmd . '&&sid=' . chat_h($a1) . '" method="post">' . "\n";
    if ($extraHtml !== '') echo $extraHtml;
    echo '信息内容：<textarea name="msg" maxlength="120" rows="4" cols="20">' . $keep . '</textarea><br/>' . "\n";
    echo '<input name="submit" type="submit" title="发送信息" value="发送信息"/>';
    echo '<input name="submit" type="hidden" title="发送信息" value="发送信息"/>';
    echo "</form><br/>\n";
}

function chat_post_text()
{
    if (isset($_POST['msg'])) return (string)$_POST['msg'];
    if (isset($_POST['wjtoke'])) return (string)$_POST['wjtoke'];
    return '';
}

function chat_posted()
{
    return !empty($_POST['submit']) || (isset($_POST['msg']) && (string)$_POST['msg'] !== '') || (isset($_POST['wjtoke']) && (string)$_POST['wjtoke'] !== '');
}

function chat_page_size($wjid)
{
    $n = GongnengSet::listSize((int)$wjid);
    if ($n >= 1 && $n <= 40) return $n;
    return 20;
}

function chat_fmt_player($row, $tag, $linkPage)
{
    global $wjid, $a1;
    $img = chat_vip_img(isset($row['vip']) ? $row['vip'] : 0);
    $name = chat_h($row['name']);
    $msg = chat_h($row['msg']);
    $pid = (int)$row['id'];
    echo '[' . $tag . ']';
    if ($img !== '') echo $img;
    if ($pid > 0 && (int)$wjid !== $pid && $linkPage > 0) {
        echo iv_link($name, $linkPage, $pid);
    } else {
        echo $name;
    }
    if ($tag === '私聊') {
        echo '对你说：' . $msg;
    } else {
        echo '：' . $msg;
    }
    echo "<br/>\n";
}

function chat_handle_public($wjid)
{
    if (!chat_posted()) return false;
    $text = ChatStore::sanitize(chat_post_text());
    if ($text === '') return false;
    $info = ChatStore::playerInfo((int)$wjid);
    if (empty($info['name'])) return false;
    $saved = ChatStore::addPublic((int)$wjid, $info['name'], $info['vip'], $text);
    if ($saved === false) return false;
    GongnengSet::setLastMsg((int)$wjid, $text);
    // 成功提示按玩家单独保存，主页读取一次后立即清除。
    ChatStore::setPlayerNotice((int)$wjid);
    return true;
}

function chat_handle_nation($wjid)
{
    if (!chat_posted()) return;
    $info = ChatStore::playerInfo((int)$wjid);
    if ((int)$info['bpid'] < 1) {
        echo "你还未加入任何国家！！<br/>\n";
        return;
    }
    $text = ChatStore::sanitize(chat_post_text());
    if ($text === '') return;
    ChatStore::addNation((int)$info['bpid'], (int)$wjid, $info['name'], $info['vip'], $text);
    GongnengSet::setLastMsg((int)$wjid, $text);
}

function chat_handle_private($wjid, $npcc)
{
    if (!chat_posted()) return;
    $toName = '';
    if (isset($_POST['to'])) $toName = trim((string)$_POST['to']);
    $toId = 0;
    if ($toName !== '') {
        $toId = ChatStore::findByName($toName);
    }
    if ($toId < 1 && xy_is_player_id($npcc)) {
        $toId = (int)$npcc;
    }
    $text = ChatStore::sanitize(chat_post_text());
    if ($text === '' || $toId < 1) return;
    $info = ChatStore::playerInfo((int)$wjid);
    $r = ChatStore::addPrivate($toId, (int)$wjid, $info['name'], $info['vip'], $text);
    if ($r === 'blocked') {
        $other = ChatStore::playerInfo($toId);
        $ck = $other['name'] !== '' ? $other['name'] : $toName;
        echo "对不起！" . chat_h($ck) . "已将你拉黑无法发送消息给对方<br/>\n";
        return;
    }
    if ($r === 'ok') {
        GongnengSet::setLastMsg((int)$wjid, $text);
    }
}

function chat_page_public($wjid)
{
    $sent = chat_handle_public($wjid);
    if ($sent) {
        // cmd_link 注册的主页跳转会由 xy.php 在本次请求结束前写入超链接映射。
        global $a1;
        $homeCmd = cmd_link(2, 0);
        $url = 'xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$homeCmd . '&&sid=' . rawurlencode((string)$a1);
        // 不依赖 JavaScript：部分手机浏览器/WebView 不执行旧式页面中的内联脚本，
        // 会造成发送后只看到空白页。主页链接的 cmd 已在本次请求结束时写入 user.ini，
        // 因此用 meta refresh 在响应完成后跳回主页，并保留可手动点击的回退链接。
        echo '<meta http-equiv="refresh" content="0;url=' . chat_h($url) . '" />';
        echo '<p>正在返回游戏……</p>';
        echo '<p><a href="' . chat_h($url) . '">返回游戏</a></p>';
        return;
    }
    echo "<p>[聊天频道]<br/>\n";
    chat_channel_line('pub');
    echo "请输入你要广播的公共聊天内容<br/>\n";
    echo "</p>\n";
    global $a1;
    $cmd = cmd_link(21, 0);
    $keep = chat_keep_value($wjid);
    echo '<form action="xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmd . '&&sid=' . chat_h($a1) . '" method="post">' . "\n";
    echo '信息内容：<textarea name="msg" maxlength="120" rows="4" cols="20">' . $keep . '</textarea><br/>' . "\n";
    echo '<input name="submit" type="submit" title="发送信息" value="发送信息"/>';
    echo '<input name="submit" type="hidden" title="发送信息" value="发送信息"/>';
    echo "</form><br/>\n";
    chat_footer();
}

function chat_page_nation($wjid)
{
    chat_handle_nation($wjid);
    echo "<p>[聊天频道]<br/>\n";
    chat_channel_line('nation');
    echo "请输入你要广播的国家聊天内容<br/>\n";
    echo "</p>\n";
    global $a1;
    $cmd = cmd_link(23, 0);
    $keep = chat_keep_value($wjid);
    echo '<form action="xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmd . '&&sid=' . chat_h($a1) . '" method="post">' . "\n";
    echo '信息内容：<textarea name="msg" maxlength="120" rows="4" cols="20">' . $keep . '</textarea><br/>' . "\n";
    echo '<input name="submit" type="submit" title="发送信息" value="发送信息"/>';
    echo '<input name="submit" type="hidden" title="发送信息" value="发送信息"/>';
    echo "</form><br/>\n";
    chat_footer();
}

function chat_page_private($wjid, $npcc)
{
    chat_handle_private($wjid, $npcc);
    $toName = '';
    if (isset($_POST['to'])) $toName = trim((string)$_POST['to']);
    if ($toName === '' && xy_is_player_id($npcc)) {
        $info = ChatStore::playerInfo((int)$npcc);
        $toName = $info['name'];
    }
    echo "<p>[聊天频道]<br/>\n";
    chat_channel_line('priv');
    echo "</p>\n";
    global $a1;
    $npcForm = xy_is_player_id($npcc) ? (int)$npcc : 0;
    $cmd = cmd_link(24, $npcForm);
    $keep = chat_keep_value($wjid);
    echo '<form action="xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmd . '&&sid=' . chat_h($a1) . '" method="post">' . "\n";
    echo '玩家名字：<input type="text" name="to" value="' . chat_h($toName) . '"/><br/>' . "\n";
    echo '信息内容：<textarea name="msg" maxlength="120" rows="4" cols="20">' . $keep . '</textarea><br/>' . "\n";
    echo '<input name="submit" type="submit" title="发送信息" value="发送信息"/>';
    echo '<input name="submit" type="hidden" title="发送信息" value="发送信息"/>';
    echo "</form><br/>\n";
    chat_footer();
}

function chat_page_recent_player($wjid)
{
    $per = chat_page_size($wjid);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $rows = array();
    foreach (ChatStore::listPublic(0) as $r) {
        $r['tag'] = '公共';
        $r['lp'] = 742;
        $rows[] = $r;
    }
    $info = ChatStore::playerInfo((int)$wjid);
    if ((int)$info['bpid'] >= 1) {
        foreach (ChatStore::listNation((int)$info['bpid'], 0) as $r) {
            $r['tag'] = '国家';
            $r['lp'] = 742;
            $rows[] = $r;
        }
    }
    foreach (ChatStore::listPrivate((int)$wjid, 0) as $r) {
        $r['tag'] = '私聊';
        $r['lp'] = 108;
        $rows[] = $r;
    }
    usort($rows, 'chat_sort_time_desc');
    $total = count($rows);
    $pages = max(1, (int)ceil($total / $per));
    if ($page > $pages) $page = $pages;
    $slice = array_slice($rows, ($page - 1) * $per, $per);
    echo "<p>[查看最近玩家信息]<br/>\n";
    foreach ($slice as $r) {
        chat_fmt_player($r, $r['tag'], $r['lp']);
    }
    if ($pages > 1) {
        if ($page > 1) echo iv_link('上一页', 21, 'recent_p', '&&page=' . ($page - 1)) . ' ';
        if ($page < $pages) echo iv_link('下一页', 21, 'recent_p', '&&page=' . ($page + 1));
        echo "<br/>\n";
    }
    echo "</p>\n";
    chat_back_links();
}

function chat_sort_time_desc($a, $b)
{
    $ta = isset($a['time']) ? (int)$a['time'] : 0;
    $tb = isset($b['time']) ? (int)$b['time'] : 0;
    if ($ta === $tb) return 0;
    return ($ta > $tb) ? -1 : 1;
}

function chat_page_recent_sys($wjid)
{
    $per = chat_page_size($wjid);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $rows = ChatStore::listSys(0);
    $total = count($rows);
    $pages = max(1, (int)ceil($total / $per));
    if ($page > $pages) $page = $pages;
    $slice = array_slice($rows, ($page - 1) * $per, $per);
    echo "<p>[查看最近系统信息]<br/>\n";
    foreach ($slice as $r) {
        if ($r['hm'] !== '') echo '[' . chat_h($r['hm']) . '] ';
        echo $r['html'] . "<br/>\n";
    }
    if ($pages > 1) {
        if ($page > 1) echo iv_link('上一页', 21, 'recent_s', '&&page=' . ($page - 1)) . ' ';
        if ($page < $pages) echo iv_link('下一页', 21, 'recent_s', '&&page=' . ($page + 1));
        echo "<br/>\n";
    }
    echo "</p>\n";
    chat_back_links();
}

function chat_page_mailbox($wjid)
{
    $per = chat_page_size($wjid);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $rows = ChatStore::listPrivate((int)$wjid, 0);
    $total = count($rows);
    $pages = max(1, (int)ceil($total / $per));
    if ($page > $pages) $page = $pages;
    $slice = array_slice($rows, ($page - 1) * $per, $per);
    echo "<p>[留言箱]<br/>\n";
    $n = ($page - 1) * $per;
    foreach ($slice as $r) {
        $n++;
        echo $n . '.';
        $img = chat_vip_img(isset($r['vip']) ? $r['vip'] : 0);
        if ($img !== '') echo $img;
        echo chat_h($r['name']) . '：' . chat_h($r['msg']) . ' ';
        if ((int)$r['id'] > 0) echo iv_link('留言', 108, (int)$r['id']);
        echo "<br/>\n";
    }
    if ($pages > 1) {
        if ($page > 1) echo iv_link('上一页', 21, 'mbox', '&&page=' . ($page - 1)) . ' ';
        if ($page < $pages) echo iv_link('下一页', 21, 'mbox', '&&page=' . ($page + 1));
        echo "<br/>\n";
    }
    echo "</p>\n";
    chat_back_links();
}

function chat_scene_public_nation($wjid, $st, $limit, &$shown)
{
    if ($shown >= $limit) return;
    $allowPublic = GongnengSet::isOn($st, '公共信息');
    $allowNation = GongnengSet::isOn($st, '国家信息');
    if (!$allowPublic && !$allowNation) return;

    // 主页使用独立未读队列，不读取30分钟聊天历史。
    // 队列只在本次主页真正显示时消费，刷新不会重复；非主页期间收到的消息一直等到返回主页。
    $rows = ChatStore::consumePlayerChatFeed((int)$wjid, $allowPublic, $allowNation, (int)$limit - (int)$shown);
    foreach ($rows as $r) {
        if ($shown >= $limit) break;
        $tag = ($r['channel'] === 'nation') ? '国家' : '公共';
        chat_fmt_player($r, $tag, 742);
        $shown++;
    }
}

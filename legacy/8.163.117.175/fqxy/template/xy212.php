<?php
require_once __DIR__ . '/../../lib/Marriage.php';
include_once("./core/page_bootstrap.php");
include_once("./core/helpers.php");

$marriageMsg = '';
if (page_lock()) {
    if (isset($_POST['submit'])) {
        $to = isset($_POST['sl']) ? preg_replace('/\D/', '', (string)$_POST['sl']) : '';
        $word = isset($_POST['jdqg']) ? trim((string)$_POST['jdqg']) : '';
        if ($word === '') $word = '愿与你结为伴侣，携手同行。';
        if (function_exists('mb_substr')) $word = mb_substr($word, 0, 120, 'UTF-8');
        else $word = substr($word, 0, 120);
        $word = strip_tags($word);
        $res = Marriage::propose((int)$wjid, (int)$to, $word);
        $marriageMsg = $res['msg'];
    }

    $me = Marriage::player((int)$wjid);
    $incoming = Marriage::pendingFor((int)$wjid);
    $outgoing = Marriage::pendingOut((int)$wjid);
    $spouseId = $me ? (int)$me['spouse_id'] : 0;
    $spouseName = $me ? (string)$me['spouse_name'] : '';

    echo "[招亲大使 - 婚姻登记]<br/>";
    if ($marriageMsg !== '') echo "<font color=red>" . htmlspecialchars($marriageMsg, ENT_QUOTES, 'UTF-8') . "</font><br/>";
    echo "----------<br/>";

    if ($spouseId > 0) {
        echo "你目前的婚姻状态：<font color=green>已婚</font><br/>";
        echo "伴侣：" . htmlspecialchars($spouseName !== '' ? $spouseName : '未知', ENT_QUOTES, 'UTF-8') . "<br/>";
        echo "婚戒、婚链装备格已开放，可在“我的装备”中佩戴。<br/>";
        echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(709, 0) . "&&sid={$a1}'><font color=blue>我的装备</font></a><br/>";
        echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(216, 0) . "&&sid={$a1}'><font color=blue>我要离婚</font></a><br/>";
    } else {
        echo "你目前是单身，只能向异性玩家求婚；双方都必须是单身状态。<br/>";
        $__proposeCmd = cmd_link(212, 0);
        echo "<form action='xy.php?uid={$wjid}&&cmd={$__proposeCmd}&&sid={$a1}' method='POST'>";
        echo "求婚宣言：<input type='text' name='jdqg' maxlength='120' placeholder='请输入你的求婚宣言' /><br/>";
        echo "对方玩家ID（8位）：<input type='tel' name='sl' maxlength='8' placeholder='例如 10000044' onkeyup=\"this.value=this.value.replace(/\\D/g,'')\" /><br/>";
        echo "<input type='submit' name='submit' value='发送求婚' /><br/>";
        echo "</form>";
    }

    if ($incoming) {
        echo "----------<br/><font color=black>收到的求婚：</font><br/>";
        foreach ($incoming as $p) {
            echo htmlspecialchars($p['from_name'] !== null ? $p['from_name'] : ('玩家' . $p['from_id']), ENT_QUOTES, 'UTF-8') . "：";
            echo htmlspecialchars($p['message'], ENT_QUOTES, 'UTF-8') . "<br/>";
            echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(214, (int)$p['id']) . "&&sid={$a1}'><font color=blue>接受</font></a> | ";
            echo "<a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(215, (int)$p['id']) . "&&sid={$a1}'><font color=blue>拒绝</font></a><br/>";
        }
    }

    if ($outgoing) {
        echo "----------<br/><font color=black>我发出的求婚（等待回应）：</font><br/>";
        foreach ($outgoing as $p) {
            echo htmlspecialchars($p['to_name'] !== null ? $p['to_name'] : ('玩家' . $p['to_id']), ENT_QUOTES, 'UTF-8') . "：";
            echo htmlspecialchars($p['message'], ENT_QUOTES, 'UTF-8') . "<br/>";
        }
    }

    echo "----------<br/><a href='xy.php?uid={$wjid}&&cmd=" . cmd_link(2, 0) . "&&sid={$a1}'><font color=blue>返回游戏</font></a><br/>";
    page_unlock();
}
?>

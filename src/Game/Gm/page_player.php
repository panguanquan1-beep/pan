<?php
$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($gmPost && isset($_POST['act']) && $gmDb) {
    $act = (string)$_POST['act'];
    $target = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if (empty($_POST['yes'])) {
        echo '<p class="bad">请先勾上确认。</p>';
    } elseif ($act === 'give') {
        $wen = GmOffice::give($gmDb, $target, $_POST);
        $good = strpos($wen, '已发') === 0 || strpos($wen, '已给') === 0;
        echo '<p class="' . ($good ? 'ok' : 'bad') . '">' . gm_h($wen) . '</p>';
        if ($good) {
            gm_token_spend();
        }
        $pid = $target;
    } elseif ($act === 'punish') {
        $wen = GmOffice::punish($gmDb, $target, isset($_POST['penalty']) ? (string)$_POST['penalty'] : '');
        $good = strpos($wen, '已对') === 0;
        echo '<p class="' . ($good ? 'ok' : 'bad') . '">' . gm_h($wen) . '</p>';
        if ($good) {
            gm_token_spend();
        }
        $pid = $target;
    } elseif ($act === 'home') {
        $wen = GmOffice::sendHome($gmDb, $target);
        $good = strpos($wen, '已送到') === 0;
        echo '<p class="' . ($good ? 'ok' : 'bad') . '">' . gm_h($wen) . '</p>';
        if ($good) {
            gm_token_spend();
        }
        $pid = $target;
    }
}
?>
<div class="card">
<h2 style="margin:0;font-size:18px">查玩家</h2>
<form method="get" action="gm.php">
<input type="hidden" name="page" value="player">
<label>角色名、角色编号或靓号</label>
<input type="text" name="q" value="<?php echo gm_h($q); ?>" placeholder="例如：花果山">
<button type="submit">查找</button>
</form>
<?php
if ($q !== '' && $gmDb) {
    $list = GmOffice::findPlayers($gmDb, $q);
    if (!$list) {
        echo '<p class="muted">没有找到。</p>';
    }
    foreach ($list as $row) {
        $sex = (int)$row['sex'] === 1 ? '男' : ((int)$row['sex'] === 2 ? '女' : '');
        echo '<a class="hit" href="' . gm_h(gm_url('player', 'id=' . (int)$row['wjid'])) . '">'
            . gm_h($row['username']) . ' · ' . (int)$row['dj'] . '级'
            . ($sex !== '' ? ' · ' . $sex : '')
            . ' · 编号 ' . (int)$row['wjid'] . '</a>';
    }
}
?>
</div>
<?php
if ($pid > 0 && $gmDb) {
    $who = GmOffice::player($gmDb, $pid);
    if (!$who) {
        echo '<div class="card"><p class="bad">没有这个玩家。</p></div>';
    } else {
        $sex = (int)$who['sex'] === 1 ? '男' : ((int)$who['sex'] === 2 ? '女' : '未填');
        echo '<div class="card"><h2 style="margin:0;font-size:18px">' . gm_h($who['username']) . '</h2>';
        echo '<p class="muted">编号 ' . (int)$who['wjid'] . ' · ' . (int)$who['dj'] . '级 · ' . $sex . '</p>';
        echo '<p>银两 ' . gm_h($who['silver']) . ' · 西游币 ' . gm_h($who['coin']) . '</p>';
        echo '<p class="muted">现在在' . gm_h($who['where']) . '</p>';
        if (!empty($who['penalties'])) {
            foreach ($who['penalties'] as $pen) {
                echo '<p>' . gm_h(GmOffice::penaltyText($pen)) . '</p>';
            }
        } else {
            echo '<p class="muted">当前没有禁言或封号。</p>';
        }
        echo '</div>';
        $token = gm_h(gm_token());
        $action = gm_h(gm_url('player', 'id=' . (int)$who['wjid']));
        echo '<div class="card"><h2 style="margin:0;font-size:18px">发放</h2>';
        echo '<p class="muted">物品按全名发，例如〖金豆〗。银两、经验、西游币只增加，不扣。数量可以写 10 或 5万。</p>';
        echo '<form method="post" action="' . $action . '">';
        echo '<input type="hidden" name="desk_token" value="' . $token . '"><input type="hidden" name="id" value="' . (int)$who['wjid'] . '">';
        echo '<label>发什么</label><select name="what"><option value="item">物品</option><option value="silver">银两</option><option value="exp">经验</option><option value="coin">西游币</option></select>';
        echo '<label>物品名字（发银两、经验、西游币时不用填）</label><input type="text" name="item_name">';
        echo '<label>数量</label><input type="text" name="amount" value="1" placeholder="例如 5万">';
        echo '<label><input type="checkbox" name="yes" value="1"> 确定发给这个玩家</label>';
        echo '<button type="submit" name="act" value="give">发放</button></form></div>';

        echo '<div class="card"><h2 style="margin:0;font-size:18px">人卡在地图里</h2>';
        echo '<p class="muted">送到长安十字街头。天牢里的人不送，避免把关着的人放出来。</p>';
        echo '<form method="post" action="' . $action . '">';
        echo '<input type="hidden" name="desk_token" value="' . $token . '"><input type="hidden" name="id" value="' . (int)$who['wjid'] . '">';
        echo '<label><input type="checkbox" name="yes" value="1"> 确定送到长安十字街头</label>';
        echo '<button type="submit" name="act" value="home">送过去</button></form></div>';

        echo '<div class="card"><h2 style="margin:0;font-size:18px">禁言和封号</h2>';
        echo '<p class="muted">对方重新进入游戏后生效。再选一次新的时长，会换掉原来的处罚。</p>';
        echo '<form method="post" action="' . $action . '">';
        echo '<input type="hidden" name="desk_token" value="' . $token . '"><input type="hidden" name="id" value="' . (int)$who['wjid'] . '">';
        echo '<label>处罚</label><select name="penalty">';
        $opts = array(
            'mute30' => '禁言 30 分钟',
            'mute2h' => '禁言 2 小时',
            'mute1d' => '禁言 1 天',
            'mute7d' => '禁言 7 天',
            'muteever' => '永久禁言',
            'mutelift' => '解除禁言',
            'ban1d' => '封号 1 天',
            'ban7d' => '封号 7 天',
            'ban30d' => '封号 30 天',
            'banever' => '永久封号',
            'banlift' => '解除封号',
        );
        foreach ($opts as $key => $label) {
            echo '<option value="' . gm_h($key) . '">' . gm_h($label) . '</option>';
        }
        echo '</select><label><input type="checkbox" name="yes" value="1"> 确定对这个玩家执行</label>';
        echo '<button type="submit" name="act" value="punish">执行</button></form></div>';
    }
}

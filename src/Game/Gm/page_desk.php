<?php
if (!class_exists('GmDesk', false)) {
    class_exists('GmDesk');
}
function desk_val($key, $default)
{
    $act = isset($_POST['act']) ? (string)$_POST['act'] : '';
    if ($act !== '' && $act !== 'save' && $act !== 'pick') {
        return $default;
    }
    if (isset($_POST[$key])) {
        return (string)$_POST[$key];
    }
    return $default;
}
function desk_pick($kind, $postedId, $rows)
{
    echo '<div style="margin:6px 0 10px 8px">';
    if (!$rows) {
        echo '<span class="muted">没有找到。换一个更短的名字再查。</span><br>';
        echo '</div>';
        return;
    }
    $name = $kind === 'monster' ? 'monster_id' : ($kind === 'npc' ? 'npc_id' : ($kind === 'turn' ? 'turnin_id' : 'bonus_id'));
    foreach ($rows as $row) {
        $id = (int)$row['id'];
        $checked = ((int)$postedId === $id || (count($rows) === 1 && (int)$postedId === 0)) ? ' checked' : '';
        $extra = '';
        if (isset($row['lv']) && (int)$row['lv'] > 0) {
            $extra .= '，' . (int)$row['lv'] . '级';
        }
        if (!empty($row['dian'])) {
            $extra .= '，地图 ' . $row['dian'];
        }
        echo '<label><input type="radio" name="' . $name . '" value="' . $id . '"' . $checked . '> '
            . gm_h($row['name']) . '（编号 ' . $id . $extra . '）</label>';
    }
    echo '</div>';
}

$showFind = false;
if ($gmDb) {
    GmDesk::ensure($gmDb);
}
if ($gmPost && $gmDb && isset($_POST['act'])) {
    $act = (string)$_POST['act'];
    if ($act === 'pick') {
        $showFind = true;
    } elseif ($act === 'save') {
        $plan = GmDesk::plan($gmDb, $_POST);
        if (empty($plan['ok'])) {
            echo '<p class="bad">' . gm_h($plan['cuo']) . '</p>';
            $showFind = true;
        } else {
            $wrote = GmDesk::commit($gmDb, $plan);
            $clean = !empty($wrote['ok']);
            if ($clean) {
                foreach ($wrote['lines'] as $line) {
                    if (strpos($line, '没写') !== false || strpos($line, '没有空位') !== false || strpos($line, '没建') !== false) {
                        $clean = false;
                    }
                    echo '<p class="ok">' . gm_h($line) . '</p>';
                }
            } else {
                echo '<p class="bad">' . gm_h(isset($wrote['lines'][0]) ? $wrote['lines'][0] : '没有写入。') . '</p>';
            }
            if ($clean) {
                gm_token_spend();
                $_POST = array();
            }
        }
    } elseif ($act === 'drop_save' || $act === 'drop_del' || $act === 'quest_tune' || $act === 'quest_off' || $act === 'quest_on') {
        if ($act === 'drop_del' && empty($_POST['yes_del'])) {
            echo '<p class="bad">删除掉落要先勾上「确定删除」。</p>';
        } else {
            if ($act === 'drop_save') {
                $wen = GmDesk::updateOwnDrop($gmDb, isset($_POST['monster_id']) ? $_POST['monster_id'] : 0, isset($_POST['item_id']) ? $_POST['item_id'] : 0, isset($_POST['pct']) ? $_POST['pct'] : 30, isset($_POST['drop_qty']) ? $_POST['drop_qty'] : 1);
            } elseif ($act === 'drop_del') {
                $wen = GmDesk::removeOwnDrop($gmDb, isset($_POST['monster_id']) ? $_POST['monster_id'] : 0, isset($_POST['item_id']) ? $_POST['item_id'] : 0);
            } elseif ($act === 'quest_tune') {
                $wen = GmDesk::tuneQuest($gmDb, isset($_POST['quest_id']) ? $_POST['quest_id'] : 0, $_POST);
            } else {
                $wen = GmDesk::shelfQuest($gmDb, isset($_POST['quest_id']) ? $_POST['quest_id'] : 0, $act === 'quest_off');
            }
            $bad = strpos($wen, '没') === 0 || strpos($wen, '只能') === 0 || strpos($wen, '这是原来') === 0;
            echo '<p class="' . ($bad ? 'bad' : 'ok') . '">' . gm_h($wen) . '</p>';
            if (!$bad) {
                gm_token_spend();
            }
        }
    }
}
$cha = isset($_GET['cha']) ? trim((string)$_GET['cha']) : '';
$back = gm_url('desk', '');
$token = gm_token();
?>
<div class="card">
<h2 style="margin:0;font-size:18px">新增任务、物品、掉落</h2>
<p class="muted">物品名字必填。填了怪物就挂掉落，填了接任务的人就建收集任务。原来就有的掉落不会被改掉。</p>
<form method="post" action="<?php echo gm_h($back); ?>">
<input type="hidden" name="desk_token" value="<?php echo gm_h($token); ?>">
<label>物品名字</label>
<input type="text" name="item_name" value="<?php echo gm_h(desk_val('item_name', '')); ?>" placeholder="例如：鼠尾">
<label>物品说明（不填则写：任务物品请勿丢弃!）</label>
<input type="text" name="item_desc" value="<?php echo gm_h(desk_val('item_desc', '')); ?>">
<label>从哪只怪掉（不填则不挂掉落）</label>
<input type="text" name="monster_q" value="<?php echo gm_h(desk_val('monster_q', '')); ?>" placeholder="例如：大老鼠">
<label>掉落几率（1到100）</label>
<input type="number" name="pct" min="1" max="100" value="<?php echo gm_h(desk_val('pct', '30')); ?>">
<label>每次掉几个</label>
<input type="number" name="drop_qty" min="1" max="20" value="<?php echo gm_h(desk_val('drop_qty', '1')); ?>">
<label>任务名字（不填则用「收集+物品名」）</label>
<input type="text" name="quest_name" value="<?php echo gm_h(desk_val('quest_name', '')); ?>">
<label>找谁接任务（地图上的 NPC，不填则不建任务）</label>
<input type="text" name="npc_q" value="<?php echo gm_h(desk_val('npc_q', '')); ?>" placeholder="例如：店小二">
<label>找谁交任务（不填则交给同一个人）</label>
<input type="text" name="turnin_q" value="<?php echo gm_h(desk_val('turnin_q', '')); ?>">
<label>要收集几个</label>
<input type="number" name="need" min="1" max="999" value="<?php echo gm_h(desk_val('need', '10')); ?>">
<label>几级能接</label>
<input type="number" name="level" min="1" max="200" value="<?php echo gm_h(desk_val('level', '1')); ?>">
<label>任务种类</label>
<select name="kind">
<?php
$kindNow = desk_val('kind', '支线');
foreach (array('支线', '每日', '赏金') as $kind) {
    echo '<option value="' . gm_h($kind) . '"' . ($kindNow === $kind ? ' selected' : '') . '>' . gm_h($kind) . '</option>';
}
?>
</select>
<p class="muted">支线和赏金每人一次。每日交完后第二天才能再接。</p>
<label>奖励经验（可写 5000 或 5万）</label>
<input type="text" name="exp" value="<?php echo gm_h(desk_val('exp', '5000')); ?>">
<label>奖励银两</label>
<input type="text" name="silver" value="<?php echo gm_h(desk_val('silver', '2000')); ?>">
<label>额外奖励（已有物品名，可空）</label>
<input type="text" name="bonus_q" value="<?php echo gm_h(desk_val('bonus_q', '')); ?>">
<label>额外奖励几个</label>
<input type="number" name="bonus_qty" min="1" max="99" value="<?php echo gm_h(desk_val('bonus_qty', '1')); ?>">
<?php
if ($showFind && $gmDb) {
    echo '<h3>请点选，再点新增</h3>';
    $finds = array(
        array('怪物', 'monster', 'monster_q', 'monster_id'),
        array('接任务的人', 'npc', 'npc_q', 'npc_id'),
        array('交任务的人', 'turn', 'turnin_q', 'turnin_id'),
        array('额外奖励', 'item', 'bonus_q', 'bonus_id'),
    );
    foreach ($finds as $find) {
        $fq = isset($_POST[$find[2]]) ? trim((string)$_POST[$find[2]]) : '';
        if ($fq === '') {
            continue;
        }
        echo gm_h($find[0]) . '<br>';
        desk_pick($find[1], isset($_POST[$find[3]]) ? (int)$_POST[$find[3]] : 0, GmDesk::search($gmDb, $find[1] === 'turn' ? 'npc' : $find[1], $fq, 12));
    }
}
?>
<button class="ghost" type="submit" name="act" value="pick">先查找</button>
<button type="submit" name="act" value="save">确认新增</button>
</form>
</div>

<div class="card">
<h2 style="margin:0;font-size:18px">查看现有掉落</h2>
<form method="get" action="gm.php">
<input type="hidden" name="page" value="desk">
<label>怪物名或物品名</label>
<input type="text" name="cha" value="<?php echo gm_h($cha); ?>" placeholder="例如：大老鼠">
<button type="submit">查看</button>
</form>
<?php
if ($cha !== '' && $gmDb) {
    $drops = GmDesk::dropsOfMonster($gmDb, $cha);
    if (!$drops) {
        echo '<p class="muted">没有查到相关掉落。</p>';
    } else {
        echo '<p>';
        foreach ($drops as $row) {
            $den = (int)$row['chance_den'] > 0 ? (int)$row['chance_den'] : 1;
            $pct = (int)round((int)$row['chance_num'] * 100 / $den);
            echo gm_h($row['monster_name']) . ' 掉 ' . gm_h($row['item_name']) . ' x' . (int)$row['qty'] . '，约 ' . $pct . '%<br>';
        }
        echo '</p>';
    }
    $quests = GmDesk::questsLike($gmDb, $cha);
    if ($quests) {
        echo '<p>同名任务：<br>';
        foreach ($quests as $row) {
            echo gm_h($row['kind']) . ' ' . gm_h($row['name']) . '（编号 ' . (int)$row['id'] . '，' . (int)$row['min_level'] . '级，数量 ' . (int)$row['goal_qty'] . '）<br>';
        }
        echo '</p>';
    }
}
?>
</div>
<?php
if ($gmDb) {
    $recent = GmDesk::recent($gmDb);
    echo '<div class="card"><h2 style="margin:0;font-size:18px">这个页面加过的</h2>';
    if (!$recent) {
        echo '<p class="muted">还没有。新增成功后可以在这里改几率或下架。</p>';
    }
    foreach ($recent as $row) {
        if ($row['kind'] !== 'drop' && $row['kind'] !== 'quest' && $row['kind'] !== 'item') {
            continue;
        }
        echo '<div style="border-top:1px solid #f0e8da;padding-top:8px;margin-top:8px">';
        echo '<b>' . gm_h($row['title']) . '</b><br><span class="muted">' . gm_h($row['created_at']) . '</span>';
        if ($row['kind'] === 'drop' && $row['chance_den'] !== null) {
            $den = (int)$row['chance_den'] > 0 ? (int)$row['chance_den'] : 1;
            $pct = (int)round((int)$row['chance_num'] * 100 / $den);
            echo '<form method="post" action="' . gm_h($back) . '">';
            echo '<input type="hidden" name="desk_token" value="' . gm_h($token) . '">';
            echo '<input type="hidden" name="monster_id" value="' . (int)$row['ref_a'] . '">';
            echo '<input type="hidden" name="item_id" value="' . (int)$row['ref_b'] . '">';
            echo '<label>几率</label><input type="number" name="pct" min="1" max="100" value="' . $pct . '">';
            echo '<label>每次几个</label><input type="number" name="drop_qty" min="1" max="20" value="' . (int)$row['qty'] . '">';
            echo '<button type="submit" name="act" value="drop_save">保存掉落</button>';
            echo '<label><input type="checkbox" name="yes_del" value="1"> 确定删除</label>';
            echo '<button class="ghost" type="submit" name="act" value="drop_del">删除这条掉落</button>';
            echo '</form>';
        } elseif ($row['kind'] === 'drop') {
            echo '<p class="muted">这条掉落已经不在了。</p>';
        }
        if ($row['kind'] === 'quest' && $row['min_level'] !== null) {
            $off = (int)$row['min_level'] >= 9999;
            echo '<form method="post" action="' . gm_h($back) . '">';
            echo '<input type="hidden" name="desk_token" value="' . gm_h($token) . '">';
            echo '<input type="hidden" name="quest_id" value="' . (int)$row['ref_a'] . '">';
            if ($off) {
                echo '<p>当前已下架。</p>';
                echo '<button type="submit" name="act" value="quest_on">重新上架</button>';
            } else {
                echo '<label>几级能接</label><input type="number" name="level" min="1" max="200" value="' . (int)$row['min_level'] . '">';
                echo '<label>收集几个</label><input type="number" name="need" min="1" max="999" value="' . (int)$row['goal_qty'] . '">';
                echo '<label>奖励经验</label><input type="text" name="exp" value="' . gm_h($row['reward_exp']) . '">';
                echo '<label>奖励银两</label><input type="text" name="silver" value="' . gm_h($row['reward_silver']) . '">';
                echo '<button type="submit" name="act" value="quest_tune">保存任务</button>';
                echo '<button class="ghost" type="submit" name="act" value="quest_off">下架</button>';
            }
            echo '</form>';
        }
        echo '</div>';
    }
    echo '</div>';
}

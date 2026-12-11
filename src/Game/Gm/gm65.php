<?php
/**
 * 新增任务、物品、掉落。须从 gm.php 进入。PHP 5.6。
 */
if (!defined('XY_GM_ROUTER_AUTH') || XY_GM_ROUTER_AUTH !== true) {
    header('HTTP/1.1 403 Forbidden');
    exit('请从GM管理平台进入。');
}
if (!class_exists('GmDesk', false)) {
    class_exists('GmDesk');
}
if (!class_exists('ItemDb', false)) {
    class_exists('ItemDb');
}

function desk_h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function desk_token()
{
    if (empty($_SESSION['gm_desk_token'])) {
        if (function_exists('openssl_random_pseudo_bytes')) {
            $_SESSION['gm_desk_token'] = bin2hex(openssl_random_pseudo_bytes(16));
        } else {
            $_SESSION['gm_desk_token'] = md5(uniqid((string)mt_rand(), true));
        }
    }
    return $_SESSION['gm_desk_token'];
}
function desk_same_site()
{
    if (empty($_SERVER['HTTP_SEC_FETCH_SITE'])) {
        return true;
    }
    $site = (string)$_SERVER['HTTP_SEC_FETCH_SITE'];
    return $site === 'same-origin' || $site === 'none';
}
function desk_back()
{
    global $wjiddd, $password;
    $url = 'gm.php?gid=65';
    if (isset($wjiddd) && isset($password) && (string)$password !== '') {
        $url .= '&wjid=' . rawurlencode((string)$wjiddd) . '&pass=' . rawurlencode((string)$password);
    }
    return $url;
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
function desk_note($wen)
{
    global $deskOk, $deskBad;
    $wen = (string)$wen;
    if (strpos($wen, '没') === 0 || strpos($wen, '只能') === 0 || strpos($wen, '这是原来') === 0) {
        $deskBad = $wen;
        return;
    }
    $deskOk[] = $wen;
}
function desk_pick($kind, $postedId, $rows)
{
    echo '<div style="margin:6px 0 10px 12px">';
    if (!$rows) {
        echo '没有找到。换一个更短的名字再查。<br>';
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
            . desk_h($row['name']) . '（编号 ' . $id . $extra . '）</label><br>';
    }
    echo '</div>';
}

$deskDb = class_exists('ItemDb', false) ? ItemDb::conn() : null;
$deskOk = array();
$deskBad = '';
$showFind = false;
if (!$deskDb) {
    $deskBad = '数据库没连上，现在不能新增。';
} else {
    $deskDb->set_charset('utf8mb4');
    GmDesk::ensure($deskDb);
}

if ($deskDb && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!desk_same_site()) {
        $deskBad = '这次提交被拦下了，请从本页重新操作。';
    } elseif (empty($_POST['desk_token']) || empty($_SESSION['gm_desk_token']) || $_POST['desk_token'] !== $_SESSION['gm_desk_token']) {
        if (!empty($_POST['desk_token']) && !empty($_SESSION['gm_desk_used']) && $_POST['desk_token'] === $_SESSION['gm_desk_used']) {
            $deskBad = '刚才已经保存过了，没有重复新增。';
        } else {
            $deskBad = '页面已过期，请再点一次。';
        }
    } else {
        $act = isset($_POST['act']) ? (string)$_POST['act'] : '';
        if ($act === 'pick') {
            $showFind = true;
        } elseif ($act === 'save') {
            $plan = GmDesk::plan($deskDb, $_POST);
            if (empty($plan['ok'])) {
                $deskBad = $plan['cuo'];
                $showFind = true;
            } else {
                $wrote = GmDesk::commit($deskDb, $plan);
                if (empty($wrote['ok'])) {
                    $deskBad = isset($wrote['lines'][0]) ? $wrote['lines'][0] : '没有写入。';
                } else {
                    $deskOk = $wrote['lines'];
                    $clean = true;
                    foreach ($wrote['lines'] as $line) {
                        if (strpos($line, '没写') !== false || strpos($line, '没有空位') !== false || strpos($line, '没建') !== false) {
                            $clean = false;
                        }
                    }
                    if ($clean) {
                        $_SESSION['gm_desk_used'] = $_SESSION['gm_desk_token'];
                        $_SESSION['gm_desk_token'] = '';
                        $_POST = array();
                    }
                }
            }
        } elseif ($act === 'drop_save') {
            desk_note(GmDesk::updateOwnDrop($deskDb, isset($_POST['monster_id']) ? $_POST['monster_id'] : 0, isset($_POST['item_id']) ? $_POST['item_id'] : 0, isset($_POST['pct']) ? $_POST['pct'] : 30, isset($_POST['drop_qty']) ? $_POST['drop_qty'] : 1));
        } elseif ($act === 'drop_del') {
            if (empty($_POST['yes_del'])) {
                $deskBad = '删除掉落要先勾上「确定删除」。';
            } else {
                desk_note(GmDesk::removeOwnDrop($deskDb, isset($_POST['monster_id']) ? $_POST['monster_id'] : 0, isset($_POST['item_id']) ? $_POST['item_id'] : 0));
            }
        } elseif ($act === 'quest_tune') {
            desk_note(GmDesk::tuneQuest($deskDb, isset($_POST['quest_id']) ? $_POST['quest_id'] : 0, $_POST));
        } elseif ($act === 'quest_off' || $act === 'quest_on') {
            desk_note(GmDesk::shelfQuest($deskDb, isset($_POST['quest_id']) ? $_POST['quest_id'] : 0, $act === 'quest_off'));
        }
    }
}

$cha = isset($_GET['cha']) ? trim((string)$_GET['cha']) : '';
$back = desk_back();
$token = desk_token();
?>
<style>
.desk { max-width: 460px; font-size: 16px; line-height: 1.45; }
.desk label { display: block; margin-top: 8px; }
.desk input[type=text], .desk input[type=number], .desk select { width: 100%; box-sizing: border-box; font-size: 16px; padding: 6px; }
.desk button { font-size: 16px; padding: 8px 14px; margin: 8px 8px 0 0; }
.desk .hint { color: #444; font-size: 14px; }
</style>
<div class="desk">
<p><a href="gm.php?gid=1<?php echo (isset($wjiddd) && isset($password)) ? '&wjid=' . rawurlencode((string)$wjiddd) . '&pass=' . rawurlencode((string)$password) : ''; ?>">返回GM首页</a></p>
<h3>新增任务、物品、掉落</h3>
<p class="hint">物品名字必填。填了怪物就挂掉落，填了接任务的人就建收集任务。两项都填，玩家就能去 NPC 接任务、打怪捡东西、再回去交。原来就有的掉落不会被改掉。</p>
<?php
if ($deskBad !== '') {
    echo '<p style="color:#a40000">' . desk_h($deskBad) . '</p>';
}
foreach ($deskOk as $line) {
    if ($line !== '') {
        echo '<p style="color:#0a7a28">' . desk_h($line) . '</p>';
    }
}
?>
<form method="post" action="<?php echo desk_h($back); ?>">
<input type="hidden" name="desk_token" value="<?php echo desk_h($token); ?>">
<label>物品名字</label>
<input type="text" name="item_name" value="<?php echo desk_h(desk_val('item_name', '')); ?>" placeholder="例如：鼠尾">
<label>物品说明（不填则写：任务物品请勿丢弃!）</label>
<input type="text" name="item_desc" value="<?php echo desk_h(desk_val('item_desc', '')); ?>">
<label>从哪只怪掉（不填则不挂掉落）</label>
<input type="text" name="monster_q" value="<?php echo desk_h(desk_val('monster_q', '')); ?>" placeholder="例如：大老鼠">
<label>掉落几率（1到100）</label>
<input type="number" name="pct" min="1" max="100" value="<?php echo desk_h(desk_val('pct', '30')); ?>">
<label>每次掉几个</label>
<input type="number" name="drop_qty" min="1" max="20" value="<?php echo desk_h(desk_val('drop_qty', '1')); ?>">
<label>任务名字（不填则用「收集+物品名」）</label>
<input type="text" name="quest_name" value="<?php echo desk_h(desk_val('quest_name', '')); ?>">
<label>找谁接任务（地图上的 NPC，不填则不建任务）</label>
<input type="text" name="npc_q" value="<?php echo desk_h(desk_val('npc_q', '')); ?>" placeholder="例如：店小二">
<label>找谁交任务（不填则交给同一个人）</label>
<input type="text" name="turnin_q" value="<?php echo desk_h(desk_val('turnin_q', '')); ?>">
<label>要收集几个</label>
<input type="number" name="need" min="1" max="999" value="<?php echo desk_h(desk_val('need', '10')); ?>">
<label>几级能接</label>
<input type="number" name="level" min="1" max="200" value="<?php echo desk_h(desk_val('level', '1')); ?>">
<label>任务种类</label>
<select name="kind">
<?php
$kindNow = desk_val('kind', '支线');
foreach (array('支线', '每日', '赏金') as $kind) {
    echo '<option value="' . desk_h($kind) . '"' . ($kindNow === $kind ? ' selected' : '') . '>' . desk_h($kind) . '</option>';
}
?>
</select>
<p class="hint">支线和赏金每人一次。每日交完后第二天才能再接。</p>
<label>奖励经验（可写 5000 或 5万）</label>
<input type="text" name="exp" value="<?php echo desk_h(desk_val('exp', '5000')); ?>">
<label>奖励银两</label>
<input type="text" name="silver" value="<?php echo desk_h(desk_val('silver', '2000')); ?>">
<label>额外奖励（已有物品名，可空）</label>
<input type="text" name="bonus_q" value="<?php echo desk_h(desk_val('bonus_q', '')); ?>">
<label>额外奖励几个</label>
<input type="number" name="bonus_qty" min="1" max="99" value="<?php echo desk_h(desk_val('bonus_qty', '1')); ?>">
<?php
if ($showFind && $deskDb) {
    echo '<h4>请点选，再点新增</h4>';
    $finds = array(
        array('怪物', 'monster', 'monster_q', 'monster_id'),
        array('接任务的人', 'npc', 'npc_q', 'npc_id'),
        array('交任务的人', 'turn', 'turnin_q', 'turnin_id'),
        array('额外奖励', 'item', 'bonus_q', 'bonus_id'),
    );
    foreach ($finds as $find) {
        $q = isset($_POST[$find[2]]) ? trim((string)$_POST[$find[2]]) : '';
        if ($q === '') {
            continue;
        }
        echo desk_h($find[0]) . '<br>';
        desk_pick($find[1], isset($_POST[$find[3]]) ? (int)$_POST[$find[3]] : 0, GmDesk::search($deskDb, $find[1] === 'turn' ? 'npc' : $find[1], $q, 12));
    }
}
?>
<button type="submit" name="act" value="pick">先查找</button>
<button type="submit" name="act" value="save">确认新增</button>
</form>

<h3>查看现有掉落</h3>
<form method="get" action="gm.php">
<input type="hidden" name="gid" value="65">
<?php if (isset($wjiddd) && isset($password) && (string)$password !== '') { ?>
<input type="hidden" name="wjid" value="<?php echo desk_h($wjiddd); ?>">
<input type="hidden" name="pass" value="<?php echo desk_h($password); ?>">
<?php } ?>
<label>怪物名或物品名</label>
<input type="text" name="cha" value="<?php echo desk_h($cha); ?>" placeholder="例如：大老鼠">
<button type="submit">查看</button>
</form>
<?php
if ($cha !== '' && $deskDb) {
    $drops = GmDesk::dropsOfMonster($deskDb, $cha);
    if (!$drops) {
        echo '<p>没有查到相关掉落。</p>';
    } else {
        echo '<p>';
        foreach ($drops as $row) {
            $den = (int)$row['chance_den'] > 0 ? (int)$row['chance_den'] : 1;
            $pct = (int)round((int)$row['chance_num'] * 100 / $den);
            echo desk_h($row['monster_name']) . ' 掉 ' . desk_h($row['item_name']) . ' x' . (int)$row['qty'] . '，约 ' . $pct . '%<br>';
        }
        echo '</p>';
    }
    $quests = GmDesk::questsLike($deskDb, $cha);
    if ($quests) {
        echo '<p>同名任务：<br>';
        foreach ($quests as $row) {
            echo desk_h($row['kind']) . ' ' . desk_h($row['name']) . '（编号 ' . (int)$row['id'] . '，' . (int)$row['min_level'] . '级，数量 ' . (int)$row['goal_qty'] . '）<br>';
        }
        echo '</p>';
    }
}

if ($deskDb) {
    $recent = GmDesk::recent($deskDb);
    echo '<h3>这个页面加过的</h3>';
    if (!$recent) {
        echo '<p class="hint">还没有。上面新增成功后，会列在这里，可以改几率或下架。</p>';
    }
    foreach ($recent as $row) {
        echo '<div style="border-top:1px solid #ccc;padding-top:8px;margin-top:8px">';
        echo '<b>' . desk_h($row['title']) . '</b><br><span class="hint">' . desk_h($row['created_at']) . '</span>';
        if ($row['kind'] === 'drop' && $row['chance_den'] !== null) {
            $den = (int)$row['chance_den'] > 0 ? (int)$row['chance_den'] : 1;
            $pct = (int)round((int)$row['chance_num'] * 100 / $den);
            echo '<form method="post" action="' . desk_h($back) . '">';
            echo '<input type="hidden" name="desk_token" value="' . desk_h($token) . '">';
            echo '<input type="hidden" name="monster_id" value="' . (int)$row['ref_a'] . '">';
            echo '<input type="hidden" name="item_id" value="' . (int)$row['ref_b'] . '">';
            echo '<label>几率</label><input type="number" name="pct" min="1" max="100" value="' . $pct . '">';
            echo '<label>每次几个</label><input type="number" name="drop_qty" min="1" max="20" value="' . (int)$row['qty'] . '">';
            echo '<button type="submit" name="act" value="drop_save">保存掉落</button>';
            echo '<label><input type="checkbox" name="yes_del" value="1"> 确定删除</label>';
            echo '<button type="submit" name="act" value="drop_del">删除这条掉落</button>';
            echo '</form>';
        } elseif ($row['kind'] === 'drop') {
            echo '<p class="hint">这条掉落已经不在了。</p>';
        }
        if ($row['kind'] === 'quest' && $row['min_level'] !== null) {
            $off = (int)$row['min_level'] >= 9999;
            echo '<form method="post" action="' . desk_h($back) . '">';
            echo '<input type="hidden" name="desk_token" value="' . desk_h($token) . '">';
            echo '<input type="hidden" name="quest_id" value="' . (int)$row['ref_a'] . '">';
            if ($off) {
                echo '<p>当前已下架。</p>';
                echo '<button type="submit" name="act" value="quest_on">重新上架</button>';
            } else {
                echo '<label>几级能接</label><input type="number" name="level" min="1" max="200" value="' . (int)$row['min_level'] . '">';
                echo '<label>收集几个</label><input type="number" name="need" min="1" max="999" value="' . (int)$row['goal_qty'] . '">';
                echo '<label>奖励经验</label><input type="text" name="exp" value="' . desk_h($row['reward_exp']) . '">';
                echo '<label>奖励银两</label><input type="text" name="silver" value="' . desk_h($row['reward_silver']) . '">';
                echo '<button type="submit" name="act" value="quest_tune">保存任务</button>';
                echo '<button type="submit" name="act" value="quest_off">下架</button>';
            }
            echo '</form>';
        } elseif ($row['kind'] === 'quest') {
            echo '<p class="hint">这条任务已经不在了。</p>';
        }
        echo '</div>';
    }
}
?>
</div>

<?php
/**
 * 傻瓜式 NPC 添加/修改工具
 *
 * 访问：http://你的域名/fqxy/Dialogue/tools/npc_editor.php
 * 建议：仅内网或加密码后使用
 *
 * 功能：
 *  1. 搜索 / 浏览 NPC
 *  2. 添加新 NPC（战斗属性 + 对话）
 *  3. 修改已有 NPC
 *  4. 生成 npc.php 代码片段（复制粘贴）
 */
header('Content-Type: text/html; charset=utf-8');
include __DIR__ . '/npc_editor_lib.php';

// ========== 简易密码（可改，留空则不校验） ==========
$EDITOR_PASS = ''; // 例如改成 'gm123456'
if ($EDITOR_PASS !== '') {
    session_start();
    if (isset($_POST['login_pass'])) {
        if ($_POST['login_pass'] === $EDITOR_PASS) {
            $_SESSION['npc_editor_ok'] = 1;
        }
    }
    if (empty($_SESSION['npc_editor_ok'])) {
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>NPC编辑器登录</title></head><body style="font-family:sans-serif;padding:20px;">';
        echo '<h2>NPC 编辑器</h2><form method="post">密码：<input type="password" name="login_pass"> <button type="submit">进入</button></form></body></html>';
        exit;
    }
}

$combat   = npc_load_combat();
$dialogue = npc_load_dialogue();
$msg = '';
$err = '';
$snippet = '';

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'list';
$editId = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

// ---------- 保存 ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_npc'])) {
    $id = (int)$_POST['npc_id'];
    if ($id <= 0) {
        $err = 'NPC编号必须是大于0的数字';
    } else {
        $name = trim($_POST['name']);
        if ($name === '') $name = '未命名NPC';

        // 战斗
        $c = array(
            'name' => $name,
            'lv' => (int)$_POST['lv'],
            'hp' => (int)$_POST['hp'],
            'maxhp' => (int)$_POST['maxhp'],
            'mp' => (int)$_POST['mp'],
            'maxmp' => (int)$_POST['maxmp'],
            'atk' => (int)$_POST['atk'],
            'matk' => (int)$_POST['matk'],
            'def' => (int)$_POST['def'],
            'mdef' => (int)$_POST['mdef'],
            'ice_atk' => (int)$_POST['ice_atk'],
            'fire_atk' => (int)$_POST['fire_atk'],
            'thunder_atk' => (int)$_POST['thunder_atk'],
            'ice_def' => (int)$_POST['ice_def'],
            'fire_def' => (int)$_POST['fire_def'],
            'thunder_def' => (int)$_POST['thunder_def'],
            'talk' => trim($_POST['talk']),
        );
        if ($c['maxhp'] < $c['hp']) $c['maxhp'] = $c['hp'];
        if ($c['maxmp'] < $c['mp']) $c['maxmp'] = $c['mp'];

        // 对话
        $d = array(
            'name' => $name,
            'desc' => trim($_POST['desc']),
            'can_attack' => isset($_POST['can_attack']) ? 1 : 0,
        );

        $combat[$id] = $c;
        $dialogue[$id] = $d;

        $ok1 = npc_save_combat($combat);
        $ok2 = npc_save_dialogue($dialogue);

        if ($ok1 && $ok2) {
            $msg = "保存成功！NPC #{$id} 「{$name}」已写入数据文件。";
            $snippet = npc_gen_php_snippet($id, $d);
            $action = 'edit';
            $editId = $id;
            // reload
            $combat = npc_load_combat();
            $dialogue = npc_load_dialogue();
        } else {
            $err = '保存失败，请检查 data 目录写权限';
        }
    }
}

// ---------- 删除 ----------
if ($action === 'delete' && $editId > 0 && isset($_GET['confirm'])) {
    unset($combat[$editId]);
    unset($dialogue[$editId]);
    npc_save_combat($combat);
    npc_save_dialogue($dialogue);
    $msg = "已删除 NPC #{$editId}";
    $action = 'list';
    $editId = 0;
    $combat = npc_load_combat();
    $dialogue = npc_load_dialogue();
}

// ---------- 一键同步对话到简易渲染（写入 dialogue 即可被后续 loader 使用）----------
// 当前对话仍主要靠 npc.php；编辑器负责数据 + 生成片段

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

function npc_merge_row($id, $combat, $dialogue) {
    $c = isset($combat[$id]) ? $combat[$id] : array();
    $d = isset($dialogue[$id]) ? $dialogue[$id] : array();
    return array(
        'id' => $id,
        'name' => isset($c['name']) ? $c['name'] : (isset($d['name']) ? $d['name'] : ''),
        'lv' => isset($c['lv']) ? $c['lv'] : '',
        'hp' => isset($c['hp']) ? $c['hp'] : '',
        'desc' => isset($d['desc']) ? $d['desc'] : '',
        'has_combat' => isset($combat[$id]),
        'has_dialogue' => isset($dialogue[$id]),
    );
}

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>傻瓜式 NPC 编辑器</title>
<style>
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;margin:0;padding:12px;background:#f5f5f5;color:#222;}
.wrap{max-width:900px;margin:0 auto;}
h1{font-size:1.4rem;margin:0 0 12px;}
.card{background:#fff;border-radius:8px;padding:14px 16px;margin-bottom:12px;box-shadow:0 1px 3px rgba(0,0,0,.08);}
.msg{background:#e8f5e9;border:1px solid #a5d6a7;padding:10px;border-radius:6px;margin-bottom:12px;}
.err{background:#ffebee;border:1px solid #ef9a9a;padding:10px;border-radius:6px;margin-bottom:12px;}
label{display:block;font-size:13px;color:#555;margin:8px 0 2px;}
input[type=text],input[type=number],textarea,select{
  width:100%;box-sizing:border-box;padding:8px;border:1px solid #ccc;border-radius:6px;font-size:15px;
}
textarea{min-height:70px;resize:vertical;}
.row{display:flex;gap:10px;flex-wrap:wrap;}
.row>div{flex:1;min-width:120px;}
.btn{
  display:inline-block;padding:10px 16px;border:none;border-radius:6px;font-size:15px;cursor:pointer;
  text-decoration:none;color:#fff;background:#1976d2;margin:4px 4px 4px 0;
}
.btn:hover{filter:brightness(1.05);}
.btn-green{background:#2e7d32;}
.btn-red{background:#c62828;}
.btn-gray{background:#757575;}
.btn-orange{background:#ef6c00;}
table{width:100%;border-collapse:collapse;font-size:14px;}
th,td{padding:8px;border-bottom:1px solid #eee;text-align:left;}
th{background:#fafafa;}
.search{display:flex;gap:8px;margin-bottom:10px;}
.search input{flex:1;}
.tip{font-size:12px;color:#888;margin-top:4px;}
pre.snippet{
  background:#263238;color:#aed581;padding:12px;border-radius:6px;overflow:auto;font-size:12px;line-height:1.4;
}
.section-title{font-weight:bold;margin:12px 0 6px;padding-bottom:4px;border-bottom:2px solid #1976d2;}
.badge{display:inline-block;padding:2px 6px;border-radius:4px;font-size:11px;background:#e3f2fd;color:#1565c0;}
</style>
</head>
<body>
<div class="wrap">
<h1>🛠️ 傻瓜式 NPC 编辑器</h1>

<?php if ($msg): ?><div class="msg"><?php echo npc_h($msg); ?></div><?php endif; ?>
<?php if ($err): ?><div class="err"><?php echo npc_h($err); ?></div><?php endif; ?>

<div class="card">
  <a class="btn btn-green" href="?action=add">➕ 添加新 NPC</a>
  <a class="btn" href="?action=list">📋 NPC 列表</a>
  <span class="tip">战斗数据：<?php echo count($combat); ?> 个 · 对话数据：<?php echo count($dialogue); ?> 个</span>
</div>

<?php if ($action === 'list' || $action === ''): ?>
<div class="card">
  <form class="search" method="get">
    <input type="hidden" name="action" value="list">
    <input type="text" name="q" value="<?php echo npc_h($q); ?>" placeholder="搜索：编号 或 名字">
    <button class="btn" type="submit">搜索</button>
  </form>
  <table>
    <tr><th>编号</th><th>名字</th><th>等级</th><th>HP</th><th>操作</th></tr>
    <?php
    $ids = array_unique(array_merge(array_keys($combat), array_keys($dialogue)));
    sort($ids, SORT_NUMERIC);
    $shown = 0;
    foreach ($ids as $id) {
        $row = npc_merge_row($id, $combat, $dialogue);
        if ($q !== '') {
            if (strpos((string)$id, $q) === false && mb_strpos($row['name'], $q) === false) {
                continue;
            }
        }
        $shown++;
        if ($shown > 200) {
            echo '<tr><td colspan="5">… 结果太多，请缩小搜索范围</td></tr>';
            break;
        }
        echo '<tr>';
        echo '<td>'.$id.'</td>';
        echo '<td>'.npc_h($row['name']).'</td>';
        echo '<td>'.npc_h($row['lv']).'</td>';
        echo '<td>'.npc_h($row['hp']).'</td>';
        echo '<td><a class="btn" style="padding:4px 10px;font-size:13px;" href="?action=edit&id='.$id.'">编辑</a></td>';
        echo '</tr>';
    }
    if ($shown === 0) echo '<tr><td colspan="5">没有匹配的 NPC</td></tr>';
    ?>
  </table>
</div>
<?php endif; ?>

<?php
// ---------- 表单：添加 / 编辑 ----------
if ($action === 'add' || $action === 'edit'):
    $isEdit = ($action === 'edit' && $editId > 0);
    if ($isEdit) {
        $c = isset($combat[$editId]) ? $combat[$editId] : npc_default_combat();
        $d = isset($dialogue[$editId]) ? $dialogue[$editId] : npc_default_dialogue(isset($c['name']) ? $c['name'] : '');
        $formId = $editId;
    } else {
        $c = npc_default_combat();
        $d = npc_default_dialogue();
        $formId = npc_next_id($combat, $dialogue);
    }
?>
<div class="card">
  <h2 style="margin-top:0;"><?php echo $isEdit ? '编辑 NPC #'.(int)$formId : '添加新 NPC'; ?></h2>
  <form method="post">
    <input type="hidden" name="save_npc" value="1">

    <div class="section-title">① 基本信息</div>
    <div class="row">
      <div>
        <label>NPC 编号（唯一，游戏里用这个 ID）</label>
        <input type="number" name="npc_id" value="<?php echo (int)$formId; ?>" <?php echo $isEdit ? 'readonly' : ''; ?> required>
        <div class="tip"><?php echo $isEdit ? '编辑时不可改编号' : '已自动填下一个可用编号，也可手改'; ?></div>
      </div>
      <div>
        <label>名字</label>
        <input type="text" name="name" value="<?php echo npc_h(isset($c['name'])?$c['name']:''); ?>" required>
      </div>
    </div>

    <label>对话描述（玩家点开 NPC 看到的黑字，可多行）</label>
    <textarea name="desc"><?php echo npc_h(isset($d['desc'])?$d['desc']:''); ?></textarea>

    <label><input type="checkbox" name="can_attack" value="1" <?php echo (!isset($d['can_attack'])||$d['can_attack'])?'checked':''; ?>> 显示「攻击」按钮</label>

    <div class="section-title">② 战斗属性</div>
    <div class="row">
      <div><label>等级</label><input type="number" name="lv" value="<?php echo (int)(isset($c['lv'])?$c['lv']:10); ?>"></div>
      <div><label>HP</label><input type="number" name="hp" value="<?php echo (int)(isset($c['hp'])?$c['hp']:5000); ?>"></div>
      <div><label>最大HP</label><input type="number" name="maxhp" value="<?php echo (int)(isset($c['maxhp'])?$c['maxhp']:5000); ?>"></div>
    </div>
    <div class="row">
      <div><label>MP</label><input type="number" name="mp" value="<?php echo (int)(isset($c['mp'])?$c['mp']:1000); ?>"></div>
      <div><label>最大MP</label><input type="number" name="maxmp" value="<?php echo (int)(isset($c['maxmp'])?$c['maxmp']:1000); ?>"></div>
    </div>
    <div class="row">
      <div><label>攻击</label><input type="number" name="atk" value="<?php echo (int)(isset($c['atk'])?$c['atk']:1000); ?>"></div>
      <div><label>魔攻</label><input type="number" name="matk" value="<?php echo (int)(isset($c['matk'])?$c['matk']:1000); ?>"></div>
      <div><label>防御</label><input type="number" name="def" value="<?php echo (int)(isset($c['def'])?$c['def']:1000); ?>"></div>
      <div><label>魔防</label><input type="number" name="mdef" value="<?php echo (int)(isset($c['mdef'])?$c['mdef']:1000); ?>"></div>
    </div>
    <div class="row">
      <div><label>冰攻</label><input type="number" name="ice_atk" value="<?php echo (int)(isset($c['ice_atk'])?$c['ice_atk']:10); ?>"></div>
      <div><label>火攻</label><input type="number" name="fire_atk" value="<?php echo (int)(isset($c['fire_atk'])?$c['fire_atk']:10); ?>"></div>
      <div><label>雷攻</label><input type="number" name="thunder_atk" value="<?php echo (int)(isset($c['thunder_atk'])?$c['thunder_atk']:10); ?>"></div>
    </div>
    <div class="row">
      <div><label>冰防</label><input type="number" name="ice_def" value="<?php echo (int)(isset($c['ice_def'])?$c['ice_def']:10); ?>"></div>
      <div><label>火防</label><input type="number" name="fire_def" value="<?php echo (int)(isset($c['fire_def'])?$c['fire_def']:10); ?>"></div>
      <div><label>雷防</label><input type="number" name="thunder_def" value="<?php echo (int)(isset($c['thunder_def'])?$c['thunder_def']:10); ?>"></div>
    </div>
    <label>被攻击时说的话</label>
    <input type="text" name="talk" value="<?php echo npc_h(isset($c['talk'])?$c['talk']:''); ?>">

    <div style="margin-top:16px;">
      <button class="btn btn-green" type="submit">💾 保存</button>
      <a class="btn btn-gray" href="?action=list">返回列表</a>
      <?php if ($isEdit): ?>
      <a class="btn btn-red" href="?action=delete&id=<?php echo (int)$formId; ?>&confirm=1" onclick="return confirm('确定删除 NPC #<?php echo (int)$formId; ?>？');">删除</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<?php if ($snippet): ?>
<div class="card">
  <div class="section-title">③ 对话代码片段（复制到 npc.php）</div>
  <p class="tip">战斗属性已自动生效。若要在游戏里点开 NPC 看到名字和描述，请把下面代码粘贴进 <code>fqxy/Dialogue/npc.php</code> 的 if-elseif 链条中（注意编号不要重复）。</p>
  <pre class="snippet" id="snip"><?php echo npc_h($snippet); ?></pre>
  <button class="btn btn-orange" type="button" onclick="navigator.clipboard.writeText(document.getElementById('snip').innerText);alert('已复制');">复制代码</button>
</div>
<?php elseif ($isEdit): ?>
<div class="card">
  <div class="section-title">③ 对话代码片段</div>
  <p class="tip">保存后会生成可粘贴的 npc.php 代码。也可点击下方按钮预览当前片段。</p>
  <pre class="snippet"><?php echo npc_h(npc_gen_php_snippet($formId, $d)); ?></pre>
</div>
<?php endif; ?>

<?php endif; ?>

<div class="card tip">
  <strong>使用说明（超简）：</strong><br>
  1. 点「添加新 NPC」→ 填名字和属性 → 保存<br>
  2. 战斗数值立刻生效（走 data/combat_stats.php）<br>
  3. 若需要对话展示：复制生成的代码，粘贴到 <code>Dialogue/npc.php</code> 对应位置<br>
  4. 地图上要出现该 NPC：在地图 data 里配置对应 NPC 编号<br>
  5. 建议给本工具加密码：编辑本文件顶部 <code>$EDITOR_PASS</code>
</div>
</div>
</body>
</html>

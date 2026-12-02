<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

/**
 * 傻瓜式地图开发器
 * 兼容 PHP 5.3+
 * 功能：地图/地点/出口/NPC/传送
 */
header('Content-Type: text/html; charset=utf-8');

$dataDir = __DIR__ . '/data';
$mapFileMapPath = __DIR__ . '/map_file_map.php';
$teleportPath = __DIR__ . '/teleport_data.php';
$mapFileMap = DbIniStore::fileExists($mapFileMapPath) ? include($mapFileMapPath) : array();

function load_map_data($file) {
    if (!DbIniStore::fileExists($file)) return array();
    $data = include($file);
    return is_array($data) ? $data : array();
}
function load_teleports($file) {
    if (!DbIniStore::fileExists($file)) return array();
    $data = include($file);
    return is_array($data) ? $data : array();
}
function arr_get($arr, $key, $default = '') {
    return isset($arr[$key]) ? $arr[$key] : $default;
}
function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function save_teleports($file, $data) {
    ksort($data, SORT_NUMERIC);
    $lines = array("<?php\n/** 传送表 */\nreturn array(");
    foreach ($data as $id => $t) {
        $lines[] = "    {$id} => array('name' => " . var_export(arr_get($t,'name',''), true)
            . ", 'dtx' => " . intval(arr_get($t,'dtx',0))
            . ", 'dty' => " . intval(arr_get($t,'dty',0)) . "),";
    }
    $lines[] = ");\n";
    $ok = DbIniStore::filePutContents($file, implode("\n", $lines)) !== false;
    if ($ok) { require_once __DIR__ . '/../../lib/MapImport.php'; map_import_all(); } // Phase D：同步到 DB
    return $ok;
}
function save_map_data($file, $data) {
    ksort($data, SORT_NUMERIC);
    $lines = array("<?php\n/** 由地图编辑器保存 */\nreturn array(");
    foreach ($data as $dty => $loc) {
        $lines[] = "    {$dty} => array(";
        $lines[] = "        'name' => " . var_export(arr_get($loc,'name',''), true) . ",";
        if (!empty($loc['desc'])) $lines[] = "        'desc' => " . var_export($loc['desc'], true) . ",";
        if (!empty($loc['gw'])) $lines[] = "        'gw' => " . var_export($loc['gw'], true) . ",";
        if (!empty($loc['include_before'])) $lines[] = "        'include_before' => " . var_export($loc['include_before'], true) . ",";
        $lines[] = "        'exits' => array(";
        if (!empty($loc['exits']) && is_array($loc['exits'])) {
            foreach ($loc['exits'] as $dir => $ex) {
                $parts = array("'name' => " . var_export(arr_get($ex,'name',''), true));
                if (isset($ex['dty'])) $parts[] = "'dty' => " . intval($ex['dty']);
                if (isset($ex['dtx'])) $parts[] = "'dtx' => " . intval($ex['dtx']);
                $lines[] = "            '{$dir}' => array(" . implode(', ', $parts) . "),";
            }
        }
        $lines[] = "        ),";
        if (!empty($loc['npcs']) && is_array($loc['npcs'])) {
            $lines[] = "        'npcs' => array(";
            foreach ($loc['npcs'] as $n) {
                $parts = array(
                    "'id' => " . intval(arr_get($n,'id',0)),
                    "'name' => " . var_export(arr_get($n,'name',''), true),
                    "'cmd' => " . intval(arr_get($n,'cmd',7)),
                    "'color' => " . var_export(arr_get($n,'color','blue'), true),
                    "'pos' => " . var_export(arr_get($n,'pos','after_name'), true),
                );
                $lines[] = "            array(" . implode(', ', $parts) . "),";
            }
            $lines[] = "        ),";
        }
        $lines[] = "    ),";
    }
    $lines[] = ");\n";
    $ok = DbIniStore::filePutContents($file, implode("\n", $lines)) !== false;
    if ($ok) { require_once __DIR__ . '/../../lib/MapImport.php'; map_import_all(); } // Phase D：同步到 DB
    return $ok;
}

$msg = '';
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');
$currentMap = isset($_GET['map']) ? $_GET['map'] : (isset($_POST['map']) ? $_POST['map'] : '');
$currentDty = isset($_GET['dty']) ? intval($_GET['dty']) : (isset($_POST['dty']) ? intval($_POST['dty']) : -1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'new_map') {
        $newDtx = isset($_POST['new_dtx']) ? intval($_POST['new_dtx']) : -1;
        $newKey = isset($_POST['new_key']) ? trim(preg_replace('/[^a-zA-Z0-9_]/', '', $_POST['new_key'])) : '';
        $newName = isset($_POST['new_name']) ? trim($_POST['new_name']) : '入口';
        if ($newKey === '' || $newDtx < 0) $msg = '错误：编号和文件名不能为空';
        elseif (isset($mapFileMap[$newDtx])) $msg = "错误：dtx已占用";
        elseif (DbIniStore::fileExists($dataDir.'/'.$newKey.'.php')) $msg = '错误：文件已存在';
        else {
            save_map_data($dataDir.'/'.$newKey.'.php', array(0 => array('name'=>$newName,'desc'=>'','exits'=>array())));
            $mapFileMap[$newDtx] = $newKey; ksort($mapFileMap);
            $php = "<?php\nreturn array(\n";
            foreach ($mapFileMap as $k=>$v) $php .= "    {$k} => '{$v}',\n";
            $php .= ");\n";
            DbIniStore::filePutContents($mapFileMapPath, $php);
            require_once __DIR__ . '/../../lib/MapImport.php'; map_import_all();
            $msg = "成功：创建地图 dtx={$newDtx}";
            $currentMap = $newKey;
        }
    }

    if ($action === 'save_room' && $currentMap !== '') {
        $file = $dataDir.'/'.$currentMap.'.php';
        $data = load_map_data($file);
        $dty = intval($_POST['dty']);
        $oldNpcs = isset($data[$dty]['npcs']) ? $data[$dty]['npcs'] : array();
        $data[$dty] = array(
            'name' => isset($_POST['name']) ? trim($_POST['name']) : '',
            'desc' => isset($_POST['desc']) ? trim($_POST['desc']) : '',
            'exits' => array(),
            'npcs' => $oldNpcs,
        );
        if (!empty($_POST['gw'])) $data[$dty]['gw'] = trim($_POST['gw']);
        if (!empty($_POST['include_before'])) $data[$dty]['include_before'] = trim($_POST['include_before']);
        foreach (array('up','down','left','right') as $dir) {
            if (isset($_POST['exit_'.$dir.'_on'])) {
                $ename = isset($_POST['exit_'.$dir.'_name']) ? trim($_POST['exit_'.$dir.'_name']) : '';
                if ($ename === '') continue;
                $ex = array('name' => $ename);
                if (isset($_POST['exit_'.$dir.'_dty']) && $_POST['exit_'.$dir.'_dty'] !== '' && is_numeric($_POST['exit_'.$dir.'_dty']))
                    $ex['dty'] = intval($_POST['exit_'.$dir.'_dty']);
                if (isset($_POST['exit_'.$dir.'_dtx']) && $_POST['exit_'.$dir.'_dtx'] !== '' && is_numeric($_POST['exit_'.$dir.'_dtx']))
                    $ex['dtx'] = intval($_POST['exit_'.$dir.'_dtx']);
                $data[$dty]['exits'][$dir] = $ex;
            }
        }
        if (save_map_data($file, $data)) { $msg = "成功：已保存地点"; $currentDty = $dty; }
        else $msg = '错误：保存失败';
    }

    if ($action === 'new_room' && $currentMap !== '') {
        $file = $dataDir.'/'.$currentMap.'.php';
        $data = load_map_data($file);
        $newDty = isset($_POST['new_dty']) ? intval($_POST['new_dty']) : -1;
        $newName = isset($_POST['new_room_name']) ? trim($_POST['new_room_name']) : '新地点';
        if ($newDty < 0) $msg = '错误：填写dty';
        elseif (isset($data[$newDty])) $msg = '错误：dty已存在';
        else {
            $data[$newDty] = array('name'=>$newName,'desc'=>'','exits'=>array());
            save_map_data($file, $data);
            $msg = "成功：添加地点"; $currentDty = $newDty;
        }
    }

    if ($action === 'del_room' && $currentMap !== '') {
        $file = $dataDir.'/'.$currentMap.'.php';
        $data = load_map_data($file);
        $dty = intval($_POST['dty']);
        if (isset($data[$dty])) { unset($data[$dty]); save_map_data($file,$data); $msg='成功：已删除'; $currentDty=-1; }
    }

    // 通用添加 NPC
    if ($action === 'add_npc' && $currentMap !== '') {
        $file = $dataDir.'/'.$currentMap.'.php';
        $data = load_map_data($file);
        $dty = intval($_POST['dty']);
        $nid = isset($_POST['npc_id']) ? intval($_POST['npc_id']) : 0;
        $nname = isset($_POST['npc_name']) ? trim($_POST['npc_name']) : '';
        $ncmd = isset($_POST['npc_cmd']) ? intval($_POST['npc_cmd']) : 7;
        $ncolor = isset($_POST['npc_color']) ? trim($_POST['npc_color']) : 'blue';
        $npos = isset($_POST['npc_pos']) ? trim($_POST['npc_pos']) : 'after_name';
        $tdtx = isset($_POST['tele_dtx']) ? $_POST['tele_dtx'] : '';
        $tdty = isset($_POST['tele_dty']) ? $_POST['tele_dty'] : '';

        if ($nname === '') $msg = '错误：填写NPC名称';
        elseif (!isset($data[$dty])) $msg = '错误：地点不存在';
        else {
            if (!isset($data[$dty]['npcs'])) $data[$dty]['npcs'] = array();
            $data[$dty]['npcs'][] = array(
                'id' => $nid,
                'name' => $nname,
                'cmd' => $ncmd,
                'color' => $ncolor,
                'pos' => $npos,
            );
            save_map_data($file, $data);

            // 若是传送 cmd=20 且填了目标，写入传送表
            if ($ncmd == 20 && $tdtx !== '' && $tdty !== '' && is_numeric($tdtx) && is_numeric($tdty)) {
                if ($nid < 500) {
                    $msg = '警告：NPC已加，但传送编号建议≥500才写入传送表。当前仅显示链接。';
                } else {
                    $teleports = load_teleports($teleportPath);
                    $teleports[$nid] = array('name'=>$nname,'dtx'=>intval($tdtx),'dty'=>intval($tdty));
                    save_teleports($teleportPath, $teleports);
                    $msg = "成功：已添加传送NPC「{$nname}」→ 地图{$tdtx}地点{$tdty}";
                }
            } else {
                $msg = "成功：已添加NPC「{$nname}」(cmd={$ncmd})";
            }
            $currentDty = $dty;
        }
    }

    if ($action === 'del_npc' && $currentMap !== '') {
        $file = $dataDir.'/'.$currentMap.'.php';
        $data = load_map_data($file);
        $dty = intval($_POST['dty']);
        $idx = intval($_POST['npc_idx']);
        if (isset($data[$dty]['npcs'][$idx])) {
            $removed = $data[$dty]['npcs'][$idx];
            array_splice($data[$dty]['npcs'], $idx, 1);
            save_map_data($file, $data);
            if (isset($removed['cmd']) && intval($removed['cmd'])==20 && isset($removed['id'])) {
                $teleports = load_teleports($teleportPath);
                $rid = intval($removed['id']);
                if (isset($teleports[$rid])) { unset($teleports[$rid]); save_teleports($teleportPath, $teleports); }
            }
            $msg = '成功：已删除NPC'; $currentDty = $dty;
        }
    }
}

$mapFileMap = DbIniStore::fileExists($mapFileMapPath) ? include($mapFileMapPath) : array();
$teleports = load_teleports($teleportPath);
$roomData = array();
if ($currentMap !== '' && DbIniStore::fileExists($dataDir.'/'.$currentMap.'.php'))
    $roomData = load_map_data($dataDir.'/'.$currentMap.'.php');
$editRoom = ($currentDty >= 0 && isset($roomData[$currentDty])) ? $roomData[$currentDty] : null;
$keyToDtx = array_flip($mapFileMap);
$nextTeleId = 500;
if (!empty($teleports)) {
    $nextTeleId = max(array_keys($teleports)) + 1;
    if ($nextTeleId < 500) $nextTeleId = 500;
}
$posLabels = array(
    'after_name' => '地名下方（推荐，和李白同位置）',
    'before_desc' => '描述上方',
    'before_exits' => '出口上方',
    'after_map' => '查看地图下方',
);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>地图开发器</title>
<style>
body{font-family:sans-serif;margin:10px;background:#f5f5f5;color:#222;font-size:15px}
h1,h2,h3{margin:8px 0}
.box{background:#fff;border:1px solid #ddd;border-radius:8px;padding:12px;margin-bottom:12px}
.msg{padding:8px 12px;border-radius:6px;margin-bottom:12px;background:#e8f5e9}
.msg.err{background:#ffebee}
table{border-collapse:collapse;width:100%}
th,td{border:1px solid #ddd;padding:6px 8px;text-align:left}
th{background:#eee}
a{color:#1565c0;text-decoration:none}
label{display:inline-block;min-width:90px}
input,select{padding:5px 6px;margin:2px 0;border:1px solid #ccc;border-radius:4px}
button{padding:6px 14px;border:0;border-radius:4px;background:#1976d2;color:#fff;cursor:pointer;margin:2px}
button.danger{background:#c62828}
button.green{background:#2e7d32}
.row{margin:6px 0}
.exit-row{background:#fafafa;padding:8px;margin:4px 0;border-radius:4px;border:1px solid #eee}
.tip{background:#fff8e1;padding:8px;border-radius:6px;margin:8px 0;font-size:13px}
.layout{background:#e3f2fd;padding:8px;border-radius:6px;font-size:13px;line-height:1.6}
</style>
</head>
<body>
<h1>地图开发器</h1>
<?php if ($msg): ?>
<div class="msg <?php echo (strpos($msg,'错误')!==false||strpos($msg,'警告')!==false)?'err':''; ?>"><?php echo h($msg); ?></div>
<?php endif; ?>

<div class="box">
<h2>1. 选择地图</h2>
<table>
<tr><th>dtx</th><th>文件</th><th>地点</th></tr>
<?php foreach ($mapFileMap as $dtx=>$key):
  $cnt=0; $f=$dataDir.'/'.$key.'.php'; if(DbIniStore::fileExists($f))$cnt=count(load_map_data($f)); ?>
<tr>
<td><?php echo intval($dtx); ?></td>
<td><a href="?map=<?php echo h(urlencode($key)); ?>"><?php echo h($key); ?><?php echo $currentMap===$key?' <--':''; ?></a></td>
<td><?php echo $cnt; ?></td>
</tr>
<?php endforeach; ?>
</table>
<h3>新建地图</h3>
<form method="post">
<input type="hidden" name="action" value="new_map">
<div class="row"><label>dtx编号</label><input type="number" name="new_dtx" required></div>
<div class="row"><label>文件名</label><input type="text" name="new_key" placeholder="英文" required></div>
<div class="row"><label>起点名</label><input type="text" name="new_name" value="入口"></div>
<button type="submit">创建</button>
</form>
</div>

<div class="box">
<h2>2. 地点 <?php echo $currentMap? '('.h($currentMap).')':''; ?></h2>
<?php if ($currentMap===''): ?><p>请先选地图</p>
<?php else: ?>
<table>
<tr><th>dty</th><th>名称</th><th>出口</th><th>NPC</th><th></th></tr>
<?php ksort($roomData,SORT_NUMERIC); foreach($roomData as $dty=>$loc): ?>
<tr>
<td><?php echo intval($dty); ?></td>
<td><?php echo h(arr_get($loc,'name','')); ?></td>
<td><?php echo count(isset($loc['exits'])?$loc['exits']:array()); ?></td>
<td><?php echo count(isset($loc['npcs'])?$loc['npcs']:array()); ?></td>
<td><a href="?map=<?php echo h(urlencode($currentMap)); ?>&amp;dty=<?php echo intval($dty); ?>">编辑</a></td>
</tr>
<?php endforeach; ?>
</table>
<form method="post">
<input type="hidden" name="action" value="new_room">
<input type="hidden" name="map" value="<?php echo h($currentMap); ?>">
<div class="row"><label>新dty</label><input type="number" name="new_dty" required></div>
<div class="row"><label>名称</label><input type="text" name="new_room_name" value="新地点"></div>
<button type="submit">添加地点</button>
</form>
<?php endif; ?>
</div>

<div class="box">
<h2>3. 编辑地点</h2>
<?php if (!$editRoom): ?><p>点「编辑」进入</p>
<?php else: ?>
<form method="post">
<input type="hidden" name="action" value="save_room">
<input type="hidden" name="map" value="<?php echo h($currentMap); ?>">
<input type="hidden" name="dty" value="<?php echo intval($currentDty); ?>">
<div class="row"><label>dty</label><strong><?php echo intval($currentDty); ?></strong>
<small>地图dtx=<?php echo isset($keyToDtx[$currentMap])?intval($keyToDtx[$currentMap]):'?'; ?></small></div>
<div class="row"><label>名称</label><input type="text" name="name" value="<?php echo h(arr_get($editRoom,'name','')); ?>" style="width:70%"></div>
<div class="row"><label>描述</label><input type="text" name="desc" value="<?php echo h(arr_get($editRoom,'desc','')); ?>" style="width:70%"></div>
<div class="row"><label>gw怪物</label><input type="text" name="gw" value="<?php echo h(arr_get($editRoom,'gw','')); ?>" style="width:70%"></div>
<div class="row"><label>rwmap</label><input type="text" name="include_before" value="<?php echo h(arr_get($editRoom,'include_before','')); ?>" style="width:70%" placeholder="如 rwmap/cac0.php"></div>

<h3>方向出口</h3>
<?php
$dirs=array('up'=>'上','down'=>'下','left'=>'左','right'=>'右');
$exits=isset($editRoom['exits'])?$editRoom['exits']:array();
foreach($dirs as $dir=>$label):
  $ex=isset($exits[$dir])?$exits[$dir]:null;
?>
<div class="exit-row">
<label><input type="checkbox" name="exit_<?php echo $dir; ?>_on" value="1" <?php echo $ex?'checked':''; ?>> <b><?php echo $label; ?></b></label>
名 <input type="text" name="exit_<?php echo $dir; ?>_name" value="<?php echo h($ex?arr_get($ex,'name',''):''); ?>" style="width:90px">
dty <input type="number" name="exit_<?php echo $dir; ?>_dty" value="<?php echo ($ex&&isset($ex['dty']))?intval($ex['dty']):''; ?>" style="width:55px">
dtx <input type="number" name="exit_<?php echo $dir; ?>_dtx" value="<?php echo ($ex&&isset($ex['dtx']))?intval($ex['dtx']):''; ?>" style="width:55px" placeholder="跨图">
</div>
<?php endforeach; ?>
<button type="submit">保存地点和出口</button>
</form>

<hr>
<h3>页面上的显示顺序</h3>
<div class="layout">
1 地名 + 刷新<br>
2 <b>NPC位置：地名下方</b>（推荐，和原版李白一样）<br>
3 rwmap 任务/活动<br>
4 描述<br>
5 NPC位置：出口上方<br>
6 请选择出口 + 四方向<br>
7 查看地图<br>
8 NPC位置：查看地图下方
</div>

<h3>当前 NPC 列表</h3>
<?php
$npcs=isset($editRoom['npcs'])?$editRoom['npcs']:array();
if(empty($npcs)): ?><p>无</p>
<?php else: ?>
<table>
<tr><th>名称</th><th>id</th><th>cmd</th><th>位置</th><th></th></tr>
<?php foreach($npcs as $idx=>$n):
  $p=arr_get($n,'pos','after_map');
?>
<tr>
<td><?php echo h(arr_get($n,'name','')); ?></td>
<td><?php echo intval(arr_get($n,'id',0)); ?></td>
<td><?php echo intval(arr_get($n,'cmd',7)); ?><?php echo intval(arr_get($n,'cmd',7))==20?' 传送':''; ?></td>
<td><?php echo h(isset($posLabels[$p])?$posLabels[$p]:$p); ?></td>
<td>
<form method="post" style="display:inline" onsubmit="return confirm('删除？');">
<input type="hidden" name="action" value="del_npc">
<input type="hidden" name="map" value="<?php echo h($currentMap); ?>">
<input type="hidden" name="dty" value="<?php echo intval($currentDty); ?>">
<input type="hidden" name="npc_idx" value="<?php echo intval($idx); ?>">
<button type="submit" class="danger">删</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<h3>添加 NPC / 传送</h3>
<div class="tip">
普通对话NPC：cmd 填 <b>7</b>，id 填 NPC 编号。<br>
传送：cmd 填 <b>20</b>，id 用 <b>500+</b>，并填写下方目标坐标。<br>
显示位置选「地名下方」即可出现在李白同一区域。
</div>
<form method="post">
<input type="hidden" name="action" value="add_npc">
<input type="hidden" name="map" value="<?php echo h($currentMap); ?>">
<input type="hidden" name="dty" value="<?php echo intval($currentDty); ?>">
<div class="row"><label>显示名称</label><input type="text" name="npc_name" placeholder="如：船夫（去长安）" required style="width:60%"></div>
<div class="row"><label>NPC编号id</label><input type="number" name="npc_id" value="<?php echo intval($nextTeleId); ?>" required></div>
<div class="row"><label>命令cmd</label>
<select name="npc_cmd">
<option value="7">7 = 普通NPC对话</option>
<option value="20" selected>20 = 传送</option>
<option value="10">10 = 其他</option>
</select></div>
<div class="row"><label>颜色</label>
<select name="npc_color">
<option value="blue">蓝色</option>
<option value="red">红色</option>
<option value="green">绿色</option>
<option value="black">黑色</option>
</select></div>
<div class="row"><label>显示位置</label>
<select name="npc_pos">
<option value="after_name" selected>地名下方（推荐）</option>
<option value="before_desc">描述上方</option>
<option value="before_exits">出口上方</option>
<option value="after_map">查看地图下方</option>
</select></div>
<div class="row"><label>传送目标dtx</label><input type="number" name="tele_dtx" placeholder="传送时填写，如1"></div>
<div class="row"><label>传送目标dty</label><input type="number" name="tele_dty" placeholder="传送时填写，如0"></div>
<button type="submit" class="green">添加NPC</button>
</form>

<form method="post" style="margin-top:10px" onsubmit="return confirm('删除此地点？');">
<input type="hidden" name="action" value="del_room">
<input type="hidden" name="map" value="<?php echo h($currentMap); ?>">
<input type="hidden" name="dty" value="<?php echo intval($currentDty); ?>">
<button type="submit" class="danger">删除此地点</button>
</form>
<?php endif; ?>
</div>

<div class="box">
<h2>传送表</h2>
<?php if(empty($teleports)): ?><p>暂无</p>
<?php else: ?>
<table><tr><th>编号</th><th>名称</th><th>dtx</th><th>dty</th></tr>
<?php foreach($teleports as $id=>$t): ?>
<tr><td><?php echo intval($id); ?></td><td><?php echo h(arr_get($t,'name','')); ?></td>
<td><?php echo intval(arr_get($t,'dtx',0)); ?></td><td><?php echo intval(arr_get($t,'dty',0)); ?></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>

<div class="box">
<h2>xy020 补丁（传送用，只加一次）</h2>
<pre style="background:#f0f0f0;padding:8px;font-size:12px;overflow:auto">$csm=$npcc;
include("./map/teleport_hook.php");
if (!empty($__teleport_done)) {
    include("./template/xy002.php");
    include("./ini/jsini.php");
    exit;
}
if($csm ==1){</pre>
</div>
</body>
</html>

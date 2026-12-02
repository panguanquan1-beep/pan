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
 * 傻瓜式游戏开发中心
 * 兼容 PHP 5.3+
 * 浏览器打开：http://你的地址/fqxy/map/dev_center.php
 */
header('Content-Type: text/html; charset=utf-8');

$dataDir = __DIR__ . '/data';
$mapFileMapPath = __DIR__ . '/map_file_map.php';
$teleportPath = __DIR__ . '/teleport_data.php';
$acheDir = dirname(__DIR__) . '/ache';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function arr_get($a, $k, $d = '') { return isset($a[$k]) ? $a[$k] : $d; }
function load_arr($f) {
    if (!DbIniStore::fileExists($f)) return array();
    $d = include($f);
    return is_array($d) ? $d : array();
}

$mapFileMap = load_arr($mapFileMapPath);
$teleports = load_arr($teleportPath);
$msg = '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'home';

// ---------- 处理：传送玩家到坐标 ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'set_pos') {
        $wjid = isset($_POST['wjid']) ? trim($_POST['wjid']) : '';
        $dtx = isset($_POST['dtx']) ? intval($_POST['dtx']) : 0;
        $dty = isset($_POST['dty']) ? intval($_POST['dty']) : 0;
        $ini = $acheDir . '/' . $wjid . '/user.ini';
        if ($wjid === '' || !DbIniStore::fileExists($ini)) {
            $msg = '错误：找不到玩家缓存 user.ini，请确认操作ID';
        } else {
            // 简易改 ini（不依赖 iniFile 类，避免路径问题）
            $content = DbIniStore::fileGetContents($ini);
            // 尝试替换 地图坐标 段
            if (preg_match('/\[地图坐标\][^\[]*/u', $content)) {
                $content = preg_replace(
                    '/(\[地图坐标\][^\[]*?)^x=.*/mu',
                    '$1x=' . $dtx,
                    $content
                );
                $content = preg_replace(
                    '/(\[地图坐标\][^\[]*?)^y=.*/mu',
                    '$1y=' . $dty,
                    $content
                );
                // 若没有 x= y= 行则追加
                if (!preg_match('/\[地图坐标\][^\[]*^x=/mu', $content)) {
                    $content = preg_replace('/\[地图坐标\]\s*/u', "[地图坐标]\nx={$dtx}\ny={$dty}\n", $content, 1);
                }
                DbIniStore::filePutContents($ini, $content);
                $msg = "成功：玩家 {$wjid} 已传送到 地图x={$dtx} y={$dty}";
            } else {
                // 追加段
                $content .= "\n[地图坐标]\nx={$dtx}\ny={$dty}\n";
                DbIniStore::filePutContents($ini, $content);
                $msg = "成功：已写入坐标 x={$dtx} y={$dty}";
            }
        }
        $tab = 'goto';
    }

    if ($action === 'quick_tele') {
        $tid = isset($_POST['tid']) ? intval($_POST['tid']) : 0;
        $wjid = isset($_POST['wjid']) ? trim($_POST['wjid']) : '';
        $t = isset($teleports[$tid]) ? $teleports[$tid] : null;
        if (!$t) {
            $msg = '错误：传送点不存在';
        } else {
            $_POST['dtx'] = $t['dtx'];
            $_POST['dty'] = $t['dty'];
            $_POST['wjid'] = $wjid;
            // reuse
            $ini = $acheDir . '/' . $wjid . '/user.ini';
            if (!DbIniStore::fileExists($ini)) {
                $msg = '错误：找不到玩家';
            } else {
                $content = DbIniStore::fileGetContents($ini);
                $dtx = intval($t['dtx']);
                $dty = intval($t['dty']);
                if (preg_match('/\[地图坐标\]/u', $content)) {
                    $content = preg_replace('/(\[地图坐标\][^\[]*?)^x=.*/mu', '$1x=' . $dtx, $content);
                    $content = preg_replace('/(\[地图坐标\][^\[]*?)^y=.*/mu', '$1y=' . $dty, $content);
                } else {
                    $content .= "\n[地图坐标]\nx={$dtx}\ny={$dty}\n";
                }
                DbIniStore::filePutContents($ini, $content);
                $msg = '成功：已传送到 ' . arr_get($t, 'name', '') . " ({$dtx},{$dty})";
            }
        }
        $tab = 'goto';
    }
}

// 玩家列表直接从数据库记录读取，不扫描 ache 目录。
$players = array();
foreach (DbIniStore::pathsByPrefix($acheDir) as $dbPath) {
    if (preg_match('#^fqxy/ache/(\d+)/user\.ini$#', $dbPath, $m)) $players[] = $m[1];
}
$players = array_values(array_unique($players));
sort($players);

// 读取某玩家坐标
function read_pos($acheDir, $wjid) {
    $ini = $acheDir . '/' . $wjid . '/user.ini';
    if (!DbIniStore::fileExists($ini)) return array('x' => '?', 'y' => '?');
    $c = DbIniStore::fileGetContents($ini);
    $x = '?'; $y = '?';
    if (preg_match('/\[地图坐标\][^\[]*?^x\s*=\s*(\d+)/mu', $c, $m)) $x = $m[1];
    if (preg_match('/\[地图坐标\][^\[]*?^y\s*=\s*(\d+)/mu', $c, $m)) $y = $m[1];
    return array('x' => $x, 'y' => $y);
}

// 地图地点统计
$mapStats = array();
foreach ($mapFileMap as $dtx => $key) {
    $f = $dataDir . '/' . $key . '.php';
    $n = DbIniStore::fileExists($f) ? count(load_arr($f)) : 0;
    $mapStats[$dtx] = array('key' => $key, 'rooms' => $n);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>游戏开发中心</title>
<style>
*{box-sizing:border-box}
body{font-family:-apple-system,sans-serif;margin:0;background:#0f1419;color:#e7e9ea;font-size:15px}
a{color:#1d9bf0;text-decoration:none}
.wrap{max-width:720px;margin:0 auto;padding:12px}
h1{font-size:22px;margin:8px 0 4px}
.sub{color:#8b98a5;font-size:13px;margin-bottom:12px}
.nav{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px}
.nav a{padding:8px 12px;background:#1e2732;border-radius:20px;color:#e7e9ea;font-size:13px}
.nav a.on{background:#1d9bf0;color:#fff}
.card{background:#1e2732;border-radius:12px;padding:14px;margin-bottom:12px}
.card h2{margin:0 0 10px;font-size:17px}
.msg{padding:10px;border-radius:8px;margin-bottom:12px;background:#0a3d2a;color:#5eead4}
.msg.err{background:#3d0a0a;color:#fca5a5}
label{display:inline-block;min-width:80px;color:#8b98a5}
input,select{padding:8px;border-radius:8px;border:1px solid #38444d;background:#0f1419;color:#e7e9ea;margin:3px 0;width:auto;max-width:100%}
button,.btn{padding:8px 16px;border:0;border-radius:8px;background:#1d9bf0;color:#fff;cursor:pointer;font-size:14px;display:inline-block}
button.green{background:#00ba7c}
button.orange{background:#ff7a00}
.row{margin:8px 0}
table{width:100%;border-collapse:collapse;font-size:13px}
th,td{padding:6px 8px;border-bottom:1px solid #38444d;text-align:left}
th{color:#8b98a5}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
@media(max-width:500px){.grid{grid-template-columns:1fr}}
.tool{display:block;padding:14px;background:#15202b;border-radius:10px;margin-bottom:8px;color:#e7e9ea}
.tool b{display:block;font-size:16px;margin-bottom:4px}
.tool span{color:#8b98a5;font-size:12px}
.pill{display:inline-block;padding:2px 8px;border-radius:10px;background:#38444d;font-size:12px;margin-right:4px}
</style>
</head>
<body>
<div class="wrap">
<h1>游戏开发中心</h1>
<p class="sub">地图 · NPC · 传送 · 坐标调试 · 一站式</p>

<?php if ($msg): ?>
<div class="msg <?php echo (strpos($msg,'错误')!==false)?'err':''; ?>"><?php echo h($msg); ?></div>
<?php endif; ?>

<div class="nav">
<a href="?tab=home" class="<?php echo $tab==='home'?'on':''; ?>">首页</a>
<a href="?tab=goto" class="<?php echo $tab==='goto'?'on':''; ?>">传送调试</a>
<a href="?tab=maps" class="<?php echo $tab==='maps'?'on':''; ?>">地图一览</a>
<a href="?tab=tele" class="<?php echo $tab==='tele'?'on':''; ?>">传送表</a>
<a href="map_editor.php">地图编辑器</a>
</div>

<?php if ($tab === 'home'): ?>
<div class="card">
<h2>常用工具</h2>
<a class="tool" href="map_editor.php">
<b>地图编辑器</b>
<span>改地点、出口、加NPC、加传送 · 可视化操作</span>
</a>
<a class="tool" href="?tab=goto">
<b>传送玩家到坐标</b>
<span>测试地图时把角色瞬移到指定 x/y</span>
</a>
<a class="tool" href="?tab=maps">
<b>地图数据一览</b>
<span>查看已转换的 <?php echo count($mapFileMap); ?> 张地图</span>
</a>
<a class="tool" href="?tab=tele">
<b>传送点列表</b>
<span>编辑器创建的传送 NPC 配置</span>
</a>
</div>

<div class="card">
<h2>开发提示</h2>
<p style="color:#8b98a5;line-height:1.6;margin:0">
1. 改地图结构 → 用<strong style="color:#e7e9ea">地图编辑器</strong><br>
2. 测试某地点 → 用<strong style="color:#e7e9ea">传送调试</strong>把号传过去<br>
3. 加「船夫去长安」→ 编辑器里加 NPC，cmd=20，位置选「地名下方」<br>
4. 方向走不动 → 检查出口是否填了目标 dty<br>
5. 同名地点（如多段玄武大街）→ 不要只靠名字，核对 dty 编号
</p>
</div>

<div class="card">
<h2>快捷坐标（长安）</h2>
<table>
<tr><th>地点</th><th>dtx</th><th>dty</th></tr>
<tr><td>十字街头</td><td>1</td><td>0</td></tr>
<tr><td>玄武大街(一段)</td><td>1</td><td>1</td></tr>
<tr><td>朱雀大街(一段)</td><td>1</td><td>6</td></tr>
<tr><td>白虎大街(一段)</td><td>1</td><td>10</td></tr>
<tr><td>青龙大街(一段)</td><td>1</td><td>15</td></tr>
<tr><td>东海渔村广场</td><td>91</td><td>1</td></tr>
<tr><td>村长家</td><td>91</td><td>0</td></tr>
<tr><td>海底入口</td><td>4</td><td>0</td></tr>
<tr><td>龙宫大门</td><td>2</td><td>0</td></tr>
<tr><td>新手村</td><td>0</td><td>0</td></tr>
</table>
</div>
<?php endif; ?>

<?php if ($tab === 'goto'): ?>
<div class="card">
<h2>传送玩家到坐标</h2>
<p style="color:#8b98a5;font-size:13px">改的是 ache/玩家ID/user.ini 里的地图坐标，保存后进游戏刷新即可。</p>
<form method="post">
<input type="hidden" name="action" value="set_pos">
<div class="row"><label>操作ID</label>
<?php if (!empty($players)): ?>
<select name="wjid">
<?php foreach ($players as $p):
  $pos = read_pos($acheDir, $p);
?>
<option value="<?php echo h($p); ?>"><?php echo h($p); ?> (当前 <?php echo h($pos['x'].','.$pos['y']); ?>)</option>
<?php endforeach; ?>
</select>
<?php else: ?>
<input type="text" name="wjid" placeholder="如 10000001" required>
<?php endif; ?>
</div>
<div class="row"><label>地图 dtx</label><input type="number" name="dtx" value="1" required></div>
<div class="row"><label>地点 dty</label><input type="number" name="dty" value="0" required></div>
<button type="submit" class="green">传送到此坐标</button>
</form>
</div>

<div class="card">
<h2>一键常用地点</h2>
<form method="post" style="margin-bottom:8px">
<input type="hidden" name="action" value="set_pos">
<input type="hidden" name="wjid" value="<?php echo !empty($players)?h($players[0]):'10000001'; ?>">
<input type="hidden" name="dtx" value="1"><input type="hidden" name="dty" value="0">
<button type="submit">长安·十字街头</button>
</form>
<form method="post" style="margin-bottom:8px">
<input type="hidden" name="action" value="set_pos">
<input type="hidden" name="wjid" value="<?php echo !empty($players)?h($players[0]):'10000001'; ?>">
<input type="hidden" name="dtx" value="91"><input type="hidden" name="dty" value="1">
<button type="submit">东海渔村·广场</button>
</form>
<form method="post" style="margin-bottom:8px">
<input type="hidden" name="action" value="set_pos">
<input type="hidden" name="wjid" value="<?php echo !empty($players)?h($players[0]):'10000001'; ?>">
<input type="hidden" name="dtx" value="0"><input type="hidden" name="dty" value="0">
<button type="submit">新手村</button>
</form>
<form method="post" style="margin-bottom:8px">
<input type="hidden" name="action" value="set_pos">
<input type="hidden" name="wjid" value="<?php echo !empty($players)?h($players[0]):'10000001'; ?>">
<input type="hidden" name="dtx" value="4"><input type="hidden" name="dty" value="0">
<button type="submit">海底</button>
</form>
<form method="post">
<input type="hidden" name="action" value="set_pos">
<input type="hidden" name="wjid" value="<?php echo !empty($players)?h($players[0]):'10000001'; ?>">
<input type="hidden" name="dtx" value="2"><input type="hidden" name="dty" value="0">
<button type="submit">龙宫大门</button>
</form>
<p style="color:#8b98a5;font-size:12px">一键按钮默认使用列表中第一个玩家；多号请在上方下拉框选择后再填坐标传送。</p>
</div>
<?php endif; ?>

<?php if ($tab === 'maps'): ?>
<div class="card">
<h2>已注册地图（<?php echo count($mapFileMap); ?>）</h2>
<table>
<tr><th>dtx</th><th>文件</th><th>地点数</th><th></th></tr>
<?php foreach ($mapStats as $dtx => $info): ?>
<tr>
<td><?php echo intval($dtx); ?></td>
<td><?php echo h($info['key']); ?></td>
<td><?php echo intval($info['rooms']); ?></td>
<td><a href="map_editor.php?map=<?php echo h(urlencode($info['key'])); ?>">编辑</a></td>
</tr>
<?php endforeach; ?>
</table>
</div>
<?php endif; ?>

<?php if ($tab === 'tele'): ?>
<div class="card">
<h2>传送点配置</h2>
<p style="color:#8b98a5;font-size:13px">在地图编辑器里添加 cmd=20 的 NPC 时自动写入。编号建议 ≥500。</p>
<?php if (empty($teleports)): ?>
<p>暂无传送点</p>
<?php else: ?>
<table>
<tr><th>编号</th><th>名称</th><th>目标dtx</th><th>目标dty</th></tr>
<?php foreach ($teleports as $id => $t): ?>
<tr>
<td><?php echo intval($id); ?></td>
<td><?php echo h(arr_get($t,'name','')); ?></td>
<td><?php echo intval(arr_get($t,'dtx',0)); ?></td>
<td><?php echo intval(arr_get($t,'dty',0)); ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
<p style="margin-top:12px"><a href="map_editor.php" class="btn">去编辑器添加传送NPC</a></p>
</div>
<?php endif; ?>

<div class="card" style="opacity:0.85">
<p style="margin:0;font-size:12px;color:#8b98a5">
仅供开发测试使用。正式环境请限制访问或加密码。<br>
地图编辑器：<a href="map_editor.php">map_editor.php</a>
</p>
</div>
</div>
</body>
</html>

<?php
header("Content-Type: text/html; charset=utf-8");
include __DIR__ . "/item_editor_lib.php";

$EDITOR_PASS = "";
if ($EDITOR_PASS !== "") {
    session_start();
    if (isset($_POST["login_pass"]) && $_POST["login_pass"] === $EDITOR_PASS) $_SESSION["item_editor_ok"] = 1;
    if (empty($_SESSION["item_editor_ok"])) {
        echo "<!DOCTYPE html><html><head><meta charset=utf-8><title>登录</title></head><body style=\"padding:20px;font-family:sans-serif;\">";
        echo "<h2>物品总编辑器</h2><form method=post>密码：<input type=password name=login_pass> <button>进入</button></form></body></html>";
        exit;
    }
}

$tab = isset($_REQUEST["tab"]) ? $_REQUEST["tab"] : "item";
if (!in_array($tab, array("item","equip","heal"), true)) $tab = "item";
$action = isset($_REQUEST["action"]) ? $_REQUEST["action"] : "list";
$editId = isset($_REQUEST["id"]) ? (int)$_REQUEST["id"] : 0;
$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$msg = ""; $err = "";

$data = wp_load($tab);

// SAVE
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_row"])) {
    $id = (int)$_POST["row_id"];
    if ($id <= 0) { $err = "ID必须大于0"; }
    else {
        if ($tab === "item") {
            $row = array(
                "name" => trim($_POST["name"]),
                "desc" => trim($_POST["desc"]),
                "bean_price" => (int)$_POST["bean_price"],
                "price" => (int)$_POST["price"],
                "level" => (int)$_POST["level"],
                "weight" => (int)$_POST["weight"],
                "bind" => (int)$_POST["bind"],
                "category" => (int)$_POST["category"],
            );
            if ((int)$_POST["buy_price"] > 0) $row["buy_price"] = (int)$_POST["buy_price"];
            if ((int)$_POST["fruit_price"] > 0) $row["fruit_price"] = (int)$_POST["fruit_price"];
        } elseif ($tab === "equip") {
            $row = array(
                "name"=>trim($_POST["name"]),"desc"=>trim($_POST["desc"]),
                "hp"=>(int)$_POST["hp"],"atk"=>(int)$_POST["atk"],"matk"=>(int)$_POST["matk"],"def"=>(int)$_POST["def"],
                "ice_atk"=>(int)$_POST["ice_atk"],"fire_atk"=>(int)$_POST["fire_atk"],"thunder_atk"=>(int)$_POST["thunder_atk"],
                "ice_def"=>(int)$_POST["ice_def"],"fire_def"=>(int)$_POST["fire_def"],"thunder_def"=>(int)$_POST["thunder_def"],
                "level"=>(int)$_POST["level"],"weight"=>(int)$_POST["weight"],"bind"=>(int)$_POST["bind"],
                "price"=>(int)$_POST["price"],"wear"=>(int)$_POST["wear"],"sect"=>(int)$_POST["sect"],"slot"=>(int)$_POST["slot"],
            );
        } else {
            $row = array(
                "name"=>trim($_POST["name"]),
                "amount"=>(int)$_POST["amount"],
                "stat"=>$_POST["stat"]==="蓝"?"蓝":"红",
                "label"=>$_POST["stat"]==="蓝"?"MP":"HP",
            );
        }
        if ($row["name"]==="") $row["name"]="未命名";
        $data[$id] = $row;
        if (wp_save($tab, $data)) {
            $msg = "保存成功 #{$id} ".$row["name"];
            $action = "edit"; $editId = $id;
            $data = wp_load($tab);
        } else $err = "保存失败，检查 data 目录写权限";
    }
}

if ($action === "delete" && $editId > 0 && isset($_GET["confirm"])) {
    unset($data[$editId]);
    wp_save($tab, $data);
    $msg = "已删除 #{$editId}";
    $action = "list"; $editId = 0;
    $data = wp_load($tab);
}

$tabNames = array("item"=>"物品定义","equip"=>"装备属性","heal"=>"药品恢复");
$counts = array("item"=>count(wp_load("item")),"equip"=>count(wp_load("equip")),"heal"=>count(wp_load("heal")));
?>
<!DOCTYPE html>
<html lang="zh-CN"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>物品总编辑器</title>
<style>
body{font-family:sans-serif;margin:0;padding:12px;background:#f0f2f5}
.wrap{max-width:960px;margin:0 auto}
.card{background:#fff;border-radius:10px;padding:14px;margin-bottom:12px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
.msg{background:#e8f5e9;border:1px solid #a5d6a7;padding:10px;border-radius:6px;margin-bottom:10px}
.err{background:#ffebee;border:1px solid #ef9a9a;padding:10px;border-radius:6px;margin-bottom:10px}
.tabs a{display:inline-block;padding:8px 14px;margin:0 4px 8px 0;border-radius:6px 6px 0 0;background:#e0e0e0;color:#333;text-decoration:none}
.tabs a.on{background:#1976d2;color:#fff}
label{display:block;font-size:13px;color:#555;margin:8px 0 2px}
input,textarea,select{width:100%;box-sizing:border-box;padding:8px;border:1px solid #ccc;border-radius:6px;font-size:14px}
textarea{min-height:60px}
.row{display:flex;gap:10px;flex-wrap:wrap}.row>div{flex:1;min-width:110px}
.btn{display:inline-block;padding:8px 12px;border:none;border-radius:6px;color:#fff;background:#1976d2;text-decoration:none;cursor:pointer;margin:3px 3px 3px 0;font-size:13px}
.btn-green{background:#2e7d32}.btn-red{background:#c62828}.btn-gray{background:#757575}
table{width:100%;border-collapse:collapse;font-size:13px}
th,td{padding:6px;border-bottom:1px solid #eee;text-align:left}th{background:#fafafa}
.search{display:flex;gap:8px;margin-bottom:10px}.search input{flex:1}
.tip{font-size:12px;color:#888;line-height:1.5}
.section{font-weight:bold;margin:12px 0 6px;border-bottom:2px solid #1976d2;color:#1565c0;padding-bottom:4px}
</style></head><body>
<div class="wrap">
<h1>📦 物品总编辑器</h1>
<?php if($msg) echo "<div class=msg>".wp_h($msg)."</div>"; ?>
<?php if($err) echo "<div class=err>".wp_h($err)."</div>"; ?>

<div class="card tabs">
<?php foreach($tabNames as $k=>$n){
  $cls = $k===$tab ? "on" : "";
  echo "<a class=\"$cls\" href=\"?tab=$k\">$n (".$counts[$k].")</a>";
} ?>
</div>

<div class="card">
  <a class="btn btn-green" href="?tab=<?php echo $tab; ?>&action=add">➕ 添加</a>
  <a class="btn" href="?tab=<?php echo $tab; ?>&action=list">📋 列表</a>
</div>

<?php if($action==="list"||$action===""): ?>
<div class="card">
<form class="search" method="get">
<input type="hidden" name="tab" value="<?php echo wp_h($tab); ?>">
<input type="hidden" name="action" value="list">
<input type="text" name="q" value="<?php echo wp_h($q); ?>" placeholder="搜索 ID 或 名字">
<button class="btn" type="submit">搜索</button>
</form>
<table>
<tr><th>ID</th><th>名字</th><th>摘要</th><th></th></tr>
<?php
$ids=array_keys($data); sort($ids, SORT_NUMERIC); $shown=0;
foreach($ids as $id){
  $row=$data[$id]; $name=isset($row["name"])?$row["name"]:"";
  if($q!=="" && strpos((string)$id,$q)===false && mb_strpos($name,$q)===false) continue;
  $shown++; if($shown>250){ echo "<tr><td colspan=4>…请缩小搜索</td></tr>"; break; }
  $sum="";
  if($tab==="item") $sum="Lv".(isset($row["level"])?$row["level"]:"")." / 分类".(isset($row["category"])?$row["category"]:"");
  if($tab==="equip") $sum="攻".(isset($row["atk"])?$row["atk"]:0)." 魔".(isset($row["matk"])?$row["matk"]:0)." 防".(isset($row["def"])?$row["def"]:0);
  if($tab==="heal") $sum=(isset($row["stat"])?$row["stat"]:"")."+".(isset($row["amount"])?$row["amount"]:0);
  echo "<tr><td>$id</td><td>".wp_h($name)."</td><td>".wp_h($sum)."</td>";
  echo "<td><a class=btn style=\"padding:3px 8px;font-size:12px\" href=\"?tab=$tab&action=edit&id=$id\">编辑</a></td></tr>";
}
if($shown===0) echo "<tr><td colspan=4>无数据</td></tr>";
?>
</table>
</div>
<?php endif; ?>

<?php
if($action==="add"||$action==="edit"):
  $isEdit = ($action==="edit" && $editId>0 && isset($data[$editId]));
  if($isEdit){ $c=$data[$editId]; $formId=$editId; }
  else {
    if($tab==="item") $c=item_default();
    elseif($tab==="equip") $c=equip_default();
    else $c=heal_default();
    $formId=wp_next_id($data);
    $isEdit=false;
  }
?>
<div class="card">
<h2 style="margin-top:0"><?php echo $isEdit?"编辑":"添加"; ?> — <?php echo wp_h($tabNames[$tab]); ?> #<?php echo (int)$formId; ?></h2>
<form method="post">
<input type="hidden" name="save_row" value="1">
<input type="hidden" name="tab" value="<?php echo wp_h($tab); ?>">
<div class="row">
  <div><label>ID</label><input type="number" name="row_id" value="<?php echo (int)$formId; ?>" <?php echo $isEdit?"readonly":""; ?> required></div>
  <div><label>名字</label><input type="text" name="name" value="<?php echo wp_h(isset($c["name"])?$c["name"]:""); ?>" required></div>
</div>

<?php if($tab==="item"): ?>
<label>描述</label><textarea name="desc"><?php echo wp_h(isset($c["desc"])?$c["desc"]:""); ?></textarea>
<div class="row">
  <div><label>等级</label><input type="number" name="level" value="<?php echo (int)@$c["level"]; ?>"></div>
  <div><label>重量</label><input type="number" name="weight" value="<?php echo (int)@$c["weight"]; ?>"></div>
  <div><label>分类</label><select name="category"><?php foreach(item_categories() as $cid=>$cn){ $s=((int)@$c["category"]===$cid)?" selected":""; echo "<option value=$cid$s>$cid - ".wp_h($cn)."</option>"; } ?></select></div>
  <div><label>绑定</label><select name="bind"><option value=0 <?php echo ((int)@$c["bind"]===0)?"selected":""; ?>>绑定</option><option value=1 <?php echo ((int)@$c["bind"]!==0)?"selected":""; ?>>不绑</option></select></div>
</div>
<div class="row">
  <div><label>银两价</label><input type="number" name="price" value="<?php echo (int)@$c["price"]; ?>"></div>
  <div><label>金豆价</label><input type="number" name="bean_price" value="<?php echo (int)@$c["bean_price"]; ?>"></div>
  <div><label>购买价</label><input type="number" name="buy_price" value="<?php echo (int)@$c["buy_price"]; ?>"></div>
  <div><label>万能果价</label><input type="number" name="fruit_price" value="<?php echo (int)@$c["fruit_price"]; ?>"></div>
</div>
<?php elseif($tab==="equip"): ?>
<label>描述</label><textarea name="desc"><?php echo wp_h(isset($c["desc"])?$c["desc"]:""); ?></textarea>
<div class="section">战斗属性</div>
<div class="row">
  <div><label>HP</label><input type="number" name="hp" value="<?php echo (int)@$c["hp"]; ?>"></div>
  <div><label>攻击</label><input type="number" name="atk" value="<?php echo (int)@$c["atk"]; ?>"></div>
  <div><label>魔攻</label><input type="number" name="matk" value="<?php echo (int)@$c["matk"]; ?>"></div>
  <div><label>防御</label><input type="number" name="def" value="<?php echo (int)@$c["def"]; ?>"></div>
</div>
<div class="row">
  <div><label>冰攻</label><input type="number" name="ice_atk" value="<?php echo (int)@$c["ice_atk"]; ?>"></div>
  <div><label>火攻</label><input type="number" name="fire_atk" value="<?php echo (int)@$c["fire_atk"]; ?>"></div>
  <div><label>雷攻</label><input type="number" name="thunder_atk" value="<?php echo (int)@$c["thunder_atk"]; ?>"></div>
  <div><label>冰防</label><input type="number" name="ice_def" value="<?php echo (int)@$c["ice_def"]; ?>"></div>
  <div><label>火防</label><input type="number" name="fire_def" value="<?php echo (int)@$c["fire_def"]; ?>"></div>
  <div><label>雷防</label><input type="number" name="thunder_def" value="<?php echo (int)@$c["thunder_def"]; ?>"></div>
</div>
<div class="row">
  <div><label>等级</label><input type="number" name="level" value="<?php echo (int)@$c["level"]; ?>"></div>
  <div><label>重量</label><input type="number" name="weight" value="<?php echo (int)@$c["weight"]; ?>"></div>
  <div><label>绑定</label><select name="bind"><option value=0 <?php echo ((int)@$c["bind"]===0)?"selected":""; ?>>绑定</option><option value=1 <?php echo ((int)@$c["bind"]!==0)?"selected":""; ?>>不绑</option></select></div>
  <div><label>价格</label><input type="number" name="price" value="<?php echo (int)@$c["price"]; ?>"></div>
  <div><label>门派</label><input type="number" name="sect" value="<?php echo (int)@$c["sect"]; ?>"></div>
  <div><label>部位 slot</label><input type="number" name="slot" value="<?php echo (int)@$c["slot"]; ?>"></div>
  <div><label>佩戴 wear</label><input type="number" name="wear" value="<?php echo (int)@$c["wear"]; ?>"></div>
</div>
<?php else: ?>
<div class="row">
  <div><label>恢复量</label><input type="number" name="amount" value="<?php echo (int)@$c["amount"]; ?>"></div>
  <div><label>类型</label><select name="stat"><option value="红" <?php echo (@$c["stat"]!=="蓝")?"selected":""; ?>>红 (HP)</option><option value="蓝" <?php echo (@$c["stat"]==="蓝")?"selected":""; ?>>蓝 (MP)</option></select></div>
</div>
<p class="tip">修改后，使用对应药品会按新数值回血/回蓝。</p>
<?php endif; ?>

<div style="margin-top:14px">
<button class="btn btn-green" type="submit">💾 保存</button>
<a class="btn btn-gray" href="?tab=<?php echo $tab; ?>&action=list">返回</a>
<?php if($isEdit): ?>
<a class="btn btn-red" href="?tab=<?php echo $tab; ?>&action=delete&id=<?php echo (int)$formId; ?>&confirm=1" onclick="return confirm('确定删除？');">删除</a>
<?php endif; ?>
</div>
</form>
</div>
<?php endif; ?>

<div class="card tip">
<strong>已数据化</strong>：物品定义(wpxx) <?php echo $counts["item"]; ?> · 装备(zbxx) <?php echo $counts["equip"]; ?> · 药品恢复(dyxx) <?php echo $counts["heal"]; ?><br>
<strong>仍走旧脚本</strong>：复杂使用效果（学技能、开礼包、任务道具等 wpsy 大逻辑），以及装备打造 zbdz 等。<br>
访问：<code>/fqxy/Item/tools/item_editor.php</code> · data 目录需可写 · 可设顶部 $EDITOR_PASS
</div>
</div></body></html>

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

define('WP_DATA_DIR', dirname(__DIR__) . '/data');

function wp_data_file($kind) {
    $map = array(
        'item' => WP_DATA_DIR . '/items.php',
        'equip' => WP_DATA_DIR . '/equipment.php',
        'heal' => WP_DATA_DIR . '/heal.php',
    );
    return isset($map[$kind]) ? $map[$kind] : $map['item'];
}

function wp_load($kind) {
    $f = wp_data_file($kind);
    if (!DbIniStore::isFile($f)) return array();
    $d = include $f;
    return is_array($d) ? $d : array();
}

function wp_export_value($v) {
    if (is_array($v)) {
        $parts = array();
        foreach ($v as $k => $item) {
            $parts[] = "'" . addslashes((string)$k) . "'=>" . wp_export_value($item);
        }
        return "array(" . implode(',', $parts) . ")";
    }
    if (is_string($v)) {
        $v = str_replace(array("\\", "'"), array("\\\\", "\\'"), $v);
        return "'{$v}'";
    }
    if (is_bool($v)) return $v ? '1' : '0';
    if (is_int($v) || is_float($v)) return (string)$v;
    return "''";
}

function wp_save($kind, $arr) {
    $file = wp_data_file($kind);
    if (!is_dir(dirname($file))) @mkdir(dirname($file), 0755, true);
    if (DbIniStore::isFile($file)) @copy($file, $file . '.bak.' . date('Ymd_His'));
    $fp = fopen($file, 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) { fclose($fp); return false; }
    $titles = array('item'=>'物品基础数据','equip'=>'装备数据','heal'=>'药品恢复数据');
    $title = isset($titles[$kind]) ? $titles[$kind] : $kind;
    $out = "<?php\n/**\n * {$title}（编辑器维护）\n * " . date('Y-m-d H:i:s') . "\n */\nreturn array(\n";
    ksort($arr, SORT_NUMERIC);
    foreach ($arr as $id => $row) {
        $out .= "  {$id}=>" . wp_export_value($row) . ",\n";
    }
    $out .= ");\n";
    ftruncate($fp, 0); rewind($fp);
    $ok = fwrite($fp, $out) !== false;
    fflush($fp); flock($fp, LOCK_UN); fclose($fp);
    return $ok;
}

function wp_next_id($data) {
    $max = 0;
    foreach (array_keys($data) as $id) {
        if ((int)$id > $max) $max = (int)$id;
    }
    return $max + 1;
}

function wp_h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function item_default($name = '新物品') {
    return array('name'=>$name,'desc'=>'描述','bean_price'=>2,'price'=>1000,'level'=>1,'weight'=>1,'bind'=>1,'category'=>1);
}
function equip_default($name = '新装备') {
    return array('name'=>$name,'desc'=>'描述','hp'=>0,'atk'=>0,'matk'=>0,'def'=>0,
        'ice_atk'=>0,'fire_atk'=>0,'thunder_atk'=>0,'ice_def'=>0,'fire_def'=>0,'thunder_def'=>0,
        'level'=>1,'weight'=>10,'bind'=>1,'price'=>1000,'wear'=>0,'sect'=>0,'slot'=>3);
}
function heal_default($name = '新药品') {
    return array('name'=>$name,'amount'=>100,'stat'=>'红','label'=>'HP');
}
function item_categories() {
    return array(1=>'书卷/消耗',2=>'材料',3=>'装备',4=>'商城/珍宝',5=>'其它');
}

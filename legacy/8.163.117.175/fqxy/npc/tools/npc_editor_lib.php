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
 * NPC 编辑器核心库
 * - 读写 combat_stats.php（战斗属性）
 * - 读写 dialogue.php（对话展示）
 * - 生成 npc.php 可用的代码片段
 */

define('NPC_DATA_DIR', dirname(__DIR__) . '/data');
define('NPC_COMBAT_FILE', NPC_DATA_DIR . '/combat_stats.php');
define('NPC_DIALOGUE_FILE', NPC_DATA_DIR . '/dialogue.php');

function npc_load_combat() {
    require_once __DIR__ . '/../../../lib/NpcStore.php'; return NpcStore::allCombat();
    if (!DbIniStore::isFile(NPC_COMBAT_FILE)) return array();
    $data = include NPC_COMBAT_FILE;
    return is_array($data) ? $data : array();
}

function npc_load_dialogue() {
    require_once __DIR__ . '/../../../lib/NpcStore.php'; return NpcStore::allDialogue();
    if (!DbIniStore::isFile(NPC_DIALOGUE_FILE)) return array();
    $data = include NPC_DIALOGUE_FILE;
    return is_array($data) ? $data : array();
}

/** 安全写回 PHP return array 文件 */
function npc_save_php_array($file, $arr, $headerComment) {
    if (!is_dir(dirname($file))) {
        mkdir(dirname($file), 0755, true);
    }
    // 备份
    if (DbIniStore::isFile($file)) {
        @copy($file, $file . '.bak.' . date('Ymd_His'));
    }

    $fp = fopen($file, 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    $out = "<?php\n/**\n * {$headerComment}\n * 自动生成于 " . date('Y-m-d H:i:s') . "\n */\nreturn array(\n";
    ksort($arr, SORT_NUMERIC);
    foreach ($arr as $id => $row) {
        $parts = array();
        foreach ($row as $k => $v) {
            if (is_string($v)) {
                $v = str_replace(array("\\", "'"), array("\\\\", "\\'"), $v);
                $parts[] = "'{$k}'=>'{$v}'";
            } elseif (is_int($v) || is_float($v)) {
                $parts[] = "'{$k}'=>{$v}";
            } elseif (is_bool($v)) {
                $parts[] = "'{$k}'=>" . ($v ? '1' : '0');
            }
        }
        $out .= "  {$id}=>array(" . implode(',', $parts) . "),\n";
    }
    $out .= ");\n";

    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, $out) !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

function npc_save_combat($data) {
    require_once __DIR__ . '/../../../lib/NpcStore.php'; NpcStore::replaceCombat($data); // Phase E：DB 为准，文件为镜像
    return npc_save_php_array(NPC_COMBAT_FILE, $data, 'NPC 战斗属性数据（NPC编辑器维护）');
}

function npc_save_dialogue($data) {
    require_once __DIR__ . '/../../../lib/NpcStore.php'; NpcStore::replaceDialogue($data);
    return npc_save_php_array(NPC_DIALOGUE_FILE, $data, 'NPC 对话/展示数据（NPC编辑器维护）');
}

/** 下一个可用 ID（在现有最大 ID + 1） */
function npc_next_id($combat, $dialogue) {
    $max = 0;
    foreach (array_keys($combat) as $id) {
        if ((int)$id > $max) $max = (int)$id;
    }
    foreach (array_keys($dialogue) as $id) {
        if ((int)$id > $max) $max = (int)$id;
    }
    // 避开已知空号段习惯，直接 max+1
    return $max + 1;
}

/** 默认战斗模板 */
function npc_default_combat($name = '新NPC') {
    return array(
        'name' => $name,
        'lv' => 10,
        'hp' => 5000,
        'maxhp' => 5000,
        'mp' => 1000,
        'maxmp' => 1000,
        'atk' => 1000,
        'matk' => 1000,
        'def' => 1000,
        'mdef' => 1000,
        'ice_atk' => 10,
        'fire_atk' => 10,
        'thunder_atk' => 10,
        'ice_def' => 10,
        'fire_def' => 10,
        'thunder_def' => 10,
        'talk' => '哪里来的冒险者？',
    );
}

function npc_default_dialogue($name = '新NPC') {
    return array(
        'name' => $name,
        'desc' => '一个普通的NPC。',
        'can_attack' => 1,
    );
}

/**
 * 生成可粘贴进 npc.php 的代码片段（简单展示型）
 */
function npc_gen_php_snippet($id, $dialogue) {
    $name = isset($dialogue['name']) ? $dialogue['name'] : ('NPC'.$id);
    $desc = isset($dialogue['desc']) ? $dialogue['desc'] : '';
    $canAtk = !isset($dialogue['can_attack']) || $dialogue['can_attack'];

    $lines = array();
    $lines[] = "} elseif (\$npcc=={$id}) {";
    $lines[] = "echo \"<font color=red>{$name}</font>\".\"<br>\";";
    if ($desc !== '') {
        // 支持多行描述
        foreach (explode("\n", $desc) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            $lines[] = "echo \"<font color=black>{$line}</font>\".\"<br>\";";
        }
    }
    if ($canAtk) {
        $lines[] = "\$cmid=\$cmid+1;";
        $lines[] = "\$cdid[]=\$cmid;";
        $lines[] = "\$clj[]=10;";
        $lines[] = "\$npc[]=\$npcc;";
        $lines[] = "echo \"<a href='xy.php?uid=\$wjid&&cmd=\$cmid&&sid=\$a1'><font color=blue>攻击{$name}</font></a>\".\"<br>\";";
    }
    return implode("\n", $lines) . "\n";
}

function npc_h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

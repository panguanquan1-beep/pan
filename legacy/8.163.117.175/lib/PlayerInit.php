<?php
// 统一数据库状态存储：历史 .ini 路径由 DbIniStore 接管，不再写入磁盘。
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

require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/PlayerStore.php';
require_once __DIR__ . '/PlayerDb.php';

/**
 * 玩家初始化：不再根据玩家ID创建任何独立数据表。
 * 背包、仓库、装备、技能、宠物、任务等数据共用 xy_player_* 表，wjid 用于区分玩家。
 * 旧 SQL 通过 PlayerSqlCompat 映射到共享表。
 */
class PlayerInit
{
    const TEMPLATE = 10000001;

    public static function ensure($wjid)
    {
        $wjid = (int)$wjid;
        if ($wjid <= 10000000) return array();

        $db = ItemDb::conn();
        if (!$db) return array();

        // 核心角色资料与银两本来就是共享表，继续按 wjid 初始化。
        $ex = $db->query("SELECT 1 FROM all_zt WHERE wjid=" . $wjid . " LIMIT 1");
        if ($ex && !$ex->num_rows) {
            $db->query("INSERT INTO all_zt (wjid,username,sex,tx,peiou,peiouid,zzmz,zzid,zzfl,dj,mpp,bpmz,bpid,vip,vipjy,gsrl,bbrl,ckrl,emz,lh) VALUES (" . $wjid . ",'','0','','',0,'',0,0,1,0,'',0,0,0,500,1000000,50000000,0,0)");
        }
        if ($ex) $ex->free();

        $ex = $db->query("SELECT 1 FROM all_yl WHERE wjid=" . $wjid . " LIMIT 1");
        if ($ex && !$ex->num_rows) {
            $db->query("INSERT INTO all_yl (wjid,bbyl,ckyl) VALUES (" . $wjid . ",'1314','0')");
        }
        if ($ex) $ex->free();

        // 技能数据使用一张共享表。新玩家没有记录时，补齐原版初始技能两条。
        if (self::tableExists($db, 'xy_player_jnn')) {
            $r = $db->query("SELECT 1 FROM xy_player_jnn WHERE wjid=" . $wjid . " LIMIT 1");
            $empty = ($r && !$r->num_rows);
            if ($r) $r->free();
            if ($empty) {
                $db->query("INSERT INTO xy_player_jnn (id,jnid,jndj,wjid) VALUES (1,15,1," . $wjid . "),(2,1,1," . $wjid . ")");
            }
            // 主动触发技能加载到状态存储，避免新号要先打怪才显示技能
            if (!class_exists('DbIniStore', false)) {
                require_once __DIR__ . '/DbIniStore.php';
            }
            $fqxyDir = realpath(__DIR__ . '/../fqxy');
            if ($fqxyDir === false) {
                $fqxyDir = __DIR__ . '/../fqxy';
            }
            $jnFile = $fqxyDir . '/ache/' . $wjid . '/jn.ini';
            if (!class_exists('iniFile', false)) {
                require_once $fqxyDir . '/class/iniclass.php';
            }
            if (!DbIniStore::fileExists($jnFile)) {
                // jn_ini.php 使用相对路径 include，必须在 fqxy 目录下执行
                $oldWjid = isset($GLOBALS['wjid']) ? $GLOBALS['wjid'] : null;
                $oldCwd = getcwd();
                $GLOBALS['wjid'] = $wjid;
                chdir($fqxyDir);
                include $fqxyDir . '/ini/jn_ini.php';
                if ($oldCwd) {
                    chdir($oldCwd);
                }
                if ($oldWjid !== null) {
                    $GLOBALS['wjid'] = $oldWjid;
                }
            }
        }

        // 声望数据使用一张共享表。补齐 1 至 19 项（含车迟/女儿/祭赛/朱紫/比丘/天法国）。
        // 已有玩家只 INSERT 缺失的 swid（swzz=0），绝不 UPDATE 已有声望值。
        if (self::tableExists($db, 'xy_player_sw')) {
            for ($i = 1; $i <= 19; $i++) {
                $r = $db->query("SELECT 1 FROM xy_player_sw WHERE wjid=" . $wjid . " AND swid=" . $i . " LIMIT 1");
                $missing = ($r && !$r->num_rows);
                if ($r) $r->free();
                if ($missing) {
                    $db->query("INSERT INTO xy_player_sw (swid,swzz,wjid) VALUES (" . $i . ",0," . $wjid . ")");
                }
            }
        }

        self::fixZt($wjid);
        self::ensureYl($wjid);
        PlayerDb::syncChar($wjid);
        return array();
    }

    private static function tableExists($db, $table)
    {
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $r = $db->query("SELECT 1 FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='" . $db->real_escape_string($table) . "' LIMIT 1");
        if (!$r) return false;
        $yes = $r->num_rows > 0;
        $r->free();
        return $yes;
    }

    /** 新角色数据库状态中的等级为空时补默认值；通过 DbIniStore 修改数据库记录，不访问磁盘文件。 */
    public static function fixZt($wjid)
    {
        $base = __DIR__ . '/../fqxy';
        if (!class_exists('iniFile')) require_once $base . '/class/iniclass.php';
        $f = $base . '/ache/' . (int)$wjid . '/zt.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::isFile($f)) return;
        $ini = new iniFile($f);
        $x = $ini->getCategory('玩家信息');
        if (!is_array($x) || (string)(isset($x['等级']) ? $x['等级'] : '') !== '') return;
        $m = PlayerStore::get($wjid, 'ztt');
        $m = isset($m['玩家信息']) ? $m['玩家信息'] : array();
        $set = array('等级' => 1, '背包容量' => 1000000, '仓库容量' => 50000000, '挂售容量' => 500, 'vip等级' => 0, 'vip经验' => 0, '恶名值' => 0);
        if (!empty($m['血']) && isset($x['红'])) $set['红'] = min((int)$x['红'], (int)$m['血']);
        if (!empty($m['蓝']) && isset($x['蓝'])) $set['蓝'] = min((int)$x['蓝'], (int)$m['蓝']);
        foreach ($set as $k => $v) $ini->updItem('玩家信息', array($k => $v));
    }

    /** yl.ini 仅保留旧页面布局状态；银两不再写入任何 INI/状态缓存。 */
    public static function ensureYl($wjid)
    {
        $dir = __DIR__ . '/../fqxy/ache/' . (int)$wjid;
        $f = $dir . '/yl.ini';
        if (!class_exists('DbIniStore', false) || DbIniStore::isFile($f)) return;
        DbIniStore::filePutContents($f, "[玩家]\n");
    }
}

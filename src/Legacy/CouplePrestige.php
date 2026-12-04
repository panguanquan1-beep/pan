<?php
/**
 * 夫妻声望（swid=1）读写与发放
 *
 * 数据主表：xy_player_sw（swid=1 为夫妻声望，与 fqxy/ini/sw_ini.php 的取数口径一致）
 * 缓存同步：ache/{uid}/sw.ini 的『声望值 → 夫妻声望』（该文件已由 DbIniStore 接管）
 *
 * PHP 5.6 兼容。
 */
require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';

class CouplePrestige
{
    const SWID = 1;

    /** 当前夫妻声望 */
    public static function get($pid)
    {
        $db = ItemDb::conn();
        $pid = (int)$pid;
        $st = $db->prepare('SELECT swzz FROM xy_player_sw WHERE swid=? AND wjid=?');
        if (!$st) return 0;
        $swid = self::SWID;
        $st->bind_param('ii', $swid, $pid);
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        $st->close();
        return $r ? (int)$r['swzz'] : 0;
    }

    /** 增加夫妻声望（$add 可为负），成功返回 true */
    public static function add($pid, $add)
    {
        $pid = (int)$pid;
        $add = (int)$add;
        $db = ItemDb::conn();
        if ($add === 0) return true;

        $swid = self::SWID;
        $st = $db->prepare('SELECT swzz FROM xy_player_sw WHERE swid=? AND wjid=?');
        if (!$st) return false;
        $st->bind_param('ii', $swid, $pid);
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        $st->close();

        if (!$r) {
            $st = $db->prepare('INSERT INTO xy_player_sw (swid,swzz,wjid) VALUES (?,?,?)');
            if (!$st) return false;
            $zero = 0;
            $st->bind_param('iii', $swid, $zero, $pid);
            $ok = $st->execute();
            $st->close();
            if (!$ok) return false;
        }

        $st = $db->prepare('UPDATE xy_player_sw SET swzz=swzz+? WHERE swid=? AND wjid=?');
        if (!$st) return false;
        $st->bind_param('iii', $add, $swid, $pid);
        $ok = $st->execute();
        $st->close();

        self::syncIni($pid);
        return (bool)$ok;
    }

    /** 把 DB 最新的夫妻声望写回 sw.ini 缓存（缓存不存在则由 sw_ini.php 自行从库生成） */
    private static function syncIni($pid)
    {
        if (!class_exists('DbIniStore', false)) {
            $root = dirname(__DIR__, 2) . '/web';
            if (is_file($root . '/lib/DbIniStore.php')) require_once $root . '/lib/DbIniStore.php';
        }
        if (!class_exists('DbIniStore', false) || !DbIniStore::isFile('ache/' . (int)$pid . '/sw.ini')) return;
        if (!class_exists('iniFile', false)) {
            $p = dirname(__DIR__, 2) . '/web' . '/class/iniclass.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('iniFile', false)) return;
        $f = new iniFile('ache/' . (int)$pid . '/sw.ini');
        $f->updItem('声望值', array('夫妻声望' => self::get($pid)));
    }
}

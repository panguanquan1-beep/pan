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
 * 任务快速前往：验证目的地是否存在于游戏当前实际加载的地图中。
 * mapid.php 的顺序是：有 map_zone 时走 MapStore；没有时回退到 fqxy/map/{map_key}.php。
 * PHP 5.6 兼容。
 */
class QuestTravel
{
    /**
     * 检查目的地是否存在于当前实际生效的地图。
     * 已迁移区域严格检查 map_loc；未迁移区域检查 mapid.php 回退使用的旧地图 PHP 分支。
     */
    public static function locationExists($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx < 0 || $dty < 0) return false;

        require_once __DIR__ . '/MapStore.php';
        if (MapStore::hasZone($dtx)) {
            return MapStore::loc($dtx, $dty) !== null;
        }

        $mapRoot = dirname(__DIR__) . '/fqxy/map';
        $mapFileMapPath = $mapRoot . '/map_file_map.php';
        if (!DbIniStore::isFile($mapFileMapPath)) return false;
        $mapFileMap = include $mapFileMapPath;
        if (!is_array($mapFileMap) || !isset($mapFileMap[$dtx])) return false;

        // 必须检查 mapid.php 实际 include 的旧地图文件，不能用 map/data/*.php
        // 代替：部分区域的 data 文件与当前运行的旧地图布局并不一致。
        $mapPath = $mapRoot . '/' . basename((string)$mapFileMap[$dtx]) . '.php';
        if (!DbIniStore::isFile($mapPath)) return false;
        $source = @DbIniStore::fileGetContents($mapPath);
        if (!is_string($source) || $source === '') return false;

        // 旧地图按 if ($dty == N) / elseif ($dty==N) 分支渲染。
        // 只接受明确存在的整数分支，不执行或 eval 地图 PHP 文件。
        $quotedY = preg_quote((string)$dty, '/');
        $patterns = array(
            '/\b(?:if|elseif)\s*\(\s*\$dty\s*={2,3}\s*' . $quotedY . '\s*\)/',
            '/\bcase\s+' . $quotedY . '\s*:/'
        );
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $source)) return true;
        }
        return false;
    }

    /**
     * 读取一条任务的快速前往配置；没有配置、费用为0或目的地不存在时返回 null。
     * 返回值只包含 dtx/dty/fee。
     */
    public static function get($quest)
    {
        if (!is_array($quest) || !isset($quest['quick_dtx']) || !isset($quest['quick_dty']) || !isset($quest['quick_fee'])) {
            return null;
        }
        // 1039 已改为在回春药店交仙露；旧数据还留着去仙泉的快速前往，不能再用。
        if (isset($quest['id']) && (int)$quest['id'] === 1039) return null;

        if ($quest['quick_dtx'] === null || $quest['quick_dty'] === null || $quest['quick_dtx'] === '' || $quest['quick_dty'] === '') {
            return null;
        }

        $dtx = (int)$quest['quick_dtx'];
        $dty = (int)$quest['quick_dty'];
        $fee = (int)$quest['quick_fee'];
        if ($dtx < 0 || $dty < 0 || $fee <= 0) return null;
        if (!self::locationExists($dtx, $dty)) return null;

        return array('dtx' => $dtx, 'dty' => $dty, 'fee' => $fee);
    }
}

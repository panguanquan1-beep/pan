<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
class_exists('DbIniStore');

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

        class_exists('MapStore');
        if (MapStore::hasZone($dtx)) {
            return MapStore::loc($dtx, $dty) !== null;
        }

        $mapRoot = dirname(__DIR__, 2) . '/src/Game/World';
        $mapFileMapPath = $mapRoot . '/map_file_map.php';
        if (!DbIniStore::isFile($mapFileMapPath)) return false;
        $mapFileMap = include $mapFileMapPath;
        if (!is_array($mapFileMap) || !isset($mapFileMap[$dtx])) return false;

        // 必须检查 mapid.php 实际 include 的旧地图文件，不能用 map/data/*.php
        // 代替：部分区域的 data 文件与当前运行的旧地图布局并不一致。
        $mapKey = basename((string)$mapFileMap[$dtx]);
        $mapPath = $mapRoot . '/' . $mapKey . '.php';
        if (!DbIniStore::isFile($mapPath)) {
            // 松树林这类区域没有旧的 if/case 地图，格子在 data 里按编号排好。
            $dataPath = $mapRoot . '/data/' . $mapKey . '.php';
            if (!DbIniStore::isFile($dataPath)) return false;
            $rooms = include $dataPath;
            if (!is_array($rooms) || !array_key_exists($dty, $rooms)) return false;
            $room = $rooms[$dty];
            return is_array($room) && isset($room['name']);
        }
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
        if (!is_array($quest)) {
            return null;
        }
        // 小兰的旧任务定义没有快传字段；欢欢在潮水洞穴(1,2)，不要传去普通小海龟所在格。
        if ((int)($quest['id'] ?? 0) === 1101) {
            return self::locationExists(0, 15) ? array('dtx' => 0, 'dty' => 15, 'fee' => 100) : null;
        }
        // 1039 已改为在回春药店交仙露；旧数据还留着去仙泉的快速前往，不能再用。
        if (isset($quest['id']) && (int)$quest['id'] === 1039) return null;

        // 跟小男孩说话的糖葫芦，快传必须落到他站着的歪柳巷，不能落到客栈。
        if (isset($quest['goal_type']) && $quest['goal_type'] === 'talk' && class_exists('QuestDb')) {
            $tid = QuestDb::talkTarget($quest);
            if ($tid > 0 && QuestDb::npcName($tid) === '小男孩' && self::locationExists(1, 51)) {
                $fee = isset($quest['quick_fee']) ? (int)$quest['quick_fee'] : 100;
                if ($fee <= 0) $fee = 100;
                return array('dtx' => 1, 'dty' => 51, 'fee' => $fee);
            }
        }

        if (!isset($quest['quick_dtx'], $quest['quick_dty'], $quest['quick_fee'])
            || $quest['quick_dtx'] === '' || $quest['quick_dty'] === '') {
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

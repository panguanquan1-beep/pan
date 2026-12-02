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
 * 背包底层（按真实 ini 结构重写）
 *
 * ini 结构示例：
 * [书卷id]   序号 = 物品ID
 * [书卷数量] 物品ID = 数量
 * [书卷名字] 物品ID = 名字
 */
class BagHelper
{
    /**
     * [ini文件前缀, id分类名, 名字分类名, 数量分类名, 显示用分类名]
     */
    public static $groups = array(
        array('wp', '书卷id', '书卷名字', '书卷数量', '书卷'),
        array('cl', '材料id', '材料名字', '材料数量', '材料'),
        array('sc', '商城id', '商城名字', '商城数量', '商城'),
        array('dy', '丹药id', '丹药名字', '丹药数量', '丹药'),
        array('rw', '任务id', '任务名字', '任务数量', '任务'),
        array('bx', '宝箱id', '宝箱名字', '宝箱数量', '宝箱'),
    );

    /**
     * 加载玩家全部物品
     */
    public static function loadAllItems($wjid)
    {
        $items = array();
        $wjid  = intval($wjid);

        foreach (self::$groups as $g) {
            $prefix   = $g[0];      // wp / cl / sc ...
            $idCat    = $g[1];      // 书卷id
            $nameCat  = $g[2];      // 书卷名字
            $numCat   = $g[3];      // 书卷数量
            $cateName = $g[4];      // 书卷

            // 先确保 ini 缓存存在（和原系统一样走 *_ini.php）
            $iniLoader = './ini/' . $prefix . '_ini.php';
            if (!DbIniStore::fileExists($iniLoader)) {
                $iniLoader = 'ini/' . $prefix . '_ini.php';
            }
            if (DbIniStore::fileExists($iniLoader)) {
                // 这些文件内部会用 $wjid，并生成 $iniFile
                include $iniLoader;
            }

            // 直接读 ache 下的 ini 文件，更稳
            $iniFilePath = 'ache/' . $wjid . '/' . $prefix . '.ini';
            if (!DbIniStore::fileExists($iniFilePath)) {
                continue;
            }

            $ini = new iniFile($iniFilePath);

            $idMap   = $ini->getCategory($idCat);   // 序号 => 物品ID
            $nameMap = $ini->getCategory($nameCat); // 物品ID => 名字
            $numMap  = $ini->getCategory($numCat);  // 物品ID => 数量

            if (!is_array($idMap)) continue;

            foreach ($idMap as $seq => $itemId) {
                if ($seq === '初始' || $seq === '排序') continue;

                $itemId = intval($itemId);
                if ($itemId <= 0) continue;

                // 数量、名字用「物品ID」做 key
                $num = 0;
                if (isset($numMap[$itemId])) {
                    $num = intval($numMap[$itemId]);
                } elseif (isset($numMap[(string)$itemId])) {
                    $num = intval($numMap[(string)$itemId]);
                }
                if ($num < 1) continue;

                $name = '';
                if (isset($nameMap[$itemId])) {
                    $name = $nameMap[$itemId];
                } elseif (isset($nameMap[(string)$itemId])) {
                    $name = $nameMap[(string)$itemId];
                }
                if ($name === '' || $name === '123') continue;

                $items[] = array(
                    'id'   => $itemId,
                    'name' => $name,
                    'num'  => $num,
                    'cate' => $cateName,
                );
            }
        }

        return $items;
    }

    /** 按分类过滤 */
    public static function filterByCate($items, $cate)
    {
        if ($cate === '' || $cate === '全部') {
            return $items;
        }
        // 装备目前没有独立 ini，先返回空或全部里没有的
        if ($cate === '装备') {
            return array(); // 装备仍走原来的装备页，这里先空
        }
        if ($cate === '其他') {
            // 暂无单独「其他」分类时返回空
            return array();
        }

        $result = array();
        foreach ($items as $it) {
            if ($it['cate'] === $cate) {
                $result[] = $it;
            }
        }
        return $result;
    }

    /** 模糊搜索 */
    public static function search($items, $keyword)
    {
        $keyword = trim($keyword);
        if ($keyword === '') return $items;

        $result = array();
        foreach ($items as $it) {
            if (mb_strpos($it['name'], $keyword, 0, 'UTF-8') !== false) {
                $result[] = $it;
            }
        }
        return $result;
    }
}
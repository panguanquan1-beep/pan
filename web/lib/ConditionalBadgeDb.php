<?php
/**
 * 条件自动徽章：不要求玩家领取，不写入普通成就领取记录。
 * PHP 5.6 compatible.
 * 当前支持条件：vip、level、gm（GM 发放，只展示，无属性效果）。
 *
 * 新增 GM 专属徽章只需：
 * 1. 放入 fqxy/pic/achievement/{key}.png 与同名 {key}_hd.png
 * 2. 在 ConditionalBadgeDb::$GM_DEFS 增加一行（ensureDefs 会 INSERT IGNORE）
 */
require_once __DIR__ . '/ItemDb.php';

class ConditionalBadgeDb
{
    /**
     * GM 专属徽章定义。badge_key 需与图片文件名主干一致。
     * 发放记录在 xy_gm_badge_grant，不走 vip/level 自动条件。
     */
    public static $GM_DEFS = array(
        array(
            'badge_key' => 'xyxxz',
            'badge_name' => '西游先行者',
            'image_path' => 'pic/achievement/xyxxz.png',
            'sort_order' => 50,
            'height_px' => 50,
            'title_id' => 9401,
            'title_color' => '#ff00ff',
        ),
        array(
            'badge_key' => 'zdgg',
            'badge_name' => '子弹giegie',
            'image_path' => 'pic/achievement/zdgg.png',
            'sort_order' => 51,
            'height_px' => 50,
            'title_id' => 9402,
            'title_color' => '#ff00ff',
        ),
        array(
            'badge_key' => 'dage',
            'badge_name' => '达哥',
            'image_path' => 'pic/achievement/dage.png',
            'sort_order' => 52,
            'height_px' => 50,
            'title_id' => 9403,
            'title_color' => '#ff00ff',
        ),
        array(
            'badge_key' => 'jmx',
            'badge_name' => '君莫笑',
            'image_path' => 'pic/achievement/jmx.png',
            'sort_order' => 55,
            'height_px' => 50,
            'title_id' => 9406,
            'title_color' => '#ff00ff',
        ),
    );

    /** 比较数值，避免把数据库里的比较符直接拼进 SQL。 */
    private static function compare($left, $operator, $right)
    {
        $left = (float)$left;
        $right = (float)$right;
        switch ($operator) {
            case '>':  return $left > $right;
            case '=':  return $left == $right;
            case '<=': return $left <= $right;
            case '<':  return $left < $right;
            case '>=':
            default:   return $left >= $right;
        }
    }

    public static function normalizeKey($key)
    {
        $key = strtolower(trim((string)$key));
        if ($key === '' || !preg_match('/^[a-z0-9_]+$/', $key)) {
            return '';
        }
        return $key;
    }

    /**
     * 建表、写入 GM 徽章定义，并修正 vip22 的历史复制错误。
     * 玩家状态页和 GM 后台都会调用，无需手工执行 SQL。
     */
    public static function ensureDefs()
    {
        static $done = false;
        if ($done) {
            return;
        }
        if (!class_exists('PatchFlag', false)) {
            $pf = __DIR__ . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = 'badge_' . md5(serialize(self::$GM_DEFS));
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return;
        }
        $db = ItemDb::conn();
        if (!$db) {
            return;
        }
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $flag)) {
            $done = true;
            return;
        }

        @$db->query("CREATE TABLE IF NOT EXISTS `xy_conditional_badge` (
          `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
          `badge_key` varchar(64) NOT NULL COMMENT '唯一标识，例如 vip_10',
          `badge_name` varchar(100) NOT NULL COMMENT '徽章名称，用作图片提示文字',
          `image_path` varchar(255) NOT NULL COMMENT '相对于 fqxy/ 的图片路径，例如 pic/achievement/vip10.png',
          `condition_type` varchar(32) NOT NULL COMMENT '条件类型：vip、level 或 gm',
          `condition_operator` varchar(2) NOT NULL DEFAULT '>=' COMMENT '比较符：>=、>、=、<=、<',
          `condition_value` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '条件数值',
          `sort_order` int(11) NOT NULL DEFAULT '100' COMMENT '数值越小越靠前',
          `height_px` smallint(5) unsigned NOT NULL DEFAULT '36' COMMENT '图片显示高度，单位px',
          `enabled` tinyint(3) unsigned NOT NULL DEFAULT '1' COMMENT '1启用，0停用',
          `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uk_badge_key` (`badge_key`),
          KEY `idx_enabled_sort` (`enabled`,`sort_order`,`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='条件自动显示徽章定义'");

        @$db->query("CREATE TABLE IF NOT EXISTS `xy_gm_badge_grant` (
          `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
          `player_id` int(10) unsigned NOT NULL,
          `badge_key` varchar(64) NOT NULL,
          `granted_by` varchar(64) NOT NULL DEFAULT '',
          `granted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uk_player_badge` (`player_id`,`badge_key`),
          KEY `idx_badge_key` (`badge_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='GM发放徽章持有记录'");

        // 修正从 VIP10 复制出来、条件值仍小于 22 的 vip22 徽章
        @$db->query("UPDATE `xy_conditional_badge`
            SET `condition_operator`='>=', `condition_value`=22
            WHERE `badge_key`='vip22' AND `condition_type`='vip' AND `condition_value`<22");
        @$db->query("UPDATE `xy_conditional_badge`
            SET `badge_name`='土豪就是任性'
            WHERE `badge_key`='vip22' AND (`badge_name`='' OR `badge_name`='VIP10徽章')");

        // 一次性迁移：原 28px 的徽章统一改为 50px（只跑一次，之后手动改的尺寸不会被覆盖）
        $mig = @$db->query("SELECT 1 FROM `xy_conditional_badge` WHERE `badge_key`='__meta_h50' LIMIT 1");
        if ($mig && !$mig->fetch_row()) {
            @$db->query("UPDATE `xy_conditional_badge` SET `height_px`=50 WHERE `height_px`=28");
            @$db->query("INSERT IGNORE INTO `xy_conditional_badge`
                (`badge_key`,`badge_name`,`image_path`,`condition_type`,`condition_operator`,`condition_value`,`sort_order`,`height_px`,`enabled`)
                VALUES ('__meta_h50','迁移标记','pic/achievement/none.png','meta','=',0,9999,50,0)");
        }
        if ($mig) $mig->free();

        $st = @$db->prepare("INSERT IGNORE INTO `xy_conditional_badge`
            (`badge_key`,`badge_name`,`image_path`,`condition_type`,`condition_operator`,`condition_value`,`sort_order`,`height_px`,`enabled`)
            VALUES (?,?,?,'gm','=',0,?,?,1)");
        if ($st) {
            foreach (self::$GM_DEFS as $def) {
                $key = self::normalizeKey(isset($def['badge_key']) ? $def['badge_key'] : '');
                $name = isset($def['badge_name']) ? (string)$def['badge_name'] : '';
                $path = isset($def['image_path']) ? (string)$def['image_path'] : '';
                $sort = isset($def['sort_order']) ? (int)$def['sort_order'] : 100;
                $height = isset($def['height_px']) ? (int)$def['height_px'] : 50;
                if ($key === '' || $name === '' || $path === '') {
                    continue;
                }
                $st->bind_param('sssii', $key, $name, $path, $sort, $height);
                $st->execute();
            }
            $st->close();
        }

        self::ensureBoundTitles($db);
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
        $done = true;
    }

    public static function gmDefs()
    {
        self::ensureDefs();
        $db = ItemDb::conn();
        if (!$db) {
            return array();
        }
        $rows = array();
        $res = @$db->query("SELECT badge_key,badge_name,image_path,sort_order,height_px,enabled
            FROM xy_conditional_badge
            WHERE condition_type='gm'
            ORDER BY sort_order ASC,id ASC");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $rows[] = $row;
            }
            $res->free();
        }
        return $rows;
    }

    public static function isGmBadge($key)
    {
        $key = self::normalizeKey($key);
        if ($key === '') {
            return false;
        }
        self::ensureDefs();
        $db = ItemDb::conn();
        if (!$db) {
            return false;
        }
        $st = $db->prepare("SELECT 1 FROM xy_conditional_badge WHERE badge_key=? AND condition_type='gm' LIMIT 1");
        if (!$st) {
            return false;
        }
        $st->bind_param('s', $key);
        $st->execute();
        $res = $st->get_result();
        $ok = $res && $res->fetch_row();
        $st->close();
        return (bool)$ok;
    }

    public static function badgeName($key)
    {
        $key = self::normalizeKey($key);
        if ($key === '') {
            return '';
        }
        self::ensureDefs();
        $db = ItemDb::conn();
        if (!$db) {
            return $key;
        }
        $st = $db->prepare("SELECT badge_name FROM xy_conditional_badge WHERE badge_key=? LIMIT 1");
        if (!$st) {
            return $key;
        }
        $st->bind_param('s', $key);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return ($row && $row['badge_name'] !== '') ? $row['badge_name'] : $key;
    }

    public static function grantedKeySet($wjid)
    {
        $wjid = (int)$wjid;
        $out = array();
        if ($wjid <= 0) {
            return $out;
        }
        self::ensureDefs();
        $db = ItemDb::conn();
        if (!$db) {
            return $out;
        }
        $st = $db->prepare("SELECT badge_key FROM xy_gm_badge_grant WHERE player_id=?");
        if (!$st) {
            return $out;
        }
        $st->bind_param('i', $wjid);
        $st->execute();
        $res = $st->get_result();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $k = self::normalizeKey($row['badge_key']);
                if ($k !== '') {
                    $out[$k] = true;
                }
            }
        }
        $st->close();
        return $out;
    }

    public static function hasGrant($wjid, $badgeKey)
    {
        $key = self::normalizeKey($badgeKey);
        if ($key === '') {
            return false;
        }
        $set = self::grantedKeySet($wjid);
        return isset($set[$key]);
    }

    public static function boundTitleId($badgeKey)
    {
        $key = self::normalizeKey($badgeKey);
        if ($key === '') {
            return 0;
        }
        foreach (self::$GM_DEFS as $def) {
            $k = self::normalizeKey(isset($def['badge_key']) ? $def['badge_key'] : '');
            if ($k === $key) {
                return isset($def['title_id']) ? (int)$def['title_id'] : 0;
            }
        }
        return 0;
    }

    /** 发放时授予绑定称号（已有则不升级）；收回时删除该称号。 */
    public static function syncBoundTitle($wjid, $badgeKey, $give)
    {
        $wjid = (int)$wjid;
        $tid = self::boundTitleId($badgeKey);
        if ($wjid <= 0 || $tid <= 0) {
            return;
        }
        require_once __DIR__ . '/TitleDb.php';
        if ($give) {
            TitleDb::grantOnce($wjid, $tid);
        } else {
            TitleDb::revoke($wjid, $tid);
        }
    }

    private static function ensureBoundTitles($db)
    {
        $chk = @$db->query("SHOW TABLES LIKE 'title_def'");
        if (!$chk || $chk->num_rows < 1) {
            return;
        }
        if ($chk) {
            $chk->free();
        }
        $st = @$db->prepare("INSERT IGNORE INTO `title_def`
            (`id`,`name`,`disp`,`suffix`,`color`,`upgradeable`,`attr`,`per_use`,`sort`,`item_id`)
            VALUES (?,?,?,'',?,0,'hp',0,?,0)");
        $up = @$db->prepare("UPDATE `title_def` SET `name`=?,`disp`=?,`suffix`='',`color`=?,`upgradeable`=0,`per_use`=0 WHERE `id`=?");
        if ($st || $up) {
            foreach (self::$GM_DEFS as $def) {
                $tid = isset($def['title_id']) ? (int)$def['title_id'] : 0;
                $name = isset($def['badge_name']) ? (string)$def['badge_name'] : '';
                $color = isset($def['title_color']) ? (string)$def['title_color'] : '#ff00ff';
                $sort = isset($def['sort_order']) ? (int)$def['sort_order'] : 100;
                if ($tid <= 0 || $name === '') {
                    continue;
                }
                if ($st) {
                    $st->bind_param('isssi', $tid, $name, $name, $color, $sort);
                    $st->execute();
                }
                if ($up) {
                    $up->bind_param('sssi', $name, $name, $color, $tid);
                    $up->execute();
                }
            }
        }
        if ($st) {
            $st->close();
        }
        if ($up) {
            $up->close();
        }
        // 已发放但还没有称号的玩家，补上同名称号
        $chk2 = @$db->query("SHOW TABLES LIKE 'player_title'");
        if (!$chk2 || $chk2->num_rows < 1) {
            return;
        }
        if ($chk2) {
            $chk2->free();
        }
        $res = @$db->query("SELECT player_id,badge_key FROM xy_gm_badge_grant");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                self::syncBoundTitle((int)$row['player_id'], $row['badge_key'], true);
            }
            $res->free();
        }
    }

    /** @return bool */
    public static function grant($wjid, $badgeKey, $operator = '')
    {
        $wjid = (int)$wjid;
        $key = self::normalizeKey($badgeKey);
        if ($wjid <= 0 || !self::isGmBadge($key)) {
            return false;
        }
        $db = ItemDb::conn();
        if (!$db) {
            return false;
        }
        $by = substr(trim((string)$operator), 0, 64);
        $st = $db->prepare("INSERT IGNORE INTO xy_gm_badge_grant (player_id,badge_key,granted_by) VALUES (?,?,?)");
        if (!$st) {
            return false;
        }
        $st->bind_param('iss', $wjid, $key, $by);
        $ok = $st->execute();
        $st->close();
        if ($ok) {
            self::syncBoundTitle($wjid, $key, true);
        }
        return (bool)$ok;
    }

    /** @return bool */
    public static function revoke($wjid, $badgeKey)
    {
        $wjid = (int)$wjid;
        $key = self::normalizeKey($badgeKey);
        if ($wjid <= 0 || $key === '') {
            return false;
        }
        self::ensureDefs();
        $db = ItemDb::conn();
        if (!$db) {
            return false;
        }
        $st = $db->prepare("DELETE FROM xy_gm_badge_grant WHERE player_id=? AND badge_key=?");
        if (!$st) {
            return false;
        }
        $st->bind_param('is', $wjid, $key);
        $ok = $st->execute();
        $st->close();
        if ($ok) {
            self::syncBoundTitle($wjid, $key, false);
        }
        return (bool)$ok;
    }

    /**
     * 当前所有（或指定徽章的）GM 发放持有人。
     * 每行含 player_id, player_name, badge_key, badge_name, granted_by, granted_at。
     */
    public static function holders($badgeKey = '')
    {
        self::ensureDefs();
        $db = ItemDb::conn();
        if (!$db) {
            return array();
        }
        $key = self::normalizeKey($badgeKey);
        if ($key !== '') {
            $st = $db->prepare("SELECT g.player_id,g.badge_key,g.granted_by,g.granted_at,d.badge_name
                FROM xy_gm_badge_grant g
                LEFT JOIN xy_conditional_badge d ON d.badge_key=g.badge_key
                WHERE g.badge_key=?
                ORDER BY g.granted_at DESC,g.id DESC");
            if (!$st) {
                return array();
            }
            $st->bind_param('s', $key);
        } else {
            $st = $db->prepare("SELECT g.player_id,g.badge_key,g.granted_by,g.granted_at,d.badge_name
                FROM xy_gm_badge_grant g
                LEFT JOIN xy_conditional_badge d ON d.badge_key=g.badge_key
                ORDER BY g.granted_at DESC,g.id DESC");
            if (!$st) {
                return array();
            }
        }
        $st->execute();
        $res = $st->get_result();
        $rows = array();
        $ids = array();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $rows[] = $row;
                $ids[(int)$row['player_id']] = (int)$row['player_id'];
            }
        }
        $st->close();
        $names = self::playerNames($ids);
        foreach ($rows as $i => $row) {
            $pid = (int)$row['player_id'];
            $rows[$i]['player_name'] = isset($names[$pid]) ? $names[$pid] : '';
            if (!isset($row['badge_name']) || $row['badge_name'] === null || $row['badge_name'] === '') {
                $rows[$i]['badge_name'] = $row['badge_key'];
            }
        }
        return $rows;
    }

    private static function playerNames($ids)
    {
        $out = array();
        if (!$ids) {
            return $out;
        }
        $db = ItemDb::conn();
        if (!$db) {
            return $out;
        }
        $in = implode(',', array_map('intval', $ids));
        $res = @$db->query("SELECT wjid AS id, username AS name FROM all_zt WHERE wjid IN ($in)");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $name = trim((string)$row['name']);
                if ($name !== '') {
                    $out[(int)$row['id']] = $name;
                }
            }
            $res->free();
        }
        $res = @$db->query("SELECT player_id AS id, name FROM player_char WHERE player_id IN ($in)");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $pid = (int)$row['id'];
                $name = trim((string)$row['name']);
                if ($name !== '' && !isset($out[$pid])) {
                    $out[$pid] = $name;
                }
            }
            $res->free();
        }
        return $out;
    }

    /**
     * 取得当前玩家符合条件的徽章 HTML。
     * $vip 和 $level 使用状态页已经读取的数据，不额外读取玩家资料。
     * condition_type=gm 的徽章仅在 xy_gm_badge_grant 有记录时显示。
     */
    public static function render($wjid, $vip, $level)
    {
        $wjid = (int)$wjid;
        if ($wjid <= 0) return '';

        $db = ItemDb::conn();
        if (!$db) return '';
        self::ensureDefs();

        $sql = "SELECT badge_key,badge_name,image_path,condition_type,condition_operator,condition_value,sort_order,height_px
                FROM xy_conditional_badge
                WHERE enabled=1
                ORDER BY sort_order ASC,id ASC";
        $result = $db->query($sql);
        if (!$result) return '';

        $gameRoot = dirname(__DIR__) . '/fqxy';
        $html = '';
        $gmKeys = null;

        while ($row = $result->fetch_assoc()) {
            $type = isset($row['condition_type']) ? strtolower(trim($row['condition_type'])) : '';
            if ($type === 'gm') {
                if ($gmKeys === null) {
                    $gmKeys = self::grantedKeySet($wjid);
                }
                $key = self::normalizeKey(isset($row['badge_key']) ? $row['badge_key'] : '');
                if ($key === '' || !isset($gmKeys[$key])) {
                    continue;
                }
            } elseif ($type === 'vip') {
                $currentValue = (int)$vip;
                $operator = isset($row['condition_operator']) ? $row['condition_operator'] : '>=';
                $target = isset($row['condition_value']) ? (float)$row['condition_value'] : 0;
                if (!self::compare($currentValue, $operator, $target)) continue;
            } elseif ($type === 'level') {
                $currentValue = (int)$level;
                $operator = isset($row['condition_operator']) ? $row['condition_operator'] : '>=';
                $target = isset($row['condition_value']) ? (float)$row['condition_value'] : 0;
                if (!self::compare($currentValue, $operator, $target)) continue;
            } else {
                // 未支持的条件类型不显示，避免错误展示。
                continue;
            }

            $image = isset($row['image_path']) ? trim($row['image_path']) : '';
            // 只允许 fqxy 目录内的相对图片路径，拒绝外部网址和目录穿越。
            if ($image === '' || strpos($image, '..') !== false || !preg_match('/^[A-Za-z0-9_\/-]+\.(png|gif|jpg|jpeg|webp)$/i', $image)) {
                continue;
            }

            $diskPath = $gameRoot . '/' . $image;
            if (!is_file($diskPath)) continue;
            // 有高清重制版 xxx_hd.png 时优先使用（显示尺寸仍按 height_px 限制）
            $hdImage = preg_replace('/\.(png|gif|jpg|jpeg|webp)$/i', '_hd.png', $image);
            if ($hdImage !== $image && is_file($gameRoot . '/' . $hdImage)) $image = $hdImage;

            $height = isset($row['height_px']) ? (int)$row['height_px'] : 36;
            if ($height < 12 || $height > 120) $height = 36;
            $name = isset($row['badge_name']) ? (string)$row['badge_name'] : '';
            $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $src = '/fqxy/' . ltrim($image, '/');
            // 图片更新后立即生效；卷轴展开类动图（只播一次）每次打开页面都重新播放
            $src .= '?v=' . @filemtime($gameRoot . '/' . $image);
            if (isset($row['badge_key']) && $row['badge_key'] === 'xyxxz') {
                $src .= '&t=' . str_replace('.', '', (string)microtime(true));
            }

            $html .= '<img src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '"'
                . ' alt="' . $safeName . '" title="' . $safeName . '"'
                . ' style="height:' . $height . 'px;max-width:220px;width:auto;vertical-align:middle;" /> ';
        }

        $result->free();
        return $html;
    }
}
?>

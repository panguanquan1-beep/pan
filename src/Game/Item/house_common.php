<?php
/** 住宅页面共用函数；PHP 5.6 兼容。 */
if (!class_exists('HouseDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('HouseDb');
}
require_once __DIR__ . '/../Front/helpers.php';

if (!function_exists('xy_house_h')) {
    function xy_house_h($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('xy_house_type_name')) {
    function xy_house_type_name($type)
    {
        $names = array('residence' => '民宅', 'mansion' => '豪宅', 'official' => '官宅');
        return isset($names[$type]) ? $names[$type] : '住宅';
    }
}

if (!function_exists('xy_house_context')) {
    /** $npcParam=0 表示玩家自己的房屋；正整数表示要访问的住宅实例 ID。 */
    function xy_house_context($npcParam, $playerId)
    {
        $npcParam = trim((string)$npcParam);
        $house = null;
        $instanceId = 0;
        if ($npcParam !== '' && ctype_digit($npcParam) && (int)$npcParam > 0) {
            $instanceId = (int)$npcParam;
            $house = HouseDb::houseByInstance($instanceId);
        } else {
            $house = HouseDb::activeHouse((int)$playerId);
            if ($house && isset($house['house_instance_id'])) $instanceId = (int)$house['house_instance_id'];
        }
        if (!$house) return array(null, 0, false);
        return array($house, $instanceId, HouseDb::canVisitHouse($house, (int)$playerId));
    }
}

if (!function_exists('xy_house_room_param')) {
    /** 房间链接参数格式：住宅实例ID:房间代码。 */
    function xy_house_room_param($instanceId, $roomCode)
    {
        return (int)$instanceId . ':' . preg_replace('/[^a-z0-9_]/i', '', (string)$roomCode);
    }
}

if (!function_exists('xy_house_parse_room_param')) {
    function xy_house_parse_room_param($param, $fallbackInstanceId)
    {
        $param = (string)$param;
        $parts = explode(':', $param, 2);
        if (count($parts) === 2 && ctype_digit($parts[0])) {
            return array((int)$parts[0], preg_replace('/[^a-z0-9_]/i', '', $parts[1]));
        }
        return array((int)$fallbackInstanceId, preg_replace('/[^a-z0-9_]/i', '', $param));
    }
}

if (!function_exists('xy_house_link')) {
    function xy_house_link($text, $page, $npcParam = 0, $color = 'blue')
    {
        return cmd_a($text, (int)$page, $npcParam, $color);
    }
}
?>

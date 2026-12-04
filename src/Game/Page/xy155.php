<?php
/** 新数据库住宅入口：支持玩家自有住宅及地图官宅入口。PHP 5.6 兼容。 */
require_once __DIR__ . '/../Item/house_common.php';

$playerId = isset($wjid) ? (int)$wjid : 0;
$npcParam = isset($npcc) ? trim((string)$npcc) : '0';

try {
    if (!HouseDb::schemaReady()) {
        echo "<font color=red>住宅数据库尚未安装完整，请检查住宅系统数据库表。</font><br>";
    } else {
        list($house, $instanceId, $canVisit) = xy_house_context($npcParam, $playerId);

        if (!$house) {
            if ($npcParam !== '' && ctype_digit($npcParam) && (int)$npcParam > 0) {
                echo "<font color=red>这座官宅不存在、尚未开放，或入口已经关闭。</font><br>";
            } else {
                echo "<font color=black>你目前还没有可进入的住宅。</font><br>";
                echo "<font color=black>可以前往开封广场的房屋管理处购买住宅。</font><br>";
            }
        } elseif (!$canVisit) {
            echo "<font color=red>你没有进入这套住宅的权限。</font><br>";
        } else {
            $houseType = (string)$house['house_type'];
            $rooms = HouseDb::rooms($houseType, true);
            $roomGrid = array();
            foreach ($rooms as $room) {
                $x = (int)$room['map_x'];
                $y = (int)$room['map_y'];
                if ($x < -2 || $x > 2 || $y < -2 || $y > 2) continue;
                $roomGrid[$y][$x] = $room;
            }

            echo "<font color=red><b>" . xy_house_h($house['house_name']) . "</b></font><br>";
            echo "<font color=black>房屋类型：" . xy_house_h(xy_house_type_name($houseType)) . "</font><br>";
            if (!empty($house['location_name'])) {
                echo "<font color=black>所在地：" . xy_house_h($house['location_name']) . "</font><br>";
            }
            echo "---------------------<br>";
            echo "<font color=black><b>住宅小地图</b></font><br>";
            echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse:collapse;text-align:center;width:100%;font-size:12px;'>";
            for ($y = -2; $y <= 2; $y++) {
                echo '<tr>';
                for ($x = -2; $x <= 2; $x++) {
                    if (isset($roomGrid[$y][$x])) {
                        $room = $roomGrid[$y][$x];
                        if ((int)$room['has_access'] === 1) {
                            $param = xy_house_room_param($instanceId, $room['room_code']);
                            $label = xy_house_link(xy_house_h($room['room_name']), 156, $param, 'blue');
                        } else {
                            $label = "<font color=gray>" . xy_house_h($room['room_name']) . "<br>（未开放）</font>";
                        }
                        echo "<td style='width:20%;background:#f8f8f8;'>" . $label . "</td>";
                    } else {
                        echo "<td style='width:20%;color:#bbb;background:#fff;'>·</td>";
                    }
                }
                echo '</tr>';
            }
            echo '</table>';
            echo "<font color=gray>点击房间名称进入；灰色房间表示该住宅类型暂不开放。</font><br>";
            echo "---------------------<br><font color=black><b>房间列表</b></font><br>";
            foreach ($rooms as $room) {
                if ((int)$room['has_access'] === 1) {
                    $param = xy_house_room_param($instanceId, $room['room_code']);
                    echo xy_house_link(xy_house_h($room['room_name']), 156, $param) . "<br>";
                } else {
                    echo "<font color=gray>" . xy_house_h($room['room_name']) . "（未开放）</font><br>";
                }
            }
        }
    }
} catch (Exception $e) {
    error_log('New house entry failed: ' . $e->getMessage());
    echo "<font color=red>住宅入口读取失败，请检查数据库连接和住宅表结构。</font><br>";
}

echo "---------------------<br>";
echo xy_house_link('返回游戏', 2, 0) . "<br>";
include('fhgame.php');
include('./State/jsini.php');
?>
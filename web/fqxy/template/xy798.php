<?php
/**
 * 玄武门【金玉满堂】：参考服在未拥有该房屋时只显示这句。
 * 拥有同名官宅时走已有住宅进入逻辑。
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    if (!class_exists('Xuanwumen', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('Xuanwumen');
}
    $entered = false;
    try {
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
        if (class_exists('HouseDb') && HouseDb::schemaReady()) {
            $houses = HouseDb::officialHousesAt('1', '5');
            if ($houses) {
                foreach ($houses as $house) {
                    $hn = isset($house['house_name']) ? $house['house_name'] : '';
                    if (strpos($hn, '金玉满堂') === false) continue;
                    if (HouseDb::canVisitHouse($house, (int)$wjid)) {
                        echo "请从场景中的官宅入口进入【金玉满堂】。<br/>";
                        $entered = true;
                        break;
                    }
                }
            }
        }
    } catch (Exception $e) {
        $entered = false;
    }
    if (!$entered) {
        echo "你没有该房屋的所有权！<br/>";
    }
    echo Xuanwumen::link('返回游戏', 2, 0) . "<br/>";
    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}

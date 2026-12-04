<?php

/**
 * 旧类搬进 src/Legacy 之后，用这个函数找到仍留在站点里的 fqxy 和 lib。
 * 不走 AppConfig，避免代理层再绕回旧根目录配置。
 */
function hxxy_wan(): string
{
    static $found = null;
    if ($found !== null) {
        return $found;
    }
    $d = dirname(__DIR__);
    for ($i = 0; $i < 6; $i++) {
        if (is_dir($d . '/fqxy') && is_dir($d . '/lib')) {
            $found = $d;

            return $found;
        }
        if (is_dir($d . '/web/fqxy') && is_dir($d . '/web/lib')) {
            $found = $d . '/web';

            return $found;
        }
        $p = dirname($d);
        if ($p === $d) {
            break;
        }
        $d = $p;
    }
    $found = dirname(__DIR__, 2) . '/web';

    return $found;
}

/** 玩家点开的页面现在在 src/Game，不再到网站目录里找。 */
function hxxy_play(): string
{
    return dirname(__DIR__, 2) . '/src/Game';
}

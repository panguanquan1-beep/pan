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
        if (is_dir($d . '/legacy')) {
            $names = scandir($d . '/legacy');
            if (is_array($names)) {
                foreach ($names as $name) {
                    if ($name === '.' || $name === '..') {
                        continue;
                    }
                    $cand = $d . '/legacy/' . $name;
                    if (is_dir($cand . '/fqxy') && is_dir($cand . '/lib')) {
                        $found = $cand;

                        return $found;
                    }
                }
            }
        }
        $p = dirname($d);
        if ($p === $d) {
            break;
        }
        $d = $p;
    }
    $found = dirname(__DIR__, 2) . '/legacy/8.163.117.175';

    return $found;
}

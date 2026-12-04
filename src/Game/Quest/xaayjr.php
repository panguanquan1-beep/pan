<?php
/**
 * 【相亲相爱一家人】初创者展厅：西游先锋初创者合影
 * 名单实时取自 all_zt（截止当前已注册的全部玩家昵称）。
 * 排布按竖屏手机预览设计：5 列网格、行数尽量少且左右对称；
 * 一颗小子弹站在整张合影的正中心，最新注册的一位站在前排正中。
 */

$__xaayjr_root = dirname(__DIR__);
$__aay_names = array();
try {
    $__lib = dirname(__DIR__, 3) . '/src/Legacy/ItemDb.php';
    if (is_file($__lib)) require_once $__lib;
    if (class_exists('ItemDb')) {
        $__conn = ItemDb::conn();
        if ($__conn) {
            $__rs = $__conn->query("SELECT wjid,username FROM all_zt WHERE username IS NOT NULL AND username<>'' ORDER BY wjid ASC");
            if ($__rs) {
                while ($__row = $__rs->fetch_assoc()) {
                    $__nm = trim($__row['username']);
                    if ($__nm === '') continue;
                    $__aay_names[] = array('wjid' => (int)$__row['wjid'], 'name' => $__nm);
                }
                $__rs->free();
            }
        }
    }
} catch (Exception $e) {
    $__aay_names = array();
}

$__bullet = null;          // 一颗小子弹
$__others = array();       // 其余玩家（按注册顺序）
$__newest = null;          // 最新注册的一位
foreach ($__aay_names as $__p) {
    if ($__bullet === null && strpos($__p['name'], '小子弹') !== false) { $__bullet = $__p['name']; continue; }
    $__others[] = $__p['name'];
}
if ($__others) $__newest = array_pop($__others);

$__palette = array('#B22222', '#1E5AA8', '#2E7D32', '#C2185B', '#8E24AA', '#00695C', '#E65100', '#3949AB', '#6D4C41', '#00838F', '#5E35B1', '#33691E');
$__cols = 5;   // 竖屏 5 列，一屏放得下，左右对称

// 整块水平居中：标题、人数、相框都摆在页面正中间
echo '<div style="text-align:center;margin:4px 0 0;">';
echo '<div style="text-align:center;margin:0;"><font color="#8B0000" size="4"><b>西游先锋初创者合影</b></font></div>';
echo '<div style="text-align:center;margin:0;"><font color="#666666">开服至今，先后来到这里的 ' . count($__aay_names) . ' 位同道</font></div>';
// 相框用块级 + 左右 auto：无论外层是文字行还是窄容器，都对齐屏幕中线
echo '<div style="display:block;width:320px;max-width:100%;margin:6px auto 0;border:4px double #B8860B;padding:8px 6px;background:#FFFDF5;text-align:center;box-sizing:border-box;">';

if (empty($__aay_names)) {
    echo '<font color="#888888">照片还空着，等第一位同道落座。</font>';
} else {
    $__total = count($__aay_names);
    $__rows = (int)ceil($__total / $__cols);
    $__gridRows = $__rows > 1 ? $__rows - 1 : 0;   // 最后一排单独居中排，前后左右才对称
    $__grid = array_fill(0, max(1, $__gridRows), array_fill(0, $__cols, null));

    $__midCol = (int)floor(($__cols - 1) / 2);
    // 整张合影的正中一排（前排单独算一行），并夹在网格行范围内
    $__midRow = (int)floor(($__rows - 1) / 2);
    if ($__gridRows > 0 && $__midRow > $__gridRows - 1) $__midRow = $__gridRows - 1;
    // 一颗小子弹站在正中间那一排的正中央
    if ($__gridRows > 0 && $__bullet !== null) $__grid[$__midRow][$__midCol] = $__bullet;

    $__queue = $__others;   // 不含子弹与最新注册者
    $__qi = 0;
    for ($__r = 0; $__r < $__gridRows; $__r++) {
        for ($__c = 0; $__c < $__cols; $__c++) {
            if ($__grid[$__r][$__c] !== null) continue;
            if ($__qi >= count($__queue)) continue;
            $__grid[$__r][$__c] = $__queue[$__qi++];
        }
    }

    // 前排：剩下的名字整排居中；最新注册的站在前排正中偏右一格
    $__front = array_slice($__queue, $__qi);
    if ($__gridRows === 0 && $__bullet !== null) $__front[] = $__bullet;
    if ($__newest !== null) array_splice($__front, (int)ceil(count($__front) / 2), 0, array($__newest));

    echo '<style type="text/css">'
       . '.xaayjr-neox{display:inline-block;font-size:15px;font-weight:900;letter-spacing:2px;line-height:1.6;'
       . 'background:linear-gradient(90deg,#FFD700,#FF5A00,#FF00A8,#00E0FF,#7DFF00,#FFD700);'
       . 'background-size:300% 100%;-webkit-background-clip:text;background-clip:text;'
       . 'color:transparent;-webkit-text-fill-color:transparent;'
       . '-webkit-filter:drop-shadow(0 0 4px rgba(255,120,0,.85));filter:drop-shadow(0 0 4px rgba(255,120,0,.85));'
       . 'animation:xaayjrFlow 4s linear infinite,xaayjrBreath 1.8s ease-in-out infinite;}'
       . '@keyframes xaayjrFlow{0%{background-position:0% 50%}100%{background-position:300% 50%}}'
       . '@keyframes xaayjrBreath{0%,100%{-webkit-filter:drop-shadow(0 0 3px rgba(255,120,0,.7));filter:drop-shadow(0 0 3px rgba(255,120,0,.7))}'
       . '50%{-webkit-filter:drop-shadow(0 0 9px rgba(255,215,0,.95));filter:drop-shadow(0 0 9px rgba(255,215,0,.95))}}'
       . '</style>';

    echo '<table cellpadding="0" cellspacing="2" style="border-collapse:collapse;width:100%;table-layout:fixed;">';
    $__idx = 0;
    for ($__r = 0; $__r < $__gridRows; $__r++) {
        echo '<tr>';
        for ($__c = 0; $__c < $__cols; $__c++) {
            $__nm = $__grid[$__r][$__c];
            $__fs = 12;
            if ($__nm !== null && $__nm !== $__bullet && mb_strlen($__nm, 'UTF-8') >= 6) $__fs = 11;
            echo '<td align="center" style="padding:1px 0;white-space:nowrap;font-size:' . $__fs . 'px;line-height:1.5;">';
            if ($__nm !== null) {
                if ($__nm === $__bullet) {
                    echo '<span style="color:#E60000;font-weight:bold;font-size:13px;">' . htmlspecialchars($__nm, ENT_QUOTES, 'UTF-8') . '</span>';
                } else {
                    $__ci = $__idx % count($__palette);
                    echo '<span style="color:' . $__palette[$__ci] . ';">' . htmlspecialchars($__nm, ENT_QUOTES, 'UTF-8') . '</span>';
                }
                $__idx++;
            } else {
                echo '&nbsp;';
            }
            echo '</td>';
        }
        echo '</tr>';
    }

    // 前排整体居中
    if ($__front) {
        echo '<tr><td colspan="' . $__cols . '" align="center" style="padding:1px 0;white-space:nowrap;font-size:12px;line-height:1.5;">';
        $__parts = array();
        foreach ($__front as $__nm) {
            if ($__nm === $__bullet) {
                $__parts[] = '<span style="color:#E60000;font-weight:bold;font-size:13px;">' . htmlspecialchars($__nm, ENT_QUOTES, 'UTF-8') . '</span>';
            } else {
                $__ci = $__idx % count($__palette);
                $__parts[] = '<span style="color:' . $__palette[$__ci] . ';">' . htmlspecialchars($__nm, ENT_QUOTES, 'UTF-8') . '</span>';
                $__idx++;
            }
        }
        echo implode('&nbsp;&nbsp;', $__parts);
        echo '</td></tr>';
    }

    // 最下面正中：单独一位「新佬」，炫彩流光 + 呼吸光晕（纯 CSS，无需图片）
    echo '<tr><td colspan="' . $__cols . '" align="center" style="padding:5px 0 1px;">'
       . '<span class="xaayjr-neox">新佬</span>'
       . '</td></tr>';
    echo '</table>';
}

echo '</div>';
echo '</div>';

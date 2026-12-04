<?php
/**
 * 批量使用：提交数量 → 一次性结算（不再循环调用 item_use.php）
 * 老逻辑是 for 循环 include item_use.php，用 N 个 = N 轮完整流程（校验/扣减/效果/次数/ini 刷新），
 * 现在改为 ItemBatchUse::run()：算出有效数量 N，再把“单次效果 × N”一次写入。
 */
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");
if (page_lock()) {
    $p = explode('_', (string)$npcc);
    $rowId = (int)$p[0];
    $want = isset($_POST['use_qty']) ? max(1, (int)$_POST['use_qty']) : 1;

    $r = ItemDb::row($wjid, $rowId);
    $__nm = ($r && isset($r['name'])) ? $r['name'] : '';

    if (!class_exists('ItemBatchUse', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('ItemBatchUse');
}
    $bu = ItemBatchUse::run($wjid, $rowId, $want, iv_player_level($wjid));

    if (!empty($bu['ok'])) {
        if (!empty($bu['refresh'])) iv_refresh_stats($wjid); // 状态缓存只清一次
        foreach ($bu['msgs'] as $m) echo iv_h($m) . "<br/>";
        echo "成功使用" . (int)$bu['n'] . "个" . iv_h($__nm) . "！<br/>";
    } else {
        echo iv_h($bu['why']) . "<br/>";
    }

    echo "----------<br/>" . iv_link('返回列表', 701, 0, iv_context_extra()) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
    page_unlock();
}

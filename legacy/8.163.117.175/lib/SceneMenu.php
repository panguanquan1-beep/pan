<?php
/** 场景底栏「商城 / 畅玩」：25 级前灰色不可点「畅玩」，25 级起可点「商城」。PHP 5.6。 */
class SceneMenu
{
    public static function level($pid)
    {
        $pid = (int)$pid;
        if (!class_exists('QuestDb', false)) {
            $f = __DIR__ . '/QuestDb.php';
            if (is_file($f)) {
                require_once $f;
            }
        }
        if (class_exists('QuestDb', false)) {
            return (int)QuestDb::level($pid);
        }
        if (!function_exists('iv_player_level')) {
            $iv = dirname(__DIR__) . '/fqxy/wp/item_view.php';
            if (is_file($iv)) {
                include_once $iv;
            }
        }
        if (function_exists('iv_player_level')) {
            return (int)iv_player_level($pid);
        }
        return 0;
    }

    /**
     * 底栏第四项：lv<25 显示灰色不可点「畅玩」（无 a 链接）；lv>=25 显示可点「商城」。
     */
    public static function mallLink($pid)
    {
        if (self::level($pid) < 25) {
            return '<font color=gray>畅玩</font>';
        }
        if (!function_exists('iv_link')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        return iv_link('商城', 53, 0);
    }
}

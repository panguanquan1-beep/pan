<?php
/**
 * 南城客栈睡觉：扣银两，并把气血、内力回满。PHP 5.6 兼容。
 */
class InnSleep
{
    const NPC_LEGACY = 30142;
    const COST = 100000;

    public static function intercept($legacy)
    {
        return (int)$legacy === self::NPC_LEGACY;
    }

    /**
     * 扣 10 万银两并回满状态，输出提示。
     * @return bool
     */
    public static function render($pid)
    {
        $pid = (int)$pid;
        $cost = self::COST;
        if (!function_exists('iv_silver')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        $have = iv_silver($pid);
        if (bccomp((string)$have, (string)$cost) < 0) {
            echo '<font color=black>对不起！休息需要10万银两哦！</font><br>';
            return false;
        }
        if (iv_silver_add($pid, '-' . $cost) === false) {
            echo '<font color=black>扣银两失败！</font><br>';
            return false;
        }
        self::fill($pid);
        echo '<font color=black>你花了10万两银子，往床上一躺，睡了一会，只觉精力充沛！</font><br>';
        return true;
    }

    /** 把当前生命、内力写成上限（上限在 ztt「血」「蓝」，当前值在 zt「红」「蓝」） */
    public static function fill($pid)
    {
        if (!class_exists('PlayerDb', false)) {
            require_once dirname(__DIR__) . '/lib/PlayerDb.php';
        }
        return PlayerDb::fillHpMp($pid);
    }
}

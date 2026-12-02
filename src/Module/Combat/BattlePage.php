<?php

declare(strict_types=1);

namespace Hxxy\Module\Combat;

/**
 * 普通打怪用到的页号。页号本身不改，只是不再在业务里散落数字。
 */
enum BattlePage: int
{
    /** 遇怪、战斗中 */
    case Encounter = 10;
    /** 查看怪物 */
    case Inspect = 19;
    /** 出手并结算这一回合 */
    case Round = 348;
    /** 被打死 */
    case Death = 349;
    /** 普通怪胜利 */
    case Victory = 350;
    /** 逃跑、返回游戏，回到场景 */
    case Scene = 2;
    /** 世界首领的返回页，胜利不走普通胜利页 */
    case WorldBoss = 130;

    /**
     * 死后送回的坐标。渔村一带（地图 x 为 0，含潮水洞穴）回渔村广场，其余回长安十字街头。
     *
     * @return array{0:int,1:int}
     */
    public static function deathReturn(int $mapX): array
    {
        if ($mapX === 0) {
            return [0, 0];
        }

        return [1, 0];
    }

    /**
     * 胜利页把旧的「获得：N经验」收成参考服的「经验+N」。其余句子不动。
     */
    public static function formatExpLine(string $html): string
    {
        $formatted = preg_replace(
            '#<font color=black>获得：(\d+)经验</font><br>#u',
            '经验+$1<br/>',
            $html
        );

        return is_string($formatted) ? $formatted : $html;
    }
}

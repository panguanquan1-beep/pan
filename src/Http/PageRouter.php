<?php

declare(strict_types=1);

namespace Hxxy\Http;

/**
 * 页号到旧模板的映射。页号本身不改。
 * 1–100 与 101 以上合成同一张表：对不上文件就什么都不画，和原来的空分支一样。
 */
final class PageRouter
{
    /** @var list<int> 路由器里已经停用的旧房屋页 */
    public const HOUSE_OFF = [
        151, 152, 153, 154, 155,
        167, 168, 170, 183, 102, 310, 319, 320, 321, 322, 342,
    ];

    /**
     * 非法刷新时允许留在原地的页号。从 xy.php 原样抄来。
     *
     * @var list<int>
     */
    public const REFRESH_WHITELIST = [
        458, 26, 27, 28, 30, 31, 32, 33, 34, 37, 21, 38, 39, 40, 41, 55, 97, 108, 122, 124,
        171, 185, 218, 212, 221, 224, 228, 235, 238, 241, 258, 259, 271, 276, 290, 292, 319,
        369, 334, 766, 767, 423, 462, 463, 465, 468, 469, 474, 498, 501, 489, 490, 492, 506,
        493, 494, 495, 496, 508, 510, 512, 514, 516, 537, 538, 539, 541, 542, 543, 544, 545,
        548, 301, 580, 581, 680, 682,
        701, 702, 709, 714, 726, 727,
    ];

    /** @var list<int> 设了乾坤锁、本 sid 还没验证时仍可打开的页 */
    public const LOCK_ALLOW = [1, 107, 298, 334, 336, 766, 767, 811];

    public static function inRefreshWhitelist(int $pageId): bool
    {
        return in_array($pageId, self::REFRESH_WHITELIST, true);
    }

    /**
     * @return array{action:string,template?:string}
     */
    public static function resolve(int $cmdd): array
    {
        if ($cmdd === 32000 || ($cmdd >= 1 && $cmdd <= 9999)) {
            if (in_array($cmdd, self::HOUSE_OFF, true)) {
                return ['action' => 'house_off'];
            }
            if ($cmdd >= 2101 && $cmdd <= 2122) {
                return ['action' => 'template', 'template' => 'template/xy787.php'];
            }
            return ['action' => 'template', 'template' => sprintf('template/xy%03d.php', $cmdd)];
        }
        return ['action' => 'missing'];
    }
}

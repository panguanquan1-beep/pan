<?php

declare(strict_types=1);

namespace Hxxy\Module\Activity;

/**
 * 已经永久下线的活动。地图上不显示入口，页号打开只提示关闭。
 * 武财神试炼不在这里。
 */
final class Closed
{
    public const WEN = '该活动已永久关闭';

    /** @var list<int> 百花秘境、万象阵。人已经站在里面时送回上一地点。 */
    public const QU = [85, 86];

    /** @var list<int> 传送页里进入这些活动的参数。 */
    public const CHUAN = [175, 176, 177, 185, 186];

    /** @var list<int> 对话页里整段都是这些活动的 NPC。 */
    public const NPC = [1082, 1083, 1202, 1210, 1316, 30081];

    /** @var list<int> */
    public const YE = [
        556, 557, 558, 560, 569, 582, 584,
        607, 608, 613,
        626, 627, 628, 629, 630, 633, 669,
        634, 635, 636, 637, 638, 639, 640,
        643, 644, 645, 646,
        652, 653, 654, 657,
        658, 659, 660, 661, 662, 663, 664, 665,
    ];

    /** @var list<string> 名字里带这些字的地图入口不再画。先排除武财神。 */
    private const MING = [
        '欢喜财神', '如意财神', '召唤财神',
        '天降秘宝', '路边的野花',
        '大富翁',
        '国庆挖宝', '国庆金蛋', '国庆金锤', '国庆金铲', '国庆大使', '爱国富商',
        '采花大盗', '〖采花〗', '百花秘境',
        '万象阵', '伏羲仙人', '伏羲大阵', '伏羲阵图',
        '农场', '黑沃土', '重阳婆婆',
    ];

    public static function shiYe(int $ye): bool
    {
        return in_array($ye, self::YE, true);
    }

    public static function shiNpc(int $npc): bool
    {
        return in_array($npc, self::NPC, true);
    }

    public static function shiQu(int $qu): bool
    {
        return in_array($qu, self::QU, true);
    }

    public static function shiChuan(int $can): bool
    {
        return in_array($can, self::CHUAN, true);
    }

    public static function cangMing(string $ming): bool
    {
        if ($ming === '' || str_contains($ming, '武财神')) {
            return false;
        }
        foreach (self::MING as $zi) {
            if (str_contains($ming, $zi)) {
                return true;
            }
        }

        return false;
    }
}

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

    /** @var list<int> 设了乾坤锁、本 sid 还没验证时仍可打开的页 */
    public const LOCK_ALLOW = [1, 107, 298, 336, 766, 767, 811, 814];

    /**
     * @return array{action:string,template?:string}
     */
    /**
     * 这些页号直接打开 src。路径相对仓库根。
     *
     * @var array<int,string>
     */
    private const ZHI = [
        7 => 'src/Module/Npc/pages/talk.php',
        11 => 'src/Module/Attribute/pages/status.php',
        12 => 'src/Module/Skill/pages/skill_list.php',
        156 => 'src/Module/House/pages/open.php',
        157 => 'src/Module/House/pages/open.php',
        158 => 'src/Module/House/pages/open.php',
        159 => 'src/Module/House/pages/open.php',
        160 => 'src/Module/House/pages/open.php',
        161 => 'src/Module/House/pages/open.php',
        162 => 'src/Module/House/pages/open.php',
        163 => 'src/Module/House/pages/open.php',
        164 => 'src/Module/House/pages/open.php',
        165 => 'src/Module/House/pages/open.php',
        166 => 'src/Module/House/pages/open.php',
        169 => 'src/Module/House/pages/open.php',
        174 => 'src/Module/House/pages/open.php',
        187 => 'src/Module/Faction/pages/war.php',
        212 => 'src/Module/Marriage/pages/desk.php',
        214 => 'src/Module/Marriage/pages/accept.php',
        215 => 'src/Module/Marriage/pages/reject.php',
        216 => 'src/Module/Marriage/pages/divorce.php',
        217 => 'src/Module/Marriage/pages/princess.php',
        307 => 'src/Module/Sign/pages/fuli.php',
        411 => 'src/Module/Sign/pages/sign_tier.php',
        615 => 'src/Module/Equip/pages/fashion_off.php',
        701 => 'src/Player/pages/bag_list.php',
        702 => 'src/Player/pages/bag_detail.php',
        709 => 'src/Module/Equip/pages/equip_bar.php',
        713 => 'src/Module/Forge/pages/refine.php',
        715 => 'src/Module/Forge/pages/punch.php',
        716 => 'src/Module/Forge/pages/unsocket.php',
        717 => 'src/Module/Forge/pages/gems.php',
        718 => 'src/Module/Forge/pages/socket.php',
        719 => 'src/Module/Forge/pages/super_punch.php',
        723 => 'src/Module/Forge/pages/refine_do.php',
        724 => 'src/Module/Forge/pages/auto_socket.php',
        760 => 'src/Module/Faction/pages/camp_board.php',
        763 => 'src/Module/Sign/pages/street.php',
        765 => 'src/Module/House/pages/open.php',
        796 => 'src/Module/Forge/pages/xinfa.php',
        32000 => 'src/Module/Faction/pages/hall.php',
    ];

    public static function resolve(int $cmdd): array
    {
        if (isset(self::ZHI[$cmdd])) {
            return ['action' => 'template', 'template' => dirname(__DIR__, 2) . '/' . self::ZHI[$cmdd]];
        }
        if ($cmdd >= 1 && $cmdd <= 9999) {
            if (in_array($cmdd, self::HOUSE_OFF, true)) {
                return ['action' => 'house_off'];
            }
            if (\Hxxy\Module\Activity\Closed::shiYe($cmdd)) {
                return ['action' => 'activity_off'];
            }
            $ye = dirname(__DIR__, 2) . '/src/Game/Page/';
            $mo = ($cmdd >= 2101 && $cmdd <= 2122) ? $ye . 'xy787.php' : $ye . sprintf('xy%03d.php', $cmdd);
            if (is_file($mo)) {
                return ['action' => 'template', 'template' => $mo];
            }
        }
        return ['action' => 'missing'];
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Skill;

use Hxxy\View\Lian;

/** 技能页。设默认和名单在 SkillService，画面在 views/skill_list.php。 */
final class SkillListPage
{
    public static function xian(): void
    {
        $jiNeng = SkillService::kai()->yeMian((int) ($GLOBALS['wjid'] ?? 0), (string) ($GLOBALS['npcc'] ?? ''));
        $lian = new Lian();
        include __DIR__ . '/views/skill_list.php';
    }
}

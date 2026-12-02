<?php

declare(strict_types=1);

namespace Hxxy\Module\Job;

/** 把转职结果交给说明页。 */
final class JobPage
{
    public static function xian(JobJieguo $jie): void
    {
        $cheng = !in_array($jie->ma, ['error', 'man', 'mang', 'wu'], true);
        $hang = $jie->hang;
        include __DIR__ . '/views/zhuanzhi_note.php';
    }

    /** @param list<string> $hang */
    public static function xianHang(array $hang): void
    {
        self::xian(new JobJieguo(true, 'ok', $hang));
    }
}

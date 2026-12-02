<?php

declare(strict_types=1);

namespace Hxxy\Module\Marriage;

/** 一次婚姻写入的结果。wen 是给页面用的句子。 */
final readonly class MarriageJieguo
{
    public function __construct(
        public bool $ok,
        public string $ma,
        public string $wen,
    ) {
    }
}

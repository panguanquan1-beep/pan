<?php

declare(strict_types=1);

namespace Hxxy\Module\Job;

/** 一次转职写入的结果。 */
final readonly class JobJieguo
{
    /**
     * @param list<string> $hang
     * @param array{level:int,exp:string,bag:int,zhuan:int}|null $hou
     */
    public function __construct(
        public bool $ok,
        public string $ma,
        public array $hang,
        public ?array $hou = null,
    ) {
    }
}

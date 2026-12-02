<?php

declare(strict_types=1);

namespace Hxxy\Module\Dungeon;

/** 一次副本写入的结果。hang 是给画面用的句子，画面负责转义。 */
final readonly class DungeonJieguo
{
    /**
     * @param list<string> $hang
     * @param array{level:int,exp:string,bag:int}|null $hou
     */
    public function __construct(
        public bool $ok,
        public string $ma,
        public array $hang,
        public ?array $hou = null,
    ) {
    }
}

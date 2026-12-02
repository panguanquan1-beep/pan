<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 一次使用的结果。页面只负责把 html 打出来，并按 next 决定回到哪一页。
 */
final readonly class UseJieguo
{
    /**
     * @param list<array{id:int,name:string}> $picks 自选礼包还没选定的候选项
     * @param array<string,mixed>|null $hang 个别旧开箱页还要原来的那一行
     */
    public function __construct(
        public string $html,
        public int $next = 701,
        public int $category = 0,
        public array $picks = [],
        public bool $zhengYe = false,
        public ?array $hang = null,
        public string $jiao = '',
    ) {
    }
}

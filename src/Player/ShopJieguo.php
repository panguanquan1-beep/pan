<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 买入、卖出、回购的一句话结果。nextNpc 用来回到货架或卖出列表。
 */
final readonly class ShopJieguo
{
    public function __construct(
        public bool $ok,
        public string $html,
        public string $nextNpc,
    ) {
    }
}

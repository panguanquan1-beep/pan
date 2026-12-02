<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 货架、卖出列表、回购列表。页面只把这些行画出来。
 */
final readonly class ShopMian
{
    /**
     * @param list<array{nameHtml:string,price:string,qty:string,npc:string,note:string}> $rows
     */
    public function __construct(
        public string $shopKey,
        public string $silver,
        public string $used,
        public string $cap,
        public string $mode,
        public array $rows,
        public string $empty,
        public string $notice,
    ) {
    }
}

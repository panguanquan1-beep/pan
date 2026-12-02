<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 一件货或一件准备卖出的物品。reason 有字时不再画价格和数量框。
 */
final readonly class ShopPin
{
    public function __construct(
        public bool $found,
        public bool $sell,
        public string $shopKey,
        public string $reason,
        public string $nameHtml,
        public string $typeText,
        public string $bindPrefix,
        public string $description,
        public string $extraDesc,
        public string $attrHtml,
        public int $levelReq,
        public int $categoryId,
        public int $weight,
        public string $price,
        public string $formNpc,
        public string $quickBase,
        public string $allNpc,
    ) {
    }
}

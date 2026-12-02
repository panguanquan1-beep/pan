<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 背包页已经算好的展示数据。模板只负责把它画出来。
 */
final readonly class BagYe
{
    /**
     * @param list<PlayerItem> $items
     * @param array<int,string> $categories
     */
    public function __construct(
        public string $silverText,
        public int $bagWeight,
        public int $bagCap,
        public int $warehouseWeight,
        public int $warehouseCap,
        public int $category,
        public string $keyword,
        public string $heading,
        public string $emptyName,
        public array $items,
        public int $page,
        public int $pages,
        public int $total,
        public array $categories,
    ) {
    }
}

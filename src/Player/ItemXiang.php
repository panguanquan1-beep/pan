<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 物品详情页要显示的内容。仓库、挂牌、穿戴只影响页面上出现哪些链接。
 */
final readonly class ItemXiang
{
    /**
     * @param list<array{n:int,html:string,gemItemId:int,id:int}> $gems
     */
    public function __construct(
        public bool $exists = false,
        public int $id = 0,
        public string $nameHtml = '',
        public string $image = '',
        public string $imageAlt = '',
        public string $typeText = '',
        public string $bindPrefix = '',
        public string $description = '',
        public string $extraDesc = '',
        public string $extraLines = '',
        public string $reqClass = '',
        public int $levelReq = 0,
        public int $weight = 0,
        public bool $isEquip = false,
        public bool $worn = false,
        public bool $listing = false,
        public bool $warehouse = false,
        public bool $bag = false,
        public bool $fromWarehouse = false,
        public bool $fromDeposit = false,
        public int $warehouseCategory = 0,
        public string $pageExtra = '',
        public string $contextExtra = '',
        public bool $locked = false,
        public bool $batchUse = false,
        public bool $canRefine = false,
        public string $listPriceText = '',
        public int $holes = 0,
        public bool $showSuperPunch = false,
        public bool $showPunch = false,
        public bool $xinfaPunch = false,
        public string $attrHtml = '',
        public array $gems = [],
        public int $freeHoles = 0,
    ) {
    }
}

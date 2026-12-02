<?php

declare(strict_types=1);

namespace Hxxy\Module\Forge;

/** 镶嵌选择页。lie 里的 html 是已经转义并上过色的名字。 */
final readonly class BaoShiYe
{
    /**
     * @param list<array{xu:int,html:string,qtyWen:string,duo:bool,hang:int}> $lie
     */
    public function __construct(
        public bool $you,
        public string $fang,
        public int $zhuangId,
        public array $lie,
        public int $ye,
        public int $yeShu,
        public bool $kong,
    ) {
    }
}

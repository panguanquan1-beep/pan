<?php

declare(strict_types=1);

namespace Hxxy\Module\Forge;

/** 精炼确认页。材料名字已经转义。 */
final readonly class JingLianYe
{
    /**
     * @param list<array{html:string,qty:int,you:string}> $cai
     */
    public function __construct(
        public bool $neng,
        public string $mingHtml,
        public int $deng,
        public bool $man,
        public array $cai,
        public int $hangId,
    ) {
    }
}

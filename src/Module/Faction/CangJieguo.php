<?php

declare(strict_types=1);

namespace Hxxy\Module\Faction;

/** 一次阵营或国家写入的结果。wen 是给页面用的句子，bian 是新建或结算出来的编号。 */
final readonly class CangJieguo
{
    public function __construct(
        public bool $ok,
        public string $ma,
        public string $wen,
        public int $bian = 0,
    ) {
    }
}

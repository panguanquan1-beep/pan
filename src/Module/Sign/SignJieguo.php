<?php

declare(strict_types=1);

namespace Hxxy\Module\Sign;

/** 一次签到或领奖的结果。hang 里每行是颜色和句子，画面负责套上字体。 */
final readonly class SignJieguo
{
    /** @param list<array{se:string,wen:string}> $hang */
    public function __construct(
        public bool $ok,
        public string $ma,
        public array $hang,
    ) {
    }
}

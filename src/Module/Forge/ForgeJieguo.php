<?php

declare(strict_types=1);

namespace Hxxy\Module\Forge;

/** 一次打孔、镶嵌、卸石或精炼的结果。html 已经转义，画面只负责加上返回链接。 */
final readonly class ForgeJieguo
{
    public function __construct(
        public bool $ok,
        public string $html,
        public int $hangId,
    ) {
    }
}

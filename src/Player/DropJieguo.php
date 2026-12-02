<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 丢弃的结果。confirm 为真时页面画出确认链接，真正扣数量要等下一次带令牌的请求。
 */
final readonly class DropJieguo
{
    public function __construct(
        public string $html,
        public bool $confirm,
        public string $token,
        public bool $all,
        public int $rowId,
        public string $nameHtml,
        public string $qtyText,
    ) {
    }
}

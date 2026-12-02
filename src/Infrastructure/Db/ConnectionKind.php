<?php

declare(strict_types=1);

namespace Hxxy\Infrastructure\Db;

/**
 * 两条库：游戏库 hxxy，账号库 xxjyuser。
 */
enum ConnectionKind: string
{
    case Game = 'game';
    case Account = 'account';
}

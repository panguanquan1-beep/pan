<?php

declare(strict_types=1);

namespace Hxxy;

use Hxxy\Config\AppConfig;
use Hxxy\Infrastructure\Legacy\LegacySource;

/**
 * 启动：载入 .env、时区、状态库根目录。不在这里连数据库。
 */
final class Bootstrap
{
    public static function init(?string $legacyRoot = null): void
    {
        AppConfig::boot(AppConfig::projectRoot());
        if ($legacyRoot !== null && $legacyRoot !== '') {
            AppConfig::setLegacyRoot($legacyRoot);
        }
        if (class_exists('DbIniStore', false)) {
            \DbIniStore::setRoot(AppConfig::legacyRoot());
        }
        LegacySource::install();
    }
}

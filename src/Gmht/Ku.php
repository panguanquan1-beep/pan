<?php

declare(strict_types=1);

namespace Hxxy\Gmht;

use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use PDO;
use PDOException;

/**
 * 游戏库和账号库。只走预处理，表名先核对再拼进 SQL。
 */
final class Ku
{
    public static function youxi(): PDO
    {
        return Database::pdo(ConnectionKind::Game);
    }

    public static function zhang(): PDO
    {
        return Database::pdo(ConnectionKind::Account);
    }

    public static function mingHeFa(string $ming): bool
    {
        return preg_match('/^[A-Za-z0-9_]+$/', $ming) === 1;
    }

    public static function yin(string $ming): string
    {
        if (!self::mingHeFa($ming)) {
            throw new PDOException('表名或列名不正确');
        }

        return '`' . $ming . '`';
    }

    public static function youBiao(PDO $ku, string $biao): bool
    {
        if (!self::mingHeFa($biao)) {
            return false;
        }
        $hang = self::yi(
            $ku,
            'SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? LIMIT 1',
            [$biao]
        );

        return $hang !== null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function lie(PDO $ku, string $biao): array
    {
        if (!self::youBiao($ku, $biao)) {
            return [];
        }

        return self::hang($ku, 'SHOW FULL COLUMNS FROM ' . self::yin($biao));
    }

    /**
     * @return list<string>
     */
    public static function zhuJian(PDO $ku, string $biao): array
    {
        if (!self::mingHeFa($biao)) {
            return [];
        }
        $lie = self::hang(
            $ku,
            'SELECT COLUMN_NAME FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = \'PRIMARY\'
             ORDER BY SEQ_IN_INDEX',
            [$biao]
        );
        $chu = [];
        foreach ($lie as $hang) {
            $ming = (string) ($hang['COLUMN_NAME'] ?? '');
            if ($ming !== '') {
                $chu[] = $ming;
            }
        }

        return $chu;
    }

    /**
     * @param list<mixed> $can
     * @return list<array<string, mixed>>
     */
    public static function hang(PDO $ku, string $sql, array $can = []): array
    {
        $cha = $ku->prepare($sql);
        $cha->execute($can);
        $chu = $cha->fetchAll();

        return is_array($chu) ? $chu : [];
    }

    /**
     * @param list<mixed> $can
     * @return array<string, mixed>|null
     */
    public static function yi(PDO $ku, string $sql, array $can = []): ?array
    {
        $lie = self::hang($ku, $sql, $can);
        $shou = $lie[0] ?? null;

        return is_array($shou) ? $shou : null;
    }

    /**
     * @param list<mixed> $can
     */
    public static function zhi(PDO $ku, string $sql, array $can = []): bool
    {
        $cha = $ku->prepare($sql);
        $cha->execute($can);

        return true;
    }

    /**
     * @param list<mixed> $can
     */
    public static function shu(PDO $ku, string $sql, array $can = []): int
    {
        $hang = self::yi($ku, $sql, $can);
        if ($hang === null) {
            return 0;
        }
        $zhi = reset($hang);

        return (int) $zhi;
    }

    public static function like(string $wen): string
    {
        return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $wen) . '%';
    }

    /**
     * 补 GM 自己的表，以及掉落数量上限。不改已有玩家行。
     */
    public static function queBao(PDO $ku): void
    {
        $ku->exec(
            'CREATE TABLE IF NOT EXISTS gm_czrz (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                gmzh VARCHAR(64) NOT NULL DEFAULT \'\',
                czlx VARCHAR(32) NOT NULL DEFAULT \'\',
                mb VARCHAR(80) NOT NULL DEFAULT \'\',
                nr VARCHAR(500) NOT NULL DEFAULT \'\',
                ip VARCHAR(64) NOT NULL DEFAULT \'\',
                cjsj TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_cjsj (cjsj)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
        $ku->exec(
            'CREATE TABLE IF NOT EXISTS gm_fwq (
                j VARCHAR(32) NOT NULL,
                z TEXT NOT NULL,
                bz VARCHAR(80) NOT NULL DEFAULT \'\',
                PRIMARY KEY (j)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
        if (!self::youBiao($ku, 'monster_drop')) {
            return;
        }
        $you = self::yi(
            $ku,
            'SELECT 1 FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = \'monster_drop\' AND COLUMN_NAME = \'qty_max\' LIMIT 1'
        );
        if ($you === null) {
            try {
                $ku->exec('ALTER TABLE monster_drop ADD COLUMN qty_max INT NULL DEFAULT NULL');
            } catch (PDOException $e) {
                error_log('gmht qty_max: ' . $e->getMessage());
            }
        }
    }

    public static function zhangQueBao(PDO $ku): void
    {
        $ku->exec(
            'CREATE TABLE IF NOT EXISTS gmuser (
                uid INT NOT NULL,
                username VARCHAR(64) NOT NULL,
                password VARCHAR(255) NOT NULL,
                name VARCHAR(64) NOT NULL DEFAULT \'\',
                PRIMARY KEY (uid),
                UNIQUE KEY username (username)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
        $lie = self::yi(
            $ku,
            'SELECT CHARACTER_MAXIMUM_LENGTH AS n FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = \'gmuser\' AND COLUMN_NAME = \'password\' LIMIT 1'
        );
        if ($lie !== null && (int) ($lie['n'] ?? 0) > 0 && (int) $lie['n'] < 60) {
            $ku->exec('ALTER TABLE gmuser MODIFY password VARCHAR(255) NOT NULL');
        }
    }
}

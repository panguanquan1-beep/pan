<?php

declare(strict_types=1);

namespace Hxxy\Module\House;

/**
 * 家具清单。1–41 的价格和属性在 furniture_items.php，权杖单独算。
 */
final class FurnitureBook
{
    public static function goldBeanItemId(): int
    {
        return 9322;
    }

    /** @return array<int, array<string, mixed>> */
    public static function items(): array
    {
        static $all = null;
        if ($all === null) {
            $loaded = require __DIR__ . '/furniture_items.php';
            $all = is_array($loaded) ? $loaded : [];
        }

        return $all;
    }

    /** @return array<string, list<int>> */
    public static function shopOrder(): array
    {
        return [
            'residence' => [1, 2, 3, 4, 5, 6, 7, 22, 25, 36, 37],
            'mansion' => [8, 9, 10, 11, 12, 13, 14, 23, 26, 27, 38, 39],
            'official' => [15, 16, 17, 18, 19, 20, 21, 24, 28, 29, 30, 31, 32, 33, 34, 35, 40, 41],
        ];
    }

    public static function houseTypeLabel(string $houseType): string
    {
        return match ($houseType) {
            'residence' => '民宅',
            'mansion' => '豪宅',
            'official' => '官宅',
            default => '',
        };
    }

    public static function scepterOrigId(): int
    {
        return 9001;
    }

    public static function scepterCode(): string
    {
        return 'master_diwang_quanzhang';
    }

    public static function scepterSafetyLevelCap(): int
    {
        return 11;
    }

    public static function bareName(string $name): string
    {
        return trim(str_replace(['【', '】', '〖', '〗', '☆'], '', $name));
    }

    public static function starName(string $name, int $level): string
    {
        $base = self::bareName($name);
        if ($base === '') {
            $base = trim($name);
        }
        if ($level < 1) {
            $level = 1;
        }
        $prefix = 0;
        $suffix = 0;
        if ($level >= 2) {
            $n = $level - 1;
            $prefix = intdiv($n - 1, 4);
            $suffix = (($n - 1) % 4) + 1;
        }

        return '【' . str_repeat('☆', $prefix) . $base . str_repeat('☆', $suffix) . '】';
    }

    public static function scepterDisplayName(int $level): string
    {
        return self::starName('帝王权杖', $level);
    }

    /** @return list<array{name:string,legacy_id:int,item_id:int,qty:int,cat:int}> */
    public static function scepterUpgradeCost(): array
    {
        return [[
            'name' => '〖帝王权杖〗',
            'legacy_id' => 9313,
            'item_id' => 9313,
            'qty' => 1,
            'cat' => 4,
        ]];
    }

    public static function scepterBaseElement(): int
    {
        return 200;
    }

    public static function scepterElementValue(int $level): int
    {
        if ($level < 1) {
            $level = 1;
        }

        return self::scepterBaseElement() * $level;
    }

    /** @return array<string, int> */
    public static function scepterAttrs(int $level): array
    {
        $v = self::scepterElementValue($level);

        return [
            'atk_ice' => $v,
            'atk_fire' => $v,
            'atk_thunder' => $v,
            'def_ice' => $v,
            'def_fire' => $v,
            'def_thunder' => $v,
        ];
    }

    public static function scepterAttrText(int $level): string
    {
        return '该家具冰火雷攻防各+' . self::scepterElementValue($level);
    }

    /** @return list<string> */
    public static function scepterAttrDetailLines(int $level): array
    {
        $v = self::scepterElementValue($level);
        $row = '冰+' . $v . ' 雷+' . $v . ' 火+' . $v;

        return ['该家具已为你提供', '攻击元素', $row, '防御元素', $row];
    }

    /** @return array<string, mixed> */
    public static function scepterItem(): array
    {
        return [
            'orig_id' => self::scepterOrigId(),
            'code' => self::scepterCode(),
            'name' => '【帝王权杖】',
            'category' => 'decoration',
            'house_type' => '',
            'room_code' => 'master',
            'max_level' => self::scepterSafetyLevelCap(),
            'can_upgrade' => true,
            'show_level' => true,
            'in_shop' => false,
            'cannot_unplace' => true,
            'shop_label' => '【帝王权杖】',
            'shop_cost_text' => '',
            'shop_preview' => '该家具每级冰火雷攻防各+200',
            'attr_fmt' => '',
            'attr_static' => '',
            'craft_jjmz' => '',
            'craft_beans' => 0,
            'craft' => [],
            'upgrade' => [],
            'attrs' => [1 => self::scepterAttrs(1)],
        ];
    }

    public static function isScepter(mixed $itemOrId): bool
    {
        if (is_array($itemOrId)) {
            $code = isset($itemOrId['code']) ? (string) $itemOrId['code'] : '';
            $oid = isset($itemOrId['orig_id']) ? (int) $itemOrId['orig_id'] : 0;

            return $code === self::scepterCode() || $oid === self::scepterOrigId();
        }

        return (int) $itemOrId === self::scepterOrigId();
    }

    /** @return array<string, mixed>|null */
    public static function item(int|string $origId): ?array
    {
        $origId = (int) $origId;
        if ($origId === self::scepterOrigId()) {
            return self::scepterItem();
        }
        $all = self::items();

        return isset($all[$origId]) && is_array($all[$origId]) ? $all[$origId] : null;
    }

    /** @return array<string, mixed>|null */
    public static function itemByCode(string $code): ?array
    {
        if ($code === self::scepterCode()) {
            return self::scepterItem();
        }
        foreach (self::items() as $it) {
            if (is_array($it) && ($it['code'] ?? '') === $code) {
                return $it;
            }
        }

        return null;
    }
}

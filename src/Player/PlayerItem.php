<?php

declare(strict_types=1);

namespace Hxxy\Player;

/**
 * 背包里的一格物品。数量用字符串，避免大数被截断。
 */
final readonly class PlayerItem
{
    public function __construct(
        public int $id,
        public int $playerId,
        public int $itemId,
        public string $name,
        public string $color,
        public int $categoryId,
        public int $slotId,
        public int $weight,
        public string $qty,
        public string $location,
        public int $enhanceLevel,
        public int $holes,
        public int $maxHoles,
        public int $refineLevel,
        public bool $bound,
        public int $useCount,
        public string $specialJson,
        public int $itemLevel,
        public bool $locked,
        public bool $usable,
        public bool $stackable,
        public int $levelReq,
        public string $effectType,
        public bool $batchUse,
        public bool $canRefine,
        public bool $canDrop,
        public bool $canSell,
        public string $price,
        public string $tradeType,
        public string $gemTarget,
        public int $bindType,
        public int $maxUse,
        public string $gradeText,
        public string $extraLines,
        public int $setId,
        public int $punchHoles,
        public int $gemCount,
    ) {
    }

    /** @param array<string,mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) ($row['id'] ?? 0),
            (int) ($row['player_id'] ?? 0),
            (int) ($row['item_id'] ?? 0),
            (string) ($row['name'] ?? ''),
            (string) ($row['color'] ?? ''),
            (int) ($row['category_id'] ?? 0),
            (int) ($row['slot_id'] ?? 0),
            (int) ($row['weight'] ?? 0),
            (string) ($row['qty'] ?? '0'),
            (string) ($row['location'] ?? ''),
            (int) ($row['enhance_lv'] ?? 0),
            (int) ($row['holes'] ?? 0),
            (int) ($row['max_holes'] ?? 0),
            (int) ($row['refine_lv'] ?? 0),
            (int) ($row['bound'] ?? 0) === 1,
            (int) ($row['use_count'] ?? 0),
            (string) ($row['special_json'] ?? ''),
            (int) ($row['item_level'] ?? 0),
            (int) ($row['locked'] ?? 0) === 1,
            (int) ($row['usable'] ?? 0) === 1,
            (int) ($row['stackable'] ?? 0) === 1,
            (int) ($row['level_req'] ?? 0),
            (string) ($row['effect_type'] ?? ''),
            (int) ($row['batch_use'] ?? 0) === 1,
            (int) ($row['can_refine'] ?? 0) === 1,
            (int) ($row['can_drop'] ?? 0) === 1,
            (int) ($row['can_sell'] ?? 0) === 1,
            (string) ($row['price'] ?? '0'),
            (string) ($row['trade_type'] ?? ''),
            (string) ($row['gem_target'] ?? ''),
            (int) ($row['bind_type'] ?? 0),
            (int) ($row['max_use'] ?? 0),
            (string) ($row['grade_text'] ?? ''),
            (string) ($row['extra_lines'] ?? ''),
            (int) ($row['set_id'] ?? 0),
            (int) ($row['punch_holes'] ?? 0),
            (int) ($row['gem_count'] ?? 0),
        );
    }

    public function onSale(): bool
    {
        return $this->location === 'listing';
    }

    /** 列表上的名字：强化等级加在颜色名字前面。 */
    public function label(): string
    {
        $name = htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8');
        if ($this->color !== '') {
            $name = '<font color="' . htmlspecialchars($this->color, ENT_QUOTES, 'UTF-8') . '">' . $name . '</font>';
        }
        if ($this->enhanceLevel > 0) {
            $name = '+' . $this->enhanceLevel . $name;
        }

        return $name;
    }

    public function qtyText(): string
    {
        $digits = ltrim(preg_replace('/\D/', '', $this->qty) ?? '', '0');

        return $digits === '' ? '0' : $digits;
    }
}

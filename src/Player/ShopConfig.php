<?php

declare(strict_types=1);

namespace Hxxy\Player;

use PDO;
use PDOException;

/**
 * 银两商店的货架。卖什么、卖多少，以 npc_shop / npc_func_shop 的 price 为准。
 * 不读 item_def.buy_price。卖给商店的价钱在物品上的 sell_price，不在这里。
 */
final class ShopConfig
{
    public function __construct(private readonly PDO $youxi)
    {
    }

    /**
     * 拆开页面参数。
     * 2、n1128 是货架；2_物品、n1128_物品_数量 是买入。
     * mai_ 开头是卖出。第三段为 0 表示数量改看表单。
     *
     * @return array{mai:bool,shop:string,kind:string,id:int,arg:int,qty:int}|null
     */
    public static function fen(string $npcc): ?array
    {
        $npcc = trim($npcc);
        $mai = false;
        if (str_starts_with($npcc, 'mai_')) {
            $mai = true;
            $npcc = substr($npcc, 4);
        }
        if ($npcc === '') {
            return null;
        }
        $duan = explode('_', $npcc);
        $tou = $duan[0];
        if ($tou !== '' && ($tou[0] === 'n' || $tou[0] === 'N')) {
            $id = (int) substr($tou, 1);
            if ($id <= 0) {
                return null;
            }
            $kind = 'func';
            $shop = 'n' . $id;
        } elseif (ctype_digit($tou) && (int) $tou > 0) {
            $id = (int) $tou;
            $kind = 'legacy';
            $shop = (string) $id;
        } else {
            return null;
        }
        $arg = isset($duan[1]) && ctype_digit($duan[1]) ? (int) $duan[1] : 0;
        $qty = isset($duan[2]) && ctype_digit($duan[2]) ? (int) $duan[2] : 0;

        return ['mai' => $mai, 'shop' => $shop, 'kind' => $kind, 'id' => $id, 'arg' => $arg, 'qty' => $qty];
    }

    /**
     * @return list<array<string,mixed>>
     */
    public function huoJia(string $shopKey): array
    {
        $fen = self::fen($shopKey);
        if ($fen === null) {
            return [];
        }
        $sql = $fen['kind'] === 'func'
            ? 'SELECT s.item_id, s.price, d.name, d.color, d.weight, d.description, d.extra_desc, d.level_req,
                      d.category_id, d.slot_id, d.type_text, d.sub_type, d.gem_target, d.bind_type, d.grade,
                      es.name AS slot_name
               FROM npc_func_shop s
               JOIN item_def d ON d.id = s.item_id
               LEFT JOIN equip_slot es ON es.id = d.slot_id
               WHERE s.npc_id = ? AND d.enabled = 1
               ORDER BY s.sort, s.item_id'
            : 'SELECT s.item_id, s.price, d.name, d.color, d.weight, d.description, d.extra_desc, d.level_req,
                      d.category_id, d.slot_id, d.type_text, d.sub_type, d.gem_target, d.bind_type, d.grade,
                      es.name AS slot_name
               FROM npc_shop s
               JOIN item_def d ON d.id = s.item_id
               LEFT JOIN equip_slot es ON es.id = d.slot_id
               WHERE s.shop_id = ? AND d.enabled = 1
               ORDER BY s.sort, s.item_id';
        if ($fen['kind'] === 'func' && !$this->youBiao('npc_func_shop')) {
            return [];
        }

        try {
            $cha = $this->youxi->prepare($sql);
            $cha->execute([$fen['id']]);
        } catch (PDOException) {
            return [];
        }
        $lie = [];
        foreach ($cha->fetchAll() as $hang) {
            if (!is_array($hang)) {
                continue;
            }
            $hang['price'] = self::qian($hang['price'] ?? '0');
            $hang['item_id'] = (int) $hang['item_id'];
            $lie[] = $hang;
        }

        return $lie;
    }

    /** @return array<string,mixed>|null */
    public function shangPin(string $shopKey, int $itemId): ?array
    {
        if ($itemId <= 0) {
            return null;
        }
        foreach ($this->huoJia($shopKey) as $hang) {
            if ((int) $hang['item_id'] === $itemId) {
                return $hang;
            }
        }

        return null;
    }

    public static function qian(mixed $v): string
    {
        $s = trim((string) $v);
        if (str_contains($s, '.')) {
            $s = explode('.', $s, 2)[0];
        }
        $s = ltrim(preg_replace('/\D/', '', $s) ?? '', '0');

        return $s === '' ? '0' : $s;
    }

    private function youBiao(string $ming): bool
    {
        try {
            $cha = $this->youxi->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
            $cha->execute([$ming]);
        } catch (PDOException) {
            return false;
        }

        return (int) $cha->fetchColumn() > 0;
    }
}

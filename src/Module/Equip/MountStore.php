<?php

declare(strict_types=1);

namespace Hxxy\Module\Equip;

use Hxxy\Player\BagService;

/**
 * 坐骑只读身上和背包。穿上、卸下仍走 EquipmentService，属性加成留在装备结算里。
 */
final class MountStore
{
    public const CAO = 8;

    public function __construct(private readonly BagService $dai)
    {
    }

    public static function kai(): self
    {
        return new self(BagService::kai());
    }

    /**
     * @return array{chuan:?array{id:int,ming:string},bei:list<array{id:int,ming:string}>}
     */
    public function kan(int $playerId): array
    {
        $db = $this->dai->lianJie();
        $chuan = $db->prepare(
            'SELECT pi.id, d.name
             FROM player_equip e
             JOIN player_item pi ON pi.id = e.player_item_id AND pi.player_id = e.player_id
             JOIN item_def d ON d.id = pi.item_id
             WHERE e.player_id = ? AND e.slot_id = ?
             LIMIT 1'
        );
        $chuan->execute([$playerId, self::CAO]);
        $shang = $chuan->fetch();
        $bei = $db->prepare(
            'SELECT pi.id, d.name
             FROM player_item pi
             JOIN item_def d ON d.id = pi.item_id
             WHERE pi.player_id = ? AND pi.location = ? AND d.slot_id = ?
             ORDER BY pi.id
             LIMIT 20'
        );
        $bei->execute([$playerId, 'bag', self::CAO]);
        $lie = [];
        foreach ($bei->fetchAll() as $hang) {
            if (is_array($hang)) {
                $lie[] = ['id' => (int) $hang['id'], 'ming' => (string) $hang['name']];
            }
        }

        return [
            'chuan' => is_array($shang) ? ['id' => (int) $shang['id'], 'ming' => (string) $shang['name']] : null,
            'bei' => $lie,
        ];
    }
}

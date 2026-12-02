<?php

declare(strict_types=1);

namespace Hxxy\View;

use Hxxy\Config\AppConfig;

/**
 * 页面上的链接。只负责登记编号和拼出原来的地址，不读背包、不改存档。
 */
final class Lian
{
    public function a(string $wen, int|string $ye, int|string $npc = 0, string $ewai = ''): string
    {
        return "<a href='" . $this->diZhi($ye, $npc, $ewai) . "'>{$wen}</a>";
    }

    /** 技能页沿用原来的地址写法，玩家号和会话号保持原样。 */
    public function jiu(string $wen, int|string $ye, int|string $npc = 0, string $ewai = '', string $jian = ''): string
    {
        $this->queBao();
        global $wjid, $a1;
        $id = cmd_link($ye, $npc);
        $ak = $jian !== '' ? " accesskey='$jian'" : '';

        return "<a href='xy.php?uid={$wjid}&&cmd={$id}&&sid={$a1}{$ewai}'{$ak}>{$wen}</a>";
    }

    public function diZhi(int|string $ye, int|string $npc = 0, string $ewai = ''): string
    {
        $this->queBao();
        global $wjid, $a1;
        $hao = cmd_link($ye, $npc);
        $di = htmlspecialchars((string) $wjid, ENT_QUOTES, 'UTF-8');
        $hui = htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8');

        return "xy.php?uid={$di}&&cmd={$hao}&&sid={$hui}{$ewai}";
    }

    /** 背包和详情页的返回。战斗还在就回到战斗，编号在点到这一行时才登记。 */
    public function fanHui(): string
    {
        $t = $this->huiMu();

        return $this->a('返回游戏', (int) $t['page'], (int) $t['npc']);
    }

    /** 技能页的返回，带原来的快捷键。 */
    public function fanHuiJi(): string
    {
        $t = $this->huiMu();

        return $this->jiu('返回游戏', (int) $t['page'], $t['npc'], '', '0');
    }

    /** @return array{page:int,npc:mixed} */
    private function huiMu(): array
    {
        $wen = AppConfig::legacyRoot() . '/fqxy/wj/battle_return.php';
        if (!function_exists('br_target') && is_file($wen)) {
            require_once $wen;
        }
        if (!function_exists('br_target')) {
            return ['page' => 2, 'npc' => 0];
        }
        $t = br_target();

        return ['page' => (int) ($t['page'] ?? 2), 'npc' => $t['npc'] ?? 0];
    }

    private function queBao(): void
    {
        if (function_exists('cmd_link')) {
            return;
        }
        $wen = AppConfig::legacyRoot() . '/fqxy/core/helpers.php';
        if (is_file($wen)) {
            require_once $wen;
        }
    }
}

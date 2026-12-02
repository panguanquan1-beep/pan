<?php

declare(strict_types=1);

namespace Hxxy\Module\Dongtian;

use Hxxy\Config\AppConfig;

/**
 * 洞天福地的祝福、进层和小兽爪。
 * 费用和物品仍按原来的规则。连点交给全站刷新校验。
 */
final class DongtianStore
{
    public static function kai(): self
    {
        return new self();
    }

    /** @return array{qu:string,wen:string} */
    public function dian(int $playerId, string $dai): array
    {
        require_once AppConfig::legacyRoot() . '/lib/Dongtian.php';
        if (str_starts_with($dai, 'dtfd_bless_')) {
            $ceng = (int) substr($dai, 11);
            $guo = \Dongtian::bless($playerId, $ceng);

            return ['qu' => 'wen', 'wen' => $guo === 'ok' ? '你已经领取了20分钟洞天福地祝福！' : '领取失败！'];
        }
        if (str_starts_with($dai, 'dtfd_go_')) {
            $ceng = (int) substr($dai, 8);
            $guo = \Dongtian::enter($playerId, $ceng);
            if ($guo === 'ok' || $guo === true) {
                return ['qu' => 'scene', 'wen' => ''];
            }

            return ['qu' => 'wen', 'wen' => $guo === 'need_silver' ? '银两不足！' : '请先领取对应层的洞天福地祝福再进入！'];
        }
        if ($dai === 'dtfd_buyclaw') {
            $guo = \Dongtian::buyClaw($playerId);

            return ['qu' => 'wen', 'wen' => $guo === 'need' ? '购买需要1亿银两和【宝物碎片】x100' : '你购买了【小兽爪】！'];
        }
        if ($dai === 'dtfd_upclaw') {
            $guo = \Dongtian::upClaw($playerId);

            return ['qu' => 'wen', 'wen' => $guo === 'need' ? '升级需要30亿银两和【宝物碎片】x500' : '【小兽爪】升级成功！'];
        }

        return ['qu' => 'wen', 'wen' => '没有这个洞天操作。'];
    }
}

<?php

declare(strict_types=1);

namespace Hxxy\Module\Npc;

use Hxxy\Config\AppConfig;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Player\BagService;

/**
 * 南城客栈睡觉。扣 10 万银两，气血和内力回到上限。
 */
final class InnRest
{
    public const NPC_LEGACY = 30142;

    public const COST = '100000';

    public static function kai(): self
    {
        return new self();
    }

    public function intercept(int $legacy): bool
    {
        return $legacy === self::NPC_LEGACY;
    }

    public function render(int $pid): bool
    {
        $st = Database::pdo(ConnectionKind::Game)->prepare('SELECT bbyl FROM all_yl WHERE wjid = ? LIMIT 1');
        $st->execute([$pid]);
        $have = $st->fetchColumn();
        $have = $have === false ? '0' : (string) $have;
        if (!BagService::gou($have, self::COST)) {
            echo '<font color=black>对不起！休息需要10万银两哦！</font><br>';

            return false;
        }
        if (!BagService::kai()->faYinLiang($pid, '-' . self::COST)) {
            echo '<font color=black>扣银两失败！</font><br>';

            return false;
        }
        $this->fill($pid);
        echo '<font color=black>你花了10万两银子，往床上一躺，睡了一会，只觉精力充沛！</font><br>';

        return true;
    }

    /** 上限在 ztt 的「血」「蓝」，当前值写回 zt 的「红」「蓝」。 */
    public function fill(int $pid): bool
    {
        if (!\Hxxy\Player\IdService::isValidPlayerId($pid)) {
            return false;
        }
        $fqxy = AppConfig::playRoot();
        if (!is_dir($fqxy)) {
            return false;
        }
        $saved = [];
        foreach (['wjid', 'wjxx', 'wjxx1', 'iniFile', 'npcc', 'inina', 'path', 'file', 'ininame'] as $g) {
            $saved[$g] = array_key_exists($g, $GLOBALS) ? $GLOBALS[$g] : null;
        }
        $cwd = getcwd();
        $GLOBALS['wjid'] = $pid;
        global $wjid, $wjxx1, $iniFile;
        $wjid = $pid;
        chdir($fqxy);
        include $fqxy . '/Battle/ztt.php';
        $hp = (isset($wjxx1) && is_array($wjxx1) && isset($wjxx1['血'])) ? (int) $wjxx1['血'] : 0;
        $mp = (isset($wjxx1) && is_array($wjxx1) && isset($wjxx1['蓝'])) ? (int) $wjxx1['蓝'] : 0;
        include $fqxy . '/State/zt_ini.php';
        if ($hp < 1 || $mp < 1) {
            $info = (isset($iniFile) && is_object($iniFile)) ? $iniFile->getCategory('玩家信息') : [];
            $lv = (is_array($info) && isset($info['等级'])) ? max(1, (int) $info['等级']) : 1;
            if ($hp < 1) {
                $hp = ($lv + 15) * ($lv + 15) * 2;
            }
            if ($mp < 1) {
                $mp = (int) ceil(($lv + 30) * ($lv + 20) / 4);
            }
        }
        if (isset($iniFile) && is_object($iniFile)) {
            $iniFile->updItem('玩家信息', ['红' => $hp, '蓝' => $mp]);
        }
        Database::pdo(ConnectionKind::Game)
            ->prepare('UPDATE player_char SET hp = ?, mp = ?, hp_max = ?, mp_max = ? WHERE player_id = ?')
            ->execute([$hp, $mp, $hp, $mp, $pid]);
        if (is_string($cwd) && $cwd !== '') {
            chdir($cwd);
        }
        foreach ($saved as $g => $v) {
            if ($v === null) {
                if (array_key_exists($g, $GLOBALS) && $g !== 'wjid') {
                    unset($GLOBALS[$g]);
                }
            } else {
                $GLOBALS[$g] = $v;
            }
        }
        if ($saved['wjid'] !== null) {
            $GLOBALS['wjid'] = $saved['wjid'];
        }

        return $hp > 0;
    }
}

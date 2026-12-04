<?php

declare(strict_types=1);

namespace Hxxy\Auth;

use Hxxy\Config\AppConfig;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Player\IdService;
use PDO;

/**
 * 新号进游戏时补齐角色、银两、两条初始技能和 19 项声望。
 * 已有声望只补缺号，不改已经写下的数值。
 */
final class PlayerBootstrap
{
    public static function kai(): self
    {
        return new self();
    }

    /** @return array{} */
    public function ensure(int $wjid): array
    {
        if (!IdService::isValidPlayerId($wjid)) {
            return [];
        }
        $db = Database::pdo(ConnectionKind::Game);
        $you = $db->prepare('SELECT 1 FROM all_zt WHERE wjid = ? LIMIT 1');
        $you->execute([$wjid]);
        if ($you->fetchColumn() === false) {
            $db->prepare(
                "INSERT INTO all_zt (wjid,username,sex,tx,peiou,peiouid,zzmz,zzid,zzfl,dj,mpp,bpmz,bpid,vip,vipjy,gsrl,bbrl,ckrl,emz,lh) VALUES (?,?,'0','','',0,'',0,0,1,0,'',0,0,0,500,1000000,50000000,0,0)"
            )->execute([$wjid, $this->ming($wjid)]);
        }
        $yin = $db->prepare('SELECT 1 FROM all_yl WHERE wjid = ? LIMIT 1');
        $yin->execute([$wjid]);
        if ($yin->fetchColumn() === false) {
            $db->prepare("INSERT INTO all_yl (wjid, bbyl, ckyl) VALUES (?, '1314', '0')")->execute([$wjid]);
        }
        if ($this->youBiao($db, 'xy_player_jnn')) {
            $ji = $db->prepare('SELECT 1 FROM xy_player_jnn WHERE wjid = ? LIMIT 1');
            $ji->execute([$wjid]);
            if ($ji->fetchColumn() === false) {
                $db->prepare('INSERT INTO xy_player_jnn (id, jnid, jndj, wjid) VALUES (1, 15, 1, ?), (2, 1, 1, ?)')
                    ->execute([$wjid, $wjid]);
            }
            $this->jiNeng($wjid);
        }
        if ($this->youBiao($db, 'xy_player_sw')) {
            $cha = $db->prepare('SELECT 1 FROM xy_player_sw WHERE wjid = ? AND swid = ? LIMIT 1');
            $jia = $db->prepare('INSERT INTO xy_player_sw (swid, swzz, wjid) VALUES (?, 0, ?)');
            for ($i = 1; $i <= 19; $i++) {
                $cha->execute([$wjid, $i]);
                if ($cha->fetchColumn() === false) {
                    $jia->execute([$i, $wjid]);
                }
            }
        }
        $this->fixZt($wjid);
        $this->ensureYl($wjid);
        \PlayerDb::syncChar($wjid);

        return [];
    }

    private function ming(int $wjid): string
    {
        try {
            $acc = Database::pdo(ConnectionKind::Account);
            $st = $acc->prepare('SELECT name FROM o_user_list WHERE uid = ? LIMIT 1');
            $st->execute([IdService::uidFromPlayerId($wjid)]);
            $name = $st->fetchColumn();
            return is_string($name) ? $name : '';
        } catch (\Throwable) {
            return '';
        }
    }

    private function youBiao(PDO $db, string $table): bool
    {
        $st = $db->prepare(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ? LIMIT 1'
        );
        $st->execute([$table]);

        return $st->fetchColumn() !== false;
    }

    private function jiNeng(int $wjid): void
    {
        $fqxyDir = AppConfig::fqxyRoot();
        $play = AppConfig::playRoot();
        $jnFile = $fqxyDir . '/ache/' . $wjid . '/jn.ini';
        if (\DbIniStore::fileExists($jnFile)) {
            return;
        }
        $oldWjid = $GLOBALS['wjid'] ?? null;
        $oldCwd = getcwd();
        $GLOBALS['wjid'] = $wjid;
        chdir($play);
        include $play . '/State/jn_ini.php';
        if (is_string($oldCwd) && $oldCwd !== '') {
            chdir($oldCwd);
        }
        if ($oldWjid !== null) {
            $GLOBALS['wjid'] = $oldWjid;
        }
    }

    public function fixZt(int $wjid): void
    {
        $f = AppConfig::fqxyRoot() . '/ache/' . $wjid . '/zt.ini';
        if (!\DbIniStore::isFile($f)) {
            return;
        }
        $ini = new \iniFile($f);
        $x = $ini->getCategory('玩家信息');
        if (!is_array($x) || (string) ($x['等级'] ?? '') !== '') {
            return;
        }
        $m = \PlayerStore::get($wjid, 'ztt');
        $m = (is_array($m) && isset($m['玩家信息']) && is_array($m['玩家信息'])) ? $m['玩家信息'] : [];
        $set = ['等级' => 1, '背包容量' => 1000000, '仓库容量' => 50000000, '挂售容量' => 500, 'vip等级' => 0, 'vip经验' => 0, '恶名值' => 0];
        if (!empty($m['血']) && isset($x['红'])) {
            $set['红'] = min((int) $x['红'], (int) $m['血']);
        }
        if (!empty($m['蓝']) && isset($x['蓝'])) {
            $set['蓝'] = min((int) $x['蓝'], (int) $m['蓝']);
        }
        foreach ($set as $k => $v) {
            $ini->updItem('玩家信息', [$k => $v]);
        }
    }

    public function ensureYl(int $wjid): void
    {
        $f = AppConfig::fqxyRoot() . '/ache/' . $wjid . '/yl.ini';
        if (\DbIniStore::isFile($f)) {
            return;
        }
        \DbIniStore::filePutContents($f, "[玩家]\n");
    }
}

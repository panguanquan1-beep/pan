<?php

declare(strict_types=1);

namespace Hxxy\Module\Npc;

use Hxxy\Config\AppConfig;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Player\BagService;
use PDO;

/**
 * NPC 对白、商店入口和传送。
 * 商店键是 n{npc_def.id}，和旧的数字商店号分开。
 */
final class NpcDesk
{
    public static function kai(): self
    {
        return new self();
    }

    private function ku(): PDO
    {
        return Database::pdo(ConnectionKind::Game);
    }

    /** @param list<mixed> $params @return list<array<string, mixed>> */
    private function hang(string $sql, array $params): array
    {
        $st = $this->ku()->prepare($sql);
        $st->execute($params);
        $out = $st->fetchAll();

        return is_array($out) ? $out : [];
    }

    /** @param list<mixed> $params @return array<string, mixed>|null */
    private function yi(string $sql, array $params): ?array
    {
        $hang = $this->hang($sql, $params);
        $shou = $hang[0] ?? null;

        return is_array($shou) ? $shou : null;
    }

    private function youBiao(string $name): bool
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $name)) {
            return false;
        }
        $hang = $this->yi(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ? LIMIT 1',
            [$name]
        );

        return $hang !== null;
    }

    public function zaiNa(int $legacy, int $dtx, int $dty): int
    {
        $hang = $this->yi(
            'SELECT n.id FROM npc_def n LEFT JOIN map_npc m ON m.npc_id = n.id AND m.dtx = ? AND m.dty = ? WHERE n.legacy_id = ? ORDER BY (m.npc_id IS NULL), (n.page <> 7), n.id LIMIT 1',
            [$dtx, $dty, $legacy]
        );
        if ($hang !== null) {
            return (int) $hang['id'];
        }
        $hang = $this->yi(
            'SELECT n.id FROM npc_def n LEFT JOIN map_npc m ON m.npc_id = n.id AND m.dtx = ? AND m.dty = ? WHERE n.id = ? ORDER BY (m.npc_id IS NULL), n.id LIMIT 1',
            [$dtx, $dty, $legacy]
        );

        return $hang !== null ? (int) $hang['id'] : 0;
    }

    /** @return array<string, mixed>|null */
    public function defByLegacy(int $legacy, int $dtx, int $dty): ?array
    {
        $id = $this->zaiNa($legacy, $dtx, $dty);
        if ($id <= 0) {
            return null;
        }

        return $this->yi('SELECT * FROM npc_def WHERE id = ? LIMIT 1', [$id]);
    }

    /** @return list<string> */
    public function talkPages(string $text): array
    {
        $text = trim(str_replace("\r\n", "\n", $text));
        if ($text === '') {
            return [];
        }
        $out = [];
        foreach (preg_split('/\n---+\n/', $text) ?: [] as $p) {
            $p = trim((string) $p);
            if ($p !== '') {
                $out[] = $p;
            }
        }

        return $out;
    }

    /** @return list<array<string, mixed>> */
    public function shopRows(int $npcId): array
    {
        if ($npcId <= 0 || !$this->youBiao('npc_func_shop')) {
            return [];
        }

        return $this->hang(
            'SELECT s.item_id, s.price, s.sort, d.name, d.color, d.weight FROM npc_func_shop s JOIN item_def d ON d.id = s.item_id WHERE s.npc_id = ? AND d.enabled = 1 ORDER BY s.sort, s.item_id',
            [$npcId]
        );
    }

    /** @return array<string, mixed>|null */
    public function shopRow(int $npcId, int $itemId): ?array
    {
        if ($npcId <= 0 || !$this->youBiao('npc_func_shop')) {
            return null;
        }

        return $this->yi(
            'SELECT s.item_id, s.price, s.sort, d.name, d.color, d.weight FROM npc_func_shop s JOIN item_def d ON d.id = s.item_id WHERE s.npc_id = ? AND s.item_id = ? LIMIT 1',
            [$npcId, $itemId]
        );
    }

    /** @return list<array<string, mixed>> */
    public function teleports(int $npcId): array
    {
        if ($npcId <= 0 || !$this->youBiao('npc_teleport')) {
            return [];
        }

        return $this->hang('SELECT * FROM npc_teleport WHERE npc_id = ? ORDER BY sort, id', [$npcId]);
    }

    /** @return array<string, mixed>|null */
    public function teleport(int $id): ?array
    {
        if ($id <= 0 || !$this->youBiao('npc_teleport')) {
            return null;
        }

        return $this->yi('SELECT * FROM npc_teleport WHERE id = ? LIMIT 1', [$id]);
    }

    public function playerLevel(int $pid): int
    {
        $f = new \iniFile('ache/' . $pid . '/zt.ini');

        return (int) $f->getItem('玩家信息', '等级');
    }

    public function questDone(int $pid, int $questId): bool
    {
        if ($questId <= 0) {
            return true;
        }
        $hang = $this->yi('SELECT state FROM player_quest WHERE player_id = ? AND quest_id = ? LIMIT 1', [$pid, $questId]);

        return $hang !== null && ($hang['state'] ?? '') === 'done';
    }

    public function questName(int $questId): string
    {
        $hang = $this->yi('SELECT name FROM quest_def WHERE id = ? LIMIT 1', [$questId]);

        return $hang !== null ? (string) $hang['name'] : (string) $questId;
    }

    public function playerCamp(int $pid): string
    {
        $hang = $this->yi('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1', [$pid, 'camp']);

        return $hang !== null ? (string) $hang['v'] : '';
    }

    /** @param array<string, mixed>|null $row */
    public function teleportGate(int $pid, ?array $row, ?string &$reason = null): bool
    {
        $reason = '';
        if (\TianlaoLock::inJail($pid)) {
            $reason = '天牢中不能使用传送，请找牢头赎罪后再离开。';

            return false;
        }
        if ($row === null) {
            $reason = '没有这个目的地！';

            return false;
        }
        if (isset($row['enabled']) && (int) $row['enabled'] === 0) {
            $reason = '该传送暂未开放。';

            return false;
        }
        $minLv = isset($row['min_lv']) ? (int) $row['min_lv'] : 0;
        if ($minLv > 0) {
            $lv = $this->playerLevel($pid);
            if ($lv < $minLv) {
                $reason = '需要' . $minLv . '级才能传送（当前' . $lv . '级）。';

                return false;
            }
        }
        $quest = isset($row['req_quest']) ? (int) $row['req_quest'] : 0;
        if ($quest > 0 && !$this->questDone($pid, $quest)) {
            $reason = '需完成任务「' . $this->questName($quest) . '」后才能传送。';

            return false;
        }
        $camp = isset($row['req_camp']) ? trim((string) $row['req_camp']) : '';
        if ($camp !== '') {
            $mine = $this->playerCamp($pid);
            if ($mine !== $camp) {
                $reason = '需要加入' . $camp . ($mine === '' ? '（你还没有加入阵营）' : '（你当前是' . $mine . '）') . '。';

                return false;
            }
        }

        return true;
    }

    public function cellExists(int $dtx, int $dty): bool
    {
        if (class_exists('FactionCamp', true) && \FactionCamp::isVirtualCell($dtx, $dty)) {
            return true;
        }
        $hang = $this->yi('SELECT dtx FROM map_loc WHERE dtx = ? AND dty = ? LIMIT 1', [$dtx, $dty]);

        return $hang !== null;
    }

    public function shopKey(int $npcId): string
    {
        return 'n' . $npcId;
    }

    /** @return array{0:string,1:int,2:string,3:list<string>} */
    public function parseShopKey(string $npcc): array
    {
        $p = explode('_', $npcc);
        $key = $p[0] ?? '';
        if ($key !== '' && ($key[0] === 'n' || $key[0] === 'N')) {
            return ['func', (int) substr($key, 1), $key, $p];
        }

        return ['legacy', (int) $key, (string) ((int) $key), $p];
    }

    /** @return list<array<string, mixed>> */
    public function shopGoods(string $npcc): array
    {
        $info = $this->parseShopKey($npcc);
        if ($info[0] === 'func') {
            return $this->shopRows($info[1]);
        }

        $rows = \ItemDb::shopItems($info[1]);

        return is_array($rows) ? $rows : [];
    }

    /** @return array<string, mixed>|null */
    public function shopGood(string $npcc, int $itemId): ?array
    {
        $info = $this->parseShopKey($npcc);
        if ($info[0] === 'func') {
            return $this->shopRow($info[1], $itemId);
        }
        $row = \ItemDb::shopItem($info[1], $itemId);

        return is_array($row) ? $row : null;
    }

    public function shopKeyFromNpc(string $npcc): string
    {
        return $this->parseShopKey($npcc)[2];
    }

    /** @return array{0:int,1:int} */
    private function weiZhi(int $pid): array
    {
        $f = 'ache/' . $pid . '/user.ini';
        if (!\DbIniStore::isFile($f)) {
            return [0, 0];
        }
        $a = \DbIniStore::parseIniFile($f, true);
        $zuo = is_array($a) && isset($a['地图坐标']) && is_array($a['地图坐标']) ? $a['地图坐标'] : [];

        return [(int) ($zuo['x'] ?? 0), (int) ($zuo['y'] ?? 0)];
    }

    private function lianJie(): void
    {
        if (!function_exists('iv_link')) {
            include_once AppConfig::playRoot() . '/Item/item_view.php';
        }
    }

    /**
     * 对白分段。返回 mid 表示还没到最后一段。
     */
    public function renderIntro(int $pid, int $legacy): string
    {
        $pos = $this->weiZhi($pid);
        $def = $this->defByLegacy($legacy, $pos[0], $pos[1]);
        if ($def === null) {
            return '';
        }
        $pages = $this->talkPages(isset($def['talk']) ? (string) $def['talk'] : '');
        $hasShop = $this->shopRows((int) $def['id']) !== [];
        $hasTp = $this->teleports((int) $def['id']) !== [];
        if ($pages === [] && !$hasShop && !$hasTp) {
            return '';
        }
        if ($pages === []) {
            return 'last';
        }
        $name = isset($def['name']) ? (string) $def['name'] : 'NPC';
        echo '<font color=red>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</font><br>';
        $pg = isset($_GET['npg']) ? (int) $_GET['npg'] : 1;
        if (isset($_GET['nact']) && $_GET['nact'] === 'talk' && isset($_GET['npg'])) {
            $pg = (int) $_GET['npg'];
        }
        if ($pg < 1) {
            $pg = 1;
        }
        if ($pg > count($pages)) {
            $pg = count($pages);
        }
        foreach (explode("\n", $pages[$pg - 1]) as $line) {
            echo '<font color=black>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br>';
        }
        $this->lianJie();
        if ($pg < count($pages)) {
            echo iv_link('继续', 7, $legacy, '&&nact=talk&npg=' . ($pg + 1)) . '<br>';

            return 'mid';
        }

        return 'last';
    }

    public function renderActions(int $pid, int $legacy): void
    {
        $pos = $this->weiZhi($pid);
        $def = $this->defByLegacy($legacy, $pos[0], $pos[1]);
        if ($def === null) {
            return;
        }
        $npcId = (int) $def['id'];
        $shop = $this->shopRows($npcId);
        $libaiName = isset($def['name']) ? (string) $def['name'] : '';
        $libaiLegacy = isset($def['legacy_id']) ? (int) $def['legacy_id'] : 0;
        if (\KaitianmenQuest::isLibaiNpc($npcId, $libaiLegacy) || strpos($libaiName, '李白') !== false) {
            \KaitianmenQuest::ensureLibaiRoads($npcId);
        }
        $tps = $this->teleports($npcId);
        if ($shop === [] && $tps === []) {
            return;
        }
        $this->lianJie();
        if ($shop !== []) {
            echo iv_link('买东西', 736, $this->shopKey($npcId)) . '<br>';
        }
        $tps = \KaitianmenQuest::filterTeleports($def, $tps, $pid);
        \KaitianmenQuest::renderDestHeader($def);
        $lv = $this->playerLevel($pid);
        foreach ($tps as $tp) {
            if (!is_array($tp)) {
                continue;
            }
            $label = isset($tp['label']) ? (string) $tp['label'] : '传送';
            $cost = isset($tp['cost_silver']) ? (int) $tp['cost_silver'] : 0;
            if ($cost > 0 && !str_contains($label, '（') && !str_contains($label, '(')) {
                $costTxt = $cost % 10000 === 0 ? ($cost / 10000) . '万两' : $cost . '两';
                $label .= '（' . $costTxt . '）';
            }
            $why = '';
            if ($this->teleportGate($pid, $tp, $why)) {
                echo iv_link($label, 7, $legacy, '&&nact=tp&tid=' . (int) $tp['id']) . '<br>';
                continue;
            }
            $need = [];
            if (isset($tp['min_lv']) && (int) $tp['min_lv'] > $lv) {
                $need[] = '需' . (int) $tp['min_lv'] . '级';
            }
            if (isset($tp['req_quest']) && (int) $tp['req_quest'] > 0 && !$this->questDone($pid, (int) $tp['req_quest'])) {
                $need[] = '需完成任务「' . $this->questName((int) $tp['req_quest']) . '」';
            }
            $reqCamp = isset($tp['req_camp']) ? trim((string) $tp['req_camp']) : '';
            if ($reqCamp !== '' && $this->playerCamp($pid) !== $reqCamp) {
                $need[] = '需加入' . $reqCamp;
            }
            $note = $need !== [] ? implode('，', $need) : $why;
            echo '<font color=gray>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '（未开放：' . htmlspecialchars($note, ENT_QUOTES, 'UTF-8') . '）</font><br>';
        }
    }

    /** @return true|string */
    public function doTeleport(int $pid, int $legacy, int $tid): bool|string
    {
        $row = $this->teleport($tid);
        if ($row === null) {
            return '没有这个目的地！';
        }
        $pos = $this->weiZhi($pid);
        $def = $this->defByLegacy($legacy, $pos[0], $pos[1]);
        if ($def === null || (int) $def['id'] !== (int) $row['npc_id']) {
            return '这里无法使用这个传送。';
        }
        $why = '';
        if (!$this->teleportGate($pid, $row, $why)) {
            return $why;
        }
        $toX = (int) $row['dtx'];
        $toY = (int) $row['dty'];
        if (!$this->cellExists($toX, $toY)) {
            return '这个目的地还没有地图，暂时不能传送。';
        }
        $cost = isset($row['cost_silver']) ? (string) $row['cost_silver'] : '0';
        if ($cost !== '0' && $cost !== '') {
            $have = $this->yinLiang($pid);
            if (!BagService::gou($have, $cost)) {
                return '你的银两不足！';
            }
            if (!BagService::kai()->faYinLiang($pid, '-' . $cost)) {
                return '扣银两失败！';
            }
        }
        $ini = new \iniFile('ache/' . $pid . '/user.ini');
        $ini->updItem('地图坐标', ['x' => $toX, 'y' => $toY]);

        return true;
    }

    public function renderXiaoerBuy(int $legacy): void
    {
        if ($legacy !== 30323) {
            return;
        }
        $this->lianJie();
        echo iv_link('1000两购买“村长的信”', 7, $legacy, '&&npcplain=1&nact=buyletter') . '<br>';
        echo '<font color=black>店小二：客官！吃点什么？要不要间上好的客房？</font><br>';
        echo '=====================<br>';
    }

    public function buyCunzhangLetter(int $pid, int $legacy): string
    {
        if ($legacy !== 30323) {
            return '';
        }
        $cost = '1000';
        if (!BagService::gou($this->yinLiang($pid), $cost)) {
            return '你的银两不足！';
        }
        $bao = BagService::kai();
        if (!$bao->faYinLiang($pid, '-' . $cost)) {
            return '扣银两失败！';
        }
        if ($bao->faDaoJu($pid, 9403, '1', 'xiaoer:letter') !== 'ok') {
            $bao->faYinLiang($pid, $cost);

            return '购买失败！';
        }
        $ming = $bao->wuPinMing(9403);

        return '得到' . ($ming !== '' ? $ming : '村长的信') . 'x1';
    }

    private function yinLiang(int $pid): string
    {
        $hang = $this->yi('SELECT bbyl FROM all_yl WHERE wjid = ? LIMIT 1', [$pid]);

        return $hang !== null ? (string) $hang['bbyl'] : '0';
    }
}

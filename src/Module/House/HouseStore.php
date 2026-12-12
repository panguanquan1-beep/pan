<?php

declare(strict_types=1);

namespace Hxxy\Module\House;

use Hxxy\Config\AppConfig;

/**
 * 住宅管理员和管家。
 * 家具的打造、升级、摆放走 HouseKeeper。买卖和转让在这里。
 * 连点由全站刷新校验拦住，这里不再另加一把锁。
 */
final class HouseStore
{
    public static function kai(): self
    {
        return new self();
    }

    /** @return array<string,mixed> */
    public function daKai(int $playerId, int $ye, mixed $npc): array
    {
        if ($ye === 174) {
            return $this->guan($playerId);
        }
        if ($ye === 765) {
            return $this->fangZhe($playerId, (string) $npc);
        }
        $hao = (int) $npc;
        $fang = \Hxxy\Module\House\HouseKeeper::currentHouse($playerId);
        if ($ye === 156) {
            if (!is_array($fang)) {
                return ['yang' => 'kong', 'wen' => '住宅访问状态已失效，请返回住宅入口重新进入。'];
            }

            if (!\Hxxy\Module\House\HouseKeeper::isOwner($fang, $playerId)) {
                return ['yang' => 'tan', 'zhuRen' => false];
            }

            return ['yang' => 'guanJia', 'tip' => [], 'mai' => false];
        }
        if ($ye === 165) {
            return ['yang' => 'guan', 'wen' => '未启用'];
        }
        if ($ye === 166 || $ye === 169) {
            $zhu = \Hxxy\Module\House\HouseKeeper::requireOwnerHouse($playerId);

            return [
                'yang' => 'duan',
                'wen' => !is_array($zhu) ? '未获取到住宅信息请联系gm进行解决' : ($ye === 166 ? '请选择邀请进入的好友' : '你的住所鬼都没有一个'),
                'fu' => is_array($zhu) && $ye === 166 ? '好友列表（0个）' : '',
            ];
        }
        if (!is_array($fang) || !\Hxxy\Module\House\HouseKeeper::isOwner($fang, $playerId)) {
            return ['yang' => 'cuo', 'wen' => '未获取到住宅信息请联系gm进行解决'];
        }
        if ($ye === 157) {
            return ['yang' => 'dian', 'biao' => $this->dianBiao($playerId, $fang)];
        }
        if ($ye === 158 && $hao >= 89001 && $hao <= 89015) {
            $caoId = $hao - 89000;
            $jie = \Hxxy\Module\House\GuanJiaJiaJu::mai($playerId, $caoId);
            if ($jie['ok']) {
                return ['yang' => 'guanJia', 'tip' => $jie['tip'], 'mai' => true];
            }
            $yeMian = \Hxxy\Module\House\GuanJiaJiaJu::yuLan($playerId, $caoId);
            $yeMian['tip'] = $jie['tip'];

            return $yeMian;
        }
        if ($ye === 158 && $hao >= 88001 && $hao <= 88015) {
            return \Hxxy\Module\House\GuanJiaJiaJu::yuLan($playerId, $hao - 88000);
        }
        if ($ye === 158) {
            $wu = \Hxxy\Module\House\FurnitureBook::item($hao);

            return ['yang' => 'kan', 'ming' => is_array($wu) ? (string) $wu['name'] : '', 'wen' => is_array($wu) ? (string) $wu['shop_preview'] : '未获取到家具信息请联系gm进行解决'];
        }
        if ($ye === 159) {
            return ['yang' => 'shan', 'shan' => \Hxxy\Module\House\HouseKeeper::craft($playerId, $fang, $hao)];
        }
        if ($ye === 160) {
            return ['yang' => 'lie', 'lie' => $this->jiaJu($playerId), 'shan' => null];
        }
        if ($ye === 161) {
            return $this->xiang($playerId, $hao);
        }
        if ($ye === 162 || $ye === 163) {
            $shan = \Hxxy\Module\House\HouseKeeper::place($playerId, $fang, $hao, $ye === 162);

            return ['yang' => 'lie', 'lie' => $this->jiaJu($playerId), 'shan' => $shan];
        }
        if ($ye === 164) {
            return ['yang' => 'shan', 'shan' => \Hxxy\Module\House\HouseKeeper::upgrade($playerId, $fang, $hao)];
        }

        return ['yang' => 'cuo', 'wen' => '这一页没有对应的房屋功能。'];
    }

    /** @param array<string,mixed> $fang @return array{zhu:string,lie:list<array{id:int,ming:string,jia:string}>} */
    private function dianBiao(int $playerId, array $fang): array
    {
        $lei = \Hxxy\Module\House\HouseKeeper::houseTypeOf($fang);
        $biao = \Hxxy\Module\House\FurnitureBook::houseTypeLabel($lei);
        $zhu = \Hxxy\Module\House\HouseKeeper::ownerName($fang);
        $shun = \Hxxy\Module\House\FurnitureBook::shopOrder();
        $hao = isset($shun[$lei]) && is_array($shun[$lei]) ? $shun[$lei] : [];
        $lie = [];
        foreach ($hao as $id) {
            $wu = \Hxxy\Module\House\FurnitureBook::item($id);
            if (!is_array($wu) || \Hxxy\Module\House\HouseKeeper::ownedRow($playerId, $id)) {
                continue;
            }
            $lie[] = ['id' => (int) $id, 'ming' => (string) $wu['shop_label'], 'jia' => (string) $wu['shop_cost_text']];
        }

        return ['zhu' => $zhu . '的' . $biao . '可打造的家具如下：', 'lie' => $lie];
    }

    /** @return list<array{n:int,id:int,ming:string,bai:bool,keShou:bool,keSheng:bool}> */
    private function jiaJu(int $playerId): array
    {
        $yuan = \Hxxy\Module\House\HouseKeeper::ownedList($playerId);
        $lie = [];
        $n = 0;
        if (!is_array($yuan)) {
            return [];
        }
        foreach ($yuan as $hang) {
            if (!is_array($hang) || !isset($hang['catalog']) || !is_array($hang['catalog'])) {
                continue;
            }
            $n++;
            $mu = $hang['catalog'];
            $ji = (int) $hang['furniture_level'];
            $ding = (int) $mu['max_level'];
            if (\Hxxy\Module\House\FurnitureBook::isScepter($mu)) {
                $ding = \Hxxy\Module\House\FurnitureBook::scepterSafetyLevelCap();
            }
            $lie[] = [
                'n' => $n,
                'id' => (int) $mu['orig_id'],
                'ming' => \Hxxy\Module\House\FurnitureBook::starName((string) $mu['name'], $ji),
                'bai' => isset($hang['is_placed']) && (int) $hang['is_placed'] === 1,
                'keShou' => empty($mu['cannot_unplace']),
                'keSheng' => !empty($mu['can_upgrade']) && $ji < $ding,
            ];
        }

        return $lie;
    }

    /** @return array<string,mixed> */
    private function xiang(int $playerId, int $hao): array
    {
        $wu = \Hxxy\Module\House\FurnitureBook::item($hao);
        $you = \Hxxy\Module\House\HouseKeeper::ownedRow($playerId, $hao);
        if (!is_array($wu) || !is_array($you)) {
            return ['yang' => 'xiang', 'ming' => '', 'hang' => ['未获取到家具信息请联系gm进行解决']];
        }
        $ji = (int) $you['furniture_level'];
        $hang = \Hxxy\Module\House\FurnitureBook::isScepter($wu)
            ? \Hxxy\Module\House\FurnitureBook::scepterAttrDetailLines($ji)
            : [\Hxxy\Module\House\HouseKeeper::attrText($wu, $ji)];

        return ['yang' => 'xiang', 'ming' => \Hxxy\Module\House\FurnitureBook::starName((string) $wu['name'], $ji), 'hang' => $hang];
    }

    /** @return array<string,mixed> */
    private function fangZhe(int $playerId, string $dai): array
    {
        $dai = preg_replace('/[^A-Za-z0-9_-]/', '', $dai) ?? '';
        if (strpos($dai, 'gj_') === 0) {
            $xiang = \Hxxy\Module\House\GuanJiaJiaJu::xiangQing($playerId, $dai);

            return ['yang' => 'fang', 'ming' => $xiang['ming'], 'hang' => $xiang['hang']];
        }
        $mu = \Hxxy\Module\House\FurnitureBook::itemByCode($dai);
        if (!is_array($mu)) {
            return ['yang' => 'fang', 'ming' => '', 'hang' => [\HouseFurniture::clickText($dai)]];
        }
        $you = \Hxxy\Module\House\HouseKeeper::ownedRow($playerId, (int) $mu['orig_id']);
        $ji = is_array($you) ? (int) $you['furniture_level'] : 1;
        $hang = \Hxxy\Module\House\FurnitureBook::isScepter($mu)
            ? \Hxxy\Module\House\FurnitureBook::scepterAttrDetailLines($ji)
            : [\Hxxy\Module\House\HouseKeeper::attrText($mu, $ji)];

        return ['yang' => 'fang', 'ming' => \Hxxy\Module\House\FurnitureBook::starName((string) $mu['name'], $ji), 'hang' => $hang];
    }

    /** @return array<string,mixed> */
    private function guan(int $playerId): array
    {
        $ku = \ItemDb::conn();
        $wen = '';
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $dong = isset($_POST['house_action']) ? (string) $_POST['house_action'] : '';
            if ($dong === 'buy_standard') {
                $wen = $this->mai($ku, $playerId, isset($_POST['house_type']) ? (string) $_POST['house_type'] : '', 0);
            } elseif ($dong === 'buy_official') {
                $wen = $this->mai($ku, $playerId, 'official', isset($_POST['instance_id']) ? (int) $_POST['instance_id'] : 0);
            } elseif ($dong === 'transfer') {
                $wen = $this->zhuan($ku, $playerId, isset($_POST['target_player']) ? (string) $_POST['target_player'] : '');
            }
        }
        $you = $this->yi($ku, "SELECT ph.id AS player_house_id,ph.house_instance_id,hi.house_name,hi.location_name,hd.house_type FROM xy_player_house ph JOIN xy_house_instance hi ON hi.id=ph.house_instance_id JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE ph.player_id=? AND ph.ownership_status='active' LIMIT 1", 'i', [$playerId]);
        $min = $this->yi($ku, "SELECT name,base_price,currency FROM xy_house_def WHERE code='system_residence' AND house_type='residence' AND enabled=1 LIMIT 1", '', []);
        $hao = $this->yi($ku, "SELECT name,base_price,currency FROM xy_house_def WHERE code='system_mansion' AND house_type='mansion' AND enabled=1 LIMIT 1", '', []);
        $guan = [];
        $cha = $ku->prepare("SELECT hi.id,hi.house_name,hi.location_name,hi.sale_price,hi.sale_currency FROM xy_house_instance hi JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE hd.house_type='official' AND hd.enabled=1 AND hi.entry_enabled=1 AND hi.instance_status='available' ORDER BY hd.sort_order,hi.id");
        if ($cha && $cha->execute()) {
            $guo = $cha->get_result();
            while ($guo && ($hang = $guo->fetch_assoc())) {
                $guan[] = $hang;
            }
            $cha->close();
        } elseif ($cha) {
            $cha->close();
        }

        return ['yang' => 'guanLi', 'wen' => $wen, 'you' => $you, 'min' => $min, 'hao' => $hao, 'guan' => $guan];
    }

    /** @param list<mixed> $can @return array<string,mixed>|null */
    private function yi(object $ku, string $sql, string $lei, array $can): ?array
    {
        $cha = $ku->prepare($sql);
        if (!$cha) {
            return null;
        }
        if ($lei !== '') {
            $yin = [$lei];
            foreach ($can as $i => $zhi) {
                $yin[] = &$can[$i];
            }
            call_user_func_array([$cha, 'bind_param'], $yin);
        }
        if (!$cha->execute()) {
            $cha->close();

            return null;
        }
        $guo = $cha->get_result();
        $hang = $guo ? $guo->fetch_assoc() : null;
        $cha->close();

        return is_array($hang) ? $hang : null;
    }

    /** @param list<mixed> $can */
    private function zhi(object $ku, string $sql, string $lei, array $can): bool
    {
        $cha = $ku->prepare($sql);
        if (!$cha) {
            return false;
        }
        if ($lei !== '') {
            $yin = [$lei];
            foreach ($can as $i => $zhi) {
                $yin[] = &$can[$i];
            }
            call_user_func_array([$cha, 'bind_param'], $yin);
        }
        $cheng = $cha->execute();
        $cha->close();

        return (bool) $cheng;
    }

    private function mai(object $ku, int $playerId, string $lei, int $shiLi): string
    {
        if (!\Hxxy\Player\IdService::isValidPlayerId($playerId)) {
            return '玩家账号验证失败。';
        }
        $ku->begin_transaction();
        if ($this->yi($ku, 'SELECT id FROM xy_player_house WHERE player_id=? LIMIT 1 FOR UPDATE', 'i', [$playerId])) {
            $ku->rollback();

            return '每名玩家只能拥有一套住宅，你已经有住宅了。';
        }
        $ming = '';
        $jia = 0.0;
        $bi = 'silver';
        $ding = 0;
        if ($lei === 'residence' || $lei === 'mansion') {
            $dai = $lei === 'residence' ? 'system_residence' : 'system_mansion';
            $dingYi = $this->yi($ku, 'SELECT id,house_type,name,base_price,currency,enabled FROM xy_house_def WHERE code=? LIMIT 1 FOR UPDATE', 's', [$dai]);
            if (!is_array($dingYi) || (int) $dingYi['enabled'] !== 1 || (string) $dingYi['house_type'] !== $lei) {
                $ku->rollback();

                return '住宅商品尚未初始化，请联系管理员。';
            }
            $ding = (int) $dingYi['id'];
            $jia = (float) $dingYi['base_price'];
            $bi = (string) $dingYi['currency'];
            if ($lei === 'residence') {
                $hang = $this->yi($ku, "SELECT house_name FROM xy_house_instance WHERE house_name LIKE '小桥人家%号' ORDER BY id DESC LIMIT 1", '', []);
                $n = 1;
                if (is_array($hang) && preg_match('/小桥人家([0-9]+)号/', (string) $hang['house_name'], $mm)) {
                    $n = ((int) $mm[1]) + 1;
                }
                $ming = '小桥人家' . $n . '号';
            } else {
                $ming = '豪宅';
            }
            $bian = 'player_' . $lei . '_' . $playerId . '_' . date('YmdHis') . '_' . mt_rand(100, 999);
            $zhuang = 'owned';
            $tu = '';
            $di = '';
            $diMing = '';
            $jin = 'private';
            $kai = 1;
            $cha = $ku->prepare('INSERT INTO xy_house_instance (house_def_id,instance_code,house_name,world_map_code,location_code,location_name,entry_enabled,access_mode,instance_status) VALUES (?,?,?,?,?,?,?,?,?)');
            if (!$cha) {
                $ku->rollback();

                return '创建住宅失败。';
            }
            $cha->bind_param('isssssiss', $ding, $bian, $ming, $tu, $di, $diMing, $kai, $jin, $zhuang);
            $cheng = $cha->execute();
            $cha->close();
            if (!$cheng) {
                $ku->rollback();

                return '创建住宅失败。';
            }
            $shiLi = (int) $ku->insert_id;
        } elseif ($lei === 'official') {
            $shi = $this->yi($ku, "SELECT hi.*,hd.house_type FROM xy_house_instance hi JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE hi.id=? AND hd.house_type='official' AND hd.enabled=1 AND hi.entry_enabled=1 AND hi.instance_status='available' LIMIT 1 FOR UPDATE", 'i', [$shiLi]);
            if (!is_array($shi)) {
                $ku->rollback();

                return '这套官宅已经售出或暂未开放购买。';
            }
            $ding = (int) $shi['house_def_id'];
            $jia = (float) $shi['sale_price'];
            $bi = (string) $shi['sale_currency'];
            $ming = (string) $shi['house_name'];
            $shiLi = (int) $shi['id'];
        } else {
            $ku->rollback();

            return '住宅类型无效。';
        }
        $cha = $ku->prepare("INSERT INTO xy_player_house (player_id,house_instance_id,ownership_status,acquired_at) VALUES (?,?,'active',NOW())");
        if (!$cha) {
            $ku->rollback();

            return '登记住宅所有权失败。';
        }
        $cha->bind_param('ii', $playerId, $shiLi);
        $cheng = $cha->execute();
        $cha->close();
        if (!$cheng || !$this->zhi($ku, "UPDATE xy_house_instance SET instance_status='owned' WHERE id=?", 'i', [$shiLi])) {
            $ku->rollback();

            return '登记住宅所有权失败。';
        }
        $cuo = $this->kou($ku, $playerId, $bi, $jia);
        if ($cuo !== '') {
            $ku->rollback();

            return $cuo;
        }
        $this->ji($ku, $playerId, 'house_purchase', $shiLi, $ming . ' / ' . $jia . ' ' . $bi);
        if (!$ku->commit()) {
            $ku->rollback();
            if ($bi === 'silver') {
                \Hxxy\Player\BagService::kai()->legacyAdjust($playerId, (string) (int) ceil($jia), 'bag');
            }

            return '购买失败，银两已退回。';
        }
        if ($bi === 'goldbean' && class_exists('DbIniStore', false)) {
            \DbIniStore::unlinkPath(AppConfig::fqxyRoot() . '/ache/' . $playerId . '/sc.ini');
        }
        $this->tongBu($playerId, $ming, $shiLi, $lei);

        return '购买成功，已经拥有' . $ming . '。可从主页面“住宅”进入。';
    }

    private function zhuan(object $ku, int $playerId, string $muBiao): string
    {
        $ren = $this->zhao($ku, trim($muBiao));
        if ($ren === null) {
            return '没有找到接收方角色，请填写准确角色名或玩家 ID。';
        }
        $dui = (int) $ren['player_id'];
        if ($dui === $playerId) {
            return '不能把住宅转让给自己。';
        }
        $ku->begin_transaction();
        $you = $this->yi($ku, "SELECT ph.id AS player_house_id,ph.house_instance_id,hi.house_name,hd.house_type FROM xy_player_house ph JOIN xy_house_instance hi ON hi.id=ph.house_instance_id JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE ph.player_id=? AND ph.ownership_status='active' LIMIT 1 FOR UPDATE", 'i', [$playerId]);
        if (!is_array($you)) {
            $ku->rollback();

            return '你目前没有可转让的住宅。';
        }
        if ($this->yi($ku, 'SELECT id FROM xy_player_house WHERE player_id=? LIMIT 1 FOR UPDATE', 'i', [$dui])) {
            $ku->rollback();

            return '接收方已经拥有住宅，不能再接收第二套。';
        }
        $zhu = (int) $you['player_house_id'];
        $fang = (int) $you['house_instance_id'];
        $yi = $this->zhi($ku, "UPDATE xy_player_house SET player_id=?,acquired_at=NOW() WHERE id=? AND player_id=? AND ownership_status='active'", 'iii', [$dui, $zhu, $playerId]);
        $er = $this->zhi($ku, 'UPDATE xy_player_furniture pf JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id SET pf.player_id=? WHERE hf.player_house_id=? AND pf.player_id=?', 'iii', [$dui, $zhu, $playerId]);
        $san = $this->zhi($ku, 'UPDATE xy_house_furniture SET player_id=? WHERE player_house_id=? AND player_id=?', 'iii', [$dui, $zhu, $playerId]);
        $si = $this->zhi($ku, 'UPDATE xy_house_storage SET player_id=? WHERE player_house_id=? AND player_id=?', 'iii', [$dui, $zhu, $playerId]);
        if (!$yi || !$er || !$san || !$si) {
            $ku->rollback();

            return '住宅已尝试转让，但家具或仓库数据更新失败，已取消本次转让。';
        }
        $this->ji($ku, $dui, 'house_transfer_in', $fang, '从玩家 ' . $playerId . ' 接收 ' . $you['house_name']);
        $ku->commit();
        $this->tongBu($playerId, '', 0, '');
        $this->tongBu($dui, (string) $you['house_name'], $fang, (string) $you['house_type']);

        return '住宅已转让给【' . $ren['name'] . '】。房屋和已摆放家具、仓库内容均保留。';
    }

    /** @return array{player_id:int,name:string}|null */
    private function zhao(object $ku, string $wen): ?array
    {
        if ($wen === '') {
            return null;
        }
        if (ctype_digit($wen)) {
            $hao = (int) $wen;
            if (!\Hxxy\Player\IdService::isValidPlayerId($hao)) {
                return null;
            }
            $ming = $this->ming($ku, $hao);

            return $ming !== '' ? ['player_id' => $hao, 'name' => $ming] : null;
        }
        $hang = $this->yi($ku, 'SELECT player_id,name FROM player_char WHERE name=? LIMIT 1', 's', [$wen]);
        if (is_array($hang)) {
            return ['player_id' => (int) $hang['player_id'], 'name' => (string) $hang['name']];
        }
        $hang = $this->yi($ku, 'SELECT wjid AS player_id,username AS name FROM all_zt WHERE username=? LIMIT 1', 's', [$wen]);

        return is_array($hang) ? ['player_id' => (int) $hang['player_id'], 'name' => (string) $hang['name']] : null;
    }

    private function ming(object $ku, int $playerId): string
    {
        $hang = $this->yi($ku, 'SELECT name FROM player_char WHERE player_id=? LIMIT 1', 'i', [$playerId]);
        if (is_array($hang) && trim((string) $hang['name']) !== '') {
            return (string) $hang['name'];
        }
        $hang = $this->yi($ku, 'SELECT username AS name FROM all_zt WHERE wjid=? LIMIT 1', 'i', [$playerId]);

        return is_array($hang) ? (string) $hang['name'] : '';
    }

    private function kou(object $ku, int $playerId, string $bi, float $jia): string
    {
        $shu = (int) ceil($jia);
        if ($shu <= 0) {
            return '';
        }
        if ($bi === 'silver') {
            return \Hxxy\Player\BagService::kai()->legacyDebit( $playerId, $shu) ? '' : '银两不足或扣除失败，需要 ' . $shu . ' 两。';
        }
        if ($bi === 'goldbean') {
            if (\ItemDb::qty($playerId, 9322) < $shu) {
                return '金豆不足，需要 ' . $shu . ' 个。';
            }

            return \ItemDb::consume($playerId, 9322, $shu, 'house', 'buy') ? '' : '扣除金豆失败。';
        }

        return '该住宅设置了暂不支持的货币类型。';
    }

    private function ji(object $ku, int $playerId, string $dong, int $fang, string $wen): void
    {
        $cha = $ku->prepare("INSERT INTO xy_house_log (player_id,operator_id,action_code,object_type,object_id,detail) VALUES (?,?,?,'house',?,?)");
        if (!$cha) {
            return;
        }
        $cao = $playerId;
        $cha->bind_param('iisis', $playerId, $cao, $dong, $fang, $wen);
        $cha->execute();
        $cha->close();
    }

    private function tongBu(int $playerId, string $ming, int $fang, string $lei): void
    {
        if (!\Hxxy\Player\IdService::isValidPlayerId($playerId) || !class_exists('DbIniStore', false) || !class_exists('iniFile', false)) {
            return;
        }
        $lu = AppConfig::fqxyRoot() . '/ache/' . $playerId . '/zt.ini';
        if (!\DbIniStore::isFile($lu)) {
            return;
        }
        $hao = $lei === 'residence' ? 1 : ($lei === 'mansion' ? 2 : ($lei === 'official' ? 3 : 0));
        (new \iniFile($lu))->updItem('玩家信息', ['住宅名字' => $ming, '住宅id' => $fang, '住宅分类' => $hao]);
    }
}

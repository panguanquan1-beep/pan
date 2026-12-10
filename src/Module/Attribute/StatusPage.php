<?php

declare(strict_types=1);

namespace Hxxy\Module\Attribute;

use Hxxy\Config\AppConfig;
use Hxxy\View\Lian;

/** 角色状态页。查询都在 getStatusViewData，画面在 views/status.php。 */
final class StatusPage
{
    public static function xian(): void
    {
        $yin = AppConfig::playRoot() . '/Front/page_bootstrap.php';
        if (is_file($yin)) {
            require_once $yin;
        }
        if (!function_exists('page_lock') || !page_lock()) {
            return;
        }
        try {
            $zhuang = self::getStatusViewData((int) ($GLOBALS['wjid'] ?? 0));
            $lian = new Lian();
            include __DIR__ . '/views/status.php';
        } finally {
            if (function_exists('page_unlock')) {
                page_unlock();
            }
        }
    }

    /**
     * 状态页要画的内容。VIP、徽章、称号、配偶、住宅都在这里取好。
     *
     * @return array<string, mixed>
     */
    public static function getStatusViewData(int $playerId): array
    {
        global $wjid, $iniFile, $conn, $wjxx, $wjxx1;
        $wjid = $playerId;
        $gen = AppConfig::playRoot();
        $kong = self::kong($playerId);
        if (!is_file('./State/zt_ini.php') || !is_file('./Battle/ztt.php')) {
            return $kong;
        }
        include './State/zt_ini.php';
        include './Battle/ztt.php';
        include './State/zt_ini.php';
        $wjxx = is_object($iniFile) ? $iniFile->getCategory('玩家信息') : [];
        if (!is_array($wjxx)) {
            $wjxx = [];
        }
        $zf = AppConfig::playRoot() . '/Battle/zfzt.php';
        if (is_file($zf)) {
            include $zf;
        }
        self::yin($gen);
        $qu = static function (array $a, string $k, string $d = '0'): string {
            return (isset($a[$k]) && $a[$k] !== '') ? (string) $a[$k] : $d;
        };
        $e = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
        $vip = class_exists(\RuyiDb::class, false) ? (int) \RuyiDb::getVipLevel($playerId) : 0;
        $xing = ((int) ($wjxx['性别'] ?? 0) === 1) ? '男' : (((int) ($wjxx['性别'] ?? 0) === 2) ? '女' : '未知');
        $guan = $qu($wjxx, '官职', '');
        $guanWen = ($guan !== '' && $guan !== '无') ? '（' . $e($guan) . '）' : '';
        $vipWen = '';
        $vipTu = '';
        if ($vip > 0 && class_exists(\VipIcon::class, false)) {
            $vipWen = '<div style="color: red; margin-top: 10px; margin-bottom: 0px;">vip用户</div>';
            $vipTu = '<img src="' . \VipIcon::src($vip) . '" alt="VIP' . $vip . '" style="width:18px;height:18px;vertical-align:middle; margin-top: -5px;"/> ';
        }
        $ying = '';
        if (class_exists(\FactionCamp::class, false)) {
            $ying = (string) \FactionCamp::idCampSuffix(\FactionCamp::campOf($playerId));
            if ($ying !== '') {
                $ying = '<font color="red">' . $e($ying) . '</font>';
            }
        }
        $hui = '';
        if (class_exists(\ConditionalBadgeDb::class, false)) {
            $hui = (string) \ConditionalBadgeDb::render($playerId, $vip, (int) $qu($wjxx, '等级', '0'));
        }
        $tu = '';
        if (class_exists(\AchieveDb::class) && class_exists(\RefImg::class, false)) {
            foreach (\AchieveDb::titles($playerId) as $hang) {
                if (is_array($hang)) {
                    $tu .= \RefImg::title($hang['img'] ?? '', $hang['name'] ?? '');
                }
            }
        }
        $ban = $qu($wjxx, '配偶名字', '');
        $zhuan = (int) ($wjxx['转职'] ?? 0);
        $kvZhuan = (int) \PlayerDb::get($playerId, 'zhuanzhi', '0');
        if ($kvZhuan < 3 && (int) \PlayerDb::get($playerId, 'zz109', '0') >= 99) {
            $kvZhuan = 3;
            \PlayerDb::set($playerId, 'zhuanzhi', '3');
        }
        if ($kvZhuan > $zhuan) {
            $zhuan = $kvZhuan;
            if (isset($iniFile) && is_object($iniFile)) {
                $iniFile->updItem('玩家信息', ['转职' => $zhuan]);
            }
        }
        $tou = \Hxxy\Module\Menpai\Gate::touxian(
            (int) ($wjxx['门派'] ?? 0),
            (int) ($wjxx['等级'] ?? 1),
            $zhuan
        );
        $hao = self::chengHao($playerId, $e);
        $bang = $qu($wjxx, '帮派id');
        $guo = ((int) $bang >= 1) ? $e((string) ($wjxx['帮派名字'] ?? '')) : '无';
        $fang = [];
        foreach (['住宅名字', '配偶住宅名字'] as $jian) {
            $ming = $qu($wjxx, $jian, '');
            if ($ming !== '') {
                $fang[] = $e($ming);
            }
        }
        ob_start();
        \Hxxy\Module\Npc\NpcShop::kai()->renderStatusLine($playerId);
        $tao = (string) ob_get_clean();
        $menTu = class_exists(\RefImg::class, false)
            ? (string) \RefImg::menpai($wjxx['门派'] ?? 0, $wjxx['性别'] ?? 0, $playerId)
            : '';
        $sha = \PlayerDb::get($playerId, 'shalu', '0') === '1';
        $mian = is_array($wjxx1) ? $wjxx1 : [];
        $zong = class_exists(\ItemDb::class, false) ? \ItemDb::equipTotals($playerId) : [];
        if (!is_array($zong)) {
            $zong = [];
        }
        if (!empty($GLOBALS['__ztt_item_ext'])) {
            foreach (['crit_rate', 'crit_dmg', 'dodge_rate', 'hit_rate', 'crit_resist', 'lifesteal', 'ind_atk', 'ind_def'] as $jian) {
                $zong[$jian] = 0;
            }
        }
        $kuo = [];
        $biao = [
            '吸血' => ['lifesteal', '吸血:+%d%%'],
            '暴击' => ['crit_rate', '暴击率:+%d%%'],
            '闪避' => ['dodge_rate', '闪避率:+%d%%'],
            '抗暴' => ['crit_resist', '抗暴率:+%d%%'],
            '命中' => ['hit_rate', '命中率:+%d%%'],
            '暴击伤害' => ['crit_dmg', '暴击伤害:+%d%%'],
        ];
        foreach ($biao as $jian => $ge) {
            $zhi = (int) $qu($mian, $jian) + (int) ($zong[$ge[0]] ?? 0);
            if ($zhi > 0) {
                $kuo[] = sprintf($ge[1], $zhi);
            }
        }
        $qiang = class_exists(\ItemDb::class, false) ? \ItemDb::enhanceTotals($playerId) : [];
        if (!is_array($qiang)) {
            $qiang = [];
        }
        $duGong = (int) $qu($mian, '独立攻击') + (int) ($zong['ind_atk'] ?? 0);
        $duFang = (int) $qu($mian, '独立防御') + (int) ($zong['ind_def'] ?? 0);
        $shou = '无';
        if (class_exists(\ItemDb::class, false)) {
            $chuan = \ItemDb::equipped($playerId);
            if (isset($chuan[1]) && is_array($chuan[1]) && function_exists('iv_name')) {
                $wu = $chuan[1];
                $qian = (int) ($wu['enhance_lv'] ?? 0) > 0
                    ? '+<font color="red">' . (int) $wu['enhance_lv'] . '</font>'
                    : '';
                $shou = $qian . iv_name(['name' => $wu['name'] ?? '', 'color' => $wu['color'] ?? ''], false);
            }
        }
        $deng = (int) $qu($wjxx, '等级', '0');
        $xu = ($deng + 1) * ($deng + 1) * ($deng + 1) * ($deng + 2) + 200;
        if (!function_exists('fmt_silver')) {
            $bangZhu = AppConfig::playRoot() . '/Front/helpers.php';
            if (is_file($bangZhu)) {
                require_once $bangZhu;
            }
        }

        return [
            'vipWen' => $vipWen,
            'vipTu' => $vipTu,
            'ming' => $e((string) ($wjxx['玩家名字'] ?? '')),
            'xing' => $xing,
            'guan' => $guanWen,
            'id' => $playerId,
            'ying' => $ying,
            'hui' => $hui,
            'tu' => $tu,
            'ban' => $ban === '' ? '' : $e($ban),
            'tou' => $tou,
            'hao' => $hao,
            'guo' => $guo,
            'fang' => $fang,
            'tao' => $tao,
            'menTu' => $menTu,
            'deng' => $deng,
            'sheng' => (int) \PlayerDb::get($playerId, 'zhuanzhi', '0') >= 3,
            'sha' => $sha,
            'xue' => $qu($wjxx, '红') . '/' . $qu($mian, '血'),
            'lan' => $qu($wjxx, '蓝') . '/' . $qu($mian, '蓝'),
            'kuo' => $kuo,
            'gong' => $qu($mian, '攻击') . '-' . $qu($mian, 'max攻击') . '(+' . (int) ($qiang['atk'] ?? 0) . ')',
            'fangShu' => $qu($mian, '防御') . '-' . $qu($mian, 'max防御') . '(+' . (int) ($qiang['def'] ?? 0) . ')',
            'mo' => $qu($mian, '魔攻') . '-' . $qu($mian, 'max魔攻') . '(+' . (int) ($qiang['matk'] ?? 0) . ')',
            'duGong' => $duGong > 0 ? (string) $duGong : '',
            'duFang' => $duFang > 0 ? (string) $duFang : '',
            'shou' => $shou,
            'jing' => function_exists('fmt_silver') ? fmt_silver($qu($wjxx, '经验'), false) : $qu($wjxx, '经验'),
            'xu' => function_exists('fmt_silver') ? fmt_silver($xu, false) : (string) $xu,
            'bing' => (int) $qu($mian, '冰攻'),
            'huo' => (int) $qu($mian, '火攻'),
            'lei' => (int) $qu($mian, '雷攻'),
            'bingF' => (int) $qu($mian, '冰防'),
            'huoF' => (int) $qu($mian, '火防'),
            'leiF' => (int) $qu($mian, '雷防'),
            'shuo' => $e($qu($wjxx, '说说', '无')),
            'ling' => (int) $qu($wjxx, '灵魂'),
        ];
    }

    /** 超级大富豪这一块始终排在称号行最前。 */
    public static function chengHaoPai(string $tl): string
    {
        if (preg_match('/\[[^\]]*超级大富豪[^\]]*\]/u', $tl, $zhao) !== 1) {
            return $tl;
        }
        $kuai = $zhao[0];
        $wei = strpos($tl, $kuai);
        if ($wei === false || $wei === 0) {
            return $tl;
        }

        return $kuai . substr($tl, 0, $wei) . substr($tl, $wei + strlen($kuai));
    }

    /** @param callable(string):string $e */
    private static function chengHao(int $playerId, callable $e): string
    {
        global $wjid, $iniFile, $conn;
        $wjid = $playerId;
        $ming = [];
        if (is_file('./State/tx_ini.php')) {
            include './State/tx_ini.php';
            if (is_object($iniFile)) {
                $qu = $iniFile->getCategory('头衔名字');
                if (is_array($qu)) {
                    $ming = $qu;
                }
            }
        }
        $ji = [];
        if (is_file('./sql/mysql.php')) {
            include './sql/mysql.php';
            if (class_exists(\PlayerSqlCompat::class, false)) {
                $jie = \PlayerSqlCompat::query('SELECT txid,level FROM `txlevel' . (int) $playerId . '`', $conn ?? null);
                if ($jie) {
                    while ($hang = mysql_fetch_array($jie)) {
                        if (is_array($hang)) {
                            $ji[(int) $hang['txid']] = (int) $hang['level'];
                        }
                    }
                }
            }
        }
        $fu = [153, 1046, 152, 151];
        $tl = '';
        foreach ($fu as $id) {
            if (empty($ming[$id]) || $ming[$id] == '123') {
                continue;
            }
            $lv = $ji[$id] ?? 1;
            $tn = $e((string) $ming[$id]);
            $tl .= '[<font color="red">' . ($id === 1046 ? "☆{$lv}级☆{$tn}☆" : "{$lv}级{$tn}") . '</font>]';
        }
        foreach ($ming as $id => $tn) {
            if ((int) $id <= 0 || $tn === '' || $tn == '123' || in_array((int) $id, $fu, true)) {
                continue;
            }
            $tl .= '[' . $e((string) $tn) . ']';
        }
        if (class_exists(\TitleDb::class, false)) {
            $tl = \TitleDb::line($playerId) . $tl;
        }

        return self::chengHaoPai($tl);
    }

    /** @return array<string, mixed> */
    private static function kong(int $playerId): array
    {
        return [
            'vipWen' => '', 'vipTu' => '', 'ming' => '', 'xing' => '未知', 'guan' => '',
            'id' => $playerId, 'ying' => '', 'hui' => '', 'tu' => '', 'ban' => '', 'tou' => '',
            'hao' => '', 'guo' => '无', 'fang' => [], 'tao' => '', 'menTu' => '', 'deng' => 0, 'sheng' => false,
            'sha' => false, 'xue' => '0/0', 'lan' => '0/0', 'kuo' => [], 'gong' => '0-0(+0)',
            'fangShu' => '0-0(+0)', 'mo' => '0-0(+0)', 'duGong' => '', 'duFang' => '', 'shou' => '无',
            'jing' => '0', 'xu' => '0', 'bing' => 0, 'huo' => 0, 'lei' => 0, 'bingF' => 0, 'huoF' => 0,
            'leiF' => 0, 'shuo' => '无', 'ling' => 0,
        ];
    }

    private static function yin(string $gen): void
    {
        $wen = AppConfig::playRoot() . '/Item/item_view.php';
        if (is_file($wen)) {
            require_once $wen;
        }
        unset($gen);
        class_exists('PlayerSqlCompat');
        class_exists('RuyiDb');
        class_exists('RefImg');
        class_exists('VipIcon');
        class_exists('FactionCamp');
        class_exists('ConditionalBadgeDb');
        class_exists('TitleDb');
    }
}

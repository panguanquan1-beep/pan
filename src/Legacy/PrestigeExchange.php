<?php
/**
 * 个人声望>>>>获取声望：1 金豆兑换各区域声望（对照官方截图）
 * PHP 5.6 兼容：不用 ??、不用类型声明、函数调用参数末尾不加逗号
 */
class PrestigeExchange
{
    const CMD = 836;
    const GOLD_BEAN_ID = 9322;
    const MAX_BATCH = 999;

    /**
     * 截图逐行：数字是 1 金豆换到的声望数量。
     * 将军府/龙宫/方寸山为「批量兑换」，其余为单次「兑换」。
     * 三清观、智渊寺在 swxx.php 原 1–24 中没有，按 因果岛(24) 之后编号 25、26。
     */
    public static function items()
    {
        return array(
            array('key' => 'jjf', 'amount' => 1000000, 'label' => '【将军府】声望', 'sw_name' => '将军府声望', 'swid' => 2, 'batch' => true),
            array('key' => 'lg', 'amount' => 1000000, 'label' => '【龙宫】声望', 'sw_name' => '龙宫声望', 'swid' => 3, 'batch' => true),
            array('key' => 'fcs', 'amount' => 1000000, 'label' => '【方寸山】声望', 'sw_name' => '方寸山声望', 'swid' => 4, 'batch' => true),
            array('key' => 'em', 'amount' => 300000, 'label' => '【恶魔广场】声望', 'sw_name' => '恶魔广场声望', 'swid' => 7, 'batch' => false),
            array('key' => 'al', 'amount' => 150000, 'label' => '【傲来国】声望', 'sw_name' => '傲来国声望', 'swid' => 13, 'batch' => false),
            array('key' => 'tg', 'amount' => 150000, 'label' => '【天宫】声望', 'sw_name' => '天宫声望', 'swid' => 11, 'batch' => false),
            array('key' => 'camp', 'amount' => 100, 'label' => '【阵营贡献值】', 'sw_name' => '阵营贡献值', 'swid' => 0, 'kind' => 'camp', 'batch' => false),
            array('key' => 'df', 'amount' => 150000, 'label' => '【地府】声望', 'sw_name' => '地府声望', 'swid' => 12, 'batch' => false),
            array('key' => 'fq', 'amount' => 10000, 'label' => '【夫妻】声望', 'sw_name' => '夫妻声望', 'swid' => 1, 'batch' => false),
            array('key' => 'bx', 'amount' => 80000, 'label' => '【宝象国】声望', 'sw_name' => '宝象国声望', 'swid' => 9, 'batch' => false),
            array('key' => 'wj', 'amount' => 50000, 'label' => '【乌鸡国】声望', 'sw_name' => '乌鸡国声望', 'swid' => 10, 'batch' => false),
            array('key' => 'cc', 'amount' => 10000, 'label' => '【车迟国】声望', 'sw_name' => '车迟国声望', 'swid' => 14, 'batch' => false),
            array('key' => 'sqg', 'amount' => 1000, 'label' => '三清观声望', 'sw_name' => '三清观声望', 'swid' => 25, 'batch' => false),
            array('key' => 'zyy', 'amount' => 1000, 'label' => '智渊寺声望', 'sw_name' => '智渊寺声望', 'swid' => 26, 'batch' => false),
            array('key' => 'ne', 'amount' => 10000, 'label' => '【女儿国】声望', 'sw_name' => '女儿国声望', 'swid' => 15, 'batch' => false),
            array('key' => 'js', 'amount' => 10000, 'label' => '【祭赛国】声望', 'sw_name' => '祭赛国声望', 'swid' => 16, 'batch' => false),
            array('key' => 'zz', 'amount' => 10000, 'label' => '【朱紫国】声望', 'sw_name' => '朱紫国声望', 'swid' => 17, 'batch' => false),
            array('key' => 'bq', 'amount' => 10000, 'label' => '【比丘国】声望', 'sw_name' => '比丘国声望', 'swid' => 18, 'batch' => false),
            array('key' => 'tf', 'amount' => 10000, 'label' => '【天法国】声望', 'sw_name' => '天法国声望', 'swid' => 19, 'batch' => false),
            array('key' => 'fx', 'amount' => 8000, 'label' => '【凤仙郡】声望', 'sw_name' => '凤仙郡声望', 'swid' => 20, 'batch' => false),
            array('key' => 'yh', 'amount' => 8000, 'label' => '【玉华郡】声望', 'sw_name' => '玉华郡声望', 'swid' => 21, 'batch' => false),
            array('key' => 'jp', 'amount' => 8000, 'label' => '【金平府】声望', 'sw_name' => '金平府声望', 'swid' => 22, 'batch' => false),
            array('key' => 'tz', 'amount' => 5000, 'label' => '【天竺国】声望', 'sw_name' => '天竺国声望', 'swid' => 23, 'batch' => false),
        );
    }

    public static function find($key)
    {
        foreach (self::items() as $it) {
            if ($it['key'] === $key) return $it;
        }
        return null;
    }

    public static function lineText($it)
    {
        $btn = !empty($it['batch']) ? '批量兑换' : '兑换';
        $lab = $it['label'];
        // 截图：声望项「……声望 兑换」，阵营贡献「……贡献值】兑换」（按钮前无空格）
        $sp = (strlen($lab) >= 6 && substr($lab, -6) === '声望') ? ' ' : '';
        return (int)$it['amount'] . ' ' . $lab . $sp . $btn;
    }

    public static function link($text, $npcv, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = self::CMD;
        $npc[] = $npcv;
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>" . $text . "</font></a>";
    }

    public static function echoFooter($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $withList)
    {
        if ($withList) {
            echo self::link('返回获取声望', 'list', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>返回游戏</font></a><br/>";
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>返回场景</font></a><br/>";
    }

    public static function renderPage($wjid, $npcc, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        self::ensureDeps();
        $wjid = (int)$wjid;
        $npcc = (string)$npcc;
        if ($npcc === '' || $npcc === '0' || $npcc === 'list') {
            self::renderList($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($npcc, 'bat_') === 0) {
            self::renderBatch((string)substr($npcc, 4), $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($npcc, 'do_') === 0) {
            $rest = (string)substr($npcc, 3);
            $pos = strrpos($rest, '_');
            if ($pos === false) {
                echo '<font color=black>参数不对！</font><br/>';
                self::echoFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
                return;
            }
            $key = substr($rest, 0, $pos);
            $n = (int)substr($rest, $pos + 1);
            $r = self::doExchange($wjid, $key, $n);
            if (!empty($r['ok'])) {
                echo '<font color=black>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
            } else {
                echo '<font color=red>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            self::echoFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        if (strpos($npcc, 'ex_') === 0) {
            $r = self::doExchange($wjid, (string)substr($npcc, 3), 1);
            if (!empty($r['ok'])) {
                echo '<font color=black>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
            } else {
                echo '<font color=red>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            self::echoFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        echo '<font color=black>没有这个兑换项！</font><br/>';
        self::echoFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
    }

    public static function renderList($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo '<font color=black>个人声望&gt;&gt;&gt;&gt;获取声望</font><br/>';
        echo '<font color=black>这里可以使用【金豆】x1兑换各区域声望</font><br/>';
        $beanId = self::beanId($wjid);
        $have = $beanId > 0 ? (int)ItemDb::qty($wjid, $beanId) : 0;
        echo '<font color=black>当前金豆：' . $have . '</font><br/>';
        foreach (self::items() as $it) {
            $lab = $it['label'];
            $sp = (strlen($lab) >= 6 && substr($lab, -6) === '声望') ? ' ' : '';
            echo '<font color=black>' . (int)$it['amount'] . ' ' . $lab . $sp . '</font>';
            if (!empty($it['batch'])) {
                echo self::link('批量兑换', 'bat_' . $it['key'], $wjid, $a1, $cmid, $cdid, $clj, $npc);
            } else {
                echo self::link('兑换', 'ex_' . $it['key'], $wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            echo '<br/>';
        }
        self::echoFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, false);
    }

    public static function renderBatch($key, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $it = self::find($key);
        if (!$it || empty($it['batch'])) {
            echo '<font color=black>没有这个批量兑换项！</font><br/>';
            self::echoFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        $beanId = self::beanId($wjid);
        $have = $beanId > 0 ? (int)ItemDb::qty($wjid, $beanId) : 0;
        $max = $have;
        if ($max > self::MAX_BATCH) $max = self::MAX_BATCH;
        echo '<font color=black>批量兑换</font><br/>';
        echo '<font color=black>1【金豆】兑换 ' . (int)$it['amount'] . ' ' . $it['label'] . '</font><br/>';
        echo '<font color=black>当前金豆：' . $have . '，最多可兑换 ' . $max . ' 份。</font><br/>';
        if ($max < 1) {
            echo '<font color=red>金豆不足，无法兑换。</font><br/>';
        } else {
            $counts = array(1, 5, 10, 50);
            if ($max > 100) $counts[] = 100;
            $counts[] = $max;
            $uniq = array();
            foreach ($counts as $c) {
                $c = (int)$c;
                if ($c >= 1 && $c <= $max && !isset($uniq[$c])) $uniq[$c] = 1;
            }
            echo '<font color=black>选择兑换份数（每份消耗【金豆】x1）：</font><br/>';
            foreach ($uniq as $c => $_v) {
                echo self::link('x' . $c, 'do_' . $it['key'] . '_' . $c, $wjid, $a1, $cmid, $cdid, $clj, $npc) . ' ';
            }
            echo '<br/>';
        }
        self::echoFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
    }

    /**
     * $qty 份，每份 1 金豆，得到 amount*$qty 点对应声望/贡献。
     * 返回 array('ok'=>0|1, 'msg'=>...)
     */
    public static function doExchange($pid, $key, $qty)
    {
        self::ensureDeps();
        $pid = (int)$pid;
        $qty = (int)$qty;
        $it = self::find($key);
        if (!$it) return array('ok' => 0, 'msg' => '没有这个兑换项！');
        if ($qty < 1 || $qty > self::MAX_BATCH) return array('ok' => 0, 'msg' => '兑换数量需在 1~' . self::MAX_BATCH . ' 之间。');
        if (empty($it['batch']) && $qty !== 1) return array('ok' => 0, 'msg' => '此项只能单次兑换。');
        $beanId = self::beanId($pid);
        if ($beanId <= 0) return array('ok' => 0, 'msg' => '系统繁忙，请稍后再试。');
        $have = (int)ItemDb::qty($pid, $beanId);
        if ($have < $qty) return array('ok' => 0, 'msg' => '金豆不足，需要【金豆】x' . $qty . '，当前：' . $have . '。');
        if (!self::consumeBeans($pid, $beanId, $qty, 'prestige_ex_' . $key)) {
            return array('ok' => 0, 'msg' => '金豆扣除失败，请确认金豆未被上锁。');
        }
        $gain = (int)$it['amount'] * $qty;
        $ok = false;
        if (isset($it['kind']) && $it['kind'] === 'camp') {
            class_exists('AchieveDb');
            if (class_exists('AchieveDb', false) && method_exists('AchieveDb', 'addCampGx')) {
                AchieveDb::addCampGx($pid, $gain);
                $ok = true;
            }
        } else {
            class_exists('XianhunUpgrade');
            if (class_exists('XianhunUpgrade', false)) {
                $ok = XianhunUpgrade::prestigeAdd($pid, (int)$it['swid'], $gain, $it['sw_name']);
                if ($ok) {
                    $now = XianhunUpgrade::prestigeGet($pid, (int)$it['swid']);
                    self::writePrestigeIni($pid, (int)$it['swid'], $it['sw_name'], $gain, $now);
                }
            }
        }
        if (!$ok) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $beanId, $qty, 'prestige_ex_refund', $key);
            return array('ok' => 0, 'msg' => '兑换失败，金豆已退回。');
        }
        return array(
            'ok' => 1,
            'msg' => '失去【金豆】x' . $qty . '，得到' . $it['label'] . 'x' . $gain,
            'gain' => $gain,
            'beans' => $qty,
        );
    }

    private static function consumeBeans($pid, $beanId, $n, $reason)
    {
        $pid = (int)$pid;
        $beanId = (int)$beanId;
        $need = (int)$n;
        if ($pid <= 0 || $beanId <= 0 || $need <= 0) return false;
        class_exists('XianhunUpgrade');
        if (class_exists('XianhunUpgrade', false) && method_exists('XianhunUpgrade', 'consumeBag')) {
            return XianhunUpgrade::consumeBag($pid, $beanId, $need, $reason);
        }
        return false;
    }

    /**
     * 背包里的金豆。优先 9322；没有时再按〖金豆〗、【金豆】找。
     */
    private static function beanId($pid)
    {
        self::ensureDeps();
        $pid = (int)$pid;
        if ($pid <= 0 || !class_exists('ItemDb', false)) return 0;
        $id = self::GOLD_BEAN_ID;
        if ((int)ItemDb::qty($pid, $id) > 0) return $id;
        if (!class_exists('XianhunUpgrade', false)) return $id;
        $names = array('〖金豆〗', '【金豆】');
        foreach ($names as $name) {
            $byName = (int)XianhunUpgrade::findItemId($name, 0);
            if ($byName > 0 && (int)ItemDb::qty($pid, $byName) > 0) return $byName;
        }
        return $id;
    }

    /**
     * 声望页读 sw.ini。库里的数和页面上原来的数取更高的那个，避免把旧档写低。
     */
    private static function writePrestigeIni($pid, $swid, $name, $gain, $sqlNow)
    {
        if ($name === '' || $name === null) return;
        $pid = (int)$pid;
        $swid = (int)$swid;
        $gain = (int)$gain;
        $sqlNow = (int)$sqlNow;
        class_exists('DbIniStore');
        if (!class_exists('iniFile', false)) {
            $p = '';
            if (function_exists('hxxy_play')) $p = hxxy_play() . '/Runtime/iniclass.php';
            if ($p === '' || !is_file($p)) $p = dirname(__DIR__) . '/Game/Runtime/iniclass.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('iniFile', false)) return;
        $file = 'ache/' . $pid . '/sw.ini';
        $f = new iniFile($file);
        $old = $f->getItem('声望值', $name);
        $old = ($old === null || $old === '') ? 0 : (int)$old;
        $show = $sqlNow;
        $raised = $old + $gain;
        if ($raised > $show) $show = $raised;
        if ($old > $show) $show = $old;
        if ($show !== $old) {
            $f->updItem('声望值', array($name => $show));
        }
        self::writeLegacySw($pid, $swid, $show);
    }

    /** 旧声望表 sw{玩家号}。表不存在就跳过，不中断兑换。 */
    private static function writeLegacySw($pid, $swid, $value)
    {
        $pid = (int)$pid;
        $swid = (int)$swid;
        $value = (int)$value;
        if ($pid <= 0 || $swid <= 0) return;
        if (!class_exists('ItemDb', false)) return;
        $db = ItemDb::conn();
        if (!$db) return;
        $table = 'sw' . $pid;
        $upd = $db->prepare('UPDATE `' . $table . '` SET swzz=? WHERE swid=?');
        if (!$upd) return;
        $upd->bind_param('ii', $value, $swid);
        $upd->execute();
        $upd->close();
        $cha = $db->prepare('SELECT swid FROM `' . $table . '` WHERE swid=? LIMIT 1');
        if (!$cha) return;
        $cha->bind_param('i', $swid);
        $cha->execute();
        $you = $cha->get_result();
        $hang = $you ? $you->fetch_assoc() : null;
        $cha->close();
        if ($hang) return;
        $ins = $db->prepare('INSERT INTO `' . $table . '` (swid, swzz) VALUES (?, ?)');
        if (!$ins) return;
        $ins->bind_param('ii', $swid, $value);
        $ins->execute();
        $ins->close();
    }

    private static function ensureDeps()
    {
        class_exists('XianhunUpgrade');
        class_exists('ItemDb');
        class_exists('DbIniStore');
    }
}

<?php
require_once __DIR__ . '/wan.php';
require_once __DIR__ . '/../Game/Front/player_online.php';

/**
 * 聊天存储：公共/国家/私聊，以及系统历史。
 * 聊天消息只保留 30 分钟，读取或写入时清理过期条目。
 * PHP 5.6 兼容。
 */
class_exists('DbIniStore');
class ChatStore
{
    const RETAIN = 1800;
    const MAXLEN = 120;

    public static function fqxy()
    {
        return hxxy_wan() . '/fqxy';
    }

    public static function publicFile()
    {
        return self::fqxy() . '/acher/lt/lt.ini';
    }

    public static function nationFile($bpid)
    {
        $bpid = (int)$bpid;
        return self::fqxy() . '/acher/lt/gjlt' . $bpid . '.ini';
    }

    public static function sltFile($pid)
    {
        return self::fqxy() . '/ache/' . (int)$pid . '/slt.ini';
    }

    public static function slttFile($pid)
    {
        return self::fqxy() . '/ache/' . (int)$pid . '/sltt.ini';
    }

    public static function sysHistoryFile()
    {
        return self::fqxy() . '/msg/sys_history.txt';
    }

    public static function queueFile()
    {
        return self::fqxy() . '/msg/msg_queue.txt';
    }

    /** 每位玩家独立的主页未读聊天队列；与30分钟聊天历史完全分离。 */
    private static function playerChatFeedFile($pid)
    {
        return self::fqxy() . '/ache/' . (int)$pid . '/chat_feed_unread.txt';
    }

    /** 向一个接收玩家追加一条未读消息。队列只在该玩家主页成功读取后消费，不按时间过期。 */
    private static function appendPlayerChatFeed($toPid, $channel, $fromPid, $name, $vip, $msg)
    {
        $toPid = (int)$toPid;
        $fromPid = (int)$fromPid;
        if (!xy_is_player_id($toPid) || $toPid === $fromPid) return false;
        if ($channel !== 'public' && $channel !== 'nation') return false;

        $dir = self::fqxy() . '/ache/' . $toPid;
        if (!is_dir($dir) && !@mkdir($dir, 0777, true)) return false;
        $file = self::playerChatFeedFile($toPid);
        $line = time() . '|' . $channel . '|' . $fromPid . '|' . (int)$vip . '|'
              . base64_encode((string)$name) . '|' . base64_encode((string)$msg) . "\n";
        $fp = @fopen($file, 'a');
        if (!$fp) return false;
        $ok = false;
        if (@flock($fp, LOCK_EX)) {
            $ok = (@fwrite($fp, $line) !== false);
            @fflush($fp);
            @flock($fp, LOCK_UN);
        }
        @fclose($fp);
        return $ok;
    }

    /**
     * 公聊发给所有角色；国家聊天只发给 all_zt 中当前属于该国家的角色。
     * 玩家自己的消息不进入自己的未读队列，发送成功提示由独立的一次性提示负责。
     */
    private static function broadcastPlayerChatFeed($channel, $bpid, $fromPid, $name, $vip, $msg)
    {
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $db = ItemDb::conn();
        $sql = 'SELECT wjid FROM all_zt WHERE wjid >= 10000';
        if ($channel === 'nation') {
            $bpid = (int)$bpid;
            if ($bpid < 1) return 0;
            $sql .= ' AND bpid=' . $bpid;
        } elseif ($channel !== 'public') {
            return 0;
        }
        $res = $db->query($sql);
        if (!$res) {
            error_log('ChatStore broadcast feed query failed: ' . $db->error);
            return 0;
        }
        $count = 0;
        while ($row = $res->fetch_assoc()) {
            $toPid = isset($row['wjid']) ? (int)$row['wjid'] : 0;
            if (!xy_is_player_id($toPid) || $toPid === (int)$fromPid) continue;
            if (self::appendPlayerChatFeed($toPid, $channel, $fromPid, $name, $vip, $msg)) $count++;
        }
        $res->free();
        return $count;
    }

    /**
     * 读取主页未读消息并立即消费：
     * - 不设30分钟期限，玩家离开主页多久都保留；
     * - 页面只取当前可显示的频道；关闭的频道留在队列；
     * - 每条被返回的消息从队列删除，刷新主页不会重复显示；
     * - $limit 防止超过玩家设置的主页消息条数。
     */
    public static function consumePlayerChatFeed($pid, $allowPublic, $allowNation, $limit)
    {
        $pid = (int)$pid;
        $limit = (int)$limit;
        if (!xy_is_player_id($pid) || $limit < 1 || (!$allowPublic && !$allowNation)) return array();
        $file = self::playerChatFeedFile($pid);
        if (!is_file($file)) return array();

        $fp = @fopen($file, 'c+');
        if (!$fp) return array();
        $out = array();
        if (@flock($fp, LOCK_EX)) {
            @rewind($fp);
            $raw = stream_get_contents($fp);
            $lines = preg_split('/\r?\n/', (string)$raw);
            $remain = array();
            foreach ($lines as $line) {
                if ($line === '') continue;
                $parts = explode('|', $line, 6);
                if (count($parts) !== 6 || !ctype_digit($parts[0]) || !ctype_digit($parts[2]) || !ctype_digit($parts[3])) {
                    // 非本程序写入的损坏行丢弃，避免队列永久卡住。
                    continue;
                }
                $channel = $parts[1];
                $allowed = ($channel === 'public' && $allowPublic) || ($channel === 'nation' && $allowNation);
                if (!$allowed || count($out) >= $limit) {
                    $remain[] = $line;
                    continue;
                }
                $name = base64_decode($parts[4], true);
                $msg = base64_decode($parts[5], true);
                if ($name === false || $msg === false) continue;
                $out[] = array(
                    'time' => (int)$parts[0],
                    'channel' => $channel,
                    'id' => (int)$parts[2],
                    'vip' => (int)$parts[3],
                    'name' => $name,
                    'msg' => $msg
                );
            }
            @ftruncate($fp, 0);
            @rewind($fp);
            if ($remain) @fwrite($fp, implode("\n", $remain) . "\n");
            @fflush($fp);
            @flock($fp, LOCK_UN);
        }
        @fclose($fp);
        return $out;
    }

    /** 写入玩家一次性页面提示：显示一次后立即清空。 */
    public static function setPlayerNotice($pid)
    {
        $pid = (int)$pid;
        if (!xy_is_player_id($pid)) return false;
        $dir = self::fqxy() . '/ache/' . $pid;
        if (!is_dir($dir) && !@mkdir($dir, 0777, true)) return false;
        $file = $dir . '/chat_notice_once.txt';
        $fp = @fopen($file, 'c+');
        if (!$fp) return false;
        $ok = false;
        if (@flock($fp, LOCK_EX)) {
            @ftruncate($fp, 0);
            @rewind($fp);
            $ok = (@fwrite($fp, (string)time()) !== false);
            @fflush($fp);
            @flock($fp, LOCK_UN);
        }
        @fclose($fp);
        return $ok;
    }

    /** 读取并消费玩家一次性页面提示；不按时间过期，首次进入主页时显示一次。 */
    public static function consumePlayerNotice($pid)
    {
        $pid = (int)$pid;
        if (!xy_is_player_id($pid)) return false;
        $file = self::fqxy() . '/ache/' . $pid . '/chat_notice_once.txt';
        if (!is_file($file)) return false;
        $fp = @fopen($file, 'c+');
        if (!$fp) return false;
        $raw = '';
        if (@flock($fp, LOCK_EX)) {
            @rewind($fp);
            $raw = trim((string)stream_get_contents($fp));
            // 清空而不 unlink，避免并发请求在不同 inode 上重复消费。
            @ftruncate($fp, 0);
            @fflush($fp);
            @flock($fp, LOCK_UN);
        }
        @fclose($fp);
        if ($raw === '' || !ctype_digit($raw)) return false;
        // 只要提示仍处于待显示状态就显示；不设置 2 分钟或其他时间期限。
        // 文件已在上面加锁并清空，因此同一玩家下一次刷新不会再次看到。
        return ((int)$raw > 0);
    }

    public static function sanitize($text)
    {
        $t = (string)$text;
        $t = str_replace(array("\r", "\0"), array('', ''), $t);
        $t = trim($t);
        $len = self::strlen($t);
        if ($len > self::MAXLEN) {
            $t = self::substr($t, 0, self::MAXLEN);
        }
        return $t;
    }

    public static function strlen($t)
    {
        if (function_exists('mb_strlen')) return mb_strlen((string)$t, 'UTF-8');
        if (function_exists('iconv_strlen')) {
            $n = @iconv_strlen((string)$t, 'UTF-8');
            if ($n !== false) return $n;
        }
        return strlen((string)$t);
    }

    public static function substr($t, $start, $len)
    {
        if (function_exists('mb_substr')) return mb_substr((string)$t, $start, $len, 'UTF-8');
        if (function_exists('iconv_substr')) {
            $s = @iconv_substr((string)$t, $start, $len, 'UTF-8');
            if ($s !== false) return $s;
        }
        return substr((string)$t, $start, $len);
    }

    public static function ensureIni($file)
    {
        self::ensureIniClass();
        $dir = dirname($file);
        if ($dir !== '' && !is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        if (!DbIniStore::fileExists($file)) {
            DbIniStore::filePutContents($file, "[玩家]\r\n");
            $iniFile = new iniFile($file);
            $iniFile->addItem('玩家排序', array('初始' => '排序'));
            $iniFile->addItem('玩家id', array('初始' => 123));
            $iniFile->addItem('玩家名字', array('初始' => 123));
            $iniFile->addItem('玩家vip', array('初始' => 123));
            $iniFile->addItem('玩家发言', array('初始' => 123));
            $iniFile->addItem('玩家时间', array('初始' => 0));
        }
        return new iniFile($file);
    }

    private static function ensureIniClass()
    {
        if (!class_exists('iniFile', false)) {
            require_once self::fqxy() . '/class/iniclass.php';
        }
    }

    public static function pruneHandle($iniFile)
    {
        if (!is_object($iniFile)) return;
        $sort = $iniFile->getCategory('玩家排序');
        if (!is_array($sort)) return;
        $now = time();
        $cut = $now - self::RETAIN;
        foreach ($sort as $key => $seq) {
            if ($key === '初始' || $seq === '排序' || $seq === '' || $seq === null) continue;
            $seqKey = (string)$seq;
            $ts = $iniFile->getItem('玩家时间', $seqKey);
            $ts = ($ts === '' || $ts === null) ? 0 : (int)$ts;
            if ($ts >= $cut && $ts <= $now + 60) continue;
            $iniFile->delItem('玩家排序', $key);
            $iniFile->delItem('玩家id', $seqKey);
            $iniFile->delItem('玩家vip', $seqKey);
            $iniFile->delItem('玩家名字', $seqKey);
            $iniFile->delItem('玩家发言', $seqKey);
            $iniFile->delItem('玩家时间', $seqKey);
        }
    }

    public static function pruneIni($file)
    {
        if ($file === '' || !DbIniStore::fileExists($file)) return;
        self::ensureIniClass();
        $iniFile = new iniFile($file);
        self::pruneHandle($iniFile);
    }

    public static function addToIni($file, $fromId, $name, $vip, $msg, $prune = true)
    {
        $msg = self::sanitize($msg);
        if ($msg === '') return false;
        $iniFile = self::ensureIni($file);
        if ($prune) self::pruneHandle($iniFile);
        $sort = $iniFile->getCategory('玩家排序');
        if (!is_array($sort)) $sort = array();
        $max = 0;
        foreach ($sort as $key => $seq) {
            if ($key === '初始' || $seq === '排序' || $seq === '' || $seq === null) continue;
            if ((int)$seq > $max) $max = (int)$seq;
        }
        $max = $max + 1;
        $fromId = (int)$fromId;
        $zbidd = $fromId . '_' . $max;
        $iniFile->addItem('玩家排序', array($zbidd => $max));
        $iniFile->addItem('玩家id', array($max => $fromId));
        $iniFile->addItem('玩家vip', array($max => (int)$vip));
        $iniFile->addItem('玩家名字', array($max => (string)$name));
        $iniFile->addItem('玩家发言', array($max => $msg));
        $iniFile->addItem('玩家时间', array($max => time()));
        return true;
    }

    public static function listFromIni($file, $limit = 0, $prune = true)
    {
        $out = array();
        if ($file === '' || !DbIniStore::fileExists($file)) return $out;
        self::ensureIniClass();
        $iniFile = new iniFile($file);
        if ($prune) self::pruneHandle($iniFile);
        $sort = $iniFile->getCategory('玩家排序');
        if (!is_array($sort)) return $out;
        $seqs = array();
        foreach ($sort as $key => $seq) {
            if ($key === '初始' || $seq === '排序' || $seq === '' || $seq === null) continue;
            $seqs[] = (int)$seq;
        }
        if (count($seqs) === 0) return $out;
        rsort($seqs, SORT_NUMERIC);
        if ($limit > 0) $seqs = array_slice($seqs, 0, (int)$limit);
        foreach ($seqs as $seq) {
            $seqKey = (string)$seq;
            $out[] = array(
                'id' => (int)$iniFile->getItem('玩家id', $seqKey),
                'name' => (string)$iniFile->getItem('玩家名字', $seqKey),
                'vip' => (int)$iniFile->getItem('玩家vip', $seqKey),
                'msg' => (string)$iniFile->getItem('玩家发言', $seqKey),
                'time' => (int)$iniFile->getItem('玩家时间', $seqKey),
                'seq' => $seq,
            );
        }
        return $out;
    }

    public static function addPublic($fromId, $name, $vip, $msg)
    {
        $msg = self::sanitize($msg);
        if ($msg === '') return false;
        $ok = self::addToIni(self::publicFile(), $fromId, $name, $vip, $msg);
        if ($ok) self::broadcastPlayerChatFeed('public', 0, $fromId, $name, $vip, $msg);
        return $ok;
    }

    public static function addNation($bpid, $fromId, $name, $vip, $msg)
    {
        $bpid = (int)$bpid;
        $msg = self::sanitize($msg);
        if ($bpid < 1 || $msg === '') return false;
        $ok = self::addToIni(self::nationFile($bpid), $fromId, $name, $vip, $msg);
        if ($ok) self::broadcastPlayerChatFeed('nation', $bpid, $fromId, $name, $vip, $msg);
        return $ok;
    }

    public static function addPrivate($toPid, $fromPid, $name, $vip, $msg)
    {
        $toPid = (int)$toPid;
        $fromPid = (int)$fromPid;
        $msg = self::sanitize($msg);
        if ($toPid < 1 || $fromPid < 1 || $msg === '') return 'bad';
        if ($toPid === $fromPid) return 'self';
        if (self::isBlocked($toPid, $fromPid)) return 'blocked';
        // slt.ini 是主页未读收件箱：未查看之前不按30分钟清理；sltt.ini 是聊天历史，仍只保留30分钟。
        self::addToIni(self::sltFile($toPid), $fromPid, $name, $vip, $msg, false);
        self::addToIni(self::slttFile($toPid), $fromPid, $name, $vip, $msg, true);
        return 'ok';
    }

    public static function listPublic($limit = 0)
    {
        return self::listFromIni(self::publicFile(), $limit);
    }

    public static function listNation($bpid, $limit = 0)
    {
        $bpid = (int)$bpid;
        if ($bpid < 1) return array();
        return self::listFromIni(self::nationFile($bpid), $limit);
    }

    public static function listPrivate($pid, $limit = 0)
    {
        return self::listFromIni(self::slttFile((int)$pid), $limit);
    }

    public static function listPrivateUnread($pid, $limit = 0)
    {
        // 未读私聊在玩家看到主页提醒之前一直保留；聊天历史 sltt.ini 仍有30分钟限制。
        return self::listFromIni(self::sltFile((int)$pid), $limit, false);
    }

    public static function consumeUnread($pid, $seq)
    {
        $file = self::sltFile((int)$pid);
        if (!DbIniStore::fileExists($file)) return;
        self::ensureIniClass();
        $iniFile = new iniFile($file);
        $seq = (int)$seq;
        $sort = $iniFile->getCategory('玩家排序');
        if (is_array($sort)) {
            foreach ($sort as $key => $v) {
                if ((int)$v === $seq) {
                    $iniFile->delItem('玩家排序', $key);
                    break;
                }
            }
        }
        $sk = (string)$seq;
        $iniFile->delItem('玩家id', $sk);
        $iniFile->delItem('玩家vip', $sk);
        $iniFile->delItem('玩家名字', $sk);
        $iniFile->delItem('玩家发言', $sk);
        $iniFile->delItem('玩家时间', $sk);
    }

    public static function isBlocked($toPid, $fromPid)
    {
        $toPid = (int)$toPid;
        $fromPid = (int)$fromPid;
        if ($toPid < 1 || $fromPid < 1) return false;
        $file = self::fqxy() . '/ache/' . $toPid . '/hy.ini';
        self::ensureIniClass();
        $oldWjid = isset($GLOBALS['wjid']) ? $GLOBALS['wjid'] : null;
        // include 在类方法内执行时使用当前方法作用域；仅设置 $GLOBALS 不会定义局部 $wjid。
        // hy_ini.php 读取的是局部 $wjid，因此必须同时设置。
        $wjid = $toPid;
        $GLOBALS['wjid'] = $toPid;
        $cwd = getcwd();
        $play = hxxy_play();
        if ($cwd !== $play) {
            @chdir($play);
        }
        include_once $play . '/State/hy_ini.php';
        if ($cwd && $cwd !== $play) {
            @chdir($cwd);
        }
        if ($oldWjid !== null) $GLOBALS['wjid'] = $oldWjid;
        if (!DbIniStore::fileExists($file) || !class_exists('iniFile', false)) return false;
        $iniFile = new iniFile($file);
        $xl = $iniFile->getItem('序列', $fromPid);
        if ($xl === '' || $xl === null) return false;
        $fl = (int)$iniFile->getItem('好友分类', $xl);
        return $fl === 2;
    }

    public static function playerInfo($pid)
    {
        $pid = (int)$pid;
        $info = array('name' => '', 'vip' => 0, 'bpid' => 0);
        if ($pid < 1) return $info;
        $file = self::fqxy() . '/ache/' . $pid . '/zt.ini';
        self::ensureIniClass();
        $oldWjid = isset($GLOBALS['wjid']) ? $GLOBALS['wjid'] : null;
        // 关键修复：zt_ini.php 是在本方法内部 include 的，必须有局部 $wjid。
        // 仅设置 $GLOBALS['wjid'] 会导致 zt_ini.php 读到未定义变量并变成 0。
        $wjid = $pid;
        $GLOBALS['wjid'] = $pid;
        $cwd = getcwd();
        $play = hxxy_play();
        if ($cwd !== $play) {
            @chdir($play);
        }
        include_once $play . '/State/zt_ini.php';
        if ($cwd && $cwd !== $play) {
            @chdir($cwd);
        }
        if ($oldWjid !== null) $GLOBALS['wjid'] = $oldWjid;
        if (!class_exists('iniFile', false)) return $info;
        $ini = new iniFile($file);
        $info['name'] = (string)$ini->getItem('玩家信息', '玩家名字');
        $info['vip'] = (int)$ini->getItem('玩家信息', 'vip等级');
        $info['bpid'] = (int)$ini->getItem('玩家信息', '帮派id');
        return $info;
    }

    public static function findByName($name)
    {
        $name = trim((string)$name);
        if ($name === '') return 0;
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        $db = ItemDb::conn();
        if (!$db) return 0;
        $st = $db->prepare('SELECT wjid FROM all_zt WHERE username=? LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $name);
        if (!$st->execute()) {
            $st->close();
            return 0;
        }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        if (!$row || !isset($row['wjid'])) return 0;
        return (int)$row['wjid'];
    }

    public static function appendSys($html)
    {
        $html = str_replace(array("\r", "\n", "|"), array('', '', '｜'), (string)$html);
        if ($html === '') return;
        $file = self::sysHistoryFile();
        $line = time() . '|' . date('H:i') . '|' . $html . "\n";
        DbIniStore::filePutContents($file, $line, FILE_APPEND | LOCK_EX);
        self::pruneSysHistory();
    }

    public static function appendQueue($html)
    {
        $html = str_replace(array("\r", "\n"), array('', ''), (string)$html);
        if ($html === '') return;
        $file = self::queueFile();
        $line = time() . '|' . $html . "\n";
        DbIniStore::filePutContents($file, $line, FILE_APPEND | LOCK_EX);
        self::pruneQueue();
    }

    /** 批量写入系统历史：每条公告仍单独成行，但整批只执行一次文件写入和清理。 */
    public static function appendSysBatch($messages)
    {
        if (!is_array($messages) || !$messages) return;
        $now = time();
        $hm = date('H:i');
        $lines = array();
        foreach ($messages as $html) {
            $html = str_replace(array("\r", "\n", "|"), array('', '', '｜'), (string)$html);
            if ($html === '') continue;
            $lines[] = $now . '|' . $hm . '|' . $html;
        }
        if (!$lines) return;
        DbIniStore::filePutContents(self::sysHistoryFile(), implode("\n", $lines) . "\n", FILE_APPEND | LOCK_EX);
        self::pruneSysHistory();
    }

    /** 批量写入公告队列：保留逐条消息，不把多条公告合并成一条。 */
    public static function appendQueueBatch($messages)
    {
        if (!is_array($messages) || !$messages) return;
        $now = time();
        $lines = array();
        foreach ($messages as $html) {
            $html = str_replace(array("\r", "\n"), array('', ''), (string)$html);
            if ($html === '') continue;
            $lines[] = $now . '|' . $html;
        }
        if (!$lines) return;
        DbIniStore::filePutContents(self::queueFile(), implode("\n", $lines) . "\n", FILE_APPEND | LOCK_EX);
        self::pruneQueue();
    }

    public static function pruneSysHistory()
    {
        $file = self::sysHistoryFile();
        if (!DbIniStore::fileExists($file)) return;
        $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) return;
        $now = time();
        $cut = $now - self::RETAIN;
        $keep = array();
        foreach ($lines as $line) {
            $p = self::parseSysLine($line, $now);
            if ($p === null) continue;
            if ($p['time'] >= $cut && $p['time'] <= $now + 60) {
                $keep[] = $p['time'] . '|' . $p['hm'] . '|' . $p['html'];
            }
        }
        if (count($keep) > 80) {
            $keep = array_slice($keep, -80);
        }
        DbIniStore::filePutContents($file, count($keep) ? (implode("\n", $keep) . "\n") : '', LOCK_EX);
    }

    public static function listSys($limit = 0)
    {
        self::pruneSysHistory();
        $file = self::sysHistoryFile();
        $out = array();
        if (!DbIniStore::fileExists($file)) return $out;
        $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) return $out;
        $now = time();
        $cut = $now - self::RETAIN;
        $rows = array();
        foreach ($lines as $line) {
            $p = self::parseSysLine($line, $now);
            if ($p === null) continue;
            if ($p['time'] >= $cut && $p['time'] <= $now + 60) $rows[] = $p;
        }
        $rows = array_reverse($rows);
        if ($limit > 0) $rows = array_slice($rows, 0, (int)$limit);
        return $rows;
    }

    public static function takeQueue($max)
    {
        $max = (int)$max;
        if ($max < 1) $max = 1;
        $file = self::queueFile();
        $display = array();
        if (!DbIniStore::fileExists($file) || filesize($file) === 0) return $display;
        $fp = @fopen($file, 'c+');
        if ($fp && flock($fp, LOCK_EX)) {
            $queue_lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $now = time();
            $cut = $now - self::RETAIN;
            $fresh = array();
            foreach ($queue_lines as $line) {
                $html = $line;
                $ts = $now;
                $pos = strpos($line, '|');
                if ($pos !== false && ctype_digit(substr($line, 0, $pos))) {
                    $ts = (int)substr($line, 0, $pos);
                    $html = substr($line, $pos + 1);
                }
                if ($ts >= $cut && $ts <= $now + 60) $fresh[] = array($ts, $html);
            }
            $take = array_slice($fresh, 0, $max);
            $remain = array_slice($fresh, count($take));
            foreach ($take as $row) $display[] = $row[1];
            $remainLines = array();
            foreach ($remain as $row) $remainLines[] = $row[0] . '|' . $row[1];
            ftruncate($fp, 0);
            rewind($fp);
            if (count($remainLines) > 0) {
                fwrite($fp, implode("\n", $remainLines) . "\n");
            }
            fflush($fp);
            flock($fp, LOCK_UN);
        }
        if ($fp) fclose($fp);
        return $display;
    }

    public static function pruneQueue()
    {
        $file = self::queueFile();
        if (!DbIniStore::fileExists($file)) return;
        $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) return;
        $now = time();
        $cut = $now - self::RETAIN;
        $keep = array();
        foreach ($lines as $line) {
            $pos = strpos($line, '|');
            if ($pos !== false && ctype_digit(substr($line, 0, $pos))) {
                $ts = (int)substr($line, 0, $pos);
                if ($ts >= $cut && $ts <= $now + 60) $keep[] = $line;
            }
        }
        if (count($keep) > 50) $keep = array_slice($keep, -50);
        DbIniStore::filePutContents($file, count($keep) ? (implode("\n", $keep) . "\n") : '', LOCK_EX);
    }

    private static function parseSysLine($line, $now)
    {
        $parts = explode('|', $line, 3);
        if (count($parts) === 3 && ctype_digit($parts[0])) {
            return array('time' => (int)$parts[0], 'hm' => $parts[1], 'html' => $parts[2]);
        }
        if (count($parts) === 2) {
            $hm = $parts[0];
            $ts = 0;
            if (preg_match('/^(\d{1,2}):(\d{2})$/', $hm, $m)) {
                $ts = (int)@mktime((int)$m[1], (int)$m[2], 0);
                if ($ts > $now + 60) $ts -= 86400;
            }
            return array('time' => $ts, 'hm' => $hm, 'html' => $parts[1]);
        }
        return null;
    }
}

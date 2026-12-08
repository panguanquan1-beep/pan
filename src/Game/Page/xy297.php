<?php
if (!class_exists('PlayerSqlCompat', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerSqlCompat');
}
require_once dirname(__DIR__, 3) . '/src/Legacy/RegNickname.php';

error_reporting(E_ALL & ~E_NOTICE); 
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){

$wjsex = isset($_POST['sex']) ? (int)$_POST['sex'] : 1;
if ($wjsex !== 2) $wjsex = 1;
$showName = '';
if (isset($_POST['randname']) && $_POST['randname'] !== '') {
    $showName = reg_random_nickname();
}

if($_POST['submit']){
    $wjtake10 = trim($_POST['wjtoke']);
    $wjsex = (int)$_POST['sex']; 
    $wjtakes2 = iconv_strlen($wjtake10,"UTF-8");
    $wjtake = iconv("utf-8","gbk",$wjtake10);  

    if($wjtake10 != ""){
        if($wjtakes2 > 0 && $wjtakes2 <= 7){
            $wjtake = $wjtake10;
            if(preg_match("/[ ';~`@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$wjtake)){ 
                $tszf = 2;
            } else {
                $tszf = 1;
            }

            if($tszf == 1){
                include("./Sql/mysql.php");
                $q2 = "all_zt";
                PlayerSqlCompat::query("set names utf8");
                $sql1 = PlayerSqlCompat::query("select username from $q2 where username='$wjtake' and wjid<>$wjid",$conn);
                $info1 = @mysql_fetch_array($sql1);
                $pdbp2 = $info1['username'];
                
                if($pdbp2 == ""){
                    $strsql = "update $q2 set username='$wjtake', sex=$wjsex where wjid=$wjid";
                    $result = PlayerSqlCompat::query($strsql);
                    
                    include("./State/zt_ini.php");
                    $iniFile->updItem('玩家信息', ['玩家名字' => $wjtake, '性别' => $wjsex]);
                    
                    include("./State/user_ini.php");
                    $iniFile->updItem('开局', ['已取名' => '1', '下一步' => 2]);
                    if (class_exists('DbIniStore', false)) {
                        DbIniStore::flushAll();
                    }
                    if ($iniFile->getItem('开局', '完成') == '1') {
                        $cmdd = 2;
                        $npcc = 0;
                        $iniFile->updItem('验证信息', ['cmid值' => 2]);
                        include("./State/jsini.php");
                        include("Page/xy002.php");
                        return;
                    }
                    $cmdd = 295;
                    $iniFile->updItem('验证信息', ['cmid值' => $cmdd]);
                    $npcc = 0;
                    // 不要 exit。退出会跳过本页链接登记，点「天兵下凡」会退回这张表。
                    $GLOBALS['__kaiJuShown'] = true;
                    include("Page/xy295.php");
                    return;
                } else {
                    echo "<font color=red>这个名字太火爆了换一个吧！！</font><br>";		
                }
            } else {
                echo "<font color=red>你输入的名字包含敏感字符请重新输入</font><br>";
            }
        } else {
            echo "<font color=red>名字长度不能超过限制</font><br>";
        }
    } else {
        echo "<font color=red>名字不能为空</font><br>";
    }
}

if ($showName === '' && isset($wjtake10) && $wjtake10 !== '') {
    $showName = $wjtake10;
}
if ($showName === '') {
    $showName = reg_random_nickname();
}

include_once("./Front/helpers.php");
$__regCmd = cmd_link(297, 0);
echo "欢迎来到幻想西游，请先注册您的基本资料：<br><br>";
?>

<form action="xy.php?uid=<?php echo $wjid; ?>&&cmd=<?php echo $__regCmd; ?>&&sid=<?php echo $a1; ?>" method="POST">
    名字：<input type="text" name="wjtoke" value="<?php echo htmlspecialchars($showName, ENT_QUOTES, 'UTF-8'); ?>" style="width: 150px; border: 1px solid #999; height: 22px; line-height: 22px;">
    <input type="submit" name="randname" value="随机昵称">
    <br>
    性别：
    <label><input type="radio" name="sex" value="1"<?php if ($wjsex !== 2) echo ' checked'; ?>> 男</label>
    <label><input type="radio" name="sex" value="2"<?php if ($wjsex === 2) echo ' checked'; ?>> 女</label>
    <br>
    <input type="submit" name="submit" value="注册" style="margin-top: 5px;">
</form>

<?php
echo "<br>";
include("fhgame.php");
} else { }	
include("./State/jsini.php");
?>
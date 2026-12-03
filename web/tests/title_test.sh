#!/bin/bash
# 称号物品：可升级称号叠加、单次称号重复使用被拒且不扣物品（ptest01 10000006；结束后还原）
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r '
chdir("/var/www/html/fqxy"); include "./class/iniclass.php"; include_once "./core/helpers.php"; include_once "./wp/item_view.php"; require_once "../lib/TitleDb.php";
$wjid=10000006; $ok=true; function chk($c,$m){ global $ok; echo ($c?"ok  ":"FAIL")." $m\n"; if(!$c)$ok=false; }
function useItem($item){ global $wjid; foreach(ItemDb::bagList($wjid) as $r) if((int)$r["item_id"]===$item){ ob_start(); include "./wp/item_use.php"; $o=ob_get_clean(); return array($itemUseOk,$o);} return array(false,"none"); }
$keep=array(); foreach(array(9201,9203,9232) as $i) $keep[$i]=ItemDb::qty($wjid,$i); $t0=TitleDb::owned($wjid);
chk(empty($t0),"初始无称号");
ItemDb::give($wjid,9201,2,"test"); ItemDb::give($wjid,9203,1,"test"); ItemDb::give($wjid,9232,2,"test");
list($a,$o)=useItem(9201); chk($a && strpos($o,"☆1级☆至尊大富豪☆")!==false,"至尊大富豪 1级: ".strip_tags($o));
list($a,$o)=useItem(9201); chk($a && TitleDb::level($wjid,1)===2,"至尊大富豪 升到2级");
list($a,$o)=useItem(9203); chk($a && TitleDb::level($wjid,3)===1,"富豪 1级");
list($a,$o)=useItem(9232); chk($a,"惊蛰 首次");
list($a,$o)=useItem(9232); chk(!$a && strpos($o,"不能重复")!==false && ItemDb::qty($wjid,9232)==1,"惊蛰 二次被拒且未扣: ".strip_tags($o));
$e=TitleDb::effect($wjid); chk($e["hp"]===4000,"生命加成 2*1000+1000+1000=".$e["hp"]);
$l=TitleDb::line($wjid); echo "$l\n";
chk($l==="[<font color=\"red\">☆2级☆至尊大富豪☆</font>][<font color=\"#ff0669\">1级富豪</font>][惊蛰]","称号行HTML");
if(getenv("KEEP")!=="1"){ TitleDb::revoke($wjid); foreach($keep as $i=>$n){ $c=ItemDb::qty($wjid,$i); if($c>$n) ItemDb::consume($wjid,$i,$c-$n,"test_cleanup"); } iv_refresh_stats($wjid); chk(!TitleDb::owned($wjid) && ItemDb::qty($wjid,9232)==$keep[9232],"已还原"); }
echo $ok?"PASS\n":"FAILED\n";'

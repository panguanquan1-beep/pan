<?php
//判断银两是否满足
//调用yl.ini是否存在
require_once __DIR__ . '/../../lib/CurrencyDb.php';
$yl=CurrencyDb::balance($wjid, 'bag');
if($yl>=$kcyl01){
$pdmz=2;
} else{
$pdmz=1;	
}


?>

<?php
//判断银两是否满足
//调用yl.ini是否存在
$yl=\Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'bag');
if($yl>=$kcyl01){
$pdmz=2;
} else{
$pdmz=1;	
}


?>

<?php

$mysqla1 = 'REDACTED';
$mysqla2 = 'REDACTED';
$mysqla3 = 'REDACTED';







$mysqlroot = 0;
$mysqlroot=$mysqlroot+1;
if ($mysqlroot==1) {//符合条件爆出
//本地服务器连接
$conn=@mysql_connect($mysqla1,$mysqla2,$mysqla3)or die ("连接服务器失败");
mysql_select_db('REDACTED', $conn);



} else{
}


















?>
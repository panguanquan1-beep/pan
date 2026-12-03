<?php
include_once(__DIR__ . "/xy750_gongneng.php");

$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){
    include("./ini/xtsz_ini.php");
    if($npcc==1){
        $iniFile->updItem('显示设置', array('图片显示' => '1'));
    } elseif ($npcc==2) {
        $iniFile->updItem('显示设置', array('图片显示' => '2'));
    } elseif ($npcc==3) {
        $iniFile->updItem('显示设置', array('公共信息' => '1'));
    } elseif ($npcc==4) {
        $iniFile->updItem('显示设置', array('公共信息' => '2'));
    } elseif ($npcc==5) {
        $iniFile->updItem('显示设置', array('国家信息' => '1'));
    } elseif ($npcc==6) {
        $iniFile->updItem('显示设置', array('国家信息' => '2'));
    } elseif ($npcc==7) {
        $iniFile->updItem('显示设置', array('私聊信息' => '1'));
    } elseif ($npcc==8) {
        $iniFile->updItem('显示设置', array('私聊信息' => '2'));
    } elseif ($npcc==9) {
        $iniFile->updItem('显示设置', array('场景公告' => '1'));
    } elseif ($npcc==10) {
        $iniFile->updItem('显示设置', array('场景公告' => '2'));
    }
    gn_page_xianshi();
    include("./pz/pz01.php");
} else{
}
include("./ini/jsini.php");
?>

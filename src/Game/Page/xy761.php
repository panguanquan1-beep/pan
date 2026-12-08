<?php
// 获取玩家当前状态
include("./State/zt_ini.php");
$jcmz = $iniFile->getItem('玩家信息','玩家名字');
$jcdj = $iniFile->getItem('玩家信息','等级');
$jcvip = $iniFile->getItem('玩家信息','vip等级');
$jcmp = $iniFile->getItem('玩家信息','门派');
$jcpp = $iniFile->getItem('玩家信息','配偶名字');

// 如果数据为空，给默认值，防止页面显示不全
if($jcdj=="") $jcdj = 1;
if($jcvip=="") $jcvip = 0;
if($jcmp=="") $jcmp = 0;

$menpArr = array(1=>'将军府', 2=>'龙宫', 3=>'月宫', 4=>'方寸山', 5=>'普陀山');
$menpName = isset($menpArr[$jcmp]) ? $menpArr[$jcmp] : '无门派';
$title = $jcdj > 100 ? '上仙' : '凡人'; 

echo "<font color=black>欢迎来到幻想西游 3gyx.cn ！</font><br/>";
echo "<font color=#ff00ff>您当前是VIP".$jcvip."用户</font><br/>";
echo "<font color=#ff00ff>".$jcdj."级".$menpName.$title."</font><br/>";
if($jcpp != ""){
    echo "<font color=#ff00ff>(".$jcpp."的伴侣)</font><br/>";
}


echo "系统优化公告，每日数据重置不再需要重新登录了。只需要保持在线3分钟就会系统自动重置数据，重新登陆不会再重置每日数据。<br/>";
echo "【诛仙套装开放升级】<br/>天赋系统上线！<br/>";
echo "<font color=red>最新资讯</font><br/>";
echo "<font color=red>金银山新增【至尊金顶】！</font>单次〖金豆〗x10000，每日限100次。可获得〖帝王权杖〗、〖灵气固元心法〗、〖圣灵石〗、〖上古诛仙遗迹〗、【万能仙果礼盒】（使用后获得8888【万能仙果】）。>>>玄武大街>>>【活动】金银山<br/>";
echo "回馈有礼！只要每晚20:00-21:30之间在线游戏，即可免费领取一份专属西游礼包！<br/>";
echo "每天8:00-9:30在线，也可领取一份8点在线礼包！<br/>";
echo "上线●西游乾坤锁○更好保护玩家账号安全！(功能菜单激活)<br/>";
echo "更多详情，查看首页更新公告！<br/><br/>";

echo "↓ ↓ ↓ 点击下方进入游戏 ↓ ↓ ↓<br/>";

// 优先用已登记的进入编号；没有时再回退。新玩家（从 xy295 来）仍去村长家。
if (!isset($enter_cmd) || (int)$enter_cmd <= 0) {
    $enter_cmd = (isset($is_newbie) && $is_newbie) ? 2 : $cmid;
}
echo "<a href='xy.php?uid=$wjid&&cmd=$enter_cmd&&sid=$a1'><font color=blue>-> -> -> >>>>>进入游戏<<<<< <- <- <-</font></a><br/>";
echo "↑ ↑ ↑ 点击上方进入游戏 ↑ ↑ ↑<br/><br/>";

echo "<font color=#ff00ff>长期活动：</font><br/><br/>";
echo "【活动】金银山至尊金顶：单次可开〖帝王权杖〗、〖灵气固元心法〗、〖圣灵石〗、〖上古诛仙遗迹〗、【万能仙果礼盒】，每日限100次！ >>>玄武大街>>>【活动】金银山<br/>";
echo "【活动】金银山寻宝:可以获得【幸运宝石】、【至尊仙丹(暴击)】、【至尊仙丹(闪避)】、【50万夫妻声望卷轴】、【10法宝经验卷轴】等等稀有道具！ >>>玄武大街>>>【活动】金银山神<br/>";
echo "【活动】怪物猎人来袭！想要升级更快乐，那就完成怪物猎人的悬赏吧！>>>各城镇中心>>>怪物猎人<br/>";
echo "【活动】蟠桃园历险！蟠桃仙女处领取蟠桃园祝福，进去蟠桃园历险，可以获得海量蟠桃！>>>活动大厅>>>蟠桃仙子<br/><br/>";

echo "==========<br/>";
echo "<font color=red>点击上方进入游戏<br/>否则会一直弹出</font><br/>";
echo "==========<br/>";



// 返回按钮（只留一个返回，带上临时放行参数）
if (!isset($back_cmd) || (int)$back_cmd <= 0) {
    $back_cmd = isset($cmid) ? $cmid : 2;
}
echo "<a href='xy.php?uid=$wjid&&cmd=$back_cmd&&sid=$a1'><font color=blue>返回场景</font></a><br/>";
?>
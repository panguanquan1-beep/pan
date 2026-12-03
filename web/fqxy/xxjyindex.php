<?php
header("Content-type: text/html; charset=utf-8");
// 直接强制获取当前带端口的网址
$current_host = $_SERVER['HTTP_HOST']; 
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>幻想西游提示-验证失效</title>
    <link rel="stylesheet" href="css/touchScreen/mobile.css" />
    <link rel="stylesheet" href="css/touchScreen/ch5game.css" />
    <link rel="stylesheet" href="css/touchScreen/ccolorbutton.css" />
    <style type="text/css">
        a{color: #0077E0;} table{max-width: 600px;min-width: 280px;} td{height:30px;}
        .lbg{height:20px;border-bottom: 1px solid #DCDCDC;} .btable{border-top: 1px solid #9DB3C5;}
        .err{color: red;font-size: 13px;}
    </style>
</head>
<body>

<div class="g-hd f-cb">
    <img src="images/logo1.jpg" alt="">
</div>
<div class="g-mn">
    <div class="m-box">
        <div class="m-box-hd" style="margin-left: 3%;">
            <div class="tt">
                <font color=red>当前验证信息失效,请重新登录</font><br><br>
                <!-- 这里的链接绝对带端口，再也不会跑偏 -->
                <a href="login.php"><font color=blue>返回登录</font></a><br>
            </div>
        </div>
    </div>
</div>
<div class="g-ft f-cb">
    <div class="f-fr" style="margin-right:20px; margin-top:20px;">
        <a href="http://<?php echo $current_host; ?>/index.php" style="background:#e62727; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">返回官网</a>
    </div>
</div>
</body>
</html>
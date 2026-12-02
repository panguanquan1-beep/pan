<?php

if (!defined('HX_DENGLU_SHITU')) {
    require __DIR__ . '/boot.php';
    (new \Hxxy\Http\LoginController())->cl();
    return;
}

$shiZhuce = ($yemian ?? 'dl') === 'zc';
$cuowuHtml = htmlspecialchars((string) ($cuowu ?? ''), ENT_QUOTES, 'UTF-8');
$zhanghaoHtml = htmlspecialchars((string) ($zhanghao ?? ''), ENT_QUOTES, 'UTF-8');
$lingpaiHtml = htmlspecialchars((string) ($lingpai ?? ''), ENT_QUOTES, 'UTF-8');
$gonggao = $cuowuHtml !== '' ? $cuowuHtml : '公告:自动浏览器因缓存问题登陆异常，请用手机自带浏览器登陆';
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<title><?php echo $shiZhuce ? '注册' : '登录'; ?>-幻想西游</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent;}
body{background:#f5f5f5;font-family:-apple-system,Helvetica,Arial,sans-serif;font-size:15px;color:#333;}
.wrap{width:100%;max-width:600px;margin:0 auto;background:#fff;min-height:100vh;}
.tabs{display:flex;width:100%;height:55px;}
.tabs a{flex:1;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:18px;}
.tabs a.on{background:#fff;color:#222;}
.tabs a.off{background:#555;color:#fff;}
.panel{padding:15px 15px 30px;}
.announce{color:#333;font-size:15px;line-height:1.5;margin-bottom:15px;}
.announce.err{color:#c00;}
.card{border:1px solid #eee;border-radius:2px;background:#fafafa;margin-bottom:8px;}
.row{display:flex;align-items:center;padding:16px 12px;border-bottom:1px solid #eee;}
.row:last-child{border-bottom:0;}
.row label{width:5.5em;font-size:16px;}
.row input{flex:1;border:0;background:transparent;outline:none;font-size:16px;}
.redtip{color:#e60000;font-size:15px;line-height:1.5;margin:10px 0;}
.btn{display:block;width:100%;height:50px;border:0;border-radius:4px;color:#fff;font-size:20px;font-weight:bold;cursor:pointer;margin:15px 0;background:linear-gradient(to bottom,#ffb400,#ff8c00);letter-spacing:5px;}
.ban{background:#5cb85c;color:#fff;text-align:center;padding:12px;font-size:16px;border-radius:4px;margin:15px 0;letter-spacing:2px;}
</style>
</head>
<body>
<div class="wrap">
<div class="tabs">
<a class="<?php echo $shiZhuce ? 'off' : 'on'; ?>" href="login.php">登录</a>
<a class="<?php echo $shiZhuce ? 'on' : 'off'; ?>" href="login.php?yemian=zc">注册</a>
</div>
<div class="panel">
<div class="announce<?php echo $cuowuHtml !== '' ? ' err' : ''; ?>"><?php echo $gonggao; ?></div>
<?php if (!$shiZhuce) { ?>
<form method="post" action="dl.php" autocomplete="on">
<input type="hidden" name="dongzuo" value="dl" />
<input type="hidden" name="lingpai" value="<?php echo $lingpaiHtml; ?>" />
<div class="card">
<div class="row"><label>账号:</label><input type="text" name="zhanghao" placeholder="ID/用户名" value="<?php echo $zhanghaoHtml; ?>" /></div>
<div class="row"><label>密码:</label><input type="password" name="mima" placeholder="请输入密码(区分大小写)" /></div>
</div>
<div class="redtip">出现无效请求可刷新页面或用手机自带浏览器登陆后保存书签复制到自动浏览器</div>
<button class="btn" type="submit">登录</button>
</form>
<?php } else { ?>
<form method="post" action="dl.php" autocomplete="off">
<input type="hidden" name="dongzuo" value="zc" />
<input type="hidden" name="lingpai" value="<?php echo $lingpaiHtml; ?>" />
<div class="card">
<div class="row"><label>账号:</label><input type="text" name="zhanghao" placeholder="用户名，3-30个字符" value="<?php echo $zhanghaoHtml; ?>" /></div>
<div class="row"><label>密码:</label><input type="password" name="mima" placeholder="至少 8 个字符" /></div>
</div>
<div class="redtip">请求无效请刷新再试；请勿恶意或批量注册。</div>
<button class="btn" type="submit">注册</button>
<div class="ban">恶意或批量注册等一律封号</div>
</form>
<?php } ?>
</div>
</div>
</body>
</html>

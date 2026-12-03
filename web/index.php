<?php
header("Content-type: text/html; charset=utf-8");
/* ========== 站点信息（按需改这里） ========== */
$SITE_BRAND   = "幻想西游";
$SITE_URL_TIP = "记住网址，收藏本页以免迷路";
$GAME_NAME    = "幻想西游";
$LOGIN_PATH   = "fqxy/login.php";
$SLOGAN1      = "再走西游坎坷路";
$SLOGAN2      = "梦回昔日少年时";
$FORUM_TEXT   = "游戏论坛";
$FORUM_URL    = "";
$HELP_LINE    = "游戏中问题请联系管理员";
$CS_LINE      = "账号登陆问题请联系管理员";
$COPYRIGHT    = "Copyright © 幻想西游";
$SAFE_TIP     = "请妥善保管账号密码，勿将书签发给他人";
$NOTICE       = "公告：自动浏览器若因缓存登陆异常，请用手机自带浏览器登陆。";
$ZONE_NAME    = "内测区";
$ZONE_STATUS  = "流畅";
/* ========================================= */
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<title><?php echo htmlspecialchars($SITE_BRAND); ?></title>
<link rel="stylesheet" href="css/portal.css" />
</head>
<body>
<div class="wrap">
  <div class="topbar">
    <div class="brand"><?php echo htmlspecialchars($SITE_BRAND); ?></div>
    <div class="sub"><?php echo htmlspecialchars($SLOGAN1); ?> · <?php echo htmlspecialchars($SLOGAN2); ?></div>
  </div>
  <div class="hero" role="img" aria-label="游戏插画"></div>
  <div class="panel">
    <div class="notice"><?php echo htmlspecialchars($NOTICE); ?></div>
    <div class="tip center"><?php echo htmlspecialchars($SITE_URL_TIP); ?></div>
    <a class="btn" href="<?php echo htmlspecialchars($LOGIN_PATH); ?>">进入游戏</a>
    <div class="server">
      <div class="row">
        <span class="name"><?php echo htmlspecialchars($GAME_NAME); ?> · <?php echo htmlspecialchars($ZONE_NAME); ?></span>
        <span class="pill"><?php echo htmlspecialchars($ZONE_STATUS); ?></span>
      </div>
      <div class="meta">登录后即可选区进入</div>
    </div>
    <div class="rule"></div>
    <div class="slogan">
      <b><?php echo htmlspecialchars($SLOGAN1); ?></b>
      <b><?php echo htmlspecialchars($SLOGAN2); ?></b>
    </div>
    <div class="links">
      <a href="<?php echo htmlspecialchars($LOGIN_PATH); ?>">登录</a>
      <a href="<?php echo htmlspecialchars($LOGIN_PATH); ?>?tab=reg">注册</a>
<?php if ($FORUM_URL !== "") { ?>
      <a href="<?php echo htmlspecialchars($FORUM_URL); ?>"><?php echo htmlspecialchars($FORUM_TEXT); ?></a>
<?php } ?>
    </div>
    <div class="foot">
      <?php echo htmlspecialchars($HELP_LINE); ?><br/>
      <?php echo htmlspecialchars($CS_LINE); ?><br/>
      <?php echo htmlspecialchars($COPYRIGHT); ?><br/>
      <?php echo htmlspecialchars($SAFE_TIP); ?>
    </div>
  </div>
</div>
</body>
</html>

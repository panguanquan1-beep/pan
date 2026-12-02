<?php

declare(strict_types=1);

namespace Hxxy\View;

/**
 * 选区。一区进本站 enter.php，二区仍跳到环境变量里的地址。
 */
final class ZonePage
{
    public static function render(int $wjid, string $pass, string $name, string $zone2Url): void
    {
        header('Content-type: text/html; charset=utf-8');
        $query = 'wjid=' . rawurlencode((string) $wjid) . '&pass=' . rawurlencode($pass) . '&qy=1';
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $zone2 = htmlspecialchars($zone2Url . '?' . $query, ENT_QUOTES, 'UTF-8');
        $zone1 = 'enter.php?' . htmlspecialchars($query, ENT_QUOTES, 'UTF-8');
        echo '<!DOCTYPE html><html><head>';
        echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />';
        echo '<title>选区-幻想西游</title><style>';
        echo '*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent;}';
        echo 'body{background:#f5f5f5;font-family:-apple-system,Helvetica,Arial,sans-serif;font-size:15px;color:#333;}';
        echo '.wrap{width:100%;max-width:600px;margin:0 auto;background:#fff;min-height:100vh;}.panel{padding:18px 16px 30px;}';
        echo '.logo{display:block;width:100%;max-width:280px;height:auto;margin:8px auto 12px;}';
        echo '.brand{text-align:center;font-size:22px;font-weight:bold;letter-spacing:2px;}';
        echo '.slogan{text-align:center;color:#888;font-size:13px;margin:6px 0 16px;}';
        echo '.hello{text-align:center;font-size:16px;margin:8px 0 16px;}.hello b{color:#c00;}';
        echo '.announce{font-size:14px;line-height:1.6;background:#fff8e8;border:1px solid #ffe0a3;border-radius:4px;padding:10px 12px;margin-bottom:16px;}';
        echo '.sec{font-weight:bold;margin:6px 0 10px;}';
        echo '.card{border:1px solid #eee;border-radius:4px;background:#fafafa;padding:14px 12px;margin-bottom:16px;}';
        echo '.zone{display:flex;align-items:center;justify-content:space-between;gap:8px;}';
        echo '.zone a{color:#0066cc;text-decoration:none;}';
        echo '.pill{display:inline-block;background:#5cb85c;color:#fff;font-size:12px;padding:2px 8px;border-radius:10px;margin-left:6px;}';
        echo '.btn{display:block;width:100%;height:48px;line-height:48px;text-align:center;text-decoration:none;border-radius:4px;color:#fff;font-size:18px;font-weight:bold;margin-top:14px;background:linear-gradient(to bottom,#ffb400,#ff8c00);letter-spacing:3px;}';
        echo '.links{text-align:center;margin:18px 0 8px;}.links a{color:#0066cc;text-decoration:none;font-size:16px;}';
        echo '.foot{text-align:center;color:#888;font-size:13px;line-height:1.7;margin-top:20px;}';
        echo '</style></head><body><div class="wrap"><div class="panel">';
        echo '<img class="logo" src="pic/login/1.jpg" alt="幻想西游" />';
        echo '<div class="brand">幻想西游</div>';
        echo '<div class="slogan">再走西游坎坷路 · 梦回昔日少年时</div>';
        echo '<div class="hello">欢迎【<b>' . $safeName . '</b>】</div>';
        echo '<div class="announce">公告：自动浏览器若因缓存登陆异常，请用手机自带浏览器登陆。</div>';
        echo '<div class="sec">选择区服</div>';
        echo '<div class="card"><div class="zone"><div class="name">1. <a href="' . $zone1 . '">内测区</a><span class="pill">流畅</span></div></div>';
        echo '<a class="btn" href="' . $zone1 . '">进入游戏</a></div>';
        echo '<div class="card"><div class="zone"><div class="name">2. <a href="' . $zone2 . '">内测二区</a><span class="pill">流畅</span></div></div>';
        echo '<a class="btn" href="' . $zone2 . '">进入游戏</a></div>';
        echo '<div class="links"><a href="login.php">退出登录</a></div>';
        echo '<div class="foot">官方QQ:2542709005，Q群:1129764691<br/>服务时间(09:30-21:00)</div>';
        echo '</div></div></body></html>';
    }
}

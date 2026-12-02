<?php

declare(strict_types=1);

namespace Hxxy\View;

/**
 * 站点首页。文案与旧 index.php 相同，登录地址改到本站 login.php。
 */
final class PortalPage
{
    public static function render(): void
    {
        header('Content-type: text/html; charset=utf-8');
        $brand = '幻想西游';
        $slogan1 = '再走西游坎坷路';
        $slogan2 = '梦回昔日少年时';
        $notice = '公告：自动浏览器若因缓存登陆异常，请用手机自带浏览器登陆。';
        echo '<!DOCTYPE html><html><head>';
        echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />';
        echo '<title>' . $brand . '</title>';
        echo '<link rel="stylesheet" href="css/portal.css" />';
        echo '</head><body><div class="wrap">';
        echo '<div class="topbar"><div class="brand">' . $brand . '</div>';
        echo '<div class="sub">' . $slogan1 . ' · ' . $slogan2 . '</div></div>';
        echo '<div class="hero" role="img" aria-label="游戏插画"></div><div class="panel">';
        echo '<div class="notice">' . $notice . '</div>';
        echo '<div class="tip center">记住网址，收藏本页以免迷路</div>';
        echo '<a class="btn" href="login.php">进入游戏</a>';
        echo '<div class="server"><div class="row"><span class="name">' . $brand . ' · 内测区</span>';
        echo '<span class="pill">流畅</span></div><div class="meta">登录后即可选区进入</div></div>';
        echo '<div class="rule"></div><div class="slogan"><b>' . $slogan1 . '</b><b>' . $slogan2 . '</b></div>';
        echo '<div class="links"><a href="login.php">登录</a><a href="login.php?tab=reg">注册</a></div>';
        echo '<div class="foot">游戏中问题请联系管理员<br/>账号登陆问题请联系管理员<br/>';
        echo 'Copyright © 幻想西游<br/>请妥善保管账号密码，勿将书签发给他人</div>';
        echo '</div></div></body></html>';
    }
}

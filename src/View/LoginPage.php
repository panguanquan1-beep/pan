<?php

declare(strict_types=1);

namespace Hxxy\View;

/**
 * 登录 / 注册。蓝色说明在旧页面里是未定义变量，这里保持空白，不另写文案。
 * 记住密码只写在浏览器 localStorage，服务端不保存明文。
 */
final class LoginPage
{
    public static function render(string $tab, string $error, string $username, string $lingpai = ''): void
    {
        header('Content-type: text/html; charset=utf-8');
        $isReg = $tab === 'reg';
        $notice = $error !== '' ? $error : '公告:自动浏览器因缓存问题登陆异常，请用手机自带浏览器登陆';
        $title = ($isReg ? '注册' : '登录') . '-幻想西游';
        $user = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
        $noticeHtml = htmlspecialchars($notice, ENT_QUOTES, 'UTF-8');
        $errClass = $error !== '' ? ' err' : '';
        echo '<!DOCTYPE html><html><head>';
        echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />';
        echo '<title>' . $title . '</title>';
        echo '<style>';
        echo '*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent;}';
        echo 'body{background:#f5f5f5;font-family:-apple-system,Helvetica,Arial,sans-serif;font-size:15px;color:#333;}';
        echo '.wrap{width:100%;max-width:600px;margin:0 auto;background:#fff;min-height:100vh;}';
        echo '.tabs{display:flex;width:100%;height:55px;}';
        echo '.tabs a{flex:1;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:18px;}';
        echo '.tabs a.on{background:#fff;color:#222;}.tabs a.off{background:#555;color:#fff;}';
        echo '.panel{padding:15px 15px 30px;}';
        echo '.announce{color:#333;font-size:15px;line-height:1.5;margin-bottom:15px;}.announce.err{color:#c00;}';
        echo '.card{border:1px solid #eee;border-radius:2px;background:#fafafa;margin-bottom:8px;}';
        echo '.row{display:flex;align-items:center;padding:16px 12px;border-bottom:1px solid #eee;position:relative;}';
        echo '.row:last-child{border-bottom:0;}.row label{width:5.5em;font-size:16px;}';
        echo '.row input{flex:1;border:0;background:transparent;outline:none;font-size:16px;padding-right:35px;}';
        echo '.eye{position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:transparent;font-size:20px;cursor:pointer;}';
        echo '.remember{text-align:right;padding:5px 0 15px;font-size:15px;}';
        echo '.redtip{color:#e60000;font-size:15px;line-height:1.5;margin:10px 0;}';
        echo '.btn{display:block;width:100%;height:50px;border:0;border-radius:4px;color:#fff;font-size:20px;font-weight:bold;cursor:pointer;margin:15px 0;background:linear-gradient(to bottom,#ffb400,#ff8c00);letter-spacing:5px;}';
        echo '.bluetip{color:#0000ff;font-size:15px;line-height:1.5;margin:15px 0;}';
        echo '.ban{background:#5cb85c;color:#fff;text-align:center;padding:12px;font-size:16px;border-radius:4px;margin:15px 0;letter-spacing:2px;}';
        echo '.footlinks{text-align:center;margin-top:20px;font-size:18px;font-weight:bold;}';
        echo '.footlinks a{color:#0066cc;text-decoration:none;margin:0 10px;}';
        echo '</style></head><body><div class="wrap"><div class="tabs">';
        echo '<a class="' . ($isReg ? 'off' : 'on') . '" href="login.php">登录</a>';
        echo '<a class="' . ($isReg ? 'on' : 'off') . '" href="login.php?yemian=zc">注册</a>';
        echo '</div><div class="panel">';
        echo '<div class="announce' . $errClass . '">' . $noticeHtml . '</div>';
        $ling = htmlspecialchars($lingpai, ENT_QUOTES, 'UTF-8');
        if (!$isReg) {
            echo '<form method="post" action="login.php" id="fLogin" autocomplete="on">';
            echo '<input type="hidden" name="dongzuo" value="dl" /><input type="hidden" name="lingpai" value="' . $ling . '" />';
            echo '<div class="card"><div class="row"><label>账　号:</label>';
            echo '<input type="text" name="zhanghao" id="uLogin" placeholder="ID/用户名" value="' . $user . '" /></div>';
            echo '<div class="row"><label>密　码:</label>';
            echo '<input type="password" name="mima" id="pLogin" placeholder="请输入密码(区分大小写)" />';
            echo '<button type="button" class="eye" onclick="togglePw(\'pLogin\',this)" aria-label="显示密码">👁</button></div></div>';
            echo '<div class="remember"><label><input type="checkbox" id="remember" /> 记住密码</label></div>';
            echo '<div class="redtip">出现无效请求可刷新页面或用手机自带浏览器登陆后保存书签复制到自动浏览器</div>';
            echo '<button class="btn" type="submit" name="submit" value="1">登　录</button>';
            echo '<div class="bluetip"></div>';
            echo '<div class="footlinks"><a href="#">忘记密码？</a> | <a href="#">用户中心</a></div></form>';
        } else {
            echo '<form method="post" action="login.php?yemian=zc" id="fReg" autocomplete="off">';
            echo '<input type="hidden" name="dongzuo" value="zc" /><input type="hidden" name="lingpai" value="' . $ling . '" />';
            echo '<div class="card"><div class="row"><label>账　号:</label>';
            echo '<input type="text" name="zhanghao" id="uReg" placeholder="用户名，3-30个字符" value="' . $user . '" /></div>';
            echo '<div class="row"><label>密　码:</label>';
            echo '<input type="password" name="mima" id="pReg" placeholder="请输入密码(区分大小写)" />';
            echo '<button type="button" class="eye" onclick="togglePw(\'pReg\',this)" aria-label="显示密码">👁</button></div></div>';
            echo '<div class="redtip">请求无效请刷新再试；请勿恶意或批量注册。</div>';
            echo '<button class="btn" type="submit" name="submit" value="1">注　册</button>';
            echo '<div class="ban">恶 意 或 批 量 注 册 等 一 律 封 号</div>';
            echo '<div class="bluetip"></div></form>';
        }
        echo '</div></div><script>';
        echo 'function togglePw(id,btn){var el=document.getElementById(id);if(!el)return;if(el.type==="password"){el.type="text";btn.textContent="🙈";}else{el.type="password";btn.textContent="👁";}}';
        echo '(function(){var u=document.getElementById("uLogin");var p=document.getElementById("pLogin");var r=document.getElementById("remember");if(!u||!p||!r)return;try{if(localStorage.getItem("xy_remember")==="1"){r.checked=true;u.value=localStorage.getItem("xy_user")||u.value;p.value=localStorage.getItem("xy_pass")||"";}}catch(e){}';
        echo 'document.getElementById("fLogin").addEventListener("submit",function(){try{if(r.checked){localStorage.setItem("xy_remember","1");localStorage.setItem("xy_user",u.value);localStorage.setItem("xy_pass",p.value);}else{localStorage.removeItem("xy_remember");localStorage.removeItem("xy_user");localStorage.removeItem("xy_pass");}}catch(e){}});})();';
        echo '</script></body></html>';
    }
}

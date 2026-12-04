<?php
// 开启 Session 用于保持登录状态
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 引入咱们写的类 (注意这里的路径多了一个 ../)
if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}
require_once __DIR__ . '/../lib/ItemDb.php'; // 👈 新增引入物品类

$msg = '';
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// 1. 处理退出登录
if ($action === 'logout') {
    unset($_SESSION['gm_auth']);
    header('Location: pan.php');
    exit;
}

// 2. 处理密码登录
if ($action === 'login') {
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    if ($password === 'REDACTED') {
        $_SESSION['gm_auth'] = true; 
        header('Location: pan.php'); 
        exit;
    } else {
        $msg = "<font color='red'>密码错误！</font>";
    }
}

// 检查是否已登录
$is_logged_in = isset($_SESSION['gm_auth']) && $_SESSION['gm_auth'] === true;

// 3. 处理发放逻辑
if ($is_logged_in && $action === 'give') {
    $target_pid = isset($_POST['pid']) ? (int)$_POST['pid'] : 0;
    $give_type  = isset($_POST['give_type']) ? $_POST['give_type'] : 'coin'; // 判断发钱还是发物品
    $amount     = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
    
    if ($target_pid > 10000000 && $amount > 0) {
        if ($give_type === 'coin') {
            // 发西游币
            $new_balance = RuyiDb::addXiyouCoin($target_pid, $amount);
            $msg = "<font color='green'>发放成功！玩家 {$target_pid} 当前西游币余额为：{$new_balance}</font>";
        } elseif ($give_type === 'item') {
            // 发物品（金豆等）
            $item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
            if ($item_id > 0) {
                // 调用 ItemDb 发物品
                $res = \Hxxy\Player\BagService::kai()->legacyGive($target_pid, $item_id, $amount, 'gm_give', 'GM后台发放');
                if ($res !== false) {
                    $msg = "<font color='green'>发放成功！已给玩家 {$target_pid} 发放物品 ID:{$item_id} 数量:{$amount}</font>";
                } else {
                    $msg = "<font color='red'>发放失败：物品 ID 可能不存在或已禁用！</font>";
                }
            } else {
                $msg = "<font color='red'>请输入正确的物品 ID！</font>";
            }
        }
    } else {
        $msg = "<font color='red'>参数错误：玩家 ID 或数量不正确！</font>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>GM 内部系统</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f0f2f5; }
        .box { background: white; padding: 20px; border-radius: 8px; max-width: 400px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #0056b3; }
        .logout { display: block; text-align: center; margin-top: 15px; color: #dc3545; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="box">
        <?php if (!$is_logged_in): ?>
            <h2 style="text-align: center;">GM 验证</h2>
            <?php if ($msg) echo "<p style='text-align:center;'>{$msg}</p>"; ?>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <input type="password" name="password" placeholder="请输入 GM 密码" required>
                <button type="submit" style="background:#28a745;">登录</button>
            </form>
        <?php else: ?>
            <h2 style="text-align: center;">GM 发放系统</h2>
            <?php if ($msg) echo "<p style='text-align:center;'>{$msg}</p>"; ?>
            <form method="POST">
                <input type="hidden" name="action" value="give">
                
                <label>目标玩家 ID:</label>
                <input type="number" name="pid" placeholder="例如: 10000006" required>
                
                <label>发放类型:</label>
                <select name="give_type" id="give_type" onchange="toggleItemInput()">
                    <option value="coin">西游币 (货币)</option>
                    <option value="item">物品 (金豆、宝箱等)</option>
                </select>

                <div id="item_input_box" style="display:none;">
                    <label>物品 ID (去 item_def 表查):</label>
                    <input type="number" name="item_id" placeholder="例如: 金豆的 ID">
                </div>

                <label>发放数量:</label>
                <input type="number" name="amount" placeholder="例如: 100000" required>
                
                <button type="submit">立即发放</button>
            </form>
            <a href="pan.php?action=logout" class="logout">退出登录</a>
        <?php endif; ?>
    </div>

    <script>
        // 简单的 JS，用于切换“物品ID”输入框的显示隐藏
        function toggleItemInput() {
            var type = document.getElementById('give_type').value;
            var box = document.getElementById('item_input_box');
            if (type === 'item') {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }
    </script>
</body>
</html>
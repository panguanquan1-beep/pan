<div class="card">
<h2 style="margin:0 0 8px;font-size:18px">系统公告</h2>
<p class="muted">发出后出现在游戏的系统频道，前面会带 [系统]。最多 80 个字。</p>
<?php
if ($gmPost && isset($_POST['act']) && $_POST['act'] === 'notice') {
    if (empty($_POST['yes'])) {
        echo '<p class="bad">请先勾上「确定发出」。</p>';
    } else {
        $wen = GmOffice::notice(isset($_POST['text']) ? $_POST['text'] : '');
        if (strpos($wen, '已发出') === 0) {
            gm_token_spend();
            echo '<p class="ok">' . gm_h($wen) . '</p>';
        } else {
            echo '<p class="bad">' . gm_h($wen) . '</p>';
        }
    }
}
?>
<form method="post" action="<?php echo gm_h(gm_url('notice', '')); ?>">
<input type="hidden" name="desk_token" value="<?php echo gm_h(gm_token()); ?>">
<label>公告内容</label>
<textarea name="text" maxlength="80" placeholder="例如：今晚 9 点维护，请提前下线。"></textarea>
<label><input type="checkbox" name="yes" value="1"> 确定发出</label>
<button type="submit" name="act" value="notice">发出公告</button>
</form>
</div>

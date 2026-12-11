<div class="card">
<p>日常就用这三件事。玩家、物品和任务都按名字找，不用记编号。</p>
<p><a href="<?php echo gm_h(gm_url('player', '')); ?>">查玩家，发物品、银两、经验、西游币，或把卡住的人送回长安</a></p>
<p><a href="<?php echo gm_h(gm_url('desk', '')); ?>">新增任务物品，并挂到怪物掉落上</a></p>
<p><a href="<?php echo gm_h(gm_url('notice', '')); ?>">发一条系统公告</a></p>
</div>
<div class="card">
<h2 style="margin:0;font-size:18px">最近做过的事</h2>
<?php
if (!$gmDb) {
    echo '<p class="muted">数据库没连上。</p>';
} else {
    $ji = GmOffice::recent($gmDb, 8);
    if (!$ji) {
        echo '<p class="muted">还没有记录。</p>';
    }
    foreach ($ji as $row) {
        echo '<p>' . gm_h($row['title']) . '<br><span class="muted">' . gm_h($row['created_at']) . '</span></p>';
    }
}
?>
</div>

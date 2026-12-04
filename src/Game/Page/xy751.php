<?php
// 好友首页（参考 063/264）：伴侣/师傅/徒弟 + [其余好友列表]。npc 可传玩家 id 查看别人（未用）
include_once("./Item/item_view.php");
include_once("./Item/player_view.php");
$p = pv_info($wjid);
$rel = function ($label, $name, $id, $none) {
    echo $label . "：" . ($name !== '' && (int)$id > 0 ? iv_link(iv_h($name) . "（" . (int)$id . "）", 742, (int)$id) : $none) . "<br/>";
};
$rel('伴侣', isset($p['配偶名字']) ? $p['配偶名字'] : '', isset($p['配偶id']) ? $p['配偶id'] : 0, '你还没有伴侣！');
$rel('师傅', isset($p['师傅名字']) ? $p['师傅名字'] : '', isset($p['师傅id']) ? $p['师傅id'] : 0, '你还没有师傅！');
$rel('徒弟', isset($p['徒弟名字']) ? $p['徒弟名字'] : '', isset($p['徒弟id']) ? $p['徒弟id'] : 0, '你还没有徒弟！');
echo "---------------<br/>" . iv_link('其余好友列表', 114, 0) . "<br/>=================<br/>";
echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>" . iv_link('返回场景', 2, 0) . "<br/>";

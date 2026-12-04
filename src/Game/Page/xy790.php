<?php
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");

$out = "";
$out .= "[我的装备]<br/>";
$out .= "[我的物品]<br/>";
$gem_item_id = (int)$npcc; // 接收传过来的宝石定义ID（如9532）
$def = ItemDB::def($gem_item_id); // 获取宝石的基础信息
$attrs = ItemDB::attrs($gem_item_id); // 获取宝石的真实属性

if (!$def) {
    $out .= "宝石图鉴不存在！<br/>";
} else {
    $out .= "<b>" . iv_h($def['name']) . "</b><br/>";
    $out .= "道具类别: " . iv_h($def['type_text']) . "<br/>";
    $out .= iv_bind_prefix($def) . iv_h($def['description']) . "<br/>";
    
    // 智能解析属性（只显示库里有的，没有的不显示）
    if (!empty($attrs)) {
        foreach ($attrs as $key => $val) {
            $attr_name = '';
            if ($key == 'atk') $attr_name = '攻击';
            elseif ($key == 'def') $attr_name = '防御';
            elseif ($key == 'matk') $attr_name = '魔攻';
            elseif ($key == 'hp') $attr_name = '生命';
            elseif ($key == 'mp') $attr_name = '法力';
            else $attr_name = strtoupper($key); // 未来扩展的元素属性会自动翻译

            $min = (int)$val[0];
            $max = (int)$val[1];
            
            if ($min == $max) {
                $out .= $attr_name . ": " . $min . "<br/>";
            } else {
                $out .= $attr_name . ": " . $min . "-" . $max . "<br/>";
            }
        }
    }
    
    if (isset($def['weight'])) {
        $out .= "重量: " . (int)$def['weight'] . "<br/>";
    }
    $out .= "----------<br/>";
}

// 返回按钮（709是返回我的装备列表，2是返回游戏）
$out .= iv_link('返回上级', 709, 0) . "<br/>";
$out .= iv_link('返回游戏', 2, 0, '', '0') . "<br/>";

echo $out;
?>
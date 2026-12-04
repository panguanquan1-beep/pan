<?php
/**
 * 官方 1-14 号技能配置（活站现状）
 *
 * 基础倍率、等级成长、类型都从这里读。
 * 不要把参考服「天师正道」的 6 / 6.8 / 0.45 / 1.8 / 8.6 / 9% 写进这里或写成全局。
 * 活站 11 号天师正道只是普通法术，base_mul=1.5，没有生命百分比。
 *
 * 师门技能 101-106 仍由 lib/MenpaiSkillSystem.php 提供。
 */
return array(
    'level_mul' => array(
        1 => 1.0,
        2 => 1.1,
        3 => 1.2,
        4 => 1.4,
        5 => 1.5,
        6 => 1.6,
        7 => 1.7,
        8 => 1.8,
        9 => 1.9,
        10 => 2.0,
        11 => 2.1,
    ),
    'skills' => array(
        1 => array('name' => '普攻', 'type' => 'phys', 'base_mul' => 1.0, 'basic_attack' => 1, 'mp' => 0),
        2 => array('name' => '挥砍', 'type' => 'phys', 'base_mul' => 1.3, 'basic_attack' => 0, 'mp' => 2),
        // sh02 把 3 号当物理伤害技能（1.3）；Item/jnxx.php 则把 3 号写成捕捉。捕捉实际走 xy249，不走伤害公式。此处与 sh02 现行行为一致。
        3 => array('name' => '排山倒海', 'type' => 'phys', 'base_mul' => 1.3, 'basic_attack' => 0, 'mp' => 5),
        4 => array('name' => '排山', 'type' => 'phys', 'base_mul' => 1.3, 'basic_attack' => 0, 'mp' => 5),
        5 => array('name' => '举火', 'type' => 'phys', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        6 => array('name' => '霸王枪', 'type' => 'phys', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        7 => array('name' => '风波未宁', 'type' => 'phys', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        8 => array('name' => '十二叉', 'type' => 'phys', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        9 => array('name' => '佛光普度', 'type' => 'magic', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        10 => array('name' => '如来神掌', 'type' => 'magic', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        11 => array('name' => '天师正道', 'type' => 'magic', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        12 => array('name' => '五雷咒', 'type' => 'magic', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        13 => array('name' => '迷魂心法', 'type' => 'magic', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
        14 => array('name' => '回梦心法', 'type' => 'magic', 'base_mul' => 1.5, 'basic_attack' => 0, 'mp' => 5),
    ),
);

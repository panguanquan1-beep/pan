<?php
/**
 * 战斗属性配置表
 *
 * 以后加新属性：在这里登记一行即可，再在装备/加成里写入对应字段。
 * DamageCalculator 会按「有则用、无则默认」读取，不影响老号。
 *
 * 字段说明：
 *   key     - 在 $wjxx1 / $guaiwu 等数组里的键名
 *   default - 没有该字段时的默认值
 *   desc    - 说明
 */
return array(
    // ----- 基础（已有）-----
    'max攻击'   => array('default' => 0, 'desc' => '物理攻击上限'),
    '攻击'     => array('default' => 0, 'desc' => '物理攻击下限'),
    'max魔攻'  => array('default' => 0, 'desc' => '魔攻上限'),
    '魔攻'     => array('default' => 0, 'desc' => '魔攻下限'),
    'max防御'  => array('default' => 0, 'desc' => '防御上限'),
    '防御'     => array('default' => 0, 'desc' => '防御下限'),
    '魔防'     => array('default' => 0, 'desc' => '游戏没有魔法防御，战斗核心不读取'),
    '冰攻'     => array('default' => 0, 'desc' => '冰攻'),
    '火攻'     => array('default' => 0, 'desc' => '火攻'),
    '雷攻'     => array('default' => 0, 'desc' => '雷攻'),
    '冰防'     => array('default' => 0, 'desc' => '冰防'),
    '火防'     => array('default' => 0, 'desc' => '火防'),
    '雷防'     => array('default' => 0, 'desc' => '雷防'),

    // ----- 扩展（方便以后加）-----
    '暴击'     => array('default' => 0,  'desc' => '暴击率%，0=沿用旧版约10%随机'),
    '暴击伤害' => array('default' => 0,  'desc' => '已不再用于战斗倍率；新公式暴击固定 2.0，初始为 0'),
    '抗暴'     => array('default' => 0,  'desc' => '降低对方暴击率%'),
    '吸血'     => array('default' => 0,  'desc' => '造成伤害转化为自身生命的%'),
    '闪避'     => array('default' => 0,  'desc' => '闪避率%'),
    '命中'     => array('default' => 0,  'desc' => '命中率%（对抗闪避）'),
    '反伤'     => array('default' => 0,  'desc' => '已废弃：不允许反伤，计算核心不会使用'),
    '破甲'     => array('default' => 0,  'desc' => '无视对方防御%'),
    '独立攻击' => array('default' => 0,  'desc' => '无视普通防御的穿透伤害'),
    '独立防御' => array('default' => 0,  'desc' => '抵消独立攻击'),
    'ind_atk'  => array('default' => 0,  'desc' => '独立攻击别名'),
    'ind_def'  => array('default' => 0,  'desc' => '独立防御别名'),
);

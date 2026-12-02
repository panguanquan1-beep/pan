<?php
/**
 * 原包家具 1-41 打造/升级/属性清单。数据从 original xy157/xy159/xy164/jjsx/jjxx 解析。
 * 金豆在实现层统一按物品 9322 扣除（原包为 wpid=127）。
 * PHP 5.6 兼容：无 ??、无短数组、无类型声明。
 */
class HouseFurnitureCatalog
{
    public static function goldBeanItemId()
    {
        return 9322;
    }

    public static function items()
    {
        static $items = null;
        if ($items !== null) return $items;
        $items = array(
            1 => array(
                'orig_id' => 1,
                'code' => 'jj01',
                'name' => '〖琉璃灯排〗',
                'category' => 'decoration',
                'house_type' => 'residence',
                'room_code' => 'master',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖琉璃灯排〗（1级）',
                'shop_cost_text' => '（1金豆,红黄蓝宝石二×5）',
                'shop_preview' => '增加冰火雷攻各2点',
                'attr_fmt' => '增加冰攻+".$jjbg."火攻+".$jjhg."雷攻+".$jjlg."',
                'attr_static' => '',
                'craft_jjmz' => '〖琉璃灯排〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红宝石二',
                        'legacy_id' => 31,
                        'qty' => 5,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝宝石二',
                        'legacy_id' => 33,
                        'qty' => 5,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄宝石二',
                        'legacy_id' => 35,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石二',
                            'legacy_id' => 31,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石二',
                            'legacy_id' => 33,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石二',
                            'legacy_id' => 35,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石二',
                            'legacy_id' => 31,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石二',
                            'legacy_id' => 33,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石二',
                            'legacy_id' => 35,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk_ice' => 2,
                        'atk_fire' => 2,
                        'atk_thunder' => 2
                    ),
                    2 => array(
                        'atk_ice' => 3,
                        'atk_fire' => 3,
                        'atk_thunder' => 3
                    ),
                    3 => array(
                        'atk_ice' => 4,
                        'atk_fire' => 4,
                        'atk_thunder' => 4
                    )
                )
            ),
            2 => array(
                'orig_id' => 2,
                'code' => 'jj02',
                'name' => '〖水晶珠帘〗',
                'category' => 'curtain',
                'house_type' => 'residence',
                'room_code' => 'master',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖水晶珠帘〗（1级）',
                'shop_cost_text' => '（1金豆,红黄蓝水晶二×5）',
                'shop_preview' => '增加冰火雷防各2点',
                'attr_fmt' => '增加冰防+".$jjbf."火防+".$jjhf."雷防+".$jjlf."',
                'attr_static' => '',
                'craft_jjmz' => '〖水晶珠帘〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红水晶二',
                        'legacy_id' => 32,
                        'qty' => 5,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝水晶二',
                        'legacy_id' => 34,
                        'qty' => 5,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄水晶二',
                        'legacy_id' => 36,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶二',
                            'legacy_id' => 32,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶二',
                            'legacy_id' => 34,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶二',
                            'legacy_id' => 36,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶二',
                            'legacy_id' => 32,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶二',
                            'legacy_id' => 34,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶二',
                            'legacy_id' => 36,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def_ice' => 2,
                        'def_fire' => 2,
                        'def_thunder' => 2
                    ),
                    2 => array(
                        'def_ice' => 3,
                        'def_fire' => 3,
                        'def_thunder' => 3
                    ),
                    3 => array(
                        'def_ice' => 4,
                        'def_fire' => 4,
                        'def_thunder' => 4
                    )
                )
            ),
            3 => array(
                'orig_id' => 3,
                'code' => 'jj03',
                'name' => '〖豹纹宝石屏风〗',
                'category' => 'screen',
                'house_type' => 'residence',
                'room_code' => 'hall',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖豹纹宝石屏风〗（1级）',
                'shop_cost_text' => '（1金豆,玄武石二×5）',
                'shop_preview' => '攻击增加65点',
                'attr_fmt' => '攻击增加".$jjgj."点',
                'attr_static' => '',
                'craft_jjmz' => '〖豹纹宝石屏风〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石二',
                        'legacy_id' => 39,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石二',
                            'legacy_id' => 39,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石二',
                            'legacy_id' => 39,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 230
                    ),
                    2 => array(
                        'atk' => 1840
                    ),
                    3 => array(
                        'atk' => 4140
                    )
                )
            ),
            4 => array(
                'orig_id' => 4,
                'code' => 'jj04',
                'name' => '〖八卦宝石镜〗',
                'category' => 'decoration',
                'house_type' => 'residence',
                'room_code' => 'hall',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖八卦宝石镜〗（1级）',
                'shop_cost_text' => '（1金豆,佛印石二×5）',
                'shop_preview' => '魔攻增加35点',
                'attr_fmt' => '魔攻增加".$jjmg."点',
                'attr_static' => '',
                'craft_jjmz' => '〖八卦宝石镜〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石二',
                        'legacy_id' => 38,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石二',
                            'legacy_id' => 38,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石二',
                            'legacy_id' => 38,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'matk' => 233
                    ),
                    2 => array(
                        'matk' => 1864
                    ),
                    3 => array(
                        'matk' => 4194
                    )
                )
            ),
            5 => array(
                'orig_id' => 5,
                'code' => 'jj05',
                'name' => '〖松竹迎客图〗',
                'category' => 'wall',
                'house_type' => 'residence',
                'room_code' => 'hall',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖松竹迎客图〗（1级）',
                'shop_cost_text' => '（1金豆,金刚石二×5）',
                'shop_preview' => '防御增加100点',
                'attr_fmt' => '防御增加".$jjfy."点',
                'attr_static' => '',
                'craft_jjmz' => '〖松竹迎客图〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '金刚石二',
                        'legacy_id' => 37,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石二',
                            'legacy_id' => 37,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石二',
                            'legacy_id' => 37,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def' => 500
                    ),
                    2 => array(
                        'def' => 4000
                    ),
                    3 => array(
                        'def' => 9000
                    )
                )
            ),
            6 => array(
                'orig_id' => 6,
                'code' => 'jj06',
                'name' => '〖豹头兵器架〗',
                'category' => 'weapon_rack',
                'house_type' => 'residence',
                'room_code' => 'training',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖豹头兵器架〗（1级）',
                'shop_cost_text' => '（1金豆,玄武石二×5）',
                'shop_preview' => '增加攻击65点',
                'attr_fmt' => '攻击增加".$jjgj."点',
                'attr_static' => '',
                'craft_jjmz' => '〖豹头兵器架〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石二',
                        'legacy_id' => 39,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石二',
                            'legacy_id' => 39,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石二',
                            'legacy_id' => 39,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 230
                    ),
                    2 => array(
                        'atk' => 1840
                    ),
                    3 => array(
                        'atk' => 4140
                    )
                )
            ),
            7 => array(
                'orig_id' => 7,
                'code' => 'jj07',
                'name' => '〖铜角八卦台〗',
                'category' => 'decoration',
                'house_type' => 'residence',
                'room_code' => 'training',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖铜角八卦台〗（1级）',
                'shop_cost_text' => '（1金豆,佛印石二×5）',
                'shop_preview' => '增加魔攻35点',
                'attr_fmt' => '魔攻增加".$jjmg."点',
                'attr_static' => '',
                'craft_jjmz' => '〖铜角八卦台〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石二',
                        'legacy_id' => 38,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石二',
                            'legacy_id' => 38,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石二',
                            'legacy_id' => 38,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'matk' => 233
                    ),
                    2 => array(
                        'matk' => 1864
                    ),
                    3 => array(
                        'matk' => 4194
                    )
                )
            ),
            8 => array(
                'orig_id' => 8,
                'code' => 'jj08',
                'name' => '〖七星灯排〗',
                'category' => 'decoration',
                'house_type' => 'mansion',
                'room_code' => 'master',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖七星灯排〗（1级）',
                'shop_cost_text' => '（4金豆,红黄蓝宝石三×20）',
                'shop_preview' => '增加冰火雷攻各3点',
                'attr_fmt' => '增加冰攻+".$jjbg."火攻+".$jjhg."雷攻+".$jjlg."',
                'attr_static' => '',
                'craft_jjmz' => '〖七星灯排〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红宝石三',
                        'legacy_id' => 40,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝宝石三',
                        'legacy_id' => 42,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄宝石三',
                        'legacy_id' => 44,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 8,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 70,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk_ice' => 3,
                        'atk_fire' => 3,
                        'atk_thunder' => 3
                    ),
                    2 => array(
                        'atk_ice' => 4,
                        'atk_fire' => 4,
                        'atk_thunder' => 4
                    ),
                    3 => array(
                        'atk_ice' => 5,
                        'atk_fire' => 5,
                        'atk_thunder' => 5
                    ),
                    4 => array(
                        'atk_ice' => 6,
                        'atk_fire' => 6,
                        'atk_thunder' => 6
                    ),
                    5 => array(
                        'atk_ice' => 7,
                        'atk_fire' => 7,
                        'atk_thunder' => 7
                    )
                )
            ),
            9 => array(
                'orig_id' => 9,
                'code' => 'jj09',
                'name' => '〖玛瑙珠帘〗',
                'category' => 'curtain',
                'house_type' => 'mansion',
                'room_code' => 'master',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖玛瑙珠帘〗（1级）',
                'shop_cost_text' => '（4金豆,红黄蓝水晶三×20）',
                'shop_preview' => '增加冰火雷防各3点',
                'attr_fmt' => '增加冰防+".$jjbf."火防+".$jjhf."雷防+".$jjlf."',
                'attr_static' => '',
                'craft_jjmz' => '〖玛瑙珠帘〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红水晶三',
                        'legacy_id' => 41,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝水晶三',
                        'legacy_id' => 43,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄水晶三',
                        'legacy_id' => 45,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 8,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 70,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def_ice' => 3,
                        'def_fire' => 3,
                        'def_thunder' => 3
                    ),
                    2 => array(
                        'def_ice' => 4,
                        'def_fire' => 4,
                        'def_thunder' => 4
                    ),
                    3 => array(
                        'def_ice' => 5,
                        'def_fire' => 5,
                        'def_thunder' => 5
                    ),
                    4 => array(
                        'def_ice' => 6,
                        'def_fire' => 6,
                        'def_thunder' => 6
                    ),
                    5 => array(
                        'def_ice' => 7,
                        'def_fire' => 7,
                        'def_thunder' => 7
                    )
                )
            ),
            10 => array(
                'orig_id' => 10,
                'code' => 'jj10',
                'name' => '〖虎纹宝石屏风〗',
                'category' => 'screen',
                'house_type' => 'mansion',
                'room_code' => 'hall',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖虎纹宝石屏风〗（1级）',
                'shop_cost_text' => '（4金豆,玄武石三×20）',
                'shop_preview' => '攻击增加105点',
                'attr_fmt' => '攻击增加".$jjgj."点',
                'attr_static' => '',
                'craft_jjmz' => '〖虎纹宝石屏风〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石三',
                        'legacy_id' => 48,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 689
                    ),
                    2 => array(
                        'atk' => 5512
                    ),
                    3 => array(
                        'atk' => 12402
                    ),
                    4 => array(
                        'atk' => 22048
                    ),
                    5 => array(
                        'atk' => 34450
                    )
                )
            ),
            11 => array(
                'orig_id' => 11,
                'code' => 'jj11',
                'name' => '〖太极宝石镜〗',
                'category' => 'decoration',
                'house_type' => 'mansion',
                'room_code' => 'hall',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖太极宝石镜〗（1级）',
                'shop_cost_text' => '（4金豆,佛印石三×20）',
                'shop_preview' => '魔攻增加55点',
                'attr_fmt' => '魔攻增加".$jjmg."点',
                'attr_static' => '',
                'craft_jjmz' => '〖太极宝石镜〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石三',
                        'legacy_id' => 47,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'matk' => 700
                    ),
                    2 => array(
                        'matk' => 5600
                    ),
                    3 => array(
                        'matk' => 12600
                    ),
                    4 => array(
                        'matk' => 22400
                    ),
                    5 => array(
                        'matk' => 35000
                    )
                )
            ),
            12 => array(
                'orig_id' => 12,
                'code' => 'jj12',
                'name' => '〖福禄迎客图〗',
                'category' => 'wall',
                'house_type' => 'mansion',
                'room_code' => 'hall',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖福禄迎客图〗（1级）',
                'shop_cost_text' => '（4金豆,金刚石三×20）',
                'shop_preview' => '防御增加155点',
                'attr_fmt' => '防御增加".$jjfy."点',
                'attr_static' => '',
                'craft_jjmz' => '〖福禄迎客图〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '金刚石三',
                        'legacy_id' => 46,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石三',
                            'legacy_id' => 46,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石三',
                            'legacy_id' => 46,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石三',
                            'legacy_id' => 46,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石三',
                            'legacy_id' => 46,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def' => 462
                    ),
                    2 => array(
                        'def' => 3696
                    ),
                    3 => array(
                        'def' => 8316
                    ),
                    4 => array(
                        'def' => 14784
                    ),
                    5 => array(
                        'def' => 23100
                    )
                )
            ),
            13 => array(
                'orig_id' => 13,
                'code' => 'jj13',
                'name' => '〖虎头兵器架〗',
                'category' => 'weapon_rack',
                'house_type' => 'mansion',
                'room_code' => 'training',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖虎头兵器架〗（1级）',
                'shop_cost_text' => '（4金豆,玄武石三×20）',
                'shop_preview' => '增加攻击105点',
                'attr_fmt' => '攻击增加".$jjgj."点',
                'attr_static' => '',
                'craft_jjmz' => '〖虎头兵器架〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石三',
                        'legacy_id' => 48,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石三',
                            'legacy_id' => 48,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 689
                    ),
                    2 => array(
                        'atk' => 5512
                    ),
                    3 => array(
                        'atk' => 12402
                    ),
                    4 => array(
                        'atk' => 22048
                    ),
                    5 => array(
                        'atk' => 34450
                    )
                )
            ),
            14 => array(
                'orig_id' => 14,
                'code' => 'jj14',
                'name' => '〖银角太极台〗',
                'category' => 'decoration',
                'house_type' => 'mansion',
                'room_code' => 'training',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖银角太极台〗（1级）',
                'shop_cost_text' => '（2金豆,佛印石三×10）',
                'shop_preview' => '增加魔攻55点',
                'attr_fmt' => '魔攻增加".$jjmg."点',
                'attr_static' => '',
                'craft_jjmz' => '〖银角太极台〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石三',
                        'legacy_id' => 47,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石三',
                            'legacy_id' => 47,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'matk' => 700
                    ),
                    2 => array(
                        'matk' => 5600
                    ),
                    3 => array(
                        'matk' => 12600
                    ),
                    4 => array(
                        'matk' => 22400
                    ),
                    5 => array(
                        'matk' => 35000
                    )
                )
            ),
            15 => array(
                'orig_id' => 15,
                'code' => 'jj15',
                'name' => '〖乾坤灯排〗',
                'category' => 'decoration',
                'house_type' => 'official',
                'room_code' => 'master',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖乾坤灯排〗（1级）',
                'shop_cost_text' => '（8金豆,红黄蓝宝石四×40）',
                'shop_preview' => '增加冰火雷攻各4点',
                'attr_fmt' => '增加冰攻+".$jjbg."火攻+".$jjhg."雷攻+".$jjlg."',
                'attr_static' => '',
                'craft_jjmz' => '〖乾坤灯排〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红宝石四',
                        'legacy_id' => 49,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝宝石四',
                        'legacy_id' => 51,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄宝石四',
                        'legacy_id' => 53,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk_ice' => 4,
                        'atk_fire' => 4,
                        'atk_thunder' => 4
                    ),
                    2 => array(
                        'atk_ice' => 5,
                        'atk_fire' => 5,
                        'atk_thunder' => 5
                    ),
                    3 => array(
                        'atk_ice' => 6,
                        'atk_fire' => 6,
                        'atk_thunder' => 6
                    ),
                    4 => array(
                        'atk_ice' => 7,
                        'atk_fire' => 7,
                        'atk_thunder' => 7
                    ),
                    5 => array(
                        'atk_ice' => 8,
                        'atk_fire' => 8,
                        'atk_thunder' => 8
                    ),
                    6 => array(
                        'atk_ice' => 9,
                        'atk_fire' => 9,
                        'atk_thunder' => 9
                    ),
                    7 => array(
                        'atk_ice' => 10,
                        'atk_fire' => 10,
                        'atk_thunder' => 10
                    ),
                    8 => array(
                        'atk_ice' => 11,
                        'atk_fire' => 11,
                        'atk_thunder' => 11
                    ),
                    9 => array(
                        'atk_ice' => 12,
                        'atk_fire' => 12,
                        'atk_thunder' => 12
                    ),
                    10 => array(
                        'atk_ice' => 13,
                        'atk_fire' => 13,
                        'atk_thunder' => 13
                    )
                )
            ),
            16 => array(
                'orig_id' => 16,
                'code' => 'jj16',
                'name' => '〖翡翠珠帘〗',
                'category' => 'curtain',
                'house_type' => 'official',
                'room_code' => 'master',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖翡翠珠帘〗（1级）',
                'shop_cost_text' => '（8金豆,红黄蓝水晶四×40）',
                'shop_preview' => '增加冰火雷防各4点',
                'attr_fmt' => '增加冰防+".$jjbf."火防+".$jjhf."雷防+".$jjlf."',
                'attr_static' => '',
                'craft_jjmz' => '〖翡翠珠帘〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红水晶四',
                        'legacy_id' => 50,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝水晶四',
                        'legacy_id' => 52,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄水晶四',
                        'legacy_id' => 54,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def_ice' => 4,
                        'def_fire' => 4,
                        'def_thunder' => 4
                    ),
                    2 => array(
                        'def_ice' => 5,
                        'def_fire' => 5,
                        'def_thunder' => 5
                    ),
                    3 => array(
                        'def_ice' => 6,
                        'def_fire' => 6,
                        'def_thunder' => 6
                    ),
                    4 => array(
                        'def_ice' => 7,
                        'def_fire' => 7,
                        'def_thunder' => 7
                    ),
                    5 => array(
                        'def_ice' => 8,
                        'def_fire' => 8,
                        'def_thunder' => 8
                    ),
                    6 => array(
                        'def_ice' => 9,
                        'def_fire' => 9,
                        'def_thunder' => 9
                    ),
                    7 => array(
                        'def_ice' => 10,
                        'def_fire' => 10,
                        'def_thunder' => 10
                    ),
                    8 => array(
                        'def_ice' => 11,
                        'def_fire' => 11,
                        'def_thunder' => 11
                    ),
                    9 => array(
                        'def_ice' => 12,
                        'def_fire' => 12,
                        'def_thunder' => 12
                    ),
                    10 => array(
                        'def_ice' => 13,
                        'def_fire' => 13,
                        'def_thunder' => 13
                    )
                )
            ),
            17 => array(
                'orig_id' => 17,
                'code' => 'jj17',
                'name' => '〖龙纹宝石屏风〗',
                'category' => 'screen',
                'house_type' => 'official',
                'room_code' => 'hall',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖龙纹宝石屏风〗（1级）',
                'shop_cost_text' => '（8金豆,玄武石四×40）',
                'shop_preview' => '攻击增加155点',
                'attr_fmt' => '攻击增加".$jjgj."点',
                'attr_static' => '',
                'craft_jjmz' => '〖龙纹宝石屏风〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石四',
                        'legacy_id' => 57,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 340
                    ),
                    2 => array(
                        'atk' => 2720
                    ),
                    3 => array(
                        'atk' => 6120
                    ),
                    4 => array(
                        'atk' => 10880
                    ),
                    5 => array(
                        'atk' => 17000
                    ),
                    6 => array(
                        'atk' => 24480
                    ),
                    7 => array(
                        'atk' => 33320
                    ),
                    8 => array(
                        'atk' => 43520
                    ),
                    9 => array(
                        'atk' => 55080
                    ),
                    10 => array(
                        'atk' => 68000
                    )
                )
            ),
            18 => array(
                'orig_id' => 18,
                'code' => 'jj18',
                'name' => '〖无极宝石镜〗',
                'category' => 'decoration',
                'house_type' => 'official',
                'room_code' => 'hall',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖无极宝石镜〗（1级）',
                'shop_cost_text' => '（8金豆,佛印石四×40）',
                'shop_preview' => '魔攻增加80点',
                'attr_fmt' => '魔攻增加".$jjmg."点',
                'attr_static' => '',
                'craft_jjmz' => '〖无极宝石镜〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石四',
                        'legacy_id' => 56,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'matk' => 315
                    ),
                    2 => array(
                        'matk' => 2520
                    ),
                    3 => array(
                        'matk' => 5670
                    ),
                    4 => array(
                        'matk' => 10080
                    ),
                    5 => array(
                        'matk' => 15750
                    ),
                    6 => array(
                        'matk' => 22680
                    ),
                    7 => array(
                        'matk' => 30870
                    ),
                    8 => array(
                        'matk' => 40320
                    ),
                    9 => array(
                        'matk' => 51030
                    ),
                    10 => array(
                        'matk' => 63000
                    )
                )
            ),
            19 => array(
                'orig_id' => 19,
                'code' => 'jj19',
                'name' => '〖八仙迎客图〗',
                'category' => 'wall',
                'house_type' => 'official',
                'room_code' => 'hall',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖八仙迎客图〗（1级）',
                'shop_cost_text' => '（8金豆,金刚石四×40）',
                'shop_preview' => '防御增加230点',
                'attr_fmt' => '防御增加".$jjfy."点',
                'attr_static' => '',
                'craft_jjmz' => '〖八仙迎客图〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '金刚石四',
                        'legacy_id' => 55,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def' => 440
                    ),
                    2 => array(
                        'def' => 3520
                    ),
                    3 => array(
                        'def' => 7920
                    ),
                    4 => array(
                        'def' => 14080
                    ),
                    5 => array(
                        'def' => 22000
                    ),
                    6 => array(
                        'def' => 31680
                    ),
                    7 => array(
                        'def' => 43120
                    ),
                    8 => array(
                        'def' => 56320
                    ),
                    9 => array(
                        'def' => 71280
                    ),
                    10 => array(
                        'def' => 88000
                    )
                )
            ),
            20 => array(
                'orig_id' => 20,
                'code' => 'jj20',
                'name' => '〖龙头兵器架〗',
                'category' => 'weapon_rack',
                'house_type' => 'official',
                'room_code' => 'training',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖龙头兵器架〗（1级）',
                'shop_cost_text' => '（8金豆,玄武石四×40）',
                'shop_preview' => '增加攻击155点',
                'attr_fmt' => '攻击增加".$jjgj."点',
                'attr_static' => '',
                'craft_jjmz' => '〖龙头兵器架〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石四',
                        'legacy_id' => 57,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 340
                    ),
                    2 => array(
                        'atk' => 2720
                    ),
                    3 => array(
                        'atk' => 6120
                    ),
                    4 => array(
                        'atk' => 10880
                    ),
                    5 => array(
                        'atk' => 17000
                    ),
                    6 => array(
                        'atk' => 24480
                    ),
                    7 => array(
                        'atk' => 33320
                    ),
                    8 => array(
                        'atk' => 43520
                    ),
                    9 => array(
                        'atk' => 55080
                    ),
                    10 => array(
                        'atk' => 68000
                    )
                )
            ),
            21 => array(
                'orig_id' => 21,
                'code' => 'jj21',
                'name' => '〖金角无极台〗',
                'category' => 'decoration',
                'house_type' => 'official',
                'room_code' => 'training',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖金角无极台〗（1级）',
                'shop_cost_text' => '（8金豆,佛印石四×40）',
                'shop_preview' => '增加魔攻80点',
                'attr_fmt' => '魔攻增加".$jjmg."点',
                'attr_static' => '',
                'craft_jjmz' => '〖金角无极台〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石四',
                        'legacy_id' => 56,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'matk' => 315
                    ),
                    2 => array(
                        'matk' => 2520
                    ),
                    3 => array(
                        'matk' => 5670
                    ),
                    4 => array(
                        'matk' => 10080
                    ),
                    5 => array(
                        'matk' => 15750
                    ),
                    6 => array(
                        'matk' => 22680
                    ),
                    7 => array(
                        'matk' => 30870
                    ),
                    8 => array(
                        'matk' => 40320
                    ),
                    9 => array(
                        'matk' => 51030
                    ),
                    10 => array(
                        'matk' => 63000
                    )
                )
            ),
            22 => array(
                'orig_id' => 22,
                'code' => 'jj22',
                'name' => '〖泥胚打磨台〗',
                'category' => 'polish',
                'house_type' => 'residence',
                'room_code' => 'jewelry',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => false,
                'shop_label' => '〖泥胚打磨台〗',
                'shop_cost_text' => '（1金豆,百年魔珠×20）',
                'shop_preview' => '可用于打磨一些粗糙的宝石',
                'attr_fmt' => '',
                'attr_static' => '可用于打磨一些一般的宝石',
                'craft_jjmz' => '〖泥胚打磨台〗',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            23 => array(
                'orig_id' => 23,
                'code' => 'jj23',
                'name' => '〖白玉打磨台〗',
                'category' => 'polish',
                'house_type' => 'mansion',
                'room_code' => 'jewelry',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => false,
                'shop_label' => '〖白玉打磨台〗',
                'shop_cost_text' => '（4金豆,百年魔珠×40）',
                'shop_preview' => '可用于打磨一些普通的宝石',
                'attr_fmt' => '',
                'attr_static' => '可用于打磨一些一般的宝石',
                'craft_jjmz' => '〖白玉打磨台〗',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            24 => array(
                'orig_id' => 24,
                'code' => 'jj24',
                'name' => '〖水晶打磨台〗',
                'category' => 'polish',
                'house_type' => 'official',
                'room_code' => 'jewelry',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => false,
                'shop_label' => '〖水晶打磨台〗',
                'shop_cost_text' => '（8金豆,百年魔珠×100）',
                'shop_preview' => '可用于打磨一些高级的宝石',
                'attr_fmt' => '',
                'attr_static' => '可用于打磨一些高级的宝石',
                'craft_jjmz' => '〖水晶打磨台〗',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 100,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            25 => array(
                'orig_id' => 25,
                'code' => 'jj25',
                'name' => '〖红木桌〗',
                'category' => 'table',
                'house_type' => 'residence',
                'room_code' => 'banquet',
                'max_level' => 3,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖红木桌〗（1级）',
                'shop_cost_text' => '（1金豆,红黄蓝宝石二×5）',
                'shop_preview' => '增加冰火雷防各1点',
                'attr_fmt' => '增加冰防+".$jjbf."火防+".$jjhf."雷防+".$jjlf."',
                'attr_static' => '',
                'craft_jjmz' => '〖红木桌〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红宝石二',
                        'legacy_id' => 31,
                        'qty' => 5,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝宝石二',
                        'legacy_id' => 33,
                        'qty' => 5,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄宝石二',
                        'legacy_id' => 35,
                        'qty' => 5,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 2,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石二',
                            'legacy_id' => 31,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石二',
                            'legacy_id' => 33,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石二',
                            'legacy_id' => 35,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 4,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石二',
                            'legacy_id' => 31,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石二',
                            'legacy_id' => 33,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石二',
                            'legacy_id' => 35,
                            'qty' => 70,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def_ice' => 1,
                        'def_fire' => 1,
                        'def_thunder' => 1
                    ),
                    2 => array(
                        'def_ice' => 2,
                        'def_fire' => 2,
                        'def_thunder' => 2
                    ),
                    3 => array(
                        'def_ice' => 3,
                        'def_fire' => 3,
                        'def_thunder' => 3
                    )
                )
            ),
            26 => array(
                'orig_id' => 26,
                'code' => 'jj26',
                'name' => '〖檀木桌〗',
                'category' => 'table',
                'house_type' => 'mansion',
                'room_code' => 'banquet',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖檀木桌〗（1级）',
                'shop_cost_text' => '（4金豆,红黄蓝宝石三×20）',
                'shop_preview' => '增加冰火雷防各2点',
                'attr_fmt' => '增加冰防+".$jjbf."火防+".$jjhf."雷防+".$jjlf."',
                'attr_static' => '',
                'craft_jjmz' => '〖檀木桌〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红宝石三',
                        'legacy_id' => 40,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝宝石三',
                        'legacy_id' => 42,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄宝石三',
                        'legacy_id' => 44,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 8,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 70,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石三',
                            'legacy_id' => 40,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石三',
                            'legacy_id' => 42,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石三',
                            'legacy_id' => 44,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def_ice' => 2,
                        'def_fire' => 2,
                        'def_thunder' => 2
                    ),
                    2 => array(
                        'def_ice' => 3,
                        'def_fire' => 3,
                        'def_thunder' => 3
                    ),
                    3 => array(
                        'def_ice' => 4,
                        'def_fire' => 4,
                        'def_thunder' => 4
                    ),
                    4 => array(
                        'def_ice' => 5,
                        'def_fire' => 5,
                        'def_thunder' => 5
                    ),
                    5 => array(
                        'def_ice' => 6,
                        'def_fire' => 6,
                        'def_thunder' => 6
                    )
                )
            ),
            27 => array(
                'orig_id' => 27,
                'code' => 'jj27',
                'name' => '〖高级盔甲陈列〗',
                'category' => 'display',
                'house_type' => 'mansion',
                'room_code' => 'banquet',
                'max_level' => 5,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖高级盔甲陈列〗（1级）',
                'shop_cost_text' => '（4金豆,红黄蓝水晶三×20）',
                'shop_preview' => '增加防御120点',
                'attr_fmt' => '防御增加".$jjfy."点',
                'attr_static' => '',
                'craft_jjmz' => '〖高级盔甲陈列〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红水晶三',
                        'legacy_id' => 41,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝水晶三',
                        'legacy_id' => 43,
                        'qty' => 20,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄水晶三',
                        'legacy_id' => 45,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 5,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 50,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 50,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 8,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 70,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 70,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 100,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 100,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶三',
                            'legacy_id' => 41,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶三',
                            'legacy_id' => 43,
                            'qty' => 150,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶三',
                            'legacy_id' => 45,
                            'qty' => 150,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def' => 320
                    ),
                    2 => array(
                        'def' => 2560
                    ),
                    3 => array(
                        'def' => 5760
                    ),
                    4 => array(
                        'def' => 10240
                    ),
                    5 => array(
                        'def' => 16000
                    )
                )
            ),
            28 => array(
                'orig_id' => 28,
                'code' => 'jj28',
                'name' => '〖沉香木桌〗',
                'category' => 'table',
                'house_type' => 'official',
                'room_code' => 'banquet',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖沉香木桌〗（1级）',
                'shop_cost_text' => '（8金豆,红黄蓝宝石四×40）',
                'shop_preview' => '增加冰火雷防各3点',
                'attr_fmt' => '增加冰防+".$jjbf."火防+".$jjhf."雷防+".$jjlf."',
                'attr_static' => '',
                'craft_jjmz' => '〖沉香木桌〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红宝石四',
                        'legacy_id' => 49,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝宝石四',
                        'legacy_id' => 51,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄宝石四',
                        'legacy_id' => 53,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红宝石四',
                            'legacy_id' => 49,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝宝石四',
                            'legacy_id' => 51,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄宝石四',
                            'legacy_id' => 53,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def_ice' => 3,
                        'def_fire' => 3,
                        'def_thunder' => 3
                    ),
                    2 => array(
                        'def_ice' => 4,
                        'def_fire' => 4,
                        'def_thunder' => 4
                    ),
                    3 => array(
                        'def_ice' => 5,
                        'def_fire' => 5,
                        'def_thunder' => 5
                    ),
                    4 => array(
                        'def_ice' => 6,
                        'def_fire' => 6,
                        'def_thunder' => 6
                    ),
                    5 => array(
                        'def_ice' => 7,
                        'def_fire' => 7,
                        'def_thunder' => 7
                    ),
                    6 => array(
                        'def_ice' => 8,
                        'def_fire' => 8,
                        'def_thunder' => 8
                    ),
                    7 => array(
                        'def_ice' => 9,
                        'def_fire' => 9,
                        'def_thunder' => 9
                    ),
                    8 => array(
                        'def_ice' => 10,
                        'def_fire' => 10,
                        'def_thunder' => 10
                    ),
                    9 => array(
                        'def_ice' => 11,
                        'def_fire' => 11,
                        'def_thunder' => 11
                    ),
                    10 => array(
                        'def_ice' => 12,
                        'def_fire' => 12,
                        'def_thunder' => 12
                    )
                )
            ),
            29 => array(
                'orig_id' => 29,
                'code' => 'jj29',
                'name' => '〖精品盔甲陈列〗',
                'category' => 'display',
                'house_type' => 'official',
                'room_code' => 'banquet',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖精品盔甲陈列〗（1级）',
                'shop_cost_text' => '（8金豆,红黄蓝水晶四×40）',
                'shop_preview' => '增加防御180点',
                'attr_fmt' => '防御增加".$jjfy."点',
                'attr_static' => '',
                'craft_jjmz' => '〖精品盔甲陈列〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '红水晶四',
                        'legacy_id' => 50,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '蓝水晶四',
                        'legacy_id' => 52,
                        'qty' => 40,
                        'cat' => 2
                    ),
                    array(
                        'name' => '黄水晶四',
                        'legacy_id' => 54,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 60,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 80,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 120,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 180,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 200,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 230,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 260,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '红水晶四',
                            'legacy_id' => 50,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 300,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def' => 360
                    ),
                    2 => array(
                        'def' => 2880
                    ),
                    3 => array(
                        'def' => 6480
                    ),
                    4 => array(
                        'def' => 11520
                    ),
                    5 => array(
                        'def' => 18000
                    ),
                    6 => array(
                        'def' => 25920
                    ),
                    7 => array(
                        'def' => 35280
                    ),
                    8 => array(
                        'def' => 46080
                    ),
                    9 => array(
                        'def' => 58320
                    ),
                    10 => array(
                        'def' => 72000
                    )
                )
            ),
            30 => array(
                'orig_id' => 30,
                'code' => 'jj30',
                'name' => '〖战利品陈列〗',
                'category' => 'display',
                'house_type' => 'official',
                'room_code' => 'banquet',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖战利品陈列〗（1级）',
                'shop_cost_text' => '（8金豆,玄武石四×40）',
                'shop_preview' => '增加攻击100点魔攻50',
                'attr_fmt' => '攻击增加".$jjgj."点,魔攻增加".$jjmg."',
                'attr_static' => '',
                'craft_jjmz' => '〖战利品陈列〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石四',
                        'legacy_id' => 57,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 266,
                        'matk' => 288
                    ),
                    2 => array(
                        'atk' => 2128,
                        'matk' => 2304
                    ),
                    3 => array(
                        'atk' => 4788,
                        'matk' => 5184
                    ),
                    4 => array(
                        'atk' => 8512,
                        'matk' => 9216
                    ),
                    5 => array(
                        'atk' => 13300,
                        'matk' => 14400
                    ),
                    6 => array(
                        'atk' => 19152,
                        'matk' => 20736
                    ),
                    7 => array(
                        'atk' => 26068,
                        'matk' => 28224
                    ),
                    8 => array(
                        'atk' => 34048,
                        'matk' => 36864
                    ),
                    9 => array(
                        'atk' => 43092,
                        'matk' => 46656
                    ),
                    10 => array(
                        'atk' => 53200,
                        'matk' => 57600
                    )
                )
            ),
            31 => array(
                'orig_id' => 31,
                'code' => 'jj31',
                'name' => '〖卦纹辟邪门神〗',
                'category' => 'wall',
                'house_type' => 'official',
                'room_code' => 'hall',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖卦纹辟邪门神〗（1级）',
                'shop_cost_text' => '（8金豆,玄武石四×40）',
                'shop_preview' => '增加攻击120',
                'attr_fmt' => '攻击增加".$jjgj."点',
                'attr_static' => '',
                'craft_jjmz' => '〖卦纹辟邪门神〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '玄武石四',
                        'legacy_id' => 57,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '玄武石四',
                            'legacy_id' => 57,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk' => 220
                    ),
                    2 => array(
                        'atk' => 1760
                    ),
                    3 => array(
                        'atk' => 3960
                    ),
                    4 => array(
                        'atk' => 7040
                    ),
                    5 => array(
                        'atk' => 11000
                    ),
                    6 => array(
                        'atk' => 15840
                    ),
                    7 => array(
                        'atk' => 21560
                    ),
                    8 => array(
                        'atk' => 28160
                    ),
                    9 => array(
                        'atk' => 35640
                    ),
                    10 => array(
                        'atk' => 44000
                    )
                )
            ),
            32 => array(
                'orig_id' => 32,
                'code' => 'jj32',
                'name' => '〖龙纹寒玉床〗',
                'category' => 'bed',
                'house_type' => 'official',
                'room_code' => 'master',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖龙纹寒玉床〗（1级）',
                'shop_cost_text' => '（8金豆,佛印石四×40）',
                'shop_preview' => '增加防御150',
                'attr_fmt' => '防御增加".$jjfy."点',
                'attr_static' => '',
                'craft_jjmz' => '〖龙纹寒玉床〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石四',
                        'legacy_id' => 56,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def' => 310
                    ),
                    2 => array(
                        'def' => 2480
                    ),
                    3 => array(
                        'def' => 5580
                    ),
                    4 => array(
                        'def' => 9920
                    ),
                    5 => array(
                        'def' => 15500
                    ),
                    6 => array(
                        'def' => 22320
                    ),
                    7 => array(
                        'def' => 30380
                    ),
                    8 => array(
                        'def' => 39680
                    ),
                    9 => array(
                        'def' => 50220
                    ),
                    10 => array(
                        'def' => 62000
                    )
                )
            ),
            33 => array(
                'orig_id' => 33,
                'code' => 'jj33',
                'name' => '〖琉璃棋盘〗',
                'category' => 'table',
                'house_type' => 'official',
                'room_code' => 'study',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖琉璃棋盘〗（1级）',
                'shop_cost_text' => '（8金豆,金刚石四×40）',
                'shop_preview' => '增加魔攻120',
                'attr_fmt' => '魔攻增加".$jjmg."点',
                'attr_static' => '',
                'craft_jjmz' => '〖琉璃棋盘〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '金刚石四',
                        'legacy_id' => 55,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'matk' => 244
                    ),
                    2 => array(
                        'matk' => 1952
                    ),
                    3 => array(
                        'matk' => 4392
                    ),
                    4 => array(
                        'matk' => 7808
                    ),
                    5 => array(
                        'matk' => 12200
                    ),
                    6 => array(
                        'matk' => 17568
                    ),
                    7 => array(
                        'matk' => 23912
                    ),
                    8 => array(
                        'matk' => 31232
                    ),
                    9 => array(
                        'matk' => 39528
                    ),
                    10 => array(
                        'matk' => 48800
                    )
                )
            ),
            34 => array(
                'orig_id' => 34,
                'code' => 'jj34',
                'name' => '〖沉香雕花桌〗',
                'category' => 'table',
                'house_type' => 'official',
                'room_code' => 'study',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖沉香雕花桌〗（1级）',
                'shop_cost_text' => '（8金豆,佛印石四×40）',
                'shop_preview' => '增加冰火雷防各1点',
                'attr_fmt' => '增加冰防+".$jjbf."火防+".$jjhf."雷防+".$jjlf."',
                'attr_static' => '',
                'craft_jjmz' => '〖沉香雕花桌〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '佛印石四',
                        'legacy_id' => 56,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '佛印石四',
                            'legacy_id' => 56,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'def_ice' => 1,
                        'def_fire' => 1,
                        'def_thunder' => 1
                    ),
                    2 => array(
                        'def_ice' => 2,
                        'def_fire' => 2,
                        'def_thunder' => 2
                    ),
                    3 => array(
                        'def_ice' => 3,
                        'def_fire' => 3,
                        'def_thunder' => 3
                    ),
                    4 => array(
                        'def_ice' => 4,
                        'def_fire' => 4,
                        'def_thunder' => 4
                    ),
                    5 => array(
                        'def_ice' => 5,
                        'def_fire' => 5,
                        'def_thunder' => 5
                    ),
                    6 => array(
                        'def_ice' => 6,
                        'def_fire' => 6,
                        'def_thunder' => 6
                    ),
                    7 => array(
                        'def_ice' => 7,
                        'def_fire' => 7,
                        'def_thunder' => 7
                    ),
                    8 => array(
                        'def_ice' => 8,
                        'def_fire' => 8,
                        'def_thunder' => 8
                    ),
                    9 => array(
                        'def_ice' => 9,
                        'def_fire' => 9,
                        'def_thunder' => 9
                    ),
                    10 => array(
                        'def_ice' => 10,
                        'def_fire' => 10,
                        'def_thunder' => 10
                    )
                )
            ),
            35 => array(
                'orig_id' => 35,
                'code' => 'jj35',
                'name' => '〖龙晶观音像〗',
                'category' => 'decoration',
                'house_type' => 'official',
                'room_code' => 'study',
                'max_level' => 10,
                'can_upgrade' => true,
                'show_level' => true,
                'shop_label' => '〖龙晶观音像〗（1级）',
                'shop_cost_text' => '（8金豆,金刚石四×40）',
                'shop_preview' => '增加冰火雷攻各1点',
                'attr_fmt' => '增加冰攻+".$jjbg."火攻+".$jjhg."雷攻+".$jjlg."',
                'attr_static' => '',
                'craft_jjmz' => '〖龙晶观音像〗（1级）',
                'craft_beans' => 8,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 8,
                        'cat' => 4
                    ),
                    array(
                        'name' => '金刚石四',
                        'legacy_id' => 55,
                        'qty' => 40,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(
                    1 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 10,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 60,
                            'cat' => 2
                        )
                    ),
                    2 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 15,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 80,
                            'cat' => 2
                        )
                    ),
                    3 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 20,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 120,
                            'cat' => 2
                        )
                    ),
                    4 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 25,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '蓝水晶四',
                            'legacy_id' => 52,
                            'qty' => 160,
                            'cat' => 2
                        ),
                        array(
                            'name' => '黄水晶四',
                            'legacy_id' => 54,
                            'qty' => 160,
                            'cat' => 2
                        )
                    ),
                    5 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 30,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 180,
                            'cat' => 2
                        )
                    ),
                    6 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 35,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 200,
                            'cat' => 2
                        )
                    ),
                    7 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 40,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 230,
                            'cat' => 2
                        )
                    ),
                    8 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 50,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 260,
                            'cat' => 2
                        )
                    ),
                    9 => array(
                        array(
                            'name' => '〖金豆〗',
                            'legacy_id' => 127,
                            'qty' => 70,
                            'cat' => 4
                        ),
                        array(
                            'name' => '金刚石四',
                            'legacy_id' => 55,
                            'qty' => 300,
                            'cat' => 2
                        )
                    )
                ),
                'attrs' => array(
                    1 => array(
                        'atk_ice' => 1,
                        'atk_fire' => 1,
                        'atk_thunder' => 1
                    ),
                    2 => array(
                        'atk_ice' => 2,
                        'atk_fire' => 2,
                        'atk_thunder' => 2
                    ),
                    3 => array(
                        'atk_ice' => 3,
                        'atk_fire' => 3,
                        'atk_thunder' => 3
                    ),
                    4 => array(
                        'atk_ice' => 4,
                        'atk_fire' => 4,
                        'atk_thunder' => 4
                    ),
                    5 => array(
                        'atk_ice' => 5,
                        'atk_fire' => 5,
                        'atk_thunder' => 5
                    ),
                    6 => array(
                        'atk_ice' => 6,
                        'atk_fire' => 6,
                        'atk_thunder' => 6
                    ),
                    7 => array(
                        'atk_ice' => 7,
                        'atk_fire' => 7,
                        'atk_thunder' => 7
                    ),
                    8 => array(
                        'atk_ice' => 8,
                        'atk_fire' => 8,
                        'atk_thunder' => 8
                    ),
                    9 => array(
                        'atk_ice' => 9,
                        'atk_fire' => 9,
                        'atk_thunder' => 9
                    ),
                    10 => array(
                        'atk_ice' => 10,
                        'atk_fire' => 10,
                        'atk_thunder' => 10
                    )
                )
            ),
            36 => array(
                'orig_id' => 36,
                'code' => 'jj36',
                'name' => '〖大木箱〗',
                'category' => 'shelf',
                'house_type' => 'residence',
                'room_code' => 'storage',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => true,
                'shop_label' => '〖大木箱〗（1级）',
                'shop_cost_text' => '（1金豆,百年魔珠×20）',
                'shop_preview' => '民宅杂物室可用，10单位物品仓库容量',
                'attr_fmt' => '',
                'attr_static' => '民宅杂物室可用，10单位物品仓库容量',
                'craft_jjmz' => '〖大木箱〗（1级）',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            37 => array(
                'orig_id' => 37,
                'code' => 'jj37',
                'name' => '〖铜柜〗',
                'category' => 'shelf',
                'house_type' => 'residence',
                'room_code' => 'storage',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => false,
                'shop_label' => '〖铜柜〗',
                'shop_cost_text' => '（1金豆,百年魔珠×20）',
                'shop_preview' => '民宅杂物室可用，布置后可使用银两存取功能',
                'attr_fmt' => '',
                'attr_static' => '民宅杂物室可用，布置后可使用银两存取功能',
                'craft_jjmz' => '〖铜柜〗',
                'craft_beans' => 1,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 1,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 20,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            38 => array(
                'orig_id' => 38,
                'code' => 'jj38',
                'name' => '〖铁皮箱〗',
                'category' => 'shelf',
                'house_type' => 'mansion',
                'room_code' => 'storage',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => true,
                'shop_label' => '〖铁皮箱〗（1级）',
                'shop_cost_text' => '（4金豆,百年魔珠×50）',
                'shop_preview' => '豪宅储藏室可用，20单位物品仓库容量',
                'attr_fmt' => '',
                'attr_static' => '豪宅储藏室可用，20单位物品仓库容量',
                'craft_jjmz' => '〖铁皮箱〗（1级）',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 50,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            39 => array(
                'orig_id' => 39,
                'code' => 'jj39',
                'name' => '〖银柜〗',
                'category' => 'shelf',
                'house_type' => 'mansion',
                'room_code' => 'storage',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => false,
                'shop_label' => '〖银柜〗',
                'shop_cost_text' => '（4金豆,百年魔珠×50）',
                'shop_preview' => '豪宅储藏室可用，布置后可使用银两存取功能',
                'attr_fmt' => '',
                'attr_static' => '豪宅储藏室可用，布置后可使用银两存取功能',
                'craft_jjmz' => '〖银柜〗',
                'craft_beans' => 4,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 4,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 50,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            40 => array(
                'orig_id' => 40,
                'code' => 'jj40',
                'name' => '〖方口宝箱〗',
                'category' => 'shelf',
                'house_type' => 'official',
                'room_code' => 'storage',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => true,
                'shop_label' => '〖方口宝箱〗（1级）',
                'shop_cost_text' => '（6金豆,百年魔珠×100）',
                'shop_preview' => '官宅保管库可用，30单位物品仓库容量',
                'attr_fmt' => '',
                'attr_static' => '官宅保管库可用，30单位物品仓库容量',
                'craft_jjmz' => '〖方口宝箱〗（1级）',
                'craft_beans' => 6,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 6,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 100,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            ),
            41 => array(
                'orig_id' => 41,
                'code' => 'jj41',
                'name' => '〖金柜〗',
                'category' => 'shelf',
                'house_type' => 'official',
                'room_code' => 'storage',
                'max_level' => 1,
                'can_upgrade' => false,
                'show_level' => false,
                'shop_label' => '〖金柜〗（1级）',
                'shop_cost_text' => '（3金豆,百年魔珠×100）',
                'shop_preview' => '官宅保管库可用，布置后可使用银两存取功能',
                'attr_fmt' => '',
                'attr_static' => '官宅保管库可用，布置后可使用银两存取功能',
                'craft_jjmz' => '〖金柜〗（1级）',
                'craft_beans' => 3,
                'craft' => array(
                    array(
                        'name' => '〖金豆〗',
                        'legacy_id' => 127,
                        'qty' => 3,
                        'cat' => 4
                    ),
                    array(
                        'name' => '〖百年魔珠〗',
                        'legacy_id' => 331,
                        'qty' => 100,
                        'cat' => 2
                    )
                ),
                'upgrade' => array(),
                'attrs' => array(
                    1 => array()
                )
            )
        );
        return $items;
    }

    public static function shopOrder()
    {
        return array(
            'residence' => array(
                1,
                2,
                3,
                4,
                5,
                6,
                7,
                22,
                25,
                36,
                37
            ),
            'mansion' => array(
                8,
                9,
                10,
                11,
                12,
                13,
                14,
                23,
                26,
                27,
                38,
                39
            ),
            'official' => array(
                15,
                16,
                17,
                18,
                19,
                20,
                21,
                24,
                28,
                29,
                30,
                31,
                32,
                33,
                34,
                35,
                40,
                41
            )
        );
    }

    public static function houseTypeLabel($houseType)
    {
        if ($houseType === 'residence') return '民宅';
        if ($houseType === 'mansion') return '豪宅';
        if ($houseType === 'official') return '官宅';
        return '';
    }

    /** 权杖不进商店 41 件清单；此编号仅用于管家「我的家具」升级入口。 */
    public static function scepterOrigId()
    {
        return 9001;
    }

    public static function scepterCode()
    {
        return 'master_diwang_quanzhang';
    }

    /**
     * 当前正式开放的升级上限（按产品说明只开放到 11 级）。
     */
    public static function scepterSafetyLevelCap()
    {
        return 11;
    }

    /** 去掉【】〖〗和☆，得到家具本名。 */
    public static function bareName($name)
    {
        $name = str_replace(array('【', '】', '〖', '〗', '☆'), '', (string)$name);
        return trim($name);
    }

    /**
     * 房间/详情展示名。1级【名称】；从2级起右侧加☆，满4颗后左侧多1颗并右侧从1颗重计。
     * 例：5级【帝王权杖☆☆☆☆】，6级【☆帝王权杖☆】，7级【☆帝王权杖☆☆】，11级【☆☆帝王权杖☆☆】。
     */
    public static function starName($name, $level)
    {
        $base = self::bareName($name);
        if ($base === '') {
            $base = trim((string)$name);
        }
        $level = (int)$level;
        if ($level < 1) {
            $level = 1;
        }
        $prefix = 0;
        $suffix = 0;
        if ($level >= 2) {
            $n = $level - 1;
            $prefix = (int)floor(($n - 1) / 4);
            $suffix = (($n - 1) % 4) + 1;
        }
        return '【' . str_repeat('☆', $prefix) . $base . str_repeat('☆', $suffix) . '】';
    }

    public static function scepterDisplayName($level)
    {
        return self::starName('帝王权杖', $level);
    }

    public static function scepterUpgradeCost()
    {
        return array(
            array(
                'name' => '〖帝王权杖〗',
                'legacy_id' => 9313,
                'item_id' => 9313,
                'qty' => 1,
                'cat' => 4
            )
        );
    }

    /** 每级冰火雷攻防各加的固定值。当前等级属性 = 该值 x 等级。 */
    public static function scepterBaseElement()
    {
        return 200;
    }

    public static function scepterElementValue($level)
    {
        $level = (int)$level;
        if ($level < 1) $level = 1;
        return self::scepterBaseElement() * $level;
    }

    public static function scepterAttrs($level)
    {
        $v = self::scepterElementValue($level);
        return array(
            'atk_ice' => $v,
            'atk_fire' => $v,
            'atk_thunder' => $v,
            'def_ice' => $v,
            'def_fire' => $v,
            'def_thunder' => $v
        );
    }

    public static function scepterAttrText($level)
    {
        return '该家具冰火雷攻防各+' . self::scepterElementValue($level);
    }

    /** 详情页分行文案：攻击/防御元素的累计加成。 */
    public static function scepterAttrDetailLines($level)
    {
        $v = self::scepterElementValue($level);
        $row = '冰+' . $v . ' 雷+' . $v . ' 火+' . $v;
        return array(
            '该家具已为你提供',
            '攻击元素',
            $row,
            '防御元素',
            $row
        );
    }

    public static function scepterItem()
    {
        return array(
            'orig_id' => self::scepterOrigId(),
            'code' => self::scepterCode(),
            'name' => '【帝王权杖】',
            'category' => 'decoration',
            'house_type' => '',
            'room_code' => 'master',
            'max_level' => self::scepterSafetyLevelCap(),
            'can_upgrade' => true,
            'show_level' => true,
            'in_shop' => false,
            'cannot_unplace' => true,
            'shop_label' => '【帝王权杖】',
            'shop_cost_text' => '',
            'shop_preview' => '该家具每级冰火雷攻防各+200',
            'attr_fmt' => '',
            'attr_static' => '',
            'craft_jjmz' => '',
            'craft_beans' => 0,
            'craft' => array(),
            'upgrade' => array(),
            'attrs' => array(
                1 => array(
                    'atk_ice' => 200,
                    'atk_fire' => 200,
                    'atk_thunder' => 200,
                    'def_ice' => 200,
                    'def_fire' => 200,
                    'def_thunder' => 200
                )
            )
        );
    }

    public static function isScepter($itemOrId)
    {
        if (is_array($itemOrId)) {
            $code = isset($itemOrId['code']) ? (string)$itemOrId['code'] : '';
            $oid = isset($itemOrId['orig_id']) ? (int)$itemOrId['orig_id'] : 0;
            return $code === self::scepterCode() || $oid === self::scepterOrigId();
        }
        return (int)$itemOrId === self::scepterOrigId();
    }

    public static function item($origId)
    {
        $origId = (int)$origId;
        if ($origId === self::scepterOrigId()) return self::scepterItem();
        $all = self::items();
        return isset($all[$origId]) ? $all[$origId] : null;
    }

    public static function itemByCode($code)
    {
        $code = (string)$code;
        if ($code === self::scepterCode()) return self::scepterItem();
        foreach (self::items() as $it) {
            if ($it['code'] === $code) return $it;
        }
        return null;
    }
}

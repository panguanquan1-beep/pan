<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '泾水桥南(危)',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                'n' => 2,
            ),
            array(
                't' => '发现新区域',
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '泾水桥',
                'label' => '上:泾水桥',
                'dty' => 116,
                'dtx' => 1,
            ),
            'down' => array(
                'name' => '官道',
                'label' => '下:官道',
                'dty' => 1,
                'seq' => 1,
            ),
            'x1' => array(
                'name' => '进入城南荒野',
                'label' => '进入城南荒野',
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30144,
                'name' => '中分公鸭',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30144,
                'name' => '中分公鸭',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '官道(危)',
        'exits' => array(
            'up' => array(
                'name' => '泾水桥南',
                'label' => '上:泾水桥南',
                'dty' => 0,
            ),
            'right' => array(
                'name' => '荒坟堆',
                'label' => '右:荒坟堆',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '荒坟堆(危)',
        'exits' => array(
            'left' => array(
                'name' => '官道',
                'label' => '左:官道',
                'dty' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30146,
                'name' => '大红棺材',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '泾水桥南(危)',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                'n' => 2,
            ),
            array(
                't' => '发现新区域',
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '泾水桥',
                'label' => '上:泾水桥',
                'dty' => 116,
                'dtx' => 1,
            ),
            'down' => array(
                'name' => '官道',
                'label' => '下:官道',
                'dty' => 1,
                'seq' => 1,
            ),
            'x1' => array(
                'name' => '进入城南荒野',
                'label' => '进入城南荒野',
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30144,
                'name' => '中分公鸭',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30144,
                'name' => '中分公鸭',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，5)(危)',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                't' => '发现新区域',
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 5,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 6,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 0,
                'dtx' => 16,
                'seq' => 2,
            ),
            'x1' => array(
                'name' => '进入长安城',
                'label' => '进入长安城',
                'dty' => 3,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，5)(危)',
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 7,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 4,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 1,
                'dtx' => 16,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 210,
                'name' => '猎户',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，5)(危)',
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 4,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 9,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 8,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，5)(危)',
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 10,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 5,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 2,
                'dtx' => 16,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，4)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 0,
                'dtx' => 16,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 13,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 11,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，5)(危)',
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 6,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 13,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 12,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30296,
                'name' => '过分美味',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，5)(危)',
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 14,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 7,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 3,
                'dtx' => 16,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，3)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 7,
                'dtx' => 16,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 16,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30297,
                'name' => '许功色',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，4)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 9,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 8,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 17,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 16,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，5)(危)',
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 9,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 18,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 17,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30298,
                'name' => '憃牫奷洲崂攺',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，5)(危)',
        'exits' => array(
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 10,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 19,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，2)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 11,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 8,
                'dtx' => 16,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 21,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 20,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，3)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 12,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 11,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 22,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 21,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，4)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 13,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 23,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 22,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30299,
                'name' => '朱石亦',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，5)(危)',
        'exits' => array(
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 23,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，4)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 14,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 3,
                'dtx' => 16,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 24,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 15,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 15,
                'dtx' => 16,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 26,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 25,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，2)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 16,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 15,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 27,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 26,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，3)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 17,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 16,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 28,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 27,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30301,
                'name' => '栄撜尭',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，4)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 18,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 17,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 28,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，3)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 19,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 4,
                'dtx' => 16,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 29,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 20,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 31,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 30,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 21,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 20,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 32,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 30,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，2)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 22,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 21,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 33,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 32,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，3)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 23,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 22,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 33,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，2)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 24,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 11,
                'dtx' => 16,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 34,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 26,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 25,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 35,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 15,
                'dtx' => 16,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 36,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 25,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 27,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 26,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 37,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 35,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，2)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 28,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 27,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 37,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，1)(危)',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 29,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 12,
                'dtx' => 16,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 38,
                'seq' => 2,
            ),
            'x1' => array(
                'name' => '进入高家庄',
                'label' => '进入高家庄',
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30405,
                'name' => '跟醉道士学法术',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30328,
                'name' => '练习仙法',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30324,
                'name' => '醉道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 32,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 30,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 40,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 14,
                'dtx' => 16,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 41,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 31,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30300,
                'name' => '陈叶刘',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 33,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 32,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '下',
                'label' => '下',
                'dty' => 40,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 34,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 42,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '街道',
        'desc' => '进到镇中人似乎多了些，也有些做小买卖的。',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                't' => '发现新区域',
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '小酒馆',
                'label' => '下:小酒馆',
                'dty' => 43,
            ),
            'left' => array(
                'name' => '高家大门',
                'label' => '左:高家大门',
                'dty' => 0,
                'dtx' => 21,
                'seq' => 1,
            ),
            'x1' => array(
                'name' => '进入城南荒野',
                'label' => '进入城南荒野',
                'dty' => 34,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30284,
                'name' => '小贩',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 37,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 35,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30292,
                'name' => '掌出',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 13,
                'dtx' => 16,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 42,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 36,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，0)(危)',
        'exits' => array(
            'up' => array(
                'name' => '上',
                'label' => '上',
                'dty' => 12,
                'dtx' => 16,
            ),
            'left' => array(
                'name' => '左',
                'label' => '左',
                'dty' => 38,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '右',
                'label' => '右',
                'dty' => 41,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '小酒馆(危)',
        'exits' => array(
            'up' => array(
                'name' => '街道',
                'label' => '上:街道',
                'dty' => 39,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30285,
                'name' => '酒馆老板王掌柜',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30039,
                'name' => '酒客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

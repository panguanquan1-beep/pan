<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '洞门',
        'desc' => '洞门往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'right' => array(
                'name' => '前洞',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '前洞',
        'desc' => '前洞往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '甬道',
                'dty' => 31,
            ),
            'down' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '洞门',
                'dty' => 0,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '前洞',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '中洞',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '中洞',
        'desc' => '中洞往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '走廊',
                'dty' => 13,
            ),
            'left' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '铁门',
                'dty' => 5,
            ),
            'left' => array(
                'name' => '中洞',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '铁门',
        'desc' => '铁门往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '甬道',
                'dty' => 31,
            ),
            'right' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '练武场',
                'dty' => 11,
            ),
            'left' => array(
                'name' => '铁门',
                'dty' => 5,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '广场',
                'dty' => 7,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '广场',
        'desc' => '广场往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '清点房',
                'dty' => 10,
            ),
            'down' => array(
                'name' => '盔甲库',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '兵器库',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '兵器库',
        'desc' => '兵器库往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '广场',
                'dty' => 7,
            ),
        ),
    ),
    array(
        'name' => '盔甲库',
        'desc' => '盔甲库往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '广场',
                'dty' => 7,
            ),
        ),
    ),
    array(
        'name' => '清点房',
        'desc' => '清点房往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '广场',
                'dty' => 7,
            ),
        ),
    ),
    array(
        'name' => '练武场',
        'desc' => '练武场往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '甬道',
                'dty' => 31,
            ),
        ),
    ),
    array(
        'name' => '走廊',
        'desc' => '走廊往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '走廊',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '中洞',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '走廊',
        'desc' => '走廊往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '走廊',
                'dty' => 13,
            ),
            'right' => array(
                'name' => '前厅',
                'dty' => 14,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '前厅',
        'desc' => '前厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '帘门',
                'dty' => 20,
            ),
            'left' => array(
                'name' => '走廊',
                'dty' => 13,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '前厅',
                'dty' => 14,
            ),
            'right' => array(
                'name' => '后洞厅',
                'dty' => 16,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '后洞厅',
        'desc' => '后洞厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '演武厅',
                'dty' => 18,
            ),
            'down' => array(
                'name' => '守卫厅',
                'dty' => 19,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '妖王室',
                'dty' => 17,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '妖王室',
        'desc' => '很多小妖在这里演武',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '后洞厅',
                'dty' => 16,
            ),
        ),
    ),
    array(
        'name' => '演武厅',
        'desc' => '很多小妖在这里演武',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '后洞厅',
                'dty' => 16,
            ),
        ),
    ),
    array(
        'name' => '守卫厅',
        'desc' => '守卫厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '后洞厅',
                'dty' => 16,
            ),
        ),
    ),
    array(
        'name' => '帘门',
        'desc' => '帘门往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '绣房',
                'dty' => 21,
            ),
            'down' => array(
                'name' => '前厅',
                'dty' => 14,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '小亭',
                'dty' => 22,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '绣房',
        'desc' => '绣房往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '帘门',
                'dty' => 20,
            ),
        ),
    ),
    array(
        'name' => '小亭',
        'desc' => '小亭往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '帘门',
                'dty' => 20,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '甬道',
                'dty' => 31,
            ),
            'down' => array(
                'name' => '前洞',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '甬洞',
                'dty' => 27,
            ),
            'down' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '卧室',
                'dty' => 28,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '卧室',
                'dty' => 28,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '卧室',
        'desc' => '卧室往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'right' => array(
                'name' => '甬道',
                'dty' => 31,
            ),
        ),
    ),
    array(
        'name' => '卧室',
        'desc' => '卧室往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '甬道',
                'dty' => 31,
            ),
        ),
    ),
    array(
        'name' => '甬洞',
        'desc' => '甬洞往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '巡洞厅',
                'dty' => 30,
            ),
            'down' => array(
                'name' => '甬道',
                'dty' => 31,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '卧室',
                'dty' => 28,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '杂物室',
                'dty' => 29,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '卧室',
        'desc' => '卧室往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'right' => array(
                'name' => '甬洞',
                'dty' => 27,
            ),
        ),
    ),
    array(
        'name' => '杂物室',
        'desc' => '杂物室往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '甬洞',
                'dty' => 27,
            ),
        ),
    ),
    array(
        'name' => '巡洞厅',
        'desc' => '巡洞厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '甬洞',
                'dty' => 27,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '前洞',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '餐厅',
                'dty' => 35,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '餐厅',
        'desc' => '餐厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '甬道',
                'dty' => 31,
            ),
            'down' => array(
                'name' => '餐厅',
                'dty' => 35,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '餐厅',
                'dty' => 35,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '餐厅',
        'desc' => '餐厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '餐厅',
                'dty' => 35,
            ),
            'right' => array(
                'name' => '餐厅',
                'dty' => 35,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '餐厅',
        'desc' => '餐厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '餐厅',
                'dty' => 35,
            ),
            'left' => array(
                'name' => '餐厅',
                'dty' => 35,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '餐厅',
        'desc' => '餐厅往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '餐厅',
                'dty' => 35,
            ),
            'left' => array(
                'name' => '餐厅',
                'dty' => 35,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '厨房',
                'dty' => 36,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '厨房',
        'desc' => '厨房往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'up' => array(
                'name' => '肉库',
                'dty' => 38,
            ),
            'left' => array(
                'name' => '餐厅',
                'dty' => 35,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '烤肉房',
                'dty' => 37,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '烤肉房',
        'desc' => '烤肉房往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'left' => array(
                'name' => '厨房',
                'dty' => 36,
            ),
        ),
    ),
    array(
        'name' => '肉库',
        'desc' => '肉库往哪里走呢？',
        'gw' => './gw/byd.php',
        'exits' => array(
            'down' => array(
                'name' => '厨房',
                'dty' => 36,
            ),
        ),
    ),
);

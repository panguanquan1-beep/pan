<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '仙泉',
        'desc' => '仙泉往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'down' => array(
                'name' => '北廊',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '北廊',
        'desc' => '北廊往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '仙泉',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '琼楼',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '琼楼',
        'desc' => '琼楼往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '北廊',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '瑶池',
                'dty' => 3,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '西廊',
                'dty' => 10,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '东廊',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '瑶池',
        'desc' => '瑶池往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '琼楼',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '金色莲台',
                'dty' => 4,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '汇仙桥',
                'dty' => 5,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '金色莲台',
        'desc' => '金色莲台往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '瑶池',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '汇仙桥',
        'desc' => '汇仙桥往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '东廊',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '仙台',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '瑶池',
                'dty' => 3,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '寒烟阁',
                'dty' => 6,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '寒烟阁',
        'desc' => '寒烟阁往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '安烟阁',
                'dty' => 7,
            ),
            'left' => array(
                'name' => '汇仙桥',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '安烟阁',
        'desc' => '安烟阁往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'down' => array(
                'name' => '寒烟阁',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '东廊',
                'dty' => 8,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '东廊',
        'desc' => '东廊阁往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'down' => array(
                'name' => '汇仙桥',
                'dty' => 5,
            ),
            'left' => array(
                'name' => '琼楼',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '安烟阁',
                'dty' => 7,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '仙台',
        'desc' => '仙台往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '汇仙桥',
                'dty' => 5,
            ),
        ),
    ),
    array(
        'name' => '西廊',
        'desc' => '西廊往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'left' => array(
                'name' => '紫霞亭',
                'dty' => 11,
            ),
            'right' => array(
                'name' => '琼楼',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '紫霞亭',
        'desc' => '紫霞亭往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'down' => array(
                'name' => '绿霞亭',
                'dty' => 14,
            ),
            'left' => array(
                'name' => '黄霞亭',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '西廊',
                'dty' => 10,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '黄霞亭',
        'desc' => '黄霞亭往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'down' => array(
                'name' => '素霞亭',
                'dty' => 13,
            ),
            'right' => array(
                'name' => '紫霞亭',
                'dty' => 11,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '素霞亭',
        'desc' => '素霞亭往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '黄霞亭',
                'dty' => 12,
            ),
            'right' => array(
                'name' => '绿霞亭',
                'dty' => 14,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '绿霞亭',
        'desc' => '绿霞亭往哪里走呢？',
        'gw' => './gw/yc.php',
        'exits' => array(
            'up' => array(
                'name' => '紫霞亭',
                'dty' => 11,
            ),
            'left' => array(
                'name' => '素霞亭',
                'dty' => 13,
                'seq' => 1,
            ),
        ),
    ),
);

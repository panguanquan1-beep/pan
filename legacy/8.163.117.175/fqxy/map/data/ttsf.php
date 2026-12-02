<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '水府大门',
        'exits' => array(
            'down' => array(
                'name' => '水晶宫',
                'label' => '水晶宫',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '水晶宫',
        'exits' => array(
            'up' => array(
                'name' => '【水府大门】',
                'label' => '【水府大门】',
                'dty' => 0,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '走廊',
                'label' => '走廊',
                'dty' => 2,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '走廊',
        'exits' => array(
            'up' => array(
                'name' => '水晶宫',
                'label' => '水晶宫',
                'dty' => 1,
                'seq' => 4,
            ),
            'right' => array(
                'name' => '练功房',
                'label' => '练功房',
                'dty' => 3,
                'seq' => 5,
            ),
        ),
    ),
    array(
        'name' => '练功房',
        'exits' => array(
            'up' => array(
                'name' => '密道',
                'label' => '密道',
                'dty' => 4,
                'seq' => 6,
            ),
            'down' => array(
                'name' => '大厅',
                'label' => '大厅',
                'dty' => 10,
                'seq' => 7,
            ),
            'left' => array(
                'name' => '走廊',
                'label' => '走廊',
                'dty' => 2,
                'seq' => 8,
            ),
        ),
    ),
    array(
        'name' => '密道',
        'exits' => array(
            'down' => array(
                'name' => '练功房',
                'label' => '练功房',
                'dty' => 3,
                'seq' => 9,
            ),
            'right' => array(
                'name' => '密道',
                'label' => '密道',
                'dty' => 5,
                'seq' => 10,
            ),
        ),
    ),
    array(
        'name' => '密道',
        'exits' => array(
            'down' => array(
                'name' => '密室',
                'label' => '密室',
                'dty' => 6,
                'seq' => 11,
            ),
            'left' => array(
                'name' => '密道',
                'label' => '密道',
                'dty' => 4,
                'seq' => 12,
            ),
            'right' => array(
                'name' => '密道',
                'label' => '密道',
                'dty' => 7,
                'seq' => 13,
            ),
        ),
    ),
    array(
        'name' => '密室',
        'exits' => array(
            'up' => array(
                'name' => '密道',
                'label' => '密道',
                'dty' => 5,
                'seq' => 14,
            ),
        ),
    ),
    array(
        'name' => '密道',
        'exits' => array(
            'left' => array(
                'name' => '密道',
                'label' => '密道',
                'dty' => 5,
                'seq' => 15,
            ),
            'down' => array(
                'name' => '水晶花园',
                'label' => '水晶花园',
                'dty' => 8,
                'seq' => 16,
            ),
        ),
    ),
    array(
        'name' => '水晶花园',
        'exits' => array(
            'up' => array(
                'name' => '密道',
                'label' => '密道',
                'dty' => 7,
                'seq' => 17,
            ),
            'down' => array(
                'name' => '饮酒厅',
                'label' => '饮酒厅',
                'dty' => 9,
                'seq' => 18,
            ),
            'right' => array(
                'name' => '后院',
                'label' => '后院',
                'dty' => 11,
                'seq' => 19,
            ),
        ),
    ),
    array(
        'name' => '饮酒厅',
        'exits' => array(
            'up' => array(
                'name' => '水晶花园',
                'label' => '水晶花园',
                'dty' => 8,
                'seq' => 20,
            ),
            'left' => array(
                'name' => '走廊',
                'label' => '走廊',
                'dty' => 12,
                'seq' => 21,
            ),
        ),
    ),
    array(
        'name' => '大厅',
        'exits' => array(
            'up' => array(
                'name' => '练功房',
                'label' => '练功房',
                'dty' => 3,
                'seq' => 22,
            ),
            'right' => array(
                'name' => '走廊',
                'label' => '走廊',
                'dty' => 12,
                'seq' => 23,
            ),
        ),
    ),
    array(
        'name' => '后院',
        'exits' => array(
            'left' => array(
                'name' => '水晶花园',
                'label' => '水晶花园',
                'dty' => 8,
                'seq' => 24,
            ),
        ),
    ),
    array(
        'name' => '走廊',
        'exits' => array(
            'left' => array(
                'name' => '大厅',
                'label' => '大厅',
                'dty' => 10,
                'seq' => 25,
            ),
            'right' => array(
                'name' => '饮酒厅',
                'label' => '饮酒厅',
                'dty' => 9,
                'seq' => 26,
            ),
        ),
    ),
);

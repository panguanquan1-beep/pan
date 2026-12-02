<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '大厅',
        'desc' => '大厅往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '锻造室',
                'dty' => 12,
            ),
            'left' => array(
                'name' => '主人房',
                'dty' => 5,
            ),
            'right' => array(
                'name' => '管家房',
                'dty' => 4,
            ),
            'up' => array(
                'name' => '大宴会厅',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '大宴会厅',
        'desc' => '大宴会厅往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '大厅',
                'dty' => 0,
            ),
            'left' => array(
                'name' => '保管室',
                'dty' => 2,
            ),
            'right' => array(
                'name' => '演武厅',
                'dty' => 3,
            ),
            'up' => array(
                'name' => '珠宝阁',
                'dty' => 8,
            ),
        ),
    ),
    array(
        'name' => '保管室',
        'desc' => '保管室往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '大宴会厅',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '演武厅',
        'desc' => '演武厅往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '大宴会厅',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '骑房',
                'dty' => 7,
            ),
        ),
    ),
    array(
        'name' => '管家房',
        'desc' => '管家房往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '大厅',
                'dty' => 0,
            ),
        ),
    ),
    array(
        'name' => '主人房',
        'desc' => '主人房往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '次厅',
                'dty' => 9,
            ),
            'right' => array(
                'name' => '大厅',
                'dty' => 0,
            ),
            'up' => array(
                'name' => '宠物房',
                'dty' => 6,
            ),
        ),
    ),
    array(
        'name' => '宠物房',
        'desc' => '宠物房往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '主人房',
                'dty' => 5,
            ),
            'up' => array(
                'name' => '宝宝房',
                'dty' => 11,
            ),
        ),
    ),
    array(
        'name' => '骑房',
        'desc' => '骑房往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '演武厅',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '珠宝阁',
        'desc' => '珠宝阁往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '大宴会厅',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '次厅',
        'desc' => '次厅往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '主人房',
                'dty' => 5,
            ),
            'up' => array(
                'name' => '厨房',
                'dty' => 10,
            ),
        ),
    ),
    array(
        'name' => '厨房',
        'desc' => '厨房往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '次厅',
                'dty' => 9,
            ),
        ),
    ),
    array(
        'name' => '宝宝房',
        'desc' => '宝宝房往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '宠物房',
                'dty' => 6,
            ),
        ),
    ),
    array(
        'name' => '锻造室',
        'desc' => '锻造室往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '炼丹房',
                'dty' => 13,
            ),
            'up' => array(
                'name' => '大厅',
                'dty' => 0,
            ),
        ),
    ),
    array(
        'name' => '炼丹房',
        'desc' => '炼丹房往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '锻造室',
                'dty' => 12,
            ),
        ),
    ),
);

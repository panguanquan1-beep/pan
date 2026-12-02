<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '大厅',
        'desc' => '大厅往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '会客厅',
                'dty' => 1,
            ),
            'left' => array(
                'name' => '主人房',
                'dty' => 5,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '管家房',
                'dty' => 4,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '会客厅',
        'desc' => '会客厅往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '珠宝厅',
            ),
            'down' => array(
                'name' => '大厅',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '储藏室',
                'dty' => 2,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '练功房',
                'dty' => 3,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '储藏室',
        'desc' => '储藏室往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '会客厅',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '练功房',
        'desc' => '练功房往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '会客厅',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '马厩',
                'dty' => 7,
                'seq' => 1,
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
            'up' => array(
                'name' => '宠物房',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '次厅',
                'dty' => 9,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '大厅',
                'dty' => 0,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '宠物房',
        'desc' => '宠物房往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '宝宝房',
                'dty' => 11,
            ),
            'down' => array(
                'name' => '主人房',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '马厩',
        'desc' => '马厩往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '练功房',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '珠宝房',
        'desc' => '珠宝房往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '会客厅',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '次厅',
        'desc' => '次厅往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '厨房',
                'dty' => 10,
            ),
            'right' => array(
                'name' => '主人房',
                'dty' => 5,
                'seq' => 1,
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
);

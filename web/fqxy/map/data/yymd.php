<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '月影墓地(1，3)(危)',
        'desc' => '飘荡着无数的灵妖。',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '月影墓地(1，4)(危)',
                'label' => '上:月影墓地(1，4)(危)',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '月影墓地(1，4)(危)',
        'desc' => '飘荡着无数的灵妖。',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '月影墓地(1，5)(危)',
                'label' => '上:月影墓地(1，5)(危)',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '月影墓地(1，3)(危)',
                'label' => '下:月影墓地(1，3)(危)',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 722,
                'name' => '【双翅飞虎】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '月影墓地(1，5)(危)',
        'desc' => '飘荡着无数的灵妖。',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '月影墓地(1，4)(危)',
                'label' => '下:月影墓地(1，4)(危)',
                'dty' => 1,
            ),
        ),
    ),
);

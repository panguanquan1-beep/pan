<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '小遗迹(1,1)',
        'desc' => '小遗迹(1,1)往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '小遗迹(1,2)',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '小遗迹(1,2)',
        'desc' => '小遗迹(1,2)往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '小遗迹(1,1)',
                'dty' => 0,
            ),
            'right' => array(
                'name' => '小遗迹(1,3)',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '小遗迹(1,3)',
        'desc' => '小遗迹(1,3)往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '小遗迹(1,2)',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '小遗迹(1,4)',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '小遗迹(1,4)',
        'desc' => '这里便是通向遗迹的大门了',
        'exits' => array(
            'left' => array(
                'name' => '小遗迹(1,3)',
                'dty' => 2,
            ),
        ),
    ),
    array(
        'name' => '【遗迹废墟】',
        'desc' => '一片废墟不知通向哪里？',
    ),
);

<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '开封广场',
        'desc' => '开封广场往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '通天塔',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '水陆大会',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30200,
                'name' => '马车夫(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '通天塔',
        'desc' => '通天塔往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '开封广场',
                'dty' => 0,
            ),
            'in' => array(
                'name' => '进入通天塔',
                'label' => '进入通天塔',
                'dtx' => 143,
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 1257,
                'name' => '接引仙子(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '水陆大会',
        'desc' => '水陆大会往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '房屋管理所',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '恶魔广场',
                'dty' => 3,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '开封广场',
                'dty' => 0,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30202,
                'name' => '【神龙祭台】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30203,
                'name' => '恶魔广场指南',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30204,
                'name' => '恶魔管理员（恶魔传送/仙魂装备升级）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '恶魔广场',
        'desc' => '恶魔广场往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '水陆大会',
                'dty' => 2,
            ),
        ),
    ),
    array(
        'name' => '房屋管理所',
        'desc' => '房屋管理所往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '水陆大会',
                'dty' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 635,
                'name' => '房屋管理员',
                'cmd' => 174,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

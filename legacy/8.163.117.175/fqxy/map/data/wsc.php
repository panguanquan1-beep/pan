<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '枉死门',
        'desc' => '区域坐标：【索命无常】（【观刑台】），【夜叉王】（【怨崖】），【鬼面判官】（【轻生狱】）',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'left' => array(
                'name' => '枉死道',
                'dty' => 2,
            ),
            'right' => array(
                'name' => '望乡台',
                'dty' => 18,
                'dtx' => 22,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '枉死道',
        'desc' => '枉死道往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'left' => array(
                'name' => '枉死道',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '枉死门',
                'dty' => 0,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '枉死道',
        'desc' => '枉死道往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'left' => array(
                'name' => '祭天坛',
                'dty' => 3,
            ),
            'right' => array(
                'name' => '枉死道',
                'label' => '右:枉死道',
                'dty' => 1,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '冤魂谷',
                'dty' => 10,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '祭天坛',
        'desc' => '祭天坛往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'up' => array(
                'name' => '背阴山',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '提查司',
                'dty' => 4,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '枉死道',
                'dty' => 2,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '提查司',
        'desc' => '提查司往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'left' => array(
                'name' => '轻生狱',
                'dty' => 5,
            ),
            'right' => array(
                'name' => '祭天坛',
                'dty' => 3,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '观刑台',
                'dty' => 12,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '轻生狱',
        'desc' => '轻生狱往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'right' => array(
                'name' => '提查司',
                'dty' => 4,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 990002,
                'name' => '【返回枉死门】',
                'cmd' => 20,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '背阴山',
        'desc' => '背阴山往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'up' => array(
                'name' => '背阴山',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '祭天坛',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '背阴山',
        'desc' => '背阴山往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'down' => array(
                'name' => '背阴山',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '背阴山',
                'dty' => 8,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '背阴山',
        'desc' => '背阴山往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'down' => array(
                'name' => '怨崖',
                'dty' => 9,
            ),
            'right' => array(
                'name' => '背阴山',
                'dty' => 7,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '怨崖',
        'desc' => '怨崖往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'up' => array(
                'name' => '背阴山',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '提查司',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '冤魂谷',
        'desc' => '冤魂谷往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'up' => array(
                'name' => '枉死道',
                'dty' => 2,
            ),
            'left' => array(
                'name' => '报冤台',
                'dty' => 11,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '报冤台',
        'desc' => '报冤台往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'left' => array(
                'name' => '观刑台',
                'dty' => 12,
            ),
            'right' => array(
                'name' => '冤魂谷',
                'dty' => 10,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '观刑台',
        'desc' => '观刑台往哪里走呢？',
        'gw' => './gw/wsc.php',
        'exits' => array(
            'up' => array(
                'name' => '提查司',
                'dty' => 4,
            ),
            'right' => array(
                'name' => '报冤台',
                'dty' => 11,
                'seq' => 1,
            ),
        ),
    ),
);

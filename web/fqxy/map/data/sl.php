<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '松树林(4，4)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '松树林(4，3)',
                'dty' => 7,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(3，4)',
                'dty' => 1,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '松树林(3，4)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'down' => array(
                'name' => '松树林(3，3)',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '松树林(2，4)',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(4，4)',
                'dty' => 0,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '松树林(2，4)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'down' => array(
                'name' => '松树林(2，3)',
                'dty' => 5,
            ),
            'left' => array(
                'name' => '松树林(1，4)',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(3，4)',
                'dty' => 1,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '松树林(1，4)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'down' => array(
                'name' => '松树林(1，3)',
                'dty' => 4,
            ),
            'right' => array(
                'name' => '松树林(2，4)',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '松树林(1，3)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(1，4)',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '松树林(1，2)',
                'dty' => 11,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(2，3)',
                'dty' => 5,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30422,
                'name' => '鹿蹄印～',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30423,
                'name' => '被夹住的雄鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(2，3)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'include_before' => 'rwmap/sl5.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(2，4)',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '松树林(2，2)',
                'dty' => 10,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(1，3)',
                'dty' => 4,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '方寸山下',
                'dty' => 14,
                'dtx' => 10,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30426,
                'name' => '捕兽夹',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30424,
                'name' => '受惊的雄鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30270,
                'name' => '？捡起银杏果',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(3，3)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(3，4)',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '松树林(3，2)',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(2，3)',
                'dty' => 5,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '松树林(4，3)',
                'dty' => 7,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '松树林(4，3)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(4，4)',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '松树林(4，2)',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(3，3)',
                'dty' => 6,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '松树林(4，2)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(4，3)',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '松树林(4，1)',
                'dty' => 15,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(3，2)',
                'dty' => 9,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '松树林(3，2)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'include_before' => 'rwmap/sl9.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(3，3)',
                'dty' => 6,
            ),
            'down' => array(
                'name' => '松树林(3，1)',
                'dty' => 14,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(2，2)',
                'dty' => 10,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '松树林(4，2)',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '松树林(2，2)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'include_before' => 'rwmap/sl10.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(2，3)',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '松树林(2，1)',
                'dty' => 13,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(1，2)',
                'dty' => 11,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '松树林(3，2)',
                'dty' => 9,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30425,
                'name' => '受惊的雄鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(1，2)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(1，3)',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '松树林(1，1)',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(2，2)',
                'dty' => 10,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30421,
                'name' => '雄鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(1，1)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(1，2)',
                'dty' => 11,
            ),
            'right' => array(
                'name' => '松树林(2，1)',
                'dty' => 13,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '松树林(2，1)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'include_before' => 'rwmap/sl13.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(2，2)',
                'dty' => 10,
            ),
            'left' => array(
                'name' => '松树林(1，1)',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(3，1)',
                'dty' => 14,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '松树林(3，1)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'include_before' => 'rwmap/sl14.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(3，2)',
                'dty' => 9,
            ),
            'left' => array(
                'name' => '松树林(2，1)',
                'dty' => 13,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(4，1)',
                'dty' => 15,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '松树林(4，1)',
        'desc' => '松林之中非常的暗，光线全被树枝挡住．',
        'gw' => './gw/sl.php',
        'include_before' => './rwmap/sl15.php',
        'exits' => array(
            'up' => array(
                'name' => '松树林(4，2)',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '松树林(3，1)',
                'dty' => 14,
                'seq' => 1,
            ),
        ),
    ),
);

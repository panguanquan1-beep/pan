<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '稻田(2,1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '稻田(2,2)',
                'label' => '上:稻田(2,2)',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '土路',
                'label' => '下:土路',
                'dty' => 11,
                'dtx' => 21,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '稻田(1,1)',
                'label' => '左:稻田(1,1)',
                'dty' => 2,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '稻田(2,2)(危)',
        'body' => array(
            array(
                'n' => 1,
                'sp' => 1,
            ),
            array(
                'n' => 2,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '稻田(2,3)',
                'label' => '上:稻田(2,3)',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '稻田(2,1)',
                'label' => '下:稻田(2,1)',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '稻田(1,2)',
                'label' => '左:稻田(1,2)',
                'dty' => 3,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '稻田(1,1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '稻田(1,2)',
                'label' => '上:稻田(1,2)',
                'dty' => 3,
            ),
            'right' => array(
                'name' => '稻田(2,1)',
                'label' => '右:稻田(2,1)',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '稻田(1,2)(危)',
        'body' => array(
            array(
                'n' => 1,
                'sp' => 1,
            ),
            array(
                'n' => 2,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '稻田(1,3)',
                'label' => '上:稻田(1,3)',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '稻田(1,1)',
                'label' => '下:稻田(1,1)',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '稻田(2,2)',
                'label' => '右:稻田(2,2)',
                'dty' => 1,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '稻田(2,3)(危)',
        'body' => array(
            array(
                'n' => 1,
                'sp' => 1,
            ),
            array(
                'n' => 2,
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '稻田(2,2)',
                'label' => '下:稻田(2,2)',
                'dty' => 1,
            ),
            'left' => array(
                'name' => '稻田(1,3)',
                'label' => '左:稻田(1,3)',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30274,
                'name' => '蟋蟀',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '稻田(1,3)(危)',
        'exits' => array(
            'down' => array(
                'name' => '稻田(1,2)',
                'label' => '下:稻田(1,2)',
                'dty' => 3,
            ),
            'right' => array(
                'name' => '稻田(2,3)',
                'label' => '右:稻田(2,3)',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30277,
                'name' => '老牛',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30278,
                'name' => '农夫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

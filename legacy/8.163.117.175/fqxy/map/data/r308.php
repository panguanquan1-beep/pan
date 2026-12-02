<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '泾水滨(危)',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                'n' => 2,
            ),
            array(
                'n' => 3,
            ),
            array(
                't' => '发现新区域',
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '泾水滨',
                'label' => '左:泾水滨',
                'dty' => 150,
                'dtx' => 1,
            ),
            'x1' => array(
                'name' => '进入泾水河底',
                'label' => '进入泾水河底',
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30147,
                'name' => '【虾米】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30148,
                'name' => '【水母】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30149,
                'name' => '【泾水大螃蟹】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

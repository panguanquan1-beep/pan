<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '休息室(危)',
        'exits' => array(
            'down' => array(
                'name' => '罗汉果林',
                'label' => '下:罗汉果林',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '小院',
                'label' => '右:小院',
                'dty' => 1,
                'dtx' => 13,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 133,
                'name' => '僧人',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 133,
                'name' => '僧人',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '罗汉果林(危)',
        'exits' => array(
            'up' => array(
                'name' => '休息室',
                'label' => '上:休息室',
                'dty' => 0,
            ),
        ),
    ),
);

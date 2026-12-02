<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '试练之地',
        'desc' => '从这里可以进入试练之塔进行挑战！',
        'body' => array(
            array(
                't' => '发现新区域',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '长安武馆',
                'label' => '下:长安武馆',
                'dty' => 131,
                'dtx' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30087,
                'name' => '【试炼之塔】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

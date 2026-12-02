<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '关帝庙(危)',
        'exits' => array(
            'down' => array(
                'name' => '嘉峪关',
                'label' => '下:嘉峪关',
                'dty' => 109,
                'dtx' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30067,
                'name' => '财神赐福',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30068,
                'name' => '武圣-关羽（奖励兑换）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

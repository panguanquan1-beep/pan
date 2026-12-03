<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '方寸山校场(危)',
        'exits' => array(
            'up' => array(
                'name' => '枫林',
                'label' => '上:枫林',
                'dty' => 1,
            ),
            'left' => array(
                'name' => '讲经堂',
                'label' => '左:讲经堂',
                'dty' => 3,
                'dtx' => 10,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '枫林(危)',
        'exits' => array(
            'down' => array(
                'name' => '方寸山校场',
                'label' => '下:方寸山校场',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30269,
                'name' => '枫树',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30269,
                'name' => '枫树',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30269,
                'name' => '枫树',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

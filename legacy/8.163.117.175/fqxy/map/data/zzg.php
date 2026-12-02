<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '朱紫广场',
        'desc' => '朱紫广场你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
            array(
                'n' => 2,
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '天阳街',
                'label' => '右:天阳街',
                'dty' => 27,
                'dtx' => 30,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31137,
                'name' => '骆驼客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 31138,
                'name' => '马倌（传送）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '玉圣宫(危)',
        'desc' => '玉圣宫你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '金圣宫',
                'label' => '右:金圣宫',
                'dty' => 3,
                'dtx' => 30,
            ),
        ),
    ),
);

<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '偏厅',
        'desc' => '靠窗是张火炕，上面垫着皮褥子。',
        'exits' => array(
            'right' => array(
                'name' => '正厅',
                'label' => '右:正厅',
                'dty' => 2,
                'dtx' => 21,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30288,
                'name' => '高婆',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30283,
                'name' => '小丫环',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

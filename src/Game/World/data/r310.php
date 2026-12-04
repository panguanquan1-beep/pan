<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '卧房',
        'desc' => '总管和夫人的卧室。',
        'exits' => array(
            'right' => array(
                'name' => '后院',
                'label' => '右:后院',
                'dty' => 40,
                'dtx' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30156,
                'name' => '小丫鬟',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

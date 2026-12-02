<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '洗衣房',
        'desc' => '地下到处流着脏水，一个老妈子正洗衣服。',
        'exits' => array(
            'left' => array(
                'name' => '后院',
                'label' => '左:后院',
                'dty' => 3,
                'dtx' => 21,
            ),
            'up' => array(
                'name' => '【过道】',
                'label' => '上:【过道】',
                'dty' => 7,
                'dtx' => 416,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30289,
                'name' => '老妈子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

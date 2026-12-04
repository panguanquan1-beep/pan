<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '国家名人堂',
        'desc' => '国家名人堂你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '国家大厅',
                'label' => '下:国家大厅',
                'dty' => 35,
                'dtx' => 1,
            ),
            'left' => array(
                'name' => '国家水池',
                'label' => '左:国家水池',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '国家广场',
        'desc' => '国家广场你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '国家大厅',
                'label' => '上:国家大厅',
                'dty' => 35,
                'dtx' => 1,
            ),
        ),
    ),
    array(
        'name' => '国家水池',
        'desc' => '国家水池你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '国家名人堂',
                'label' => '右:国家名人堂',
                'dty' => 0,
            ),
        ),
    ),
);

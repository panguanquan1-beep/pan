<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '乐女所(1，1)(危)',
        'desc' => '这里是看管培训乐女的地方！',
    ),
    array(
        'name' => '彩楼大道',
        'desc' => '彩楼大道你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '朝门',
                'label' => '上:朝门',
                'dty' => 8,
                'dtx' => 60,
            ),
            'down' => array(
                'name' => '彩楼广场',
                'label' => '下:彩楼广场',
                'dty' => 0,
                'dtx' => 65,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '教坊司',
                'label' => '左:教坊司',
                'dty' => 2,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '光禄寺',
                'label' => '右:光禄寺',
                'dty' => 22,
                'dtx' => 65,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '教坊司',
        'desc' => '教坊司你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '乐女所(1，1)(危)',
                'label' => '上:乐女所(1，1)(危)',
                'dty' => 0,
            ),
            'right' => array(
                'name' => '彩楼大道',
                'label' => '右:彩楼大道',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '钦天监',
        'desc' => '钦天监你要往哪儿走？',
    ),
);

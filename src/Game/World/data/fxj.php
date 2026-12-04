<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '上官府邸',
        'desc' => '上官府邸你要往哪儿走？',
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
        ),
        'exits' => array(
            'up' => array(
                'name' => '硕德堂',
                'label' => '上:硕德堂',
                'dty' => 8,
                'dtx' => 62,
            ),
            'down' => array(
                'name' => '施恩堂',
                'label' => '下:施恩堂',
                'dty' => 9,
                'dtx' => 62,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '郡候府衙',
                'label' => '左:郡候府衙',
                'dty' => 4,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '吊桥',
        'desc' => '吊桥你要往哪儿走？',
    ),
    array(
        'name' => '巷道',
        'desc' => '巷道你要往哪儿走？',
    ),
    array(
        'name' => '斋饭客栈',
        'desc' => '斋饭客栈你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '阁楼',
                'label' => '上:阁楼',
                'dty' => 43,
                'dtx' => 1,
            ),
        ),
    ),
    array(
        'name' => '郡候府衙',
        'desc' => '郡候府衙你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '上官府邸',
                'label' => '右:上官府邸',
                'dty' => 0,
            ),
        ),
    ),
);

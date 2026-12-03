<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '城外官道(危)',
        'desc' => '城外官道你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '女儿国南门(危)',
                'label' => '上:女儿国南门(危)',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '小道',
                'label' => '下:小道',
                'dty' => 15,
                'dtx' => 61,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '女儿国南门(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '正南街(危)',
                'label' => '上:正南街(危)',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '城外官道(危)',
                'label' => '下:城外官道(危)',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '招亲擂台',
        'desc' => '红色的擂台，大鼓擂得震天响！',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '桑花街北(危)',
                'label' => '右:桑花街北(危)',
                'dty' => 5,
            ),
        ),
    ),
    array(
        'name' => '无名山庄',
        'desc' => '金兜山脚下的一处山庄',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '院门',
                'label' => '上:院门',
                'dty' => 28,
                'dtx' => 28,
            ),
        ),
    ),
    array(
        'name' => '桑花街东(危)',
        'desc' => '拍卖市场',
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
                'name' => '醉仙阁',
                'label' => '上:醉仙阁',
                'dty' => 20,
                'dtx' => 28,
            ),
            'down' => array(
                'name' => '奇珍阁',
                'label' => '下:奇珍阁',
                'dty' => 21,
                'dtx' => 28,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '聚英广场',
                'label' => '左:聚英广场',
                'dty' => 8,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '桑花街北(危)',
        'desc' => '拍卖市场',
        'body' => array(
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
            'down' => array(
                'name' => '聚英广场',
                'label' => '下:聚英广场',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '招亲擂台',
                'label' => '左:招亲擂台',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '虞美人',
                'label' => '右:虞美人',
                'dty' => 9,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '桑花街西',
        'desc' => '桑花街西你要往哪儿走？',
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
                'name' => '回春堂',
                'label' => '上:回春堂',
                'dty' => 23,
                'dtx' => 28,
            ),
            'right' => array(
                'name' => '聚英广场',
                'label' => '右:聚英广场',
                'dty' => 8,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '正南街(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '聚英广场',
                'label' => '上:聚英广场',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '女儿国南门(危)',
                'label' => '下:女儿国南门(危)',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '聚英广场',
        'body' => array(
            array(
                'n' => 1,
            ),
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
            array(
                'n' => 2,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '桑花街北(危)',
                'label' => '上:桑花街北(危)',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '正南街(危)',
                'label' => '下:正南街(危)',
                'dty' => 7,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '桑花街西',
                'label' => '左:桑花街西',
                'dty' => 6,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '桑花街东(危)',
                'label' => '右:桑花街东(危)',
                'dty' => 4,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 37,
                'name' => '水果贩子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 31135,
                'name' => '迎宾礼官（传送）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '虞美人',
        'desc' => '虞美人你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '桑花街北(危)',
                'label' => '左:桑花街北(危)',
                'dty' => 5,
            ),
        ),
    ),
);

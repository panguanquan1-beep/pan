<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '北城门',
        'desc' => '一座高大的城墙耸立于前者。',
        'body' => array(
            array(
                'n' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30003,
                'name' => '〖活动〗怪物猎人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '后山(危)',
        'desc' => '花果山后山中的一小块平地。',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '后山小路',
                'label' => '上:后山小路',
                'dty' => 38,
                'dtx' => 24,
            ),
        ),
    ),
    array(
        'name' => '当铺(危)',
        'desc' => '当铺你要往哪儿走？',
    ),
    array(
        'name' => '教练场',
        'desc' => '教练场你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '武馆大门(危)',
                'label' => '右:武馆大门(危)',
                'dty' => 4,
            ),
        ),
    ),
    array(
        'name' => '武馆大门(危)',
        'desc' => '武馆大门你要往哪儿走？',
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
                'name' => '傲来广场',
                'label' => '上:傲来广场',
                'dty' => 0,
                'dtx' => 24,
            ),
            'down' => array(
                'name' => '客房(危)',
                'label' => '下:客房(危)',
                'dty' => 141,
                'dtx' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '教练场',
                'label' => '左:教练场',
                'dty' => 3,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '求雨祭坛',
        'desc' => '求雨祭坛你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '道场',
                'label' => '下:道场',
                'dty' => 3,
                'dtx' => 62,
            ),
        ),
    ),
    array(
        'name' => '花果山(危)',
        'desc' => '花果山你要往哪儿走？',
    ),
    array(
        'name' => '西海岸(危)',
        'desc' => '西海岸你要往哪儿走？',
    ),
);

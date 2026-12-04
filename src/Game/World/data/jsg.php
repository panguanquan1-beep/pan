<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '五色琉璃塔',
        'desc' => '五色琉璃塔你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '金光寺',
                'label' => '上:金光寺',
                'dty' => 7,
                'dtx' => 29,
            ),
        ),
    ),
    array(
        'name' => '永福商行',
        'desc' => '永福商行你要往哪儿走？',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                'n' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '【朱雀居】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30071,
                'name' => '卖东西',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '焚尸岗(危)',
        'desc' => '焚尸岗你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '月影墓地(1，3)(危)',
                'label' => '左:月影墓地(1，3)(危)',
                'dty' => 0,
                'dtx' => 403,
            ),
        ),
    ),
    array(
        'name' => '西门外',
        'desc' => '西门外你要往哪儿走？',
    ),
    array(
        'name' => '金光广场',
        'desc' => '金光广场你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'left',
            ),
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
            'up' => array(
                'name' => '鹤年堂',
                'label' => '上:鹤年堂',
                'dty' => 5,
            ),
            'left' => array(
                'name' => '太和街',
                'label' => '左:太和街',
                'dty' => 10,
                'dtx' => 29,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '金光道',
                'label' => '右:金光道',
                'dty' => 4,
                'dtx' => 29,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31136,
                'name' => '车夫（传送）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 31137,
                'name' => '骆驼客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '鹤年堂',
        'desc' => '鹤年堂你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '金光广场',
                'label' => '下:金光广场',
                'dty' => 4,
            ),
        ),
    ),
);

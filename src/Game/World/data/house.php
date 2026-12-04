<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '会客大厅',
        'desc' => '这是主人用来会客的大厅！',
        'exits' => array(
            'up' => array(
                'name' => '珠宝阁',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '演武厅',
                'dty' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '管家房',
                'dty' => 3,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '大宴会厅',
                'dty' => 4,
                'seq' => 3,
            ),
            'out' => array(
                'name' => '进入开封广场',
                'label' => '进入开封广场',
                'dty' => 0,
                'dtx' => 70,
                'seq' => 4,
            ),
        ),
    ),
    array(
        'name' => '珠宝阁',
        'desc' => '这里是住宅的珠宝阁。',
        'exits' => array(
            'down' => array(
                'name' => '会客大厅',
                'dty' => 0,
            ),
            'right' => array(
                'name' => '钓鱼阁',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '演武厅',
        'desc' => '这里是住宅的演武厅。',
        'exits' => array(
            'up' => array(
                'name' => '会客大厅',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '主人房',
                'dty' => 6,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '炼丹室',
                'dty' => 8,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '管家房',
        'desc' => '管家在这里为主人打理住宅事务。',
        'exits' => array(
            'up' => array(
                'name' => '会客大厅',
                'dty' => 0,
            ),
            'right' => array(
                'name' => '房屋仓库',
                'dty' => 7,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 990001,
                'name' => '管家',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '大宴会厅',
        'desc' => '这里是住宅的大宴会厅。',
        'exits' => array(
            'left' => array(
                'name' => '会客大厅',
                'dty' => 0,
            ),
            'up' => array(
                'name' => '书房',
                'dty' => 9,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '钓鱼阁',
        'desc' => '这里是住宅的钓鱼阁。',
        'exits' => array(
            'left' => array(
                'name' => '珠宝阁',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '主人房',
        'desc' => '这里是住宅主人的私人房间。',
        'exits' => array(
            'up' => array(
                'name' => '演武厅',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '浴室',
                'dty' => 10,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '房屋仓库',
        'desc' => '这里存放住宅中的物品。',
        'exits' => array(
            'left' => array(
                'name' => '管家房',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '炼丹室',
        'desc' => '这里是住宅的炼丹室。',
        'exits' => array(
            'right' => array(
                'name' => '演武厅',
                'dty' => 2,
            ),
        ),
    ),
    array(
        'name' => '书房',
        'desc' => '这里是住宅的书房。',
        'exits' => array(
            'down' => array(
                'name' => '大宴会厅',
                'dty' => 4,
            ),
        ),
    ),
    array(
        'name' => '浴室',
        'desc' => '这里是住宅的浴室。',
        'exits' => array(
            'up' => array(
                'name' => '主人房',
                'dty' => 6,
            ),
        ),
    ),
);

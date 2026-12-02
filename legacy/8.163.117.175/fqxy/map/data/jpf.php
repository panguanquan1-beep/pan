<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '东关厢',
        'desc' => '这壁厢，毂辘辘香车辇过。',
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
                'name' => '茶坊',
                'label' => '上:茶坊',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '酒肆',
                'label' => '下:酒肆',
                'dty' => 12,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '金灯广场',
                'label' => '左:金灯广场',
                'dty' => 0,
                'dtx' => 64,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '后堂',
        'desc' => '后堂你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '太守府',
                'label' => '下:太守府',
                'dty' => 2,
            ),
        ),
    ),
    array(
        'name' => '太守府',
        'desc' => '太守的府邸。',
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
                'name' => '后堂',
                'label' => '上:后堂',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '硕德堂',
                'label' => '右:硕德堂',
                'dty' => 8,
                'dtx' => 62,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '油坊',
        'desc' => '这里飘满了油香~',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '西关厢',
                'label' => '上:西关厢',
                'dty' => 9,
            ),
        ),
    ),
    array(
        'name' => '米市',
        'desc' => '买米的人可真不少呢。',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '西关厢',
                'label' => '下:西关厢',
                'dty' => 9,
            ),
        ),
    ),
    array(
        'name' => '红妆楼',
        'desc' => '红妆楼内美女众多，倚着栏，隔着帘，并着肩，携着手，双双美女贪欢。',
    ),
    array(
        'name' => '绿水阁',
        'desc' => '绿水阁中，男男女女，闹吵吵，锦簇簇，醉醺醺，笑呵呵，对对游人戏彩。',
    ),
    array(
        'name' => '茶坊',
        'desc' => '来往喝茶的人可不少。',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '东关厢',
                'label' => '下:东关厢',
                'dty' => 0,
            ),
        ),
    ),
    array(
        'name' => '药房',
        'desc' => '药房你要往哪儿走？',
    ),
    array(
        'name' => '西关厢',
        'desc' => '那壁厢，索琅琅玉韂飞来。',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '米市',
                'label' => '上:米市',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '油坊',
                'label' => '下:油坊',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '金灯广场',
                'label' => '右:金灯广场',
                'dty' => 0,
                'dtx' => 64,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '西郊(危)',
        'desc' => '西郊你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '造灯坊(危)',
                'label' => '上:造灯坊(危)',
                'dty' => 11,
            ),
        ),
    ),
    array(
        'name' => '造灯坊(危)',
        'desc' => '造灯坊你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '西郊(危)',
                'label' => '下:西郊(危)',
                'dty' => 10,
            ),
        ),
    ),
    array(
        'name' => '酒肆',
        'desc' => '喝酒的人比喝茶的人还要多呢。',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '东关厢',
                'label' => '上:东关厢',
                'dty' => 0,
            ),
        ),
    ),
    array(
        'name' => '金灯塔(危)',
        'desc' => '金灯塔你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '金灯桥',
                'label' => '左:金灯桥',
                'dty' => 14,
            ),
        ),
    ),
    array(
        'name' => '金灯桥',
        'desc' => '桥上虾儿灯、鳖儿灯，棚前高弄；羊儿灯、兔儿灯，檐下精神。',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '金灯塔(危)',
                'label' => '右:金灯塔(危)',
                'dty' => 13,
            ),
        ),
    ),
);

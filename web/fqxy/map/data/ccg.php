<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '中心广场',
        'desc' => '中心广场往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '街市',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '街市',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '西街',
                'dty' => 12,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '东街',
                'dty' => 24,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31144,
                'name' => '驿站官员（传送）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '街市',
        'desc' => '街市往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '皇宫',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '中心广场',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '皇宫',
        'desc' => '皇宫往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '坛场',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '街市',
                'dty' => 8,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '坛场',
        'desc' => '坛场往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '金銮殿',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '皇宫',
                'dty' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '五凤楼',
                'dty' => 7,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '金銮殿',
        'desc' => '金銮殿往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '后宫',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '坛场',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '内阁',
                'dty' => 6,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '后宫',
        'desc' => '后宫往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '金銮殿',
                'dty' => 4,
            ),
        ),
    ),
    array(
        'name' => '内阁',
        'desc' => '内阁往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '金銮殿',
                'dty' => 4,
            ),
        ),
    ),
    array(
        'name' => '五凤楼',
        'desc' => '五凤楼往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '坛场',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '街市',
        'desc' => '街市往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '中心广场',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '城南门',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '银庄',
                'dty' => 11,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '智渊寺',
                'dty' => 10,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '城南门',
        'desc' => '城南门往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '街市',
                'dty' => 8,
            ),
        ),
    ),
    array(
        'name' => '智渊寺',
        'desc' => '智渊寺往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '街市',
                'dty' => 8,
            ),
            'right' => array(
                'name' => '【智渊寺】',
                'dty' => 10,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '银庄',
        'desc' => '银庄往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '街市',
                'dty' => 8,
            ),
        ),
    ),
    array(
        'name' => '西街',
        'desc' => '西街往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '杂货铺',
                'dty' => 22,
            ),
            'down' => array(
                'name' => '药店',
                'dty' => 23,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '西城门',
                'dty' => 13,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '中心广场',
                'dty' => 0,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '西城门',
        'desc' => '西城门往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '陈家庄',
                'dty' => 14,
            ),
            'right' => array(
                'name' => '西街',
                'dty' => 12,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '陈家庄',
        'desc' => '陈家庄往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '大院',
                'dty' => 15,
            ),
            'down' => array(
                'name' => '渡口',
                'dty' => 19,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '祠堂',
                'dty' => 16,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '西城门',
                'dty' => 13,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '大院',
        'desc' => '大院往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '陈家庄',
                'dty' => 14,
            ),
        ),
    ),
    array(
        'name' => '祠堂',
        'desc' => '祠堂往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '灵感厅',
                'dty' => 17,
            ),
            'right' => array(
                'name' => '陈家庄',
                'dty' => 14,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '灵感厅',
        'desc' => '灵感厅往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '灵感室',
                'dty' => 18,
            ),
            'right' => array(
                'name' => '祠堂',
                'dty' => 16,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '灵感室',
        'desc' => '灵感室往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '灵感厅',
                'dty' => 17,
            ),
        ),
    ),
    array(
        'name' => '渡口',
        'desc' => '渡口往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '陈家庄',
                'dty' => 14,
            ),
            'down' => array(
                'name' => '民居',
                'dty' => 21,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '通天河',
                'dty' => 20,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '通天河',
        'desc' => '通天河往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '渡口',
                'dty' => 19,
            ),
        ),
    ),
    array(
        'name' => '民居',
        'desc' => '民居往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '渡口',
                'dty' => 19,
            ),
        ),
    ),
    array(
        'name' => '杂货铺',
        'desc' => '杂货铺往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '西街',
                'dty' => 12,
            ),
        ),
    ),
    array(
        'name' => '药店',
        'desc' => '药店往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '西街',
                'dty' => 12,
            ),
        ),
    ),
    array(
        'name' => '东街',
        'desc' => '东街往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '铁匠铺',
                'dty' => 25,
            ),
            'down' => array(
                'name' => '天香楼',
                'dty' => 26,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '中心广场',
                'dty' => 0,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '三清观',
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '铁匠铺',
        'desc' => '铁匠铺往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '东街',
                'dty' => 24,
            ),
        ),
    ),
    array(
        'name' => '天香楼',
        'desc' => '天香楼往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '东街',
                'dty' => 24,
            ),
        ),
    ),
);

<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '奈何桥',
        'desc' => '奈何桥往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '阴阳界',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '黄泉道',
                'dty' => 21,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '阴阳界',
        'desc' => '阴阳界往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '鬼门关',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '奈何桥',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '引魂司',
                'dty' => 20,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '引魄司',
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '鬼门关',
        'desc' => '鬼门关往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '奉祭场',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '阴阳界',
                'dty' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '望乡台',
                'dty' => 18,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '孽镜台',
                'dty' => 17,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31143,
                'name' => '推磨鬼（传送）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '奉祭场',
        'desc' => '奉祭场往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '阎罗殿',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '鬼门关',
                'dty' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '轮回司',
                'dty' => 6,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '寂灭司',
                'dty' => 16,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '阎罗殿',
        'include_before' => 'Quest/df4.php',
        'exits' => array(
            'up' => array(
                'name' => '翠云宫',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '奉祭场',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '翠云宫',
        'exits' => array(
            'down' => array(
                'name' => '阎罗殿',
                'dty' => 4,
            ),
        ),
    ),
    array(
        'name' => '轮回司',
        'exits' => array(
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
            ),
            'right' => array(
                'name' => '奉祭场',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '剪刀地狱',
                'dtx' => 423,
                'dty' => 0,
            ),
            'down' => array(
                'name' => '拔舌地狱',
                'dtx' => 422,
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '轮回司',
                'dty' => 6,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '孽镜地狱(1,1)',
            ),
            'down' => array(
                'name' => '铁树地狱(1,6)',
                'dtx' => 424,
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '铜柱地狱(1,1)',
            ),
            'down' => array(
                'name' => '蒸笼地狱(1,6)',
                'dtx' => 425,
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '冰山地狱(1,1)',
            ),
            'down' => array(
                'name' => '刀山地狱(1,6)',
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '牛坑地狱(1,1)',
            ),
            'down' => array(
                'name' => '油锅地狱(1,6)',
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '舂臼地狱(1,1)',
            ),
            'down' => array(
                'name' => '石压地狱(1,6)',
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '枉死地狱',
            ),
            'down' => array(
                'name' => '血池地狱',
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '火山地狱',
            ),
            'down' => array(
                'name' => '磔刑地狱',
                'seq' => 1,
            ),
            'left' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '生死河',
        'desc' => '生死河往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '刀锯地狱',
            ),
            'down' => array(
                'name' => '石磨地狱',
                'seq' => 1,
            ),
            'right' => array(
                'name' => '生死河',
                'dty' => 15,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '寂灭司',
        'desc' => '寂灭司往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '奉祭场',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '孽镜台',
        'desc' => '孽镜台往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '鬼门关',
                'dty' => 2,
            ),
        ),
    ),
    array(
        'name' => '望乡台',
        'desc' => '望乡台往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '鬼门关',
                'dty' => 2,
            ),
        ),
    ),
    array(
        'name' => '引魂司',
        'desc' => '引魂司往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '阴阳界',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '引魂司',
        'desc' => '引魂司往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '阴阳界',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '黄泉道',
        'desc' => '黄泉道往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '奈何桥',
                'dty' => 0,
            ),
            'left' => array(
                'name' => '孤坟堆',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '黄泉大道',
        'desc' => '黄泉大道往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '黄泉大道',
                'dty' => 23,
            ),
        ),
    ),
    array(
        'name' => '黄泉大道',
        'desc' => '黄泉大道往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '黄泉大道',
                'dty' => 23,
            ),
        ),
    ),
);

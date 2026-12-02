<?php
/** 由 GM 地图编辑管理保存 */
return array(
    0 => array(
        'name' => '高家大门',
        'desc' => '这里便是高家的大门口。',
        'include_before' => 'rwmap/gjz0.php',
        'exits' => array(
            'up' => array(
                'name' => '正院',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '街道',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '土路',
                'dty' => 11,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30434,
                'name' => '被救少女们',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    1 => array(
        'name' => '正院',
        'desc' => '正院往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '正厅',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '高家大门',
                'dty' => 21,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '帐房',
                'dty' => 7,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '偏房',
                'dty' => 6,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30281,
                'name' => '家丁总管',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30036,
                'name' => '家丁',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    2 => array(
        'name' => '正厅',
        'desc' => '正厅往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '后院',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '正院',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30282,
                'name' => '庄主高员外',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30283,
                'name' => '小丫环',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30283,
                'name' => '小丫环',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    3 => array(
        'name' => '后院',
        'desc' => '后院往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '闺阁',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '正厅',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '花园',
                'dty' => 5,
                'seq' => 2,
            ),
        ),
    ),
    4 => array(
        'name' => '闺阁',
        'desc' => '室内装饰典雅，家俱全是南方运来的竹器',
        'exits' => array(
            'down' => array(
                'name' => '后院',
                'dty' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30155,
                'name' => '侍女',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    5 => array(
        'name' => '花园',
        'desc' => '花园往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '后院',
                'dty' => 3,
            ),
        ),
    ),
    6 => array(
        'name' => '偏房',
        'desc' => '偏房往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '正院',
                'dty' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30036,
                'name' => '家丁',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30036,
                'name' => '家丁',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    7 => array(
        'name' => '帐房',
        'desc' => '帐房往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '正院',
                'dty' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30286,
                'name' => '老管家高正',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30287,
                'name' => '小伙计高才',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    8 => array(
        'name' => '街道',
        'desc' => '铁匠铺往哪里走呢？',
        'include_before' => 'rwmap/gjz8.php',
        'exits' => array(
            'up' => array(
                'name' => '高家大门',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '刘家布店',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '铁匠铺',
                'dty' => 10,
                'seq' => 2,
            ),
        ),
    ),
    9 => array(
        'name' => '刘家布店',
        'desc' => '这里的东西虽不高级，却符合当地人的口味',
        'exits' => array(
            'down' => array(
                'name' => '街道',
                'dty' => 22,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 223,
                'name' => '老板娘胖嫂',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    10 => array(
        'name' => '铁匠铺',
        'desc' => '这里的生意也特别的好',
        'exits' => array(
            'up' => array(
                'name' => '街道',
                'dty' => 22,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30275,
                'name' => '铁匠老李头',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30276,
                'name' => '小学徒',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30276,
                'name' => '小学徒',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    11 => array(
        'name' => '土路',
        'desc' => '人来人往的官道',
        'exits' => array(
            'left' => array(
                'name' => '官道',
                'dty' => 12,
            ),
            'right' => array(
                'name' => '高家大门',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30273,
                'name' => '农妇',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    12 => array(
        'name' => '官道',
        'desc' => '人来人往的官道',
        'exits' => array(
            'right' => array(
                'name' => '土路',
                'dty' => 11,
            ),
        ),
    ),
    20 => array(
        'name' => '街道',
        'desc' => '进到镇中人似乎多了些，也有些做小买卖的。',
        'exits' => array(
            'left' => array(
                'name' => '高家大门',
                'dty' => 21,
            ),
            'out' => array(
                'name' => '进入城南荒野',
                'label' => '进入城南荒野',
                'dty' => 0,
                'dtx' => 16,
                'seq' => 1,
            ),
        ),
    ),
    21 => array(
        'name' => '高家大门',
        'desc' => '这里便是高家的大门口。',
        'exits' => array(
            'up' => array(
                'name' => '正院',
                'dty' => 1,
            ),
            'left' => array(
                'name' => '街道',
                'dty' => 22,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '街道',
                'dty' => 20,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30437,
                'name' => '看门大爷老余头',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    22 => array(
        'name' => '街道',
        'desc' => '周围有一些店铺。',
        'exits' => array(
            'up' => array(
                'name' => '刘家布店',
                'dty' => 9,
            ),
            'down' => array(
                'name' => '铁匠铺',
                'dty' => 10,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '土路',
                'dty' => 23,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '高家大门',
                'dty' => 21,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 713,
                'name' => '教训酒鬼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 221,
                'name' => '酒鬼',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 222,
                'name' => '小乞丐',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    23 => array(
        'name' => '土路',
        'desc' => '周围是一片蹈田，一些农夫在田里耕种。',
        'exits' => array(
            'down' => array(
                'name' => '村口',
                'dty' => 24,
            ),
            'left' => array(
                'name' => '方寸山下',
                'dty' => 14,
                'dtx' => 10,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '街道',
                'dty' => 22,
                'seq' => 2,
            ),
        ),
    ),
    24 => array(
        'name' => '村口',
        'desc' => '几个小童在村旁的池塘中无忧无虑的玩着。',
        'exits' => array(
            'up' => array(
                'name' => '土路',
                'dty' => 23,
            ),
            'down' => array(
                'name' => '农舍',
                'dty' => 25,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30404,
                'name' => '霜儿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30400,
                'name' => '霜儿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 456,
                'name' => '村长吴文',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    25 => array(
        'name' => '农舍',
        'desc' => '一间宽敞的农舍，打扫的干干净净。',
        'exits' => array(
            'up' => array(
                'name' => '村口',
                'dty' => 24,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30402,
                'name' => '昏迷的少女',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30403,
                'name' => '村长吴文',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30406,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30404,
                'name' => '霜儿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30405,
                'name' => '你和晓月离开后',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

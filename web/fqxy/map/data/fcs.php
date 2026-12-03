<?php
/** 方寸山: 128 official 方寸山下 exits to 山门 / 松树林(2，3) / 土路. Other interiors kept; 山门/方寸山小院 labels follow official path. */
return array(
    0 => array(
        'name' => '山门',
        'desc' => '方寸山门往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '方寸山小院',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '方寸山下',
                'dty' => 14,
            ),
            'right' => array(
                'name' => '观景台',
                'dty' => 13,
            ),
        ),
    ),
    1 => array(
        'name' => '方寸山小院',
        'desc' => '小院往哪里走呢？',
        'include_before' => 'rwmap/fcs1.php',
        'exits' => array(
            'up' => array(
                'name' => '正院',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '山门',
                'dty' => 0,
            ),
            'left' => array(
                'name' => '厢房',
                'dty' => 12,
            ),
            'right' => array(
                'name' => '练功场',
                'dty' => 9,
            ),
        ),
    ),
    2 => array(
        'name' => '正院',
        'desc' => '正院往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '讲经堂',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '方寸山小院',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '后院',
                'dty' => 5,
            ),
        ),
    ),
    3 => array(
        'name' => '讲经堂',
        'desc' => '讲经堂往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '瑶台',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '正院',
                'dty' => 2,
            ),
        ),
    ),
    4 => array(
        'name' => '瑶台',
        'desc' => '瑶台往哪里走呢？',
        'include_before' => 'rwmap/fcs4.php',
        'exits' => array(
            'down' => array(
                'name' => '讲经堂',
                'dty' => 3,
            ),
        ),
    ),
    5 => array(
        'name' => '后院',
        'desc' => '后院往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '藏经楼',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '厢房',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '正院',
                'dty' => 2,
            ),
            'right' => array(
                'name' => '厨房',
                'dty' => 6,
            ),
        ),
    ),
    6 => array(
        'name' => '厨房',
        'desc' => '厨房往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '后院',
                'dty' => 5,
            ),
        ),
    ),
    7 => array(
        'name' => '藏经楼',
        'desc' => '藏经楼往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '后院',
                'dty' => 5,
            ),
        ),
    ),
    8 => array(
        'name' => '厢房',
        'desc' => '厢房往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '后院',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '练功场',
                'dty' => 9,
            ),
        ),
    ),
    9 => array(
        'name' => '练功场',
        'desc' => '练功场往哪里走呢？',
        'include_before' => 'rwmap/fcs9.php',
        'exits' => array(
            'up' => array(
                'name' => '厢房',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '卧室',
                'dty' => 11,
            ),
            'left' => array(
                'name' => '方寸山小院',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '练功房',
                'dty' => 10,
            ),
        ),
    ),
    10 => array(
        'name' => '练功房',
        'desc' => '练功房往哪里走呢？',
        'include_before' => 'rwmap/fcs10.php',
        'exits' => array(
            'left' => array(
                'name' => '练功场',
                'dty' => 9,
            ),
        ),
    ),
    11 => array(
        'name' => '卧室',
        'desc' => '卧室往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '练功场',
                'dty' => 9,
            ),
        ),
    ),
    12 => array(
        'name' => '厢房',
        'desc' => '厢房往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '方寸山小院',
                'dty' => 1,
            ),
        ),
    ),
    13 => array(
        'name' => '观景台',
        'desc' => '这里观看这座仙山，真个是如入梦境',
        'exits' => array(
            'left' => array(
                'name' => '山门',
                'dty' => 0,
            ),
        ),
    ),
    14 => array(
        'name' => '方寸山下',
        'desc' => '抬头望去，到了一座山下。',
        'include_before' => 'rwmap/fcs14.php',
        'exits' => array(
            'up' => array(
                'name' => '山门',
                'dty' => 0,
            ),
            'left' => array(
                'name' => '松树林(2，3)',
                'dtx' => 11,
                'dty' => 5,
            ),
            'right' => array(
                'name' => '土路',
                'dtx' => 21,
                'dty' => 23,
            ),
        ),
    ),
    15 => array(
        'name' => '松林',
        'desc' => '松林往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '松林(4,4)',
                'dty' => 15,
            ),
            'left' => array(
                'name' => '山洞',
                'dty' => 16,
            ),
            'right' => array(
                'name' => '方寸山下',
                'dty' => 14,
            ),
        ),
    ),
    16 => array(
        'name' => '山洞',
        'desc' => '山洞往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '山洞',
                'dty' => 17,
            ),
            'right' => array(
                'name' => '松林',
                'dty' => 15,
            ),
        ),
    ),
    17 => array(
        'name' => '山洞',
        'desc' => '山洞往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '山洞',
                'dty' => 16,
            ),
        ),
    ),
);

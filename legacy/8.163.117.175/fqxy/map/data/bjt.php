<?php
/** Auto-converted from bjt.php */
return [
    0 => [
        'name' => "塔阶",
        'desc' => "塔阶往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "塔阶", 'dty' => 1],
        ],
    ],
    1 => [
        'name' => "塔阶",
        'desc' => "塔阶往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "塔门", 'dty' => 2],
            'down' => ['name' => "塔阶", 'dty' => 0],
        ],
    ],
    2 => [
        'name' => "塔门",
        'desc' => "塔门往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'down' => ['name' => "塔阶", 'dty' => 1],
            'left' => ['name' => "塔沿", 'dty' => 3],
            'right' => ['name' => "塔沿", 'dty' => 17],
        ],
    ],
    3 => [
        'name' => "塔沿",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'left' => ['name' => "黑角落", 'dty' => 4],
            'right' => ['name' => "塔门", 'dty' => 2],
        ],
    ],
    4 => [
        'name' => "黑角落",
        'desc' => "黑角落往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "塔沿", 'dty' => 5],
            'right' => ['name' => "塔沿", 'dty' => 3],
        ],
    ],
    5 => [
        'name' => "塔沿",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "西阁", 'dty' => 6],
            'down' => ['name' => "黑角落", 'dty' => 4],
        ],
    ],
    6 => [
        'name' => "西阁",
        'desc' => "西阁往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "塔沿", 'dty' => 7],
            'down' => ['name' => "塔沿", 'dty' => 5],
        ],
    ],
    7 => [
        'name' => "塔沿",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "黑角落", 'dty' => 8],
            'down' => ['name' => "西阁", 'dty' => 6],
        ],
    ],
    8 => [
        'name' => "黑角落",
        'desc' => "黑角落往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'down' => ['name' => "塔沿", 'dty' => 7],
            'right' => ['name' => "塔沿", 'dty' => 9],
        ],
    ],
    9 => [
        'name' => "塔沿",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'left' => ['name' => "黑角落", 'dty' => 8],
            'right' => ['name' => "轮回阁", 'dty' => 10],
        ],
    ],
    10 => [
        'name' => "轮回阁",
        'desc' => "轮回阁往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'down' => ['name' => "内塔门", 'dty' => 18],
            'left' => ['name' => "塔沿", 'dty' => 9],
            'right' => ['name' => "塔沿", 'dty' => 11],
        ],
    ],
    11 => [
        'name' => "塔沿",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'left' => ['name' => "轮回阁", 'dty' => 10],
            'right' => ['name' => "黑角落", 'dty' => 12],
        ],
    ],
    12 => [
        'name' => "黑角落",
        'desc' => "黑角落往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'down' => ['name' => "塔沿", 'dty' => 13],
            'left' => ['name' => "塔沿", 'dty' => 11],
        ],
    ],
    13 => [
        'name' => "塔沿",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "黑角落", 'dty' => 12],
            'down' => ['name' => "东阁", 'dty' => 14],
        ],
    ],
    14 => [
        'name' => "东阁",
        'desc' => "东阁往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "塔沿", 'dty' => 13],
            'down' => ['name' => "塔沿", 'dty' => 15],
        ],
    ],
    15 => [
        'name' => "黑暗角落",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "东阁", 'dty' => 14],
            'down' => ['name' => "黑角落", 'dty' => 16],
        ],
        'npcs' => [
            ['id' => 90034, 'name' => '【梦魇(冰)】', 'cmd' => 10, 'color' => 'blue', 'pos' => 'below_img'],
            ['id' => 30162, 'name' => '筋斗云~东营房（免费）', 'cmd' => 7, 'color' => 'blue', 'pos' => 'below_img'],
        ],
    ],
    16 => [
        'name' => "黑角落",
        'desc' => "黑角落往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "塔沿", 'dty' => 15],
            'left' => ['name' => "塔沿", 'dty' => 17],
        ],
        'npcs' => [
            ['id' => 90034, 'name' => '【梦魇(冰)】', 'cmd' => 10, 'color' => 'blue', 'pos' => 'below_img'],
            ['id' => 30162, 'name' => '筋斗云~东营房（免费）', 'cmd' => 7, 'color' => 'blue', 'pos' => 'below_img'],
        ],
    ],
    17 => [
        'name' => "塔沿",
        'desc' => "塔沿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'left' => ['name' => "塔门", 'dty' => 2],
            'right' => ['name' => "黑角落", 'dty' => 16],
        ],
    ],
    18 => [
        'name' => "内塔门",
        'desc' => "内塔门往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "轮回阁", 'dty' => 10],
            'left' => ['name' => "明角落", 'dty' => 19],
            'right' => ['name' => "明角落", 'dty' => 23],
        ],
    ],
    19 => [
        'name' => "明角落",
        'desc' => "明角落往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'down' => ['name' => "内塔", 'dty' => 20],
            'right' => ['name' => "内塔门", 'dty' => 18],
        ],
    ],
    20 => [
        'name' => "内塔",
        'desc' => "内塔往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "明角落", 'dty' => 19],
            'right' => ['name' => "舍利殿", 'dty' => 21],
        ],
    ],
    21 => [
        'name' => "舍利殿",
        'desc' => "舍利殿往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'left' => ['name' => "内塔", 'dty' => 20],
            'right' => ['name' => "内塔", 'dty' => 22],
        ],
    ],
    22 => [
        'name' => "内塔",
        'desc' => "内塔往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'up' => ['name' => "明角落", 'dty' => 23],
            'left' => ['name' => "舍利殿", 'dty' => 21],
        ],
    ],
    23 => [
        'name' => "明角落",
        'desc' => "明角落往哪里走呢？",
        'gw' => "./gw/bjt.php",
        'exits' => [
            'down' => ['name' => "内塔", 'dty' => 22],
            'left' => ['name' => "内塔门", 'dty' => 18],
        ],
    ],
];
<?php
/** Auto-converted from lhd.php */
return [
    0 => [
        'name' => "山门",
        'desc' => "山门往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "石梯", 'dty' => 1],
        ],
    ],
    1 => [
        'name' => "石梯",
        'desc' => "石梯往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "山门", 'dty' => 0],
            'right' => ['name' => "石梯", 'dty' => 2],
        ],
    ],
    2 => [
        'name' => "石梯",
        'desc' => "石梯往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "洞前厅", 'dty' => 3],
            'left' => ['name' => "石梯", 'dty' => 1],
        ],
    ],
    3 => [
        'name' => "洞前厅",
        'desc' => "洞前厅往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "石梯", 'dty' => 2],
            'right' => ['name' => "走廊", 'dty' => 4],
        ],
    ],
    4 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'left' => ['name' => "洞前厅", 'dty' => 3],
            'right' => ['name' => "警戒厅", 'dty' => 5],
        ],
    ],
    5 => [
        'name' => "警戒厅",
        'desc' => "警戒厅往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "兵营", 'dty' => 27],
            'down' => ['name' => "传令台", 'dty' => 26],
            'left' => ['name' => "走廊", 'dty' => 4],
            'right' => ['name' => "走廊", 'dty' => 6],
        ],
    ],
    6 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "走廊", 'dty' => 10],
            'left' => ['name' => "警戒厅", 'dty' => 5],
            'right' => ['name' => "训练场", 'dty' => 7],
        ],
    ],
    7 => [
        'name' => "训练场",
        'desc' => "训练场往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "训练场", 'dty' => 8],
            'left' => ['name' => "走廊", 'dty' => 6],
        ],
    ],
    8 => [
        'name' => "训练场",
        'desc' => "训练场往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "训练场", 'dty' => 7],
            'right' => ['name' => "训练厅", 'dty' => 9],
        ],
    ],
    9 => [
        'name' => "训练厅",
        'desc' => "训练厅往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'left' => ['name' => "训练场", 'dty' => 8],
        ],
    ],
    10 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "走廊", 'dty' => 6],
            'down' => ['name' => "中洞厅", 'dty' => 11],
        ],
    ],
    11 => [
        'name' => "中洞厅",
        'desc' => "中洞厅往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "走廊", 'dty' => 10],
            'down' => ['name' => "石梯", 'dty' => 12],
            'right' => ['name' => "走廊", 'dty' => 15],
        ],
    ],
    12 => [
        'name' => "石梯",
        'desc' => "石梯往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "中洞厅", 'dty' => 11],
            'left' => ['name' => "石梯", 'dty' => 13],
        ],
    ],
    13 => [
        'name' => "石梯",
        'desc' => "石梯往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "储物室", 'dty' => 14],
            'right' => ['name' => "石梯", 'dty' => 12],
        ],
    ],
    14 => [
        'name' => "储物室",
        'desc' => "储物室往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "石梯", 'dty' => 13],
        ],
    ],
    15 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'left' => ['name' => "中洞厅", 'dty' => 11],
            'right' => ['name' => "走廊", 'dty' => 16],
        ],
    ],
    16 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'left' => ['name' => "走廊", 'dty' => 15],
            'right' => ['name' => "聚义厅", 'dty' => 17],
        ],
    ],
    17 => [
        'name' => "聚义厅",
        'desc' => "聚义厅往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "金满堂", 'dty' => 22],
            'down' => ['name' => "银满堂", 'dty' => 18],
            'left' => ['name' => "走廊", 'dty' => 16],
        ],
    ],
    18 => [
        'name' => "银满堂",
        'desc' => "银满堂往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "聚义厅", 'dty' => 17],
            'down' => ['name' => "侍卫营", 'dty' => 19],
            'left' => ['name' => "侍卫营", 'dty' => 20],
            'right' => ['name' => "侍卫营", 'dty' => 21],
        ],
    ],
    19 => [
        'name' => "侍卫营",
        'desc' => "侍卫营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "银满堂", 'dty' => 18],
        ],
    ],
    20 => [
        'name' => "侍卫营",
        'desc' => "侍卫营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'right' => ['name' => "银满堂", 'dty' => 18],
        ],
    ],
    21 => [
        'name' => "侍卫营",
        'desc' => "侍卫营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'left' => ['name' => "银满堂", 'dty' => 18],
        ],
    ],
    22 => [
        'name' => "金满堂",
        'desc' => "银满堂往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "侍卫营", 'dty' => 23],
            'down' => ['name' => "聚义厅", 'dty' => 17],
            'left' => ['name' => "侍卫营", 'dty' => 24],
            'right' => ['name' => "侍卫营", 'dty' => 25],
        ],
    ],
    23 => [
        'name' => "侍卫营",
        'desc' => "侍卫营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "金满堂", 'dty' => 22],
        ],
    ],
    24 => [
        'name' => "侍卫营",
        'desc' => "侍卫营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'right' => ['name' => "金满堂", 'dty' => 22],
        ],
    ],
    25 => [
        'name' => "侍卫营",
        'desc' => "侍卫营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'left' => ['name' => "金满堂", 'dty' => 22],
        ],
    ],
    26 => [
        'name' => "传令台",
        'desc' => "传令台往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "警戒厅", 'dty' => 5],
        ],
    ],
    27 => [
        'name' => "兵营",
        'desc' => "兵营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "兵营", 'dty' => 28],
            'down' => ['name' => "警戒厅", 'dty' => 5],
        ],
    ],
    28 => [
        'name' => "兵营",
        'desc' => "兵营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "兵营", 'dty' => 27],
            'left' => ['name' => "兵营", 'dty' => 29],
        ],
    ],
    29 => [
        'name' => "兵营",
        'desc' => "兵营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "兵营", 'dty' => 30],
            'right' => ['name' => "兵营", 'dty' => 28],
        ],
    ],
    30 => [
        'name' => "兵营",
        'desc' => "兵营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "兵营", 'dty' => 29],
            'right' => ['name' => "兵营", 'dty' => 31],
        ],
    ],
    31 => [
        'name' => "兵营",
        'desc' => "兵营往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'up' => ['name' => "牢房", 'dty' => 32],
            'left' => ['name' => "兵营", 'dty' => 30],
        ],
    ],
    32 => [
        'name' => "牢房",
        'desc' => "牢房往哪里走呢？",
        'gw' => "./gw/lhd.php",
        'exits' => [
            'down' => ['name' => "兵营", 'dty' => 31],
        ],
    ],
];
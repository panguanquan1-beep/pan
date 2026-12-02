<?php
/** Auto-converted from bglm.php */
return [
    0 => [
        'name' => "大墓室",
        'desc' => "大墓室往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'right' => ['name' => "墓室", 'dty' => 1],
        ],
    ],
    1 => [
        'name' => "墓室",
        'desc' => "墓室往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "墓室", 'dty' => 2],
            'left' => ['name' => "大墓室", 'dty' => 0],
        ],
    ],
    2 => [
        'name' => "墓室",
        'desc' => "墓室往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "墓室", 'dty' => 1],
            'right' => ['name' => "墓室", 'dty' => 3],
        ],
    ],
    3 => [
        'name' => "墓室",
        'desc' => "墓室往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "走廊", 'dty' => 4],
            'left' => ['name' => "墓室", 'dty' => 2],
        ],
    ],
    4 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "墓室", 'dty' => 3],
            'right' => ['name' => "大门", 'dty' => 5],
        ],
    ],
    5 => [
        'name' => "大门",
        'desc' => "大门往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'left' => ['name' => "走廊", 'dty' => 4],
            'right' => ['name' => "骨道", 'dty' => 6],
        ],
    ],
    6 => [
        'name' => "骨道",
        'desc' => "骨道往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "停尸间", 'dty' => 7],
            'down' => ['name' => "停尸间", 'dty' => 9],
            'left' => ['name' => "大门", 'dty' => 5],
            'right' => ['name' => "骨道", 'dty' => 10],
        ],
    ],
    7 => [
        'name' => "停尸间",
        'desc' => "停尸间往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "尸山", 'dty' => 8],
            'down' => ['name' => "骨道", 'dty' => 6],
        ],
    ],
    8 => [
        'name' => "尸山",
        'desc' => "尸山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "停尸间", 'dty' => 7],
        ],
    ],
    9 => [
        'name' => "停尸间",
        'desc' => "停尸间往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "骨道", 'dty' => 6],
        ],
    ],
    10 => [
        'name' => "骨道",
        'desc' => "骨道往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "分解房", 'dty' => 11],
            'down' => ['name' => "中门", 'dty' => 13],
            'left' => ['name' => "骨道", 'dty' => 6],
            'right' => ['name' => "化尸池", 'dty' => 29],
        ],
    ],
    11 => [
        'name' => "分解房",
        'desc' => "分解房往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "剥皮厅", 'dty' => 12],
            'down' => ['name' => "骨道", 'dty' => 10],
        ],
    ],
    12 => [
        'name' => "剥皮厅",
        'desc' => "剥皮厅往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "分解房", 'dty' => 11],
        ],
    ],
    13 => [
        'name' => "中门",
        'desc' => "中门往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "骨道", 'dty' => 10],
            'down' => ['name' => "骨道", 'dty' => 14],
        ],
    ],
    14 => [
        'name' => "骨道",
        'desc' => "骨道往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "中门", 'dty' => 13],
            'left' => ['name' => "骨山", 'dty' => 15],
        ],
    ],
    15 => [
        'name' => "骨山",
        'desc' => "骨山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'left' => ['name' => "骨山", 'dty' => 16],
            'right' => ['name' => "骨道", 'dty' => 14],
        ],
    ],
    16 => [
        'name' => "骨山",
        'desc' => "骨山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'left' => ['name' => "骨道", 'dty' => 17],
            'right' => ['name' => "骨山", 'dty' => 15],
        ],
    ],
    17 => [
        'name' => "骨道",
        'desc' => "骨道往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "骨道", 'dty' => 18],
            'right' => ['name' => "骨山", 'dty' => 16],
        ],
    ],
    18 => [
        'name' => "骨道",
        'desc' => "骨道往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "骨道", 'dty' => 17],
            'down' => ['name' => "白骨门", 'dty' => 19],
        ],
    ],
    19 => [
        'name' => "白骨门",
        'desc' => "白骨门往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "骨道", 'dty' => 18],
            'down' => ['name' => "骨山", 'dty' => 20],
        ],
    ],
    20 => [
        'name' => "骨山",
        'desc' => "骨山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "白骨门", 'dty' => 19],
            'right' => ['name' => "骨山", 'dty' => 21],
        ],
    ],
    21 => [
        'name' => "骨山",
        'desc' => "骨山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'left' => ['name' => "骨山", 'dty' => 20],
            'right' => ['name' => "骨山", 'dty' => 22],
        ],
    ],
    22 => [
        'name' => "骨山",
        'desc' => "骨山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'left' => ['name' => "骨山", 'dty' => 21],
            'right' => ['name' => "白骨坛", 'dty' => 23],
        ],
    ],
    23 => [
        'name' => "白骨坛",
        'desc' => "白骨坛往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "骨道", 'dty' => 24],
            'left' => ['name' => "骨山", 'dty' => 22],
        ],
    ],
    24 => [
        'name' => "骨道",
        'desc' => "骨道往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "骨道", 'dty' => 25],
            'down' => ['name' => "白骨坛", 'dty' => 23],
        ],
    ],
    25 => [
        'name' => "骨道",
        'desc' => "骨道往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "骨道", 'dty' => 24],
            'left' => ['name' => "骨山", 'dty' => 26],
        ],
    ],
    26 => [
        'name' => "骨山",
        'desc' => "骨山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "骨山", 'dty' => 27],
            'right' => ['name' => "骨道", 'dty' => 25],
        ],
    ],
    27 => [
        'name' => "骨山",
        'desc' => "骨山往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "骨山", 'dty' => 26],
            'right' => ['name' => "白骨棺", 'dty' => 28],
        ],
    ],
    28 => [
        'name' => "白骨棺",
        'desc' => "白骨棺往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'left' => ['name' => "骨山", 'dty' => 27],
        ],
    ],
    29 => [
        'name' => "化尸池",
        'desc' => "化尸池往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "化尸池", 'dty' => 30],
            'down' => ['name' => "化尸池", 'dty' => 31],
            'left' => ['name' => "骨道", 'dty' => 10],
            'right' => ['name' => "炼尸炉", 'dty' => 32],
        ],
    ],
    30 => [
        'name' => "化尸池",
        'desc' => "化尸池往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'down' => ['name' => "化尸池", 'dty' => 29],
        ],
    ],
    31 => [
        'name' => "化尸池",
        'desc' => "化尸池往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'up' => ['name' => "化尸池", 'dty' => 29],
        ],
    ],
    32 => [
        'name' => "炼尸炉",
        'desc' => "炼尸炉往哪里走呢？",
        'gw' => "./gw/bglm.php",
        'exits' => [
            'left' => ['name' => "化尸池", 'dty' => 29],
        ],
    ],
];
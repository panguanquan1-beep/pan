<?php
/** Auto-converted from wjg.php */
return [
    0 => [
        'name' => "官道",
        'desc' => "官道往哪里走呢？",
        'exits' => [
            'up' => ['name' => "山脚", 'dty' => 1],
            'down' => ['name' => "宝林寺", 'dty' => 16],
            'left' => ['name' => "东门", 'dty' => 21],
            'right' => ['name' => "桃林", 'dty' => 15],
        ],
    ],
    1 => [
        'name' => "山脚",
        'desc' => "山脚往哪里走呢？",
        'exits' => [
            'up' => ['name' => "山坡", 'dty' => 2],
            'down' => ['name' => "官道", 'dty' => 0],
            'left' => ['name' => "民居", 'dty' => 13],
            'right' => ['name' => "平顶山", 'dty' => 14],
        ],
    ],
    2 => [
        'name' => "山坡",
        'desc' => "山坡往哪里走呢？",
        'exits' => [
            'up' => ['name' => "关口", 'dty' => 3],
            'down' => ['name' => "山脚", 'dty' => 1],
        ],
    ],
    3 => [
        'name' => "关口",
        'desc' => "关口往哪里走呢？",
        'exits' => [
            'down' => ['name' => "山坡", 'dty' => 2],
            'left' => ['name' => "山道", 'dty' => 4],
        ],
    ],
    4 => [
        'name' => "山道",
        'desc' => "山道往哪里走呢？",
        'exits' => [
            'up' => ['name' => "山道", 'dty' => 5],
            'right' => ['name' => "关口", 'dty' => 3],
        ],
    ],
    5 => [
        'name' => "山道",
        'desc' => "山道往哪里走呢？",
        'exits' => [
            'up' => ['name' => "夹欲关", 'dty' => 6],
            'down' => ['name' => "山道", 'dty' => 4],
            'right' => ['name' => "乌林子", 'dty' => 11],
        ],
    ],
    6 => [
        'name' => "夹欲关",
        'desc' => "夹欲关往哪里走呢？",
        'exits' => [
            'up' => ['name' => "夹脊关", 'dty' => 7],
            'down' => ['name' => "山道", 'dty' => 5],
            'right' => ['name' => "土地庙", 'dty' => 8],
        ],
    ],
    7 => [
        'name' => "夹脊关",
        'desc' => "夹脊关往哪里走呢？",
        'exits' => [
            'down' => ['name' => "夹欲关", 'dty' => 6],
        ],
    ],
    8 => [
        'name' => "土地庙",
        'desc' => "土地庙往哪里走呢？",
        'exits' => [
            'up' => ['name' => "土地庙后院", 'dty' => 9],
            'down' => ['name' => "乌林子", 'dty' => 11],
            'left' => ['name' => "夹欲关", 'dty' => 6],
            'right' => ['name' => "黑龙殿", 'dty' => 10],
        ],
    ],
    9 => [
        'name' => "土地庙后院",
        'desc' => "土地庙后院往哪里走呢？",
        'exits' => [
            'down' => ['name' => "土地庙", 'dty' => 8],
        ],
    ],
    10 => [
        'name' => "黑龙殿",
        'desc' => "黑龙殿往哪里走呢？",
        'exits' => [
            'left' => ['name' => "土地庙", 'dty' => 8],
        ],
    ],
    11 => [
        'name' => "乌林子",
        'desc' => "乌林子往哪里走呢？",
        'exits' => [
            'up' => ['name' => "土地庙", 'dty' => 8],
            'left' => ['name' => "山道", 'dty' => 5],
            'right' => ['name' => "压龙山", 'dty' => 12],
        ],
    ],
    12 => [
        'name' => "压龙山",
        'desc' => "压龙山往哪里走呢？",
        'exits' => [
            'left' => ['name' => "乌林子", 'dty' => 11],
        ],
    ],
    13 => [
        'name' => "民居",
        'desc' => "民居往哪里走呢？",
        'exits' => [
            'right' => ['name' => "山脚", 'dty' => 1],
        ],
    ],
    14 => [
        'name' => "平顶山",
        'desc' => "平顶山往哪里走呢？",
        'exits' => [
            'left' => ['name' => "山脚", 'dty' => 1],
        ],
    ],
    15 => [
        'name' => "桃林",
        'desc' => "桃林往哪里走呢？",
        'exits' => [
            'left' => ['name' => "官道", 'dty' => 0],
        ],
    ],
    16 => [
        'name' => "宝林寺",
        'desc' => "宝林寺往哪里走呢？",
        'exits' => [
            'up' => ['name' => "官道", 'dty' => 0],
            'down' => ['name' => "宝殿", 'dty' => 17],
        ],
    ],
    17 => [
        'name' => "宝殿",
        'desc' => "宝殿往哪里走呢？",
        'exits' => [
            'up' => ['name' => "宝林寺", 'dty' => 16],
            'down' => ['name' => "禅院", 'dty' => 18],
            'left' => ['name' => "西厢房", 'dty' => 20],
            'right' => ['name' => "东厢房", 'dty' => 19],
        ],
    ],
    18 => [
        'name' => "禅院",
        'desc' => "禅院往哪里走呢？",
        'exits' => [
            'up' => ['name' => "宝殿", 'dty' => 17],
        ],
    ],
    19 => [
        'name' => "东厢房",
        'desc' => "东厢房往哪里走呢？",
        'exits' => [
            'left' => ['name' => "宝殿", 'dty' => 17],
        ],
    ],
    20 => [
        'name' => "西厢房",
        'desc' => "西厢房往哪里走呢？",
        'exits' => [
            'right' => ['name' => "宝殿", 'dty' => 17],
        ],
    ],
    21 => [
        'name' => "东门",
        'desc' => "东门往哪里走呢？",
        'exits' => [
            'left' => ['name' => "坤元街", 'dty' => 22],
            'right' => ['name' => "官道", 'dty' => 0],
        ],
    ],
    22 => [
        'name' => "坤元街",
        'desc' => "坤元街往哪里走呢？",
        'exits' => [
            'right' => ['name' => "东门", 'dty' => 21],
        ],
    ],
];
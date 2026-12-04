<?php
/** Auto-converted from jdd.php */
return [
    0 => [
        'name' => "碎石阵",
        'desc' => "碎石阵往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'down' => ['name' => "试炼厅", 'dty' => 1],
            'right' => ['name' => "走廊", 'dty' => 7],
        ],
    ],
    1 => [
        'name' => "试炼厅",
        'desc' => "试炼厅往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'up' => ['name' => "碎石阵", 'dty' => 0],
            'down' => ['name' => "大厅", 'dty' => 2],
        ],
    ],
    2 => [
        'name' => "大厅",
        'desc' => "大厅往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'up' => ['name' => "试炼厅", 'dty' => 1],
            'down' => ['name' => "后厅", 'dty' => 5],
            'left' => ['name' => "饮酒厅", 'dty' => 3],
        ],
    ],
    3 => [
        'name' => "饮酒厅",
        'desc' => "饮酒厅往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'down' => ['name' => "卧房", 'dty' => 4],
            'right' => ['name' => "大厅", 'dty' => 2],
        ],
    ],
    4 => [
        'name' => "卧房",
        'desc' => "卧房往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'up' => ['name' => "饮酒厅", 'dty' => 3],
        ],
    ],
    5 => [
        'name' => "后厅",
        'desc' => "后厅往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'up' => ['name' => "大厅", 'dty' => 2],
            'down' => ['name' => "修行场", 'dty' => 6],
        ],
    ],
    6 => [
        'name' => "修行场",
        'desc' => "修行场往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'up' => ['name' => "后厅", 'dty' => 5],
        ],
    ],
    7 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'left' => ['name' => "碎石阵", 'dty' => 0],
            'right' => ['name' => "岗哨", 'dty' => 8],
        ],
    ],
    8 => [
        'name' => "岗哨",
        'desc' => "岗哨往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'down' => ['name' => "走廊", 'dty' => 10],
            'left' => ['name' => "走廊", 'dty' => 7],
            'right' => ['name' => "藏宝厅", 'dty' => 9],
        ],
    ],
    9 => [
        'name' => "藏宝厅",
        'desc' => "藏宝厅往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'left' => ['name' => "岗哨", 'dty' => 8],
        ],
    ],
    10 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'up' => ['name' => "岗哨", 'dty' => 8],
            'down' => ['name' => "武器厅", 'dty' => 11],
        ],
    ],
    11 => [
        'name' => "武器厅",
        'desc' => "武器厅往哪里走呢？",
        'gw' => "./gw/jdd.php",
        'exits' => [
            'up' => ['name' => "走廊", 'dty' => 10],
        ],
    ],
];
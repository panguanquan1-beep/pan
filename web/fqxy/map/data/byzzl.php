<?php
/** Auto-converted from byzzl.php */
return [
    0 => [
        'name' => "池塘边",
        'desc' => "池塘边往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'right' => ['name' => "紫竹径", 'dty' => 1],
        ],
    ],
    1 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'left' => ['name' => "池塘边", 'dty' => 0],
            'right' => ['name' => "紫竹径", 'dty' => 2],
        ],
    ],
    2 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'left' => ['name' => "紫竹径", 'dty' => 1],
            'right' => ['name' => "紫竹门", 'dty' => 3],
        ],
    ],
    3 => [
        'name' => "紫竹门",
        'desc' => "紫竹门往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'left' => ['name' => "紫竹径", 'dty' => 2],
            'right' => ['name' => "紫竹径", 'dty' => 4],
        ],
    ],
    4 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "紫竹径", 'dty' => 5],
            'down' => ['name' => "紫竹径", 'dty' => 18],
            'left' => ['name' => "紫竹门", 'dty' => 3],
        ],
    ],
    5 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'down' => ['name' => "紫竹径", 'dty' => 4],
            'right' => ['name' => "紫竹径", 'dty' => 6],
        ],
    ],
    6 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "偏厅", 'dty' => 7],
            'left' => ['name' => "紫竹径", 'dty' => 5],
            'right' => ['name' => "紫竹径", 'dty' => 9],
        ],
    ],
    7 => [
        'name' => "偏厅",
        'desc' => "偏厅往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "厨房", 'dty' => 8],
            'down' => ['name' => "紫竹径", 'dty' => 6],
        ],
    ],
    8 => [
        'name' => "厨房",
        'desc' => "厨房往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'down' => ['name' => "偏厅", 'dty' => 7],
        ],
    ],
    9 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'down' => ['name' => "听竹亭", 'dty' => 10],
            'left' => ['name' => "紫竹径", 'dty' => 6],
        ],
    ],
    10 => [
        'name' => "听竹亭",
        'desc' => "听竹亭往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "紫竹径", 'dty' => 9],
            'down' => ['name' => "紫竹径", 'dty' => 15],
            'right' => ['name' => "饮酒厅", 'dty' => 11],
        ],
    ],
    11 => [
        'name' => "饮酒厅",
        'desc' => "饮酒厅往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "兵器房", 'dty' => 12],
            'down' => ['name' => "盔甲房", 'dty' => 14],
            'left' => ['name' => "听竹亭", 'dty' => 10],
            'right' => ['name' => "虎穴", 'dty' => 13],
        ],
    ],
    12 => [
        'name' => "兵器房",
        'desc' => "兵器房往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'down' => ['name' => "饮酒厅", 'dty' => 11],
        ],
    ],
    13 => [
        'name' => "虎穴",
        'desc' => "虎穴往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'left' => ['name' => "饮酒厅", 'dty' => 11],
        ],
    ],
    14 => [
        'name' => "盔甲房",
        'desc' => "盔甲房往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "饮酒厅", 'dty' => 11],
        ],
    ],
    15 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "听竹亭", 'dty' => 10],
            'left' => ['name' => "紫竹径", 'dty' => 16],
        ],
    ],
    16 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'down' => ['name' => "练武场", 'dty' => 17],
            'left' => ['name' => "紫竹径", 'dty' => 18],
            'right' => ['name' => "紫竹径", 'dty' => 15],
        ],
    ],
    17 => [
        'name' => "练武场",
        'desc' => "练武场往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "紫竹径", 'dty' => 16],
        ],
    ],
    18 => [
        'name' => "紫竹径",
        'desc' => "紫竹径往哪里走呢？",
        'gw' => "./gw/byzzl.php",
        'exits' => [
            'up' => ['name' => "紫竹径", 'dty' => 4],
            'right' => ['name' => "紫竹径", 'dty' => 16],
        ],
    ],
];
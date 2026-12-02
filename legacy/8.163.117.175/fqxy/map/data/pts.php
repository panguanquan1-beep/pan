<?php
/** Auto-converted from pts.php */
return [
    0 => [
        'name' => "山门",
        'desc' => "山门往哪里走呢？",
        'exits' => [
            'up' => ['name' => "小院", 'dty' => 1],
            'down' => ['name' => "山路", 'dty' => 12],
        ],
    ],
    1 => [
        'name' => "小院",
        'desc' => "小院往哪里走呢？",
        'exits' => [
            'up' => ['name' => "洞前广场", 'dty' => 2],
            'down' => ['name' => "山门", 'dty' => 0],
            'left' => ['name' => "走廊", 'dty' => 8],
            'right' => ['name' => "走廊", 'dty' => 5],
        ],
    ],
    2 => [
        'name' => "洞前广场",
        'desc' => "洞前广场往哪里走呢？",
        'exits' => [
            'up' => ['name' => "潮音洞", 'dty' => 3],
            'down' => ['name' => "小院", 'dty' => 1],
            'left' => ['name' => "池塘边", 'dty' => 4],
        ],
    ],
    3 => [
        'name' => "潮音洞",
        'desc' => "潮音洞往哪里走呢？",
        'exits' => [
            'down' => ['name' => "洞前广场", 'dty' => 2],
        ],
    ],
    4 => [
        'name' => "池塘边",
        'desc' => "池塘四周紫竹环绕，塘边几丛洁白的牡丹",
        'exits' => [
            'left' => ['name' => "紫竹北林"],
            'right' => ['name' => "洞前广场", 'dty' => 2],
        ],
    ],
    5 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'exits' => [
            'down' => ['name' => "睡房", 'dty' => 7],
            'left' => ['name' => "小院", 'dty' => 1],
            'right' => ['name' => "斋房", 'dty' => 6],
        ],
    ],
    6 => [
        'name' => "斋房",
        'desc' => "斋房往哪里走呢？",
        'exits' => [
            'left' => ['name' => "走廊", 'dty' => 5],
        ],
    ],
    7 => [
        'name' => "睡房",
        'desc' => "睡房往哪里走呢？",
        'exits' => [
            'up' => ['name' => "走廊", 'dty' => 5],
        ],
    ],
    8 => [
        'name' => "走廊",
        'desc' => "走廊往哪里走呢？",
        'exits' => [
            'down' => ['name' => "禅房", 'dty' => 9],
            'left' => ['name' => "书院", 'dty' => 10],
            'right' => ['name' => "小院", 'dty' => 1],
        ],
    ],
    9 => [
        'name' => "禅房",
        'desc' => "禅房往哪里走呢？",
        'exits' => [
            'up' => ['name' => "走廊", 'dty' => 8],
        ],
    ],
    10 => [
        'name' => "书院",
        'desc' => "书院往哪里走呢？",
        'exits' => [
            'right' => ['name' => "走廊", 'dty' => 8],
        ],
    ],
    12 => [
        'name' => "山路",
        'desc' => "山路往哪里走呢？",
        'exits' => [
            'up' => ['name' => "山门", 'dty' => 0],
            'down' => ['name' => "听经石", 'dty' => 13],
        ],
    ],
    13 => [
        'name' => "听经石",
        'desc' => "听经石往哪里走呢？",
        'exits' => [
            'up' => ['name' => "山路", 'dty' => 12],
        ],
    ],
];
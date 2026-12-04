<?php
/** 0448 天宫地图数据，与 lib/TiangongMap.php 官方 excel 对齐 */
return array(
    0 => array(
        'name' => '接引殿',
        'desc' => '一座天宫忽隐忽现于云遮雾绕之中。',
        'include_before' => './Quest/tg0.php',
        'exits' => array(
            'up' => array('name' => '彩虹楼', 'dty' => 1),
            'down' => array('name' => '南天门', 'dty' => 39),
            'left' => array('name' => '毗沙宫', 'dty' => 31),
            'right' => array('name' => '朱雀殿', 'dty' => 35),
        ),
    ),
    1 => array(
        'name' => '彩虹楼',
        'desc' => '彩虹楼往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '朝会殿', 'dty' => 2),
            'down' => array('name' => '接引殿', 'dty' => 0),
        ),
    ),
    2 => array(
        'name' => '朝会殿',
        'desc' => '朝会殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '凌霄宝殿', 'dty' => 3),
            'down' => array('name' => '彩虹楼', 'dty' => 1),
            'left' => array('name' => '披香宫', 'dty' => 5),
            'right' => array('name' => '华乐宫', 'dty' => 21),
        ),
    ),
    3 => array(
        'name' => '凌霄宝殿',
        'desc' => '凌霄宝殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '后宫', 'dty' => 4),
            'down' => array('name' => '朝会殿', 'dty' => 2),
        ),
    ),
    4 => array(
        'name' => '后宫',
        'desc' => '后宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '后花园', 'dty' => 44),
            'down' => array('name' => '凌霄宝殿', 'dty' => 3),
            'left' => array('name' => '彩凤殿', 'dty' => 46),
            'right' => array('name' => '龙殿', 'dty' => 45),
        ),
    ),
    5 => array(
        'name' => '披香宫',
        'desc' => '披香宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '御花园', 'dty' => 22),
            'down' => array('name' => '五明宫', 'dty' => 42),
            'left' => array('name' => '云路', 'dty' => 6),
            'right' => array('name' => '朝会殿', 'dty' => 2),
        ),
    ),
    6 => array(
        'name' => '云路',
        'desc' => '云路往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '兜率宫', 'dty' => 24),
            'down' => array('name' => '星月宫', 'dty' => 32),
            'left' => array('name' => '珍宝阁', 'dty' => 7),
            'right' => array('name' => '披香宫', 'dty' => 5),
        ),
    ),
    7 => array(
        'name' => '珍宝阁',
        'desc' => '珍宝阁往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '封神台', 'dty' => 8),
            'right' => array('name' => '云路', 'dty' => 6),
        ),
    ),
    8 => array(
        'name' => '封神台',
        'desc' => '封神台往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '三清宫', 'dty' => 10),
            'down' => array('name' => '珍宝阁', 'dty' => 7),
            'left' => array('name' => '西天门', 'dty' => 9),
        ),
    ),
    9 => array(
        'name' => '西天门',
        'desc' => '西天门往哪里走呢？',
        'exits' => array(
            'right' => array('name' => '封神台', 'dty' => 8),
        ),
    ),
    10 => array(
        'name' => '三清宫',
        'desc' => '三清宫往哪里走呢？',
        'exits' => array(
            'down' => array('name' => '封神台', 'dty' => 8),
            'right' => array('name' => '净居宫', 'dty' => 11),
        ),
    ),
    11 => array(
        'name' => '净居宫',
        'desc' => '净居宫往哪里走呢？',
        'exits' => array(
            'down' => array('name' => '兜率宫', 'dty' => 24),
            'left' => array('name' => '三清宫', 'dty' => 10),
            'right' => array('name' => '云楼宫', 'dty' => 12),
        ),
    ),
    12 => array(
        'name' => '云楼宫',
        'desc' => '云楼宫往哪里走呢？',
        'exits' => array(
            'left' => array('name' => '净居宫', 'dty' => 11),
            'right' => array('name' => '瞳卢宫', 'dty' => 13),
        ),
    ),
    13 => array(
        'name' => '瞳卢宫',
        'desc' => '瞳卢宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '北天门', 'dty' => 25),
            'down' => array('name' => '后花园', 'dty' => 44),
            'left' => array('name' => '云楼宫', 'dty' => 12),
            'right' => array('name' => '紫微宫', 'dty' => 14),
        ),
    ),
    14 => array(
        'name' => '紫微宫',
        'desc' => '紫微宫往哪里走呢？',
        'exits' => array(
            'down' => array('name' => '护国街', 'dty' => 26),
            'left' => array('name' => '瞳卢宫', 'dty' => 13),
            'right' => array('name' => '灵虚殿', 'dty' => 15),
        ),
    ),
    15 => array(
        'name' => '灵虚殿',
        'desc' => '灵虚殿往哪里走呢？',
        'exits' => array(
            'left' => array('name' => '紫微宫', 'dty' => 14),
            'right' => array('name' => '灵虚殿', 'dty' => 16),
        ),
    ),
    16 => array(
        'name' => '灵虚殿',
        'desc' => '灵虚殿往哪里走呢？',
        'exits' => array(
            'down' => array('name' => '宝光殿', 'dty' => 17),
            'left' => array('name' => '灵虚殿', 'dty' => 15),
        ),
    ),
    17 => array(
        'name' => '宝光殿',
        'desc' => '宝光殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '灵虚殿', 'dty' => 16),
            'down' => array('name' => '忉利殿', 'dty' => 18),
        ),
    ),
    18 => array(
        'name' => '忉利殿',
        'desc' => '忉利殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '宝光殿', 'dty' => 17),
            'down' => array('name' => '马御间', 'dty' => 19),
            'right' => array('name' => '东天门', 'dty' => 28),
        ),
    ),
    19 => array(
        'name' => '马御间',
        'desc' => '马御间往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '忉利殿', 'dty' => 18),
            'left' => array('name' => '云路', 'dty' => 20),
        ),
    ),
    20 => array(
        'name' => '云路',
        'desc' => '云路往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '斩妖台', 'dty' => 29),
            'down' => array('name' => '星日宫', 'dty' => 36),
            'left' => array('name' => '华乐宫', 'dty' => 21),
            'right' => array('name' => '马御间', 'dty' => 19),
        ),
    ),
    21 => array(
        'name' => '华乐宫',
        'desc' => '华乐宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '天宫兵营', 'dty' => 27),
            'down' => array('name' => '玄武殿', 'dty' => 47),
            'left' => array('name' => '朝会殿', 'dty' => 2),
            'right' => array('name' => '云路', 'dty' => 20),
        ),
    ),
    22 => array(
        'name' => '御花园',
        'desc' => '御花园往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '瑶池', 'dty' => 23),
            'down' => array('name' => '披香宫', 'dty' => 5),
        ),
    ),
    23 => array(
        'name' => '瑶池',
        'desc' => '瑶池往哪里走呢？',
        'include_before' => './Quest/tg23.php',
        'exits' => array(
            'down' => array('name' => '御花园', 'dty' => 22),
        ),
    ),
    24 => array(
        'name' => '兜率宫',
        'desc' => '兜率宫往哪里走呢？',
        'include_before' => 'Quest/tg24.php',
        'exits' => array(
            'up' => array('name' => '净居宫', 'dty' => 11),
            'down' => array('name' => '云路', 'dty' => 6),
        ),
    ),
    25 => array(
        'name' => '北天门',
        'desc' => '北天门往哪里走呢？',
        'exits' => array(
            'down' => array('name' => '瞳卢宫', 'dty' => 13),
        ),
    ),
    26 => array(
        'name' => '护国街',
        'desc' => '护国街往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '紫微宫', 'dty' => 14),
            'down' => array('name' => '天宫兵营', 'dty' => 27),
        ),
    ),
    27 => array(
        'name' => '天宫兵营',
        'desc' => '天宫兵营往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '护国街', 'dty' => 26),
            'down' => array('name' => '华乐宫', 'dty' => 21),
        ),
    ),
    28 => array(
        'name' => '东天门',
        'desc' => '东天门往哪里走呢？',
        'exits' => array(
            'left' => array('name' => '忉利殿', 'dty' => 18),
        ),
    ),
    29 => array(
        'name' => '斩妖台',
        'desc' => '斩妖台往哪里走呢？',
        'exits' => array(
            'down' => array('name' => '云路', 'dty' => 20),
        ),
    ),
    30 => array(
        'name' => '通明宫',
        'desc' => '通明宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '花药宫', 'dty' => 41),
            'down' => array('name' => '毗沙宫', 'dty' => 31),
            'left' => array('name' => '五明宫', 'dty' => 42),
            'right' => array('name' => '遣云宫', 'dty' => 43),
        ),
    ),
    31 => array(
        'name' => '毗沙宫',
        'desc' => '毗沙宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '通明宫', 'dty' => 30),
            'right' => array('name' => '接引殿', 'dty' => 0),
        ),
    ),
    32 => array(
        'name' => '星月宫',
        'desc' => '星月宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '云路', 'dty' => 6),
            'down' => array('name' => '太阴宫', 'dty' => 33),
        ),
    ),
    33 => array(
        'name' => '太阴宫',
        'desc' => '太阴宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '星月宫', 'dty' => 32),
            'right' => array('name' => '五明宫', 'dty' => 42),
        ),
    ),
    34 => array(
        'name' => '天王殿',
        'desc' => '天王殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '玄武殿', 'dty' => 47),
            'down' => array('name' => '朱雀殿', 'dty' => 35),
            'left' => array('name' => '白虎殿', 'dty' => 38),
            'right' => array('name' => '青龙殿', 'dty' => 48),
        ),
    ),
    35 => array(
        'name' => '朱雀殿',
        'desc' => '朱雀殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '天王殿', 'dty' => 34),
            'left' => array('name' => '接引殿', 'dty' => 0),
            'right' => array('name' => '太阳殿', 'dty' => 37),
        ),
    ),
    36 => array(
        'name' => '星日宫',
        'desc' => '星日宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '云路', 'dty' => 20),
            'down' => array('name' => '太阳殿', 'dty' => 37),
        ),
    ),
    37 => array(
        'name' => '太阳殿',
        'desc' => '太阳殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '星日宫', 'dty' => 36),
            'left' => array('name' => '朱雀殿', 'dty' => 35),
        ),
    ),
    38 => array(
        'name' => '白虎殿',
        'desc' => '白虎殿往哪里走呢？',
        'exits' => array(
            'right' => array('name' => '天王殿', 'dty' => 34),
        ),
    ),
    39 => array(
        'name' => '南天门',
        'desc' => '南天门往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '接引殿', 'dty' => 0),
            'down' => array('name' => '天宫大道', 'dty' => 40),
        ),
    ),
    40 => array(
        'name' => '天宫大道',
        'desc' => '天宫大道往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '南天门', 'dty' => 39),
        ),
    ),
    41 => array(
        'name' => '花药宫',
        'desc' => '花药宫往哪里走呢？',
        'exits' => array(
            'down' => array('name' => '通明宫', 'dty' => 30),
        ),
    ),
    42 => array(
        'name' => '五明宫',
        'desc' => '五明宫往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '披香宫', 'dty' => 5),
            'left' => array('name' => '太阴宫', 'dty' => 33),
            'right' => array('name' => '通明宫', 'dty' => 30),
        ),
    ),
    43 => array(
        'name' => '遣云宫',
        'desc' => '遣云宫往哪里走呢？',
        'exits' => array(
            'left' => array('name' => '通明宫', 'dty' => 30),
        ),
    ),
    44 => array(
        'name' => '后花园',
        'desc' => '后花园往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '瞳卢宫', 'dty' => 13),
            'down' => array('name' => '后宫', 'dty' => 4),
        ),
    ),
    45 => array(
        'name' => '龙殿',
        'desc' => '龙殿往哪里走呢？',
        'exits' => array(
            'left' => array('name' => '后宫', 'dty' => 4),
        ),
    ),
    46 => array(
        'name' => '彩凤殿',
        'desc' => '彩凤殿往哪里走呢？',
        'exits' => array(
            'right' => array('name' => '后宫', 'dty' => 4),
        ),
    ),
    47 => array(
        'name' => '玄武殿',
        'desc' => '玄武殿往哪里走呢？',
        'exits' => array(
            'up' => array('name' => '华乐宫', 'dty' => 21),
            'down' => array('name' => '天王殿', 'dty' => 34),
        ),
    ),
    48 => array(
        'name' => '青龙殿',
        'desc' => '青龙殿往哪里走呢？',
        'exits' => array(
            'left' => array('name' => '天王殿', 'dty' => 34),
        ),
    ),
);

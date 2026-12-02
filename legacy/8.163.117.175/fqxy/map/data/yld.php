<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '山门',
        'desc' => '山门往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'right' => array(
                'name' => '山洞',
                'dty' => 2,
            ),
        ),
    ),
    array(
        'name' => '山洞',
        'desc' => '山洞往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '山洞',
                'dty' => 2,
            ),
            'left' => array(
                'name' => '山门',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '山洞',
        'desc' => '山洞往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '山洞',
                'dty' => 2,
            ),
            'right' => array(
                'name' => '前牌坊',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '前牌坊',
        'desc' => '前牌坊往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '山洞',
                'dty' => 2,
            ),
            'right' => array(
                'name' => '前花园',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '前花园',
        'desc' => '前花园往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '走廊',
                'dty' => 29,
            ),
            'down' => array(
                'name' => '回廊',
                'dty' => 17,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '前牌坊',
                'dty' => 3,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '回廊',
        'desc' => '回廊往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '前花园',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '小校场',
                'dty' => 9,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '大池塘',
                'dty' => 12,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '小校场',
        'desc' => '小校场往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '回廊',
                'dty' => 17,
            ),
            'down' => array(
                'name' => '大校场',
                'dty' => 7,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '大校场',
        'desc' => '大校场往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '小校场',
                'dty' => 9,
            ),
            'down' => array(
                'name' => '点将台',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '小校场',
                'dty' => 9,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '点将台',
        'desc' => '点将台往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '大校场',
                'dty' => 7,
            ),
        ),
    ),
    array(
        'name' => '小校场',
        'desc' => '小校场往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'right' => array(
                'name' => '大校场',
                'dty' => 7,
            ),
        ),
    ),
    array(
        'name' => '大池塘',
        'desc' => '大池塘往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '冷香亭',
                'dty' => 11,
            ),
            'left' => array(
                'name' => '回廊',
                'dty' => 17,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '冷香亭',
        'desc' => '冷香亭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '大池塘',
                'dty' => 12,
            ),
            'down' => array(
                'name' => '大池塘',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '中牌坊',
                'dty' => 13,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '大池塘',
        'desc' => '大池塘往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '冷香亭',
                'dty' => 11,
            ),
        ),
    ),
    array(
        'name' => '中牌坊',
        'desc' => '中牌坊往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '冷香亭',
                'dty' => 11,
            ),
            'right' => array(
                'name' => '百花亭',
                'dty' => 14,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '百花亭',
        'desc' => '百花亭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '百花园',
                'dty' => 25,
            ),
            'left' => array(
                'name' => '中牌坊',
                'dty' => 13,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '石桥',
                'dty' => 15,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '石桥',
        'desc' => '石桥往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '百花亭',
                'dty' => 14,
            ),
            'right' => array(
                'name' => '回廊',
                'dty' => 17,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '回廊',
        'desc' => '回廊往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '回廊',
                'dty' => 17,
            ),
            'left' => array(
                'name' => '石桥',
                'dty' => 15,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '回廊',
        'desc' => '回廊往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '回廊',
                'dty' => 17,
            ),
            'left' => array(
                'name' => '湖心亭',
                'dty' => 18,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '后牌坊',
                'dty' => 19,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '湖心亭',
        'desc' => '湖心亭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'right' => array(
                'name' => '回廊',
                'dty' => 17,
            ),
        ),
    ),
    array(
        'name' => '后牌坊',
        'desc' => '后牌坊往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '回廊',
                'dty' => 17,
            ),
            'right' => array(
                'name' => '后院',
                'dty' => 20,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '后院',
        'desc' => '后院往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '花圃',
                'dty' => 24,
            ),
            'down' => array(
                'name' => '花圃',
                'dty' => 24,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '后牌坊',
                'dty' => 19,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '月牙门',
                'dty' => 21,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '月牙门',
        'desc' => '月牙门往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '后院',
                'dty' => 20,
            ),
            'right' => array(
                'name' => '天香居',
                'dty' => 22,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '天香居',
        'desc' => '天香居往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '月牙门',
                'dty' => 21,
            ),
        ),
    ),
    array(
        'name' => '花圃',
        'desc' => '花圃往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '后院',
                'dty' => 20,
            ),
        ),
    ),
    array(
        'name' => '花圃',
        'desc' => '花圃往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '后院',
                'dty' => 20,
            ),
        ),
    ),
    array(
        'name' => '百花园',
        'desc' => '百花园往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '百花亭',
                'dty' => 14,
            ),
            'down' => array(
                'name' => '菊园',
                'dty' => 26,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '兰园',
                'dty' => 27,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '梅园',
                'dty' => 28,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '菊园',
        'desc' => '菊园往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '百花园',
                'dty' => 25,
            ),
        ),
    ),
    array(
        'name' => '兰园',
        'desc' => '兰园往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'right' => array(
                'name' => '兰园',
                'dty' => 27,
            ),
        ),
    ),
    array(
        'name' => '梅园',
        'desc' => '梅园往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '梅园',
                'dty' => 28,
            ),
        ),
    ),
    array(
        'name' => '走廊',
        'desc' => '走廊往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '会客厅',
                'dty' => 30,
            ),
            'down' => array(
                'name' => '前花园',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '会客厅',
        'desc' => '会客厅往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '雅室',
                'dty' => 32,
            ),
            'down' => array(
                'name' => '走廊',
                'dty' => 29,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '雅室',
                'dty' => 32,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '碧荷轩',
                'dty' => 33,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '雅室',
        'desc' => '雅室往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '会客厅',
                'dty' => 30,
            ),
        ),
    ),
    array(
        'name' => '雅室',
        'desc' => '雅室往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'right' => array(
                'name' => '会客厅',
                'dty' => 30,
            ),
        ),
    ),
    array(
        'name' => '碧荷轩',
        'desc' => '碧荷轩往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '水榭',
                'dty' => 37,
            ),
            'left' => array(
                'name' => '会客厅',
                'dty' => 30,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '水榭',
        'desc' => '水榭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '碧荷轩',
                'dty' => 33,
            ),
            'right' => array(
                'name' => '水榭',
                'dty' => 37,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '水榭',
        'desc' => '水榭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '水榭',
                'dty' => 37,
            ),
            'right' => array(
                'name' => '水榭',
                'dty' => 37,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '水榭',
        'desc' => '水榭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '水榭',
                'dty' => 37,
            ),
            'right' => array(
                'name' => '水榭',
                'dty' => 37,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '水榭',
        'desc' => '水榭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'up' => array(
                'name' => '瀑布',
                'dty' => 38,
            ),
            'left' => array(
                'name' => '水榭',
                'dty' => 37,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '瀑布',
        'desc' => '瀑布往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'down' => array(
                'name' => '水榭',
                'dty' => 37,
            ),
            'right' => array(
                'name' => '石亭',
                'dty' => 39,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '石亭',
        'desc' => '石亭往哪里走呢？',
        'gw' => './gw/yld.php',
        'exits' => array(
            'left' => array(
                'name' => '瀑布',
                'dty' => 38,
            ),
        ),
    ),
);

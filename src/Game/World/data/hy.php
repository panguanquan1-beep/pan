<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '城南荒野(0，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(0，1)(危)',
                'dty' => 25,
            ),
            'right' => array(
                'name' => '城南荒野(1，0)(危)',
                'dty' => 26,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(1，2)(危)',
                'dty' => 6,
            ),
            'down' => array(
                'name' => '城南荒野(1，0)(危)',
                'dty' => 26,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(0，1)(危)',
                'dty' => 25,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(2，1)(危)',
                'dty' => 2,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(2，2)(危)',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '城南荒野(2，0)(危)',
                'dty' => 28,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(1，1)(危)',
                'dty' => 1,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(3，1)(危)',
                'dty' => 3,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(3，2)(危)',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '城南荒野(3，0)(危)',
                'dty' => 27,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(2，1)(危)',
                'dty' => 2,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(4，1)',
                'dty' => 4,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(4，2)(危)',
                'dty' => 9,
            ),
            'down' => array(
                'name' => '城南荒野(4，0)(危)',
                'dty' => 30,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(3，1)(危)',
                'dty' => 3,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(5，1)(危)',
                'dty' => 32,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(0，3)',
                'dty' => 10,
            ),
            'down' => array(
                'name' => '城南荒野(0，1)(危)',
                'dty' => 25,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(1，2)',
                'dty' => 6,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(1，3)',
                'dty' => 11,
            ),
            'down' => array(
                'name' => '城南荒野(1，1)',
                'dty' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(0，2)',
                'dty' => 5,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(2，2)',
                'dty' => 7,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(2，3)',
                'dty' => 12,
            ),
            'down' => array(
                'name' => '城南荒野(2，1)(危)',
                'dty' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(1，2)(危)',
                'dty' => 6,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(3，2)',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(3，3)(危)',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '城南荒野(3，1)',
                'dty' => 3,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(2，2)(危)',
                'dty' => 7,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(4，2)',
                'dty' => 9,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(4，3)(危)',
                'dty' => 14,
            ),
            'down' => array(
                'name' => '城南荒野(4，1)(危)',
                'dty' => 4,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(3，2)(危)',
                'dty' => 8,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(5，2)(危)',
                'dty' => 33,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(0，4)',
                'dty' => 15,
            ),
            'down' => array(
                'name' => '城南荒野(0，2)',
                'dty' => 5,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(1，3)',
                'dty' => 11,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(1，4)',
                'dty' => 16,
            ),
            'down' => array(
                'name' => '城南荒野(1，2)',
                'dty' => 6,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(0，3)',
                'dty' => 10,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(2，3)',
                'dty' => 12,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(2，4)',
                'dty' => 17,
            ),
            'down' => array(
                'name' => '城南荒野(2，2)(危)',
                'dty' => 7,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(1，3)(危)',
                'dty' => 11,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(3，3)',
                'dty' => 13,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(3，4)(危)',
                'dty' => 18,
            ),
            'down' => array(
                'name' => '城南荒野(3，2)',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(2，3)(危)',
                'dty' => 12,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(4，3)',
                'dty' => 14,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(4，4)(危)',
                'dty' => 19,
            ),
            'down' => array(
                'name' => '城南荒野(4，2)(危)',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(3，3)(危)',
                'dty' => 13,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(5，3)(危)',
                'dty' => 34,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(0，5)',
                'dty' => 20,
            ),
            'down' => array(
                'name' => '城南荒野(0，3)',
                'dty' => 10,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(1，4)',
                'dty' => 16,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(1，5)',
                'dty' => 21,
            ),
            'down' => array(
                'name' => '城南荒野(1，3)',
                'dty' => 11,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(0，4)',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(2，4)',
                'dty' => 17,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(2，5)',
                'dty' => 22,
            ),
            'down' => array(
                'name' => '城南荒野(2，3)(危)',
                'dty' => 12,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(1，4)(危)',
                'dty' => 16,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(3，4)',
                'dty' => 18,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(3，5)(危)',
                'dty' => 23,
            ),
            'down' => array(
                'name' => '城南荒野(3，3)',
                'dty' => 13,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(2，4)(危)',
                'dty' => 17,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(4，4)',
                'dty' => 19,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(4，5)(危)',
                'dty' => 24,
            ),
            'down' => array(
                'name' => '城南荒野(4，3)(危)',
                'dty' => 14,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(3，4)(危)',
                'dty' => 18,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(5，5)(危)',
                'dty' => 35,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(0，4)',
                'dty' => 15,
            ),
            'right' => array(
                'name' => '城南荒野(1，5)',
                'dty' => 21,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(1，4)',
                'dty' => 16,
            ),
            'left' => array(
                'name' => '城南荒野(0，5)',
                'dty' => 20,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(2，5)',
                'dty' => 22,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(2，4)(危)',
                'dty' => 17,
            ),
            'left' => array(
                'name' => '城南荒野(1，5)(危)',
                'dty' => 21,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(3，5)',
                'dty' => 23,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(3，4)',
                'dty' => 18,
            ),
            'left' => array(
                'name' => '城南荒野(2，5)(危)',
                'dty' => 22,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(4，5)',
                'dty' => 24,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 210,
                'name' => '猎户',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(4，4)(危)',
                'dty' => 19,
            ),
            'left' => array(
                'name' => '城南荒野(3，5)(危)',
                'dty' => 23,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(5，5)(危)',
                'dty' => 36,
                'seq' => 2,
            ),
            'out' => array(
                'name' => '进入长安城',
                'label' => '进入长安城',
                'dty' => 151,
                'dtx' => 1,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30328,
                'name' => '练习仙法',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30324,
                'name' => '醉道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(0，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(0，2)',
                'dty' => 5,
            ),
            'right' => array(
                'name' => '城南荒野(1，1)',
                'dty' => 1,
                'seq' => 1,
            ),
            'down' => array(
                'name' => '城南荒野(0，1)(危)',
                'dty' => 25,
                'seq' => 2,
            ),
            'x1' => array(
                'name' => '进入高家庄',
                'label' => '进入高家庄',
                'dty' => 20,
                'dtx' => 21,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(1，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(1，1)(危)',
                'dty' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(0，0)',
                'dty' => 0,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(2，0)(危)',
                'dty' => 28,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(3，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(3，1)(危)',
                'dty' => 3,
            ),
            'left' => array(
                'name' => '城南荒野(2，0)(危)',
                'dty' => 28,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(4，0)(危)',
                'dty' => 30,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(2，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(2，1)(危)',
                'dty' => 2,
            ),
            'left' => array(
                'name' => '城南荒野(1，0)(危)',
                'dty' => 26,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(3，0)(危)',
                'dty' => 27,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(5，1)(危)',
                'dty' => 32,
            ),
            'left' => array(
                'name' => '城南荒野(4，0)(危)',
                'dty' => 30,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(6，0)(危)',
                'dty' => 31,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(4，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'gw' => './gw/hy.php',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(4，1)(危)',
                'dty' => 4,
            ),
            'left' => array(
                'name' => '城南荒野(3，0)(危)',
                'dty' => 27,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(5，0)(危)',
                'dty' => 29,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(6，1)(危)',
                'dty' => 37,
            ),
            'left' => array(
                'name' => '城南荒野(6，0)(危)',
                'dty' => 29,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(7，0)(危)',
                'dty' => 52,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(5，1)(危)',
                'dty' => 33,
            ),
            'down' => array(
                'name' => '城南荒野(5，0)(危)',
                'dty' => 29,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(4，1)(危)',
                'dty' => 4,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(6，1)(危)',
                'dty' => 37,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(5，3)(危)',
                'dty' => 34,
            ),
            'down' => array(
                'name' => '城南荒野(5，1)(危)',
                'dty' => 32,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(4，2)(危)',
                'dty' => 9,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(6，2)(危)',
                'dty' => 38,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(5，4)(危)',
                'dty' => 35,
            ),
            'down' => array(
                'name' => '城南荒野(5，2)(危)',
                'dty' => 33,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(4，3)(危)',
                'dty' => 14,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(6，3)(危)',
                'dty' => 39,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(5，5)(危)',
                'dty' => 36,
            ),
            'down' => array(
                'name' => '城南荒野(5，3)(危)',
                'dty' => 34,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(4，4)(危)',
                'dty' => 19,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(6，4)(危)',
                'dty' => 40,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(5，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(5，4)(危)',
                'dty' => 35,
            ),
            'left' => array(
                'name' => '城南荒野(4，5)(危)',
                'dty' => 24,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(6，5)(危)',
                'dty' => 41,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(6，2)(危)',
                'dty' => 38,
            ),
            'down' => array(
                'name' => '城南荒野(6，0)(危)',
                'dty' => 31,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(5，1)(危)',
                'dty' => 32,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(7，1)(危)',
                'dty' => 42,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(6，3)(危)',
                'dty' => 39,
            ),
            'down' => array(
                'name' => '城南荒野(6，1)(危)',
                'dty' => 37,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(5，2)(危)',
                'dty' => 33,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(7，2)(危)',
                'dty' => 43,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(6，4)(危)',
                'dty' => 40,
            ),
            'down' => array(
                'name' => '城南荒野(6，2)(危)',
                'dty' => 38,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(5，3)(危)',
                'dty' => 34,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(7，3)(危)',
                'dty' => 44,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(6，5)(危)',
                'dty' => 41,
            ),
            'down' => array(
                'name' => '城南荒野(6，3)(危)',
                'dty' => 39,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(5，4)(危)',
                'dty' => 35,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(7，4)(危)',
                'dty' => 45,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(6，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(6，4)(危)',
                'dty' => 40,
            ),
            'left' => array(
                'name' => '城南荒野(5，5)(危)',
                'dty' => 36,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(7，5)(危)',
                'dty' => 46,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(7，2)(危)',
                'dty' => 43,
            ),
            'down' => array(
                'name' => '城南荒野(7，0)(危)',
                'dty' => 52,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(6，1)(危)',
                'dty' => 37,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(8，1)(危)',
                'dty' => 47,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30294,
                'name' => '【山猪王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(7，3)(危)',
                'dty' => 44,
            ),
            'down' => array(
                'name' => '城南荒野(7，1)(危)',
                'dty' => 42,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(6，2)(危)',
                'dty' => 38,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(8，3)(危)',
                'dty' => 48,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(7，4)(危)',
                'dty' => 45,
            ),
            'down' => array(
                'name' => '城南荒野(7，2)(危)',
                'dty' => 43,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(6，3)(危)',
                'dty' => 39,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(8，3)(危)',
                'dty' => 49,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(7，5)(危)',
                'dty' => 46,
            ),
            'down' => array(
                'name' => '城南荒野(7，3)(危)',
                'dty' => 44,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(6，4)(危)',
                'dty' => 40,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '城南荒野(8，4)(危)',
                'dty' => 50,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(7，4)(危)',
                'dty' => 45,
            ),
            'left' => array(
                'name' => '城南荒野(6，5)(危)',
                'dty' => 41,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(8，5)(危)',
                'dty' => 51,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，1)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(8，2)(危)',
                'dty' => 48,
            ),
            'down' => array(
                'name' => '城南荒野(8，0)(危)',
                'dty' => 53,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(7，1)(危)',
                'dty' => 42,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 365,
                'name' => '山猪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，2)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(8，3)(危)',
                'dty' => 49,
            ),
            'down' => array(
                'name' => '城南荒野(8，1)(危)',
                'dty' => 47,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(7，2)(危)',
                'dty' => 43,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30291,
                'name' => '土狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30290,
                'name' => '【野狼王】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，3)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(8，4)(危)',
                'dty' => 50,
            ),
            'down' => array(
                'name' => '城南荒野(8，2)(危)',
                'dty' => 48,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(7，3)(危)',
                'dty' => 44,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，4)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(8，5)(危)',
                'dty' => 51,
            ),
            'down' => array(
                'name' => '城南荒野(8，3)(危)',
                'dty' => 49,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野(7，4)(危)',
                'dty' => 45,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，5)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'down' => array(
                'name' => '城南荒野(8，4)(危)',
                'dty' => 50,
            ),
            'left' => array(
                'name' => '城南荒野(7，5)(危)',
                'dty' => 46,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 363,
                'name' => '野兔',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(7，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(7，1)(危)',
                'dty' => 42,
            ),
            'left' => array(
                'name' => '城南荒野(6，0)(危)',
                'dty' => 31,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '城南荒野(8，0)(危)',
                'dty' => 53,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城南荒野(8，0)(危)',
        'desc' => '城南荒野，往哪走呢？ 猎户（3，5），长安城（4，5），高家庄（0，1） 【野狼王】（x,2） 【山猪王】（2,x）',
        'exits' => array(
            'up' => array(
                'name' => '城南荒野(8，1)(危)',
                'dty' => 47,
            ),
            'left' => array(
                'name' => '城南荒野(7，0)(危)',
                'dty' => 52,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 364,
                'name' => '野狼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

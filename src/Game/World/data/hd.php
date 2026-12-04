<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '海底(4,4)',
        'desc' => '海底(4,4)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'down' => array(
                'name' => '海底(4,3)',
                'dty' => 7,
            ),
            'left' => array(
                'name' => '海底(3,4)',
                'dty' => 1,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底莽林(1,4)',
                'dtx' => 3,
                'dty' => 3,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(3,4)',
        'desc' => '海底(3,4)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'down' => array(
                'name' => '海底(3,3)',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '海底(2,4)',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底(4,4)',
                'dty' => 0,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(2,4)',
        'desc' => '海底(2,4)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'down' => array(
                'name' => '海底(2,3)',
                'dty' => 5,
            ),
            'left' => array(
                'name' => '海底(1,4)',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底(3,4)',
                'dty' => 1,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(1,4)',
        'desc' => '海底(1,4)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'down' => array(
                'name' => '海底(1,3)',
                'dty' => 4,
            ),
            'right' => array(
                'name' => '海底(2,4)',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '海底(1,3)',
        'desc' => '海底(1,3)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(1,4)',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '海底(1,2)',
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底(2,3)',
                'dty' => 5,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(2,3)',
        'desc' => '海底(2,3)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(2,4)',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '海底(2,2)',
                'dty' => 10,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海底(1,3)',
                'dty' => 4,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '海底(3,3)',
                'dty' => 6,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '海底(3,3)',
        'desc' => '海底(3,3)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(3,4)',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '海底(3,2)',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海底(2,3)',
                'dty' => 5,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '海底(4,3)',
                'dty' => 7,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '海底(4,3)',
        'desc' => '海底(4,3)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(4,4)',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '海底(4,2)',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海底(3,3)',
                'dty' => 6,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(4,2)',
        'desc' => '海底(4,2)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(4,3)',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '海底(4,1)',
                'dty' => 15,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海底(3,2)',
                'dty' => 9,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(3,2)',
        'desc' => '海底(3,2)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(3,3)',
                'dty' => 6,
            ),
            'down' => array(
                'name' => '海底(3,1)',
                'dty' => 14,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海底(2,2)',
                'dty' => 10,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '海底(4,2)',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '海底(2,2)',
        'desc' => '海底(2,2)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(2,3)',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '海底(2,1)',
                'dty' => 13,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海底(1,2)',
                'seq' => 2,
            ),
            'right' => array(
                'name' => '海底(3,2)',
                'dty' => 9,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '莽林深处(1,2)',
        'desc' => '海底(1,2)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(1,3)',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '海底(1,1)',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底(2,2)',
                'dty' => 10,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(1,1)',
        'desc' => '海底(1,1)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(1,2)',
            ),
            'left' => array(
                'name' => '泾水河(4,4)',
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底(2,1)',
                'dty' => 13,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(2,1)',
        'desc' => '海底(2,1)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(2,2)',
                'dty' => 10,
            ),
            'left' => array(
                'name' => '海底(1,1)',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底(3,1)',
                'dty' => 14,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(3,1)',
        'desc' => '海底(3,1)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(3,2)',
                'dty' => 9,
            ),
            'left' => array(
                'name' => '海底(2,1)',
                'dty' => 13,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海底(4,1)',
                'dty' => 15,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海底(4,1)',
        'desc' => '海底(4,1)往哪里走呢？',
        'gw' => './gw/hd.php',
        'exits' => array(
            'up' => array(
                'name' => '海底(4,2)',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '海底(3,1)',
                'dty' => 14,
                'seq' => 1,
            ),
        ),
    ),
);

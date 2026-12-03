<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '【子母河】(0，0)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(0，1)(危)',
                'label' => '上:【子母河】(0，1)(危)',
                'dty' => 6,
            ),
            'right' => array(
                'name' => '【子母河】(1，0)(危)',
                'label' => '右:【子母河】(1，0)(危)',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(1，0)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(1，1)(危)',
                'label' => '上:【子母河】(1，1)(危)',
                'dty' => 7,
            ),
            'left' => array(
                'name' => '【子母河】(0，0)(危)',
                'label' => '左:【子母河】(0，0)(危)',
                'dty' => 0,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(2，0)(危)',
                'label' => '右:【子母河】(2，0)(危)',
                'dty' => 2,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(2，0)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(2，1)(危)',
                'label' => '上:【子母河】(2，1)(危)',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '【子母河】(1，0)(危)',
                'label' => '左:【子母河】(1，0)(危)',
                'dty' => 1,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(3，0)(危)',
                'label' => '右:【子母河】(3，0)(危)',
                'dty' => 3,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(3，0)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(3，1)(危)',
                'label' => '上:【子母河】(3，1)(危)',
                'dty' => 9,
            ),
            'left' => array(
                'name' => '【子母河】(2，0)(危)',
                'label' => '左:【子母河】(2，0)(危)',
                'dty' => 2,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(4，0)(危)',
                'label' => '右:【子母河】(4，0)(危)',
                'dty' => 4,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(4，0)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(4，1)(危)',
                'label' => '上:【子母河】(4，1)(危)',
                'dty' => 10,
            ),
            'left' => array(
                'name' => '【子母河】(3，0)(危)',
                'label' => '左:【子母河】(3，0)(危)',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(5，0)(危)',
                'label' => '右:【子母河】(5，0)(危)',
                'dty' => 5,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '汲水道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '【子母河】(5，0)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(5，1)(危)',
                'label' => '上:【子母河】(5，1)(危)',
                'dty' => 11,
            ),
            'left' => array(
                'name' => '【子母河】(4，0)(危)',
                'label' => '左:【子母河】(4，0)(危)',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(0，1)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(0，2)(危)',
                'label' => '上:【子母河】(0，2)(危)',
                'dty' => 12,
            ),
            'down' => array(
                'name' => '【子母河】(0，0)(危)',
                'label' => '下:【子母河】(0，0)(危)',
                'dty' => 0,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(1，1)(危)',
                'label' => '右:【子母河】(1，1)(危)',
                'dty' => 7,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(1，1)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(1，2)(危)',
                'label' => '上:【子母河】(1，2)(危)',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '【子母河】(1，0)(危)',
                'label' => '下:【子母河】(1，0)(危)',
                'dty' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(0，1)(危)',
                'label' => '左:【子母河】(0，1)(危)',
                'dty' => 6,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(2，1)(危)',
                'label' => '右:【子母河】(2，1)(危)',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(2，1)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(2，2)(危)',
                'label' => '上:【子母河】(2，2)(危)',
                'dty' => 14,
            ),
            'down' => array(
                'name' => '【子母河】(2，0)(危)',
                'label' => '下:【子母河】(2，0)(危)',
                'dty' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(1，1)(危)',
                'label' => '左:【子母河】(1，1)(危)',
                'dty' => 7,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(3，1)(危)',
                'label' => '右:【子母河】(3，1)(危)',
                'dty' => 9,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(3，1)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(3，2)(危)',
                'label' => '上:【子母河】(3，2)(危)',
                'dty' => 15,
            ),
            'down' => array(
                'name' => '【子母河】(3，0)(危)',
                'label' => '下:【子母河】(3，0)(危)',
                'dty' => 3,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(2，1)(危)',
                'label' => '左:【子母河】(2，1)(危)',
                'dty' => 8,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(4，1)(危)',
                'label' => '右:【子母河】(4，1)(危)',
                'dty' => 10,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '汲水道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '【子母河】(4，1)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(4，2)(危)',
                'label' => '上:【子母河】(4，2)(危)',
                'dty' => 16,
            ),
            'down' => array(
                'name' => '【子母河】(4，0)(危)',
                'label' => '下:【子母河】(4，0)(危)',
                'dty' => 4,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(3，1)(危)',
                'label' => '左:【子母河】(3，1)(危)',
                'dty' => 9,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(5，1)(危)',
                'label' => '右:【子母河】(5，1)(危)',
                'dty' => 11,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(5，1)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(5，2)(危)',
                'label' => '上:【子母河】(5，2)(危)',
                'dty' => 17,
            ),
            'down' => array(
                'name' => '【子母河】(5，0)(危)',
                'label' => '下:【子母河】(5，0)(危)',
                'dty' => 5,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(4，1)(危)',
                'label' => '左:【子母河】(4，1)(危)',
                'dty' => 10,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(0，2)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(0，3)(危)',
                'label' => '上:【子母河】(0，3)(危)',
                'dty' => 18,
            ),
            'down' => array(
                'name' => '【子母河】(0，1)(危)',
                'label' => '下:【子母河】(0，1)(危)',
                'dty' => 6,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(1，2)(危)',
                'label' => '右:【子母河】(1，2)(危)',
                'dty' => 13,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '汲水道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '【子母河】(1，2)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(1，3)(危)',
                'label' => '上:【子母河】(1，3)(危)',
                'dty' => 19,
            ),
            'down' => array(
                'name' => '【子母河】(1，1)(危)',
                'label' => '下:【子母河】(1，1)(危)',
                'dty' => 7,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(0，2)(危)',
                'label' => '左:【子母河】(0，2)(危)',
                'dty' => 12,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(2，2)(危)',
                'label' => '右:【子母河】(2，2)(危)',
                'dty' => 14,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 723,
                'name' => '【噬月天狼】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '【子母河】(2，2)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(2，3)(危)',
                'label' => '上:【子母河】(2，3)(危)',
                'dty' => 20,
            ),
            'down' => array(
                'name' => '【子母河】(2，1)(危)',
                'label' => '下:【子母河】(2，1)(危)',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(1，2)(危)',
                'label' => '左:【子母河】(1，2)(危)',
                'dty' => 13,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(3，2)(危)',
                'label' => '右:【子母河】(3，2)(危)',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(3，2)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(3，3)(危)',
                'label' => '上:【子母河】(3，3)(危)',
                'dty' => 21,
            ),
            'down' => array(
                'name' => '【子母河】(3，1)(危)',
                'label' => '下:【子母河】(3，1)(危)',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(2，2)(危)',
                'label' => '左:【子母河】(2，2)(危)',
                'dty' => 14,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(4，2)(危)',
                'label' => '右:【子母河】(4，2)(危)',
                'dty' => 16,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(4，2)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(4，3)(危)',
                'label' => '上:【子母河】(4，3)(危)',
                'dty' => 22,
            ),
            'down' => array(
                'name' => '【子母河】(4，1)(危)',
                'label' => '下:【子母河】(4，1)(危)',
                'dty' => 10,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(3，2)(危)',
                'label' => '左:【子母河】(3，2)(危)',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【子母河】(5，2)(危)',
                'label' => '右:【子母河】(5，2)(危)',
                'dty' => 17,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '汲水道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '【子母河】(5，2)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【子母河】(5，3)(危)',
                'label' => '上:【子母河】(5，3)(危)',
                'dty' => 23,
            ),
            'down' => array(
                'name' => '【子母河】(5，1)(危)',
                'label' => '下:【子母河】(5，1)(危)',
                'dty' => 11,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【子母河】(4，2)(危)',
                'label' => '左:【子母河】(4，2)(危)',
                'dty' => 16,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(0，3)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '【子母河】(0，2)(危)',
                'label' => '下:【子母河】(0，2)(危)',
                'dty' => 12,
            ),
            'right' => array(
                'name' => '【子母河】(1，3)(危)',
                'label' => '右:【子母河】(1，3)(危)',
                'dty' => 19,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(1，3)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '【子母河】(1，2)(危)',
                'label' => '下:【子母河】(1，2)(危)',
                'dty' => 13,
            ),
            'left' => array(
                'name' => '【子母河】(0，3)(危)',
                'label' => '左:【子母河】(0，3)(危)',
                'dty' => 18,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(2，3)(危)',
                'label' => '右:【子母河】(2，3)(危)',
                'dty' => 20,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '汲水道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '【子母河】(2，3)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '【子母河】(2，2)(危)',
                'label' => '下:【子母河】(2，2)(危)',
                'dty' => 14,
            ),
            'left' => array(
                'name' => '【子母河】(1，3)(危)',
                'label' => '左:【子母河】(1，3)(危)',
                'dty' => 19,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(3，3)(危)',
                'label' => '右:【子母河】(3，3)(危)',
                'dty' => 21,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(3，3)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '【子母河】(3，2)(危)',
                'label' => '下:【子母河】(3，2)(危)',
                'dty' => 15,
            ),
            'left' => array(
                'name' => '【子母河】(2，3)(危)',
                'label' => '左:【子母河】(2，3)(危)',
                'dty' => 20,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(4，3)(危)',
                'label' => '右:【子母河】(4，3)(危)',
                'dty' => 22,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '汲水道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '【子母河】(4，3)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '【子母河】(4，2)(危)',
                'label' => '下:【子母河】(4，2)(危)',
                'dty' => 16,
            ),
            'left' => array(
                'name' => '【子母河】(3，3)(危)',
                'label' => '左:【子母河】(3，3)(危)',
                'dty' => 21,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '【子母河】(5，3)(危)',
                'label' => '右:【子母河】(5，3)(危)',
                'dty' => 23,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【子母河】(5，3)(危)',
        'desc' => '拍卖市场',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'left',
            ),
            array(
                'n' => 1,
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '【子母河】(5，2)(危)',
                'label' => '下:【子母河】(5，2)(危)',
                'dty' => 17,
            ),
            'left' => array(
                'name' => '【子母河】(4，3)(危)',
                'label' => '左:【子母河】(4，3)(危)',
                'dty' => 22,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '汲水道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

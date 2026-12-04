<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '密室(0,0)',
        'desc' => '密室(0,0)：国家神兽在此，击败后结算城池占领。',
        'exits' => array(
            'down' => array(
                'name' => '神兽守卫(1,0)',
                'dty' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32050,
                'name' => '国家神兽',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '神兽守卫(1,0)',
        'desc' => '神兽守卫(1,0)往哪里走呢？(提示：需要击败四大神兽守卫后密室大门方可从这里通往密室)',
        'exits' => array(
            'up' => array(
                'name' => '密室(0,0)',
                'dty' => 0,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '神兽守卫(2,0)',
                'dty' => 6,
            ),
            'right' => array(
                'name' => '神兽守卫(1,1)',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '神兽守卫(1,1)',
        'desc' => '神兽守卫(1,1)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '神兽守卫(2,1)',
                'dty' => 5,
            ),
            'left' => array(
                'name' => '神兽守卫(1,0)',
                'dty' => 1,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(1,2)',
                'dty' => 3,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(1,2)',
        'desc' => '无名(1,2)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '中门(2,2)',
                'dty' => 4,
            ),
            'left' => array(
                'name' => '神兽守卫(1,1)',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '中门(2,2)',
        'desc' => '中门(2,2)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(1,2)',
                'dty' => 3,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '无名(3,2)',
                'dty' => 9,
            ),
            'right' => array(
                'name' => '无名(2,3)',
                'dty' => 7,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '神兽守卫(2,1)',
        'desc' => '神兽守卫(2,1)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '神兽守卫(1,1)',
                'dty' => 2,
            ),
            'left' => array(
                'name' => '神兽守卫(2,0)',
                'dty' => 6,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '中门(2,2)',
                'dty' => 4,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '神兽守卫(2,0)',
        'desc' => '神兽守卫(2,0)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '神兽守卫(1,0)',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '神兽守卫(2,1)',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(2,3)',
        'desc' => '无名(2,3)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '大门(3,3)',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '中门(2,2)',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '大门(3,3)',
        'desc' => '大门(3,3)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(2,3)',
                'dty' => 7,
                'seq' => 2,
            ),
            'down' => array(
                'name' => '无名(4,3)',
                'dty' => 10,
            ),
            'left' => array(
                'name' => '无名(3,2)',
                'dty' => 9,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(3,2)',
        'desc' => '无名(3,2)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '中门(2,2)',
                'dty' => 4,
            ),
            'right' => array(
                'name' => '大门(3,3)',
                'dty' => 8,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(4,3)',
        'desc' => '无名(4,3)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '大门(3,3)',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '无名(5,3)',
                'dty' => 19,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(4,4)',
                'dty' => 11,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(4,4)',
        'desc' => '无名(4,4)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '无名(5,4)',
                'dty' => 18,
            ),
            'left' => array(
                'name' => '无名(4,3)',
                'dty' => 10,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(4,5)',
                'dty' => 12,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(4,5)',
        'desc' => '无名(4,5)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(3,5)',
                'dty' => 17,
            ),
            'left' => array(
                'name' => '无名(4,4)',
                'dty' => 11,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(4,6)',
                'dty' => 13,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(4,6)',
        'desc' => '无名(4,6)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(3,6)',
                'dty' => 14,
            ),
            'left' => array(
                'name' => '无名(4,5)',
                'dty' => 12,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(3,6)',
        'desc' => '无名(3,6)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(2,6)',
                'dty' => 15,
            ),
            'down' => array(
                'name' => '无名(4,6)',
                'dty' => 13,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '无名(3,5)',
                'dty' => 17,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(2,6)',
        'desc' => '无名(2,6)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '无名(3,6)',
                'dty' => 14,
            ),
            'left' => array(
                'name' => '攻方墓地(2,5)',
                'dty' => 16,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '攻方墓地(2,5)',
        'desc' => '攻方墓地(2,5)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '无名(3,5)',
                'dty' => 17,
            ),
            'right' => array(
                'name' => '无名(2,6)',
                'dty' => 15,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(3,5)',
        'desc' => '无名(3,5)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '攻方墓地(2,5)',
                'dty' => 16,
            ),
            'down' => array(
                'name' => '无名(4,5)',
                'dty' => 12,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(3,6)',
                'dty' => 14,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(5,4)',
        'desc' => '无名(5,4)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(4,4)',
                'dty' => 11,
            ),
            'down' => array(
                'name' => '入口通道(6,4)',
                'dty' => 26,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '无名(5,3)',
                'dty' => 19,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(5,3)',
        'desc' => '无名(5,3)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(4,3)',
                'dty' => 10,
            ),
            'left' => array(
                'name' => '无名(5,2)',
                'dty' => 20,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(5,4)',
                'dty' => 18,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(5,2)',
        'desc' => '无名(5,2)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '无名(6,2)',
                'dty' => 25,
            ),
            'left' => array(
                'name' => '无名(5,1)',
                'dty' => 21,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(5,3)',
                'dty' => 19,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(5,1)',
        'desc' => '无名(5,1)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '无名(6,1)',
                'dty' => 24,
            ),
            'left' => array(
                'name' => '守方墓地(5,0)',
                'dty' => 22,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(5,2)',
                'dty' => 20,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '守方墓地(5,0)',
        'desc' => '守方墓地(5,0)往哪里走呢？',
        'exits' => array(
            'down' => array(
                'name' => '无名(6,0)',
                'dty' => 23,
            ),
            'right' => array(
                'name' => '无名(5,1)',
                'dty' => 21,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(6,0)',
        'desc' => '无名(6,0)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '守方墓地(5,0)',
                'dty' => 22,
            ),
            'right' => array(
                'name' => '无名(6,1)',
                'dty' => 24,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(6,1)',
        'desc' => '无名(6,1)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(5,1)',
                'dty' => 21,
            ),
            'left' => array(
                'name' => '无名(6,0)',
                'dty' => 23,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '无名(6,2)',
                'dty' => 25,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '无名(6,2)',
        'desc' => '无名(6,2)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(5,2)',
                'dty' => 20,
            ),
            'left' => array(
                'name' => '无名(6,1)',
                'dty' => 24,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '入口通道(6,4)',
        'desc' => '入口通道(6,4)往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '无名(5,4)',
                'dty' => 18,
            ),
            'right' => array(
                'name' => '无名(6,5)',
                'dty' => 27,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '无名(6,5)',
        'desc' => '无名(6,5)往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '入口通道(6,4)',
                'dty' => 26,
            ),
        ),
    ),
);

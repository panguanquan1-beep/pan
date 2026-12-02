<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '【止戈镇中心】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【止戈镇北】',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '【止戈镇南】',
                'dty' => 6,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '【止戈镇西】',
                'dty' => 11,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '【止戈镇东】',
                'dty' => 16,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【止戈镇北】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【北郊边界】',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '【止戈镇中心】',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【北郊边界】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【北郊荒野】',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '【止戈镇北】',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【北郊荒野】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【北郊深处】',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '【北郊边界】',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【北郊深处】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【北郊腹地】',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '【北郊荒野】',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【北郊腹地】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'down' => array(
                'name' => '【北郊深处】',
                'dty' => 4,
            ),
        ),
    ),
    array(
        'name' => '【止戈镇南】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【止戈镇中心】',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '【南郊边界】',
                'dty' => 7,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【南郊边界】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【止戈镇南】',
                'dty' => 6,
            ),
            'down' => array(
                'name' => '【南郊荒野】',
                'dty' => 8,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【南郊荒野】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【南郊边界】',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '【南郊深处】',
                'dty' => 9,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【南郊深处】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【南郊荒野】',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '【南郊腹地】',
                'dty' => 10,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【南郊腹地】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'up' => array(
                'name' => '【南郊深处】',
                'dty' => 9,
            ),
        ),
    ),
    array(
        'name' => '【止戈镇西】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【西郊边界】',
                'dty' => 12,
            ),
            'right' => array(
                'name' => '【止戈镇中心】',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【西郊边界】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【西郊荒野】',
                'dty' => 13,
            ),
            'right' => array(
                'name' => '【止戈镇西】',
                'dty' => 11,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【西郊荒野】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【西郊深处】',
                'dty' => 14,
            ),
            'right' => array(
                'name' => '【西郊边界】',
                'dty' => 12,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【西郊深处】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【西郊腹地】',
                'dty' => 15,
            ),
            'right' => array(
                'name' => '【西郊荒野】',
                'dty' => 13,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【西郊腹地】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'right' => array(
                'name' => '【西郊深处】',
                'dty' => 14,
            ),
        ),
    ),
    array(
        'name' => '【止戈镇东】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【止戈镇中心】',
                'dty' => 0,
            ),
            'right' => array(
                'name' => '【东郊边界】',
                'dty' => 17,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【东郊边界】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【止戈镇东】',
                'dty' => 16,
            ),
            'right' => array(
                'name' => '【东郊荒野】',
                'dty' => 18,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【东郊荒野】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【东郊边界】',
                'dty' => 17,
            ),
            'right' => array(
                'name' => '【东郊深处】',
                'dty' => 19,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【东郊深处】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【东郊荒野】',
                'dty' => 18,
            ),
            'right' => array(
                'name' => '【东郊腹地】',
                'dty' => 20,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【东郊腹地】',
        'desc' => '山雨欲来的止戈镇，处处是险地！',
        'exits' => array(
            'left' => array(
                'name' => '【东郊深处】',
                'dty' => 19,
            ),
        ),
    ),
);

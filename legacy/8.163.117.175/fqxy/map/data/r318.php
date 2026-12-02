<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '竹亭(危)',
        'exits' => array(
            'up' => array(
                'name' => '紫竹林',
                'label' => '上:紫竹林',
                'dty' => 1,
            ),
            'left' => array(
                'name' => '洞前广场',
                'label' => '左:洞前广场',
                'dty' => 2,
                'dtx' => 13,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30195,
                'name' => '[活动]棉铃虫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '紫竹林(危)',
        'body' => array(
            array(
                't' => '发现新区域',
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '竹亭',
                'label' => '下:竹亭',
                'dty' => 0,
            ),
            'x1' => array(
                'name' => '进入紫竹林',
                'label' => '进入紫竹林',
                'seq' => 1,
            ),
        ),
    ),
);

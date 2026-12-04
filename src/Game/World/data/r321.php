<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '泌玉殿(危)',
        'exits' => array(
            'up' => array(
                'name' => '餐房',
                'label' => '上:餐房',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '广场',
                'label' => '下:广场',
                'dty' => 1,
                'dtx' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '卧龙阁',
                'label' => '左:卧龙阁',
                'dty' => 2,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '练功堂',
                'label' => '右:练功堂',
                'dty' => 1,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 175,
                'name' => '金背海马',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '练功堂(危)',
        'exits' => array(
            'left' => array(
                'name' => '泌玉殿',
                'label' => '左:泌玉殿',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 183,
                'name' => '龙王九子之睚眦',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '卧龙阁(危)',
        'exits' => array(
            'right' => array(
                'name' => '泌玉殿',
                'label' => '右:泌玉殿',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30224,
                'name' => '龙宫太子龙少爷',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 182,
                'name' => '龙王九子之狴犴',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 180,
                'name' => '龙表弟',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '餐房(危)',
        'exits' => array(
            'down' => array(
                'name' => '泌玉殿',
                'label' => '下:泌玉殿',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30219,
                'name' => '龙王九子之饕餮（师门）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30220,
                'name' => '厨子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

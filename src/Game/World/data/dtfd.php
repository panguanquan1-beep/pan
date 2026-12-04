<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '洞天福地第一层',
        'desc' => '洞天福地的第一层，铜钱小妖在此出没。',
        'exits' => array(
            'down' => array(
                'name' => '洞天福地第二层',
                'dty' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31101,
                'name' => '铜钱小妖',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '洞天福地第二层',
        'desc' => '洞天福地的第二层，金钱小妖在此出没。',
        'exits' => array(
            'up' => array(
                'name' => '洞天福地第一层',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '洞天福地第三层',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31102,
                'name' => '金钱小妖',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '洞天福地第三层',
        'desc' => '洞天福地的第三层，铜钱小妖更为凶猛。',
        'exits' => array(
            'up' => array(
                'name' => '洞天福地第二层',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '洞天福地第四层',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31101,
                'name' => '铜钱小妖',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '洞天福地第四层',
        'desc' => '洞天福地的第四层，金钱小妖更为凶猛。',
        'exits' => array(
            'up' => array(
                'name' => '洞天福地第三层',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '洞天福地第五层',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31102,
                'name' => '金钱小妖',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '洞天福地第五层',
        'desc' => '洞天福地的第五层，小妖成群结队。',
        'exits' => array(
            'up' => array(
                'name' => '洞天福地第四层',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '洞天福地第六层',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31101,
                'name' => '铜钱小妖',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '洞天福地第六层',
        'desc' => '洞天福地的第六层，接近通天之处。',
        'exits' => array(
            'up' => array(
                'name' => '洞天福地第五层',
                'dty' => 4,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31102,
                'name' => '金钱小妖',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
);

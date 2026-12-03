<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '轮回幻境第一世',
        'desc' => '轮回三世，笑看今生。这里是轮回幻境的第一世。',
        'exits' => array(
            'down' => array(
                'name' => '轮回幻境第二世',
                'dty' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31111,
                'name' => '轮回阴魂',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '轮回幻境第二世',
        'desc' => '轮回三世，笑看今生。这里是轮回幻境的第二世。',
        'exits' => array(
            'up' => array(
                'name' => '轮回幻境第一世',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '轮回幻境第三世',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31112,
                'name' => '轮回煞气',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '轮回幻境第三世',
        'desc' => '轮回三世，笑看今生。这里是轮回幻境的第三世。',
        'exits' => array(
            'up' => array(
                'name' => '轮回幻境第二世',
                'dty' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31113,
                'name' => '轮回魔影',
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'after_name',
            ),
        ),
    ),
);

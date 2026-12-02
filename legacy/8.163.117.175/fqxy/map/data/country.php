<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '国家广场',
        'desc' => '满眼的烈焰闪电，蟠螭和火乌欢叫着。',
        'exits' => array(
            'down' => array(
                'name' => '玄武大街',
                'dty' => 1,
                'dtx' => 1,
                'seq' => 1,
            ),
            'up' => array(
                'name' => '国家大厅',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32001,
                'name' => '大地战旗',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32002,
                'name' => '霸下雕像',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32003,
                'name' => '星钻盾雕像',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32023,
                'name' => '万寿山引路人',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '国家大厅',
        'desc' => '国家事务中枢，向上通往名人堂，向下回广场，左通要塞，右通议会。',
        'exits' => array(
            'down' => array(
                'name' => '国家广场',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '国家要塞',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '国家议会',
                'dty' => 2,
                'seq' => 1,
            ),
            'up' => array(
                'name' => '国家名人堂',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32004,
                'name' => '国家精炼台',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32005,
                'name' => '黑龙精炼台',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32006,
                'name' => '国家占领情况',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'below_img',
            ),
            array(
                'id' => 32007,
                'name' => '国家专员土娃',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'below_img',
            ),
            array(
                'id' => 32008,
                'name' => '国家人事',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '国家议会',
        'desc' => '国民可在此捐献材料与银两，查看国家资源和水晶珠。',
        'exits' => array(
            'left' => array(
                'name' => '国家大厅',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32009,
                'name' => '国家资源查看',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32010,
                'name' => '水晶珠',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '国家要塞',
        'desc' => '逐级升级的国家操场。',
        'exits' => array(
            'right' => array(
                'name' => '国家大厅',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32011,
                'name' => '国家要塞操场',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
        ),
    ),
    array(
        'name' => '国家名人堂',
        'desc' => '君主、副君主、军团长的雕像所在。',
        'exits' => array(
            'down' => array(
                'name' => '国家大厅',
                'dty' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '国家水池',
                'dty' => 5,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '国家花园',
                'dty' => 6,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32017,
                'name' => '君主雕像',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32018,
                'name' => '副君主雕像',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32019,
                'name' => '军团长雕像',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
        ),
    ),
    array(
        'name' => '国家水池',
        'desc' => '国家荣耀石兑换升级处，国家喷泉为固定设施。',
        'exits' => array(
            'right' => array(
                'name' => '国家名人堂',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32020,
                'name' => '国家荣耀石兑换升级',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
            array(
                'id' => 32021,
                'name' => '国家喷泉',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '国家花园',
        'desc' => '国家赐福修炼台所在。',
        'exits' => array(
            'left' => array(
                'name' => '国家名人堂',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 32022,
                'name' => '国家赐福修炼台',
                'cmd' => 32000,
                'color' => '#7a3b00',
                'pos' => 'above_img',
            ),
        ),
    ),
);

<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '兵马俑阵(危)',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                'n' => 2,
            ),
            array(
                't' => '发现新区域',
            ),
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '始皇陵',
                'label' => '左:始皇陵',
                'dty' => 92,
                'dtx' => 1,
            ),
            'right' => array(
                'name' => '兵马俑前阵（挑战）',
                'label' => '右:兵马俑前阵（挑战）',
                'dty' => 1,
                'seq' => 1,
            ),
            'x1' => array(
                'name' => '进入兵马俑阵',
                'label' => '进入兵马俑阵',
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 143,
                'name' => '兵马俑',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 143,
                'name' => '兵马俑',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '兵马俑前阵（挑战）(危)',
        'exits' => array(
            'up' => array(
                'name' => '马刀墓室',
                'label' => '上:马刀墓室',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '长戟墓室',
                'label' => '下:长戟墓室',
                'dty' => 3,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '兵马俑阵',
                'label' => '左:兵马俑阵',
                'dty' => 0,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '兵马俑中阵',
                'label' => '右:兵马俑中阵',
                'dty' => 4,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '马刀墓室',
        'desc' => '这里是马刀兵俑的墓室！',
        'exits' => array(
            'down' => array(
                'name' => '兵马俑前阵（挑战）',
                'label' => '下:兵马俑前阵（挑战）',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '长戟墓室',
        'desc' => '魔化长戟兵俑的墓室。',
        'exits' => array(
            'up' => array(
                'name' => '兵马俑前阵（挑战）',
                'label' => '上:兵马俑前阵（挑战）',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '兵马俑中阵(危)',
        'exits' => array(
            'up' => array(
                'name' => '近卫墓室',
                'label' => '上:近卫墓室',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '猛将墓室',
                'label' => '下:猛将墓室',
                'dty' => 5,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '兵马俑前阵（挑战）',
                'label' => '左:兵马俑前阵（挑战）',
                'dty' => 1,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '统帅墓室',
                'label' => '右:统帅墓室',
                'dty' => 6,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30133,
                'name' => '落雨神',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '猛将墓室(危)',
        'exits' => array(
            'up' => array(
                'name' => '兵马俑中阵',
                'label' => '上:兵马俑中阵',
                'dty' => 4,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30135,
                'name' => '【魔化猛将兵俑】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '统帅墓室(危)',
        'exits' => array(
            'left' => array(
                'name' => '兵马俑中阵',
                'label' => '左:兵马俑中阵',
                'dty' => 4,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30136,
                'name' => '【魔化统帅兵俑】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '近卫墓室(危)',
        'exits' => array(
            'down' => array(
                'name' => '兵马俑中阵',
                'label' => '下:兵马俑中阵',
                'dty' => 4,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30134,
                'name' => '【魔化近卫兵俑】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

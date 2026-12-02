<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '山门(危)',
        'exits' => array(
            'up' => array(
                'name' => '小院',
                'label' => '上:小院',
                'dty' => 1,
                'dtx' => 10,
            ),
            'down' => array(
                'name' => '方寸山下',
                'label' => '下:方寸山下',
                'dty' => 1,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '观景台',
                'label' => '右:观景台',
                'dty' => 2,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30249,
                'name' => '山门迎客晨月(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '方寸山下(危)',
        'exits' => array(
            'up' => array(
                'name' => '山门',
                'label' => '上:山门',
                'dty' => 0,
            ),
            'left' => array(
                'name' => '松树林(2,3)',
                'label' => '左:松树林(2,3)',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '土路',
                'label' => '右:土路',
                'dty' => 11,
                'dtx' => 21,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30258,
                'name' => '樵夫（每日）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '观景台(危)',
        'exits' => array(
            'down' => array(
                'name' => '山洞',
                'label' => '下:山洞',
                'dty' => 4,
            ),
            'left' => array(
                'name' => '山门',
                'label' => '左:山门',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30259,
                'name' => '张道陵',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30260,
                'name' => '火狼',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(2,3)(危)',
        'exits' => array(
            'down' => array(
                'name' => '松树林(2,2)',
                'label' => '下:松树林(2,2)',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '松树林(1,3)',
                'label' => '左:松树林(1,3)',
                'dty' => 5,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '方寸山下',
                'label' => '右:方寸山下',
                'dty' => 1,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30270,
                'name' => '？捡起银杏果',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30271,
                'name' => '梅花鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '山洞(危)',
        'exits' => array(
            'up' => array(
                'name' => '观景台',
                'label' => '上:观景台',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '山洞',
                'label' => '下:山洞',
                'dty' => 7,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '松树林(1,3)(危)',
        'exits' => array(
            'down' => array(
                'name' => '松树林(1,2)',
                'label' => '下:松树林(1,2)',
                'dty' => 8,
            ),
            'right' => array(
                'name' => '松树林(2,3)',
                'label' => '右:松树林(2,3)',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30271,
                'name' => '梅花鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(2,2)(危)',
        'exits' => array(
            'up' => array(
                'name' => '松树林(2,3)',
                'label' => '上:松树林(2,3)',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '松树林(2,1)',
                'label' => '下:松树林(2,1)',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '松树林(1,2)',
                'label' => '左:松树林(1,2)',
                'dty' => 8,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30271,
                'name' => '梅花鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '山洞(危)',
        'exits' => array(
            'up' => array(
                'name' => '山洞',
                'label' => '上:山洞',
                'dty' => 4,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30306,
                'name' => '凶兽-讙',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(1,2)(危)',
        'exits' => array(
            'up' => array(
                'name' => '松树林(1,3)',
                'label' => '上:松树林(1,3)',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '松树林(1,1)',
                'label' => '下:松树林(1,1)',
                'dty' => 10,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(2,2)',
                'label' => '右:松树林(2,2)',
                'dty' => 6,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30272,
                'name' => '【五彩神鹿】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(2,1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '松树林(2,2)',
                'label' => '上:松树林(2,2)',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '松树林(1,1)',
                'label' => '左:松树林(1,1)',
                'dty' => 10,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30271,
                'name' => '梅花鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松树林(1,1)(危)',
        'exits' => array(
            'up' => array(
                'name' => '松树林(1,2)',
                'label' => '上:松树林(1,2)',
                'dty' => 8,
            ),
            'left' => array(
                'name' => '松林寨',
                'label' => '左:松林寨',
                'dty' => 11,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '松树林(2,1)',
                'label' => '右:松树林(2,1)',
                'dty' => 9,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30271,
                'name' => '梅花鹿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30302,
                'name' => '天庭刑官',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '松林寨(危)',
        'exits' => array(
            'left' => array(
                'name' => '甬道',
                'label' => '左:甬道',
                'dty' => 12,
            ),
            'right' => array(
                'name' => '松树林(1,1)',
                'label' => '右:松树林(1,1)',
                'dty' => 10,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '甬道(危)',
        'exits' => array(
            'up' => array(
                'name' => '警戒大厅',
                'label' => '上:警戒大厅',
                'dty' => 13,
            ),
            'right' => array(
                'name' => '松林寨',
                'label' => '右:松林寨',
                'dty' => 11,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '警戒大厅(危)',
        'exits' => array(
            'down' => array(
                'name' => '甬道',
                'label' => '下:甬道',
                'dty' => 12,
            ),
            'left' => array(
                'name' => '通道',
                'label' => '左:通道',
                'dty' => 14,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '通道(危)',
        'exits' => array(
            'down' => array(
                'name' => '刀剑试炼场',
                'label' => '下:刀剑试炼场',
                'dty' => 15,
            ),
            'right' => array(
                'name' => '警戒大厅',
                'label' => '右:警戒大厅',
                'dty' => 13,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '刀剑试炼场(危)',
        'exits' => array(
            'up' => array(
                'name' => '通道',
                'label' => '上:通道',
                'dty' => 14,
            ),
            'left' => array(
                'name' => '甬道',
                'label' => '左:甬道',
                'dty' => 16,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '甬道',
        'desc' => '甬道你要往哪儿走？',
        'exits' => array(
            'left' => array(
                'name' => '饮酒厅',
                'label' => '左:饮酒厅',
                'dty' => 17,
            ),
            'right' => array(
                'name' => '刀剑试炼场',
                'label' => '右:刀剑试炼场',
                'dty' => 15,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '饮酒厅(危)',
        'exits' => array(
            'up' => array(
                'name' => '甬道',
                'label' => '上:甬道',
                'dty' => 18,
            ),
            'right' => array(
                'name' => '甬道',
                'label' => '右:甬道',
                'dty' => 16,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '甬道(危)',
        'exits' => array(
            'up' => array(
                'name' => '点将台',
                'label' => '上:点将台',
                'dty' => 19,
            ),
            'down' => array(
                'name' => '饮酒厅',
                'label' => '下:饮酒厅',
                'dty' => 17,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '点将台(危)',
        'exits' => array(
            'up' => array(
                'name' => '地下坑道',
                'label' => '上:地下坑道',
                'dty' => 21,
            ),
            'down' => array(
                'name' => '甬道',
                'label' => '下:甬道',
                'dty' => 18,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '地下坑道',
                'label' => '左:地下坑道',
                'dty' => 20,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '地下坑道',
                'label' => '右:地下坑道',
                'dty' => 22,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30303,
                'name' => '带雨晚来急',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '地下坑道(危)',
        'exits' => array(
            'up' => array(
                'name' => '藏宝厅',
                'label' => '上:藏宝厅',
                'dty' => 23,
            ),
            'right' => array(
                'name' => '点将台',
                'label' => '右:点将台',
                'dty' => 19,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30305,
                'name' => '怕无归期',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '地下坑道',
        'desc' => '地下坑道你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '藏宝厅',
                'label' => '上:藏宝厅',
                'dty' => 23,
            ),
            'down' => array(
                'name' => '点将台',
                'label' => '下:点将台',
                'dty' => 19,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '地下坑道',
        'desc' => '地下坑道你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '藏宝厅',
                'label' => '上:藏宝厅',
                'dty' => 23,
            ),
            'left' => array(
                'name' => '点将台',
                'label' => '左:点将台',
                'dty' => 19,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '藏宝厅(危)',
        'exits' => array(
            'up' => array(
                'name' => '聚义大厅',
                'label' => '上:聚义大厅',
                'dty' => 24,
            ),
            'down' => array(
                'name' => '地下坑道',
                'label' => '下:地下坑道',
                'dty' => 20,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '聚义大厅(危)',
        'exits' => array(
            'down' => array(
                'name' => '藏宝厅',
                'label' => '下:藏宝厅',
                'dty' => 23,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30304,
                'name' => '返回副本入口',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

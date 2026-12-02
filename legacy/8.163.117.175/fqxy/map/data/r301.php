<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '玉女峰(危)',
        'exits' => array(
            'up' => array(
                'name' => '玉女峰顶',
                'label' => '上:玉女峰顶',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '昆仑山区',
                'label' => '下:昆仑山区',
                'dty' => 104,
                'dtx' => 1,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30059,
                'name' => '雪莲',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '玉女峰顶(危)',
        'exits' => array(
            'up' => array(
                'name' => '篱笆小院',
                'label' => '上:篱笆小院',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '玉女峰',
                'label' => '下:玉女峰',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '桂花林',
                'label' => '左:桂花林',
                'dty' => 2,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '杏林外',
                'label' => '右:杏林外',
                'dty' => 0,
                'dtx' => 9,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30060,
                'name' => '吴刚(每日、传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '桂花林(危)',
        'exits' => array(
            'up' => array(
                'name' => '月门',
                'label' => '上:月门',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '桂花林',
                'label' => '下:桂花林',
                'dty' => 6,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '桂花林',
                'label' => '左:桂花林',
                'dty' => 5,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '玉女峰顶',
                'label' => '右:玉女峰顶',
                'dty' => 1,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30158,
                'name' => '桂树',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '篱笆小院(危)',
        'exits' => array(
            'up' => array(
                'name' => '议事厅',
                'label' => '上:议事厅',
                'dty' => 9,
            ),
            'down' => array(
                'name' => '玉女峰顶',
                'label' => '下:玉女峰顶',
                'dty' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '休息室',
                'label' => '左:休息室',
                'dty' => 7,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '练功房',
                'label' => '右:练功房',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30061,
                'name' => '桂花仙月奴',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '月门(危)',
        'exits' => array(
            'up' => array(
                'name' => '小路',
                'label' => '上:小路',
                'dty' => 10,
            ),
            'down' => array(
                'name' => '桂花林',
                'label' => '下:桂花林',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30159,
                'name' => '侍女扫红',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '桂花林(危)',
        'exits' => array(
            'down' => array(
                'name' => '桂花林',
                'label' => '下:桂花林',
                'dty' => 11,
            ),
            'right' => array(
                'name' => '桂花林',
                'label' => '右:桂花林',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30158,
                'name' => '桂树',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '桂花林(危)',
        'exits' => array(
            'up' => array(
                'name' => '桂花林',
                'label' => '上:桂花林',
                'dty' => 2,
            ),
            'left' => array(
                'name' => '桂花林',
                'label' => '左:桂花林',
                'dty' => 11,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30158,
                'name' => '桂树',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '休息室(危)',
        'exits' => array(
            'right' => array(
                'name' => '篱笆小院',
                'label' => '右:篱笆小院',
                'dty' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90032,
                'name' => '【梦魇(雷)】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30162,
                'name' => '筋斗云~东营房（免费）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '练功房(危)',
        'exits' => array(
            'left' => array(
                'name' => '篱笆小院',
                'label' => '左:篱笆小院',
                'dty' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30166,
                'name' => '书童',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '议事厅(危)',
        'exits' => array(
            'down' => array(
                'name' => '篱笆小院',
                'label' => '下:篱笆小院',
                'dty' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 189,
                'name' => '月宫管家麻姑',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '小路(危)',
        'exits' => array(
            'up' => array(
                'name' => '广寒宫正殿',
                'label' => '上:广寒宫正殿',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '月门',
                'label' => '下:月门',
                'dty' => 4,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '听雨楼',
                'label' => '左:听雨楼',
                'dty' => 9,
                'dtx' => 7,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '噙芳阁',
                'label' => '右:噙芳阁',
                'dty' => 12,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30160,
                'name' => '豌豆花',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '桂花林(危)',
        'exits' => array(
            'up' => array(
                'name' => '桂花林',
                'label' => '上:桂花林',
                'dty' => 5,
            ),
            'right' => array(
                'name' => '桂花林',
                'label' => '右:桂花林',
                'dty' => 6,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30158,
                'name' => '桂树',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '噙芳阁(危)',
        'exits' => array(
            'left' => array(
                'name' => '小路',
                'label' => '左:小路',
                'dty' => 10,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 194,
                'name' => '侍女润花',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '广寒宫正殿(危)',
        'exits' => array(
            'up' => array(
                'name' => '卧云轩',
                'label' => '上:卧云轩',
                'dty' => 15,
            ),
            'down' => array(
                'name' => '小路',
                'label' => '下:小路',
                'dty' => 10,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '长思馆',
                'label' => '左:长思馆',
                'dty' => 16,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '舞廊',
                'label' => '右:舞廊',
                'dty' => 14,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30161,
                'name' => '侍女茗烟',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '舞廊',
        'desc' => '曲折游廊，阶下石子漫成甬路。',
        'exits' => array(
            'up' => array(
                'name' => '储藏室',
                'label' => '上:储藏室',
                'dty' => 18,
            ),
            'left' => array(
                'name' => '广寒宫正殿',
                'label' => '左:广寒宫正殿',
                'dty' => 13,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '后院',
                'label' => '右:后院',
                'dty' => 17,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30177,
                'name' => '掌门大师姐',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30178,
                'name' => '舞仙菊影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30179,
                'name' => '舞仙蝶衣',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '卧云轩(危)',
        'exits' => array(
            'down' => array(
                'name' => '广寒宫正殿',
                'label' => '下:广寒宫正殿',
                'dty' => 13,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90033,
                'name' => '【梦魇(火)】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30162,
                'name' => '筋斗云~东营房（免费）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 192,
                'name' => '西王母',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '长思馆(危)',
        'exits' => array(
            'left' => array(
                'name' => '月宫校场',
                'label' => '左:月宫校场',
                'dty' => 19,
            ),
            'right' => array(
                'name' => '广寒宫正殿',
                'label' => '右:广寒宫正殿',
                'dty' => 13,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30176,
                'name' => '月宫主人嫦娥',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '后院(危)',
        'exits' => array(
            'left' => array(
                'name' => '舞廊',
                'label' => '左:舞廊',
                'dty' => 14,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30180,
                'name' => '侍女锄药',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '储藏室(危)',
        'exits' => array(
            'down' => array(
                'name' => '舞廊',
                'label' => '下:舞廊',
                'dty' => 14,
            ),
        ),
    ),
    array(
        'name' => '月宫校场(危)',
        'exits' => array(
            'right' => array(
                'name' => '长思馆',
                'label' => '右:长思馆',
                'dty' => 16,
            ),
        ),
    ),
);

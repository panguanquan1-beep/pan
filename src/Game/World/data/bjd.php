<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '大门',
        'desc' => '大门你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '门廊',
                'label' => '门廊',
                'dty' => 1,
                'seq' => 612,
            ),
            'down' => array(
                'name' => '翠云山',
                'label' => '翠云山',
                'dty' => 0,
                'dtx' => 55,
                'seq' => 613,
            ),
        ),
    ),
    array(
        'name' => '门廊',
        'exits' => array(
            'up' => array(
                'name' => '大厅',
                'label' => '大厅',
                'dty' => 3,
                'seq' => 614,
            ),
            'down' => array(
                'name' => '大门',
                'label' => '大门',
                'dty' => 0,
                'seq' => 615,
            ),
            'right' => array(
                'name' => '马暨',
                'label' => '马暨',
                'dty' => 2,
                'seq' => 616,
            ),
        ),
    ),
    array(
        'name' => '马暨',
        'exits' => array(
            'left' => array(
                'name' => '门廊',
                'label' => '门廊',
                'dty' => 1,
                'seq' => 617,
            ),
        ),
    ),
    array(
        'name' => '大厅',
        'exits' => array(
            'up' => array(
                'name' => '练武场',
                'label' => '练武场',
                'dty' => 9,
                'seq' => 618,
            ),
            'down' => array(
                'name' => '门廊',
                'label' => '门廊',
                'dty' => 1,
                'seq' => 619,
            ),
            'left' => array(
                'name' => '长廊',
                'label' => '长廊',
                'dty' => 5,
                'seq' => 620,
            ),
            'right' => array(
                'name' => '议事厅',
                'label' => '议事厅',
                'dty' => 4,
                'seq' => 621,
            ),
        ),
    ),
    array(
        'name' => '议事厅',
        'exits' => array(
            'left' => array(
                'name' => '大厅',
                'label' => '大厅',
                'dty' => 3,
                'seq' => 622,
            ),
        ),
    ),
    array(
        'name' => '长廊',
        'exits' => array(
            'up' => array(
                'name' => '储藏室',
                'label' => '储藏室',
                'dty' => 6,
                'seq' => 623,
            ),
            'left' => array(
                'name' => '厨房',
                'label' => '厨房',
                'dty' => 7,
                'seq' => 624,
            ),
            'right' => array(
                'name' => '大厅',
                'label' => '大厅',
                'dty' => 3,
                'seq' => 625,
            ),
        ),
    ),
    array(
        'name' => '储藏室',
        'exits' => array(
            'down' => array(
                'name' => '长廊',
                'label' => '长廊',
                'dty' => 5,
                'seq' => 626,
            ),
        ),
    ),
    array(
        'name' => '厨房',
        'exits' => array(
            'up' => array(
                'name' => '柴房',
                'label' => '柴房',
                'dty' => 8,
                'seq' => 627,
            ),
            'right' => array(
                'name' => '长廊',
                'label' => '长廊',
                'dty' => 5,
                'seq' => 628,
            ),
        ),
    ),
    array(
        'name' => '柴房',
        'exits' => array(
            'down' => array(
                'name' => '厨房',
                'label' => '厨房',
                'dty' => 7,
                'seq' => 629,
            ),
        ),
    ),
    array(
        'name' => '练武场',
        'exits' => array(
            'down' => array(
                'name' => '大厅',
                'label' => '大厅',
                'dty' => 3,
                'seq' => 630,
            ),
            'right' => array(
                'name' => '练武场',
                'label' => '练武场',
                'dty' => 10,
                'seq' => 631,
            ),
            'up' => array(
                'name' => '花园',
                'label' => '花园',
                'dty' => 11,
                'seq' => 632,
            ),
        ),
    ),
    array(
        'name' => '练武场',
        'exits' => array(
            'left' => array(
                'name' => '练武场',
                'label' => '练武场',
                'dty' => 9,
                'seq' => 633,
            ),
        ),
    ),
    array(
        'name' => '花园',
        'exits' => array(
            'up' => array(
                'name' => '花亭子',
                'label' => '花亭子',
                'dty' => 12,
                'seq' => 634,
            ),
            'down' => array(
                'name' => '练武场',
                'label' => '练武场',
                'dty' => 9,
                'seq' => 635,
            ),
            'left' => array(
                'name' => '闺房',
                'label' => '闺房',
                'dty' => 13,
                'seq' => 636,
            ),
            'right' => array(
                'name' => '书房',
                'label' => '书房',
                'dty' => 14,
                'seq' => 637,
            ),
        ),
    ),
    array(
        'name' => '花亭子',
        'desc' => '满是鲜花的亭子',
        'exits' => array(
            'down' => array(
                'name' => '花园',
                'label' => '花园',
                'dty' => 11,
                'seq' => 638,
            ),
        ),
    ),
    array(
        'name' => '闺房',
        'exits' => array(
            'right' => array(
                'name' => '花园',
                'label' => '花园',
                'dty' => 11,
                'seq' => 639,
            ),
        ),
    ),
    array(
        'name' => '书房',
        'exits' => array(
            'left' => array(
                'name' => '花园',
                'label' => '花园',
                'dty' => 11,
                'seq' => 640,
            ),
        ),
    ),
);

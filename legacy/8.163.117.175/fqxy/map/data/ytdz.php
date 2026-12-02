<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '【三小姐闺阁】',
        'body' => array(
            array(
                'x' => 'left',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '阁楼',
                'label' => '左:阁楼',
                'dty' => 43,
                'dtx' => 1,
            ),
            'right' => array(
                'name' => '后花园(危)',
                'label' => '右:后花园(危)',
                'dty' => 143,
                'dtx' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【二小姐闺阁】',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '阁楼',
                'label' => '上:阁楼',
                'dty' => 43,
                'dtx' => 1,
            ),
            'left' => array(
                'name' => '后花园(危)',
                'label' => '左:后花园(危)',
                'dty' => 143,
                'dtx' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【大小姐闺阁】',
        'body' => array(
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '后花园(危)',
                'label' => '下:后花园(危)',
                'dty' => 143,
                'dtx' => 1,
            ),
            'right' => array(
                'name' => '阁楼',
                'label' => '右:阁楼',
                'dty' => 43,
                'dtx' => 1,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【杂物间】',
        'body' => array(
            array(
                'x' => 'down',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '【过道】',
                'label' => '下:【过道】',
                'dty' => 7,
            ),
        ),
    ),
    array(
        'name' => '【琴室】',
        'body' => array(
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '阁楼',
                'label' => '左:阁楼',
                'dty' => 43,
                'dtx' => 1,
            ),
        ),
    ),
    array(
        'name' => '【苑亭大宅】',
        'desc' => '深山野林耸立的大宅，别具一番豪气',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '野渡',
                'label' => '右:野渡',
                'dty' => 13,
                'dtx' => 25,
            ),
        ),
    ),
    array(
        'name' => '【账房】',
    ),
    array(
        'name' => '【过道】',
        'body' => array(
            array(
                'x' => 'up',
            ),
            array(
                'x' => 'down',
            ),
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '【杂物间】',
                'label' => '上:【杂物间】',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '洗衣房',
                'label' => '下:洗衣房',
                'dty' => 0,
                'dtx' => 339,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '偏房',
                'label' => '右:偏房',
                'dty' => 6,
                'dtx' => 21,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '北城门(危)',
        'desc' => '北城门你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'up',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '野渡',
                'label' => '上:野渡',
                'dty' => 13,
                'dtx' => 25,
            ),
        ),
    ),
    array(
        'name' => '小作坊(危)',
        'desc' => '作坊的墙上挂满各式各样手工制品和织毯。',
    ),
);

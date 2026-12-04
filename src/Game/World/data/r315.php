<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '豪宅社区',
        'desc' => '豪宅社区你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '【引嫣苑】小区',
                'label' => '上:【引嫣苑】小区',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '【听云轩】小区',
                'label' => '下:【听云轩】小区',
                'dty' => 3,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青石板大道',
                'label' => '左:青石板大道',
                'dty' => 1,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '房屋管理所',
                'label' => '右:房屋管理所',
                'dty' => 4,
                'dtx' => 70,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '青石板大道',
        'desc' => '一条由青石板铺成的宽阔大道。',
        'exits' => array(
            'up' => array(
                'name' => '【小桥人家】小区',
                'label' => '上:【小桥人家】小区',
                'dty' => 6,
            ),
            'down' => array(
                'name' => '【阳光雅苑】小区',
                'label' => '下:【阳光雅苑】小区',
                'dty' => 4,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青石板大道',
                'label' => '左:青石板大道',
                'dty' => 5,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '豪宅社区',
                'label' => '右:豪宅社区',
                'dty' => 0,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【引嫣苑】小区',
        'desc' => '这里可以进入豪宅【引嫣苑】小区',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '豪宅社区',
                'label' => '下:豪宅社区',
                'dty' => 0,
            ),
            'x1' => array(
                'name' => '进入【引嫣苑】',
                'label' => '进入【引嫣苑】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【听云轩】小区',
        'desc' => '【听云轩】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '豪宅社区',
                'label' => '上:豪宅社区',
                'dty' => 0,
            ),
            'x1' => array(
                'name' => '进入【听云轩】',
                'label' => '进入【听云轩】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【阳光雅苑】小区',
        'desc' => '【阳光雅苑】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '青石板大道',
                'label' => '上:青石板大道',
                'dty' => 1,
            ),
            'x1' => array(
                'name' => '进入【阳光雅苑】',
                'label' => '进入【阳光雅苑】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '青石板大道',
        'desc' => '青石板大道你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '文峰楼小区',
                'label' => '上:文峰楼小区',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '天之阁社区',
                'label' => '下:天之阁社区',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青石板大道',
                'label' => '左:青石板大道',
                'dty' => 8,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '青石板大道',
                'label' => '右:青石板大道',
                'dty' => 1,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【小桥人家】小区',
        'desc' => '这里可以进入【小桥人家】小区',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '青石板大道',
                'label' => '下:青石板大道',
                'dty' => 1,
            ),
            'x1' => array(
                'name' => '进入【小桥人家】',
                'label' => '进入【小桥人家】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '文峰楼小区',
        'desc' => '文峰楼小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '青石板大道',
                'label' => '下:青石板大道',
                'dty' => 5,
            ),
            'x1' => array(
                'name' => '进入【文峰楼】',
                'label' => '进入【文峰楼】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '青石板大道',
        'desc' => '青石板大道你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '【流韵轩】小区',
                'label' => '上:【流韵轩】小区',
                'dty' => 11,
            ),
            'down' => array(
                'name' => '【啸风楼】小区',
                'label' => '下:【啸风楼】小区',
                'dty' => 10,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青石板大道',
                'label' => '左:青石板大道',
                'dty' => 12,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '青石板大道',
                'label' => '右:青石板大道',
                'dty' => 5,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '天之阁社区',
        'desc' => '天之阁社区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '青石板大道',
                'label' => '上:青石板大道',
                'dty' => 5,
            ),
            'x1' => array(
                'name' => '进入【天之阁】',
                'label' => '进入【天之阁】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【啸风楼】小区',
        'desc' => '【啸风楼】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '青石板大道',
                'label' => '上:青石板大道',
                'dty' => 8,
            ),
            'x1' => array(
                'name' => '进入【啸风楼】',
                'label' => '进入【啸风楼】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【流韵轩】小区',
        'desc' => '【流韵轩】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '青石板大道',
                'label' => '下:青石板大道',
                'dty' => 8,
            ),
            'x1' => array(
                'name' => '进入【流韵轩】',
                'label' => '进入【流韵轩】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '青石板大道',
        'desc' => '青石板大道你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '【浅云居】小区',
                'label' => '上:【浅云居】小区',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '【别亦阁】小区',
                'label' => '下:【别亦阁】小区',
                'dty' => 14,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青石板大道',
                'label' => '左:青石板大道',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '青石板大道',
                'label' => '右:青石板大道',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '【浅云居】小区',
        'desc' => '【浅云居】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '青石板大道',
                'label' => '下:青石板大道',
                'dty' => 12,
            ),
            'x1' => array(
                'name' => '进入【浅云居】',
                'label' => '进入【浅云居】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【别亦阁】小区',
        'desc' => '【别亦阁】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '青石板大道',
                'label' => '上:青石板大道',
                'dty' => 12,
            ),
            'x1' => array(
                'name' => '进入【别亦阁】',
                'label' => '进入【别亦阁】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '青石板大道',
        'desc' => '青石板大道你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '【人间月】小区',
                'label' => '上:【人间月】小区',
                'dty' => 17,
            ),
            'down' => array(
                'name' => '【花间酒】小区',
                'label' => '下:【花间酒】小区',
                'dty' => 16,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '青石板大道',
                'label' => '右:青石板大道',
                'dty' => 12,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '【花间酒】小区',
        'desc' => '【花间酒】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '青石板大道',
                'label' => '上:青石板大道',
                'dty' => 15,
            ),
            'x1' => array(
                'name' => '进入【花间酒】',
                'label' => '进入【花间酒】',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '【人间月】小区',
        'desc' => '【人间月】小区你要往哪儿走？',
        'body' => array(
            array(
                'x' => 'x1',
            ),
        ),
        'exits' => array(
            'down' => array(
                'name' => '青石板大道',
                'label' => '下:青石板大道',
                'dty' => 15,
            ),
            'x1' => array(
                'name' => '进入【人间月】',
                'label' => '进入【人间月】',
                'seq' => 1,
            ),
        ),
    ),
);

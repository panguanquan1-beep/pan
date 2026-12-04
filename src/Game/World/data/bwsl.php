<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '断裂的青铜巨门',
        'desc' => '此门由伏羲族铸造，刻有失传的「女娲鸟虫篆」。',
        'body' => array(
            array(
                'x' => 'left',
            ),
        ),
        'exits' => array(
            'left' => array(
                'name' => '监视岗楼',
                'label' => '左:监视岗楼',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '监视岗楼',
        'desc' => '这里可以随时监视白雾森林内的异动。',
        'body' => array(
            array(
                'x' => 'right',
            ),
        ),
        'exits' => array(
            'right' => array(
                'name' => '断裂的青铜巨门',
                'label' => '右:断裂的青铜巨门',
                'dty' => 0,
            ),
        ),
    ),
);

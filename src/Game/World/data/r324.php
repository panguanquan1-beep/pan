<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '龙宫正厅(危)',
        'exits' => array(
            'up' => array(
                'name' => '明察堂',
                'label' => '上:明察堂',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '慎言堂',
                'label' => '下:慎言堂',
                'dty' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '白玉玉阶',
                'label' => '左:白玉玉阶',
                'dty' => 2,
                'dtx' => 2,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '龙宫正殿',
                'label' => '右:龙宫正殿',
                'dty' => 3,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30227,
                'name' => '铁鼓',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30228,
                'name' => '金钟',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30229,
                'name' => '鲸无敌(师门书符+兑换声望+师门技能+79转职)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '明察堂(危)',
        'exits' => array(
            'down' => array(
                'name' => '龙宫正厅',
                'label' => '下:龙宫正厅',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30230,
                'name' => '鳊提督',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30231,
                'name' => '鲤总兵',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '慎言堂(危)',
        'desc' => '大殿里龙柱凤檐富丽堂皇。',
        'exits' => array(
            'up' => array(
                'name' => '龙宫正厅',
                'label' => '上:龙宫正厅',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30232,
                'name' => '【转职】军师龟八斗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30233,
                'name' => '鲭都司',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30234,
                'name' => '鲻太尉',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '龙宫正殿(危)',
        'exits' => array(
            'left' => array(
                'name' => '龙宫正厅',
                'label' => '左:龙宫正厅',
                'dty' => 0,
            ),
            'right' => array(
                'name' => '内堂',
                'label' => '右:内堂',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30235,
                'name' => '【东海龙王宫】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30236,
                'name' => '【转生】东海龙王敖广（师门武器）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '内堂(危)',
        'exits' => array(
            'left' => array(
                'name' => '龙宫正殿',
                'label' => '左:龙宫正殿',
                'dty' => 3,
            ),
            'right' => array(
                'name' => '龙宫校场',
                'label' => '右:龙宫校场',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 177,
                'name' => '龙婆',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30237,
                'name' => '龙王九子之椒图',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '龙宫校场(危)',
        'exits' => array(
            'left' => array(
                'name' => '内堂',
                'label' => '左:内堂',
                'dty' => 4,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30238,
                'name' => '小白龙',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

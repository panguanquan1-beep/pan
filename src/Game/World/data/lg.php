<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '龙宫大门',
        'desc' => '依稀看到宫门上方挂这一幅方匾，上有“东海龙宫”四个大字',
        'exits' => array(
            'left' => array(
                'name' => '海底',
                'dty' => 17,
            ),
            'right' => array(
                'name' => '广场',
                'dty' => 1,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 169,
                'name' => '虾兵',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 169,
                'name' => '虾兵',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '广场',
        'desc' => '在宫门与正宫之间是一个巨大的广场',
        'exits' => array(
            'up' => array(
                'name' => '沁玉殿',
                'dty' => 9,
            ),
            'down' => array(
                'name' => '紫云宫',
                'dty' => 14,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '龙宫大门',
                'dty' => 0,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '白玉玉阶',
                'dty' => 2,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30217,
                'name' => '龙魂庇护(龙宫专属)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30218,
                'name' => '龙宫大弟子(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 170,
                'name' => '蟹将',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 170,
                'name' => '蟹将',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '白玉玉阶',
        'desc' => '一段白玉铺成的玉阶',
        'exits' => array(
            'left' => array(
                'name' => '广场',
                'dty' => 1,
            ),
            'right' => array(
                'name' => '龙宫正厅',
                'dty' => 0,
                'dtx' => 324,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30222,
                'name' => '金鳌力士（技能修复）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30223,
                'name' => '乌鳅力士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '龙宫前厅',
        'desc' => '四根巨大的盘龙柱子撑出了一个相当大的龙宫前厅',
        'exits' => array(
            'up' => array(
                'name' => '明察堂',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '慎言堂',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '白玉玉阶',
                'dty' => 2,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '玉阶',
                'dty' => 4,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '玉阶',
        'desc' => '龙宫正殿前的玉阶',
        'exits' => array(
            'left' => array(
                'name' => '龙宫前厅',
                'dty' => 3,
            ),
            'right' => array(
                'name' => '龙宫正殿',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '龙宫正殿',
        'desc' => '正殿之上悬一明珠，把诺大一殿照得通亮',
        'exits' => array(
            'up' => array(
                'name' => '内堂',
                'dty' => 6,
            ),
            'left' => array(
                'name' => '玉阶',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '内堂',
        'desc' => '后殿中铜炉熏香，几个宫女正陪着龙婆',
        'exits' => array(
            'down' => array(
                'name' => '龙宫正殿',
                'dty' => 5,
            ),
        ),
    ),
    array(
        'name' => '明察堂',
        'desc' => '明察堂是东海龙宫中大将军鲸无敌的办公场所',
        'exits' => array(
            'down' => array(
                'name' => '龙宫前厅',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '慎言堂',
        'desc' => '大殿里龙柱凤檐富丽堂皇，是军师龟八斗的办公所在',
        'exits' => array(
            'up' => array(
                'name' => '龙宫前厅',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '沁玉殿',
        'desc' => '沁玉殿往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '餐房',
                'dty' => 10,
            ),
            'down' => array(
                'name' => '广场',
                'dty' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '练功堂',
                'dty' => 12,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '卧龙阁',
                'dty' => 11,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '餐房',
        'desc' => '龙宫内的一间餐房，一般只是宫中弟子使用',
        'exits' => array(
            'down' => array(
                'name' => '沁玉殿',
                'dty' => 9,
            ),
        ),
    ),
    array(
        'name' => '卧龙阁',
        'desc' => '当中一个八仙桌，桌上摆的都是些山珍海味',
        'exits' => array(
            'left' => array(
                'name' => '沁玉殿',
                'dty' => 9,
            ),
        ),
    ),
    array(
        'name' => '练功堂',
        'desc' => '屋里十分宽敞，墙上画的是一些叉术分解',
        'exits' => array(
            'right' => array(
                'name' => '沁玉殿',
                'dty' => 9,
            ),
        ),
    ),
    array(
        'name' => '紫云宫',
        'desc' => '紫云宫往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '广场',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '休息室',
                'seq' => 1,
            ),
            'left' => array(
                'name' => '公主绣房',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '云房',
                'dty' => 16,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30221,
                'name' => '鳅婆',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '紫云宫',
        'desc' => '紫云宫里的一间睡房，房间干干净净',
        'exits' => array(
            'up' => array(
                'name' => '紫云宫',
                'dty' => 14,
            ),
        ),
    ),
    array(
        'name' => '公主绣房',
        'desc' => '公主龙女就住在这里',
        'exits' => array(
            'right' => array(
                'name' => '紫云宫',
                'dty' => 14,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30225,
                'name' => '紫云公主龙女（39转职）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30226,
                'name' => '龙王九子之螭吻',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 184,
                'name' => '宫女',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '云房',
        'desc' => '整个房间象是包在一团云中',
        'exits' => array(
            'left' => array(
                'name' => '紫云宫',
                'dty' => 14,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 186,
                'name' => '贝嫂',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海底',
        'desc' => '海底往哪里走呢',
        'exits' => array(
            'up' => array(
                'name' => '南海之滨',
                'dty' => 18,
            ),
            'left' => array(
                'name' => '海底莽林',
                'dty' => 0,
                'dtx' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '龙宫大门',
                'dty' => 0,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30215,
                'name' => '龙王九子霸下',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30216,
                'name' => '巡海夜叉',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30216,
                'name' => '巡海夜叉',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '南海之滨',
        'desc' => '一片汪洋大海，碧波荡漾',
        'exits' => array(
            'up' => array(
                'name' => '海滨',
            ),
            'down' => array(
                'name' => '海滨',
                'seq' => 1,
            ),
        ),
    ),
);

<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '广寒宫门',
        'desc' => '这里一道月牙形的拱门，造工精美，惟妙惟肖',
        'exits' => array(
            'up' => array(
                'name' => '广寒宫',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '月宫入口',
                'dty' => 11,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '月老殿',
                'dty' => 7,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '七夕桥',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '广寒宫',
        'desc' => '天上人间，寂寞广寒',
        'exits' => array(
            'up' => array(
                'name' => '卧云轩',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '广寒宫门',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '长思馆',
                'dty' => 5,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '镇妖塔门口',
                'dty' => 6,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '卧云轩',
        'desc' => '此间乃是王母居处，四面皆是雕空玲珑木板',
        'exits' => array(
            'down' => array(
                'name' => '广寒宫',
                'dty' => 1,
            ),
            'left' => array(
                'name' => '噙芳阁',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '噙芳阁',
        'desc' => '此处空气骤冷，却异香扑鼻',
        'exits' => array(
            'up' => array(
                'name' => '后院',
                'dty' => 4,
            ),
            'right' => array(
                'name' => '卧云轩',
                'dty' => 2,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '后院',
        'desc' => '后院十分清静，千百翠竹遮映',
        'exits' => array(
            'down' => array(
                'name' => '噙芳阁',
                'dty' => 3,
            ),
        ),
    ),
    array(
        'name' => '长思馆',
        'desc' => '多情的嫦娥就住在这长思馆',
        'exits' => array(
            'right' => array(
                'name' => '广寒宫',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '镇妖塔门口',
        'desc' => '镇妖塔共9层，镇压了无数妖怪在里面',
        'exits' => array(
            'left' => array(
                'name' => '广寒宫',
                'dty' => 1,
            ),
        ),
    ),
    array(
        'name' => '月老殿',
        'desc' => '这里的一切都令你感受到喜事临近时那一派欣欣向荣的景象',
        'exits' => array(
            'right' => array(
                'name' => '广寒宫门',
                'dty' => 0,
            ),
        ),
    ),
    array(
        'name' => '七夕桥',
        'desc' => '这里的一切都令你感受到喜事临近时那一派欣欣向荣的景象',
        'exits' => array(
            'down' => array(
                'name' => '听雨楼',
                'dty' => 9,
            ),
            'left' => array(
                'name' => '广寒宫门',
                'dty' => 0,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '听雨楼',
        'desc' => '听雨楼往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '七夕桥',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '湖边',
                'dty' => 10,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30174,
                'name' => '侍女抚琴',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '湖边',
        'desc' => '翠绿的荷叶遮住了大半个湖面',
        'exits' => array(
            'up' => array(
                'name' => '听雨楼',
                'dty' => 9,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30175,
                'name' => '采莲藕',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '月宫入口',
        'desc' => '月宫是天宫中最为美丽的一道风景线，由西王母掌管',
        'exits' => array(
            'up' => array(
                'name' => '广寒宫门',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '桂花树',
                'dty' => 12,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '桂花树',
        'desc' => '桂花树往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '月宫入口',
                'dty' => 11,
            ),
            'down' => array(
                'name' => '杏林',
                'dty' => 13,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '桂花林',
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '杏林',
        'desc' => '杏林往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '桂花树',
                'dty' => 12,
            ),
            'down' => array(
                'name' => '玉女峰',
                'seq' => 1,
            ),
            'left' => array(
                'name' => '杏林外',
                'dty' => 13,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30167,
                'name' => '【爱你一万年】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30168,
                'name' => '【夫妻】月下老人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
);

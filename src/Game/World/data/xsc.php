<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '渔村广场',
        'desc' => '不少渔民在这里晒竿捕网。',
        'exits' => array(
            'up' => array(
                'name' => '集市',
                'label' => '上:集市',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '村长家',
                'label' => '下:村长家',
                'dty' => 1,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '渔舍',
                'label' => '右:渔舍',
                'dty' => 2,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 5,
                'name' => '小兰',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 1331,
                'name' => '如意特权大使',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 3,
                'name' => '南极仙翁（师徒）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '村长家',
        'desc' => '这里是村长的住所，摆放得整整齐齐，井然有序！',
        'exits' => array(
            'up' => array(
                'name' => '渔村广场',
                'label' => '上:渔村广场',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30070,
                'name' => '杂货拍卖行',
                'cmd' => 730,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30307,
                'name' => '村长的存钱罐',
                'cmd' => 798,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30308,
                'name' => '村长（【万能仙果】兑换）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '渔舍',
        'desc' => '渔舍你要往哪儿走？',
        'exits' => array(
            'left' => array(
                'name' => '渔村广场',
                'label' => '左:渔村广场',
                'dty' => 0,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30309,
                'name' => '强壮的渔夫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '集市',
        'desc' => '集市你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '村口',
                'label' => '上:村口',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '渔村广场',
                'label' => '下:渔村广场',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '杂货店',
                'label' => '左:杂货店',
                'dty' => 4,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 2,
                'name' => '大宝',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '杂货店',
        'desc' => '杂货店你要往哪儿走？',
        'exits' => array(
            'left' => array(
                'name' => '隐秘的入口',
                'label' => '左:隐秘的入口',
                'dty' => 18,
            ),
            'right' => array(
                'name' => '集市',
                'label' => '右:集市',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30310,
                'name' => '张二娘',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '村口',
        'desc' => '村口你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '沙滩(2,1)',
                'label' => '上:沙滩(2,1)',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '集市',
                'label' => '下:集市',
                'dty' => 3,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '码头（去长安）',
                'label' => '右:码头（去长安）',
                'dty' => 6,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 8,
                'name' => '渔夫海生',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '码头（去长安）',
        'desc' => '码头（去长安）你要往哪儿走？',
        'exits' => array(
            'left' => array(
                'name' => '村口',
                'label' => '左:村口',
                'dty' => 5,
            ),
            'right' => array(
                'name' => '海岸(1,1)',
                'label' => '右:海岸(1,1)',
                'dty' => 33,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30321,
                'name' => '船夫（传送）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '沙滩(2,1)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
沙滩(2,1)，往哪走呢？',
        'body' => array(
            array(
                'n' => 1,
            ),
            array(
                'n' => 2,
            ),
            array(
                'n' => 3,
            ),
            array(
                't' => '发现新区域',
            ),
            array(
                'n' => 4,
            ),
        ),
        'exits' => array(
            'up' => array(
                'name' => '沙滩(2,2)',
                'label' => '上:沙滩(2,2)',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '村口',
                'label' => '下:村口',
                'dty' => 5,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '沙滩(1,1)',
                'label' => '左:沙滩(1,1)',
                'dty' => 9,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30331,
                'name' => '进入【红水阵】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30332,
                'name' => '进入【寒冰阵】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30333,
                'name' => '【金鳌岛】(阵营)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '沙滩(2,2)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
沙滩(2,2)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '潮水洞穴(2,1)',
                'label' => '上:潮水洞穴(2,1)',
                'dty' => 11,
            ),
            'down' => array(
                'name' => '沙滩(2,1)',
                'label' => '下:沙滩(2,1)',
                'dty' => 7,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '沙滩(1,2)',
                'label' => '左:沙滩(1,2)',
                'dty' => 10,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '沙滩(1,1)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
沙滩(1,1)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '沙滩(1,2)',
                'label' => '上:沙滩(1,2)',
                'dty' => 10,
            ),
            'right' => array(
                'name' => '沙滩(2,1)',
                'label' => '右:沙滩(2,1)',
                'dty' => 7,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '沙滩(1,2)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
沙滩(1,2)，往哪走呢？',
        'exits' => array(
            'down' => array(
                'name' => '沙滩(1,1)',
                'label' => '下:沙滩(1,1)',
                'dty' => 9,
            ),
            'right' => array(
                'name' => '沙滩(2,2)',
                'label' => '右:沙滩(2,2)',
                'dty' => 8,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '潮水洞穴(2,1)(危)',
        'desc' => '潮水洞穴(2,1)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '潮水洞穴(2,2)',
                'label' => '上:潮水洞穴(2,2)',
                'dty' => 12,
            ),
            'down' => array(
                'name' => '沙滩(2,2)',
                'label' => '下:沙滩(2,2)',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '潮水洞穴(1,1)',
                'label' => '左:潮水洞穴(1,1)',
                'dty' => 14,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '潮水洞穴(2,2)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
潮水洞穴(2,2)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '潮水洞穴(2,3)',
                'label' => '上:潮水洞穴(2,3)',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '潮水洞穴(2,1)',
                'label' => '下:潮水洞穴(2,1)',
                'dty' => 11,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '潮水洞穴(1,2)',
                'label' => '左:潮水洞穴(1,2)',
                'dty' => 15,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '潮水洞穴(2,3)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
潮水洞穴(2,3)，往哪走呢？',
        'exits' => array(
            'down' => array(
                'name' => '潮水洞穴(2,2)',
                'label' => '下:潮水洞穴(2,2)',
                'dty' => 12,
            ),
            'left' => array(
                'name' => '潮水洞穴(1,3)',
                'label' => '左:潮水洞穴(1,3)',
                'dty' => 16,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '未知巢穴',
                'label' => '右:未知巢穴',
                'dty' => 17,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '潮水洞穴(1,1)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
潮水洞穴(1,1)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '潮水洞穴(1,2)',
                'label' => '上:潮水洞穴(1,2)',
                'dty' => 15,
            ),
            'right' => array(
                'name' => '潮水洞穴(2,1)',
                'label' => '右:潮水洞穴(2,1)',
                'dty' => 11,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90008,
                'name' => '小海龟',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90008,
                'name' => '小海龟',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '潮水洞穴(1,2)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
潮水洞穴(1,2)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '潮水洞穴(1,3)',
                'label' => '上:潮水洞穴(1,3)',
                'dty' => 16,
            ),
            'down' => array(
                'name' => '潮水洞穴(1,1)',
                'label' => '下:潮水洞穴(1,1)',
                'dty' => 14,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '潮水洞穴(2,2)',
                'label' => '右:潮水洞穴(2,2)',
                'dty' => 12,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30322,
                'name' => '小海龟欢欢',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90001,
                'name' => '螃蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90008,
                'name' => '小海龟',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '潮水洞穴(1,3)(危)',
        'desc' => '打架，一定要穿上最好的装备！想要返回渔村，使用物品里面的【回城卷】就行了！
潮水洞穴(1,3)，往哪走呢？',
        'exits' => array(
            'down' => array(
                'name' => '潮水洞穴(1,2)',
                'label' => '下:潮水洞穴(1,2)',
                'dty' => 15,
            ),
            'left' => array(
                'name' => '海边悬崖',
                'label' => '左:海边悬崖',
                'dty' => 21,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '潮水洞穴(2,3)',
                'label' => '右:潮水洞穴(2,3)',
                'dty' => 13,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90002,
                'name' => '洞穴蟹',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90008,
                'name' => '小海龟',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90008,
                'name' => '小海龟',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '未知巢穴(危)',
        'desc' => '未知巢穴，往哪走呢？',
        'exits' => array(
            'left' => array(
                'name' => '潮水洞穴(2,3)',
                'label' => '左:潮水洞穴(2,3)',
                'dty' => 13,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 445,
                'name' => '【大螃蟹】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '隐秘的入口(危)',
        'desc' => '一个黑黢黢的入口',
        'exits' => array(
            'down' => array(
                'name' => '阴暗的小道',
                'label' => '下:阴暗的小道',
                'dty' => 19,
            ),
            'right' => array(
                'name' => '杂货店',
                'label' => '右:杂货店',
                'dty' => 4,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '阴暗的小道(危)',
        'desc' => '阴暗的小道你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '隐秘的入口',
                'label' => '上:隐秘的入口',
                'dty' => 18,
            ),
            'left' => array(
                'name' => '秘密的仓库',
                'label' => '左:秘密的仓库',
                'dty' => 20,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '秘密的仓库(危)',
        'desc' => '秘密的仓库你要往哪儿走？',
        'exits' => array(
            'right' => array(
                'name' => '阴暗的小道',
                'label' => '右:阴暗的小道',
                'dty' => 19,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30330,
                'name' => '【赤尾】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海边悬崖(危)',
        'desc' => '这个来往的全是海盗，注意安全！',
        'exits' => array(
            'up' => array(
                'name' => '海贼团的东海基地',
                'label' => '上:海贼团的东海基地',
                'dty' => 22,
            ),
            'down' => array(
                'name' => '沉船废墟',
                'label' => '下:沉船废墟',
                'dty' => 23,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '潮水洞穴(1,3)',
                'label' => '右:潮水洞穴(1,3)',
                'dty' => 16,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '海贼团的东海基地(危)',
        'desc' => '来往的都是海贼！',
        'exits' => array(
            'up' => array(
                'name' => '练武场',
                'label' => '上:练武场',
                'dty' => 25,
            ),
            'down' => array(
                'name' => '海边悬崖',
                'label' => '下:海边悬崖',
                'dty' => 21,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '沉船废墟(危)',
        'desc' => '一堆沉船的废墟，不知道是什么时候的。',
        'exits' => array(
            'up' => array(
                'name' => '海边悬崖',
                'label' => '上:海边悬崖',
                'dty' => 21,
            ),
            'right' => array(
                'name' => '沉船深处',
                'label' => '右:沉船深处',
                'dty' => 24,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '沉船深处(危)',
        'desc' => '沉船深处你要往哪儿走？',
        'exits' => array(
            'left' => array(
                'name' => '沉船废墟',
                'label' => '左:沉船废墟',
                'dty' => 23,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90009,
                'name' => '上古女海盗·赤帆夫人',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '练武场(危)',
        'desc' => '海盗们练武的地方！',
        'exits' => array(
            'down' => array(
                'name' => '海贼团的东海基地',
                'label' => '下:海贼团的东海基地',
                'dty' => 22,
            ),
            'left' => array(
                'name' => '演武厅',
                'label' => '左:演武厅',
                'dty' => 26,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '演武厅(危)',
        'desc' => '海盗们练武的地方！',
        'exits' => array(
            'up' => array(
                'name' => '码头',
                'label' => '上:码头',
                'dty' => 27,
            ),
            'right' => array(
                'name' => '练武场',
                'label' => '右:练武场',
                'dty' => 25,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90010,
                'name' => '【海贼教头拳豪】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '码头(危)',
        'desc' => '码头旁停泊着海盗团的战船。',
        'exits' => array(
            'down' => array(
                'name' => '演武厅',
                'label' => '下:演武厅',
                'dty' => 26,
            ),
            'left' => array(
                'name' => '海盗船',
                'label' => '左:海盗船',
                'dty' => 28,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90011,
                'name' => '【行动队长马景天】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海盗船(危)',
        'desc' => '海盗船你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '主船舱',
                'label' => '上:主船舱',
                'dty' => 29,
            ),
            'right' => array(
                'name' => '码头',
                'label' => '右:码头',
                'dty' => 27,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '主船舱(危)',
        'desc' => '主船舱你要往哪儿走？',
        'exits' => array(
            'up' => array(
                'name' => '甲板',
                'label' => '上:甲板',
                'dty' => 30,
            ),
            'down' => array(
                'name' => '海盗船',
                'label' => '下:海盗船',
                'dty' => 28,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '兵器库',
                'label' => '左:兵器库',
                'dty' => 31,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '烤肉房',
                'label' => '右:烤肉房',
                'dty' => 32,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '甲板(危)',
        'desc' => '空荡荡的，海风吹着真凉啊。',
        'exits' => array(
            'down' => array(
                'name' => '主船舱',
                'label' => '下:主船舱',
                'dty' => 29,
            ),
        ),
    ),
    array(
        'name' => '兵器库(危)',
        'desc' => '存放了海盗们的兵器',
        'exits' => array(
            'right' => array(
                'name' => '主船舱',
                'label' => '右:主船舱',
                'dty' => 29,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90012,
                'name' => '【船长护卫冰袍】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '烤肉房(危)',
        'desc' => '这里在给船员准备吃的',
        'exits' => array(
            'left' => array(
                'name' => '主船舱',
                'label' => '左:主船舱',
                'dty' => 29,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90013,
                'name' => '【船长护卫火袍】',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(1,1)(危)',
        'desc' => '海岸(1,1)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '海岸(1,2)',
                'label' => '上:海岸(1,2)',
                'dty' => 34,
            ),
            'left' => array(
                'name' => '码头（去长安）',
                'label' => '左:码头（去长安）',
                'dty' => 6,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海岸(2,1)',
                'label' => '右:海岸(2,1)',
                'dty' => 36,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90020,
                'name' => '？宝箱',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(1,2)(危)',
        'desc' => '海岸(1,2)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '海岸(1,3)',
                'label' => '上:海岸(1,3)',
                'dty' => 35,
            ),
            'down' => array(
                'name' => '海岸(1,1)',
                'label' => '下:海岸(1,1)',
                'dty' => 33,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海岸(2,2)',
                'label' => '右:海岸(2,2)',
                'dty' => 37,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(1,3)(危)',
        'desc' => '海岸(1,3)，往哪走呢？',
        'exits' => array(
            'down' => array(
                'name' => '海岸(1,2)',
                'label' => '下:海岸(1,2)',
                'dty' => 34,
            ),
            'right' => array(
                'name' => '海岸(2,3)',
                'label' => '右:海岸(2,3)',
                'dty' => 38,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90020,
                'name' => '？宝箱',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(2,1)(危)',
        'desc' => '海岸(2,1)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '海岸(2,2)',
                'label' => '上:海岸(2,2)',
                'dty' => 37,
            ),
            'left' => array(
                'name' => '海岸(1,1)',
                'label' => '左:海岸(1,1)',
                'dty' => 33,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海岸(3,1)',
                'label' => '右:海岸(3,1)',
                'dty' => 39,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(2,2)(危)',
        'desc' => '海岸(2,2)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '海岸(2,3)',
                'label' => '上:海岸(2,3)',
                'dty' => 38,
            ),
            'down' => array(
                'name' => '海岸(2,1)',
                'label' => '下:海岸(2,1)',
                'dty' => 36,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海岸(1,2)',
                'label' => '左:海岸(1,2)',
                'dty' => 34,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '海岸(3,2)',
                'label' => '右:海岸(3,2)',
                'dty' => 40,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90020,
                'name' => '？宝箱',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(2,3)(危)',
        'desc' => '海岸(2,3)，往哪走呢？',
        'exits' => array(
            'down' => array(
                'name' => '海岸(2,2)',
                'label' => '下:海岸(2,2)',
                'dty' => 37,
            ),
            'left' => array(
                'name' => '海岸(1,3)',
                'label' => '左:海岸(1,3)',
                'dty' => 35,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '海岸(3,3)',
                'label' => '右:海岸(3,3)',
                'dty' => 41,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(3,1)(危)',
        'desc' => '海岸(3,1)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '海岸(3,2)',
                'label' => '上:海岸(3,2)',
                'dty' => 40,
            ),
            'left' => array(
                'name' => '海岸(2,1)',
                'label' => '左:海岸(2,1)',
                'dty' => 36,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90020,
                'name' => '？宝箱',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(3,2)(危)',
        'desc' => '海岸(3,2)，往哪走呢？',
        'exits' => array(
            'up' => array(
                'name' => '海岸(3,3)',
                'label' => '上:海岸(3,3)',
                'dty' => 41,
            ),
            'down' => array(
                'name' => '海岸(3,1)',
                'label' => '下:海岸(3,1)',
                'dty' => 39,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '海岸(2,2)',
                'label' => '左:海岸(2,2)',
                'dty' => 37,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '海岸(3,3)(危)',
        'desc' => '海岸(3,3)，往哪走呢？',
        'exits' => array(
            'down' => array(
                'name' => '海岸(3,2)',
                'label' => '下:海岸(3,2)',
                'dty' => 40,
            ),
            'left' => array(
                'name' => '海岸(2,3)',
                'label' => '左:海岸(2,3)',
                'dty' => 38,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '营帐',
                'label' => '右:营帐',
                'dty' => 42,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 337,
                'name' => '海贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '营帐(危)',
        'desc' => '海贼头子1分钟后将会刷新。',
        'exits' => array(
            'left' => array(
                'name' => '海岸(3,3)',
                'label' => '左:海岸(3,3)',
                'dty' => 41,
            ),
        ),
    ),
);

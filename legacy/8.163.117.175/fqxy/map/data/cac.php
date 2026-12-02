<?php
/** 由 GM 地图编辑管理保存 */
return array(
    array(
        'name' => '十字街头',
        'desc' => '十字街头。。这里人来人往好不热闹！',
        'include_before' => 'rwmap/cac0.php',
        'exits' => array(
            'up' => array(
                'name' => '玄武大街',
                'dty' => 1,
            ),
            'down' => array(
                'name' => '朱雀大街',
                'dty' => 6,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '白虎大街',
                'dty' => 10,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '青龙大街',
                'dty' => 15,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30335,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30026,
                'name' => '【大唐帝王宫】',
                'cmd' => 7,
                'color' => 'flash:#A62B2B',
                'pos' => 'below_img',
            ),
            array(
                'id' => 29999,
                'name' => '【大师兄雷碧加冰的雕像】',
                'cmd' => 7,
                'color' => 'green',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30001,
                'name' => '☆白嫖炼丹炉☆',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 31156,
                'name' => '【相亲相爱一家人】',
                'cmd' => 7,
                'color' => '#8B4513',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30002,
                'name' => '十一月冲刺大赛',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 21,
                'name' => '张果老(开封传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 20,
                'name' => '李白(国家传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30003,
                'name' => '〖活动〗怪物猎人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30004,
                'name' => '〖活动〗试炼门童',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30005,
                'name' => '〖活动〗立冬节气大使',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '玄武大街',
        'desc' => '这里是玄武大街，西面传来阵阵丝竹声。',
        'exits' => array(
            'up' => array(
                'name' => '玄武大街',
                'dty' => 2,
            ),
            'down' => array(
                'name' => '十字街头',
                'dty' => 0,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '长安乐坊',
                'dty' => 19,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '长安武馆',
                'dty' => 131,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 1328,
                'name' => '【玄武居】',
                'cmd' => 7,
                'color' => 'gold',
                'pos' => 'after_name',
            ),
            array(
                'id' => 1329,
                'name' => '【如意传送门】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 1331,
                'name' => '如意特权大使',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 921,
                'name' => '〖活动〗金银山山神',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 1332,
                'name' => '国家大使(国家领地开通)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '玄武大街',
        'desc' => '东边传出朗朗读书声。',
        'exits' => array(
            'up' => array(
                'name' => '玄武大街',
                'dty' => 3,
            ),
            'down' => array(
                'name' => '玄武大街',
                'dty' => 1,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '天监台',
                'dty' => 23,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '国子监',
                'dty' => 24,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30006,
                'name' => '【傲视江湖】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30007,
                'name' => '【副本扫荡处】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30008,
                'name' => '凶兽BOSS',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30009,
                'name' => '【上古深渊】（神兽boss）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '玄武大街',
        'desc' => '宽阔的玄武大街',
        'exits' => array(
            'up' => array(
                'name' => '朝阳门',
                'dty' => 4,
            ),
            'down' => array(
                'name' => '玄武大街',
                'dty' => 2,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '禁卫营',
                'dty' => 28,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '封榜堂',
                'dty' => 25,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30010,
                'name' => '【财源广进】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30011,
                'name' => '巡逻官兵(每日)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30012,
                'name' => '西游福利大使',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '朝阳门',
        'desc' => '玄武门是大唐皇宫的入口，守卫森严！',
        'exits' => array(
            'up' => array(
                'name' => '玄武门',
                'dty' => 5,
            ),
            'down' => array(
                'name' => '玄武大街',
                'dty' => 3,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30013,
                'name' => '【福星高照】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30014,
                'name' => '老玩家回归大使',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '玄武门',
        'desc' => '玄武门是大唐皇宫的入口，守卫森严！',
        'exits' => array(
            'up' => array(
                'name' => '皇宫大门',
                'dty' => 134,
            ),
            'down' => array(
                'name' => '朝阳门',
                'dty' => 4,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '英雄大厅',
                'dty' => 29,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '活动大厅',
                'dty' => 30,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30015,
                'name' => '【金玉满堂】',
                'cmd' => 798,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30016,
                'name' => '【财气宝石升级】',
                'cmd' => 799,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30017,
                'name' => '【财神专属兑换】',
                'cmd' => 800,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30018,
                'name' => '【每日开宝箱额外礼】',
                'cmd' => 788,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30019,
                'name' => '【限时】神秘商人(超丰厚魔王宝箱)',
                'cmd' => 789,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30020,
                'name' => '〖秘籍〗商人',
                'cmd' => 794,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30021,
                'name' => '〖宝石〗商人（展示）',
                'cmd' => 794,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30022,
                'name' => '〖元丹〗商人（展示）',
                'cmd' => 794,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30023,
                'name' => '〖金丹〗商人（展示）',
                'cmd' => 794,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30024,
                'name' => '〖冠军〗商人(展示)',
                'cmd' => 794,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30025,
                'name' => '〖财气宝石V〗商人(展示)',
                'cmd' => 794,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '朱雀大街',
        'desc' => '朱雀大街上商家众多，来往游人络绎不绝。',
        'include_before' => 'rwmap/cac6.php',
        'exits' => array(
            'up' => array(
                'name' => '十字街头',
                'dty' => 0,
            ),
            'down' => array(
                'name' => '朱雀大街',
                'dty' => 7,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '董记当铺',
                'dty' => 99,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '南城客栈',
                'dty' => 96,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31005,
                'name' => '【朱雀居】',
                'cmd' => 7,
                'color' => 'crimson',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31006,
                'name' => '【副本材料兑换处】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31007,
                'name' => '【强化精魄奖励兑换】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 32,
                'name' => '疥顶小僧',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31008,
                'name' => '多宝道人【洞天福地】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31009,
                'name' => '西域商人（赏金）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31010,
                'name' => '宝宝专员',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '朱雀大街',
        'desc' => '宽阔的朱雀大街',
        'include_before' => 'rwmap/cac7.php',
        'exits' => array(
            'up' => array(
                'name' => '朱雀大街',
                'dty' => 6,
            ),
            'down' => array(
                'name' => '朱雀大街',
                'dty' => 8,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '鞋帽店',
                'dty' => 101,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '回春药店',
                'dty' => 22,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30337,
                'name' => '飞贼背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30028,
                'name' => '【五岳独尊】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30029,
                'name' => '和尚',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '朱雀大街',
        'desc' => '左边是背阴巷，右边过去望南街！',
        'include_before' => 'rwmap/cac8.php',
        'exits' => array(
            'up' => array(
                'name' => '朱雀大街',
                'dty' => 7,
            ),
            'down' => array(
                'name' => '长安南门',
                'dty' => 9,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '背阴巷',
                'dty' => 61,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '望南街',
                'dty' => 85,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30338,
                'name' => '飞贼背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30123,
                'name' => '【吉祥如意】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 37,
                'name' => '水果贩子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30124,
                'name' => '路人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '长安南门',
        'desc' => '这里是长安的南城口。',
        'include_before' => 'rwmap/cac9.php',
        'exits' => array(
            'up' => array(
                'name' => '朱雀大街',
                'dty' => 8,
            ),
            'down' => array(
                'name' => '泾水桥(危)',
                'dty' => 116,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30339,
                'name' => '飞贼背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30125,
                'name' => '【良辰美景】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30050,
                'name' => '守城武将',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30051,
                'name' => '小兵(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30051,
                'name' => '小兵(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '白虎大街',
        'desc' => '一条宽阔的石板大街。',
        'exits' => array(
            'up' => array(
                'name' => '三联书店',
                'dty' => 36,
            ),
            'down' => array(
                'name' => '相记银庄',
                'dty' => 37,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '白虎大街',
                'dty' => 11,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '十字街头',
                'dty' => 0,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 1335,
                'name' => '【白虎居】',
                'cmd' => 7,
                'color' => 'deeppink',
                'pos' => 'after_name',
            ),
            array(
                'id' => 1336,
                'name' => '【升级送豪礼】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 1337,
                'name' => '【千里镜】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 1338,
                'name' => '〖活动〗【山河社稷图】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '白虎大街',
        'desc' => '南边有一座大府邸，北面是长安衙门。',
        'include_before' => 'rwmap/cac11.php',
        'exits' => array(
            'up' => array(
                'name' => '长安官府',
                'dty' => 44,
            ),
            'down' => array(
                'name' => '总管府',
                'dty' => 38,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '白虎大街',
                'dty' => 12,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '白虎大街',
                'dty' => 10,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30340,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30033,
                'name' => '【武动乾坤】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30034,
                'name' => '牛郎',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 451,
                'name' => '李捕头',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '白虎大街',
        'desc' => '北边是家大的酒楼，而南面是家寺院。',
        'include_before' => 'rwmap/cac12.php',
        'exits' => array(
            'up' => array(
                'name' => '喜福会',
                'dty' => 48,
            ),
            'down' => array(
                'name' => '化生寺(强化)',
                'dty' => 50,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '白虎大街',
                'dty' => 13,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '白虎大街',
                'dty' => 11,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30346,
                'name' => '算命仙',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 702,
                'name' => '教训众酒客',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30345,
                'name' => '众酒客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30344,
                'name' => '被打书生',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30343,
                'name' => '游方僧人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30342,
                'name' => '点点蓝光',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30037,
                'name' => '【斗转星移】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 88,
                'name' => '游方僧人',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '白虎大街',
        'desc' => '这里已是白虎大街的西段。',
        'include_before' => 'rwmap/cac13.php',
        'exits' => array(
            'up' => array(
                'name' => '歪柳巷',
                'dty' => 51,
            ),
            'down' => array(
                'name' => '背阴巷',
                'dty' => 59,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '长安西门',
                'dty' => 14,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '白虎大街',
                'dty' => 12,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30377,
                'name' => '飞贼背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30348,
                'name' => '相似的背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30347,
                'name' => '点点蓝光',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30046,
                'name' => '【秋水伊人】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30047,
                'name' => '小混混',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '长安西门',
        'desc' => '这是长安南门。有威武的将士镇守，出入需小心。',
        'include_before' => 'rwmap/cac14.php',
        'exits' => array(
            'left' => array(
                'name' => '金城郡南',
                'dty' => 102,
            ),
            'right' => array(
                'name' => '白虎大街',
                'dty' => 13,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30350,
                'name' => '胆小的书生',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30049,
                'name' => '【玉树临风】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30050,
                'name' => '守城武将',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30050,
                'name' => '守城武将',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30051,
                'name' => '小兵(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30051,
                'name' => '小兵(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '青龙大街',
        'desc' => '一条宽阔的石板大街。',
        'exits' => array(
            'up' => array(
                'name' => '杂货行',
                'dty' => 69,
            ),
            'down' => array(
                'name' => '兵器店',
                'dty' => 70,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '十字街头',
                'dty' => 0,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '青龙大街',
                'dty' => 16,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 31001,
                'name' => '【青龙居】',
                'cmd' => 7,
                'color' => 'cyan',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31002,
                'name' => '玩家邀请奖励兑换',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31003,
                'name' => '【轮回石】（轮回幻境）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31004,
                'name' => '新手训练员（邀请玩家活动、每日）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '青龙大街',
        'desc' => '宽阔的青龙大街',
        'exits' => array(
            'up' => array(
                'name' => '振远镖局',
                'dty' => 91,
            ),
            'down' => array(
                'name' => '将军府',
                'dty' => 72,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青龙大街',
                'dty' => 15,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '青龙大街',
                'dty' => 17,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30380,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30099,
                'name' => '【追星逐月】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '青龙大街',
        'desc' => '宽阔的青龙大街',
        'include_before' => 'rwmap/cac17.php',
        'exits' => array(
            'up' => array(
                'name' => '东营房',
                'dty' => 81,
            ),
            'down' => array(
                'name' => '清虚观',
                'dty' => 71,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青龙大街',
                'dty' => 16,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '青龙大街',
                'dty' => 148,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30351,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30103,
                'name' => '【虎跃龙威】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 43,
                'name' => '游侠儿',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '东城门',
        'desc' => '这是长安东门。有威武的将士镇守，出入需小心',
        'exits' => array(
            'left' => array(
                'name' => '青龙大街',
                'dty' => 148,
            ),
        ),
    ),
    array(
        'name' => '长安乐坊',
        'desc' => '这里是长安城一家有名的娱乐场所。',
        'exits' => array(
            'up' => array(
                'name' => '长安赌坊',
                'dty' => 20,
            ),
            'down' => array(
                'name' => '幻想大剧场',
                'dty' => 21,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '玄武大街',
                'dty' => 1,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 1333,
                'name' => '招亲大使(与NPC结婚)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 1334,
                'name' => '公孙大娘(改变性别)',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '长安赌坊',
        'desc' => '这里都是来来往往的赌客。',
        'exits' => array(
            'down' => array(
                'name' => '长安乐坊',
                'dty' => 19,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30081,
                'name' => '大富翁轮盘',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '幻想大剧场',
        'desc' => '这里是长安的贵族富豪经常光临的场所。',
        'exits' => array(
            'up' => array(
                'name' => '长安乐坊',
                'dty' => 19,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30082,
                'name' => '〖剧场礼品〗兑换',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30083,
                'name' => '剧场负责人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '回春药店',
        'desc' => '这里是长安最好的药铺',
        'include_before' => 'rwmap/cac22.php',
        'exits' => array(
            'left' => array(
                'name' => '朱雀大街',
                'dty' => 7,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 54,
                'name' => '杨中顺',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30139,
                'name' => '【保命丹】兑换【中保命丹】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30140,
                'name' => '【中保命丹】兑换【大保命丹】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30141,
                'name' => '【大保命丹】兑换【超保命丹】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '天监台',
        'desc' => '这里便是朝廷每年举行祭天仪式的地方。',
        'include_before' => 'rwmap/cac23.php',
        'exits' => array(
            'right' => array(
                'name' => '玄武大街',
                'dty' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30088,
                'name' => '【祭天台】（召唤boss）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30089,
                'name' => '【39级转职】天监先生袁天罡',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '国子监',
        'desc' => '这个地方就是大唐国子监的书院了',
        'include_before' => 'rwmap/cac24.php',
        'exits' => array(
            'left' => array(
                'name' => '玄武大街',
                'dty' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 60,
                'name' => '大学士贺知章',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '封榜堂',
        'desc' => '这里是长安的封榜堂',
        'exits' => array(
            'left' => array(
                'name' => '玄武大街',
                'dty' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30090,
                'name' => '官职晋升',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30091,
                'name' => '大宰相房玄龄(帮会、帮战管理)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 62,
                'name' => '房玄龄(帮派)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '长安北门',
        'desc' => '宽阔的玄武北门',
        'exits' => array(
            'left' => array(
                'name' => '玄武大街',
                'dty' => 3,
            ),
            'right' => array(
                'name' => '桂花树(往月宫)',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '长安武馆',
        'desc' => '玄武门旁边的武馆听说是朝廷开来选拔人才所用，守卫森严',
        'exits' => array(
            'right' => array(
                'name' => '玄武门',
                'dty' => 4,
            ),
        ),
    ),
    array(
        'name' => '禁卫营',
        'desc' => '这里是长安的禁卫营',
        'exits' => array(
            'right' => array(
                'name' => '玄武大街',
                'dty' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 65,
                'name' => '御林军校尉',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 65,
                'name' => '御林军校尉',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 65,
                'name' => '御林军校尉',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30,
                'name' => '金甲禁卫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 30,
                'name' => '金甲禁卫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '英雄大厅',
        'desc' => '这里是长安的英雄大厅',
        'exits' => array(
            'right' => array(
                'name' => '玄武门',
                'dty' => 5,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30092,
                'name' => '〖腊八粥(魔)〗(旧)属性重置',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30093,
                'name' => '〖腊八粥(魔)〗(旧)换〖腊八粥(魔)〗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30094,
                'name' => '跨服领奖台',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '活动大厅',
        'desc' => '各种活动在这里进行！',
        'exits' => array(
            'left' => array(
                'name' => '玄武门',
                'dty' => 5,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30095,
                'name' => '蟠桃园指南',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30096,
                'name' => '蟠桃仙子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '步道',
        'desc' => '威严大气的皇宫广场，通往皇宫各处！',
        'exits' => array(
            'up' => array(
                'name' => '太极殿',
                'dty' => 32,
            ),
            'down' => array(
                'name' => '皇宫大门',
                'dty' => 134,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30,
                'name' => '金甲卫士',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30,
                'name' => '金甲卫士',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '太极殿',
        'desc' => '威严大气的太极殿！',
        'include_before' => './rwmap/hg32.php',
        'exits' => array(
            'down' => array(
                'name' => '皇宫广场',
                'dty' => 31,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30027,
                'name' => '唐王',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 71,
                'name' => '李世民',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '金豆大厅',
        'desc' => '人来人往拿着金豆兑换各种宝贝！',
        'exits' => array(
            'up' => array(
                'name' => '皇宫广场',
                'dty' => 31,
            ),
        ),
    ),
    array(
        'name' => '皇族花园',
        'desc' => '最漂亮的皇族花园',
        'exits' => array(
            'right' => array(
                'name' => '皇宫广场',
                'dty' => 31,
            ),
        ),
    ),
    array(
        'name' => '国家大厅',
        'desc' => '玩家攻占某个小城之后才能在这儿行驶国家权力',
        'exits' => array(
            'left' => array(
                'name' => '皇宫广场',
                'dty' => 31,
            ),
        ),
    ),
    array(
        'name' => '三联书店',
        'desc' => '长安的三联书店',
        'exits' => array(
            'down' => array(
                'name' => '白虎大街',
                'dty' => 10,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30031,
                'name' => '老板孔方兄（书符）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 75,
                'name' => '孔方兄(书符)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '相记银庄',
        'desc' => '这是一家老字号的钱庄，声誉非常好。',
        'exits' => array(
            'up' => array(
                'name' => '白虎大街',
                'dty' => 10,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 0,
                'name' => '存取物品',
                'cmd' => 726,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 31011,
                'name' => '〖银锭〗回收(7亿银两)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 77,
                'name' => '钱庄掌柜:铁算盘',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 145,
                'name' => '宠物管理员',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 1340,
                'name' => '散财童子（武财神试炼传送）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 77,
                'name' => '铁算盘（开户存钱）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '总管府',
        'desc' => '长安的总管府',
        'exits' => array(
            'up' => array(
                'name' => '白虎大街',
                'dty' => 11,
            ),
            'down' => array(
                'name' => '客厅',
                'dty' => 39,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 78,
                'name' => '大管家李丁',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30036,
                'name' => '家丁',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '客厅',
        'desc' => '客厅往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '总管府',
                'dty' => 38,
            ),
            'down' => array(
                'name' => '后院',
                'dty' => 74,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '宴厅',
                'dty' => 42,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30155,
                'name' => '侍女',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '后院',
        'desc' => '总管府后院',
        'exits' => array(
            'up' => array(
                'name' => '客厅',
                'dty' => 39,
            ),
            'down' => array(
                'name' => '花园',
                'dty' => 41,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '阁楼',
                'dty' => 43,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30036,
                'name' => '家丁',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '花园',
        'desc' => '一个大花园，种了许多叫不出名字的',
        'exits' => array(
            'up' => array(
                'name' => '后院',
                'dty' => 74,
            ),
        ),
    ),
    array(
        'name' => '宴厅',
        'desc' => '总管府的宴客厅！',
        'exits' => array(
            'left' => array(
                'name' => '客厅',
                'dty' => 39,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30156,
                'name' => '小丫鬟',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '阁楼',
        'desc' => '一座漂亮的小阁楼，紧靠花园，十分安静！',
        'exits' => array(
            'left' => array(
                'name' => '后院',
                'dty' => 74,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30156,
                'name' => '小丫鬟',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '长安官府',
        'desc' => '长安官府往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '衙门公堂',
                'dty' => 45,
            ),
            'down' => array(
                'name' => '白虎大街',
                'dty' => 11,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '天牢',
                'dty' => 47,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30035,
                'name' => '官府告示',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 81,
                'name' => '衙役',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '衙门公堂',
        'desc' => '这是衙门的公堂，是太守升堂审案的地方',
        'include_before' => 'rwmap/cac45.php',
        'exits' => array(
            'down' => array(
                'name' => '长安官府',
                'dty' => 44,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30352,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 81,
                'name' => '衙役',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 81,
                'name' => '衙役',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '天牢',
        'desc' => '天牢往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '天牢',
                'dty' => 47,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 82,
                'name' => '牢头',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '天牢',
        'desc' => '天牢往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '天牢',
                'dty' => 47,
            ),
        ),
    ),
    array(
        'name' => '喜福会',
        'desc' => '这里是长安城里最好的一个饭馆了。',
        'include_before' => 'rwmap/cac48.php',
        'exits' => array(
            'up' => array(
                'name' => '喜福会二楼',
                'dty' => 49,
            ),
            'down' => array(
                'name' => '白虎大街',
                'dty' => 12,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30354,
                'name' => '点点蓝光',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 83,
                'name' => '店小二',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30038,
                'name' => '食客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30039,
                'name' => '酒客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '喜福会二楼',
        'desc' => '喜福会二楼往哪里走呢？',
        'include_before' => 'rwmap/cac49.php',
        'exits' => array(
            'down' => array(
                'name' => '喜福会',
                'dty' => 48,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30438,
                'name' => '雾渊道长',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30357,
                'name' => '舞娘',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30356,
                'name' => '偷偷抹上磷粉',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30355,
                'name' => '殷净年',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 5,
                'name' => '小兰',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30039,
                'name' => '酒客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30039,
                'name' => '酒客',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '化生寺',
        'desc' => '化生寺往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '白虎大街',
                'dty' => 12,
            ),
        ),
    ),
    array(
        'name' => '歪柳巷',
        'desc' => '巷子两边是成行的柳树，而柳树皆成扭曲状。',
        'include_before' => 'rwmap/cac51.php',
        'exits' => array(
            'up' => array(
                'name' => '歪柳巷',
                'dty' => 52,
            ),
            'down' => array(
                'name' => '白虎大街',
                'dty' => 13,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '包子铺',
                'dty' => 56,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '鼓楼',
                'dty' => 57,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30349,
                'name' => '飞贼背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30359,
                'name' => '点点蓝光',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30048,
                'name' => '卖糖人的',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 92,
                'name' => '小女孩',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90033,
                'name' => '卖糖人的',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 90034,
                'name' => '小女孩',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '歪柳巷',
        'desc' => '这里与城内相比多出几分闲情安逸。',
        'include_before' => 'rwmap/cac52.php',
        'exits' => array(
            'up' => array(
                'name' => '城隍庙',
                'dty' => 53,
            ),
            'down' => array(
                'name' => '歪柳巷',
                'dty' => 51,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '袁氏草堂',
                'dty' => 54,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '古董店',
                'dty' => 55,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30363,
                'name' => '挨打的丫环',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30365,
                'name' => '打人的野蛮丫头',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30366,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30368,
                'name' => '小流氓',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 700,
                'name' => '教训小流氓',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30362,
                'name' => '银花',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30361,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 701,
                'name' => '教训野蛮丫头',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 93,
                'name' => '江湖艺人',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 94,
                'name' => '香客',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 103,
                'name' => '小流氓',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '城隍庙',
        'desc' => '城隍庙里香火极盛。',
        'include_before' => 'rwmap/cac53.php',
        'exits' => array(
            'down' => array(
                'name' => '歪柳巷',
                'dty' => 52,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30367,
                'name' => '远远传来一声尖叫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30364,
                'name' => '烧香许愿',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 95,
                'name' => '进香客',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 96,
                'name' => '许愿女',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 97,
                'name' => '庙祝',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 94,
                'name' => '香客',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '袁氏草堂',
        'desc' => '袁氏草堂往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '歪柳巷',
                'dty' => 52,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 98,
                'name' => '袁守诚',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 99,
                'name' => '白衣秀士',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '古董店',
        'desc' => '古董店往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '歪柳巷',
                'dty' => 52,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30154,
                'name' => '古玩乐',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '包子铺',
        'desc' => '包子铺往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '歪柳巷',
                'dty' => 52,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 101,
                'name' => '贾二',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '鼓楼',
        'desc' => '京城内报时辰的大鼓，好像需要一个鼓锤来敲响',
        'include_before' => 'rwmap/cac57.php',
        'exits' => array(
            'left' => array(
                'name' => '歪柳巷',
                'dty' => 52,
            ),
            'out' => array(
                'name' => '进入秘道',
                'label' => '进入秘道',
                'dty' => 154,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30376,
                'name' => '飞贼',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30375,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30374,
                'name' => '跟衙役回衙门',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30373,
                'name' => '衙役',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 706,
                'name' => '教训飞贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 705,
                'name' => '杀死绿衣女子',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 704,
                'name' => '教训凌月',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30372,
                'name' => '飞花教教主',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30371,
                'name' => '绿衣女子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30370,
                'name' => '舞娘',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30369,
                'name' => '点点蓝光',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30153,
                'name' => '大鼓（密道）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '背阴巷',
        'desc' => '背阴巷往哪里走呢？',
        'include_before' => 'rwmap/cac58.php',
    ),
    array(
        'name' => '背阴巷',
        'desc' => '背阴巷往哪里走呢？',
        'include_before' => 'rwmap/cac59.php',
        'exits' => array(
            'up' => array(
                'name' => '白虎大街',
                'dty' => 13,
            ),
            'down' => array(
                'name' => '背阴巷',
                'dty' => 60,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '小酒馆',
                'dty' => 67,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '民居',
                'dty' => 62,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30378,
                'name' => '飞贼背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 104,
                'name' => '穷汉',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 103,
                'name' => '小流氓',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '背阴巷',
        'desc' => '背阴巷往哪里走呢？',
        'include_before' => 'rwmap/cac60.php',
        'exits' => array(
            'up' => array(
                'name' => '背阴巷',
                'dty' => 59,
            ),
            'down' => array(
                'name' => '背阴巷',
                'dty' => 61,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '三花堂',
                'dty' => 65,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '杂货铺',
                'dty' => 66,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30127,
                'name' => '瘦老头（每日）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 105,
                'name' => '黑狗',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '背阴巷',
        'desc' => '背阴巷往哪里走呢？',
        'include_before' => 'rwmap/cac61.php',
        'exits' => array(
            'up' => array(
                'name' => '背阴巷',
                'dty' => 60,
            ),
            'down' => array(
                'name' => '民居',
                'dty' => 68,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '粮店',
                'dty' => 63,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '朱雀大街',
                'dty' => 8,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30379,
                'name' => '飞贼背影',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30126,
                'name' => '中年妇女（每日）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 107,
                'name' => '花母鸡',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '民居',
        'desc' => '背阴巷的一间民居',
        'exits' => array(
            'left' => array(
                'name' => '背阴巷',
                'dty' => 59,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 116,
                'name' => '李玉娘',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30152,
                'name' => '女孩',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '粮店',
        'desc' => '背阴巷的一间小粮店',
        'exits' => array(
            'right' => array(
                'name' => '背阴巷',
                'dty' => 61,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 110,
                'name' => '丰永贵',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '民居',
        'desc' => '背阴巷的一间民居',
        'exits' => array(
            'left' => array(
                'name' => '背阴巷',
                'dty' => 61,
            ),
        ),
    ),
    array(
        'name' => '三花堂',
        'desc' => '背阴巷的黑帮',
        'exits' => array(
            'right' => array(
                'name' => '背阴巷',
                'dty' => 60,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 111,
                'name' => '打手',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30150,
                'name' => '二堂主—花忍',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '杂货铺',
        'desc' => '背阴巷的一间小杂货铺',
        'exits' => array(
            'left' => array(
                'name' => '背阴巷',
                'dty' => 60,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 113,
                'name' => '老板魏录齐',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30151,
                'name' => '冰谷巡使',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '小酒馆',
        'desc' => '背阴巷的一间小酒馆',
        'exits' => array(
            'right' => array(
                'name' => '背阴巷',
                'dty' => 59,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 114,
                'name' => '王小二',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 115,
                'name' => '苦力',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 115,
                'name' => '苦力',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '民居',
        'desc' => '背阴巷的一间民居',
        'exits' => array(
            'up' => array(
                'name' => '背阴巷',
                'dty' => 61,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 108,
                'name' => '大公鸡',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30128,
                'name' => '小痞子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30128,
                'name' => '小痞子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '杂货行',
        'desc' => '这里每天都有很多人来人往',
        'exits' => array(
            'down' => array(
                'name' => '青龙大街',
                'dty' => 15,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30070,
                'name' => '杂货拍卖行',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30071,
                'name' => '卖东西',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30072,
                'name' => '老板戴文重',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30073,
                'name' => '伙计',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30073,
                'name' => '伙计',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '兵器店',
        'desc' => '这是长安城里的兵器铺。',
        'exits' => array(
            'up' => array(
                'name' => '青龙大街',
                'dty' => 15,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30074,
                'name' => '打孔器合成',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30075,
                'name' => '水晶宝石合成',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30076,
                'name' => '金佛玄宝石升级',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30077,
                'name' => '锻造升级【防具宝石】(攻)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30078,
                'name' => '锻造升级【防具宝石】(防)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30079,
                'name' => '锻造升级【防具宝石】(魔)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30080,
                'name' => '锻造升级【兵器宝石】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 119,
                'name' => '老板娘萧晓',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '清虚观',
        'desc' => '清虚观是长安城里的道观，大唐时不仅佛法盛行，道家也深受净重',
        'include_before' => 'rwmap/cac71_1.php',
        'exits' => array(
            'up' => array(
                'name' => '青龙大街',
                'dty' => 17,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 120,
                'name' => '雾渊道长',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30107,
                'name' => '小道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30107,
                'name' => '小道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '将军府',
        'desc' => '这里是当朝大将秦叔宝的官邸。',
        'exits' => array(
            'up' => array(
                'name' => '青龙大街',
                'dty' => 16,
            ),
            'down' => array(
                'name' => '练武场',
                'dty' => 137,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30100,
                'name' => '总管秦安（师门书符+39转职）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '将军府前院',
        'desc' => '气势巍峨将军府的前院',
        'exits' => array(
            'up' => array(
                'name' => '将军府',
                'dty' => 72,
            ),
            'down' => array(
                'name' => '后院',
                'dty' => 74,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '结义堂',
                'dty' => 76,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '秦府正厅',
                'dty' => 77,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '后院',
        'desc' => '后院并不大',
        'exits' => array(
            'up' => array(
                'name' => '将军府前院',
                'dty' => 73,
            ),
            'right' => array(
                'name' => '凉亭',
                'dty' => 75,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '凉亭',
        'desc' => '一个精美的凉亭',
        'exits' => array(
            'left' => array(
                'name' => '后院',
                'dty' => 74,
            ),
        ),
    ),
    array(
        'name' => '结义堂',
        'desc' => '众将的义气而设立的大堂',
        'exits' => array(
            'right' => array(
                'name' => '将军府前院',
                'dty' => 73,
            ),
        ),
    ),
    array(
        'name' => '秦府正厅',
        'desc' => '王府的正厅',
        'exits' => array(
            'left' => array(
                'name' => '将军府前院',
                'dty' => 73,
            ),
        ),
    ),
    array(
        'name' => '将军堂',
        'desc' => '这里是秦府众将军议事之所',
        'exits' => array(
            'right' => array(
                'name' => '将军府',
                'dty' => 72,
            ),
        ),
    ),
    array(
        'name' => '练兵场',
        'desc' => '秦王府势力强大，有专门的练兵场',
        'exits' => array(
            'left' => array(
                'name' => '将军府',
                'dty' => 72,
            ),
            'right' => array(
                'name' => '马棚',
                'dty' => 80,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '马棚',
        'desc' => '秦府的马棚，偶尔能看到名贵的品种',
        'exits' => array(
            'left' => array(
                'name' => '练兵场',
                'dty' => 79,
            ),
        ),
    ),
    array(
        'name' => '东营房',
        'desc' => '长安城里的兵营',
        'exits' => array(
            'down' => array(
                'name' => '青龙大街',
                'dty' => 17,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30104,
                'name' => '（79转职）开国元勋程咬金',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30105,
                'name' => '副将祝维昌',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30106,
                'name' => '副将魏满',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '马场',
        'desc' => '马场里面宽大，马棚里养着良种骏马',
        'exits' => array(
            'down' => array(
                'name' => '青龙大街',
                'dty' => 148,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 131,
                'name' => '马官',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30109,
                'name' => '灰鬃马',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 127,
                'name' => '枣红马',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30110,
                'name' => '高背马',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '望南街',
        'desc' => '望南街往哪里走？',
        'include_before' => 'rwmap/cac83.php',
        'exits' => array(
            'up' => array(
                'name' => '青龙大街',
                'dty' => 148,
            ),
            'down' => array(
                'name' => '望南街',
                'dty' => 85,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '碑林',
                'dty' => 89,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '珠宝店',
                'dty' => 149,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30111,
                'name' => '赵秀才',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '望南街',
        'desc' => '望南街往哪里走？',
        'exits' => array(
            'up' => array(
                'name' => '望南街',
                'dty' => 83,
            ),
            'down' => array(
                'name' => '望南街',
                'dty' => 85,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '进士场',
                'dty' => 94,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '始皇陵',
                'dty' => 92,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '望南街',
        'desc' => '望南街也是长安的重要街道',
        'include_before' => 'rwmap/cac85.php',
        'exits' => array(
            'up' => array(
                'name' => '望南街',
                'dty' => 84,
            ),
            'down' => array(
                'name' => '慈恩寺',
                'dty' => 86,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '朱雀大街',
                'dty' => 8,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '曲江池',
                'dty' => 87,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30381,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '慈恩寺',
        'desc' => '进入眼帘的是雄伟的大雁塔。',
        'exits' => array(
            'up' => array(
                'name' => '望南街',
                'dty' => 85,
            ),
            'down' => array(
                'name' => '小雁塔',
                'dty' => 130,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '大雁塔',
                'dty' => 129,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30121,
                'name' => '迎客僧',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30122,
                'name' => '扫地僧(转门派)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '曲江池',
        'desc' => '曲江池终年都有着清澈干净的泉水，这要归功于东边的仙泉',
        'exits' => array(
            'left' => array(
                'name' => '望南街',
                'dty' => 85,
            ),
            'right' => array(
                'name' => '仙泉',
                'dty' => 88,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30129,
                'name' => '游人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30130,
                'name' => '花花公子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30131,
                'name' => '渔场管理员(端午节活动)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '仙泉',
        'desc' => '据说这仙泉里的水喝了可以强身健体，十分有益',
        'include_before' => 'rwmap/cac88.php',
        'exits' => array(
            'left' => array(
                'name' => '曲江池',
                'dty' => 87,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30404,
                'name' => '一片狼藉。。',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30401,
                'name' => '渌水罗衣',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30334,
                'name' => '师傅之墓',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30333,
                'name' => '将婆婆的尸体掩埋',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30332,
                'name' => '婆婆',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 697,
                'name' => '采集仙露',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30132,
                'name' => '浣衣女',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30132,
                'name' => '浣衣女',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '碑林',
        'desc' => '这里有王羲之，颜真卿，柳公泉，欧阳询，诸遂良所书的碑刻',
        'exits' => array(
            'right' => array(
                'name' => '望南街',
                'dty' => 83,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30113,
                'name' => '生火保暖',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30114,
                'name' => '石碑',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30114,
                'name' => '石碑',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30115,
                'name' => '背带公鸡',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '青龙镖局',
        'desc' => '这里的人都是忙忙碌碌的，有很多镖车等着出发',
        'exits' => array(
            'left' => array(
                'name' => '振远镖局',
                'dty' => 91,
            ),
            'right' => array(
                'name' => '望南街',
                'dty' => 85,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '振远镖局',
        'desc' => '创始人是老英雄萧振远.',
        'include_before' => 'rwmap/cac91.php',
        'exits' => array(
            'down' => array(
                'name' => '青龙大街',
                'dty' => 16,
            ),
            'left' => array(
                'name' => '西厢房',
                'dty' => 135,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '东厢房',
                'dty' => 136,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 707,
                'name' => '打败萧晓月',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30387,
                'name' => '上擂台比武',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30386,
                'name' => '算命仙',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30385,
                'name' => '秋香',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30384,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30383,
                'name' => '擂台上',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30382,
                'name' => '殷净年',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 142,
                'name' => '总镖头萧升',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '始皇陵',
        'desc' => '这是座落在官道以东的一个大丘陵',
        'exits' => array(
            'left' => array(
                'name' => '望南街',
                'dty' => 84,
            ),
            'right' => array(
                'name' => '兵马俑阵',
                'dty' => 93,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30119,
                'name' => '[挑战]守陵武将',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30120,
                'name' => '守陵小兵',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30120,
                'name' => '守陵小兵',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '兵马俑坑',
        'desc' => '兵马俑的入口',
        'include_before' => 'rwmap/cac93.php',
        'exits' => array(
            'left' => array(
                'name' => '始皇陵',
                'dty' => 92,
            ),
            'right' => array(
                'name' => '兵马佣(1,1)',
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30389,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 714,
                'name' => '打倒守门兵俑',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '进士场',
        'desc' => '据说新科进士在受赐之后都要在进士场题名刻碑',
        'exits' => array(
            'left' => array(
                'name' => '望南街',
                'dty' => 84,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 144,
                'name' => '钱秀才',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30118,
                'name' => '孙秀才',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '宠物店',
        'desc' => '长安城里贵妇人多，所以这宠物店的生意也好得很',
        'exits' => array(
            'right' => array(
                'name' => '朱雀大街',
                'dty' => 8,
            ),
        ),
    ),
    array(
        'name' => '南城客栈',
        'desc' => '长安街城里最大的南城客栈客栈，客人熙熙攘攘',
        'include_before' => './rwmap/cac96.php',
        'exits' => array(
            'left' => array(
                'name' => '朱雀大街',
                'dty' => 6,
            ),
            'right' => array(
                'name' => '客栈睡房',
                'dty' => 98,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30394,
                'name' => '一动不动的黑衣人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 699,
                'name' => '教训黑衣头领',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30393,
                'name' => '黑衣头领',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 706,
                'name' => '教训飞贼',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30392,
                'name' => '飞贼',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30327,
                'name' => '你突然想起…',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30326,
                'name' => '一阵忙碌之后',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30324,
                'name' => '醉道士',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 696,
                'name' => '黑衣客商',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30391,
                'name' => '客栈古董商',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30323,
                'name' => '店小二',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '南厢房',
        'desc' => '这是南城客栈的南厢房',
        'exits' => array(
            'up' => array(
                'name' => '南城客栈',
                'dty' => 96,
            ),
        ),
    ),
    array(
        'name' => '客栈睡房',
        'desc' => '这是南城客栈的客栈睡房',
        'include_before' => 'rwmap/cac98.php',
        'exits' => array(
            'left' => array(
                'name' => '南城客栈',
                'dty' => 96,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30396,
                'name' => '外面传来…',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 698,
                'name' => '教训黑衣大汉',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30331,
                'name' => '黑衣大汉',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30329,
                'name' => '大麻布口袋',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30325,
                'name' => '黑衣客人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30395,
                'name' => '呜呜～呜～',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30142,
                'name' => '睡觉（10万银两）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30143,
                'name' => '牛大呼',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 447,
                'name' => '黑衣头领',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '董记当铺',
        'desc' => '董记当铺的老板是个老奸巨滑的家伙',
        'include_before' => 'rwmap/cac99.php',
        'exits' => array(
            'left' => array(
                'name' => '当铺货场',
                'dty' => 100,
            ),
            'right' => array(
                'name' => '朱雀大街',
                'dty' => 6,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30030,
                'name' => '董朴升（每日）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '当铺货场',
        'desc' => '这里堆了不少货物，有不少老鼠跑来跑去',
        'exits' => array(
            'right' => array(
                'name' => '董记当铺',
                'dty' => 99,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 150,
                'name' => '大老鼠',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 150,
                'name' => '大老鼠',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '鞋帽店',
        'desc' => '这是家百年老字号的裁缝店',
        'exits' => array(
            'right' => array(
                'name' => '朱雀大街',
                'dty' => 7,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30137,
                'name' => '姚富贵',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30138,
                'name' => '二姨太',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '金城郡南',
        'desc' => '金城郡是西北地区的重要城镇',
        'include_before' => 'rwmap/cac102.php',
        'exits' => array(
            'up' => array(
                'name' => '昆仑山区',
                'dty' => 103,
            ),
            'left' => array(
                'name' => '饮马峪',
                'dty' => 111,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '长安西门',
                'dty' => 14,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30398,
                'name' => '胆小的书生',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30397,
                'name' => '摊贩',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30052,
                'name' => '百猎庄.韩如虎',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30053,
                'name' => '风味门.郭二娘',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '昆仑山区',
        'desc' => '苍茫昆仑，绵延千里。',
        'exits' => array(
            'up' => array(
                'name' => '昆仑山区',
                'dty' => 104,
            ),
            'down' => array(
                'name' => '金城郡南',
                'dty' => 102,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30054,
                'name' => '胖胖冬冬',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30055,
                'name' => '野狗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30056,
                'name' => '小狼',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30057,
                'name' => '杯中三分酒',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30058,
                'name' => '多事之秋',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '昆仑山区',
        'desc' => '苍茫昆仑，绵延千里。',
        'include_before' => 'rwmap/cac104.php',
        'exits' => array(
            'up' => array(
                'name' => '玉女峰',
                'dty' => 153,
            ),
            'down' => array(
                'name' => '昆仑山区',
                'dty' => 103,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '昆仑山麓',
                'dty' => 105,
                'seq' => 2,
            ),
            'out' => array(
                'name' => '进入雪山迷宫',
                'label' => '进入雪山迷宫',
                'dty' => 4,
                'dtx' => 44,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 90000,
                'name' => '*千年雪莲精',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30450,
                'name' => '发青的尸体',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30451,
                'name' => '白衣女子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30335,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '昆仑山麓',
        'desc' => '昆仑山麓往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '昆仑山区',
                'dty' => 104,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30157,
                'name' => '玉面公主',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '岸边',
        'desc' => '岩浆河的岸边，景色变得怪异起来',
        'exits' => array(
            'left' => array(
                'name' => '昆仑山区',
                'dty' => 104,
            ),
            'right' => array(
                'name' => '铁索桥',
                'dty' => 107,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '铁索桥',
        'desc' => '山洞连接火山底的岩浆池,炙热无比',
        'exits' => array(
            'left' => array(
                'name' => '岸边',
                'dty' => 106,
            ),
        ),
    ),
    array(
        'name' => '酒泉',
        'desc' => '酒泉往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '金城郡南',
                'dty' => 102,
            ),
            'left' => array(
                'name' => '嘉峪关',
                'dty' => 109,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '饮马峪',
                'dty' => 111,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '嘉峪关',
        'desc' => '嘉峪关往哪里走呢？',
        'exits' => array(
            'up' => array(
                'name' => '茶馆',
                'dty' => 110,
            ),
            'right' => array(
                'name' => '酒泉',
                'dty' => 108,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30065,
                'name' => '边关守将(传送)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30066,
                'name' => '边关守将',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '茶馆',
        'desc' => '一间小茶馆，路途歇脚的一个好地方',
        'exits' => array(
            'down' => array(
                'name' => '嘉峪关',
                'dty' => 109,
            ),
        ),
    ),
    array(
        'name' => '饮马峪',
        'desc' => '走进饮马峪，光线一下子暗了起来。',
        'include_before' => 'rwmap/cac111.php',
        'exits' => array(
            'up' => array(
                'name' => '酒泉郊外',
                'dty' => 156,
            ),
            'down' => array(
                'name' => '隐蔽的山谷',
                'dty' => 157,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '嘉峪关',
                'dty' => 109,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '金城郡南',
                'dty' => 102,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30399,
                'name' => '胆小的书生',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30062,
                'name' => '马盗',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30063,
                'name' => '马贼',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30350,
                'name' => '胆小的书生',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '土路',
        'desc' => '人来人往的官道',
        'exits' => array(
            'down' => array(
                'name' => '西瓜田',
            ),
            'left' => array(
                'name' => '土路',
                'dty' => 113,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '金城郡南',
                'dty' => 102,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '土路',
        'desc' => '人来人往的官道',
        'exits' => array(
            'up' => array(
                'name' => '方寸山下',
            ),
            'left' => array(
                'name' => '村口',
                'dty' => 114,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '土路',
                'dty' => 112,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '村口',
        'desc' => '人来人往的高家庄村口',
        'include_before' => 'rwmap/cac114.php',
        'exits' => array(
            'down' => array(
                'name' => '农舍',
                'dty' => 115,
            ),
            'left' => array(
                'name' => '高家大门',
                'seq' => 1,
            ),
            'right' => array(
                'name' => '土路',
                'dty' => 113,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30330,
                'name' => '清清',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '农舍',
        'desc' => '一间宽敞的农舍，打扫的干干净净',
        'include_before' => 'rwmap/cac115.php',
        'exits' => array(
            'up' => array(
                'name' => '村口',
                'dty' => 114,
            ),
        ),
    ),
    array(
        'name' => '泾水桥',
        'desc' => '一桥高跨泾水之上，气势非凡。',
        'include_before' => 'rwmap/cac116.php',
        'exits' => array(
            'up' => array(
                'name' => '长安南门',
                'dty' => 9,
            ),
            'down' => array(
                'name' => '泾水桥南',
                'dty' => 151,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '泾水滨',
                'dty' => 150,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '官道',
        'desc' => '人来人往的官道',
        'exits' => array(
            'up' => array(
                'name' => '南城门',
                'dty' => 9,
            ),
            'down' => array(
                'name' => '南海之滨',
                'dty' => 118,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '城南荒野',
                'dty' => 122,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '升仙村口',
                'dty' => 121,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '南海之滨',
        'desc' => '南海的边上，传说渡船就可以去南海了',
        'exits' => array(
            'up' => array(
                'name' => '官道',
                'dty' => 127,
            ),
            'down' => array(
                'name' => '沙滩',
                'dty' => 120,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '沙滩',
                'dty' => 120,
                'seq' => 2,
            ),
        ),
    ),
    array(
        'name' => '沙滩',
        'desc' => '南海边的沙滩',
        'exits' => array(
            'up' => array(
                'name' => '南海之滨',
                'dty' => 118,
            ),
        ),
    ),
    array(
        'name' => '沙滩',
        'desc' => '南海边的沙滩',
        'exits' => array(
            'left' => array(
                'name' => '南海之滨',
                'dty' => 118,
            ),
        ),
    ),
    array(
        'name' => '升仙村口',
        'desc' => '升仙村口往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '官道',
                'dty' => 127,
            ),
        ),
    ),
    array(
        'name' => '城南荒野',
        'desc' => '城南荒野往哪里走呢？',
        'exits' => array(
            'left' => array(
                'name' => '孤坟堆',
                'dty' => 123,
            ),
            'right' => array(
                'name' => '官道',
                'dty' => 127,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '孤坟堆',
        'desc' => '孤坟堆往哪里走呢？',
        'exits' => array(
            'right' => array(
                'name' => '城南荒野',
                'dty' => 122,
            ),
        ),
    ),
    array(
        'name' => '官道',
        'desc' => '人来人往的官道',
        'exits' => array(
            'up' => array(
                'name' => '东郊皇陵入口',
                'dty' => 126,
            ),
            'down' => array(
                'name' => '官道',
                'dty' => 127,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '东城门',
                'dty' => 18,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '修罗地狱入口',
                'dty' => 125,
                'seq' => 3,
            ),
        ),
    ),
    array(
        'name' => '修罗地狱入口',
        'desc' => '修罗地狱入口的入口',
        'exits' => array(
            'left' => array(
                'name' => '官道',
                'dty' => 127,
            ),
        ),
    ),
    array(
        'name' => '东郊皇陵入口',
        'desc' => '东郊皇陵共9层，从东郊皇陵一(6,6)可以到东郊皇陵二，依此类推',
        'exits' => array(
            'down' => array(
                'name' => '官道',
                'dty' => 127,
            ),
            'right' => array(
                'name' => '东郊皇陵一(1,1)',
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '官道',
        'desc' => '人来人往的官道',
        'exits' => array(
            'up' => array(
                'name' => '官道',
                'dty' => 127,
            ),
            'left' => array(
                'name' => '青石路',
                'dty' => 128,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '青石路',
        'desc' => '青石路往哪里走呢',
        'exits' => array(
            'left' => array(
                'name' => '傲来官道',
                'dty' => 127,
            ),
            'right' => array(
                'name' => '官道',
                'dty' => 127,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '大雁塔',
        'desc' => '大雁塔为一座七层方形塔，塔身十分雄伟。',
        'include_before' => 'rwmap/cac129.php',
        'exits' => array(
            'left' => array(
                'name' => '慈恩寺',
                'dty' => 86,
            ),
            'out' => array(
                'name' => '进入大雁塔',
                'label' => '进入大雁塔',
                'dty' => 30,
                'dtx' => 17,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30409,
                'name' => '萧晓月',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '小雁塔',
        'desc' => '有名的小雁塔',
        'exits' => array(
            'up' => array(
                'name' => '慈恩寺',
                'dty' => 86,
            ),
            'right' => array(
                'name' => '小雁塔',
                'dty' => 130,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '长安武馆',
        'exits' => array(
            'up' => array(
                'name' => '试炼之地',
                'dty' => 132,
            ),
            'left' => array(
                'name' => '玄武大街',
                'dty' => 1,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '练武场',
                'dty' => 133,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30084,
                'name' => '师徒系统功能菜单',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30085,
                'name' => '教头范芦平',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30086,
                'name' => '弟子',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '试炼之地',
        'exits' => array(
            'down' => array(
                'name' => '长安武馆',
                'dty' => 131,
            ),
        ),
    ),
    array(
        'name' => '练武场',
        'exits' => array(
            'left' => array(
                'name' => '长安武馆',
                'dty' => 131,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30097,
                'name' => '沙袋',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30098,
                'name' => '闪避木人',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '皇宫大门',
        'exits' => array(
            'up' => array(
                'name' => '步道',
                'dty' => 31,
            ),
            'down' => array(
                'name' => '玄武门',
                'dty' => 5,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30,
                'name' => '金甲卫士',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30,
                'name' => '金甲卫士',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30,
                'name' => '金甲禁卫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
            array(
                'id' => 30,
                'name' => '金甲禁卫',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'after_name',
            ),
        ),
    ),
    array(
        'name' => '西厢房',
        'desc' => '振远镖局的西厢房',
        'exits' => array(
            'right' => array(
                'name' => '振远镖局',
                'dty' => 91,
            ),
        ),
    ),
    array(
        'name' => '东厢房',
        'desc' => '振远镖局的东厢房',
        'exits' => array(
            'left' => array(
                'name' => '振远镖局',
                'dty' => 91,
            ),
        ),
    ),
    array(
        'name' => '练武场',
        'exits' => array(
            'up' => array(
                'name' => '将军府',
                'dty' => 72,
            ),
            'down' => array(
                'name' => '练武场',
                'dty' => 138,
                'seq' => 1,
            ),
            'right' => array(
                'name' => '马厩',
                'dty' => 139,
                'seq' => 2,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30101,
                'name' => '武魂庇护(将军府专属)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30102,
                'name' => '小童',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30102,
                'name' => '小童',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '练武场',
        'exits' => array(
            'up' => array(
                'name' => '练武场',
                'dty' => 137,
            ),
            'down' => array(
                'name' => '正厅',
                'dty' => 140,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '客房',
                'dty' => 141,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '兵器架',
                'dty' => 142,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30181,
                'name' => '秦富',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30182,
                'name' => '校尉（技能修复）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '马厩',
        'exits' => array(
            'left' => array(
                'name' => '练武场',
                'dty' => 137,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30183,
                'name' => '呼雷豹',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30184,
                'name' => '黄骠马',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30185,
                'name' => '喂马小兵',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '正厅',
        'exits' => array(
            'up' => array(
                'name' => '练武场',
                'dty' => 138,
            ),
            'down' => array(
                'name' => '后花园',
                'dty' => 143,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '西厢阁楼',
                'dty' => 144,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '凉亭',
                'dty' => 145,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30186,
                'name' => '秦琼(声望兑换+师门技能+79转职)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30187,
                'name' => '家将',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30187,
                'name' => '家将',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '客房',
        'exits' => array(
            'right' => array(
                'name' => '练武场',
                'dty' => 138,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30102,
                'name' => '小童',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30102,
                'name' => '小童',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '兵器架',
        'exits' => array(
            'left' => array(
                'name' => '练武场',
                'dty' => 138,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30188,
                'name' => '家将秦平',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '后花园',
        'exits' => array(
            'up' => array(
                'name' => '正厅',
                'dty' => 140,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30189,
                'name' => '花匠',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '西厢阁楼',
        'exits' => array(
            'left' => array(
                'name' => '西厢二楼',
                'dty' => 146,
            ),
            'right' => array(
                'name' => '正厅',
                'dty' => 140,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30190,
                'name' => '罗府家将罗春',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '凉亭',
        'exits' => array(
            'left' => array(
                'name' => '正厅',
                'dty' => 140,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30192,
                'name' => '白发老人（师门武器）',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '西厢二楼',
        'exits' => array(
            'left' => array(
                'name' => '将军府校场',
                'dty' => 147,
            ),
            'right' => array(
                'name' => '西厢阁楼',
                'dty' => 144,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30191,
                'name' => '开国元勋罗成',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '将军府校场',
        'exits' => array(
            'down' => array(
                'name' => '练武场',
                'dty' => 138,
            ),
            'right' => array(
                'name' => '西厢二楼',
                'dty' => 146,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '青龙大街',
        'desc' => '再往东边就要出城门了',
        'exits' => array(
            'up' => array(
                'name' => '马场',
                'dty' => 82,
            ),
            'down' => array(
                'name' => '望南街',
                'dty' => 83,
                'seq' => 1,
            ),
            'left' => array(
                'name' => '青龙大街',
                'dty' => 17,
                'seq' => 2,
            ),
            'right' => array(
                'name' => '长安东门',
                'dty' => 18,
                'seq' => 3,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30108,
                'name' => '【浮翠流丹】',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '珠宝店',
        'exits' => array(
            'left' => array(
                'name' => '望南街',
                'dty' => 83,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30116,
                'name' => '金不换(购买初始夫妻装备)',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30117,
                'name' => '富商',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '泾水滨',
        'desc' => '泾水东去，绿杨城郭。',
        'exits' => array(
            'left' => array(
                'name' => '泾水桥',
                'dty' => 116,
            ),
            'right' => array(
                'name' => '泾水滨',
                'dty' => 152,
                'seq' => 1,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 163,
                'name' => '渔夫李定',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 30145,
                'name' => '渔夫张稍',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
            array(
                'id' => 163,
                'name' => '渔夫李定',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '泾水桥南',
        'desc' => '往南是一条宽阔的官道，周围是一片荒野。',
        'exits' => array(
            'up' => array(
                'name' => '泾水桥',
                'dty' => 116,
            ),
            'out' => array(
                'name' => '进入城南荒野',
                'label' => '进入城南荒野',
                'dty' => 24,
                'dtx' => 16,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '泾水滨',
        'desc' => '你深吸一口气，微风中一股清新气息。',
        'exits' => array(
            'left' => array(
                'name' => '泾水滨',
                'dty' => 150,
            ),
        ),
        'npcs' => array(
            array(
                'id' => 30407,
                'name' => '钓鲤鱼～',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ),
        ),
    ),
    array(
        'name' => '玉女峰',
        'desc' => '四处白雪皑皑，一片冰雪世界。',
        'exits' => array(
            'down' => array(
                'name' => '昆仑山区',
                'dty' => 104,
            ),
        ),
    ),
    array(
        'name' => '秘道',
        'exits' => array(
            'up' => array(
                'name' => '鼓楼',
                'dty' => 57,
            ),
            'right' => array(
                'name' => '昏暗的密室',
                'dty' => 155,
                'seq' => 1,
            ),
        ),
    ),
    array(
        'name' => '昏暗的密室',
        'desc' => '狭小的空间只放置了一张八仙桌和几张凳子。',
        'exits' => array(
            'left' => array(
                'name' => '秘道',
                'dty' => 154,
            ),
        ),
    ),
    array(
        'name' => '酒泉郊外',
        'exits' => array(
            'down' => array(
                'name' => '饮马峪',
                'dty' => 111,
            ),
        ),
    ),
    array(
        'name' => '隐蔽的山谷',
        'exits' => array(
            'up' => array(
                'name' => '饮马峪',
                'dty' => 111,
            ),
        ),
    ),
);

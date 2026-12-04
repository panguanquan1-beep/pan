<?php
/**
 * 官方通天塔内场数据（2026-11-24 实测，记录到葫芦洞为止）。PHP 5.6
 * 没看到的不编。官方错字按原文照抄。未使用通天驱魔香。
 */
class TttOfficialData
{
    public static function floors()
    {
        static $rows = null;
        if ($rows !== null) return $rows;
        $rows = array(
            1 => array(
                'n' => 1,
                'name' => '洞穴深处',
                'scene' => '洞穴深处(危)',
                'map' => 's1921',
                'desc' => '洞穴内水很浅，很多小龟爬出水面，一排石阶蜿蜒而下，消失在浓浓的黑暗中。',
                'exits_seen' => array(),
                'deaths' => array('龟二蛋一声惨叫,倒在地上，翻了个跟头就不动弹了。'),
                'mobs' => array(
                    array(
                        'mid' => 93001,
                        'open_name' => '【龟二蛋】[金刚]',
                        'view_name' => '【龟二蛋】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 1560223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(1560223000, 1560223000),
                            'atk' => array(90007600, 90028800),
                            'def' => array(15006800, 15007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 2041203,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            2 => array(
                'n' => 2,
                'name' => '花果山',
                'scene' => '花果山(危)',
                'map' => 's1922',
                'desc' => '花果山你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('通背老猿一声悲鸣,躺倒在地。一些胆大的猴子探出半个脑袋，惊恐的望着你。'),
                'mobs' => array(
                    array(
                        'mid' => 93002,
                        'open_name' => '长毛候[金刚]',
                        'view_name' => '长毛候',
                        'count' => 2,
                        'quotes' => array(),
                        'open_hp' => 1560223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(1560223000, 1560223000),
                            'atk' => array(90007600, 90028800),
                            'def' => array(15006800, 15007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 2041203,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93003,
                        'open_name' => '【通背老猿】[金刚]',
                        'view_name' => '【通背老猿】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 2184223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(2184223000, 2184223000),
                            'atk' => array(108007600, 108028800),
                            'def' => array(18006800, 18007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 3936603,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            3 => array(
                'n' => 3,
                'name' => '水帘洞天',
                'scene' => '水帘洞天(危)',
                'map' => 's1923',
                'desc' => '水帘洞天你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('混世魔王轰然倒在了你的面前，紫黑的盔甲上染满了鲜血。'),
                'mobs' => array(
                    array(
                        'mid' => 93004,
                        'open_name' => '*牛头怪[金刚]',
                        'view_name' => '*牛头怪',
                        'count' => 2,
                        'quotes' => array(),
                        'open_hp' => 2184223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(2184223000, 2184223000),
                            'atk' => array(108007600, 108028800),
                            'def' => array(18006800, 18007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 9039603,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93005,
                        'open_name' => '*【混世魔王】[金刚]',
                        'view_name' => '*【混世魔王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 3224223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(3224223000, 3224223000),
                            'atk' => array(138007600, 138028800),
                            'def' => array(23006800, 23007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 9768603,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            4 => array(
                'n' => 4,
                'name' => '冰晶塔',
                'scene' => '冰晶塔(危)',
                'map' => 's1924',
                'desc' => '冰晶塔你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('堕落神将凄惨的嚎了几声，肉身倒在地上，灵识已经被打得消散了。'),
                'mobs' => array(
                    array(
                        'mid' => 93006,
                        'open_name' => '*堕落武士[金刚]',
                        'view_name' => '*堕落武士',
                        'count' => 3,
                        'quotes' => array(),
                        'open_hp' => 3224223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(3224223000, 3224223000),
                            'atk' => array(138007600, 138028800),
                            'def' => array(23006800, 23007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 9768603,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93007,
                        'open_name' => '*黑暗守护者[金刚]',
                        'view_name' => '*黑暗守护者',
                        'count' => 2,
                        'quotes' => array(),
                        'open_hp' => 3224223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(3224223000, 3224223000),
                            'atk' => array(138007600, 138028800),
                            'def' => array(23006800, 23007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 24348603,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93008,
                        'open_name' => '*【堕落神将】[金刚]',
                        'view_name' => '*【堕落神将】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 4264223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(4264223000, 4264223000),
                            'atk' => array(180007600, 180028800),
                            'def' => array(30006800, 30007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 25150503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            5 => array(
                'n' => 5,
                'name' => '变异竹林',
                'scene' => '变异竹林(危)',
                'map' => 's1925',
                'desc' => '一条弯弯的石阶路通往高处，路旁紫竹掩映，空气十分清新。',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('你战胜了妖蛇王，微风拂过竹林，发出沙沙之声，你顿觉绿荫森森，幽静无比，令人烦俗尽消。'),
                'mobs' => array(
                    array(
                        'mid' => 93009,
                        'open_name' => '*闪电貂[金刚]',
                        'view_name' => '*闪电貂',
                        'count' => 3,
                        'quotes' => array(),
                        'open_hp' => 4264223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(4264223000, 4264223000),
                            'atk' => array(180007600, 180028800),
                            'def' => array(30006800, 30007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 25150503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93010,
                        'open_name' => '*妖蛇战士[金刚]',
                        'view_name' => '*妖蛇战士',
                        'count' => 3,
                        'quotes' => array(),
                        'open_hp' => 4264223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(4264223000, 4264223000),
                            'atk' => array(180007600, 180028800),
                            'def' => array(30006800, 30007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 76180503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93011,
                        'open_name' => '*【妖蛇王】[金刚]',
                        'view_name' => '*【妖蛇王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 5304223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(5304223000, 5304223000),
                            'atk' => array(210007600, 210028800),
                            'def' => array(35006800, 35007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 76909503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            6 => array(
                'n' => 6,
                'name' => '波月洞',
                'scene' => '波月洞(危)',
                'map' => 's1926',
                'desc' => '这是一条长长的甬道，两边点着油灯，光线虽暗，却也可辨道路。',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('满脸凶相的黄袍老妖惨嚎一声，倒在地上不动了。'),
                'mobs' => array(
                    array(
                        'mid' => 93012,
                        'open_name' => '*野鹿首领[金刚]',
                        'view_name' => '*野鹿首领',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 5304223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(5304223000, 5304223000),
                            'atk' => array(210007600, 210028800),
                            'def' => array(35006800, 35007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 76909503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93013,
                        'open_name' => '*山妖将军[金刚]',
                        'view_name' => '*山妖将军',
                        'count' => 3,
                        'quotes' => array(),
                        'open_hp' => 5304223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(5304223000, 5304223000),
                            'atk' => array(210007600, 210028800),
                            'def' => array(35006800, 35007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 368509503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93014,
                        'open_name' => '*【黄袍老妖】[金刚]',
                        'view_name' => '*【黄袍老妖】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 6344223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(6344223000, 6344223000),
                            'atk' => array(240007600, 240028800),
                            'def' => array(40006800, 40007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 150538503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            7 => array(
                'n' => 7,
                'name' => '压龙洞',
                'scene' => '压龙洞(危)',
                'map' => 's1927',
                'desc' => '压龙洞你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('那条巨型的黑龙就像一道黑色的旋风席卷而来！你心底暗呼好险，差点就送了小命在这。'),
                'mobs' => array(
                    array(
                        'mid' => 93015,
                        'open_name' => '*狐妖[金刚]',
                        'view_name' => '*狐妖',
                        'count' => 4,
                        'quotes' => array('狐妖：别打了'),
                        'open_hp' => 6344223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(6344223000, 6344223000),
                            'atk' => array(240007600, 240028800),
                            'def' => array(40006800, 40007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 150538503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93016,
                        'open_name' => '*狐长老[金刚]',
                        'view_name' => '*狐长老',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 6760223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(6760223000, 6760223000),
                            'atk' => array(240007600, 240028800),
                            'def' => array(40006800, 40007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 150757203,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93017,
                        'open_name' => '*狐将军[金刚]',
                        'view_name' => '*狐将军',
                        'count' => 3,
                        'quotes' => array('狐将军：你得过得了我这关才能继续前进！'),
                        'open_hp' => 7384223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(7384223000, 7384223000),
                            'atk' => array(240007600, 240028800),
                            'def' => array(40006800, 40007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 187535253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93018,
                        'open_name' => '*【黑龙敖厉】[金刚]',
                        'view_name' => '*【黑龙敖厉】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 7384223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(7384223000, 7384223000),
                            'atk' => array(270007600, 270028800),
                            'def' => array(45006800, 45007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 224167503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            8 => array(
                'n' => 8,
                'name' => '白骨陵墓',
                'scene' => '白骨陵墓(危)',
                'map' => 's1928',
                'desc' => '白骨陵墓你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('白骨夫人一声凄厉的尖叫，带着无穷的愤怒和哀怨，消失在时空之中！'),
                'mobs' => array(
                    array(
                        'mid' => 93019,
                        'open_name' => '*剥皮鬼[金刚]',
                        'view_name' => '*剥皮鬼',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 7384223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(7384223000, 7384223000),
                            'atk' => array(270007600, 270028800),
                            'def' => array(45006800, 45007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 224167503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93020,
                        'open_name' => '*白骨将[金刚]',
                        'view_name' => '*白骨将',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 8008223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(8008223000, 8008223000),
                            'atk' => array(270007600, 270028800),
                            'def' => array(45006800, 45007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 239075553,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93021,
                        'open_name' => '*大祭司[金刚]',
                        'view_name' => '*大祭司',
                        'count' => 4,
                        'quotes' => array('大祭司：你能走到这儿，确实很强'),
                        'open_hp' => 8008223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(8008223000, 8008223000),
                            'atk' => array(282007600, 282028800),
                            'def' => array(47006800, 47007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 268308453,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93022,
                        'open_name' => '**【白骨夫人】[金刚]',
                        'view_name' => '**【白骨夫人】',
                        'count' => 1,
                        'quotes' => array('【白骨夫人】：就留在这里，陪我做鬼夫妻吧~'),
                        'open_hp' => 8424223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(8424223000, 8424223000),
                            'atk' => array(300007600, 300028800),
                            'def' => array(50006800, 50007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 297796503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            9 => array(
                'n' => 9,
                'name' => '莲花洞',
                'scene' => '莲花洞(危)',
                'map' => 's1929',
                'desc' => '这金角大王和银角大王住在同一间花花绿绿的房间里，还真是基情四射啊！',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('金角大王被你打到在地一动不动了'),
                'mobs' => array(
                    array(
                        'mid' => 93023,
                        'open_name' => '*传令小妖[金刚]',
                        'view_name' => '*传令小妖',
                        'count' => 4,
                        'quotes' => array('传令小妖：别打我，等我叫人'),
                        'open_hp' => 8424223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(8424223000, 8424223000),
                            'atk' => array(300007600, 300028800),
                            'def' => array(50006800, 50007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 297796503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93024,
                        'open_name' => '*守备小妖[金刚]',
                        'view_name' => '*守备小妖',
                        'count' => 4,
                        'quotes' => array('守备小妖：打得过我才能见我们将军'),
                        'open_hp' => 8840223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(8840223000, 8840223000),
                            'atk' => array(300007600, 300028800),
                            'def' => array(52006800, 52007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 312668103,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93025,
                        'open_name' => '*守备妖将[金刚]',
                        'view_name' => '*守备妖将',
                        'count' => 4,
                        'quotes' => array('守备妖将：打得过我再说'),
                        'open_hp' => 9464223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(9464223000, 9464223000),
                            'atk' => array(312007600, 312028800),
                            'def' => array(53006800, 53007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 334902603,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93026,
                        'open_name' => '*【金角大王】[金刚]',
                        'view_name' => '*【金角大王】',
                        'count' => 1,
                        'quotes' => array('【金角大王】：今天我二弟不在，就由我来对付你！'),
                        'open_hp' => 9464223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(9464223000, 9464223000),
                            'atk' => array(330007600, 330028800),
                            'def' => array(55006800, 55007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 371425503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            10 => array(
                'n' => 10,
                'name' => '老君炉',
                'scene' => '老君炉(危)',
                'map' => 's1930',
                'desc' => '老君炉你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('金眼狻猊倒在地上一动不动，只有熊熊燃烧的烈火一如既往的发出响声。'),
                'mobs' => array(
                    array(
                        'mid' => 93027,
                        'open_name' => '*守炉童子[金刚]',
                        'view_name' => '*守炉童子',
                        'count' => 4,
                        'quotes' => array('守炉童子：别靠近炉子行不行'),
                        'open_hp' => 9464223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(9464223000, 9464223000),
                            'atk' => array(330007600, 330028800),
                            'def' => array(55006800, 55007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 371425503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93028,
                        'open_name' => '*九天应龙[金刚]',
                        'view_name' => '*九天应龙',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 10296223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(10296223000, 10296223000),
                            'atk' => array(354007600, 354028800),
                            'def' => array(55006800, 55007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 386442903,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93029,
                        'open_name' => '*赤足青鸟[金刚]',
                        'view_name' => '*赤足青鸟',
                        'count' => 4,
                        'quotes' => array('赤足青鸟：干啥的'),
                        'open_hp' => 10712223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(10712223000, 10712223000),
                            'atk' => array(354007600, 354028800),
                            'def' => array(57006800, 57007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 401314503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93030,
                        'open_name' => '*【金眼狻猊】[金刚]',
                        'view_name' => '*【金眼狻猊】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 10504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(10504223000, 10504223000),
                            'atk' => array(360007600, 360028800),
                            'def' => array(60006800, 60007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 445054503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            11 => array(
                'n' => 11,
                'name' => '斩妖台',
                'scene' => '斩妖台(危)',
                'map' => 's1931',
                'desc' => '斩妖台你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('九尾天狐的八条尾巴都给你斩断了，它灰溜溜的夹起最后一条尾巴逃跑了。', '(img:感叹号)九尾天狐的八条尾巴都给你斩断了，它灰溜溜的夹起最后一条尾巴逃跑了。'),
                'mobs' => array(
                    array(
                        'mid' => 93031,
                        'open_name' => '*素衣雪女[金刚]',
                        'view_name' => '*素衣雪女',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 10504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(10504223000, 10504223000),
                            'atk' => array(360007600, 360028800),
                            'def' => array(60006800, 60007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 445054503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93032,
                        'open_name' => '*冰晶雪后[金刚]',
                        'view_name' => '*冰晶雪后',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 10504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(10504223000, 10504223000),
                            'atk' => array(360007600, 360028800),
                            'def' => array(60006800, 60007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 466924503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93033,
                        'open_name' => '*双头雪妖[金刚]',
                        'view_name' => '*双头雪妖',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 10504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(10504223000, 10504223000),
                            'atk' => array(360007600, 360028800),
                            'def' => array(60006800, 60007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 496084503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93034,
                        'open_name' => '*【九尾天狐】[金刚]',
                        'view_name' => '*【九尾天狐】',
                        'count' => 1,
                        'quotes' => array('九尾天狐：我有九条尾巴，你能打得过我？'),
                        'open_hp' => 13064223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(13064223000, 13064223000),
                            'atk' => array(390007600, 390028800),
                            'def' => array(65006800, 65007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 519230253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            12 => array(
                'n' => 12,
                'name' => '枉死城',
                'scene' => '枉死城(危)',
                'map' => 's1945',
                'desc' => '枉死城你要往哪儿走？',
                'exits_seen' => array(),
                'deaths' => array('鬼面判官轰然倒在地上，鬼哭神嚎竟然在这时停止了，莫非是被你逆天的能力所震慑了？'),
                'mobs' => array(
                    array(
                        'mid' => 93035,
                        'open_name' => '*冤魂[金刚]',
                        'view_name' => '*冤魂',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 12584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(12584223000, 12584223000),
                            'atk' => array(390007600, 390028800),
                            'def' => array(65006800, 65007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 533810253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93036,
                        'open_name' => '*厉鬼[金刚]',
                        'view_name' => '*厉鬼',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 12584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(12584223000, 12584223000),
                            'atk' => array(390007600, 390028800),
                            'def' => array(65006800, 65007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 548390253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93037,
                        'open_name' => '*夜叉王[金刚]',
                        'view_name' => '*夜叉王',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 12584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(12584223000, 12584223000),
                            'atk' => array(390007600, 390028800),
                            'def' => array(65006800, 65007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 562970253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93038,
                        'open_name' => '*【鬼面判官】[金刚]',
                        'view_name' => '*【鬼面判官】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 15784223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(15784223000, 15784223000),
                            'atk' => array(420007600, 420028800),
                            'def' => array(70006800, 70007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 593406003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            13 => array(
                'n' => 13,
                'name' => '通天水府',
                'scene' => '通天水府(危)',
                'map' => 's1946',
                'desc' => '通天水府你要往哪儿走？',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('倚海龙王临死前也要抱紧他的姬妾，可见他们的一往情深。可是你仙命在身，实在不得已而为之啊！'),
                'mobs' => array(
                    array(
                        'mid' => 93039,
                        'open_name' => '*冰鳞巡守[金刚]',
                        'view_name' => '*冰鳞巡守',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 14664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(14664223000, 14664223000),
                            'atk' => array(420007600, 420028800),
                            'def' => array(70006800, 70007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 607986003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93040,
                        'open_name' => '*黑鳞鲛人[金刚]',
                        'view_name' => '*黑鳞鲛人',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 14664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(14664223000, 14664223000),
                            'atk' => array(420007600, 420028800),
                            'def' => array(70006800, 70007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 622566003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93041,
                        'open_name' => '*金鳞大王[金刚]',
                        'view_name' => '*金鳞大王',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 14664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(14664223000, 14664223000),
                            'atk' => array(420007600, 420028800),
                            'def' => array(70006800, 70007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 644436003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93042,
                        'open_name' => '*【倚海龙王】[金刚]',
                        'view_name' => '*【倚海龙王】',
                        'count' => 1,
                        'quotes' => array('【倚海龙王】：你看我的姬妾这么多，没空跟你打架~'),
                        'open_hp' => 18664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(18664223000, 18664223000),
                            'atk' => array(450007600, 450028800),
                            'def' => array(75006800, 75007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 667581753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            14 => array(
                'n' => 14,
                'name' => '金兜洞',
                'scene' => '金兜洞(危)',
                'map' => 's1947',
                'desc' => '遍地都是财宝，金光闪闪~',
                'exits_seen' => array('下:十字街头'),
                'deaths' => array('金兜大王被你消灭了，一想到所有的财宝都归你所有，你心里就暗爽不已'),
                'mobs' => array(
                    array(
                        'mid' => 93043,
                        'open_name' => '*山妖头目[金刚]',
                        'view_name' => '*山妖头目',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 18664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(18664223000, 18664223000),
                            'atk' => array(450007600, 450028800),
                            'def' => array(75006800, 75007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 667581753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93044,
                        'open_name' => '*花豹将军[金刚]',
                        'view_name' => '*花豹将军',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 18664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(18664223000, 18664223000),
                            'atk' => array(450007600, 450028800),
                            'def' => array(75006800, 75007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 667581753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93045,
                        'open_name' => '*鹿头军师[金刚]',
                        'view_name' => '*鹿头军师',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 18664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(18664223000, 18664223000),
                            'atk' => array(450007600, 450028800),
                            'def' => array(75006800, 75007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 667581753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93046,
                        'open_name' => '*【金兜大王】[金刚]',
                        'view_name' => '*【金兜大王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 22424223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(22424223000, 22424223000),
                            'atk' => array(480007600, 480028800),
                            'def' => array(80006800, 80007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 741757503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            15 => array(
                'n' => 15,
                'name' => '芭蕉洞',
                'scene' => '芭蕉洞(危)',
                'map' => 's1948',
                'desc' => '房间里到处都是云雾~',
                'exits_seen' => array(),
                'deaths' => array('牛魔王虽然名震西游，却也没能抗住你的几下打，看来你的实力增长得十分迅速'),
                'mobs' => array(
                    array(
                        'mid' => 93047,
                        'open_name' => '*芭蕉怪[金刚]',
                        'view_name' => '*芭蕉怪',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 22424223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(22424223000, 22424223000),
                            'atk' => array(480007600, 480028800),
                            'def' => array(80006800, 80007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 741757503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93048,
                        'open_name' => '*云里雾[金刚]',
                        'view_name' => '*云里雾',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 22424223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(22424223000, 22424223000),
                            'atk' => array(480007600, 480028800),
                            'def' => array(80006800, 80007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 741757503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93049,
                        'open_name' => '*雾里云[金刚]',
                        'view_name' => '*雾里云',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 22424223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(22424223000, 22424223000),
                            'atk' => array(480007600, 480028800),
                            'def' => array(80006800, 80007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 741757503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93050,
                        'open_name' => '*【牛魔王】[金刚]',
                        'view_name' => '*【牛魔王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 26504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(26504223000, 26504223000),
                            'atk' => array(510007600, 510028800),
                            'def' => array(85006800, 85007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 815933253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            16 => array(
                'n' => 16,
                'name' => '盘丝洞',
                'scene' => '盘丝洞(危)',
                'map' => 's1949',
                'desc' => '花花绿绿的洞府~',
                'exits_seen' => array(),
                'deaths' => array('黑寡妇蛛妖一声凄凉的哀嚎,躺倒在地。你走进那石盒一看，上面赫然写着四个字“月光宝盒”……'),
                'mobs' => array(
                    array(
                        'mid' => 93051,
                        'open_name' => '*洞妖小将[金刚]',
                        'view_name' => '*洞妖小将',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 26504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(26504223000, 26504223000),
                            'atk' => array(510007600, 510028800),
                            'def' => array(85006800, 85007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 815933253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93052,
                        'open_name' => '*寒雪蛛妖[金刚]',
                        'view_name' => '*寒雪蛛妖',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 26504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(26504223000, 26504223000),
                            'atk' => array(510007600, 510028800),
                            'def' => array(85006800, 85007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 815933253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93053,
                        'open_name' => '*虎纹蛛妖[金刚]',
                        'view_name' => '*虎纹蛛妖',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 26504223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(26504223000, 26504223000),
                            'atk' => array(510007600, 510028800),
                            'def' => array(85006800, 85007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 815933253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93054,
                        'open_name' => '*【黑寡妇蛛妖】[金刚]',
                        'view_name' => '*【黑寡妇蛛妖】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 30904223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(30904223000, 30904223000),
                            'atk' => array(540007600, 540028800),
                            'def' => array(90006800, 90007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 890109003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            17 => array(
                'n' => 17,
                'name' => '小雷音寺',
                'scene' => '小雷音寺(危)',
                'map' => 's1956',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('黄眉老佛痛苦的捂着胸口，绝望的望着天花板，苦叫苍天大地，终于长眠不起了。'),
                'mobs' => array(
                    array(
                        'mid' => 93055,
                        'open_name' => '*狮怪守卫[金刚]',
                        'view_name' => '*狮怪守卫',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 30904223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(30904223000, 30904223000),
                            'atk' => array(540007600, 540028800),
                            'def' => array(90006800, 90007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 890109003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93056,
                        'open_name' => '*黄眉妖卫[金刚]',
                        'view_name' => '*黄眉妖卫',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 30904223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(30904223000, 30904223000),
                            'atk' => array(540007600, 540028800),
                            'def' => array(90006800, 90007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 890109003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93057,
                        'open_name' => '*金铙[金刚]',
                        'view_name' => '*金铙',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 30904223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(30904223000, 30904223000),
                            'atk' => array(540007600, 540028800),
                            'def' => array(90006800, 90007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 890109003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93058,
                        'open_name' => '*【黄眉老佛】[金刚]',
                        'view_name' => '*【黄眉老佛】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 35624223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(35624223000, 35624223000),
                            'atk' => array(570007600, 570028800),
                            'def' => array(95006800, 95007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 964284753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            18 => array(
                'n' => 18,
                'name' => '狮驼洞',
                'scene' => '狮驼洞(危)',
                'map' => 's1957',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('狮驼王一声惨叫,倒在地上，抽搐了两下就不动弹了。'),
                'mobs' => array(
                    array(
                        'mid' => 93059,
                        'open_name' => '*大鹏明王[金刚]',
                        'view_name' => '*大鹏明王',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 35624223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(35624223000, 35624223000),
                            'atk' => array(570007600, 570028800),
                            'def' => array(95006800, 95007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 964284753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93060,
                        'open_name' => '*白象尊者[金刚]',
                        'view_name' => '*白象尊者',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 35624223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(35624223000, 35624223000),
                            'atk' => array(570007600, 570028800),
                            'def' => array(95006800, 95007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 964284753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93061,
                        'open_name' => '*孔雀公主[金刚]',
                        'view_name' => '*孔雀公主',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 35624223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(35624223000, 35624223000),
                            'atk' => array(570007600, 570028800),
                            'def' => array(95006800, 95007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 964284753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93062,
                        'open_name' => '*【狮驼王】[金刚]',
                        'view_name' => '*【狮驼王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 40664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(40664223000, 40664223000),
                            'atk' => array(600007600, 600028800),
                            'def' => array(100006800, 100007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1038460503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            19 => array(
                'n' => 19,
                'name' => '连环洞',
                'scene' => '连环洞(危)',
                'map' => 's1958',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('鬼纹豹王大喊三声“天亡我也”后，口里呕出几口鲜血，随即一命呜呼了'),
                'mobs' => array(
                    array(
                        'mid' => 93063,
                        'open_name' => '*拦路小妖[金刚]',
                        'view_name' => '*拦路小妖',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 40664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(40664223000, 40664223000),
                            'atk' => array(600007600, 600028800),
                            'def' => array(100006800, 100007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1038460503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93064,
                        'open_name' => '*三尾狐妖[金刚]',
                        'view_name' => '*三尾狐妖',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 40664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(40664223000, 40664223000),
                            'atk' => array(600007600, 600028800),
                            'def' => array(100006800, 100007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1038460503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93065,
                        'open_name' => '*炽焰凶狼[金刚]',
                        'view_name' => '*炽焰凶狼',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 40664223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(40664223000, 40664223000),
                            'atk' => array(600007600, 600028800),
                            'def' => array(100006800, 100007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1038460503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93066,
                        'open_name' => '*【鬼纹豹王】[金刚]',
                        'view_name' => '*【鬼纹豹王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 46024223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(46024223000, 46024223000),
                            'atk' => array(630007600, 630028800),
                            'def' => array(105006800, 105007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1112636253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            20 => array(
                'n' => 20,
                'name' => '面山米山',
                'scene' => '面山米山(危)',
                'map' => 's1959',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('天庭刑官轰然倒地，此时天空一道光芒射下，天庭刑官被这道光芒收了回去，莫非是传说中的上面有人', '天庭刑官轰然倒地，此时天空一道光芒射下，天庭刑官被这道光芒收了回去，莫非是传说中的上面有人？'),
                'mobs' => array(
                    array(
                        'mid' => 93067,
                        'open_name' => '*饥民[金刚]',
                        'view_name' => '*饥民',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 46024223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(46024223000, 46024223000),
                            'atk' => array(630007600, 630028800),
                            'def' => array(105006800, 105007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1112636253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93068,
                        'open_name' => '*羽鸡仙[金刚]',
                        'view_name' => '*羽鸡仙',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 46024223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(46024223000, 46024223000),
                            'atk' => array(630007600, 630028800),
                            'def' => array(105006800, 105007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1112636253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93069,
                        'open_name' => '*血犬仙[金刚]',
                        'view_name' => '*血犬仙',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 46024223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(46024223000, 46024223000),
                            'atk' => array(630007600, 630028800),
                            'def' => array(105006800, 105007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1112636253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93070,
                        'open_name' => '*【天庭刑官】[金刚]',
                        'view_name' => '*【天庭刑官】',
                        'count' => 1,
                        'quotes' => array('天庭刑官：我上面有人！'),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(690007600, 690028800),
                            'def' => array(110006800, 110007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478412003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            21 => array(
                'n' => 21,
                'name' => '虎口洞',
                'scene' => '虎口洞(危)',
                'map' => 's1972',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('黄狮大王悲怆的怒吼了一声，倒在地上便动也不动了。'),
                'mobs' => array(
                    array(
                        'mid' => 93071,
                        'open_name' => '*白泽狮卫[金刚]',
                        'view_name' => '*白泽狮卫',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(690007600, 690028800),
                            'def' => array(110006800, 110007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478412003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93072,
                        'open_name' => '*伏狸狮将[金刚]',
                        'view_name' => '*伏狸狮将',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(690007600, 690028800),
                            'def' => array(110006800, 110007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478412003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93073,
                        'open_name' => '*白泽狮王[金刚]',
                        'view_name' => '*白泽狮王',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(690007600, 690028800),
                            'def' => array(110006800, 110007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478412003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93074,
                        'open_name' => '*【黄狮大王】[金刚]',
                        'view_name' => '*【黄狮大王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(720007600, 720028800),
                            'def' => array(115006800, 115007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478594253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            22 => array(
                'n' => 22,
                'name' => '玄阴洞',
                'scene' => '玄阴洞(危)',
                'map' => 's1979',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('上古犀兽庞大的身躯轰然倒在地上，抽搐几下便引起了地动山摇，旋即四周平静了下来。'),
                'mobs' => array(
                    array(
                        'mid' => 93075,
                        'open_name' => '*花斑犀精[金刚]',
                        'view_name' => '*花斑犀精',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(720007600, 720028800),
                            'def' => array(115006800, 115007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478594253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93076,
                        'open_name' => '*辟暑卫士[金刚]',
                        'view_name' => '*辟暑卫士',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(720007600, 720028800),
                            'def' => array(115006800, 115007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478594253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93077,
                        'open_name' => '*辟暑大王[金刚]',
                        'view_name' => '*辟暑大王',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(720007600, 720028800),
                            'def' => array(115006800, 115007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478594253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93078,
                        'open_name' => '*【上古犀兽】[金刚]',
                        'view_name' => '*【上古犀兽】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(750007600, 750028800),
                            'def' => array(120006800, 120007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478776503,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            23 => array(
                'n' => 23,
                'name' => '鸡鸣关',
                'scene' => '鸡鸣关(危)',
                'map' => 's1980',
                'desc' => '云烟缭绕~中间有一口大炉~',
                'exits_seen' => array(),
                'deaths' => array('金冠大王本想用那个大炉来煮了你，不料现在却成了你用来烹煮它的工具'),
                'mobs' => array(
                    array(
                        'mid' => 93079,
                        'open_name' => '*铜冠大王[金刚]',
                        'view_name' => '*铜冠大王',
                        'count' => 4,
                        'quotes' => array('铜冠大王：疙瘩疙瘩~'),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(720007600, 720028800),
                            'def' => array(115006800, 115007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478594253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93080,
                        'open_name' => '*银冠鸡精[金刚]',
                        'view_name' => '*银冠鸡精',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(720007600, 720028800),
                            'def' => array(115006800, 115007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478594253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93081,
                        'open_name' => '*金冠鸡精[金刚]',
                        'view_name' => '*金冠鸡精',
                        'count' => 4,
                        'quotes' => array('金冠鸡精：看打'),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(720007600, 720028800),
                            'def' => array(115006800, 115007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478594253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93082,
                        'open_name' => '*【双冠大王】[金刚]',
                        'view_name' => '*【双冠大王】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 55144223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(55144223000, 55144223000),
                            'atk' => array(780007600, 780028800),
                            'def' => array(125006800, 125007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1480052253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            24 => array(
                'n' => 24,
                'name' => '三连穴',
                'scene' => '三连穴(危)',
                'map' => 's1981',
                'desc' => '空洞洞的洞穴~云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('血煞兔精还在困兽犹斗，你选择了给它致命一击，它终于扛不住，砰的一声倒在了地上', '血煞兔精还在困兽犹斗，你选择了给它致命一击，它终于扛不住，砰的一声倒在了地上，空洞洞的洞穴里不知从哪吹进来一股阴风，令你不寒而栗。'),
                'mobs' => array(
                    array(
                        'mid' => 93083,
                        'open_name' => '*蓝眼兔[金刚]',
                        'view_name' => '*蓝眼兔',
                        'count' => 4,
                        'quotes' => array('蓝眼兔：看着我的眼睛，你忍心打我吗？'),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(780007600, 780028800),
                            'def' => array(125006800, 125007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478958753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93084,
                        'open_name' => '*白兔精[金刚]',
                        'view_name' => '*白兔精',
                        'count' => 4,
                        'quotes' => array('白兔精：小白兔~白又白~'),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(780007600, 780028800),
                            'def' => array(125006800, 125007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478958753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93085,
                        'open_name' => '*黑兔小妖[金刚]',
                        'view_name' => '*黑兔小妖',
                        'count' => 4,
                        'quotes' => array('黑兔小妖：去死吧！'),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(780007600, 780028800),
                            'def' => array(125006800, 125007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1478958753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93086,
                        'open_name' => '*【血煞兔精】[金刚]',
                        'view_name' => '*【血煞兔精】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 58584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(58584223000, 58584223000),
                            'atk' => array(810007600, 810028800),
                            'def' => array(130006800, 130007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1481328003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            25 => array(
                'n' => 25,
                'name' => '灵山',
                'scene' => '灵山(危)',
                'map' => 's1982',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('会当凌绝顶，一览众山小，此言固然不虚！站在最高处，似乎尘世间一切的烦恼事，都烟消云散了。'),
                'mobs' => array(
                    array(
                        'mid' => 93087,
                        'open_name' => '*冰晶邪佛[金刚]',
                        'view_name' => '*冰晶邪佛',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(810007600, 810028800),
                            'def' => array(130006800, 130007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1479141003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93088,
                        'open_name' => '*烈焰邪佛[金刚]',
                        'view_name' => '*烈焰邪佛',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(810007600, 810028800),
                            'def' => array(130006800, 130007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1479141003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93089,
                        'open_name' => '*雷霆邪佛[金刚]',
                        'view_name' => '*雷霆邪佛',
                        'count' => 4,
                        'quotes' => array('雷霆邪佛：感受雷霆之力！'),
                        'open_hp' => 51704223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(51704223000, 51704223000),
                            'atk' => array(810007600, 810028800),
                            'def' => array(130006800, 130007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1479141003,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93090,
                        'open_name' => '*【不败邪佛】[金刚]',
                        'view_name' => '*【不败邪佛】',
                        'count' => 1,
                        'quotes' => array(),
                        'open_hp' => 62024223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(62024223000, 62024223000),
                            'atk' => array(840007600, 840028800),
                            'def' => array(135006800, 135007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1482603753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            26 => array(
                'n' => 26,
                'name' => '龙渊',
                'scene' => '龙渊(危)',
                'map' => 's2000',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('八部天龙被你打得口吐鲜血，一溜烟不知道跑哪儿去了'),
                'mobs' => array(
                    array(
                        'mid' => 93091,
                        'open_name' => '*冰龙神[金刚]',
                        'view_name' => '*冰龙神',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93092,
                        'open_name' => '*火龙神[金刚]',
                        'view_name' => '*火龙神',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93093,
                        'open_name' => '*雷龙神[金刚]',
                        'view_name' => '*雷龙神',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93094,
                        'open_name' => '*【八部天龙】[金刚]',
                        'view_name' => '*【八部天龙】',
                        'count' => 1,
                        'quotes' => array('【八部天龙】：你回去吧。'),
                        'open_hp' => 66984223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(66984223000, 66984223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            27 => array(
                'n' => 27,
                'name' => '凌云渡',
                'scene' => '凌云渡(危)',
                'map' => 's2001',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('恶煞邪神一声惨烈的嘶吼，宣告了他自己末日的来临。只有江水依旧奔腾，一如既往。'),
                'mobs' => array(
                    array(
                        'mid' => 93095,
                        'open_name' => '*邪念[金刚]',
                        'view_name' => '*邪念',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93096,
                        'open_name' => '*心魔[金刚]',
                        'view_name' => '*心魔',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93097,
                        'open_name' => '*恶灵[金刚]',
                        'view_name' => '*恶灵',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93098,
                        'open_name' => '*【恶煞邪神】[金刚]',
                        'view_name' => '*【恶煞邪神】',
                        'count' => 1,
                        'quotes' => array('【恶煞邪神】：你的末日来了！'),
                        'open_hp' => 72104223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(72104223000, 72104223000),
                            'atk' => array(960007600, 960028800),
                            'def' => array(155006800, 155007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1558419753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            28 => array(
                'n' => 28,
                'name' => '千佛殿',
                'scene' => '千佛殿(危)',
                'map' => 's2002',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('释迦牟尼雕像慢慢解体，而后散落了一地。这时晨钟破空响起，带来了不胜悲凉的心境，久久的不散。'),
                'mobs' => array(
                    array(
                        'mid' => 93099,
                        'open_name' => '*护法金刚[金刚]',
                        'view_name' => '*护法金刚',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93100,
                        'open_name' => '*护法罗汉[金刚]',
                        'view_name' => '*护法罗汉',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93101,
                        'open_name' => '*大鹏护法[金刚]',
                        'view_name' => '*大鹏护法',
                        'count' => 4,
                        'quotes' => array(),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93102,
                        'open_name' => '*【释迦牟尼雕像】[金刚]',
                        'view_name' => '*【释迦牟尼雕像】',
                        'count' => 1,
                        'quotes' => array('释迦牟尼雕像：你的心境很乱！'),
                        'open_hp' => 102584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(102584223000, 102584223000),
                            'atk' => array(1080007600, 1080028800),
                            'def' => array(175006800, 175007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1560242253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            29 => array(
                'n' => 29,
                'name' => '慈悲渡',
                'scene' => '慈悲渡(危)',
                'map' => 's2003',
                'desc' => '云烟缭绕~',
                'exits_seen' => array(),
                'deaths' => array('慈悲罗汉顺着一道金光飞升而去~'),
                'mobs' => array(
                    array(
                        'mid' => 93103,
                        'open_name' => '*引渡童子[金刚]',
                        'view_name' => '*引渡童子',
                        'count' => 5,
                        'quotes' => array('引渡童子：你需要我引渡你吗？'),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93104,
                        'open_name' => '*渡灵[金刚]',
                        'view_name' => '*渡灵',
                        'count' => 5,
                        'quotes' => array('渡灵：看来还是得我才能渡你~'),
                        'open_hp' => 36584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(36584223000, 36584223000),
                            'atk' => array(900007600, 900028800),
                            'def' => array(145006800, 145007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1484061753,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        )
                    ),
                    array(
                        'mid' => 93105,
                        'open_name' => '*【慈悲罗汉】[金刚]',
                        'view_name' => '*【慈悲罗汉】',
                        'count' => 1,
                        'quotes' => array('【慈悲罗汉】：阿弥陀佛~'),
                        'open_hp' => 102584223000,
                        'inspect' => array(
                            'level' => 4000,
                            'hp' => array(102584223000, 102584223000),
                            'atk' => array(1080007600, 1080028800),
                            'def' => array(175006800, 175007600),
                            'matk' => array(3600, 6000),
                            'iatk' => 0,
                            'idef' => 0,
                            'regen' => 1560242253,
                            'atk_elem' => '冰+??? 火+??? 雷+???',
                            'def_elem' => '冰+??? 火+??? 雷+???'
                        ),
                        'is_boss' => true
                    )
                ),
                'is_last' => false
            ),
            30 => array(
                'n' => 30,
                'name' => '葫芦洞',
                'scene' => '葫芦洞(危)',
                'map' => 's2129',
                'desc' => '云烟缭绕~洞内爬满了藤蔓~',
                'exits_seen' => array(),
                'deaths' => array(),
                'mobs' => array(),
                'is_last' => true
            )
        );
        return $rows;
    }
}

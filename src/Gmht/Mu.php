<?php

declare(strict_types=1);

namespace Hxxy\Gmht;

/**
 * 页面名单和列的中文名。库里的列名保持原样，这里只负责显示。
 */
final class Mu
{
    /** @var list<string> */
    public const RW_LX = ['主线', '支线', '关键', '副本', '每日', '赏金', '阵营', '转职'];

    /** @var array<int, string> */
    public const MP = [0 => '无门派', 1 => '将军府', 2 => '龙宫', 3 => '月宫', 4 => '方寸山', 5 => '普陀山'];

    /**
     * @return array<string, string>
     */
    public static function dao(): array
    {
        return [
            'sy' => '首页',
            'wj' => '玩家',
            'rw' => '任务',
            'wp' => '物品',
            'dl' => '掉落',
            'gw' => '怪物',
            'npc' => 'NPC',
            'dt' => '地图',
            'jn' => '技能',
            'sd' => '商店',
            'tz' => '套装',
            'yj' => '邮件公告',
            'fw' => '房屋',
            'fb' => '副本',
            'gj' => '国家',
            'rz' => '日志',
            'sz' => '设置',
            'qt' => '其他配置',
        ];
    }

    /**
     * 配置页要打开的表。表不存在就跳过，不新建玩法表。
     *
     * @return array<string, array<string, string>>
     */
    public static function pei(): array
    {
        return [
            'rw' => ['quest_def' => '任务定义'],
            'wp' => [
                'item_def' => '物品定义',
                'item_category' => '物品分类',
                'item_attr' => '物品属性',
                'equip_slot' => '装备部位',
                'title_def' => '称号',
            ],
            'gw' => ['monster_def' => '怪物属性'],
            'npc' => [
                'npc_def' => 'NPC 名册',
                'npc_info' => '对白',
                'map_npc' => '所在位置',
                'npc_teleport' => '传送',
                'npc_func_shop' => '功能商店',
                'npc_shop' => '旧商店货架',
            ],
            'dt' => [
                'map_zone' => '地图区',
                'map_loc' => '场景',
                'map_exit' => '出口',
            ],
            'sd' => [
                'npc_func_shop' => 'NPC 功能商店',
                'npc_shop' => '旧编号商店',
            ],
            'tz' => [
                'set_def' => '套装',
                'set_bonus' => '套装加成',
            ],
            'fw' => [
                'xy_house_def' => '住宅定义',
                'xy_furniture_def' => '家具定义',
                'xy_furniture_attr' => '家具属性',
                'xy_furniture_cost' => '家具造价',
                'xy_furniture_house_type' => '家具适用户型',
                'xy_house_room_def' => '房间',
                'xy_house_type_room' => '户型房间',
                'xy_house_room_link' => '房间连通',
                'xy_house_slot_def' => '摆放位',
            ],
            'fb' => [
                'map_zone' => '副本地图区',
                'map_loc' => '副本场景',
                'map_exit' => '副本出口',
            ],
            'gj' => [
                'country_nation' => '国家',
                'country_war_city' => '城池',
                'country_buff' => '国家增益',
                'country_task' => '国家任务',
                'country_train' => '国家修炼',
            ],
        ];
    }

    public static function zi(string $lie): string
    {
        $biao = [
            'id' => '编号',
            'name' => '名称',
            'username' => '角色名',
            'wjid' => '角色号',
            'player_id' => '角色号',
            'uid' => '账号号',
            'dj' => '等级',
            'level' => '等级',
            'sex' => '性别',
            'exp' => '经验',
            'vip' => 'VIP',
            'bbrl' => '背包容量',
            'bbyl' => '背包银两',
            'ckyl' => '仓库银两',
            'silver_bag' => '背包银两',
            'silver_wh' => '仓库银两',
            'menpai' => '门派',
            'title' => '称号',
            'tx' => '称号',
            'peiou' => '配偶',
            'peiouid' => '配偶号',
            'spouse_name' => '配偶',
            'spouse_id' => '配偶号',
            'bpid' => '国家号',
            'bpmz' => '国家名',
            'kind' => '类型',
            'tag' => '标签',
            'area' => '地区',
            'descr' => '说明',
            'description' => '说明',
            'extra_desc' => '补充说明',
            'done_text' => '完成对白',
            'talk_text' => '对话',
            'talk' => '开战对白',
            'menu_loc' => '菜单地点',
            'next_id' => '下一步任务',
            'in_menu' => '进任务列表',
            'goal_type' => '目标类型',
            'goal_ref' => '目标编号',
            'goal_qty' => '需要数量',
            'min_level' => '等级要求',
            'level_req' => '等级要求',
            'giver_npc' => '接任务NPC',
            'turnin_npc' => '交任务NPC',
            'reward_exp' => '奖励经验',
            'reward_silver' => '奖励银两',
            'reward_items' => '奖励物品',
            'accept_exp' => '接取经验',
            'quick_dtx' => '快捷传送区',
            'quick_dty' => '快捷传送格',
            'quick_fee' => '快捷传送费',
            'npc_id' => '怪物或NPC编号',
            'item_id' => '物品编号',
            'qty' => '最少数量',
            'qty_max' => '最多数量',
            'chance_num' => '概率分子',
            'chance_den' => '概率分母',
            'lv' => '等级',
            'hp' => '生命',
            'maxhp' => '生命上限',
            'mp' => '法力',
            'maxmp' => '法力上限',
            'atk' => '攻击',
            'atk_min' => '攻击下限',
            'matk' => '魔攻',
            'matk_min' => '魔攻下限',
            'def' => '防御',
            'def_min' => '防御下限',
            'mdef' => '魔防',
            'ice_atk' => '冰攻',
            'fire_atk' => '火攻',
            'thunder_atk' => '雷攻',
            'ice_def' => '冰防',
            'fire_def' => '火防',
            'thunder_def' => '雷防',
            'atk_ice' => '冰攻',
            'atk_fire' => '火攻',
            'atk_thunder' => '雷攻',
            'def_ice' => '冰防',
            'def_fire' => '火防',
            'def_thunder' => '雷防',
            'self_heal' => '自愈',
            'ind_atk' => '独立攻击',
            'ind_def' => '独立防御',
            'legacy_id' => '旧编号',
            'page' => '打开页',
            'color' => '颜色',
            'promo_icon' => '图标',
            'can_attack' => '可攻击',
            'task_include' => '任务引用',
            'dtx' => '地图区',
            'dty' => '格子',
            'seq' => '顺序',
            'pos' => '位置',
            'dir' => '方向',
            'label' => '显示名',
            'to_dtx' => '去向区',
            'to_dty' => '去向格',
            'monster_inc' => '刷怪',
            'include_before' => '前置',
            'body' => '正文',
            'shop_id' => '商店号',
            'price' => '价格',
            'sort' => '排序',
            'sort_order' => '排序',
            'enabled' => '启用',
            'set_id' => '套装号',
            'need' => '件数',
            'stat' => '属性',
            'value' => '数值',
            'attr_key' => '属性',
            'attr_value' => '属性值',
            'min_val' => '最小',
            'max_val' => '最大',
            'category_id' => '分类',
            'slot_id' => '部位',
            'code' => '编号代码',
            'house_type' => '户型',
            'base_price' => '价格',
            'currency' => '货币',
            'max_level' => '最高等级',
            'max_rooms' => '房间数',
            'max_furniture' => '家具上限',
            'category' => '类别',
            'furniture_id' => '家具号',
            'cost_silver' => '银两花费',
            'min_lv' => '最低等级',
            'req_quest' => '需要任务',
            'req_camp' => '需要阵营',
            'gmzh' => 'GM账号',
            'czlx' => '操作',
            'mb' => '目标',
            'nr' => '内容',
            'ip' => '地址',
            'cjsj' => '时间',
            'created_at' => '时间',
            'delta' => '变动',
            'qty_after' => '变后数量',
            'reason' => '原因',
            'operator' => '操作者',
            'location' => '位置',
            'state' => '状态',
            'progress' => '进度',
            'jnid' => '技能号',
            'jndj' => '技能等级',
            'jnjy' => '技能经验',
            'cwmz' => '宠物名',
            'cwdj' => '宠物等级',
            'cwxj' => '宠物品质',
            'k' => '键',
            'v' => '值',
            'j' => '键',
            'z' => '值',
            'bz' => '备注',
            'fl' => '处罚类型',
            'yj' => '永久',
            'wjtime' => '开始时间',
            'utime' => '时长秒',
            'wjname' => '角色名',
            'usable' => '可使用',
            'stackable' => '可叠加',
            'max_stack' => '叠加上限',
            'bind_type' => '绑定',
            'can_sell' => '可卖',
            'can_drop' => '可丢',
            'can_refine' => '可精炼',
            'sell_price' => '卖店价',
            'weight' => '负重',
            'effect_type' => '效果类型',
            'use_effect' => '使用效果',
            'type_text' => '种类文字',
            'hp_max' => '生命上限',
            'mp_max' => '法力上限',
        ];

        return $biao[$lie] ?? $lie;
    }

    public static function shiWanJiaBiao(string $biao, array $lie): bool
    {
        if (str_starts_with($biao, 'xy_player_') || str_starts_with($biao, 'player_')) {
            return true;
        }
        if (in_array($biao, ['all_zt', 'all_yl', 'all_user', 'item_log', 'shop_buyback', 'o_user_list', 'gm_czrz', 'gm_desk_log', 'gmuser', 'gm_boot', 'gm_fwq'], true)) {
            return true;
        }
        if (str_starts_with($biao, 'game_state_') || str_starts_with($biao, 'country_member') || str_starts_with($biao, 'country_war_score') || str_starts_with($biao, 'country_war_apply')) {
            return true;
        }
        foreach ($lie as $ming) {
            if ($ming === 'wjid' || $ming === 'player_id') {
                return true;
            }
        }

        return false;
    }
}

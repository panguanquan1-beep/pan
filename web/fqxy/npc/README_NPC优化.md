# NPC 系统优化说明

## 已完成（战斗属性数据化）

原 `npcxx01.php`～`npcxx14.php` 共 **1216 个 NPC** 的战斗属性（等级/血蓝/攻防/元素/被攻击台词）已自动提取为数据文件。

### 新结构

```
fqxy/npc/
├── npcxx.php              # 入口（兼容旧调用，转发到加载器）
├── NpcCombatLoader.php    # 加载器：读数据并设置旧全局变量
├── data/
│   └── combat_stats.php   # 1216 条战斗属性数据
├── npcxx01.php ~ 14.php   # 保留作兜底（加载器找不到数据时回退）
├── npc.php                # 对话/功能页（暂未大改，见下文）
└── README_NPC优化.md
```

### 兼容性

- 战斗相关全局变量名与旧版完全一致：`$nname $ndj $nhp $nmaxhp $nmp $nmaxmp $ngj $nmg $nfy $nmf $nbg $nhg $nlg $nbf $nhf $nlf $ntake`
- 所有 `include("./npc/npcxx.php")` 的调用点无需修改
- 未收录的 ID 会自动回退到旧 `npcxx0x.php`

### 部署

```bash
# 备份
cp npc/npcxx.php npc/npcxx.php.bak
cp -a npc/npcxx*.php npc/backup_xx/   # 可选

# 覆盖
# 复制 NpcCombatLoader.php、npcxx.php、data/ 目录即可
# 旧 npcxx01~14 建议先保留
```

验证：打几个不同 ID 段的怪（如 1、150、500、1200），确认血量/攻击/对话正常。

## 对话页 npc.php（后续可选）

`npc.php` 约 37 万字符、420+ 个分支，包含：
- 纯展示（名字+描述+攻击）
- 任务 NPC（include rwpdd）
- 商店/功能 NPC（大量链接与逻辑）

建议下一阶段：
1. 把「纯展示型」抽成数据 + 统一渲染函数
2. 商店/任务型保留独立逻辑或按类型拆文件
3. 与地图 data 中的 NPC 列表打通

当前未强行改 `npc.php`，避免影响任务与商店。

## 收益

- 战斗属性查找：O(1) 数组，不再扫超长 if-elseif
- 新增/改数值：改 `data/combat_stats.php` 一行即可
- 代码体积：逻辑与数据分离，后续更好维护

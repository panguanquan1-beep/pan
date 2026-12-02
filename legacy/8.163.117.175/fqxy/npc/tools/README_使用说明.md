# 傻瓜式 NPC 编辑器

## 怎么打开

浏览器访问：

```
http://你的域名/fqxy/npc/tools/npc_editor.php
```

建议：
1. 仅限管理员使用
2. 打开 `npc_editor.php` 顶部，设置 `$EDITOR_PASS = '你的密码';`

## 能做什么

| 操作 | 说明 |
|------|------|
| 添加 NPC | 填编号、名字、描述、战斗属性 → 保存 |
| 修改 NPC | 列表里点「编辑」改数值 |
| 删除 NPC | 编辑页点删除 |
| 搜索 | 按编号或名字搜 |

## 保存后会发生什么

1. **战斗属性** → 立刻写入 `npc/data/combat_stats.php`  
   打怪时自动生效（需已部署 NpcCombatLoader）

2. **对话展示** → 写入 `npc/data/dialogue.php`  
   点开 NPC 时由 `npc_dispatch.php` 自动显示  
   **不用再改 npc.php**（商店/任务类老 NPC 仍走原来的 npc.php）

## 新 NPC 出现在地图上

编辑器只管「这个编号的 NPC 长什么样、多强」。  
要在某个地图格子看到他，还需要在对应地图 data 里挂上这个 NPC 编号（和以前一样）。

## 目录结构

```
fqxy/npc/
├── tools/
│   ├── npc_editor.php      ← 编辑器页面
│   ├── npc_editor_lib.php
│   └── README_使用说明.md
├── data/
│   ├── combat_stats.php    ← 战斗数据
│   └── dialogue.php        ← 对话数据
├── NpcCombatLoader.php
├── npc_dispatch.php        ← 对话分发
├── npcxx.php
└── npc.php                 ← 老对话逻辑（兜底）
```

## 权限

确保 Web 用户对 `fqxy/npc/data/` 目录可写，否则保存会失败。

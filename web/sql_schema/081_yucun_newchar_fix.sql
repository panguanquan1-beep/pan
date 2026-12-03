-- 西游踏凌霄 0437：渔村新号任务修正
-- 日期：2026-11-26（Asia/Shanghai）
-- 在网站源码根目录对应的游戏库执行。幂等：只在仍是旧值时更新。
-- 也可不手工执行：覆盖 lib/QuestDb.php 后，玩家进入任务对话时会自动打一次同样的修正。

-- 1) 村长发布的「新手试炼」（杀 3 只海贼）改由大宝发布、交任务并发奖
UPDATE quest_def
SET name='教训海贼',
    giver_npc=35,
    turnin_npc=35,
    descr='大宝：渔村码头东边的海岸常有海贼出没，去击败3个海贼练练手吧！',
    menu_loc='东海渔村集市',
    menu_goto='0,3'
WHERE id=9 AND giver_npc=1390;

-- 2) 下调渔村超额经验，使按正常顺序做完指定任务后停在 9 级（不要到 10 级）
--    1101 走丢的小海龟（小兰）：16510 → 2000
UPDATE quest_def SET reward_exp=2000 WHERE id=1101 AND reward_exp=16510;
--    1103 丢失的货物（张二娘／张二嫂）：163000 → 2500
UPDATE quest_def SET reward_exp=2500 WHERE id=1103 AND reward_exp=163000;
--    1007 前往长安城：接任务（1006 完成后会自动接并完成 none 类型）原 15600 会直接升到 10 级
UPDATE quest_def SET accept_exp=800 WHERE id=1007 AND accept_exp=15600;

-- 未改：1102 海生的蟹钳 1200、id=9 奖励经验 1000／银两 5000，以及 1008 及之后长安任务经验。
-- 未改奖励物品。不发明新奖励。

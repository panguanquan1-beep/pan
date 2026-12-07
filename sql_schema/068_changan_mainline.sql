-- 068：059–067 补丁。须在 067 之后导入。可重复导入。
-- 修正 1083 店小二交任务、补 413/455 两场原包杀怪、去掉 1461 重复摊贩对白、
-- 去掉与 rwmap 常驻重复的 map_npc、并把常驻对话 NPC 的 legacy 改回原包 npcc。
SET NAMES utf8mb4;
USE `hxxy`;

-- 1083：原包为店小二（npcc 146）出手，不是黑衣头领
UPDATE quest_def
SET giver_npc=1423, turnin_npc=1423, goal_ref='1423'
WHERE id=1083;

-- 413：鼓楼教训飞贼（monster 706，sgrw 嵌套在 402 的 else 里，首次生成时漏了）
INSERT INTO quest_def (id,kind,tag,area,name,min_level,giver_npc,turnin_npc,descr,goal_type,goal_ref,goal_qty,accept_exp,accept_silver,accept_items,done_text,done_level,reward_exp,reward_silver,reward_items,talk_text,talk_items,in_menu,menu_loc,menu_goto,next_id) VALUES
(1464,'关键','新','长安城','追踪飞贼',1,1509,1509,'【鼓楼教训飞贼】<br/>飞贼：你们跟着我这么久，不知有何贵干？？<br/>萧晓月：我看你今晚一无所获，怕你明天会挨饿，因此大发善心，准备带你去一个吃饭不用钱的地方。<br/>飞贼：呵呵，还有这等好地方？<br/>萧晓月：大牢！<br/>飞贼：喔，如果你也进去陪我的话，我是很乐意进去坐坐。<br/>萧晓月：死到临头还口出狂言，看剑～～','kill','706',1,0,0,'','',0,0,0,'','','',0,'','',1397)
ON DUPLICATE KEY UPDATE kind=VALUES(kind), tag=VALUES(tag), area=VALUES(area), name=VALUES(name),
  giver_npc=VALUES(giver_npc), turnin_npc=VALUES(turnin_npc), descr=VALUES(descr), goal_type=VALUES(goal_type),
  goal_ref=VALUES(goal_ref), goal_qty=VALUES(goal_qty), next_id=VALUES(next_id),
  reward_exp=VALUES(reward_exp), reward_silver=VALUES(reward_silver);
UPDATE quest_def SET next_id=1464 WHERE id=1396;
UPDATE quest_def SET quick_dtx=1, quick_dty=57, quick_fee=100 WHERE id=1464;

-- 455：秘道杀死绿衣女子（monster 705，sgrw 嵌套在 450 的 else 里，首次生成时漏了）
INSERT INTO quest_def (id,kind,tag,area,name,min_level,giver_npc,turnin_npc,descr,goal_type,goal_ref,goal_qty,accept_exp,accept_silver,accept_items,done_text,done_level,reward_exp,reward_silver,reward_items,talk_text,talk_items,in_menu,menu_loc,menu_goto,next_id) VALUES
(1465,'关键','新','长安城','调查真相',1,1501,1501,'【秘道杀死绿衣女子】<br/>绿衣女子：口气是蛮大的！那我就让你竖着进来，横着出去～<br/>{name}：还不知道是谁要横着出去呢！出招吧！','kill','705',1,0,0,'','',0,0,0,'','','',0,'','',1438)
ON DUPLICATE KEY UPDATE kind=VALUES(kind), tag=VALUES(tag), area=VALUES(area), name=VALUES(name),
  giver_npc=VALUES(giver_npc), turnin_npc=VALUES(turnin_npc), descr=VALUES(descr), goal_type=VALUES(goal_type),
  goal_ref=VALUES(goal_ref), goal_qty=VALUES(goal_qty), next_id=VALUES(next_id),
  reward_exp=VALUES(reward_exp), reward_silver=VALUES(reward_silver);
UPDATE quest_def SET next_id=1465 WHERE id=1437;
UPDATE quest_def SET quick_dtx=1, quick_dty=57, quick_fee=100 WHERE id=1465;

-- 1461 与 1460 对白相同（479 摊贩等待态误带推进），从链上撤掉，避免可独立接取
UPDATE quest_def SET next_id=1462 WHERE id=1460;
DELETE FROM quest_def WHERE id=1461;

-- 十字街头不要再挂「李白(活动传送)」（先前改写已按参考服去掉该入口）
DELETE FROM map_npc WHERE dtx=1 AND dty=0 AND npc_id=1463;

-- 以下常驻 NPC 仍由 rwmap（$rid=-999 后）输出，撤掉 map_npc 以免双份。
-- 小男孩（1488）不撤：歪柳巷的旧脚本经常画不出来，糖葫芦要在这里跟他说话。
DELETE FROM map_npc WHERE (dtx,dty,npc_id) IN (
  (1,11,1468),(1,45,1481),(1,49,1486),(1,91,1522),(1,93,1525),
  (1,114,1537),(1,116,1544),(10,1,1553),(21,0,1577),(1,114,1580)
);
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 1,51,-2,1488,'below_img' FROM DUAL
WHERE EXISTS (SELECT 1 FROM npc_def WHERE id=1488)
  AND NOT EXISTS (SELECT 1 FROM map_npc WHERE dtx=1 AND dty=51 AND npc_id=1488);

-- 常驻对话 NPC 的点击号改回原包 npcc，便于 npcAt / 别名解析（不改 1424）
UPDATE npc_def SET legacy_id=451 WHERE id=1468 AND name='李捕头';
UPDATE npc_def SET legacy_id=463 WHERE id=1481 AND name='太守';
UPDATE npc_def SET legacy_id=84  WHERE id=1486 AND name='老板娘';
UPDATE npc_def SET legacy_id=91  WHERE id=1488 AND name='小男孩';
UPDATE npc_def SET legacy_id=142 WHERE id=1522 AND name='总镖头萧升';
UPDATE npc_def SET legacy_id=143 WHERE id=1525 AND name='兵马俑';
UPDATE npc_def SET legacy_id=456 WHERE id=1537 AND name='村长吴文';
UPDATE npc_def SET legacy_id=163 WHERE id=1544 AND name='渔夫李定';
UPDATE npc_def SET legacy_id=202 WHERE id=1553 AND name='扫地道童';
UPDATE npc_def SET legacy_id=220 WHERE id=1577 AND name='看门大爷老余头（传送）';
UPDATE npc_def SET legacy_id=221 WHERE id=1579 AND name='酒鬼';

REPLACE INTO npc_info (id,name,descr,can_attack) VALUES
(451,'李捕头','李捕头。',0),
(463,'太守','太守。',0),
(84,'老板娘','老板娘。',0),
(91,'小男孩','小男孩。',0),
(142,'总镖头萧升','总镖头萧升。',0),
(143,'兵马俑','兵马俑。',0),
(456,'村长吴文','村长吴文。',0),
(163,'渔夫李定','渔夫李定。',0),
(202,'扫地道童','扫地道童。',0),
(220,'看门大爷老余头（传送）','看门大爷老余头。',0),
(221,'酒鬼','酒鬼。',0);

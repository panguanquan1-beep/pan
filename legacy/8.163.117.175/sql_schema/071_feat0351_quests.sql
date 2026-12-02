-- 071：新手训练员每日、西域商人赏金、洞天福地每日。可重复导入。请在 070 之后导入。
SET NAMES utf8mb4;
USE `hxxy`;

-- 多目标击杀的 goal_ref 会超过原 VARCHAR(64)，不加长则 2103 会报 1406，整段 INSERT 都进不去
ALTER TABLE quest_def MODIFY goal_ref VARCHAR(512) NULL;

SET @peach := IFNULL((SELECT id FROM item_def WHERE name='【小蟠桃】' ORDER BY id LIMIT 1), 9408);
SET @mih := IFNULL((SELECT id FROM item_def WHERE name='猕猴桃干' ORDER BY id LIMIT 1), 245);
SET @ynby := IFNULL((SELECT id FROM item_def WHERE name='云南白药' ORDER BY id LIMIT 1), 246);
SET @yumao := IFNULL((SELECT id FROM item_def WHERE name='五彩羽毛' ORDER BY id LIMIT 1), 10101);
SET @jidan := IFNULL((SELECT id FROM item_def WHERE name='软皮鸡蛋' ORDER BY id LIMIT 1), 10102);

-- 2101 挑战城南荒野
INSERT INTO quest_def
 (id,kind,tag,area,name,min_level,giver_npc,turnin_npc,descr,goal_type,goal_ref,goal_qty,accept_exp,accept_silver,accept_items,done_text,done_level,reward_exp,reward_silver,reward_items,talk_text,talk_items,in_menu,menu_loc,menu_goto,next_id)
VALUES
(2101,'每日','','','挑战城南荒野',1,2104,2104,
 '【野兔x15土狗x15野狼x15山猪x15】新手训练员：既然让我训练，那就从基础开始吧！',
 'kill','363:15:野兔,30291:15:土狗,364:15:野狼,365:15:山猪',60,3500,0,'','',0,0,0,'','','',1,'','',NULL),
(2102,'每日','','','城南荒野征服者',1,2104,2104,
 '新手训练员：想征服城南荒野！那就必须战胜更强的人！',
 'kill','30290:1:【野狼王】,30294:1:【山猪王】',2,0,0,'','',0,8000,0,'','','',1,'','',NULL),
(2103,'每日','','','区域boos挑战狂人',1,2104,2104,
 '【击杀【大螃蟹】(1) 【千面塔妖】(1)【野狼王】(1) 【山猪王】(1) 【兵马大元帅】(1)【双头海龙】(1) 【冰雪妖姬】(1) 【五彩神鹿】(1)】新手训练员：这次的训练科目是挑战区域boss准备好了吗？{name}：准备好了，我有信心！新手训练员：你有信心，我可没信心，带上这些吃了！回不来了，就在那里过夜！',
 'kill','445:1:【大螃蟹】,31130:1:【千面塔妖】,30290:1:【野狼王】,30294:1:【山猪王】,31131:1:【兵马大元帅】,348:1:【双头海龙】,31132:1:【冰雪妖姬】,30272:1:【五彩神鹿】,31133:1:【紫竹妖王】',9,0,0,'','',0,0,0,'','','',1,'','',NULL),
(2104,'赏金','','','西域商人的请求',1,2109,2109,
 '【收集五彩羽毛x15】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:五彩羽毛',15,0,0,'','',0,3000,5000,'','','',1,'','',NULL),
(2105,'赏金','','','西域商人的请求',1,2109,2109,
 '【收集软皮鸡蛋x15】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:软皮鸡蛋',15,0,0,'','',0,3000,5000,'','','',1,'','',NULL),
(2106,'每日','洞天','','洞天福地冒险',1,2108,2108,
 '多宝道人：趁年轻就多多动动！去洞天福地第一层冒险一下吧！',
 'kill','31101:30:铜钱小妖',30,0,0,'','',0,5000,0,'','','',1,'','',NULL),
(2107,'每日','洞天','','再探洞天福地',1,2108,2108,
 '多宝道人：展开第二层洞天福地的冒险吧！',
 'kill','31102:30:金钱小妖',30,0,0,'','',0,5000,0,'','','',1,'','',NULL)
ON DUPLICATE KEY UPDATE
  kind=VALUES(kind), tag=VALUES(tag), name=VALUES(name), giver_npc=VALUES(giver_npc), turnin_npc=VALUES(turnin_npc),
  descr=VALUES(descr), goal_type=VALUES(goal_type), goal_ref=VALUES(goal_ref), goal_qty=VALUES(goal_qty),
  accept_exp=VALUES(accept_exp), accept_items=VALUES(accept_items), reward_exp=VALUES(reward_exp),
  reward_silver=VALUES(reward_silver), in_menu=VALUES(in_menu);

UPDATE quest_def SET accept_items=CONCAT(@peach,':1,',@mih,':30,',@ynby,':30') WHERE id=2103;
UPDATE quest_def SET goal_ref=CONCAT(@yumao,':15:五彩羽毛'), goal_type='item' WHERE id=2104;
UPDATE quest_def SET goal_ref=CONCAT(@jidan,':15:软皮鸡蛋'), goal_type='item' WHERE id=2105;

SELECT id,kind,name,goal_ref,accept_items FROM quest_def WHERE id BETWEEN 2101 AND 2107;

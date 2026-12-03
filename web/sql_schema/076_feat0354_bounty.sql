-- 076：西域商人赏金补全为 8 条（参考号 219 级实录）。请在 071 之后导入，可重复导入。
-- 若 071 因 goal_ref 过长导入失败，本文件也会先加长该字段；新手训练员第三条仍须有 071 的 2101-2103。
SET NAMES utf8mb4;
USE `hxxy`;

ALTER TABLE quest_def MODIFY goal_ref VARCHAR(512) NULL;

DROP PROCEDURE IF EXISTS feat0354_item;
DELIMITER $$
CREATE PROCEDURE feat0354_item(IN p_id INT, IN p_name VARCHAR(64), IN p_cat INT, IN p_type VARCHAR(32), IN p_desc VARCHAR(255), IN p_bind TINYINT, IN p_trade INT, IN p_sell TINYINT)
BEGIN
  IF NOT EXISTS(SELECT 1 FROM item_def WHERE name=p_name) THEN
    INSERT INTO item_def (id,name,category_id,type_text,description,bind,bind_type,trade_type,weight,stackable,usable,consume_on_use,effect_type,can_sell)
    VALUES (p_id,p_name,p_cat,p_type,p_desc,p_bind,p_bind,p_trade,1,1,0,0,'',p_sell)
    ON DUPLICATE KEY UPDATE name=VALUES(name);
  END IF;
END$$
DELIMITER ;

-- 〖〗可交易 bind=0 trade=1 sell=1；【】不可交易 bind=1 trade=8 sell=0
CALL feat0354_item(10125,'瘟疫鼠尾',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0354_item(10126,'金珍珠',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0354_item(10127,'千年寒冰',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0354_item(10128,'独角鹿茸',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0354_item(10129,'风回雪舞剑',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0354_item(10130,'黑狗血',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0354_item(10131,'〖幸运钱包〗',5,'其它','西域商人答谢用的钱包。',0,1,1);

DROP PROCEDURE IF EXISTS feat0354_item;

SET @yumao := IFNULL((SELECT id FROM item_def WHERE name='五彩羽毛' ORDER BY id LIMIT 1), 10101);
SET @jidan := IFNULL((SELECT id FROM item_def WHERE name='软皮鸡蛋' ORDER BY id LIMIT 1), 10102);
SET @shuwei := IFNULL((SELECT id FROM item_def WHERE name='瘟疫鼠尾' ORDER BY id LIMIT 1), 10125);
SET @zhenzhu := IFNULL((SELECT id FROM item_def WHERE name='金珍珠' ORDER BY id LIMIT 1),
                 IFNULL((SELECT id FROM item_def WHERE name='【金珍珠】' ORDER BY id LIMIT 1), 10126));
SET @hanbing := IFNULL((SELECT id FROM item_def WHERE name='千年寒冰' ORDER BY id LIMIT 1),
                 IFNULL((SELECT id FROM item_def WHERE name='【千年寒冰】' ORDER BY id LIMIT 1), 10127));
SET @lurong := IFNULL((SELECT id FROM item_def WHERE name='独角鹿茸' ORDER BY id LIMIT 1), 10128);
SET @xuejian := IFNULL((SELECT id FROM item_def WHERE name='风回雪舞剑' ORDER BY id LIMIT 1), 10129);
SET @heigou := IFNULL((SELECT id FROM item_def WHERE name='黑狗血' ORDER BY id LIMIT 1), 10130);
SET @wallet := IFNULL((SELECT id FROM item_def WHERE name='〖幸运钱包〗' ORDER BY id LIMIT 1), 10131);
SET @peach := IFNULL((SELECT id FROM item_def WHERE name='【蟠桃】' ORDER BY id LIMIT 1), 237);

-- tag=西域：交任务走 reward_items（得到…）并去掉原先未实录的银两/经验占位
INSERT INTO quest_def
 (id,kind,tag,area,name,min_level,giver_npc,turnin_npc,descr,goal_type,goal_ref,goal_qty,accept_exp,accept_silver,accept_items,done_text,done_level,reward_exp,reward_silver,reward_items,talk_text,talk_items,in_menu,menu_loc,menu_goto,next_id)
VALUES
(2104,'赏金','西域','','西域商人的请求',1,2109,2109,
 '【收集五彩羽毛x15】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:五彩羽毛',15,0,0,'','西域商人：多谢了！这个钱包就拿去慢慢花吧！',0,0,0,'','','',1,'','',NULL),
(2105,'赏金','西域','','西域商人的请求',1,2109,2109,
 '【收集软皮鸡蛋x15】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:软皮鸡蛋',15,0,0,'','',0,0,0,'','','',1,'','',NULL),
(2201,'赏金','西域','','西域商人的请求',1,2109,2109,
 '【收集瘟疫鼠尾x15】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:瘟疫鼠尾',15,0,0,'','',0,0,0,'','','',1,'','',NULL),
(2202,'赏金','西域','','西域商人的请求',1,2109,2109,
 '西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:金珍珠',15,0,0,'','',0,0,0,'','','',1,'','',NULL),
(2203,'赏金','西域','','西域商人的请求',1,2109,2109,
 '【收集千年寒冰x5】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:5:千年寒冰',5,0,0,'','',0,0,0,'','','',1,'','',NULL),
(2204,'赏金','西域','','西域商人的请求',1,2109,2109,
 '【收集独角鹿茸x15】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:独角鹿茸',15,0,0,'','',0,0,0,'','','',1,'','',NULL),
(2205,'赏金','西域','','西域商人的请求',1,2109,2109,
 '【收集风回雪舞剑】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:1:风回雪舞剑',1,0,0,'','',0,0,0,'','','',1,'','',NULL),
(2206,'赏金','西域','','西域商人的请求',1,2109,2109,
 '【收集黑狗血x15】西域商人：我正准备收集些大唐的特产带回西域。你帮我收集一下吧！',
 'item','0:15:黑狗血',15,0,0,'','西域商人：多谢！',0,0,0,'','','',1,'','',NULL)
ON DUPLICATE KEY UPDATE
  kind=VALUES(kind), tag=VALUES(tag), name=VALUES(name), giver_npc=VALUES(giver_npc), turnin_npc=VALUES(turnin_npc),
  descr=VALUES(descr), goal_type=VALUES(goal_type), goal_ref=VALUES(goal_ref), goal_qty=VALUES(goal_qty),
  accept_exp=VALUES(accept_exp), reward_exp=VALUES(reward_exp), reward_silver=VALUES(reward_silver),
  reward_items=VALUES(reward_items), done_text=VALUES(done_text), in_menu=VALUES(in_menu);

UPDATE quest_def SET goal_ref=CONCAT(@yumao,':15:五彩羽毛'), goal_type='item', tag='西域', reward_exp=0, reward_silver=0,
  reward_items=CONCAT(@wallet,':1'), done_text='西域商人：多谢了！这个钱包就拿去慢慢花吧！' WHERE id=2104;
UPDATE quest_def SET goal_ref=CONCAT(@jidan,':15:软皮鸡蛋'), goal_type='item', tag='西域', reward_exp=0, reward_silver=0 WHERE id=2105;
UPDATE quest_def SET goal_ref=CONCAT(@shuwei,':15:瘟疫鼠尾'), goal_type='item' WHERE id=2201;
UPDATE quest_def SET goal_ref=CONCAT(@zhenzhu,':15:金珍珠'), goal_type='item' WHERE id=2202;
UPDATE quest_def SET goal_ref=CONCAT(@hanbing,':5:千年寒冰'), goal_type='item' WHERE id=2203;
UPDATE quest_def SET goal_ref=CONCAT(@lurong,':15:独角鹿茸'), goal_type='item' WHERE id=2204;
UPDATE quest_def SET goal_ref=CONCAT(@xuejian,':1:风回雪舞剑'), goal_type='item' WHERE id=2205;
UPDATE quest_def SET goal_ref=CONCAT(@heigou,':15:黑狗血'), goal_type='item',
  reward_items=CONCAT(@wallet,':2,',@peach,':2'), done_text='西域商人：多谢！' WHERE id=2206;

SELECT id,kind,tag,name,goal_ref,goal_qty,reward_items,done_text FROM quest_def WHERE id IN (2104,2105,2201,2202,2203,2204,2205,2206);

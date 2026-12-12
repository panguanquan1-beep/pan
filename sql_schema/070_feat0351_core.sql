-- 070：福利/四街/银庄/腾云等功能所需物品、NPC、长安场景对齐、多目标任务字段。
-- 可重复导入。请在 069_zhuanzhi_menpai.sql 之后导入。
SET NAMES utf8mb4;
USE `hxxy`;

-- 多目标任务进度
SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='player_quest' AND COLUMN_NAME='progress_json');
SET @s := IF(@c=0, 'ALTER TABLE player_quest ADD COLUMN progress_json TEXT NULL', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='quest_def' AND COLUMN_NAME='descr');
SET @s := IF(@c=1, 'ALTER TABLE quest_def MODIFY descr TEXT NOT NULL', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- 物品：按名称跳过已有，避免覆盖用户已有条目
DROP PROCEDURE IF EXISTS feat0351_item;
DELIMITER $$
CREATE PROCEDURE feat0351_item(IN p_id INT, IN p_name VARCHAR(64), IN p_cat INT, IN p_type VARCHAR(32), IN p_desc VARCHAR(255), IN p_bind TINYINT, IN p_trade INT, IN p_sell TINYINT)
BEGIN
  IF NOT EXISTS(SELECT 1 FROM item_def WHERE name=p_name) THEN
    INSERT INTO item_def (id,name,category_id,type_text,description,bind,bind_type,trade_type,weight,stackable,usable,consume_on_use,effect_type,can_sell)
    VALUES (p_id,p_name,p_cat,p_type,p_desc,p_bind,p_bind,p_trade,1,1,0,0,'',p_sell)
    ON DUPLICATE KEY UPDATE name=VALUES(name), category_id=VALUES(category_id), bind=VALUES(bind), bind_type=VALUES(bind_type), trade_type=VALUES(trade_type), can_sell=VALUES(can_sell);
  END IF;
END$$
DELIMITER ;

-- 〖〗可交易 bind=0 trade=1 sell=1；【】不可交易 bind=1 trade=8 sell=0
CALL feat0351_item(10101,'五彩羽毛',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0351_item(10102,'软皮鸡蛋',4,'材料','西域商人需要的大唐特产。',0,1,1);
CALL feat0351_item(10103,'【活跃达人(碎片)】',5,'其它','用于兑换【活跃达人】。',1,8,0);
CALL feat0351_item(10104,'【活跃达人】',5,'其它','10 个可兑换【超级活跃达人】。',1,8,0);
CALL feat0351_item(10105,'【超级活跃达人】',5,'其它','活跃度兑换所得。',1,8,0);
CALL feat0351_item(10106,'【小兽爪】',5,'宠物','洞天福地的小兽爪（宠物）。',1,8,0);
CALL feat0351_item(10107,'【宝物碎片】',4,'材料','购买或升级【小兽爪】所需。',1,8,0);
CALL feat0351_item(10108,'【小兽爪（升级）】',5,'宠物','升级后的小兽爪（宠物）。',1,8,0);
CALL feat0351_item(10109,'【vip仙丹(血)】',3,'丹药','使用永久提升hp上限。',1,8,0);
CALL feat0351_item(10110,'【vip仙丹(防)】',3,'丹药','使用永久提升防御。',1,8,0);
CALL feat0351_item(10111,'【精致vip仙丹(防)】',3,'丹药','由【vip仙丹(防)】x3 兑换。',1,8,0);
CALL feat0351_item(10112,'〖山河入场券〗',5,'其它','使用〖如意毫毛〗兑换。',0,1,1);
CALL feat0351_item(10113,'〖vip月卡〗',5,'其它','使用可获得如意特权。',0,1,1);
CALL feat0351_item(10114,'【神秘人参果】',5,'其它','使用或回收可获得如意特权。',1,8,0);
CALL feat0351_item(10115,'【保命丹】',3,'药品','人脉值兑换。',1,8,0);
CALL feat0351_item(10116,'〖灵石〗',4,'材料','人脉值兑换。',0,1,1);
UPDATE item_def SET weight=0 WHERE name='〖灵石〗';
CALL feat0351_item(10117,'〖2000仓库扩容卷〗',1,'书卷','人脉值兑换。',0,1,1);
CALL feat0351_item(10118,'【易容丹】',5,'其它','人脉值兑换。',1,8,0);
CALL feat0351_item(10119,'〖75师门武器兑换券〗',1,'书卷','人脉值兑换。',0,1,1);
CALL feat0351_item(10120,'〖三级水晶礼包〗',5,'宝箱','人脉值兑换。',0,1,1);
CALL feat0351_item(10121,'〖三级宝石礼包〗',5,'宝箱','随机获得各色三级宝石！',0,1,1);
CALL feat0351_item(10122,'〖仙魂印记〗',5,'其它','人脉值兑换。',0,1,1);
CALL feat0351_item(10123,'【永恒之心】',5,'其它','人脉值兑换。',1,8,0);
CALL feat0351_item(10124,'〖99师门武器兑换卷〗',1,'书卷','人脉值兑换。',0,1,1);
CALL feat0351_item(245,'猕猴桃干',3,'药品','使用恢复HP。',0,1,1);
CALL feat0351_item(246,'云南白药',3,'药品','使用恢复HP。',0,1,1);
CALL feat0351_item(661,'〖银锭〗',5,'其它','可回收为7亿银两。',0,1,1);

DROP PROCEDURE IF EXISTS feat0351_item;

-- 已入库的〖三级宝石礼包〗不会再走上面的插入。打开效果由 ItemUsePatch 按宝石全名补上。
UPDATE item_def
SET description = '随机获得各色三级宝石！'
WHERE name = '〖三级宝石礼包〗'
  AND (description IS NULL OR description = '' OR description = '人脉值兑换。');

-- NPC（npc_def.id 与 legacy 对齐便于维护，冲突则只更新 legacy/name）
DROP PROCEDURE IF EXISTS feat0351_npc;
DELIMITER $$
CREATE PROCEDURE feat0351_npc(IN p_id INT, IN p_legacy INT, IN p_name VARCHAR(64), IN p_page INT, IN p_atk TINYINT, IN p_desc TEXT)
BEGIN
  INSERT INTO npc_def (id,legacy_id,name,page,color) VALUES (p_id,p_legacy,p_name,p_page,'blue')
  ON DUPLICATE KEY UPDATE legacy_id=VALUES(legacy_id), name=VALUES(name), page=VALUES(page), color=VALUES(color);
  INSERT INTO npc_info (id,name,descr,can_attack,task_include) VALUES (p_id,p_name,p_desc,p_atk,NULL)
  ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr), can_attack=VALUES(can_attack);
END$$
DELIMITER ;

CALL feat0351_npc(2101,31001,'【青龙居】',7,0,'');
CALL feat0351_npc(2102,31002,'玩家邀请奖励兑换',7,0,'');
CALL feat0351_npc(2103,31003,'【轮回石】（轮回幻境）',7,0,'');
CALL feat0351_npc(2104,31004,'新手训练员（邀请玩家活动、每日）',7,1,'让我把你训练的更加强大吧！');
CALL feat0351_npc(2105,31005,'【朱雀居】',7,0,'');
CALL feat0351_npc(2106,31006,'【副本材料兑换处】',7,0,'');
CALL feat0351_npc(2107,31007,'【强化精魄奖励兑换】',7,0,'');
CALL feat0351_npc(2108,31008,'多宝道人【洞天福地】',7,0,'一位神秘的道人，好像很有法力的样子');
CALL feat0351_npc(2109,31009,'西域商人（赏金）',7,1,'西域客商：西域虽不比中土富饶，奇珍异宝却是数不胜数！');
CALL feat0351_npc(2110,31010,'宝宝专员',7,0,'');
CALL feat0351_npc(2111,31011,'〖银锭〗回收(7亿银两)',7,0,'');
-- 已有四街 NPC：改 page=7，去掉传送门 cmd=20
UPDATE npc_def SET page=7, name='【玄武居】' WHERE legacy_id=1328;
UPDATE npc_def SET page=7, name='【如意传送门】' WHERE legacy_id=1329;
UPDATE npc_def SET page=7, name='如意特权大使' WHERE legacy_id=1331;
UPDATE npc_def SET page=7, name='国家大使(国家领地开通)' WHERE legacy_id=1332;
UPDATE npc_def SET page=7, name='【白虎居】' WHERE legacy_id=1335;
UPDATE npc_def SET page=7, name='散财童子（武财神试炼传送）' WHERE legacy_id=1340;
UPDATE npc_def SET page=7, name='〖银锭〗回收(7亿银两)', legacy_id=31011 WHERE id=1039 AND legacy_id=9999;

DROP PROCEDURE IF EXISTS feat0351_npc;

-- 长安地点描述
UPDATE map_loc SET descr='十字街头。。这里人来人往好不热闹！' WHERE dtx=1 AND dty=0;
UPDATE map_loc SET descr='这里是玄武大街，西面传来阵阵丝竹声。' WHERE dtx=1 AND dty=1;
UPDATE map_loc SET descr='朱雀大街上商家众多，来往游人络绎不绝。' WHERE dtx=1 AND dty=6;
UPDATE map_loc SET descr='一条宽阔的石板大街。' WHERE dtx=1 AND dty=10;
UPDATE map_loc SET descr='一条宽阔的石板大街。' WHERE dtx=1 AND dty=15;
UPDATE map_loc SET name='相记银庄', descr='这是一家老字号的钱庄，声誉非常好。' WHERE dtx=1 AND dty=37;

-- 重排指定街道 NPC（不碰十字街头的雕像/张果老/李白）
DELETE mn FROM map_npc mn
 JOIN npc_def n ON n.id=mn.npc_id
 WHERE mn.dtx=1 AND mn.dty IN (1,6,10,15,37)
   AND (n.legacy_id IN (9999,1328,1329,1330,1331,1332,1335,1336,1337,1338,1340,32,77,145,921,31001,31002,31003,31004,31005,31006,31007,31008,31009,31010,31011)
        OR n.name IN ('【玄武居】','【如意传送门】','如意特权大使','【国家领地入口】','〖活动〗金银山山神','国家大使(国家领地开通)',
                      '【朱雀居】','【副本材料兑换处】','【强化精魄奖励兑换】','疥顶小僧','多宝道人【洞天福地】','西域商人（赏金）','西域商人(赏金)','宝宝专员',
                      '【白虎居】','【升级送豪礼】','【千里镜】','〖活动〗【山河社稷图】',
                      '【青龙居】','玩家邀请奖励兑换','【轮回石】（轮回幻境）','【轮回石】(轮回幻境)','新手训练员（邀请玩家活动、每日）','新手训练员(邀请玩家活动、每日)',
                      '存取物品','〖银锭〗回收(7亿银两)','〖银锭〗回收(7亿银两).','铁算盘（开户存钱）','钱庄掌柜:铁算盘','钱庄掌柜·铁算盘','宠物管理员','散财童子（武财神试炼传送）','散财童子(武财神试炼传送)'));

-- 玄武大街 dty=1
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES
 (1,1,1, (SELECT id FROM npc_def WHERE legacy_id=1328 ORDER BY id LIMIT 1), 'after_name'),
 (1,1,2, (SELECT id FROM npc_def WHERE legacy_id=1329 ORDER BY id LIMIT 1), 'after_name'),
 (1,1,3, (SELECT id FROM npc_def WHERE legacy_id=1331 ORDER BY id LIMIT 1), 'after_name'),
 (1,1,4, (SELECT id FROM npc_def WHERE legacy_id=921 ORDER BY id LIMIT 1), 'after_name'),
 (1,1,5, (SELECT id FROM npc_def WHERE legacy_id=1332 ORDER BY id LIMIT 1), 'after_name')
ON DUPLICATE KEY UPDATE npc_id=VALUES(npc_id), pos=VALUES(pos);

-- 朱雀大街 dty=6
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 1,6,seq,id,'after_name' FROM (
  SELECT 1 seq, 2105 id UNION ALL SELECT 2,2106 UNION ALL SELECT 3,2107
  UNION ALL SELECT 4, IFNULL((SELECT id FROM npc_def WHERE legacy_id=32 ORDER BY id LIMIT 1),1461)
  UNION ALL SELECT 5,2108 UNION ALL SELECT 6,2109 UNION ALL SELECT 7,2110
) t
ON DUPLICATE KEY UPDATE npc_id=VALUES(npc_id), pos=VALUES(pos);

-- 白虎大街 dty=10
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 1,10,seq,id,'after_name' FROM (
  SELECT 1 seq, (SELECT id FROM npc_def WHERE legacy_id=1335 ORDER BY id LIMIT 1) id
  UNION ALL SELECT 2, (SELECT id FROM npc_def WHERE legacy_id=1336 ORDER BY id LIMIT 1)
  UNION ALL SELECT 3, (SELECT id FROM npc_def WHERE legacy_id=1337 ORDER BY id LIMIT 1)
  UNION ALL SELECT 4, (SELECT id FROM npc_def WHERE legacy_id=1338 ORDER BY id LIMIT 1)
) t
ON DUPLICATE KEY UPDATE npc_id=VALUES(npc_id), pos=VALUES(pos);

-- 青龙大街 dty=15
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES
 (1,15,1,2101,'after_name'),
 (1,15,2,2102,'after_name'),
 (1,15,3,2103,'after_name'),
 (1,15,4,2104,'after_name')
ON DUPLICATE KEY UPDATE npc_id=VALUES(npc_id), pos=VALUES(pos);

-- 相记银庄 dty=37
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 1,37,seq,id,'after_name' FROM (
  SELECT 1 seq, IFNULL((SELECT id FROM npc_def WHERE name='存取物品' AND page=726 ORDER BY id LIMIT 1),
                       (SELECT id FROM npc_def WHERE name='存取物品' ORDER BY id LIMIT 1)) id
  UNION ALL SELECT 2, 2111
  UNION ALL SELECT 3, IFNULL((SELECT id FROM npc_def WHERE legacy_id=77 ORDER BY id LIMIT 1),77)
  UNION ALL SELECT 4, IFNULL((SELECT id FROM npc_def WHERE legacy_id=145 ORDER BY id LIMIT 1),145)
  UNION ALL SELECT 5, IFNULL((SELECT id FROM npc_def WHERE legacy_id=1340 ORDER BY id LIMIT 1),1340)
) t
ON DUPLICATE KEY UPDATE npc_id=VALUES(npc_id), pos=VALUES(pos);

-- 存取物品 NPC（cmd 726）若不存在则补一条
INSERT INTO npc_def (id,legacy_id,name,page,color)
SELECT 2112,0,'存取物品',726,'blue' FROM DUAL
WHERE NOT EXISTS(SELECT 1 FROM npc_def WHERE name='存取物品' AND page=726);
UPDATE map_npc SET npc_id=(SELECT id FROM npc_def WHERE name='存取物品' AND page=726 ORDER BY id LIMIT 1)
 WHERE dtx=1 AND dty=37 AND seq=1;

SELECT '070 core done' AS msg;

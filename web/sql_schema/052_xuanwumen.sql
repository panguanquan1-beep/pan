-- 052：玄武门商人/展示店物品与 NPC 入口（可重复导入）
-- 宝石尽量映射已有 id；武器财气宝石原名标点与参考服不一致，仅更正名称不改 id。
-- 新增物品效果留空，使用不会扣除（effect_type 为空走“不能直接使用”）。
SET NAMES utf8mb4;
USE `hxxy`;

-- 宣传感叹号字段
SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='npc_def' AND COLUMN_NAME='promo_icon');
SET @s := IF(@c=0, 'ALTER TABLE npc_def ADD COLUMN promo_icon varchar(32) DEFAULT NULL COMMENT ''场景NPC名前宣传感叹号(g1570_gth)''', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- 武器财气宝石：名称改为与参考服完全一致（全角括号 + 罗马数字）
-- 已有宝石：更正名称/类别文案（id 不变）
UPDATE item_def SET name='【财气兵器宝石（攻）】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9552;
UPDATE item_def SET name='【财气兵器宝石（攻）Ⅱ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9553;
UPDATE item_def SET name='【财气兵器宝石（攻）Ⅲ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9554;
UPDATE item_def SET name='【财气兵器宝石（攻）Ⅳ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9555;
UPDATE item_def SET name='【财气兵器宝石（攻）Ⅴ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9556;
UPDATE item_def SET name='【财气兵器宝石（防）】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！
镶嵌在兵器中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9557;
UPDATE item_def SET name='【财气兵器宝石（防）Ⅱ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在兵器中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9558;
UPDATE item_def SET name='【财气兵器宝石（防）Ⅲ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在兵器中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9559;
UPDATE item_def SET name='【财气兵器宝石（防）Ⅳ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在兵器中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9560;
UPDATE item_def SET name='【财气兵器宝石（防）Ⅴ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在兵器中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9561;
UPDATE item_def SET name='【财气兵器宝石（魔）】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9562;
UPDATE item_def SET name='【财气兵器宝石（魔）Ⅱ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9563;
UPDATE item_def SET name='【财气兵器宝石（魔）Ⅲ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9564;
UPDATE item_def SET name='【财气兵器宝石（魔）Ⅳ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9565;
UPDATE item_def SET name='【财气兵器宝石（魔）Ⅴ】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在兵器上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9566;
UPDATE item_def SET name='【财气防具宝石（攻）】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在防具上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9523;
UPDATE item_def SET name='【财气防具宝石（攻）Ⅱ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在防具上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9524;
UPDATE item_def SET name='【财气防具宝石（攻）Ⅲ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在防具上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9525;
UPDATE item_def SET name='【财气防具宝石（攻）Ⅳ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在防具上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9526;
UPDATE item_def SET name='【财气防具宝石（攻）Ⅴ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！镶嵌在防具上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9527;
UPDATE item_def SET name='【财气防具宝石（防）】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在防具中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9528;
UPDATE item_def SET name='【财气防具宝石（防）Ⅱ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在防具中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9529;
UPDATE item_def SET name='【财气防具宝石（防）Ⅲ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在防具中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9530;
UPDATE item_def SET name='【财气防具宝石（防）Ⅳ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在防具中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9531;
UPDATE item_def SET name='【财气防具宝石（防）Ⅴ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=2, description='财气大幅提升实力！镶嵌在防具中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9532;
UPDATE item_def SET name='【财气防具宝石（魔）】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！
镶嵌在防具上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9533;
UPDATE item_def SET name='【财气防具宝石（魔）Ⅱ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！
镶嵌在防具上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9534;
UPDATE item_def SET name='【财气防具宝石（魔）Ⅲ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！
镶嵌在防具上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9535;
UPDATE item_def SET name='【财气防具宝石（魔）Ⅳ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！
镶嵌在防具上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9536;
UPDATE item_def SET name='【财气防具宝石（魔）Ⅴ】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='财气汇集的宝石！
镶嵌在防具上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9537;
UPDATE item_def SET name='【冠军兵器宝石（攻）】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='冠军专属的宝石！镶嵌在兵器上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9575;
UPDATE item_def SET name='【冠军兵器宝石（防）】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='冠军专属的宝石！镶嵌在兵器中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9576;
UPDATE item_def SET name='【冠军兵器宝石（魔）】', type_text='兵器镶物', gem_target='兵器', sub_type='兵器', trade_type=5, bind_type=1, bind=1, weight=1, description='冠军专属的宝石！
镶嵌在兵器上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9577;
UPDATE item_def SET name='【冠军防具宝石（攻）】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='冠军专属的宝石！镶嵌在防具上可以提升攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9578;
UPDATE item_def SET name='【冠军防具宝石（防）】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=2, description='冠军专属的宝石！镶嵌在防具中可以提高防御！', usable=0, effect_type='', consume_on_use=0 WHERE id=9579;
UPDATE item_def SET name='【冠军防具宝石（魔）】', type_text='防具镶物', gem_target='防具', sub_type='防具', trade_type=6, bind_type=1, bind=1, weight=1, description='冠军专属的宝石！
镶嵌在防具上可以提升魔法攻击！', usable=0, effect_type='', consume_on_use=0 WHERE id=9580;

-- 帝王权杖：补参考服说明（原为占位）
UPDATE item_def SET type_text='书籍', category_id=6, trade_type=4, weight=1, description='使用获得，至尊官宅家具【帝王权杖】属性加成！', extra_desc='', usable=1, effect_type='', consume_on_use=0 WHERE id=9313;
INSERT INTO item_attr (item_id,attr_key,min_val,max_val) VALUES (9313,'atk_ice',200,200),(9313,'atk_fire',200,200),(9313,'atk_thunder',200,200),(9313,'def_ice',200,200),(9313,'def_fire',200,200),(9313,'def_thunder',200,200) ON DUPLICATE KEY UPDATE min_val=VALUES(min_val), max_val=VALUES(max_val);

-- 参考服录到的宝石属性（Ⅰ级、Ⅴ级、冠军；ⅡⅢⅣ未录到）
INSERT INTO item_attr (item_id,attr_key,min_val,max_val) VALUES
(9552,'atk',14412,20897),
(9562,'matk',13225,19176),
(9557,'def',16956,24586),
(9523,'atk',14412,20897),
(9533,'matk',13056,18931),
(9528,'def',16956,24586),
(9556,'atk',45097,65390),
(9566,'matk',41383,60005),
(9561,'def',53056,76931),
(9527,'atk',45097,65390),
(9537,'matk',40853,59236),
(9532,'def',53056,76931),
(9575,'atk',59980,86971),
(9577,'matk',55040,79808),
(9576,'def',70564,102317),
(9578,'atk',59980,86971),
(9580,'matk',54334,78784),
(9579,'def',70564,102317)
ON DUPLICATE KEY UPDATE min_val=VALUES(min_val), max_val=VALUES(max_val);

-- 新增物品（10001 起，避开 9450-9453、9999）
INSERT INTO item_def (id,name,category_id,slot_id,type_text,gem_target,sub_type,trade_type,bind_type,bind,weight,bean_price,buy_price,price,description,extra_desc,level_req,max_use,usable,effect_type,consume_on_use,stackable,can_sell) VALUES
(10001,'〖10000元超丰厚魔王宝箱〗（2026）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,100000,100000,100000,'超给力的魔王宝箱，仅需10000元！','使用获得〖金豆〗*600000,100000消费积分，',1,NULL,1,'',0,1,1),
(10002,'〖10000元超丰厚魔王宝箱〗（2022）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,100000,100000,100000,'超给力的魔王宝箱，仅需10000元！','使用获得〖金豆〗*270000、【天元金丹】*2000、〖金龙宝箱〗x500，100000消费积分，【冠军武器宝石召唤箱】*10 【冠军防具宝石召唤箱】*10',1,NULL,1,'',0,1,1),
(10003,'〖10000元超丰厚魔王宝箱〗（2023）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,100000,100000,100000,'超给力的魔王宝箱，仅需10000元！','使用获得〖金豆〗*225000、〖十亿银两包〗*30000、【天元金丹】*4000、〖开户凭证〗,100000消费积分，【冠军武器宝石召唤箱】*10 【冠军防具宝石召唤箱】*10',1,NULL,1,'',0,1,1),
(10004,'〖100元超丰厚魔王宝箱〗（2018）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,1000,1000,1000,'超给力的魔王宝箱，仅需100元！','使用获得〖金豆〗*600、【天元金丹】*20、1000消费积分、〖一万年蟠桃〗*100、〖一亿银两包〗*880、〖十亿银两包〗*88，【财气兵器宝石召唤箱】*2',1,NULL,1,'',0,1,1),
(10005,'〖5000元超丰厚魔王宝箱〗（2020）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,50000,50000,50000,'超给力的魔王宝箱，仅需5000元！','使用获得〖金豆〗*114000、【天元金丹】*1000、50000消费积分，【冠军武器宝石召唤箱】*10',1,NULL,1,'',0,1,1),
(10006,'〖5000元超丰厚魔王宝箱〗（2018）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,50000,50000,50000,'超给力的魔王宝箱，仅需5000元！','使用获得〖金豆〗*90000、【天元金丹】*1000、50000消费积分、〖一万年蟠桃〗*5000〖一亿银两包〗*44000，〖十亿银两包〗*4400、【财气兵器宝石召唤】*100、〖冰元丹（防）〗*200、〖火元丹（防）〗*200、〖雷元丹（防）〗*200、【冠军武器宝石召唤箱】*10',1,NULL,1,'',0,1,1),
(10007,'〖2000元超丰厚魔王宝箱〗（2020）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,20000,20000,20000,'超给力的魔王宝箱，仅需2000元！','使用获得〖金豆〗*45000、【天元金丹】*400、20000消费积分、【冠军武器宝石召唤箱】',1,NULL,1,'',0,1,1),
(10008,'〖2000元超丰厚魔王宝箱〗（2018）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,20000,20000,20000,'超给力的魔王宝箱，仅需2000元！','使用获得〖金豆〗*36000、【天元金丹】*400、20000消费积分、〖一万年蟠桃〗*2000、〖一亿银两包〗*17600、〖十亿银两包〗*1760、【财气兵器宝石召唤箱】*40、〖冰元丹（防）〗*80、〖火元丹（防）〗*80、〖雷元丹（防）〗*80、【冠军武器宝石召唤箱】',1,NULL,1,'',0,1,1),
(10009,'〖500元超丰厚魔王宝箱〗（2018）',3,NULL,'消耗品',NULL,NULL,1,0,0,0,5000,5000,5000,'超给力的魔王宝箱，仅需500元！','使用获得〖金豆〗*9000、【天元金丹】*100、5000消费积分、〖一万年蟠桃〗*500〖一亿银两包〗*4400、〖十亿银两包〗*440、【财气兵器宝石召唤箱】*10、〖冰元丹（防）〗*20、〖火元丹（防）〗*20、〖雷元丹（防）〗*20、',1,NULL,1,'',0,1,1),
(10010,'〖跨服装甲〗',6,NULL,'书籍',NULL,NULL,4,0,0,1,1000,1000,1000,'使用领悟天赋-跨服装甲。','',1,NULL,1,'',0,1,1),
(10011,'〖击晕书5〗',6,NULL,'书籍',NULL,NULL,4,0,0,3,1000,1000,1000,'使用可以将宠物技能"击晕"升至5级！','',1,NULL,1,'',0,1,1),
(10012,'〖自立门户令牌〗',6,NULL,'书籍',NULL,NULL,4,0,0,3,100,100,100,'使用后将会自立门户，解除与师傅的师徒关系。','160级以上可用！',160,NULL,1,'',0,1,1),
(10013,'〖财气兵器宝石箱(攻)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1500,1500,1500,'使用获得1500消费积分！','随机获得10~20个【财气兵器宝石（攻）】',1,NULL,1,'',0,1,1),
(10014,'〖财气兵器宝石箱(魔)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1500,1500,1500,'使用获得1500消费积分！','随机获得10~20个【财气兵器宝石（魔）】',1,NULL,1,'',0,1,1),
(10015,'〖财气兵器宝石箱(防)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1500,1500,1500,'使用获得1500消费积分！','随机获得10~20个【财气兵器宝石（防）】',1,NULL,1,'',0,1,1),
(10016,'〖财气防具宝石箱(攻)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1500,1500,1500,'使用获得1500消费积分！','随机获得10~20个【财气防具宝石（攻）】',1,NULL,1,'',0,1,1),
(10017,'〖财气防具宝石箱(魔)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1500,1500,1500,'使用获得1500消费积分！','随机获得10~20个【财气防具宝石（魔）】',1,NULL,1,'',0,1,1),
(10018,'〖财气防具宝石箱(防)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1500,1500,1500,'使用获得1500消费积分！','随机获得10~20个【财气防具宝石（防）】',1,NULL,1,'',0,1,1),
(10019,'〖冰元丹（防）〗',3,NULL,'消耗品',NULL,NULL,1,0,0,0,150,150,150,'使用可以永久提升防御元素冰+1，限用200次！','',1,200,1,'',0,1,1),
(10020,'〖火元丹（防）〗',3,NULL,'消耗品',NULL,NULL,1,0,0,0,150,150,150,'使用可以永久提升防御元素火+1，限用200次！','',1,200,1,'',0,1,1),
(10021,'〖雷元丹（防）〗',3,NULL,'消耗品',NULL,NULL,1,0,0,0,150,150,150,'使用可以永久提升防御元素雷+1，限用200次！','',1,200,1,'',0,1,1),
(10022,'〖雷元丹(防)宝箱(10)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1000,1000,1000,'使用获得1000消费积分！','获得〖雷元丹(防)〗x10！',1,NULL,1,'',0,1,1),
(10023,'〖冰元丹(防)宝箱(10)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1000,1000,1000,'使用获得1000消费积分！','获得〖冰元丹(防)〗x10！',1,NULL,1,'',0,1,1),
(10024,'〖火元丹(防)宝箱(10)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1000,1000,1000,'使用获得1000消费积分！','获得〖火元丹(防)〗x10！',1,NULL,1,'',0,1,1),
(10025,'〖雷元丹(防)宝箱(25)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,2000,2000,2000,'使用获得2000消费积分！','获得〖雷元丹(防)〗x25！',1,NULL,1,'',0,1,1),
(10026,'〖冰元丹(防)宝箱(25)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,2000,2000,2000,'使用获得2000消费积分！','获得〖冰元丹(防)〗x25！',1,NULL,1,'',0,1,1),
(10027,'〖火元丹(防)宝箱(25)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,2000,2000,2000,'使用获得2000消费积分！','获得〖火元丹(防)〗x25！',1,NULL,1,'',0,1,1),
(10028,'〖雷元丹(防)宝箱(60)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,4000,4000,4000,'使用获得4000消费积分！','获得〖雷元丹(防)〗x60！',1,NULL,1,'',0,1,1),
(10029,'〖冰元丹(防)宝箱(60)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,4000,4000,4000,'使用获得4000消费积分！','获得〖冰元丹(防)〗x60！',1,NULL,1,'',0,1,1),
(10030,'〖火元丹(防)宝箱(60)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,4000,4000,4000,'使用获得4000消费积分！','获得〖火元丹(防)〗x60！',1,NULL,1,'',0,1,1),
(10031,'〖雷元丹(防)宝箱(150)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,8000,8000,8000,'使用获得8000消费积分！','获得〖雷元丹(防)〗x150！',1,NULL,1,'',0,1,1),
(10032,'〖冰元丹(防)宝箱(150)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,8000,8000,8000,'使用获得8000消费积分！','获得〖冰元丹(防)〗x150！',1,NULL,1,'',0,1,1),
(10033,'〖火元丹(防)宝箱(150)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,8000,8000,8000,'使用获得8000消费积分！','获得〖火元丹(防)〗x150！',1,NULL,1,'',0,1,1),
(10034,'【天元金丹】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,100,100,100,'消费专属金丹！','使用永久提升HP上限1000点，魔法攻击500点，物理攻击600点，防御900点！
限用5000次！',1,5000,1,'',0,1,0),
(10035,'〖天元金丹宝箱(20)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1000,1000,1000,'使用获得1000消费积分！','获得【天元金丹】x20！',1,NULL,1,'',0,1,1),
(10036,'〖天元金丹宝箱(50)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,2000,2000,2000,'使用获得2000消费积分！','获得【天元金丹】x50！',1,NULL,1,'',0,1,1),
(10037,'〖天元金丹宝箱(150)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,5000,5000,5000,'使用获得5000消费积分！','获得【天元金丹】x150！',1,NULL,1,'',0,1,1),
(10038,'〖天元金丹宝箱(500)〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,10000,10000,10000,'使用获得10000消费积分！','获得【天元金丹】x500！',1,NULL,1,'',0,1,1),
(10039,'〖异兽丸〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1000,1000,1000,'可以将宠物进行异兽进化！','(仅限宠物专用)使用将会永久提升生命上限10万点，并开启宠物魂石修炼！(限用一次)',100,1,1,'',0,1,1),
(10040,'〖猛兽丸〗',6,NULL,'书籍',NULL,NULL,4,0,0,1,1000,1000,1000,'本道具已下线！
可以在宠物管理员处兑换为其他奖励！
可以将宠物进行猛兽进化！','(仅限宠物专用)使用将会永久附加500点独立攻击，并开启宠物魄石修炼！(限用一次)',100,1,1,'',0,1,1),
(10041,'〖灵兽丸〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,1000,1000,1000,'可以将宠物进行灵兽进化！','(仅限宠物专用)使用将会永久附加300点独立攻击，并开启宠物之灵修炼！(限用一次)',100,1,1,'',0,1,1),
(10042,'【冠军兵器宝石（血）】',2,NULL,'兵器镶物','兵器','兵器',5,1,1,1,0,0,0,'冠军专属的宝石！镶嵌在兵器上可以提升气血！','',1,NULL,1,'',0,1,0),
(10043,'【冠军防具宝石（血）】',2,NULL,'防具镶物','防具','防具',6,1,1,1,0,0,0,'冠军专属的宝石！镶嵌在防具上可以提升气血！','',1,NULL,1,'',0,1,0),
(10044,'【冠军武器宝石召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件冠军武器宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10045,'【冠军防具宝石召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件冠军防具宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10046,'【冠军宝石召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件冠军宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10047,'【财气兵器宝石Ⅴ召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件Ⅴ级财气兵器宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10048,'【财气防具宝石Ⅴ召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件Ⅴ级财气防具宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10049,'【财气宝石Ⅴ召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件Ⅴ级财气宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10050,'【财气兵器宝石召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件财气兵器宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10051,'【财气防具宝石召唤箱】',3,NULL,'消耗品',NULL,NULL,1,1,1,1,0,0,0,'使用可召唤一件财气防具宝石。（效果待补充）','',1,NULL,1,'',0,1,0),
(10052,'〖幸运福袋〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,0,0,0,'限时加赠福袋。（效果待补充）','',1,NULL,1,'',0,1,1),
(10053,'〖财神专属兑换券〗',5,NULL,'其它',NULL,NULL,8,0,0,1,0,0,0,'可在玄武门【财神专属兑换】处兑换道具。（效果待补充）','',1,NULL,1,'',0,1,1),
(10054,'〖财神专属兑换券(徽章)〗',5,NULL,'其它',NULL,NULL,8,0,0,1,0,0,0,'可在玄武门【财神专属兑换】处兑换徽章。（效果待补充）','',1,NULL,1,'',0,1,1),
(10055,'〖加持的防具宝石箱〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,0,0,0,'加持的防具宝石箱。（效果待补充）','',1,NULL,1,'',0,1,1),
(10056,'〖一万年蟠桃〗',3,NULL,'消耗品',NULL,NULL,1,0,0,1,0,0,0,'一万年蟠桃。（效果待补充）','',1,NULL,1,'',0,1,1),
(10057,'〖十亿银两包〗',5,NULL,'其它',NULL,NULL,8,0,0,1,0,0,0,'使用获得十亿银两。（效果待补充）','',1,NULL,1,'',0,1,1),
(10058,'〖开户凭证〗',5,NULL,'其它',NULL,NULL,8,0,0,1,0,0,0,'开户凭证。（效果待补充）','',1,NULL,1,'',0,1,1),
(10059,'【百步穿杨】(传说)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'可以在玄武门进行抽取升级！（效果待补充）','',1,NULL,1,'',0,1,0),
(10060,'【自然之力】(传说)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'可以在玄武门进行抽取升级！（效果待补充）','',1,NULL,1,'',0,1,0),
(10061,'【刺客克星】(传说)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'可以在玄武门进行抽取升级！（效果待补充）','',1,NULL,1,'',0,1,0),
(10062,'【麒骸骨戒】(传说)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'可以在玄武门进行抽取升级！（效果待补充）','',1,NULL,1,'',0,1,0),
(10063,'【微步之影】(传说)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'可以在玄武门进行抽取升级！（效果待补充）','',1,NULL,1,'',0,1,0),
(10064,'〖全能之王〗',5,NULL,'其它',NULL,NULL,8,0,0,1,0,0,0,'财神专属兑换道具。（效果待补充）','',1,NULL,1,'',0,1,1),
(10065,'〖破绽聚焦〗',5,NULL,'其它',NULL,NULL,8,0,0,1,0,0,0,'财神专属兑换道具。（效果待补充）','',1,NULL,1,'',0,1,1),
(10066,'【元素之皇】(史诗)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'由【元素之王】(传说)抽取而来。（效果待补充）','',1,NULL,1,'',0,1,0),
(10067,'【百发百中】(史诗)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'由【百步穿杨】(传说)抽取而来。（效果待补充）','',1,NULL,1,'',0,1,0),
(10068,'【幻影无痕】(史诗)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'由【微步之影】(传说)抽取而来。（效果待补充）','',1,NULL,1,'',0,1,0),
(10069,'【万物之灵】(史诗)',1,11,'防具-徽章',NULL,NULL,8,1,1,1,0,0,0,'由【自然之力】(传说)抽取而来。（效果待补充）','',1,NULL,1,'',0,1,0)
ON DUPLICATE KEY UPDATE name=VALUES(name), category_id=VALUES(category_id), slot_id=VALUES(slot_id), type_text=VALUES(type_text), gem_target=VALUES(gem_target), sub_type=VALUES(sub_type), trade_type=VALUES(trade_type), bind_type=VALUES(bind_type), bind=VALUES(bind), weight=VALUES(weight), bean_price=VALUES(bean_price), buy_price=VALUES(buy_price), price=VALUES(price), description=VALUES(description), extra_desc=VALUES(extra_desc), level_req=VALUES(level_req), max_use=VALUES(max_use), usable=VALUES(usable), effect_type=VALUES(effect_type), consume_on_use=VALUES(consume_on_use);

-- NPC 入口页与宣传感叹号（后 7 个常驻感叹号，不是任务 ts1/ts2）
UPDATE npc_def SET page=798, promo_icon=NULL WHERE id=1020 AND legacy_id=30015;
UPDATE npc_def SET page=799, promo_icon=NULL WHERE id=1021 AND legacy_id=30016;
UPDATE npc_def SET page=800, promo_icon=NULL WHERE id=1022 AND legacy_id=30017;
UPDATE npc_def SET page=788, promo_icon='g1570_gth' WHERE id=1023 AND legacy_id=30018;
UPDATE npc_def SET page=789, promo_icon='g1570_gth' WHERE id=1024 AND legacy_id=30019;
UPDATE npc_def SET page=794, promo_icon='g1570_gth' WHERE id=1025 AND legacy_id=30020;
UPDATE npc_def SET page=794, promo_icon='g1570_gth' WHERE id=1026 AND legacy_id=30021;
UPDATE npc_def SET page=794, promo_icon='g1570_gth' WHERE id=1027 AND legacy_id=30022;
UPDATE npc_def SET page=794, promo_icon='g1570_gth' WHERE id=1028 AND legacy_id=30023;
UPDATE npc_def SET page=794, promo_icon='g1570_gth' WHERE id=1029 AND legacy_id=30024;
UPDATE npc_def SET page=794, promo_icon='g1570_gth' WHERE id=1030 AND legacy_id=30025;

SELECT id,name FROM item_def WHERE id BETWEEN 10001 AND 10069 ORDER BY id;
SELECT id,legacy_id,name,page,promo_icon FROM npc_def WHERE id BETWEEN 1020 AND 1030;

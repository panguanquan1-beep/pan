-- 069：补全 39 级龙宫/将军府转职配置，并加入 79 级二次转职数据
-- 接在 068 之后执行。若已导入 044，本文件会 UPDATE 龙宫/将军府 39 行（enabled/文案/加成），不改方寸山 39 实录文案。
-- MySQL 5.6；可重复执行（INSERT ... ON DUPLICATE KEY UPDATE / UPDATE）
USE `hxxy`;
SET NAMES utf8mb4;

-- 1) 补全 39 级龙宫 / 将军府（加成与方寸山相同，推理；文案套方寸山模板，标题用「到」）
UPDATE zhuanzhi_def SET
  master_name='紫云公主',
  chengwei='提督',
  bonus_hp=936, bonus_atk=381, bonus_def=97, bonus_matk=270,
  enabled=1,
  start_text='【到长安城天监台与袁天罡说话】紫云公主：{name}近来可有偷懒？{name}：弟子不敢，习武锻炼徒儿时刻也不曾松懈！紫云公主:你现如今也修行这么久了，也该是看看你修行成果的时候了！我已经请了袁天罡先生来考验，你去找他吧！{name}：徒儿领命！',
  done_text='紫云公主：你的表现袁天师已经告诉我了！现在擢升你为龙宫提督！{name}：谢谢师傅'
WHERE mp=2 AND zz=1;

UPDATE zhuanzhi_def SET
  master_name='秦安',
  chengwei='校尉',
  bonus_hp=936, bonus_atk=381, bonus_def=97, bonus_matk=270,
  enabled=1,
  start_text='【到长安城天监台与袁天罡说话】秦安：{name}近来可有偷懒？{name}：弟子不敢，习武锻炼徒儿时刻也不曾松懈！秦安:你现如今也修行这么久了，也该是看看你修行成果的时候了！我已经请了袁天罡先生来考验，你去找他吧！{name}：徒儿领命！',
  done_text='秦安：你的表现袁天师已经告诉我了！现在擢升你为将军府校尉！{name}：谢谢师傅'
WHERE mp=1 AND zz=1;

-- 2) 79 级二次转职配置（zz=2）。加成取龙宫实录差值，三门派同用。
INSERT INTO zhuanzhi_def (mp,zz,min_level,master_npc,master_dtx,master_dty,go_label,master_name,chengwei,bonus_hp,bonus_atk,bonus_def,bonus_matk,start_text,done_text,enabled) VALUES
 (4,2,79,1326,10,3,'去讲经堂','云阳真人','真人',0,1619,321,1335,
  '【去东营房与程咬金说话】云阳真人:你如果想提升自己的话，就去找长安的程咬金吧！',
  '云阳真人:我已经收到了咬金给我的信，我现在正式宣布祖师对你的任命:册封{name}为方寸山真人！
等级解封至99级！
基础属性提升！
可以阵营区域兑换新的师门技能书！',1),
 (1,2,79,1241,1,140,'去将军府','秦琼','小将军',0,1619,321,1335,
  '【去东营房与程咬金说话】秦琼:你如果想提升自己的话，就去找长安的程咬金吧！',
  '秦琼:我已经收到了咬金给我的信，我现在正式宣布唐王对你的任命:册封{name}为将军府小将军！
等级解封至99级！
基础属性提升！
可以阵营区域兑换新的师门技能书！',1),
 (2,2,79,1298,324,0,'去龙宫正厅','鲸无敌','小龙神',0,1619,321,1335,
  '【去东营房与程咬金说话】鲸无敌:你如果想提升自己的话，就去找长安的程咬金吧！',
  '鲸无敌:我已经收到了咬金给我的信，我现在正式宣布龙王爷对你的任命:册封{name}为龙宫小龙神！
等级解封至99级！
基础属性提升！
可以阵营区域兑换新的师门技能书！',1)
ON DUPLICATE KEY UPDATE
  min_level=VALUES(min_level), master_npc=VALUES(master_npc),
  master_dtx=VALUES(master_dtx), master_dty=VALUES(master_dty),
  go_label=VALUES(go_label), master_name=VALUES(master_name),
  chengwei=VALUES(chengwei), bonus_hp=VALUES(bonus_hp), bonus_atk=VALUES(bonus_atk),
  bonus_def=VALUES(bonus_def), bonus_matk=VALUES(bonus_matk),
  start_text=VALUES(start_text), done_text=VALUES(done_text), enabled=VALUES(enabled);

-- 3) 任务条目（只用于「我的任务」列表；进度由 Zhuanzhi79 管，min_level=9999 不进可接列表）
INSERT INTO quest_def (id,kind,name,min_level,giver_npc,descr,goal_type,goal_qty,in_menu)
VALUES (1111,'转职','一路向西',9999,NULL,'','none',1,0)
ON DUPLICATE KEY UPDATE kind='转职',name='一路向西',min_level=9999,giver_npc=NULL,in_menu=0;

-- 4) 物品：【冰晶】绑定不可交易；〆冰晶包〇可交易，使用得【冰晶】x2（数量为推理）
INSERT INTO item_def (id,name,category_id,type_text,description,weight,price,bind,bind_type,can_sell,usable,effect_type,use_effect,trade_type) VALUES
 (9805,'【冰晶】',4,'任务','用于镇压怨气的冰晶。绑定，不可交易。',1,0,1,1,0,0,'','',7),
 (9806,'〆冰晶包〇',5,'其它','打开后得到【冰晶】x2。可在商城-副本材料用金豆兑换。',1,0,0,0,1,1,'gift','{"items":"9805:2"}',8)
ON DUPLICATE KEY UPDATE name=VALUES(name),category_id=VALUES(category_id),type_text=VALUES(type_text),description=VALUES(description),
  bind=VALUES(bind),bind_type=VALUES(bind_type),can_sell=VALUES(can_sell),usable=VALUES(usable),
  effect_type=VALUES(effect_type),use_effect=VALUES(use_effect),trade_type=VALUES(trade_type);

-- 5) 三只梦魇（HP、经验为实录；攻防为估计值，参考服不显示）。开战对白写入 talk，遇怪页说话人为【梦魇】。
INSERT INTO monster_def (id,name,lv,hp,maxhp,mp,maxmp,atk,matk,def,mdef,ice_atk,fire_atk,thunder_atk,ice_def,fire_def,thunder_def,talk,exp) VALUES
 (90032,'【梦魇(雷)】',79,150627,150627,0,0,4000,4000,800,800,3,3,10,3,3,10,'这儿都被你找到了，那你就去送死吧！',9886),
 (90033,'【梦魇(火)】',79,150627,150627,0,0,4000,4000,800,800,3,10,3,3,10,3,'竟然被你找到了，那就只有将你永久沉睡了！',9886),
 (90034,'【梦魇(冰)】',79,150627,150627,0,0,4000,4000,800,800,10,3,3,10,3,3,'看来我也没什么话好说了！',9886)
ON DUPLICATE KEY UPDATE name=VALUES(name),lv=VALUES(lv),hp=VALUES(hp),maxhp=VALUES(maxhp),exp=VALUES(exp),talk=VALUES(talk);

-- 6) 梦魇战斗入口（page=10，legacy_id=怪物编号）。npc_def.id 从现有最大 1581 之后取，避开 1440-1445 及主线 1450-1581。
INSERT INTO npc_def (id,legacy_id,name,page,color,talk) VALUES
 (1582,90032,'【梦魇(雷)】',10,'blue',NULL),
 (1583,90033,'【梦魇】(火)',10,'blue',NULL),
 (1584,90034,'【梦魇】(冰)',10,'blue',NULL)
ON DUPLICATE KEY UPDATE legacy_id=VALUES(legacy_id),name=VALUES(name),page=VALUES(page);

-- 7) 月宫摆放（显示与否由 Zhuanzhi79::hidden 按阶段决定）。seq 负数排在原有 NPC 前面。
-- 月宫休息室 (301,7)：【梦魇(雷)】；卧云轩 (301,15)：【梦魇】(火)
-- 两处已有 npc_def 1215（legacy 30162）筋斗云~东营房（免费），点击由 Zhuanzhi79 传送到 (1,81)
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES
 (301,7,-1,1582,'below_img'),
 (301,15,-1,1583,'below_img')
ON DUPLICATE KEY UPDATE npc_id=VALUES(npc_id);

-- 8) 程咬金介绍（菜单与口头禅由 Zhuanzhi79::renderNpcMenu 输出，保证顺序在介绍之后、口头禅之前）
UPDATE npc_info SET descr='开国大将，从梦中学来威猛无比的宣花三斧。' WHERE id=30104 AND (descr IS NULL OR descr='' OR descr='开国大将，从梦中学来威猛无比的宣花三斧。');

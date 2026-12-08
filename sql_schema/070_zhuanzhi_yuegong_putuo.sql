-- 070：月宫、普陀山补 39 / 79 转职。加成与方寸山、龙宫、将军府相同。
-- 师傅用门派里已有的人：月宫长思馆嫦娥、普陀山潮音洞观音菩萨。
-- 线上由 Zhuanzhi39::ensureExtra 写入，gx 不导入本文件。可重复执行。
USE `hxxy`;
SET NAMES utf8mb4;

INSERT INTO zhuanzhi_def (mp,zz,min_level,master_npc,master_dtx,master_dty,go_label,master_name,chengwei,bonus_hp,bonus_atk,bonus_def,bonus_matk,start_text,done_text,enabled) VALUES
(3,1,39,1231,301,16,'去长思馆','嫦娥','玉女',936,381,97,270,
 '【到长安城天监台与袁天罡说话】嫦娥：{name}近来可有偷懒？{name}：弟子不敢，习武锻炼徒儿时刻也不曾松懈！嫦娥:你现如今也修行这么久了，也该是看看你修行成果的时候了！我已经请了袁天罡先生来考验，你去找他吧！{name}：徒儿领命！',
 '嫦娥：你的表现袁天师已经告诉我了！现在擢升你为月宫玉女！{name}：谢谢师傅',1),
(5,1,39,1253,13,3,'去潮音洞','观音菩萨','行者',936,381,97,270,
 '【到长安城天监台与袁天罡说话】观音菩萨：{name}近来可有偷懒？{name}：弟子不敢，习武锻炼徒儿时刻也不曾松懈！观音菩萨:你现如今也修行这么久了，也该是看看你修行成果的时候了！我已经请了袁天罡先生来考验，你去找他吧！{name}：徒儿领命！',
 '观音菩萨：你的表现袁天师已经告诉我了！现在擢升你为普陀山行者！{name}：谢谢师傅',1),
(3,2,79,1231,301,16,'去长思馆','嫦娥','仙女',0,1619,321,1335,
 '【去东营房与程咬金说话】嫦娥:你如果想提升自己的话，就去找长安的程咬金吧！',
 '嫦娥:我已经收到了咬金给我的信，我现在正式宣布西王母对你的任命:册封{name}为月宫仙女！\n等级解封至99级！\n基础属性提升！\n可以阵营区域兑换新的师门技能书！',1),
(5,2,79,1253,13,3,'去潮音洞','观音菩萨','尊者',0,1619,321,1335,
 '【去东营房与程咬金说话】观音菩萨:你如果想提升自己的话，就去找长安的程咬金吧！',
 '观音菩萨:我已经收到了咬金给我的信，我现在正式宣布菩萨对你的任命:册封{name}为普陀山尊者！\n等级解封至99级！\n基础属性提升！\n可以阵营区域兑换新的师门技能书！',1)
ON DUPLICATE KEY UPDATE
  min_level=VALUES(min_level), master_npc=VALUES(master_npc),
  master_dtx=VALUES(master_dtx), master_dty=VALUES(master_dty),
  go_label=VALUES(go_label), master_name=VALUES(master_name),
  chengwei=VALUES(chengwei), bonus_hp=VALUES(bonus_hp), bonus_atk=VALUES(bonus_atk),
  bonus_def=VALUES(bonus_def), bonus_matk=VALUES(bonus_matk),
  start_text=VALUES(start_text), done_text=VALUES(done_text), enabled=VALUES(enabled);

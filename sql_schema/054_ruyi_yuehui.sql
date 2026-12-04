-- 054：如意回馈中心（每月回馈礼包物品 + 副本扫荡令 + 夫妻心法升级券）
-- 可重复导入，需在 053 之后导入。
-- 已有物品直接复用：【万能果】35、【魔化石】36、【强化精魄】9301、【万能仙果】9317。
-- 本文件只入库截图/参考服原名与括号，效果留空，不编造使用效果。
SET NAMES utf8mb4;
USE `hxxy`;

INSERT INTO item_def
  (id,name,category_id,type_text,description,bind,bind_type,trade_type,weight,stackable,usable,consume_on_use,effect_type,can_sell)
VALUES
 (10070,'【1万修炼经验卷轴】',1,'书卷','',1,1,8,1,1,1,0,'',0),
 (10071,'【一万夫妻声望卷轴】',1,'书卷','',1,1,8,1,1,1,0,'',0),
 (10072,'【1万法宝经验卷轴】',1,'书卷','',1,1,8,1,1,1,0,'',0),
 (10073,'【幸运秘药】',5,'丹药','',1,1,8,1,1,1,0,'',0),
 (10074,'〖醉子鸡〗',5,'丹药','',0,0,1,1,1,1,0,'',1),
 (10075,'〖锻造的兵器宝石箱〗',8,'宝箱','',0,0,1,1,1,1,0,'',1),
 (10076,'〖锻造的防具宝石箱〗',8,'宝箱','',0,0,1,1,1,1,0,'',1),
 (10077,'〖极品仓库扩容卷〗',1,'书卷','',0,0,1,1,1,1,0,'',1),
 (10078,'〖站岗符〗',1,'书卷','',0,0,1,1,1,1,0,'',1),
 (10079,'【副本扫荡令】',1,'书卷','',1,1,8,1,1,1,0,'',0),
 (10080,'【夫妻心法升级券】',1,'书卷','',1,1,8,1,1,1,0,'',0)
ON DUPLICATE KEY UPDATE
  name=VALUES(name),
  category_id=VALUES(category_id),
  type_text=VALUES(type_text),
  bind=VALUES(bind),
  bind_type=VALUES(bind_type),
  trade_type=VALUES(trade_type),
  can_sell=VALUES(can_sell);


SELECT id,name,bind,effect_type,usable FROM item_def WHERE id BETWEEN 10070 AND 10080 OR id IN (35,36,9301,9317) ORDER BY id;

-- 078：站岗符新规则（书籍、负重0、孔方兄10万银两；4张自动召唤4名金甲神）
-- 以及 VIP≥3 通过系统消息发放【至臻·站岗灵符】。
-- 可重复导入。请在 phpMyAdmin 里先点开游戏所用数据库再导入；若库名不是 hxxy，请改掉 USE。
-- 重要：item_def.id=11498 当前是【50万夫妻声望】，不能覆盖；本文件使用空闲 id=11517。
SET NAMES utf8mb4;
USE `hxxy`;

-- 〖站岗符〗：道具类别书籍，负重 0，使用召唤一名金甲神；背包>=4张登录自动召唤4名。
UPDATE item_def
SET
  name='〖站岗符〗',
  category_id=6,
  type_text='书籍',
  description='道具类别：书籍。未与玩家组队时可使用，召唤一名金甲神为自己组队站岗。背包中至少有4张时，每次登录自动召唤4名金甲神。每名金甲神提供物攻+13%、魔攻+13%、防御+10%加成。',
  extra_desc='负重0。可在三联书店老板孔方兄（书符）处购买，单价10万银两。VIP等级≥3可获赠【至臻·站岗灵符】，使用后组队加成翻倍。',
  weight=0,
  price=100000,
  buy_price=100000,
  bind=0,
  bind_type=0,
  trade_type=1,
  stackable=1,
  max_stack=999999,
  usable=1,
  consume_on_use=1,
  effect_type='guard_token',
  use_effect='',
  batch_use=0,
  max_use=NULL,
  daily_max=0,
  can_sell=0,
  can_drop=1,
  enabled=1,
  level_req=1,
  use_message='召唤一名金甲神站岗'
WHERE id=10078;

-- 【至臻·站岗灵符】：不可交易、拾取绑定、只能使用一次；使用后每名金甲神加成翻倍。
INSERT INTO item_def
  (id,name,color,category_id,type_text,description,extra_desc,bind,bind_type,trade_type,
   weight,price,buy_price,stackable,max_stack,usable,consume_on_use,effect_type,max_use,
   daily_max,can_sell,can_drop,enabled,level_req,use_message)
VALUES
  (11517,'【至臻·站岗灵符】','red',6,'书籍',
   'VIP等级≥3专属。使用后金甲神组队加成翻倍，每个金甲神由物攻/魔攻+13%、防御+10%提升为+26%/+26%/+20%。不可交易，只能使用一次。',
   '仅限VIP等级≥3玩家通过系统消息获得。使用后消耗，效果永久生效。',
   1,1,8,0,0,0,1,999999,1,1,'guard_token_zhizhen',1,0,0,0,1,1,'使用后金甲神组队加成翻倍')
ON DUPLICATE KEY UPDATE
  name=VALUES(name),color=VALUES(color),category_id=VALUES(category_id),type_text=VALUES(type_text),
  description=VALUES(description),extra_desc=VALUES(extra_desc),bind=VALUES(bind),bind_type=VALUES(bind_type),
  trade_type=VALUES(trade_type),weight=VALUES(weight),price=VALUES(price),buy_price=VALUES(buy_price),
  stackable=VALUES(stackable),max_stack=VALUES(max_stack),usable=VALUES(usable),consume_on_use=VALUES(consume_on_use),
  effect_type=VALUES(effect_type),max_use=VALUES(max_use),daily_max=VALUES(daily_max),can_sell=VALUES(can_sell),
  can_drop=VALUES(can_drop),enabled=VALUES(enabled),level_req=VALUES(level_req),use_message=VALUES(use_message);

-- 孔方兄（旧商店 shop_id=1）：站岗符 10万银两。
INSERT INTO npc_shop (shop_id,item_id,price,sort)
VALUES (1,10078,100000,41)
ON DUPLICATE KEY UPDATE price=VALUES(price),sort=VALUES(sort);

-- 053：玄武门宝箱接入（消费积分 / 每日开宝箱统计 / 箱内物品发放）（可重复导入，需在 052 之后导入）
-- 复用源码已有接口：物品效果 effect_type='gift' + use_effect(JSON)
--   items       箱内物品「id:数量」，数量可写「最少-最多」随机
--   ruyi_points 消费积分（即如意积分/回馈积分，如意回馈中心显示）
--   daily_amount 每日开宝箱统计（按宝箱元值累加，【每日开宝箱额外礼】按此领取，北京时间每日重置）
--   pick        召唤箱：候选物品中随机得到 1 件
-- 箱内物品本身没有效果的（天元金丹、元丹、蟠桃、十亿银两包、开户凭证等）只发到背包，效果后续再补。
SET NAMES utf8mb4;
USE `hxxy`;

-- 购买类宝箱：发物品 + 消费积分 + 每日开宝箱统计（统计值=积分/10，即人民币元值）
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:600000","ruyi_points":100000,"daily_amount":10000}' WHERE id=10001;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:270000,10034:2000,9302:500,10044:10,10045:10","ruyi_points":100000,"daily_amount":10000}' WHERE id=10002;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:225000,10057:30000,10034:4000,10058:1,10044:10,10045:10","ruyi_points":100000,"daily_amount":10000}' WHERE id=10003;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:600,10034:20,10056:100,9307:880,10057:88,10050:2","ruyi_points":1000,"daily_amount":100}' WHERE id=10004;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:114000,10034:1000,10044:10","ruyi_points":50000,"daily_amount":5000}' WHERE id=10005;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:90000,10034:1000,10056:5000,9307:44000,10057:4400,10050:100,10019:200,10020:200,10021:200,10044:10","ruyi_points":50000,"daily_amount":5000}' WHERE id=10006;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:45000,10034:400,10044:1","ruyi_points":20000,"daily_amount":2000}' WHERE id=10007;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:36000,10034:400,10056:2000,9307:17600,10057:1760,10050:40,10019:80,10020:80,10021:80,10044:1","ruyi_points":20000,"daily_amount":2000}' WHERE id=10008;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9322:9000,10034:100,10056:500,9307:4400,10057:440,10050:10,10019:20,10020:20,10021:20","ruyi_points":5000,"daily_amount":500}' WHERE id=10009;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9552:10-20","ruyi_points":1500,"daily_amount":150}' WHERE id=10013;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9562:10-20","ruyi_points":1500,"daily_amount":150}' WHERE id=10014;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9557:10-20","ruyi_points":1500,"daily_amount":150}' WHERE id=10015;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9523:10-20","ruyi_points":1500,"daily_amount":150}' WHERE id=10016;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9533:10-20","ruyi_points":1500,"daily_amount":150}' WHERE id=10017;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"9528:10-20","ruyi_points":1500,"daily_amount":150}' WHERE id=10018;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10021:10","ruyi_points":1000,"daily_amount":100}' WHERE id=10022;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10019:10","ruyi_points":1000,"daily_amount":100}' WHERE id=10023;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10020:10","ruyi_points":1000,"daily_amount":100}' WHERE id=10024;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10021:25","ruyi_points":2000,"daily_amount":200}' WHERE id=10025;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10019:25","ruyi_points":2000,"daily_amount":200}' WHERE id=10026;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10020:25","ruyi_points":2000,"daily_amount":200}' WHERE id=10027;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10021:60","ruyi_points":4000,"daily_amount":400}' WHERE id=10028;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10019:60","ruyi_points":4000,"daily_amount":400}' WHERE id=10029;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10020:60","ruyi_points":4000,"daily_amount":400}' WHERE id=10030;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10021:150","ruyi_points":8000,"daily_amount":800}' WHERE id=10031;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10019:150","ruyi_points":8000,"daily_amount":800}' WHERE id=10032;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10020:150","ruyi_points":8000,"daily_amount":800}' WHERE id=10033;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10034:20","ruyi_points":1000,"daily_amount":100}' WHERE id=10035;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10034:50","ruyi_points":2000,"daily_amount":200}' WHERE id=10036;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10034:150","ruyi_points":5000,"daily_amount":500}' WHERE id=10037;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"items":"10034:500","ruyi_points":10000,"daily_amount":1000}' WHERE id=10038;

-- 召唤箱（魔王宝箱内附带/兑换所得）：随机召唤同类宝石 1 颗，不计消费积分与每日统计
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9575,9576,9577,10042"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10044;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9578,9579,9580,10043"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10045;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9575,9576,9577,10042,9578,9579,9580,10043"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10046;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9556,9561,9566"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10047;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9527,9532,9537"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10048;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9556,9561,9566,9527,9532,9537"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10049;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9552,9557,9562"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10050;
UPDATE item_def SET usable=1, effect_type='gift', consume_on_use=1, use_effect='{"pick":"9523,9528,9533"}', description=REPLACE(description,'（效果待补充）','') WHERE id=10051;

SELECT id,name,effect_type,use_effect FROM item_def WHERE id BETWEEN 10001 AND 10069 AND effect_type='gift' ORDER BY id;

-- 停用无徽章的〖财神专属兑换券〗（10053）。兑换与抽取只使用〖财神专属兑换券(徽章)〗（10054）。
UPDATE item_def
SET enabled=0, usable=0, consume_on_use=0, effect_type='', use_effect=NULL,
    description='已停用。玄武门【财神专属兑换】请使用〖财神专属兑换券(徽章)〗。'
WHERE id=10053;

-- 已发出的 10053 转为 10054（同位置已有则合并数量）
UPDATE player_item a
INNER JOIN player_item b
  ON a.player_id=b.player_id AND a.location=b.location AND a.item_id=10053 AND b.item_id=10054
SET b.qty=b.qty+a.qty;
DELETE a FROM player_item a
INNER JOIN player_item b
  ON a.player_id=b.player_id AND a.location=b.location AND a.item_id=10053 AND b.item_id=10054;
UPDATE player_item SET item_id=10054 WHERE item_id=10053;

UPDATE item_def SET description='可在玄武门【财神专属兑换】处兑换道具。' WHERE id=10054;

SELECT id,name,enabled,usable,description FROM item_def WHERE id IN (10053,10054);

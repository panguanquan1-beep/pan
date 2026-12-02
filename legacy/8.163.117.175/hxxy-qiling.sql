-- hxxy-qiling.sql  囚灵无日峰 五只 Boss 的 monster_def（只导入 hxxy）
-- 生成：2026-11-23 Asia/Shanghai。属性全部照官方「查看」页（raw 10472/10750/10872/11042/11068）。
-- 可重复执行：INSERT 用 WHERE NOT EXISTS；UPDATE 带 id + name，名称对不上的行不会被改。
-- 新 id：90182【黑神鸟】、90183【蛮骨沙魂】、90184【黑麒将军】。90158【血牙】、90159【黄沙领主】是 align-4 已建的行（黄沙领主原先体力 1、攻防 0）。
-- 经验列不改（官方战斗页的 经验+153640 记为本号加成，不是怪物属性）。地图不用改：迷雾层/五区整格由 PHP 生成。
USE hxxy;
SET NAMES utf8mb4;

-- 0. 先看：这 5 个 id 如有一行名字不是下面的 Boss，停下来别执行后面
SELECT id, name FROM monster_def WHERE id IN (90158, 90159, 90182, 90183, 90184) ORDER BY id;

INSERT INTO monster_def (id, name, lv, hp, maxhp, atk, def, matk, exp, talk)
SELECT 90182, '【黑神鸟】', 2300, 318957669, 318957669, 4816560, 854370, 3450, 0, NULL
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM monster_def WHERE id=90182);
INSERT INTO monster_def (id, name, lv, hp, maxhp, atk, def, matk, exp, talk)
SELECT 90183, '【蛮骨沙魂】', 2300, 318957669, 318957669, 4816560, 854370, 3450, 0, NULL
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM monster_def WHERE id=90183);
INSERT INTO monster_def (id, name, lv, hp, maxhp, atk, def, matk, exp, talk)
SELECT 90184, '【黑麒将军】', 2300, 1918957669, 1918957669, 5416560, 1054370, 3450, 0, NULL
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM monster_def WHERE id=90184);

-- 查看页：等级 / 体力 / 攻击 / 防御 / 魔攻 / 独立攻击 0 / 独立防御 0 / 自愈量
UPDATE monster_def SET lv=2300, hp=318957669, maxhp=318957669, atk_min=5404370, atk=5416560, def_min=703910, `def`=704370, matk_min=2070, matk=3450, self_heal=3913518, ind_atk=0, ind_def=0 WHERE id=90159 AND name='【黄沙领主】';
UPDATE monster_def SET lv=2300, hp=318957669, maxhp=318957669, atk_min=4804370, atk=4816560, def_min=853910, `def`=854370, matk_min=2070, matk=3450, self_heal=3918986, ind_atk=0, ind_def=0 WHERE id=90182 AND name='【黑神鸟】';
UPDATE monster_def SET lv=2300, hp=318957669, maxhp=318957669, atk_min=5704370, atk=5716560, def_min=63910, `def`=64370, matk_min=2070, matk=3450, self_heal=3890190, ind_atk=0, ind_def=0 WHERE id=90158 AND name='【血牙】';
UPDATE monster_def SET lv=2300, hp=318957669, maxhp=318957669, atk_min=4804370, atk=4816560, def_min=853910, `def`=854370, matk_min=2070, matk=3450, self_heal=3918986, ind_atk=0, ind_def=0 WHERE id=90183 AND name='【蛮骨沙魂】';
UPDATE monster_def SET lv=2300, hp=1918957669, maxhp=1918957669, atk_min=5404370, atk=5416560, def_min=1053910, `def`=1054370, matk_min=2070, matk=3450, self_heal=25796276, ind_atk=0, ind_def=0 WHERE id=90184 AND name='【黑麒将军】';

-- 1. 核对：应正好 5 行，名字、体力对得上
SELECT id, name, lv, hp, atk_min, atk, def_min, `def`, matk_min, matk, self_heal, ind_atk, ind_def FROM monster_def WHERE id IN (90158, 90159, 90182, 90183, 90184) ORDER BY id;
-- 2. 掉落/领奖用到的物品名都要能查到（应 10 行）
SELECT id, name FROM item_def WHERE name IN ('〖蓝玫瑰〗','〖白玫瑰〗','〖蕴神丹〗','【1万法宝经验卷轴】','【暴戾符文】','〖5万法宝经验卷轴〗','〖10万法宝经验卷轴〗','【仙灵丹】','【黑麒将军战利品】','【加持的防具宝石箱】') ORDER BY id;

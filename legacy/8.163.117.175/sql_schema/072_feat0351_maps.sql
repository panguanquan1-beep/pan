-- 072：洞天福地 / 轮回幻境 / 武财神试炼地图与可打怪物。可重复导入。请在 070 之后导入。
SET NAMES utf8mb4;
USE `hxxy`;

INSERT INTO map_zone (dtx, map_key, name) VALUES
 (93,'dtfd','洞天福地'),
 (94,'lunhui','轮回幻境'),
 (95,'wcs','武财神试炼场')
ON DUPLICATE KEY UPDATE map_key=VALUES(map_key), name=VALUES(name);

-- 洞天福地 1-6
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES
 (93,0,'洞天福地第一层','洞天福地的第一层，铜钱小妖在此出没。',NULL,NULL),
 (93,1,'洞天福地第二层','洞天福地的第二层，金钱小妖在此出没。',NULL,NULL),
 (93,2,'洞天福地第三层','洞天福地的第三层，铜钱小妖更为凶猛。',NULL,NULL),
 (93,3,'洞天福地第四层','洞天福地的第四层，金钱小妖更为凶猛。',NULL,NULL),
 (93,4,'洞天福地第五层','洞天福地的第五层，小妖成群结队。',NULL,NULL),
 (93,5,'洞天福地第六层','洞天福地的第六层，接近通天之处。',NULL,NULL)
ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);

DELETE FROM map_exit WHERE dtx=93;
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES
 (93,0,'down','洞天福地第二层','下:洞天福地第二层',0,93,1),
 (93,1,'up','洞天福地第一层','上:洞天福地第一层',0,93,0),
 (93,1,'down','洞天福地第三层','下:洞天福地第三层',1,93,2),
 (93,2,'up','洞天福地第二层','上:洞天福地第二层',0,93,1),
 (93,2,'down','洞天福地第四层','下:洞天福地第四层',1,93,3),
 (93,3,'up','洞天福地第三层','上:洞天福地第三层',0,93,2),
 (93,3,'down','洞天福地第五层','下:洞天福地第五层',1,93,4),
 (93,4,'up','洞天福地第四层','上:洞天福地第四层',0,93,3),
 (93,4,'down','洞天福地第六层','下:洞天福地第六层',1,93,5),
 (93,5,'up','洞天福地第五层','上:洞天福地第五层',0,93,4);

INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES
 (94,0,'轮回幻境第一世','轮回三世，笑看今生。这里是轮回幻境的第一世。',NULL,NULL),
 (94,1,'轮回幻境第二世','轮回三世，笑看今生。这里是轮回幻境的第二世。',NULL,NULL),
 (94,2,'轮回幻境第三世','轮回三世，笑看今生。这里是轮回幻境的第三世。',NULL,NULL)
ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
DELETE FROM map_exit WHERE dtx=94;
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES
 (94,0,'down','轮回幻境第二世','下:轮回幻境第二世',0,94,1),
 (94,1,'up','轮回幻境第一世','上:轮回幻境第一世',0,94,0),
 (94,1,'down','轮回幻境第三世','下:轮回幻境第三世',1,94,2),
 (94,2,'up','轮回幻境第二世','上:轮回幻境第二世',0,94,1);

INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,0,'武财神试炼场第1层','武财神的试炼场第1层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,1,'武财神试炼场第2层','武财神的试炼场第2层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,2,'武财神试炼场第3层','武财神的试炼场第3层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,3,'武财神试炼场第4层','武财神的试炼场第4层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,4,'武财神试炼场第5层','武财神的试炼场第5层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,5,'武财神试炼场第6层','武财神的试炼场第6层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,6,'武财神试炼场第7层','武财神的试炼场第7层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,7,'武财神试炼场第8层','武财神的试炼场第8层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,8,'武财神试炼场第9层','武财神的试炼场第9层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (95,9,'武财神试炼场第10层','武财神的试炼场第10层。',NULL,NULL) ON DUPLICATE KEY UPDATE name=VALUES(name), descr=VALUES(descr);
DELETE FROM map_exit WHERE dtx=95;
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,0,'down','武财神试炼场第2层','下:武财神试炼场第2层',1,95,1);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,1,'up','武财神试炼场第1层','上:武财神试炼场第1层',0,95,0);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,1,'down','武财神试炼场第3层','下:武财神试炼场第3层',1,95,2);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,2,'up','武财神试炼场第2层','上:武财神试炼场第2层',0,95,1);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,2,'down','武财神试炼场第4层','下:武财神试炼场第4层',1,95,3);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,3,'up','武财神试炼场第3层','上:武财神试炼场第3层',0,95,2);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,3,'down','武财神试炼场第5层','下:武财神试炼场第5层',1,95,4);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,4,'up','武财神试炼场第4层','上:武财神试炼场第4层',0,95,3);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,4,'down','武财神试炼场第6层','下:武财神试炼场第6层',1,95,5);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,5,'up','武财神试炼场第5层','上:武财神试炼场第5层',0,95,4);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,5,'down','武财神试炼场第7层','下:武财神试炼场第7层',1,95,6);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,6,'up','武财神试炼场第6层','上:武财神试炼场第6层',0,95,5);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,6,'down','武财神试炼场第8层','下:武财神试炼场第8层',1,95,7);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,7,'up','武财神试炼场第7层','上:武财神试炼场第7层',0,95,6);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,7,'down','武财神试炼场第9层','下:武财神试炼场第9层',1,95,8);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,8,'up','武财神试炼场第8层','上:武财神试炼场第8层',0,95,7);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,8,'down','武财神试炼场第10层','下:武财神试炼场第10层',1,95,9);
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (95,9,'up','武财神试炼场第9层','上:武财神试炼场第9层',0,95,8);

-- 怪物定义 + npc
DROP PROCEDURE IF EXISTS feat0351_mon;
DELIMITER $$
CREATE PROCEDURE feat0351_mon(IN p_id INT, IN p_name VARCHAR(64), IN p_lv INT, IN p_hp BIGINT, IN p_exp BIGINT)
BEGIN
  INSERT INTO monster_def (id,name,lv,hp,maxhp,mp,maxmp,atk,matk,def,mdef,ice_atk,fire_atk,thunder_atk,ice_def,fire_def,thunder_def,talk,exp)
  VALUES (p_id,p_name,p_lv,p_hp,p_hp,100,100, p_lv*20, p_lv*10, p_lv*10, p_lv*10, 0,0,0,0,0,0, '哪里来的冒险者？', p_exp)
  ON DUPLICATE KEY UPDATE name=VALUES(name), lv=VALUES(lv), hp=VALUES(hp), maxhp=VALUES(maxhp), exp=VALUES(exp);
  INSERT INTO npc_def (id,legacy_id,name,page,color) VALUES (p_id,p_id,p_name,10,'red')
  ON DUPLICATE KEY UPDATE legacy_id=VALUES(legacy_id), name=VALUES(name), page=10;
  INSERT INTO npc_info (id,name,descr,can_attack,task_include) VALUES (p_id,p_name,'',1,NULL)
  ON DUPLICATE KEY UPDATE name=VALUES(name), can_attack=1;
END$$
DELIMITER ;

CALL feat0351_mon(31101,'铜钱小妖',40,8000,800);
CALL feat0351_mon(31102,'金钱小妖',50,12000,1200);
CALL feat0351_mon(31111,'轮回阴魂',100,30000,5000);
CALL feat0351_mon(31112,'轮回煞气',110,40000,6000);
CALL feat0351_mon(31113,'轮回魔影',120,50000,8000);
CALL feat0351_mon(31120,'武财神',40,15000,2000);
CALL feat0351_mon(31121,'武财神',48,23000,2800);
CALL feat0351_mon(31122,'武财神',56,31000,3600);
CALL feat0351_mon(31123,'武财神',64,39000,4400);
CALL feat0351_mon(31124,'武财神',72,47000,5200);
CALL feat0351_mon(31125,'武财神',80,55000,6000);
CALL feat0351_mon(31126,'武财神',88,63000,6800);
CALL feat0351_mon(31127,'武财神',96,71000,7600);
CALL feat0351_mon(31128,'武财神',104,79000,8400);
CALL feat0351_mon(31129,'武财神',112,87000,9200);

CALL feat0351_mon(30291,'土狗',15,1200,150);
CALL feat0351_mon(30290,'【野狼王】',25,8000,2000);
CALL feat0351_mon(30294,'【山猪王】',25,8000,2000);
CALL feat0351_mon(30272,'【五彩神鹿】',80,30000,8000);
CALL feat0351_mon(31130,'【千面塔妖】',50,20000,4000);
CALL feat0351_mon(31131,'【兵马大元帅】',70,28000,6000);
CALL feat0351_mon(31132,'【冰雪妖姬】',80,30000,7000);
CALL feat0351_mon(31133,'【紫竹妖王】',75,28000,6500);
-- 已有 野兔/野狼/山猪/大螃蟹/双头海龙 不改属性
INSERT INTO monster_def (id,name,lv,hp,maxhp,exp) 
SELECT 363,'野兔',15,1200,1200,150 FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM monster_def WHERE id=363);
INSERT INTO monster_def (id,name,lv,hp,maxhp,exp)
SELECT 364,'野狼',15,1200,1200,150 FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM monster_def WHERE id=364);
INSERT INTO monster_def (id,name,lv,hp,maxhp,exp)
SELECT 365,'山猪',15,1200,1200,150 FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM monster_def WHERE id=365);
INSERT INTO monster_def (id,name,lv,hp,maxhp,exp)
SELECT 445,'【大螃蟹】',10,1652,1652,400 FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM monster_def WHERE id=445);
INSERT INTO monster_def (id,name,lv,hp,maxhp,exp)
SELECT 348,'【双头海龙】',60,8500,8500,88888 FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM monster_def WHERE id=348);

DROP PROCEDURE IF EXISTS feat0351_mon;

-- 地图放怪
DELETE FROM map_npc WHERE dtx=93;
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES
 (93,0,1,31101,'after_name'),
 (93,1,1,31102,'after_name'),
 (93,2,1,31101,'after_name'),
 (93,3,1,31102,'after_name'),
 (93,4,1,31101,'after_name'),
 (93,5,1,31102,'after_name');
DELETE FROM map_npc WHERE dtx=94;
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES
 (94,0,1,31111,'after_name'),
 (94,1,1,31112,'after_name'),
 (94,2,1,31113,'after_name');
DELETE FROM map_npc WHERE dtx=95;
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,0,1,31120,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,1,1,31121,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,2,1,31122,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,3,1,31123,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,4,1,31124,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,5,1,31125,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,6,1,31126,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,7,1,31127,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,8,1,31128,'after_name');
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (95,9,1,31129,'after_name');

-- 城南荒野补土狗/王（dtx=16）；已有同名则不重复堆叠过多
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 16,0, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=16 AND dty=0),0)+1, (SELECT id FROM npc_def WHERE legacy_id=30291 ORDER BY id LIMIT 1), 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc mn JOIN npc_def n ON n.id=mn.npc_id WHERE mn.dtx=16 AND n.legacy_id=30291);
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 16,0, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=16 AND dty=0),0)+1, (SELECT id FROM npc_def WHERE legacy_id=30290 ORDER BY id LIMIT 1), 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc mn JOIN npc_def n ON n.id=mn.npc_id WHERE mn.dtx=16 AND n.legacy_id=30290);
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 16,0, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=16 AND dty=0),0)+1, (SELECT id FROM npc_def WHERE legacy_id=30294 ORDER BY id LIMIT 1), 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc mn JOIN npc_def n ON n.id=mn.npc_id WHERE mn.dtx=16 AND n.legacy_id=30294);

-- 区域 boss 放置（推断位置，便于能打到）：大雁塔/兵马俑/冰晶塔/紫竹林/五彩
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 17,0, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=17 AND dty=0),0)+1, 31130, 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc WHERE npc_id=31130);
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 19,0, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=19 AND dty=0),0)+1, 31131, 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc WHERE npc_id=31131);
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 49,0, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=49 AND dty=0),0)+1, 31132, 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc WHERE npc_id=31132);
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 45,0, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=45 AND dty=0),0)+1, 31133, 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc WHERE npc_id=31133);
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 16,1, IFNULL((SELECT MAX(seq) FROM map_npc WHERE dtx=16 AND dty=1),0)+1, 30272, 'after_name'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM map_npc mn JOIN npc_def n ON n.id=mn.npc_id WHERE n.legacy_id=30272);

-- 普通材料掉落（推断，不用金豆/稀有）
INSERT IGNORE INTO monster_drop (npc_id, item_id, qty, chance_num, chance_den) VALUES
 (31101, 10101, 1, 20, 100),
 (31102, 10102, 1, 20, 100),
 (31111, 10107, 1, 15, 100),
 (31112, 10107, 1, 15, 100),
 (31113, 10107, 1, 20, 100);

SELECT '072 maps done' AS msg;

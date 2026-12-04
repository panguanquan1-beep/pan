-- 075：原包 41 件家具定义、打造/升级材料、等级属性与摆放位。
-- 可重复导入。不必先导 074；不给现有玩家发放家具实例；大厅实录七件定义保留，不进商店。
-- 金豆在游戏内扣除物品 9322；本表材料仍记录原包 legacy_id=127 以便对照。
-- 请在 phpMyAdmin 里先点开游戏所用的数据库再导入，不要依赖脚本里的库名。
SET NAMES utf8mb4;

ALTER TABLE xy_furniture_def
  MODIFY COLUMN currency VARCHAR(20) NOT NULL DEFAULT 'silver';

CREATE TABLE IF NOT EXISTS xy_furniture_house_type (
  furniture_code VARCHAR(50) NOT NULL,
  house_type VARCHAR(20) NOT NULL,
  PRIMARY KEY (furniture_code, house_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS xy_furniture_cost (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  furniture_code VARCHAR(50) NOT NULL,
  cost_kind VARCHAR(16) NOT NULL COMMENT 'craft/upgrade',
  from_level INT UNSIGNED NOT NULL DEFAULT 0,
  item_name VARCHAR(100) NOT NULL,
  item_legacy_id INT NOT NULL,
  qty INT NOT NULL,
  PRIMARY KEY (id),
  KEY idx_furn_cost (furniture_code, cost_kind, from_level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj01','〖琉璃灯排〗','decoration','（1金豆,红黄蓝宝石二×5） 增加冰火雷攻各2点',3,1,'goldbean',1,101
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj01');
UPDATE xy_furniture_def SET name='〖琉璃灯排〗',category='decoration',description='（1金豆,红黄蓝宝石二×5） 增加冰火雷攻各2点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=101 WHERE code='jj01';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj02','〖水晶珠帘〗','curtain','（1金豆,红黄蓝水晶二×5） 增加冰火雷防各2点',3,1,'goldbean',1,102
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj02');
UPDATE xy_furniture_def SET name='〖水晶珠帘〗',category='curtain',description='（1金豆,红黄蓝水晶二×5） 增加冰火雷防各2点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=102 WHERE code='jj02';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj03','〖豹纹宝石屏风〗','screen','（1金豆,玄武石二×5） 攻击增加65点',3,1,'goldbean',1,103
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj03');
UPDATE xy_furniture_def SET name='〖豹纹宝石屏风〗',category='screen',description='（1金豆,玄武石二×5） 攻击增加65点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=103 WHERE code='jj03';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj04','〖八卦宝石镜〗','decoration','（1金豆,佛印石二×5） 魔攻增加35点',3,1,'goldbean',1,104
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj04');
UPDATE xy_furniture_def SET name='〖八卦宝石镜〗',category='decoration',description='（1金豆,佛印石二×5） 魔攻增加35点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=104 WHERE code='jj04';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj05','〖松竹迎客图〗','wall','（1金豆,金刚石二×5） 防御增加100点',3,1,'goldbean',1,105
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj05');
UPDATE xy_furniture_def SET name='〖松竹迎客图〗',category='wall',description='（1金豆,金刚石二×5） 防御增加100点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=105 WHERE code='jj05';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj06','〖豹头兵器架〗','weapon_rack','（1金豆,玄武石二×5） 增加攻击65点',3,1,'goldbean',1,106
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj06');
UPDATE xy_furniture_def SET name='〖豹头兵器架〗',category='weapon_rack',description='（1金豆,玄武石二×5） 增加攻击65点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=106 WHERE code='jj06';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj07','〖铜角八卦台〗','decoration','（1金豆,佛印石二×5） 增加魔攻35点',3,1,'goldbean',1,107
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj07');
UPDATE xy_furniture_def SET name='〖铜角八卦台〗',category='decoration',description='（1金豆,佛印石二×5） 增加魔攻35点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=107 WHERE code='jj07';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj08','〖七星灯排〗','decoration','（4金豆,红黄蓝宝石三×20） 增加冰火雷攻各3点',5,4,'goldbean',1,108
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj08');
UPDATE xy_furniture_def SET name='〖七星灯排〗',category='decoration',description='（4金豆,红黄蓝宝石三×20） 增加冰火雷攻各3点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=108 WHERE code='jj08';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj09','〖玛瑙珠帘〗','curtain','（4金豆,红黄蓝水晶三×20） 增加冰火雷防各3点',5,4,'goldbean',1,109
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj09');
UPDATE xy_furniture_def SET name='〖玛瑙珠帘〗',category='curtain',description='（4金豆,红黄蓝水晶三×20） 增加冰火雷防各3点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=109 WHERE code='jj09';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj10','〖虎纹宝石屏风〗','screen','（4金豆,玄武石三×20） 攻击增加105点',5,4,'goldbean',1,110
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj10');
UPDATE xy_furniture_def SET name='〖虎纹宝石屏风〗',category='screen',description='（4金豆,玄武石三×20） 攻击增加105点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=110 WHERE code='jj10';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj11','〖太极宝石镜〗','decoration','（4金豆,佛印石三×20） 魔攻增加55点',5,4,'goldbean',1,111
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj11');
UPDATE xy_furniture_def SET name='〖太极宝石镜〗',category='decoration',description='（4金豆,佛印石三×20） 魔攻增加55点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=111 WHERE code='jj11';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj12','〖福禄迎客图〗','wall','（4金豆,金刚石三×20） 防御增加155点',5,4,'goldbean',1,112
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj12');
UPDATE xy_furniture_def SET name='〖福禄迎客图〗',category='wall',description='（4金豆,金刚石三×20） 防御增加155点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=112 WHERE code='jj12';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj13','〖虎头兵器架〗','weapon_rack','（4金豆,玄武石三×20） 增加攻击105点',5,4,'goldbean',1,113
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj13');
UPDATE xy_furniture_def SET name='〖虎头兵器架〗',category='weapon_rack',description='（4金豆,玄武石三×20） 增加攻击105点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=113 WHERE code='jj13';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj14','〖银角太极台〗','decoration','（2金豆,佛印石三×10） 增加魔攻55点',5,4,'goldbean',1,114
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj14');
UPDATE xy_furniture_def SET name='〖银角太极台〗',category='decoration',description='（2金豆,佛印石三×10） 增加魔攻55点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=114 WHERE code='jj14';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj15','〖乾坤灯排〗','decoration','（8金豆,红黄蓝宝石四×40） 增加冰火雷攻各4点',10,8,'goldbean',1,115
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj15');
UPDATE xy_furniture_def SET name='〖乾坤灯排〗',category='decoration',description='（8金豆,红黄蓝宝石四×40） 增加冰火雷攻各4点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=115 WHERE code='jj15';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj16','〖翡翠珠帘〗','curtain','（8金豆,红黄蓝水晶四×40） 增加冰火雷防各4点',10,8,'goldbean',1,116
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj16');
UPDATE xy_furniture_def SET name='〖翡翠珠帘〗',category='curtain',description='（8金豆,红黄蓝水晶四×40） 增加冰火雷防各4点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=116 WHERE code='jj16';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj17','〖龙纹宝石屏风〗','screen','（8金豆,玄武石四×40） 攻击增加155点',10,8,'goldbean',1,117
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj17');
UPDATE xy_furniture_def SET name='〖龙纹宝石屏风〗',category='screen',description='（8金豆,玄武石四×40） 攻击增加155点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=117 WHERE code='jj17';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj18','〖无极宝石镜〗','decoration','（8金豆,佛印石四×40） 魔攻增加80点',10,8,'goldbean',1,118
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj18');
UPDATE xy_furniture_def SET name='〖无极宝石镜〗',category='decoration',description='（8金豆,佛印石四×40） 魔攻增加80点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=118 WHERE code='jj18';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj19','〖八仙迎客图〗','wall','（8金豆,金刚石四×40） 防御增加230点',10,8,'goldbean',1,119
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj19');
UPDATE xy_furniture_def SET name='〖八仙迎客图〗',category='wall',description='（8金豆,金刚石四×40） 防御增加230点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=119 WHERE code='jj19';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj20','〖龙头兵器架〗','weapon_rack','（8金豆,玄武石四×40） 增加攻击155点',10,8,'goldbean',1,120
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj20');
UPDATE xy_furniture_def SET name='〖龙头兵器架〗',category='weapon_rack',description='（8金豆,玄武石四×40） 增加攻击155点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=120 WHERE code='jj20';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj21','〖金角无极台〗','decoration','（8金豆,佛印石四×40） 增加魔攻80点',10,8,'goldbean',1,121
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj21');
UPDATE xy_furniture_def SET name='〖金角无极台〗',category='decoration',description='（8金豆,佛印石四×40） 增加魔攻80点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=121 WHERE code='jj21';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj22','〖泥胚打磨台〗','polish','（1金豆,百年魔珠×20） 可用于打磨一些粗糙的宝石',1,1,'goldbean',1,122
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj22');
UPDATE xy_furniture_def SET name='〖泥胚打磨台〗',category='polish',description='（1金豆,百年魔珠×20） 可用于打磨一些粗糙的宝石',max_level=1,base_price=1,currency='goldbean',enabled=1,sort_order=122 WHERE code='jj22';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj23','〖白玉打磨台〗','polish','（4金豆,百年魔珠×40） 可用于打磨一些普通的宝石',1,4,'goldbean',1,123
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj23');
UPDATE xy_furniture_def SET name='〖白玉打磨台〗',category='polish',description='（4金豆,百年魔珠×40） 可用于打磨一些普通的宝石',max_level=1,base_price=4,currency='goldbean',enabled=1,sort_order=123 WHERE code='jj23';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj24','〖水晶打磨台〗','polish','（8金豆,百年魔珠×100） 可用于打磨一些高级的宝石',1,8,'goldbean',1,124
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj24');
UPDATE xy_furniture_def SET name='〖水晶打磨台〗',category='polish',description='（8金豆,百年魔珠×100） 可用于打磨一些高级的宝石',max_level=1,base_price=8,currency='goldbean',enabled=1,sort_order=124 WHERE code='jj24';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj25','〖红木桌〗','table','（1金豆,红黄蓝宝石二×5） 增加冰火雷防各1点',3,1,'goldbean',1,125
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj25');
UPDATE xy_furniture_def SET name='〖红木桌〗',category='table',description='（1金豆,红黄蓝宝石二×5） 增加冰火雷防各1点',max_level=3,base_price=1,currency='goldbean',enabled=1,sort_order=125 WHERE code='jj25';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj26','〖檀木桌〗','table','（4金豆,红黄蓝宝石三×20） 增加冰火雷防各2点',5,4,'goldbean',1,126
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj26');
UPDATE xy_furniture_def SET name='〖檀木桌〗',category='table',description='（4金豆,红黄蓝宝石三×20） 增加冰火雷防各2点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=126 WHERE code='jj26';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj27','〖高级盔甲陈列〗','display','（4金豆,红黄蓝水晶三×20） 增加防御120点',5,4,'goldbean',1,127
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj27');
UPDATE xy_furniture_def SET name='〖高级盔甲陈列〗',category='display',description='（4金豆,红黄蓝水晶三×20） 增加防御120点',max_level=5,base_price=4,currency='goldbean',enabled=1,sort_order=127 WHERE code='jj27';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj28','〖沉香木桌〗','table','（8金豆,红黄蓝宝石四×40） 增加冰火雷防各3点',10,8,'goldbean',1,128
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj28');
UPDATE xy_furniture_def SET name='〖沉香木桌〗',category='table',description='（8金豆,红黄蓝宝石四×40） 增加冰火雷防各3点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=128 WHERE code='jj28';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj29','〖精品盔甲陈列〗','display','（8金豆,红黄蓝水晶四×40） 增加防御180点',10,8,'goldbean',1,129
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj29');
UPDATE xy_furniture_def SET name='〖精品盔甲陈列〗',category='display',description='（8金豆,红黄蓝水晶四×40） 增加防御180点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=129 WHERE code='jj29';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj30','〖战利品陈列〗','display','（8金豆,玄武石四×40） 增加攻击100点魔攻50',10,8,'goldbean',1,130
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj30');
UPDATE xy_furniture_def SET name='〖战利品陈列〗',category='display',description='（8金豆,玄武石四×40） 增加攻击100点魔攻50',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=130 WHERE code='jj30';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj31','〖卦纹辟邪门神〗','wall','（8金豆,玄武石四×40） 增加攻击120',10,8,'goldbean',1,131
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj31');
UPDATE xy_furniture_def SET name='〖卦纹辟邪门神〗',category='wall',description='（8金豆,玄武石四×40） 增加攻击120',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=131 WHERE code='jj31';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj32','〖龙纹寒玉床〗','bed','（8金豆,佛印石四×40） 增加防御150',10,8,'goldbean',1,132
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj32');
UPDATE xy_furniture_def SET name='〖龙纹寒玉床〗',category='bed',description='（8金豆,佛印石四×40） 增加防御150',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=132 WHERE code='jj32';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj33','〖琉璃棋盘〗','table','（8金豆,金刚石四×40） 增加魔攻120',10,8,'goldbean',1,133
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj33');
UPDATE xy_furniture_def SET name='〖琉璃棋盘〗',category='table',description='（8金豆,金刚石四×40） 增加魔攻120',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=133 WHERE code='jj33';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj34','〖沉香雕花桌〗','table','（8金豆,佛印石四×40） 增加冰火雷防各1点',10,8,'goldbean',1,134
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj34');
UPDATE xy_furniture_def SET name='〖沉香雕花桌〗',category='table',description='（8金豆,佛印石四×40） 增加冰火雷防各1点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=134 WHERE code='jj34';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj35','〖龙晶观音像〗','decoration','（8金豆,金刚石四×40） 增加冰火雷攻各1点',10,8,'goldbean',1,135
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj35');
UPDATE xy_furniture_def SET name='〖龙晶观音像〗',category='decoration',description='（8金豆,金刚石四×40） 增加冰火雷攻各1点',max_level=10,base_price=8,currency='goldbean',enabled=1,sort_order=135 WHERE code='jj35';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj36','〖大木箱〗','shelf','（1金豆,百年魔珠×20） 民宅杂物室可用，10单位物品仓库容量',1,1,'goldbean',1,136
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj36');
UPDATE xy_furniture_def SET name='〖大木箱〗',category='shelf',description='（1金豆,百年魔珠×20） 民宅杂物室可用，10单位物品仓库容量',max_level=1,base_price=1,currency='goldbean',enabled=1,sort_order=136 WHERE code='jj36';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj37','〖铜柜〗','shelf','（1金豆,百年魔珠×20） 民宅杂物室可用，布置后可使用银两存取功能',1,1,'goldbean',1,137
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj37');
UPDATE xy_furniture_def SET name='〖铜柜〗',category='shelf',description='（1金豆,百年魔珠×20） 民宅杂物室可用，布置后可使用银两存取功能',max_level=1,base_price=1,currency='goldbean',enabled=1,sort_order=137 WHERE code='jj37';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj38','〖铁皮箱〗','shelf','（4金豆,百年魔珠×50） 豪宅储藏室可用，20单位物品仓库容量',1,4,'goldbean',1,138
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj38');
UPDATE xy_furniture_def SET name='〖铁皮箱〗',category='shelf',description='（4金豆,百年魔珠×50） 豪宅储藏室可用，20单位物品仓库容量',max_level=1,base_price=4,currency='goldbean',enabled=1,sort_order=138 WHERE code='jj38';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj39','〖银柜〗','shelf','（4金豆,百年魔珠×50） 豪宅储藏室可用，布置后可使用银两存取功能',1,4,'goldbean',1,139
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj39');
UPDATE xy_furniture_def SET name='〖银柜〗',category='shelf',description='（4金豆,百年魔珠×50） 豪宅储藏室可用，布置后可使用银两存取功能',max_level=1,base_price=4,currency='goldbean',enabled=1,sort_order=139 WHERE code='jj39';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj40','〖方口宝箱〗','shelf','（6金豆,百年魔珠×100） 官宅保管库可用，30单位物品仓库容量',1,6,'goldbean',1,140
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj40');
UPDATE xy_furniture_def SET name='〖方口宝箱〗',category='shelf',description='（6金豆,百年魔珠×100） 官宅保管库可用，30单位物品仓库容量',max_level=1,base_price=6,currency='goldbean',enabled=1,sort_order=140 WHERE code='jj40';

INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'jj41','〖金柜〗','shelf','（3金豆,百年魔珠×100） 官宅保管库可用，布置后可使用银两存取功能',1,3,'goldbean',1,141
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='jj41');
UPDATE xy_furniture_def SET name='〖金柜〗',category='shelf',description='（3金豆,百年魔珠×100） 官宅保管库可用，布置后可使用银两存取功能',max_level=1,base_price=3,currency='goldbean',enabled=1,sort_order=141 WHERE code='jj41';

-- 房屋类型与房间
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj01','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'master' FROM xy_furniture_def WHERE code='jj01';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('master','jj01','〖琉璃灯排〗位','decoration',101,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj02','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'master' FROM xy_furniture_def WHERE code='jj02';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('master','jj02','〖水晶珠帘〗位','curtain',102,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj03','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj03';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj03','〖豹纹宝石屏风〗位','screen',103,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj04','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj04';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj04','〖八卦宝石镜〗位','decoration',104,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj05','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj05';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj05','〖松竹迎客图〗位','wall',105,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj06','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'training' FROM xy_furniture_def WHERE code='jj06';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('training','jj06','〖豹头兵器架〗位','weapon_rack',106,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj07','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'training' FROM xy_furniture_def WHERE code='jj07';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('training','jj07','〖铜角八卦台〗位','decoration',107,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj08','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'master' FROM xy_furniture_def WHERE code='jj08';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('master','jj08','〖七星灯排〗位','decoration',108,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj09','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'master' FROM xy_furniture_def WHERE code='jj09';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('master','jj09','〖玛瑙珠帘〗位','curtain',109,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj10','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj10';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj10','〖虎纹宝石屏风〗位','screen',110,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj11','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj11';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj11','〖太极宝石镜〗位','decoration',111,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj12','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj12';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj12','〖福禄迎客图〗位','wall',112,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj13','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'training' FROM xy_furniture_def WHERE code='jj13';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('training','jj13','〖虎头兵器架〗位','weapon_rack',113,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj14','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'training' FROM xy_furniture_def WHERE code='jj14';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('training','jj14','〖银角太极台〗位','decoration',114,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj15','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'master' FROM xy_furniture_def WHERE code='jj15';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('master','jj15','〖乾坤灯排〗位','decoration',115,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj16','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'master' FROM xy_furniture_def WHERE code='jj16';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('master','jj16','〖翡翠珠帘〗位','curtain',116,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj17','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj17';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj17','〖龙纹宝石屏风〗位','screen',117,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj18','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj18';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj18','〖无极宝石镜〗位','decoration',118,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj19','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj19';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj19','〖八仙迎客图〗位','wall',119,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj20','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'training' FROM xy_furniture_def WHERE code='jj20';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('training','jj20','〖龙头兵器架〗位','weapon_rack',120,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj21','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'training' FROM xy_furniture_def WHERE code='jj21';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('training','jj21','〖金角无极台〗位','decoration',121,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj22','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'jewelry' FROM xy_furniture_def WHERE code='jj22';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('jewelry','jj22','〖泥胚打磨台〗位','polish',122,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj23','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'jewelry' FROM xy_furniture_def WHERE code='jj23';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('jewelry','jj23','〖白玉打磨台〗位','polish',123,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj24','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'jewelry' FROM xy_furniture_def WHERE code='jj24';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('jewelry','jj24','〖水晶打磨台〗位','polish',124,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj25','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'banquet' FROM xy_furniture_def WHERE code='jj25';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('banquet','jj25','〖红木桌〗位','table',125,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj26','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'banquet' FROM xy_furniture_def WHERE code='jj26';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('banquet','jj26','〖檀木桌〗位','table',126,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj27','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'banquet' FROM xy_furniture_def WHERE code='jj27';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('banquet','jj27','〖高级盔甲陈列〗位','display',127,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj28','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'banquet' FROM xy_furniture_def WHERE code='jj28';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('banquet','jj28','〖沉香木桌〗位','table',128,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj29','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'banquet' FROM xy_furniture_def WHERE code='jj29';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('banquet','jj29','〖精品盔甲陈列〗位','display',129,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj30','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'banquet' FROM xy_furniture_def WHERE code='jj30';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('banquet','jj30','〖战利品陈列〗位','display',130,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj31','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'hall' FROM xy_furniture_def WHERE code='jj31';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('hall','jj31','〖卦纹辟邪门神〗位','wall',131,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj32','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'master' FROM xy_furniture_def WHERE code='jj32';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('master','jj32','〖龙纹寒玉床〗位','bed',132,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj33','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'study' FROM xy_furniture_def WHERE code='jj33';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('study','jj33','〖琉璃棋盘〗位','table',133,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj34','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'study' FROM xy_furniture_def WHERE code='jj34';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('study','jj34','〖沉香雕花桌〗位','table',134,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj35','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'study' FROM xy_furniture_def WHERE code='jj35';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('study','jj35','〖龙晶观音像〗位','decoration',135,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj36','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'storage' FROM xy_furniture_def WHERE code='jj36';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('storage','jj36','〖大木箱〗位','shelf',136,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj37','residence');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'storage' FROM xy_furniture_def WHERE code='jj37';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('storage','jj37','〖铜柜〗位','shelf',137,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj38','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'storage' FROM xy_furniture_def WHERE code='jj38';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('storage','jj38','〖铁皮箱〗位','shelf',138,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj39','mansion');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'storage' FROM xy_furniture_def WHERE code='jj39';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('storage','jj39','〖银柜〗位','shelf',139,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj40','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'storage' FROM xy_furniture_def WHERE code='jj40';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('storage','jj40','〖方口宝箱〗位','shelf',140,1);
INSERT IGNORE INTO xy_furniture_house_type (furniture_code,house_type) VALUES ('jj41','official');
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code) SELECT id,'storage' FROM xy_furniture_def WHERE code='jj41';
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES ('storage','jj41','〖金柜〗位','shelf',141,1);

-- 属性（按原包 jjsx 公式展开后的各等级数值）
DELETE a FROM xy_furniture_attr a INNER JOIN xy_furniture_def d ON d.id=a.furniture_id WHERE d.code IN ('jj01','jj02','jj03','jj04','jj05','jj06','jj07','jj08','jj09','jj10','jj11','jj12','jj13','jj14','jj15','jj16','jj17','jj18','jj19','jj20','jj21','jj22','jj23','jj24','jj25','jj26','jj27','jj28','jj29','jj30','jj31','jj32','jj33','jj34','jj35','jj36','jj37','jj38','jj39','jj40','jj41');

INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_ice',2,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_fire',2,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_thunder',2,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_ice',3,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_fire',3,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_ice',4,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_fire',4,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj01';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_ice',2,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_fire',2,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_thunder',2,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_ice',3,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_fire',3,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_ice',4,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_fire',4,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj02';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',230,'flat' FROM xy_furniture_def WHERE code='jj03';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',1840,'flat' FROM xy_furniture_def WHERE code='jj03';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',4140,'flat' FROM xy_furniture_def WHERE code='jj03';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',233,'flat' FROM xy_furniture_def WHERE code='jj04';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',1864,'flat' FROM xy_furniture_def WHERE code='jj04';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',4194,'flat' FROM xy_furniture_def WHERE code='jj04';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def',500,'flat' FROM xy_furniture_def WHERE code='jj05';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def',4000,'flat' FROM xy_furniture_def WHERE code='jj05';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def',9000,'flat' FROM xy_furniture_def WHERE code='jj05';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',230,'flat' FROM xy_furniture_def WHERE code='jj06';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',1840,'flat' FROM xy_furniture_def WHERE code='jj06';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',4140,'flat' FROM xy_furniture_def WHERE code='jj06';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',233,'flat' FROM xy_furniture_def WHERE code='jj07';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',1864,'flat' FROM xy_furniture_def WHERE code='jj07';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',4194,'flat' FROM xy_furniture_def WHERE code='jj07';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_ice',3,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_fire',3,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_ice',4,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_fire',4,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_ice',5,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_fire',5,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_ice',6,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_fire',6,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_ice',7,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_fire',7,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_thunder',7,'flat' FROM xy_furniture_def WHERE code='jj08';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_ice',3,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_fire',3,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_ice',4,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_fire',4,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_ice',5,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_fire',5,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_ice',6,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_fire',6,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_ice',7,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_fire',7,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_thunder',7,'flat' FROM xy_furniture_def WHERE code='jj09';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',689,'flat' FROM xy_furniture_def WHERE code='jj10';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',5512,'flat' FROM xy_furniture_def WHERE code='jj10';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',12402,'flat' FROM xy_furniture_def WHERE code='jj10';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk',22048,'flat' FROM xy_furniture_def WHERE code='jj10';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk',34450,'flat' FROM xy_furniture_def WHERE code='jj10';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',700,'flat' FROM xy_furniture_def WHERE code='jj11';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',5600,'flat' FROM xy_furniture_def WHERE code='jj11';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',12600,'flat' FROM xy_furniture_def WHERE code='jj11';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'matk',22400,'flat' FROM xy_furniture_def WHERE code='jj11';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'matk',35000,'flat' FROM xy_furniture_def WHERE code='jj11';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def',462,'flat' FROM xy_furniture_def WHERE code='jj12';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def',3696,'flat' FROM xy_furniture_def WHERE code='jj12';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def',8316,'flat' FROM xy_furniture_def WHERE code='jj12';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def',14784,'flat' FROM xy_furniture_def WHERE code='jj12';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def',23100,'flat' FROM xy_furniture_def WHERE code='jj12';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',689,'flat' FROM xy_furniture_def WHERE code='jj13';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',5512,'flat' FROM xy_furniture_def WHERE code='jj13';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',12402,'flat' FROM xy_furniture_def WHERE code='jj13';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk',22048,'flat' FROM xy_furniture_def WHERE code='jj13';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk',34450,'flat' FROM xy_furniture_def WHERE code='jj13';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',700,'flat' FROM xy_furniture_def WHERE code='jj14';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',5600,'flat' FROM xy_furniture_def WHERE code='jj14';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',12600,'flat' FROM xy_furniture_def WHERE code='jj14';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'matk',22400,'flat' FROM xy_furniture_def WHERE code='jj14';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'matk',35000,'flat' FROM xy_furniture_def WHERE code='jj14';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_ice',4,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_fire',4,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_ice',5,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_fire',5,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_ice',6,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_fire',6,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_ice',7,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_fire',7,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_thunder',7,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_ice',8,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_fire',8,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_thunder',8,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk_ice',9,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk_fire',9,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk_thunder',9,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk_ice',10,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk_fire',10,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk_thunder',10,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk_ice',11,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk_fire',11,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk_thunder',11,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk_ice',12,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk_fire',12,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk_thunder',12,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk_ice',13,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk_fire',13,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk_thunder',13,'flat' FROM xy_furniture_def WHERE code='jj15';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_ice',4,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_fire',4,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_ice',5,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_fire',5,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_ice',6,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_fire',6,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_ice',7,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_fire',7,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_thunder',7,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_ice',8,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_fire',8,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_thunder',8,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_ice',9,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_fire',9,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_thunder',9,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_ice',10,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_fire',10,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_thunder',10,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_ice',11,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_fire',11,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_thunder',11,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_ice',12,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_fire',12,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_thunder',12,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_ice',13,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_fire',13,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_thunder',13,'flat' FROM xy_furniture_def WHERE code='jj16';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',340,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',2720,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',6120,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk',10880,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk',17000,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk',24480,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk',33320,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk',43520,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk',55080,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk',68000,'flat' FROM xy_furniture_def WHERE code='jj17';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',315,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',2520,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',5670,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'matk',10080,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'matk',15750,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'matk',22680,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'matk',30870,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'matk',40320,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'matk',51030,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'matk',63000,'flat' FROM xy_furniture_def WHERE code='jj18';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def',440,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def',3520,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def',7920,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def',14080,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def',22000,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def',31680,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def',43120,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def',56320,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def',71280,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def',88000,'flat' FROM xy_furniture_def WHERE code='jj19';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',340,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',2720,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',6120,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk',10880,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk',17000,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk',24480,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk',33320,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk',43520,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk',55080,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk',68000,'flat' FROM xy_furniture_def WHERE code='jj20';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',315,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',2520,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',5670,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'matk',10080,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'matk',15750,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'matk',22680,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'matk',30870,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'matk',40320,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'matk',51030,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'matk',63000,'flat' FROM xy_furniture_def WHERE code='jj21';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_ice',1,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_fire',1,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_thunder',1,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_ice',2,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_fire',2,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_thunder',2,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_ice',3,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_fire',3,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj25';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_ice',2,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_fire',2,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_thunder',2,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_ice',3,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_fire',3,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_ice',4,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_fire',4,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_ice',5,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_fire',5,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_ice',6,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_fire',6,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj26';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def',320,'flat' FROM xy_furniture_def WHERE code='jj27';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def',2560,'flat' FROM xy_furniture_def WHERE code='jj27';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def',5760,'flat' FROM xy_furniture_def WHERE code='jj27';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def',10240,'flat' FROM xy_furniture_def WHERE code='jj27';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def',16000,'flat' FROM xy_furniture_def WHERE code='jj27';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_ice',3,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_fire',3,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_ice',4,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_fire',4,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_ice',5,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_fire',5,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_ice',6,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_fire',6,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_ice',7,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_fire',7,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_thunder',7,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_ice',8,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_fire',8,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_thunder',8,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_ice',9,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_fire',9,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_thunder',9,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_ice',10,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_fire',10,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_thunder',10,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_ice',11,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_fire',11,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_thunder',11,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_ice',12,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_fire',12,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_thunder',12,'flat' FROM xy_furniture_def WHERE code='jj28';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def',360,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def',2880,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def',6480,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def',11520,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def',18000,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def',25920,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def',35280,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def',46080,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def',58320,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def',72000,'flat' FROM xy_furniture_def WHERE code='jj29';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',266,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',288,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',2128,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',2304,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',4788,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',5184,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk',8512,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'matk',9216,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk',13300,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'matk',14400,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk',19152,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'matk',20736,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk',26068,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'matk',28224,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk',34048,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'matk',36864,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk',43092,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'matk',46656,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk',53200,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'matk',57600,'flat' FROM xy_furniture_def WHERE code='jj30';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk',220,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk',1760,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk',3960,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk',7040,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk',11000,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk',15840,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk',21560,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk',28160,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk',35640,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk',44000,'flat' FROM xy_furniture_def WHERE code='jj31';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def',310,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def',2480,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def',5580,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def',9920,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def',15500,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def',22320,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def',30380,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def',39680,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def',50220,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def',62000,'flat' FROM xy_furniture_def WHERE code='jj32';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'matk',244,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'matk',1952,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'matk',4392,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'matk',7808,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'matk',12200,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'matk',17568,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'matk',23912,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'matk',31232,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'matk',39528,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'matk',48800,'flat' FROM xy_furniture_def WHERE code='jj33';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_ice',1,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_fire',1,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'def_thunder',1,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_ice',2,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_fire',2,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'def_thunder',2,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_ice',3,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_fire',3,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'def_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_ice',4,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_fire',4,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'def_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_ice',5,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_fire',5,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'def_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_ice',6,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_fire',6,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'def_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_ice',7,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_fire',7,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'def_thunder',7,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_ice',8,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_fire',8,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'def_thunder',8,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_ice',9,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_fire',9,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'def_thunder',9,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_ice',10,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_fire',10,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'def_thunder',10,'flat' FROM xy_furniture_def WHERE code='jj34';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_ice',1,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_fire',1,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,1,'atk_thunder',1,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_ice',2,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_fire',2,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,2,'atk_thunder',2,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_ice',3,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_fire',3,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,3,'atk_thunder',3,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_ice',4,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_fire',4,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,4,'atk_thunder',4,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_ice',5,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_fire',5,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,5,'atk_thunder',5,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk_ice',6,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk_fire',6,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,6,'atk_thunder',6,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk_ice',7,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk_fire',7,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,7,'atk_thunder',7,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk_ice',8,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk_fire',8,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,8,'atk_thunder',8,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk_ice',9,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk_fire',9,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,9,'atk_thunder',9,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk_ice',10,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk_fire',10,'flat' FROM xy_furniture_def WHERE code='jj35';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type) SELECT id,10,'atk_thunder',10,'flat' FROM xy_furniture_def WHERE code='jj35';

-- 打造/升级材料（金豆 legacy_id 仍记 127，运行时改扣 9322）
DELETE FROM xy_furniture_cost WHERE furniture_code LIKE 'jj%';
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','craft',0,'红宝石二',31,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','craft',0,'蓝宝石二',33,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','craft',0,'黄宝石二',35,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',1,'红宝石二',31,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',1,'蓝宝石二',33,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',1,'黄宝石二',35,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',2,'红宝石二',31,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',2,'蓝宝石二',33,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj01','upgrade',2,'黄宝石二',35,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','craft',0,'红水晶二',32,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','craft',0,'蓝水晶二',34,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','craft',0,'黄水晶二',36,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',1,'红水晶二',32,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',1,'蓝水晶二',34,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',1,'黄水晶二',36,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',2,'红水晶二',32,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',2,'蓝水晶二',34,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj02','upgrade',2,'黄水晶二',36,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj03','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj03','craft',0,'玄武石二',39,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj03','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj03','upgrade',1,'玄武石二',39,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj03','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj03','upgrade',2,'玄武石二',39,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj04','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj04','craft',0,'佛印石二',38,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj04','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj04','upgrade',1,'佛印石二',38,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj04','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj04','upgrade',2,'佛印石二',38,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj05','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj05','craft',0,'金刚石二',37,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj05','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj05','upgrade',1,'金刚石二',37,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj05','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj05','upgrade',2,'金刚石二',37,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj06','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj06','craft',0,'玄武石二',39,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj06','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj06','upgrade',1,'玄武石二',39,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj06','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj06','upgrade',2,'玄武石二',39,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj07','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj07','craft',0,'佛印石二',38,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj07','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj07','upgrade',1,'佛印石二',38,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj07','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj07','upgrade',2,'佛印石二',38,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','craft',0,'红宝石三',40,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','craft',0,'蓝宝石三',42,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','craft',0,'黄宝石三',44,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',1,'红宝石三',40,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',1,'蓝宝石三',42,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',1,'黄宝石三',44,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',2,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',2,'红宝石三',40,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',2,'蓝宝石三',42,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',2,'黄宝石三',44,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',3,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',3,'红宝石三',40,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',3,'蓝宝石三',42,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',3,'黄宝石三',44,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',4,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',4,'红宝石三',40,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',4,'蓝宝石三',42,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj08','upgrade',4,'黄宝石三',44,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','craft',0,'红水晶三',41,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','craft',0,'蓝水晶三',43,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','craft',0,'黄水晶三',45,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',1,'红水晶三',41,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',1,'蓝水晶三',43,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',1,'黄水晶三',45,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',2,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',2,'红水晶三',41,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',2,'蓝水晶三',43,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',2,'黄水晶三',45,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',3,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',3,'红水晶三',41,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',3,'蓝水晶三',43,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',3,'黄水晶三',45,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',4,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',4,'红水晶三',41,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',4,'蓝水晶三',43,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj09','upgrade',4,'黄水晶三',45,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','craft',0,'玄武石三',48,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',1,'玄武石三',48,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',2,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',2,'玄武石三',48,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',3,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',3,'玄武石三',48,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',4,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj10','upgrade',4,'玄武石三',48,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','craft',0,'佛印石三',47,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',1,'佛印石三',47,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',2,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',2,'佛印石三',47,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',3,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',3,'佛印石三',47,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',4,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj11','upgrade',4,'佛印石三',47,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','craft',0,'金刚石三',46,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',1,'金刚石三',46,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',2,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',2,'金刚石三',46,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',3,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',3,'金刚石三',46,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',4,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj12','upgrade',4,'金刚石三',46,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','craft',0,'玄武石三',48,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',1,'玄武石三',48,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',2,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',2,'玄武石三',48,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',3,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',3,'玄武石三',48,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',4,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj13','upgrade',4,'玄武石三',48,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','craft',0,'佛印石三',47,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',1,'佛印石三',47,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',2,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',2,'佛印石三',47,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',3,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',3,'佛印石三',47,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',4,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj14','upgrade',4,'佛印石三',47,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','craft',0,'红宝石四',49,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','craft',0,'蓝宝石四',51,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','craft',0,'黄宝石四',53,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',1,'红宝石四',49,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',1,'蓝宝石四',51,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',1,'黄宝石四',53,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',2,'红宝石四',49,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',2,'蓝宝石四',51,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',2,'黄宝石四',53,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',3,'红宝石四',49,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',3,'蓝宝石四',51,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',3,'黄宝石四',53,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',4,'红宝石四',49,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',4,'蓝宝石四',51,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',4,'黄宝石四',53,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',5,'红宝石四',49,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',5,'蓝宝石四',51,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',5,'黄宝石四',53,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',6,'红宝石四',49,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',6,'蓝宝石四',51,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',6,'黄宝石四',53,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',7,'红宝石四',49,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',7,'蓝宝石四',51,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',7,'黄宝石四',53,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',8,'红宝石四',49,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',8,'蓝宝石四',51,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',8,'黄宝石四',53,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',9,'红宝石四',49,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',9,'蓝宝石四',51,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj15','upgrade',9,'黄宝石四',53,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','craft',0,'红水晶四',50,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','craft',0,'蓝水晶四',52,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','craft',0,'黄水晶四',54,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',1,'红水晶四',50,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',1,'蓝水晶四',52,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',1,'黄水晶四',54,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',2,'红水晶四',50,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',2,'蓝水晶四',52,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',2,'黄水晶四',54,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',3,'红水晶四',50,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',3,'蓝水晶四',52,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',3,'黄水晶四',54,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',4,'红水晶四',50,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',5,'红水晶四',50,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',5,'蓝水晶四',52,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',5,'黄水晶四',54,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',6,'红水晶四',50,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',6,'蓝水晶四',52,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',6,'黄水晶四',54,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',7,'红水晶四',50,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',7,'蓝水晶四',52,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',7,'黄水晶四',54,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',8,'红水晶四',50,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',8,'蓝水晶四',52,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',8,'黄水晶四',54,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',9,'红水晶四',50,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',9,'蓝水晶四',52,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj16','upgrade',9,'黄水晶四',54,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','craft',0,'玄武石四',57,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',1,'佛印石四',56,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',2,'佛印石四',56,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',3,'佛印石四',56,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',4,'佛印石四',56,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',5,'佛印石四',56,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',6,'佛印石四',56,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',7,'佛印石四',56,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',8,'佛印石四',56,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj17','upgrade',9,'佛印石四',56,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','craft',0,'佛印石四',56,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',1,'佛印石四',56,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',2,'佛印石四',56,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',3,'佛印石四',56,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',4,'佛印石四',56,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',5,'佛印石四',56,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',6,'佛印石四',56,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',7,'佛印石四',56,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',8,'佛印石四',56,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj18','upgrade',9,'佛印石四',56,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','craft',0,'金刚石四',55,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',1,'金刚石四',55,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',2,'金刚石四',55,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',3,'金刚石四',55,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',4,'金刚石四',55,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',5,'金刚石四',55,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',6,'金刚石四',55,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',7,'金刚石四',55,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',8,'金刚石四',55,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj19','upgrade',9,'金刚石四',55,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','craft',0,'玄武石四',57,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',1,'佛印石四',56,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',2,'佛印石四',56,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',3,'佛印石四',56,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',4,'佛印石四',56,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',5,'佛印石四',56,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',6,'佛印石四',56,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',7,'佛印石四',56,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',8,'佛印石四',56,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj20','upgrade',9,'佛印石四',56,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','craft',0,'佛印石四',56,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',1,'佛印石四',56,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',2,'佛印石四',56,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',3,'佛印石四',56,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',4,'佛印石四',56,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',5,'佛印石四',56,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',6,'佛印石四',56,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',7,'佛印石四',56,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',8,'佛印石四',56,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj21','upgrade',9,'佛印石四',56,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj22','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj22','craft',0,'〖百年魔珠〗',331,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj23','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj23','craft',0,'〖百年魔珠〗',331,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj24','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj24','craft',0,'〖百年魔珠〗',331,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','craft',0,'红宝石二',31,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','craft',0,'蓝宝石二',33,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','craft',0,'黄宝石二',35,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',1,'〖金豆〗',127,2);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',1,'红宝石二',31,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',1,'蓝宝石二',33,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',1,'黄宝石二',35,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',2,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',2,'红宝石二',31,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',2,'蓝宝石二',33,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj25','upgrade',2,'黄宝石二',35,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','craft',0,'红宝石三',40,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','craft',0,'蓝宝石三',42,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','craft',0,'黄宝石三',44,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',1,'红宝石三',40,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',1,'蓝宝石三',42,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',1,'黄宝石三',44,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',2,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',2,'红宝石三',40,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',2,'蓝宝石三',42,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',2,'黄宝石三',44,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',3,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',3,'红宝石三',40,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',3,'蓝宝石三',42,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',3,'黄宝石三',44,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',4,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',4,'红宝石三',40,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',4,'蓝宝石三',42,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj26','upgrade',4,'黄宝石三',44,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','craft',0,'红水晶三',41,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','craft',0,'蓝水晶三',43,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','craft',0,'黄水晶三',45,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',1,'〖金豆〗',127,5);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',1,'红水晶三',41,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',1,'蓝水晶三',43,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',1,'黄水晶三',45,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',2,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',2,'红水晶三',41,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',2,'蓝水晶三',43,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',2,'黄水晶三',45,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',3,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',3,'红水晶三',41,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',3,'蓝水晶三',43,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',3,'黄水晶三',45,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',4,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',4,'红水晶三',41,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',4,'蓝水晶三',43,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj27','upgrade',4,'黄水晶三',45,150);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','craft',0,'红宝石四',49,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','craft',0,'蓝宝石四',51,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','craft',0,'黄宝石四',53,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',1,'红宝石四',49,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',1,'蓝宝石四',51,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',1,'黄宝石四',53,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',2,'红宝石四',49,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',2,'蓝宝石四',51,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',2,'黄宝石四',53,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',3,'红宝石四',49,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',3,'蓝宝石四',51,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',3,'黄宝石四',53,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',4,'红宝石四',49,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',4,'蓝宝石四',51,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',4,'黄宝石四',53,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',5,'红宝石四',49,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',5,'蓝宝石四',51,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',5,'黄宝石四',53,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',6,'红宝石四',49,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',6,'蓝宝石四',51,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',6,'黄宝石四',53,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',7,'红宝石四',49,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',7,'蓝宝石四',51,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',7,'黄宝石四',53,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',8,'红宝石四',49,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',8,'蓝宝石四',51,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',8,'黄宝石四',53,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',9,'红宝石四',49,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',9,'蓝宝石四',51,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj28','upgrade',9,'黄宝石四',53,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','craft',0,'红水晶四',50,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','craft',0,'蓝水晶四',52,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','craft',0,'黄水晶四',54,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',1,'红水晶四',50,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',1,'蓝水晶四',52,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',1,'黄水晶四',54,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',2,'红水晶四',50,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',2,'蓝水晶四',52,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',2,'黄水晶四',54,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',3,'红水晶四',50,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',3,'蓝水晶四',52,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',3,'黄水晶四',54,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',4,'红水晶四',50,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',5,'红水晶四',50,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',5,'蓝水晶四',52,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',5,'黄水晶四',54,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',6,'红水晶四',50,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',6,'蓝水晶四',52,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',6,'黄水晶四',54,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',7,'红水晶四',50,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',7,'蓝水晶四',52,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',7,'黄水晶四',54,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',8,'红水晶四',50,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',8,'蓝水晶四',52,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',8,'黄水晶四',54,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',9,'红水晶四',50,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',9,'蓝水晶四',52,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj29','upgrade',9,'黄水晶四',54,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','craft',0,'玄武石四',57,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',1,'玄武石四',57,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',2,'玄武石四',57,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',3,'玄武石四',57,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',4,'玄武石四',57,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',5,'玄武石四',57,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',6,'玄武石四',57,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',7,'玄武石四',57,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',8,'玄武石四',57,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj30','upgrade',9,'玄武石四',57,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','craft',0,'玄武石四',57,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',1,'玄武石四',57,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',2,'玄武石四',57,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',3,'玄武石四',57,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',4,'玄武石四',57,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',5,'玄武石四',57,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',6,'玄武石四',57,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',7,'玄武石四',57,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',8,'玄武石四',57,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj31','upgrade',9,'玄武石四',57,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','craft',0,'佛印石四',56,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',1,'佛印石四',56,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',2,'佛印石四',56,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',3,'佛印石四',56,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',4,'佛印石四',56,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',5,'佛印石四',56,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',6,'佛印石四',56,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',7,'佛印石四',56,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',8,'佛印石四',56,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj32','upgrade',9,'佛印石四',56,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','craft',0,'金刚石四',55,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',1,'金刚石四',55,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',2,'金刚石四',55,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',3,'金刚石四',55,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',4,'金刚石四',55,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',5,'金刚石四',55,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',6,'金刚石四',55,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',7,'金刚石四',55,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',8,'金刚石四',55,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj33','upgrade',9,'金刚石四',55,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','craft',0,'佛印石四',56,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',1,'佛印石四',56,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',2,'佛印石四',56,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',3,'佛印石四',56,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',4,'佛印石四',56,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',5,'佛印石四',56,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',6,'佛印石四',56,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',7,'佛印石四',56,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',8,'佛印石四',56,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj34','upgrade',9,'佛印石四',56,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','craft',0,'〖金豆〗',127,8);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','craft',0,'金刚石四',55,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',1,'〖金豆〗',127,10);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',1,'金刚石四',55,60);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',2,'〖金豆〗',127,15);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',2,'金刚石四',55,80);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',3,'〖金豆〗',127,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',3,'金刚石四',55,120);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',4,'〖金豆〗',127,25);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',4,'金刚石四',55,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',4,'蓝水晶四',52,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',4,'黄水晶四',54,160);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',5,'〖金豆〗',127,30);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',5,'金刚石四',55,180);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',6,'〖金豆〗',127,35);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',6,'金刚石四',55,200);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',7,'〖金豆〗',127,40);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',7,'金刚石四',55,230);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',8,'〖金豆〗',127,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',8,'金刚石四',55,260);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',9,'〖金豆〗',127,70);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj35','upgrade',9,'金刚石四',55,300);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj36','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj36','craft',0,'〖百年魔珠〗',331,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj37','craft',0,'〖金豆〗',127,1);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj37','craft',0,'〖百年魔珠〗',331,20);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj38','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj38','craft',0,'〖百年魔珠〗',331,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj39','craft',0,'〖金豆〗',127,4);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj39','craft',0,'〖百年魔珠〗',331,50);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj40','craft',0,'〖金豆〗',127,6);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj40','craft',0,'〖百年魔珠〗',331,100);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj41','craft',0,'〖金豆〗',127,3);
INSERT INTO xy_furniture_cost (furniture_code,cost_kind,from_level,item_name,item_legacy_id,qty) VALUES ('jj41','craft',0,'〖百年魔珠〗',331,100);

-- 管家房 NPC 显示名与原文对齐（仍用 legacy_id=990001，避免改地图编号）
UPDATE npc_def SET name='管家' WHERE legacy_id=990001;


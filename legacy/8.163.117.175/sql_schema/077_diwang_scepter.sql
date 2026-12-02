-- 077：主人房专属家具【帝王权杖】目录、专用摆放位，以及物品 9313〖帝王权杖〗的使用效果。
-- 请在 phpMyAdmin 里先点开游戏所用的数据库再导入，不要依赖脚本里的库名。
-- 可重复导入。
-- 本文件只登记权杖定义，不会给其它房子发放权杖实例。
-- 仅当已有住宅的房名是「大唐帝王宫」（可带【】或〖〗）或 instance_code 为
-- official_datang_diwanggong / datang_diwanggong 时，才给该房主补种一件已摆放的权杖。
-- 本文件不创建「大唐帝王宫」房屋实例，也不出售 88888 金豆新房。
-- 权杖不进管家打造商店。升级在管家处进行，每升 1 级消耗 1 个物品 9313；
-- 属性目前只记录了各元素+200，不按等级递增。max_level=1000 只是内部保护上限，不是已核实的官方数据。
SET NAMES utf8mb4;

ALTER TABLE xy_furniture_def
  MODIFY COLUMN currency VARCHAR(20) NOT NULL DEFAULT 'silver';

-- 主人房专用摆放位（不占用现有床位等槽）
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES
('master','master_diwang_quanzhang','帝王权杖位','decoration',90,1);

-- 家具定义
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'master_diwang_quanzhang','【帝王权杖】','decoration','主人房专属家具，冰火雷攻防各+200',1000,0,'silver',1,90
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='master_diwang_quanzhang');
UPDATE xy_furniture_def
SET name='【帝王权杖】',category='decoration',description='主人房专属家具，冰火雷攻防各+200',
    max_level=1000,base_price=0,currency='silver',enabled=1,sort_order=90
WHERE code='master_diwang_quanzhang';

INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code)
SELECT id,'master' FROM xy_furniture_def WHERE code='master_diwang_quanzhang';

-- 只登记 1 级属性（已记录的各元素+200）。升级后仍用这一档，不编造每级曲线。
DELETE a FROM xy_furniture_attr a
INNER JOIN xy_furniture_def d ON d.id=a.furniture_id
WHERE d.code='master_diwang_quanzhang';

INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'atk_ice',200,'flat' FROM xy_furniture_def WHERE code='master_diwang_quanzhang';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'atk_fire',200,'flat' FROM xy_furniture_def WHERE code='master_diwang_quanzhang';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'atk_thunder',200,'flat' FROM xy_furniture_def WHERE code='master_diwang_quanzhang';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'def_ice',200,'flat' FROM xy_furniture_def WHERE code='master_diwang_quanzhang';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'def_fire',200,'flat' FROM xy_furniture_def WHERE code='master_diwang_quanzhang';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'def_thunder',200,'flat' FROM xy_furniture_def WHERE code='master_diwang_quanzhang';

-- 开通背包使用效果。不改 052 已对齐参考服的物品说明，也不改物品名称。
UPDATE item_def
SET usable=1, effect_type='house_scepter', consume_on_use=1
WHERE id=9313;

-- 给已有「大唐帝王宫」房主补种一件已摆放权杖（其它房子不发）
INSERT INTO xy_player_furniture (player_id,furniture_id,furniture_level,item_status,acquired_at)
SELECT ph.player_id, fd.id, 1, 'placed', NOW()
FROM xy_player_house ph
INNER JOIN xy_house_instance hi ON hi.id=ph.house_instance_id
INNER JOIN xy_furniture_def fd ON fd.code='master_diwang_quanzhang'
WHERE ph.ownership_status='active'
  AND (
    REPLACE(REPLACE(REPLACE(REPLACE(hi.house_name,'【',''),'】',''),'〖',''),'〗','')='大唐帝王宫'
    OR hi.instance_code IN ('official_datang_diwanggong','datang_diwanggong')
  )
  AND NOT EXISTS (
    SELECT 1 FROM xy_player_furniture pf
    WHERE pf.player_id=ph.player_id AND pf.furniture_id=fd.id
      AND pf.item_status IN ('inventory','placed')
  );

INSERT INTO xy_house_furniture (player_house_id,player_id,player_furniture_id,room_code,slot_id,is_placed,placed_at)
SELECT ph.id, ph.player_id, pf.id, 'master', sl.id, 1, NOW()
FROM xy_player_house ph
INNER JOIN xy_house_instance hi ON hi.id=ph.house_instance_id
INNER JOIN xy_furniture_def fd ON fd.code='master_diwang_quanzhang'
INNER JOIN xy_player_furniture pf
        ON pf.player_id=ph.player_id AND pf.furniture_id=fd.id AND pf.item_status IN ('inventory','placed')
INNER JOIN xy_house_slot_def sl
        ON sl.room_code='master' AND sl.slot_code='master_diwang_quanzhang' AND sl.enabled=1
WHERE ph.ownership_status='active'
  AND (
    REPLACE(REPLACE(REPLACE(REPLACE(hi.house_name,'【',''),'】',''),'〖',''),'〗','')='大唐帝王宫'
    OR hi.instance_code IN ('official_datang_diwanggong','datang_diwanggong')
  )
  AND NOT EXISTS (
    SELECT 1 FROM xy_house_furniture hf
    WHERE hf.player_furniture_id=pf.id
       OR (hf.player_house_id=ph.id AND hf.slot_id=sl.id)
  );

UPDATE xy_player_furniture pf
INNER JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id
INNER JOIN xy_furniture_def fd ON fd.id=pf.furniture_id AND fd.code='master_diwang_quanzhang'
SET pf.item_status='placed';

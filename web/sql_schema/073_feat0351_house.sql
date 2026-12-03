-- 073：四大街官宅（青龙/玄武/朱雀/白虎居）可购买、有所有权才能进入。
-- 找不到用户 46.5MB 家具压缩包，本文件只用现有住宅/家具表。可重复导入。请在 070 之后导入。
SET NAMES utf8mb4;
USE `hxxy`;

-- 确保官宅定义存在
INSERT INTO xy_house_def (code,name,house_type,description,base_price,currency,max_furniture,enabled,sort_order)
SELECT 'official_street','官居','official','长安四大街官宅',188000000,'silver',40,1,30
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM xy_house_def WHERE house_type='official' AND enabled=1 LIMIT 1);

SET @odef := (SELECT id FROM xy_house_def WHERE house_type='official' AND enabled=1 ORDER BY id LIMIT 1);

-- 售价字段（若未加过）
SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='xy_house_instance' AND COLUMN_NAME='sale_price');
SET @s := IF(@c=0, 'ALTER TABLE xy_house_instance ADD COLUMN sale_price DECIMAL(18,2) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='xy_house_instance' AND COLUMN_NAME='sale_currency');
SET @s := IF(@c=0, 'ALTER TABLE xy_house_instance ADD COLUMN sale_currency VARCHAR(20) NOT NULL DEFAULT ''silver''', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- 四套官居：不填 world_map 以免与 NPC 入口重复画链接；从房屋管理员处购买，从四街 NPC 进入
INSERT INTO xy_house_instance (house_def_id,instance_code,house_name,world_map_code,location_code,location_name,entry_enabled,access_mode,instance_status,sale_price,sale_currency)
SELECT @odef,'official_qinglong','青龙居','','','青龙大街',1,'private','available',188000000,'silver'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM xy_house_instance WHERE instance_code='official_qinglong');
INSERT INTO xy_house_instance (house_def_id,instance_code,house_name,world_map_code,location_code,location_name,entry_enabled,access_mode,instance_status,sale_price,sale_currency)
SELECT @odef,'official_xuanwu','玄武居','','','玄武大街',1,'private','available',188000000,'silver'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM xy_house_instance WHERE instance_code='official_xuanwu');
INSERT INTO xy_house_instance (house_def_id,instance_code,house_name,world_map_code,location_code,location_name,entry_enabled,access_mode,instance_status,sale_price,sale_currency)
SELECT @odef,'official_zhuque','朱雀居','','','朱雀大街',1,'private','available',188000000,'silver'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM xy_house_instance WHERE instance_code='official_zhuque');
INSERT INTO xy_house_instance (house_def_id,instance_code,house_name,world_map_code,location_code,location_name,entry_enabled,access_mode,instance_status,sale_price,sale_currency)
SELECT @odef,'official_baihu','白虎居','','','白虎大街',1,'private','available',188000000,'silver'
FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM xy_house_instance WHERE instance_code='official_baihu');

SELECT instance_code,house_name,instance_status,sale_price FROM xy_house_instance WHERE instance_code LIKE 'official_%';

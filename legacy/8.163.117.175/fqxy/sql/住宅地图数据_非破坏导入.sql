-- 住宅地图数据（dtx=92）
-- 只新增/更新 dtx=92 的地图；不会清空其他地图表或旧地图数据。
-- 前提：已安装 sql_schema/015_map_npc_quest.sql 与 sql_schema/022_map_rebuild_schema.sql。
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO map_zone (dtx,map_key,name)
VALUES (92,'house','住宅内部')
ON DUPLICATE KEY UPDATE map_key=VALUES(map_key),name=VALUES(name);

INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES
(92,0,'会客大厅','这是主人用来会客的大厅！',NULL,NULL),
(92,1,'珠宝阁','这里是住宅的珠宝阁。',NULL,NULL),
(92,2,'演武厅','这里是住宅的演武厅。',NULL,NULL),
(92,3,'管家房','管家在这里为主人打理住宅事务。',NULL,NULL),
(92,4,'大宴会厅','这里是住宅的大宴会厅。',NULL,NULL),
(92,5,'钓鱼阁','这里是住宅的钓鱼阁。',NULL,NULL),
(92,6,'主人房','这里是住宅主人的私人房间。',NULL,NULL),
(92,7,'房屋仓库','这里存放住宅中的物品。',NULL,NULL),
(92,8,'炼丹室','这里是住宅的炼丹室。',NULL,NULL),
(92,9,'书房','这里是住宅的书房。',NULL,NULL),
(92,10,'浴室','这里是住宅的浴室。',NULL,NULL)
ON DUPLICATE KEY UPDATE name=VALUES(name),descr=VALUES(descr),monster_inc=NULL,include_before=NULL;

-- 仅替换住宅区自己的出口，其他地图出口不受影响。
DELETE FROM map_exit WHERE dtx=92;
INSERT INTO map_exit (dtx,dty,dir,name,label,to_dtx,to_dty) VALUES
(92,0,'up','珠宝阁',NULL,92,1),
(92,0,'down','演武厅',NULL,92,2),
(92,0,'left','管家房',NULL,92,3),
(92,0,'right','大宴会厅',NULL,92,4),
(92,0,'out','进入开封广场','进入开封广场',70,0),
(92,1,'down','会客大厅',NULL,92,0),
(92,1,'right','钓鱼阁',NULL,92,5),
(92,2,'up','会客大厅',NULL,92,0),
(92,2,'down','主人房',NULL,92,6),
(92,2,'left','炼丹室',NULL,92,8),
(92,3,'up','会客大厅',NULL,92,0),
(92,3,'right','房屋仓库',NULL,92,7),
(92,4,'left','会客大厅',NULL,92,0),
(92,4,'up','书房',NULL,92,9),
(92,5,'left','珠宝阁',NULL,92,1),
(92,6,'up','演武厅',NULL,92,2),
(92,6,'down','浴室',NULL,92,10),
(92,7,'left','管家房',NULL,92,3),
(92,8,'right','演武厅',NULL,92,2),
(92,9,'down','大宴会厅',NULL,92,4),
(92,10,'up','主人房',NULL,92,6);

-- 管家作为原版地图 NPC，点击后仍进入原版 NPC 页面 7。
INSERT INTO npc_def (legacy_id,name,page,color,talk)
SELECT 990001,'管家',7,'blue','主人,有什么我能帮助你的吗？'
WHERE NOT EXISTS (SELECT 1 FROM npc_def WHERE legacy_id=990001);
UPDATE npc_def SET name='管家',page=7,color='blue',talk='主人,有什么我能帮助你的吗？' WHERE legacy_id=990001;
DELETE FROM map_npc WHERE dtx=92 AND dty=3;
INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
SELECT 92,3,1,id,'below_img' FROM npc_def WHERE legacy_id=990001 ORDER BY id DESC LIMIT 1;

COMMIT;

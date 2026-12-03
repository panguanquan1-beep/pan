-- 074：会客大厅七件家具（实录名称与点击文案），并按参考服调整大厅出口与描述。
-- 可重复导入。请在 073_feat0351_house.sql 之后执行。
-- 请在 phpMyAdmin 里先点开游戏所用的数据库再导入。
-- 本文件只登记大厅出口/描述和那 7 件的目录定义，不会往玩家房子里摆家具。
SET NAMES utf8mb4;

ALTER TABLE xy_furniture_def
  MODIFY COLUMN currency VARCHAR(20) NOT NULL DEFAULT 'silver';

-- 会客大厅描述（实录）
UPDATE xy_house_room_def SET description='这是主人用来会客的大厅！' WHERE room_code='hall';
UPDATE map_loc SET descr='这是主人用来会客的大厅！' WHERE dtx=92 AND dty=0;

-- 会客大厅四向出口按参考：上珠宝阁、下演武厅、左管家房、右大宴会厅
UPDATE map_exit SET name='珠宝阁', to_dtx=92, to_dty=1 WHERE dtx=92 AND dty=0 AND dir='up';
UPDATE map_exit SET name='演武厅', to_dtx=92, to_dty=2 WHERE dtx=92 AND dty=0 AND dir='down';
UPDATE map_exit SET name='管家房', to_dtx=92, to_dty=3 WHERE dtx=92 AND dty=0 AND dir='left';
UPDATE map_exit SET name='大宴会厅', to_dtx=92, to_dty=4 WHERE dtx=92 AND dty=0 AND dir='right';

-- 邻房返回会客大厅：只在该方向空闲时补上，避免覆盖已有出口（如管家房右=房屋仓库）
DELETE FROM map_exit WHERE dtx=92 AND dty=1 AND dir='down';
INSERT INTO map_exit (dtx,dty,dir,name,to_dtx,to_dty) VALUES (92,1,'down','会客大厅',92,0);
DELETE FROM map_exit WHERE dtx=92 AND dty=2 AND dir='up';
INSERT INTO map_exit (dtx,dty,dir,name,to_dtx,to_dty) VALUES (92,2,'up','会客大厅',92,0);
DELETE FROM map_exit WHERE dtx=92 AND dty=4 AND dir='left';
INSERT INTO map_exit (dtx,dty,dir,name,to_dtx,to_dty) VALUES (92,4,'left','会客大厅',92,0);
-- 珠宝阁/演武厅/大宴会厅原先指向大厅的旧方向不再作为回厅出口
DELETE FROM map_exit WHERE dtx=92 AND dty=1 AND dir='left' AND name='会客大厅';
DELETE FROM map_exit WHERE dtx=92 AND dty=2 AND dir='right' AND name='会客大厅';
DELETE FROM map_exit WHERE dtx=92 AND dty=4 AND dir='down' AND name='会客大厅';

-- 确保大厅外部门存在
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty)
SELECT 92,0,'out','进入开封广场','进入开封广场',4,70,0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM map_exit WHERE dtx=92 AND dty=0 AND dir='out');
UPDATE map_exit SET name='进入开封广场',label='进入开封广场',to_dtx=70,to_dty=0 WHERE dtx=92 AND dty=0 AND dir='out';

-- 房间连接表与地图出口对齐（管家房仍保留 up=大厅，避免抢走 right=仓库）
UPDATE xy_house_room_link SET to_room_code='jewelry' WHERE from_room_code='hall' AND direction='up';
UPDATE xy_house_room_link SET to_room_code='training' WHERE from_room_code='hall' AND direction='down';
UPDATE xy_house_room_link SET to_room_code='butler' WHERE from_room_code='hall' AND direction='left';
UPDATE xy_house_room_link SET to_room_code='banquet' WHERE from_room_code='hall' AND direction='right';
DELETE FROM xy_house_room_link WHERE from_room_code='jewelry' AND direction='left' AND to_room_code='hall';
DELETE FROM xy_house_room_link WHERE from_room_code='training' AND direction='right' AND to_room_code='hall';
DELETE FROM xy_house_room_link WHERE from_room_code='banquet' AND direction='down' AND to_room_code='hall';
INSERT INTO xy_house_room_link (from_room_code,direction,to_room_code,sort_order,enabled)
SELECT 'jewelry','down','hall',1,1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM xy_house_room_link WHERE from_room_code='jewelry' AND direction='down');
INSERT INTO xy_house_room_link (from_room_code,direction,to_room_code,sort_order,enabled)
SELECT 'training','up','hall',1,1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM xy_house_room_link WHERE from_room_code='training' AND direction='up');
INSERT INTO xy_house_room_link (from_room_code,direction,to_room_code,sort_order,enabled)
SELECT 'banquet','left','hall',1,1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM xy_house_room_link WHERE from_room_code='banquet' AND direction='left');

-- 七个大厅摆放位
INSERT IGNORE INTO xy_house_slot_def (room_code,slot_code,slot_name,furniture_category,sort_order,enabled) VALUES
('hall','hall_hundun_jing','混沌宝石镜位','decoration',10,1),
('hall','hall_couplet_shang','上联位','wall',11,1),
('hall','hall_couplet_xia','下联位','wall',12,1),
('hall','hall_couplet_heng','横批位','wall',13,1),
('hall','hall_qilin_pingfeng','麒麟宝石屏风位','screen',14,1),
('hall','hall_tieye_menshen','铁叶门神位','wall',15,1),
('hall','hall_luohan_tu','罗汉迎客图位','wall',16,1);

-- 七件家具定义（按实录名；属性按点击页数字）
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'hall_hundun_jing','混沌宝石镜','decoration','会客大厅家具',1,0,'silver',1,10
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='hall_hundun_jing');
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'hall_couplet_shang','上联：门迎四海千重福','wall','会客大厅家具',1,0,'silver',1,11
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='hall_couplet_shang');
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'hall_couplet_xia','下联：户纳乾坤万里财','wall','会客大厅家具',1,0,'silver',1,12
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='hall_couplet_xia');
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'hall_couplet_heng','横批：财福万千','wall','会客大厅家具',1,0,'silver',1,13
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='hall_couplet_heng');
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'hall_qilin_pingfeng','麒麟宝石屏风','screen','会客大厅家具',1,0,'silver',1,14
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='hall_qilin_pingfeng');
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'hall_tieye_menshen','铁叶门神','wall','会客大厅家具',1,0,'silver',1,15
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='hall_tieye_menshen');
INSERT INTO xy_furniture_def (code,name,category,description,max_level,base_price,currency,enabled,sort_order)
SELECT 'hall_luohan_tu','罗汉迎客图','wall','会客大厅家具',1,0,'silver',1,16
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM xy_furniture_def WHERE code='hall_luohan_tu');

UPDATE xy_furniture_def SET name='混沌宝石镜',category='decoration',enabled=1,sort_order=10 WHERE code='hall_hundun_jing';
UPDATE xy_furniture_def SET name='上联：门迎四海千重福',category='wall',enabled=1,sort_order=11 WHERE code='hall_couplet_shang';
UPDATE xy_furniture_def SET name='下联：户纳乾坤万里财',category='wall',enabled=1,sort_order=12 WHERE code='hall_couplet_xia';
UPDATE xy_furniture_def SET name='横批：财福万千',category='wall',enabled=1,sort_order=13 WHERE code='hall_couplet_heng';
UPDATE xy_furniture_def SET name='麒麟宝石屏风',category='screen',enabled=1,sort_order=14 WHERE code='hall_qilin_pingfeng';
UPDATE xy_furniture_def SET name='铁叶门神',category='wall',enabled=1,sort_order=15 WHERE code='hall_tieye_menshen';
UPDATE xy_furniture_def SET name='罗汉迎客图',category='wall',enabled=1,sort_order=16 WHERE code='hall_luohan_tu';

-- 房间与属性
INSERT IGNORE INTO xy_furniture_room (furniture_id,room_code)
SELECT id,'hall' FROM xy_furniture_def WHERE code IN (
  'hall_hundun_jing','hall_couplet_shang','hall_couplet_xia','hall_couplet_heng',
  'hall_qilin_pingfeng','hall_tieye_menshen','hall_luohan_tu'
);

DELETE a FROM xy_furniture_attr a
INNER JOIN xy_furniture_def d ON d.id=a.furniture_id
WHERE d.code IN (
  'hall_hundun_jing','hall_couplet_shang','hall_couplet_xia','hall_couplet_heng',
  'hall_qilin_pingfeng','hall_tieye_menshen','hall_luohan_tu'
);

INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'matk',22688,'flat' FROM xy_furniture_def WHERE code='hall_hundun_jing';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'hp',118888,'flat' FROM xy_furniture_def WHERE code='hall_couplet_shang';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'hp',118888,'flat' FROM xy_furniture_def WHERE code='hall_couplet_xia';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'hp',118888,'flat' FROM xy_furniture_def WHERE code='hall_couplet_heng';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'atk',38329,'flat' FROM xy_furniture_def WHERE code='hall_qilin_pingfeng';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'hp',1418888,'flat' FROM xy_furniture_def WHERE code='hall_tieye_menshen';
INSERT INTO xy_furniture_attr (furniture_id,level,attr_key,attr_value,value_type)
SELECT id,1,'def',488766,'flat' FROM xy_furniture_def WHERE code='hall_luohan_tu';

-- 住宅会客大厅外部出口修复
-- 只调整 dtx=92 的住宅地图出口，不清理或重导入其他地图。
SET NAMES utf8mb4;

-- 允许数据化地图使用一个非方向出口 key：out。
-- 当前基础结构的 022_map_rebuild_schema.sql 已将 dir 改为 VARCHAR(16)，此句同时兼容早期 ENUM 结构。
ALTER TABLE map_exit MODIFY dir VARCHAR(16) NOT NULL;

START TRANSACTION;
DELETE FROM map_exit WHERE dtx=92 AND dty=0 AND dir='out';
INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty)
VALUES (92,0,'out','进入开封广场','进入开封广场',4,70,0);
COMMIT;

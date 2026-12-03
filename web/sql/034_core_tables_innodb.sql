-- 《西游踏凌霄》：核心表事务化与唯一玩家键
-- 先检查重复数据；只要任意检查返回记录，就先停止并人工处理重复记录。
SELECT wjid, COUNT(*) AS row_count FROM all_zt GROUP BY wjid HAVING COUNT(*) > 1;
SELECT wjid, COUNT(*) AS row_count FROM all_yl GROUP BY wjid HAVING COUNT(*) > 1;

-- 下列动态 SQL 可重复执行；已存在同名唯一索引时会跳过。
SET @has_zt_uq = (SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema=DATABASE() AND table_name='all_zt' AND index_name='uq_all_zt_wjid');
SET @ddl_zt_uq = IF(@has_zt_uq=0, 'ALTER TABLE all_zt ADD UNIQUE KEY uq_all_zt_wjid (wjid)', 'SELECT 1');
PREPARE stmt_zt_uq FROM @ddl_zt_uq; EXECUTE stmt_zt_uq; DEALLOCATE PREPARE stmt_zt_uq;

SET @has_yl_uq = (SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema=DATABASE() AND table_name='all_yl' AND index_name='uq_all_yl_wjid');
SET @ddl_yl_uq = IF(@has_yl_uq=0, 'ALTER TABLE all_yl ADD UNIQUE KEY uq_all_yl_wjid (wjid)', 'SELECT 1');
PREPARE stmt_yl_uq FROM @ddl_yl_uq; EXECUTE stmt_yl_uq; DEALLOCATE PREPARE stmt_yl_uq;

-- 旧库导出中 all_zt / all_yl 为 MyISAM，原事务无法回滚；转为 InnoDB 后，
-- 银两扣款与住宅/家具购买可处于同一事务中，避免扣款成功但购买失败。
ALTER TABLE all_zt ENGINE=InnoDB;
ALTER TABLE all_yl ENGINE=InnoDB;

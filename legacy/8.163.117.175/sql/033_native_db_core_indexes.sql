-- 西游踏凌霄：核心共享表唯一索引
-- 用途：确保一个玩家在 all_zt / all_yl 中只有一条核心记录。
-- 执行前先运行下方两条检查语句；若返回记录，先处理重复行，不要直接执行 ALTER。

-- 重复检查（正常应返回空结果）
SELECT wjid, COUNT(*) AS row_count
FROM all_zt
GROUP BY wjid
HAVING COUNT(*) > 1;

SELECT wjid, COUNT(*) AS row_count
FROM all_yl
GROUP BY wjid
HAVING COUNT(*) > 1;

-- 两条重复检查均为空时，再执行以下索引。
ALTER TABLE all_zt ADD UNIQUE KEY uq_all_zt_wjid (wjid);
ALTER TABLE all_yl ADD UNIQUE KEY uq_all_yl_wjid (wjid);

-- 补齐国家表里写入代码已经用到、最初建表却漏掉的两列。
-- 在目标库直接执行，不要指定库名。可重复执行。
--
-- 等价的两条语句：
-- ALTER TABLE country_claim ADD COLUMN qty INT NOT NULL DEFAULT 0;
-- ALTER TABLE country_war_city ADD COLUMN last_week VARCHAR(10) NOT NULL DEFAULT '';
--
-- qty 默认 0：原来的每日领取行没有数量，按 0 计，不把旧记录算成已经兑换过。
-- last_week 默认空字符串：还没结算过的城，不写成 NULL。

SET @db := DATABASE();

SET @has_qty := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'country_claim' AND COLUMN_NAME = 'qty'
);
SET @sql_qty := IF(
    @has_qty = 0,
    'ALTER TABLE country_claim ADD COLUMN qty INT NOT NULL DEFAULT 0',
    'SELECT 1'
);
PREPARE stmt_qty FROM @sql_qty;
EXECUTE stmt_qty;
DEALLOCATE PREPARE stmt_qty;

SET @has_week := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'country_war_city' AND COLUMN_NAME = 'last_week'
);
SET @sql_week := IF(
    @has_week = 0,
    'ALTER TABLE country_war_city ADD COLUMN last_week VARCHAR(10) NOT NULL DEFAULT ''''',
    'SELECT 1'
);
PREPARE stmt_week FROM @sql_week;
EXECUTE stmt_week;
DEALLOCATE PREPARE stmt_week;

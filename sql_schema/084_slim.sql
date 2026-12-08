-- 游戏库瘦身。账号库 xxjyuser 不动：登录表留在那边。
-- 可重复执行。打开游戏时也会做同样的事，这份是手动执行用的。
--
-- 丢掉的是备份表，和两张没有代码读取、而且是空的旧表。
-- 游戏库里那张没有 username、也没有数据的 o_user_list 是空壳，删掉。
-- 有 username 或已经有账号的 o_user_list 一律保留。
-- phpMyAdmin 扫出来的 ip 记录不是游戏数据，从状态表清掉。
-- 旧的一人一表（例如 cw10000044）由游戏启动时并进 xy_player_* 再删除。

DROP TABLE IF EXISTS bak_monster_drop_punch_20261124;
DROP TABLE IF EXISTS item_def_bak_113_20261116;
DROP TABLE IF EXISTS map_exit_bak_bjt_20261123;
DROP TABLE IF EXISTS map_loc_bak_bjt_20261123;
DROP TABLE IF EXISTS monster_def_bak_100_20261116;
DROP TABLE IF EXISTS monster_def_bak_103_20261116;
DROP TABLE IF EXISTS monster_def_bak_111_20261116;
DROP TABLE IF EXISTS xy_player_jnn_backup_before_skill_id_split_20261117;

-- 空表才删。有数据就留着。
SET @n := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'player_ini_kv'
);
SET @empty_ini := 1;
SET @sql := IF(@n = 0, 'SELECT 1', 'SELECT COUNT(*) INTO @empty_ini FROM player_ini_kv');
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;
SET @sql := IF(@n > 0 AND @empty_ini = 0, 'DROP TABLE player_ini_kv', 'SELECT 1');
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;

SET @n := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'player_ini_meta'
);
SET @empty_meta := 1;
SET @sql := IF(@n = 0, 'SELECT 1', 'SELECT COUNT(*) INTO @empty_meta FROM player_ini_meta');
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;
SET @sql := IF(@n > 0 AND @empty_meta = 0, 'DROP TABLE player_ini_meta', 'SELECT 1');
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;

SET @n := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'o_user_list'
);
SET @has_user := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'o_user_list' AND COLUMN_NAME = 'username'
);
SET @rows := 1;
SET @sql := IF(@n = 0 OR @has_user > 0, 'SELECT 1', 'SELECT COUNT(*) INTO @rows FROM o_user_list');
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;
SET @sql := IF(@n > 0 AND @has_user = 0 AND @rows = 0, 'DROP TABLE o_user_list', 'SELECT 1');
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;

SET @store := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'game_state_store'
);
SET @kv := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'game_state_kv'
);
SET @sql := IF(@store = 0 OR @kv = 0, 'SELECT 1',
    "DELETE kv FROM game_state_kv kv INNER JOIN game_state_store s ON s.path_hash = kv.path_hash WHERE s.path_key LIKE '%phpmyadmin%'");
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;

SET @txt := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'game_state_text'
);
SET @sql := IF(@store = 0 OR @txt = 0, 'SELECT 1',
    "DELETE tx FROM game_state_text tx INNER JOIN game_state_store s ON s.path_hash = tx.path_hash WHERE s.path_key LIKE '%phpmyadmin%'");
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;

SET @sql := IF(@store = 0, 'SELECT 1',
    "DELETE s FROM game_state_store s WHERE s.path_key LIKE '%phpmyadmin%'");
PREPARE slim_stmt FROM @sql;
EXECUTE slim_stmt;
DEALLOCATE PREPARE slim_stmt;

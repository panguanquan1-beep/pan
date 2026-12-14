-- 085：GM 后台自己的两张表，以及掉落数量上限。
-- 在游戏库执行。可重复导入。不删除、不改写任何玩家数据。
-- 账号库里的 gmuser 若还没有，后台第一次打开登录页时会自己建好，不必在这里建。
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS gm_czrz (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    gmzh VARCHAR(64) NOT NULL DEFAULT '' COMMENT 'GM账号',
    czlx VARCHAR(32) NOT NULL DEFAULT '' COMMENT '操作类型',
    mb VARCHAR(80) NOT NULL DEFAULT '' COMMENT '目标',
    nr VARCHAR(500) NOT NULL DEFAULT '' COMMENT '内容',
    ip VARCHAR(64) NOT NULL DEFAULT '',
    cjsj TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '时间',
    PRIMARY KEY (id),
    KEY idx_cjsj (cjsj)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS gm_fwq (
    j VARCHAR(32) NOT NULL COMMENT '键',
    z TEXT NOT NULL COMMENT '值',
    bz VARCHAR(80) NOT NULL DEFAULT '' COMMENT '备注',
    PRIMARY KEY (j)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 掉落数量：qty 是最少，qty_max 是最多。qty_max 为空时游戏仍按固定数量掉。
SET @you_biao := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'monster_drop'
);
SET @you_lie := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'monster_drop' AND COLUMN_NAME = 'qty_max'
);
SET @sql := IF(@you_biao > 0 AND @you_lie = 0,
    'ALTER TABLE monster_drop ADD COLUMN qty_max INT NULL DEFAULT NULL',
    'SELECT 1');
PREPARE gmht_stmt FROM @sql;
EXECUTE gmht_stmt;
DEALLOCATE PREPARE gmht_stmt;

-- 旧 GM 口令是 32 位，新口令更长。只加长字段，不改已有口令。
SET @you_gm := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gmuser' AND COLUMN_NAME = 'password'
      AND CHARACTER_MAXIMUM_LENGTH < 60
);
SET @sql2 := IF(@you_gm > 0, 'ALTER TABLE gmuser MODIFY password VARCHAR(255) NOT NULL', 'SELECT 1');
PREPARE gmht_stmt2 FROM @sql2;
EXECUTE gmht_stmt2;
DEALLOCATE PREPARE gmht_stmt2;

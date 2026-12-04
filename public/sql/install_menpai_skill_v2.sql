-- 《西游踏凌霄》三门派师门技能替换（PHP 5.6 / MySQL 5.7）
-- 功能：备份原技能表、增加熟练度字段、清除旧三门派技能并按当前门派发放新技能。
-- 本脚本有迁移标记：成功执行后再次导入不会重置熟练度。
-- 请在 hxxy 数据库中执行。

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `game_migration_log` (
  `migration_key` varchar(100) NOT NULL,
  `applied` tinyint(1) NOT NULL DEFAULT '0',
  `applied_at` datetime DEFAULT NULL,
  PRIMARY KEY (`migration_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `game_migration_log` (`migration_key`, `applied`, `applied_at`)
VALUES ('menpai_skill_replace_20261114_v1', 0, NULL);

-- 完整备份当前技能表（保留所有玩家技能，不只备份师门技能）。
CREATE TABLE IF NOT EXISTS `xy_player_jnn_backup_before_menpai_skill_v2` LIKE `xy_player_jnn`;
SET @menpai_backup_rows := (SELECT COUNT(*) FROM `xy_player_jnn_backup_before_menpai_skill_v2`);
SET @menpai_backup_sql := IF(
  @menpai_backup_rows = 0,
  'INSERT INTO `xy_player_jnn_backup_before_menpai_skill_v2` (`id`, `jnid`, `jndj`, `wjid`) SELECT `id`, `jnid`, `jndj`, `wjid` FROM `xy_player_jnn`',
  'SELECT ''skill backup already exists; keep original snapshot'''
);
PREPARE menpai_backup_stmt FROM @menpai_backup_sql;
EXECUTE menpai_backup_stmt;
DEALLOCATE PREPARE menpai_backup_stmt;

-- 增加熟练度字段；重复执行时不会重复添加。
SET @menpai_skill_has_jnjy := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'xy_player_jnn'
    AND COLUMN_NAME = 'jnjy'
);
SET @menpai_skill_ddl := IF(
  @menpai_skill_has_jnjy = 0,
  'ALTER TABLE `xy_player_jnn` ADD COLUMN `jnjy` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT ''技能熟练度'' AFTER `jndj`',
  'SELECT ''jnjy column already exists'''
);
PREPARE menpai_skill_stmt FROM @menpai_skill_ddl;
EXECUTE menpai_skill_stmt;
DEALLOCATE PREPARE menpai_skill_stmt;

-- 只在迁移尚未完成时清理原三门派技能 ID：将军府4/5、龙宫7/8、方寸山11/12。
-- 通用技能1/2/3/15以及月宫、普陀山等其他技能不动。
DELETE FROM `xy_player_jnn`
WHERE `jnid` IN (4, 5, 7, 8, 11, 12)
  AND EXISTS (
    SELECT 1 FROM `game_migration_log`
    WHERE `migration_key` = 'menpai_skill_replace_20261114_v1' AND `applied` = 0
  );

-- 按 all_zt.mpp 发放每个玩家所属门派的两项新技能，等级从1级、熟练度0开始。
-- all_zt.mpp：1=将军府，2=龙宫，4=方寸山。
INSERT INTO `xy_player_jnn` (`id`, `jnid`, `jndj`, `jnjy`, `wjid`)
SELECT COALESCE(MAX(`s`.`id`), 0) + 1,
       CASE `z`.`mpp` WHEN 1 THEN 4 WHEN 2 THEN 7 WHEN 4 THEN 11 END,
       1, 0, `z`.`wjid`
FROM `all_zt` AS `z`
LEFT JOIN `xy_player_jnn` AS `s` ON `s`.`wjid` = `z`.`wjid`
WHERE `z`.`mpp` IN (1, 2, 4)
  AND EXISTS (
    SELECT 1 FROM `game_migration_log`
    WHERE `migration_key` = 'menpai_skill_replace_20261114_v1' AND `applied` = 0
  )
GROUP BY `z`.`wjid`, `z`.`mpp`;

INSERT INTO `xy_player_jnn` (`id`, `jnid`, `jndj`, `jnjy`, `wjid`)
SELECT COALESCE(MAX(`s`.`id`), 0) + 1,
       CASE `z`.`mpp` WHEN 1 THEN 5 WHEN 2 THEN 8 WHEN 4 THEN 12 END,
       1, 0, `z`.`wjid`
FROM `all_zt` AS `z`
LEFT JOIN `xy_player_jnn` AS `s` ON `s`.`wjid` = `z`.`wjid`
WHERE `z`.`mpp` IN (1, 2, 4)
  AND EXISTS (
    SELECT 1 FROM `game_migration_log`
    WHERE `migration_key` = 'menpai_skill_replace_20261114_v1' AND `applied` = 0
  )
GROUP BY `z`.`wjid`, `z`.`mpp`;

UPDATE `game_migration_log`
SET `applied` = 1, `applied_at` = NOW()
WHERE `migration_key` = 'menpai_skill_replace_20261114_v1' AND `applied` = 0;

-- 完成后检查：每名1/2/4门派玩家应有两项对应新技能。
SELECT `z`.`wjid`, `z`.`username`, `z`.`mpp`,
       GROUP_CONCAT(CONCAT(`s`.`jnid`, ':', `s`.`jndj`, '/', `s`.`jnjy`) ORDER BY `s`.`jnid`) AS `师门技能(技能ID:等级/熟练度)`
FROM `all_zt` AS `z`
LEFT JOIN `xy_player_jnn` AS `s`
  ON `s`.`wjid` = `z`.`wjid` AND `s`.`jnid` IN (4, 5, 7, 8, 11, 12)
WHERE `z`.`mpp` IN (1, 2, 4)
GROUP BY `z`.`wjid`, `z`.`username`, `z`.`mpp`
ORDER BY `z`.`wjid`;

SELECT `migration_key`, `applied`, `applied_at`
FROM `game_migration_log`
WHERE `migration_key` = 'menpai_skill_replace_20261114_v1';

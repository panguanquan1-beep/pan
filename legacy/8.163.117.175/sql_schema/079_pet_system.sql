-- 宠物系统：经验/职业/默认技能字段 + 技能表
-- 不要 USE `hxxy`；在目标库直接执行。
-- 可重复执行（先判断列/表是否已存在）。

SET @db := DATABASE();
SET @exists := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='xy_player_cw' AND COLUMN_NAME='cwjy');
SET @sql := IF(@exists=0, 'ALTER TABLE `xy_player_cw` ADD COLUMN `cwjy` BIGINT NOT NULL DEFAULT 0 COMMENT ''宠物经验''', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @exists := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='xy_player_cw' AND COLUMN_NAME='cwzy');
SET @sql := IF(@exists=0, 'ALTER TABLE `xy_player_cw` ADD COLUMN `cwzy` TINYINT NOT NULL DEFAULT 0 COMMENT ''宠物职业 0未选 1将军府 2龙宫 3方寸山''', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @exists := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='xy_player_cw' AND COLUMN_NAME='cwmrjn');
SET @sql := IF(@exists=0, 'ALTER TABLE `xy_player_cw` ADD COLUMN `cwmrjn` VARCHAR(64) NOT NULL DEFAULT '''' COMMENT ''默认主动技能''', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

CREATE TABLE IF NOT EXISTS `xy_player_cwjn` (
  `wjid` bigint(20) NOT NULL DEFAULT 0,
  `cwid` varchar(64) NOT NULL DEFAULT '' COMMENT '宠物键',
  `jnid` int(11) NOT NULL DEFAULT 0 COMMENT '技能id',
  `jnmz` varchar(64) NOT NULL DEFAULT '' COMMENT '技能名',
  `jndj` int(11) NOT NULL DEFAULT 1 COMMENT '技能等级',
  `jnxs` int(11) NOT NULL DEFAULT 1 COMMENT '伤害系数',
  `jnsl` int(11) NOT NULL DEFAULT 0 COMMENT '熟练度',
  `jnlx` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0被动 1主动',
  KEY `idx_wjid_cwid` (`wjid`,`cwid`(32))
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='宠物技能';

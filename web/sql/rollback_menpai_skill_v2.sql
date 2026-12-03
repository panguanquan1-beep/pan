-- 回滚前请确认：这会恢复安装前的全部玩家技能记录，安装后练出的新技能熟练度会被放弃。
-- 执行后还必须恢复本补丁覆盖的 PHP 文件，才能完整回到旧系统。

CREATE TABLE IF NOT EXISTS `xy_player_jnn_after_menpai_skill_v2` LIKE `xy_player_jnn`;
INSERT INTO `xy_player_jnn_after_menpai_skill_v2`
SELECT * FROM `xy_player_jnn`;

DROP TABLE `xy_player_jnn`;
RENAME TABLE `xy_player_jnn_backup_before_menpai_skill_v2` TO `xy_player_jnn`;

DELETE FROM `game_migration_log`
WHERE `migration_key` = 'menpai_skill_replace_20261114_v1';

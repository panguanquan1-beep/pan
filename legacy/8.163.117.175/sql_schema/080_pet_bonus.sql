-- 宠物丹药永久加成与使用次数（按宠物单独计数）
-- 在目标库直接执行，不要指定库名。
-- 可重复执行。

CREATE TABLE IF NOT EXISTS `xy_player_cw_bonus` (
  `wjid` bigint(20) NOT NULL DEFAULT 0,
  `cwid` varchar(64) NOT NULL DEFAULT '' COMMENT '宠物键',
  `attr_key` varchar(64) NOT NULL DEFAULT '',
  `value` bigint(20) NOT NULL DEFAULT 0,
  PRIMARY KEY (`wjid`,`cwid`(32),`attr_key`),
  KEY `idx_wjid_cwid` (`wjid`,`cwid`(32))
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='宠物丹药加成与使用次数';

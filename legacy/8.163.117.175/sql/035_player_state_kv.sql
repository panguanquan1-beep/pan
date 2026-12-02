-- 玩家核心状态表：替代 zt.ini / ztt.ini / yl.ini 的整段文本存储。
-- 所有玩家共用此表，player_id + domain 区分数据归属；不创建玩家独立表。
CREATE TABLE IF NOT EXISTS player_state_kv (
  player_id INT NOT NULL,
  domain VARCHAR(8) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  section_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  field_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL DEFAULT '',
  field_value LONGTEXT NOT NULL,
  seq INT NOT NULL DEFAULT 0,
  PRIMARY KEY (player_id, domain, section_name, field_name),
  KEY idx_player_state_order (player_id, domain, seq),
  KEY idx_player_state_domain (domain, section_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

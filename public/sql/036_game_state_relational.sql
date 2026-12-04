-- 全局配置/地图/玩家外围状态：由整段 INI/JSON 文档迁为共享关系键值表。
-- path_hash 对应 game_state_store.path_hash；同一张表服务全站，不创建按玩家分表。
CREATE TABLE IF NOT EXISTS game_state_kv (
  path_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  section_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  field_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL DEFAULT '',
  field_value LONGTEXT NOT NULL,
  seq INT NOT NULL DEFAULT 0,
  PRIMARY KEY (path_hash, section_name, field_name),
  KEY idx_game_state_order (path_hash, seq)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- 少数扩展名为 .ini、内容却是普通文本的路径（例如 IP 白名单记录）单独存文本值，
-- 不再混入 INI 状态表，也不使用 per-player 文件。
CREATE TABLE IF NOT EXISTS game_state_text (
  path_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  text_value LONGTEXT NOT NULL,
  PRIMARY KEY (path_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

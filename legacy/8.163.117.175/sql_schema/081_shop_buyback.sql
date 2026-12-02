-- 商店回购。卖掉后十分钟内可以按卖出单价买回。过期由商店页清掉。
-- 可重复导入。游戏里第一次卖出也会自己建这张表。
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS shop_buyback (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  player_id INT NOT NULL,
  item_id INT NOT NULL,
  player_item_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
  qty VARCHAR(40) NOT NULL,
  unit_price VARCHAR(40) NOT NULL,
  created_at INT UNSIGNED NOT NULL,
  used TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_shop_bb (player_id, used, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

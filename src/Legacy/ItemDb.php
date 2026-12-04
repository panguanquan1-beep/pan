<?php

/**
 * 旧页面还在用 ItemDb::conn() 和 ItemDb::def() 查游戏库。
 * 发放、银两不再走这里，那些在 BagService。
 */
class ItemDb
{
    public static function conn()
    {
        return \Hxxy\Infrastructure\Db\Database::gameMysqli();
    }

    public static function def($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return null;
        }
        $db = self::conn();
        $st = $db->prepare('SELECT id, name FROM item_def WHERE id = ? LIMIT 1');
        if (!$st) {
            return null;
        }
        $st->bind_param('i', $id);
        if (!$st->execute()) {
            $st->close();
            return null;
        }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ?: null;
    }
}

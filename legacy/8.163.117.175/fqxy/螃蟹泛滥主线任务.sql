-- 《西游踏凌霄》：将“螃蟹泛滥”建立到统一任务系统
-- 先把目标字段改成文本，允许一个任务对应多个怪物编号：335=螃蟹，336=潮水螃蟹。
ALTER TABLE quest_def MODIFY COLUMN goal_ref VARCHAR(100) NULL DEFAULT NULL;

-- 村长旧 NPC 编号为 1。优先取村长家(0,0)上的页面7记录；没有映射时回退到 legacy_id=1 的页面7记录。
SET @chief_npc_id := COALESCE(
    (SELECT n.id
       FROM npc_def n
       INNER JOIN map_npc m ON m.npc_id=n.id AND m.dtx=0 AND m.dty=0
      WHERE n.legacy_id=1
      ORDER BY (n.page<>7), n.id
      LIMIT 1),
    (SELECT n.id FROM npc_def n WHERE n.legacy_id=1 ORDER BY (n.page<>7), n.id LIMIT 1)
);

-- 先确认脚本找到的 NPC。结果必须是非 NULL 的数字。
SELECT @chief_npc_id AS 村长NPC数据库ID;

-- 若任务已经存在，不重复创建。
INSERT INTO quest_def (
    kind, name, min_level, giver_npc, descr, goal_type, goal_ref, goal_qty,
    reward_exp, reward_silver, reward_item, reward_item_qty, next_id, tag,
    area, turnin_npc, done_level, accept_exp, accept_silver, accept_items,
    reward_items, done_text, talk_text, talk_items, in_menu, menu_loc, menu_goto
)
SELECT
    '主线', '螃蟹泛滥', 0, @chief_npc_id,
    '村长请求你清理渔村沙滩上的螃蟹。击败8只螃蟹或潮水螃蟹后，回来向村长复命。',
    'kill', '335,336', 8,
    0, 0, NULL, 0, NULL, '',
    '渔村沙滩', @chief_npc_id, 0, 0, 0, '',
    '', '村长：干得不错！沙滩上的螃蟹已经清理完毕。第一阶段主线任务完成。',
    '', '', 0, '', ''
FROM DUAL
WHERE @chief_npc_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM quest_def
       WHERE kind='主线' AND name='螃蟹泛滥' AND giver_npc=@chief_npc_id
  );

-- 检查创建结果和任务编号。
SELECT id, kind, name, giver_npc, goal_type, goal_ref, goal_qty, turnin_npc
FROM quest_def
WHERE kind='主线' AND name='螃蟹泛滥';

-- 检查三门派玩家是否各有且只有两项对应师门技能。
SELECT z.wjid, z.username, z.mpp,
       COUNT(s.jnid) AS 师门技能数量,
       GROUP_CONCAT(CONCAT(s.jnid, ':', s.jndj, '/', s.jnjy) ORDER BY s.jnid) AS 技能明细
FROM all_zt z
LEFT JOIN xy_player_jnn s
  ON s.wjid=z.wjid
 AND s.jnid IN (4,5,7,8,11,12)
WHERE z.mpp IN (1,2,4)
GROUP BY z.wjid,z.username,z.mpp
ORDER BY z.wjid;

-- 预期：mpp=1 对应 4/5；mpp=2 对应 7/8；mpp=4 对应 11/12；新技能初始等级1、熟练度0。

#!/bin/bash
# 打孔流程 CLI 测试：新装备连续 [打孔+1]，期望自动按 打孔器/强化/高级/特级 各2次，共+8孔，之后链接消失
cd "$(dirname "$0")/.." && cd .. || exit 1
P="sudo docker compose exec -T php php"
ROW=$($P -r 'chdir("/var/www/html/fqxy"); include "./class/iniclass.php"; include "./wp/item_view.php"; ItemDb::give(10000001,8,8,"punch_test"); foreach(array(10,11,12) as $t) ItemDb::give(10000001,$t,3,"punch_test"); ItemDb::give(10000001,9001,1,"punch_test"); $r=ItemDb::bagList(10000001,1); $l=end($r); echo $l["id"];')
BASE=$($P -r "chdir('/var/www/html/fqxy'); include './class/iniclass.php'; include './wp/item_view.php'; \$r=ItemDb::row(10000001,$ROW); echo \$r['holes'];")
ok=0; bad=0
# 自动选档：打孔器x2→强化x2→高级x2→特级x2，第9次没有[打孔+1]
EXP=("〖打孔器〗" "〖打孔器〗" "〖强化打孔器〗" "〖强化打孔器〗" "〖高级打孔器〗" "〖高级打孔器〗" "〖特级打孔器〗" "〖特级打孔器〗")
for i in 0 1 2 3 4 5 6 7; do
  out=$($P /var/www/html/fqxy/zz_cli_test.php 715 "$ROW")
  echo "$out" | grep -q "失去${EXP[$i]}x1" && ok=$((ok+1)) || { echo "FAIL #$i: $(echo "$out"|head -3)"; bad=1; }
done
$P /var/www/html/fqxy/zz_cli_test.php 702 "$ROW" | grep -q "打孔+1" && { echo "FAIL: 打孔+1 still shown"; bad=1; } || ok=$((ok+1))
END=$($P -r "chdir('/var/www/html/fqxy'); include './class/iniclass.php'; include './wp/item_view.php'; \$r=ItemDb::row(10000001,$ROW); echo \$r['holes'];")
[ "$END" -eq $((BASE+8)) ] || { echo "FAIL holes $BASE -> $END (expect +8)"; bad=1; }
echo "row=$ROW holes $BASE -> $END, checks ok=$ok"; [ $bad -eq 0 ] && echo PASS || { echo FAILED; exit 1; }

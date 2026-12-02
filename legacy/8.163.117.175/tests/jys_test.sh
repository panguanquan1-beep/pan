#!/bin/bash
# 金银山：奖池/物品数据完整
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T mysql mysql -uroot hxxy -N -e "select (select count(*) from jys_prize where pool='dia'), (select sum(weight) from jys_prize where pool='dia'), (select count(*) from jys_prize p left join item_def d on d.id=p.item_id where d.id is null)" | awk '{ if ($1==16 && $2==10240 && $3==0) print "PASS"; else print "FAILED", $0 }'

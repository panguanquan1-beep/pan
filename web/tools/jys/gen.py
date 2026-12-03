# 金银山：物品定义 + 奖池（来源 reference/jinyinshan.md、r3/jys_items.json、pages/3814_jys_table.html）
import json, re
J = json.load(open('/workspace/wapgame/reference/r3/jys_items.json'))
CAT = {'其它': (5, 8), '书籍': (6, 4), '消耗品': (3, 1)}
STAT = {'〖至尊灵丹(闪避)〗': ('dodge_rate', 1, 15), '〖至尊灵丹(抗暴)〗': ('crit_resist', 1, 15)}
DIA = [(35, '【强化精魄】', 20), (20, '〖金龙宝箱〗', 8), (10, '〖幸运宝石〗', 8), (10, '〖三味真火〗', 1), (15, '〖上古诛仙遗迹〗', 2),
       (3, '【强化精魄】', 70), (3, '〖财气防具宝石召唤箱〗', 8), (2, '〖一亿银两包〗', 6789), (1.25, '〖圣灵石〗', 1),
       (0.7, '〖八级魔化五爪金龙召唤箱〗', 1), (0.5, '〖五级财气防具宝石召唤箱〗', 1), (0.3, '〖九级魔化五爪金龙召唤箱〗', 1),
       (1.25, '〖圣灵石〗', 1), (0.2, '〖十级魔化五爪金龙龙召唤箱〗', 1), (0.1, '〖帝王权杖〗', 1), (0.1, '〖灵气固元心法〗', 1)]
# 黄金顶无产出表：按参考实抽 11 次的结果占位（次数作权重）
GOLD = [(4, '〖幸运宝石〗', 2), (1, '〖如意毫毛〗', 1), (1, '〖至尊灵丹(闪避)〗', 1), (1, '【万能仙果】', 11), (1, '〖超级修炼仙丹大礼包〗', 1),
        (1, '〖三万夫妻声望卷轴〗', 9), (1, '〖至尊灵丹(抗暴)〗', 1), (1, '〖50万夫妻声望卷轴〗', 1)]
names = []
for _, n, _q in DIA + GOLD:
    if n not in names: names.append(n)
Q = lambda s: "'" + str(s).replace('\\', '\\\\').replace("'", "''") + "'"
ids = {}; rows = []
for i, n in enumerate(names):
    iid = 9301 + i; ids[n] = iid
    bind = 1 if n.startswith('【') else 0
    if n in J:
        L = [l.strip() for l in re.split(r'[\r\n]+', J[n]['text']) if l.strip()]
        cat = L[L.index(next(l for l in L if l.startswith('道具类别:')))].split(':', 1)[1]
        i0 = L.index('道具类别:' + cat) + 1; i1 = next(j for j, l in enumerate(L) if l.startswith('重量:'))
        desc = L[i0]; extra = '\n'.join(L[i0 + 1:i1]); wt = int(L[i1].split(':')[1])
    else:
        cat, desc, extra, wt = '其它', '（占位）金银山产出道具，参考无详情页。', '', 1
    cid, tt = CAT[cat]
    if n in STAT: k, v, mx = STAT[n]; eff = json.dumps({k: v}); maxu = str(mx)
    else: eff = json.dumps({'hp': 100}); maxu = 'NULL'
    rows.append(f"({iid},{Q(n)},NULL,{cid},{Q(cat)},{bind},{tt},1,1,{wt},'stat_bonus',{Q(eff)},{maxu},{Q(desc)},{Q(extra)})")
out = ["-- 金银山（参考 3812-3899）：奖品物品 + 奖池；黄金顶权重/无详情物品效果为占位，见 docs/jinyinshan.md",
       "REPLACE INTO item_def (id,name,color,category_id,type_text,bind_type,trade_type,stackable,usable,weight,effect_type,use_effect,max_use,description,extra_desc) VALUES\n" + ",\n".join(rows) + ";",
       "CREATE TABLE IF NOT EXISTS jys_prize (pool VARCHAR(8) NOT NULL, seq INT NOT NULL, item_id INT NOT NULL, qty INT NOT NULL, weight INT NOT NULL COMMENT '万分比', PRIMARY KEY(pool,seq)) DEFAULT CHARSET=utf8mb4;",
       "DELETE FROM jys_prize;"]
v = [f"('dia',{s},{ids[n]},{q},{int(round(w*100))})" for s, (w, n, q) in enumerate(DIA)] + [f"('gold',{s},{ids[n]},{q},{w})" for s, (w, n, q) in enumerate(GOLD)]
out.append("INSERT INTO jys_prize VALUES " + ",".join(v) + ";")
open('/workspace/wapgame/src/sql_schema/023_jinyinshan.sql', 'w').write('\n'.join(out) + '\n')
print(len(names), 'items')

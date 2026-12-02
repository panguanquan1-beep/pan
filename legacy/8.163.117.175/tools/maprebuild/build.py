#!/usr/bin/env python3
"""按参考爬取 world_map.json 重建地图：输出 SQL + 报告。参考场景 id 一对一映射到我们的 (dtx,dty)。"""
import json, re, collections, sys
REF = '/workspace/wapgame/reference/world_map.json'
W = json.load(open(REF)); S = W['scenes']; EC = W.get('entity_class', {})
S['he6ad7122']['region_yucun'] = True  # 码头（去长安）属于渔村，爬虫未标记
def rd(f): return [l.rstrip('\n').split('\t') for l in open(f) if l.strip()]
def nm(s): s = re.sub(r'\(危\)', '', s); return s.replace('，', ',').replace('（', '(').replace('）', ')').strip()
loc = {(int(p[0]), int(p[1])): dict(name=p[2], descr=p[3], gw=p[4], inc=p[5]) for p in rd('/tmp/our_loc.tsv')}
oex = collections.defaultdict(dict)
for p in rd('/tmp/our_exit.tsv'): oex[(int(p[0]), int(p[1]))][p[2]] = (p[3], int(p[4]) if p[4] else None, int(p[5]) if p[5] else None)
byname = collections.defaultdict(list)
for k, v in loc.items(): byname[nm(v['name'])].append(k)
DIRS = {'上': 'up', '下': 'down', '左': 'left', '右': 'right'}
def edir(lbl): return DIRS.get(lbl.split(':')[0]) if lbl.split(':')[0] in DIRS else None
def otarget(c, d):
    e = oex[c].get(d)
    if not e: return None
    return (e[1] if e[1] is not None else c[0], e[2] if e[2] is not None else c[1])
title = lambda v: v.get('title_raw') or v['name']
M = {}; taken = {}
# 东海渔村：玩家出生在 dtx=0（xsc），参考渔村优先落在 0 区（同名唯一匹配，别名见下）
ALIAS0 = {'渔村广场': '广场', '码头(去长安)': '码头'}
for k, v in sorted(S.items(), key=lambda kv: nm(title(kv[1])) not in ALIAS0):
    if not v.get('region_yucun'): continue
    n = nm(title(v)); n = ALIAS0.get(n, n)
    cs = [c for c in byname.get(n, []) if c[0] == 0 and c not in taken]
    if len(cs) == 1: M[k] = cs[0]; taken[cs[0]] = k
def consistent(k, c):
    """候选 c 至少有一个出口方向的邻居与参考同名（区域一致），或双方都无出口"""
    ok = 0
    for lbl, t in S[k]['exits'].items():
        d = edir(lbl) if ':' in lbl else DIRS.get(lbl)
        if not d: continue
        ot = otarget(c, d)
        tn = title(S[t]) if t in S else lbl.split(':', 1)[-1]
        if ot and ot in loc and nm(loc[ot]['name']) == nm(tn): ok += 1
        elif d in oex[c] and nm(oex[c][d][0]) == nm(lbl.split(':', 1)[-1]): ok += 1
    return ok
for _ in range(30):
    ch = False
    for k, v in S.items():
        if k in M or v.get('region_yucun'): continue
        cs = [c for c in byname.get(nm(title(v)), []) if c not in taken]
        sc = [(consistent(k, c), c) for c in cs]; sc = [x for x in sc if x[0] > 0]
        if not sc: continue
        sc.sort(reverse=True)
        if len(sc) > 1 and sc[0][0] == sc[1][0]: continue  # 并列：不猜
        M[k] = sc[0][1]; taken[sc[0][1]] = k; ch = True
    for k, v in S.items():  # 经由已映射邻居的出口方向传播
        if k not in M or M[k] not in loc: continue
        for lbl, t in v['exits'].items():
            d = edir(lbl) if ':' in lbl else DIRS.get(lbl)
            if not d or not t or t not in S or t in M or S[t].get('region_yucun'): continue
            ot = otarget(M[k], d)
            if ot and ot in loc and ot not in taken and nm(loc[ot]['name']) == nm(title(S[t])):
                M[t] = ot; taken[ot] = t; ch = True
            elif t not in M:  # 同区域内唯一未占用同名地点（我们的连线与参考不同）
                zc = [c for c in byname.get(nm(title(S[t])), []) if c[0] == M[k][0] and c not in taken]
                if len(zc) == 1: M[t] = zc[0]; taken[zc[0]] = t; ch = True
    if not ch: break
amb = [k for k in S if k not in M and len(byname.get(nm(title(S[k])), [])) > 1]
# 3) 剩余未映射 → 新建区域（按未映射连通块分区）
NEWX0 = 300; new = [k for k in S if k not in M]; zones = []; seen = set()
adj = collections.defaultdict(set)
for k in new:
    for t in S[k]['exits'].values():
        if t in S and t not in M: adj[k].add(t); adj[t].add(k)
y0 = max(c[1] for c in loc if c[0] == 0) + 1
for k in [k for k in new if S[k].get('region_yucun')]:  # 渔村未匹配场景放进 0 区新坐标
    M[k] = (0, y0); y0 += 1; seen.add(k)
for k in new:
    if k in seen: continue
    comp = []; q = [k]; seen.add(k)
    while q:
        x = q.pop(0); comp.append(x)
        for y in sorted(adj[x]):
            if y not in seen: seen.add(y); q.append(y)
    dtx = NEWX0 + len(zones); zones.append((dtx, title(S[comp[0]])))
    for i, x in enumerate(comp): M[x] = (dtx, i)
# 实体分类
mon = {}
for p in rd('/tmp/mon.tsv'): mon.setdefault(p[1], (int(p[0]), int(p[2])))
npcdef = rd('/tmp/npc_def.tsv')
npc_by = {p[2]: p for p in npcdef}
def base(n): return re.split(r'[（(【]', n.lstrip('*'))[0].strip() or n
npc_base = collections.defaultdict(list)
for p in npcdef: npc_base[base(p[2])].append(p)
def eclass(sid, name):
    for key, v in EC.items():
        if key.split('.')[-1] == name and v.get('scene') == sid: return v
    return EC.get(name)
def dialog_text(d):
    out = []
    for l in re.split(r'[\r\n]+', d or ''):
        l = l.strip()
        if not l or l.startswith('西游踏凌霄') or l.startswith('[') or set(l) <= set('='): continue
        out.append(l)
    return '\n'.join(out[1:])  # 去掉场景名
sql = []; Q = lambda s: "NULL" if s is None else "'" + str(s).replace('\\', '\\\\').replace("'", "''") + "'"
rep = collections.Counter(); flags = []
NEW_NPC0 = 30000; NEW_MON0 = 90000; npc_new = {}; mon_new = {}; nd_id = [1000]
def npc_row(name, legacy, page):
    nd_id[0] += 1; sql.append(f"INSERT INTO npc_def (id,legacy_id,name,page,color) VALUES ({nd_id[0]},{legacy},{Q(name)},{page},'');"); return nd_id[0]
npc_cache = {}
def npc_for(sid, name):
    ck = (name,) if not name.startswith('*') else (name,)
    if ck in npc_cache: return npc_cache[ck]
    ec = eclass(sid, name); t = ec['type'] if ec else None
    mname = name.lstrip('*')
    if t == 'monster' or (ec and '[攻击' in (ec.get('dialog') or '')) or (t is None and name.startswith('*')) or (t is None and mname in mon and not re.search('[【〖]', name)):
        if mname in mon: mid = mon[mname][0]; rep['monster_existing'] += 1
        else:
            if mname not in mon_new:
                mid = NEW_MON0 + len(mon_new); mon_new[mname] = mid
                sql.append(f"INSERT INTO monster_def (id,name,lv,hp,maxhp,mp,maxmp,atk,matk,def,mdef,ice_atk,fire_atk,thunder_atk,ice_def,fire_def,thunder_def,talk,exp) SELECT {mid},{Q(mname)},lv,hp,maxhp,mp,maxmp,atk,matk,def,mdef,ice_atk,fire_atk,thunder_atk,ice_def,fire_def,thunder_def,'（占位属性）',exp FROM monster_def WHERE id=@tpl;")
                rep['monster_new'] += 1
            mid = mon_new[mname]
        r = npc_row(name, mid, 10)
    else:
        if name in npc_by: p = npc_by[name]; r = int(p[0]); rep['npc_existing'] += 1
        elif len(npc_base[base(name)]) == 1: p = npc_base[base(name)][0]; r = npc_row(name, int(p[1]), int(p[3])); rep['npc_behaviour_reused'] += 1
        else:
            nid = NEW_NPC0 + len(npc_new); npc_new[name] = nid
            txt = dialog_text(ec.get('dialog')) if ec else ''
            for v in S.values():
                if not txt and name in v.get('transport_dialogs', {}): txt = dialog_text(v['transport_dialogs'][name])
            sql.append(f"INSERT INTO npc_info (id,name,descr,can_attack,task_include) VALUES ({nid},{Q(name)},{Q(txt)},0,NULL);")
            r = npc_row(name, nid, 7); rep['npc_new'] += 1
    npc_cache[ck] = r; return r
sql.insert(0, "SET @tpl=(SELECT id FROM monster_def ORDER BY ABS(IFNULL(lv,0)-10) LIMIT 1);")
for dtx, zn in zones:
    sql.append(f"REPLACE INTO map_zone (dtx,map_key,name) VALUES ({dtx},'r{dtx}',{Q(zn)});")
for k, v in S.items():
    c = M[k]; old = loc.get(c)
    inc = old['inc'] if old and old['inc'] else None
    incsrc = open('/workspace/wapgame/src/fqxy/' + inc.lstrip('./')).read() if inc else ''
    if old: sql.append(f"UPDATE map_loc SET name={Q(title(v))},descr={Q(v['desc'] or None)},monster_inc=NULL WHERE dtx={c[0]} AND dty={c[1]};")
    else: sql.append(f"INSERT INTO map_loc (dtx,dty,name,descr) VALUES ({c[0]},{c[1]},{Q(title(v))},{Q(v['desc'] or None)});")
    sql.append(f"DELETE FROM map_exit WHERE dtx={c[0]} AND dty={c[1]}; DELETE FROM map_npc WHERE dtx={c[0]} AND dty={c[1]};")
    # 正文顺序：出口前的行（实体/进入X/文字），出口区
    body = []; seq = 0; ex_seq = {}; xi = 0
    lines = v['body_lines']; cut = next((i for i, l in enumerate(lines) if l.startswith('请选择出口')), len(lines))
    exlbls = list(v['exits'].keys())
    for i, l in enumerate(lines):
        m = re.fullmatch(r'\[(.*)\]', l)
        parts = re.findall(r'\[([^\]]*)\]', l)
        if i < cut and m and len(parts) > 1 and re.fullmatch(r'(\[[^\]]*\]\s*)+', l):  # 同一行多个链接（如 [螃蟹] [螃蟹]）
            for j2, n in enumerate(parts):
                if n in incsrc: rep['npc_skipped_in_quest_file'] += 1; continue
                seq += 1; nid = npc_for(k, n)
                sql.append(f"INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES ({c[0]},{c[1]},{seq},{nid},'below_img');")
                body.append({'n': seq, 'sp': 1} if j2 < len(parts) - 1 else {'n': seq})
            continue
        if i < cut:
            if m and m.group(1) in v['exits']: body.append({'x': m.group(1)})
            elif m:
                n = m.group(1)
                if n in incsrc: rep['npc_skipped_in_quest_file'] += 1; continue
                seq += 1; nid = npc_for(k, n)
                sql.append(f"INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES ({c[0]},{c[1]},{seq},{nid},'below_img');")
                body.append({'n': seq})
            elif l.startswith('你看到') or l.startswith('地上掉落') or l.startswith('[系统]'): continue
            else: body.append({'t': l})
    for j, lbl in enumerate(exlbls):
        if lbl.startswith('T:'): continue
        d = edir(lbl) if ':' in lbl or lbl in DIRS else None
        if lbl in DIRS: d = DIRS[lbl]
        if not d: xi += 1; d = 'x%d' % xi
        t = v['exits'][lbl]; tc = M.get(t) if t in S else None
        if tc is None and old and d in DIRS.values(): tc = otarget(c, d); rep['exit_kept_old_target'] += 1 if tc else 0
        if tc is None: rep['exit_dead'] += 1
        sql.append(f"INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES ({c[0]},{c[1]},'{d}',{Q(lbl.split(':',1)[-1])},{Q(lbl)},{j},{tc[0] if tc else 'NULL'},{tc[1] if tc else 'NULL'});")
        for b in body:
            if b.get('x') == lbl: b['x'] = d
    has_x = any('x' in b for b in body) or any('t' in b for b in body)
    has_x = has_x or any('sp' in b for b in body)
    sql.append(f"UPDATE map_loc SET body={Q(json.dumps(body, ensure_ascii=False) if has_x else None)} WHERE dtx={c[0]} AND dty={c[1]};")
open('/workspace/wapgame/src/sql_schema/022_map_rebuild_data.sql', 'w').write('\n'.join(sql) + '\n')
rep['ref_scenes'] = len(S); rep['mapped_to_existing'] = sum(1 for k in S if M[k][0] < NEWX0); rep['new_scenes'] = len(new); rep['new_zones'] = len(zones)
json.dump({'map': {k: list(c) for k, c in M.items()}, 'ambiguous_created_new': [(k, title(S[k])) for k in amb], 'suspect_merges': W.get('suspect_merges', []), 'zones': zones, 'report': rep}, open('/workspace/wapgame/src/tools/maprebuild/result.json', 'w'), ensure_ascii=False, indent=1)
print(dict(rep)); print('ambiguous→new:', len(amb))
# 参考页 NPC 链接无颜色：只清除仅出现在重建场景中的 NPC 的颜色（共享行保留，旧场景不受影响）
with open('/workspace/wapgame/src/sql_schema/022_map_rebuild_data.sql', 'a') as fp:
    fp.write("CREATE TABLE IF NOT EXISTS map_rebuilt (dtx INT NOT NULL, dty INT NOT NULL, ref_id VARCHAR(16), PRIMARY KEY(dtx,dty)) DEFAULT CHARSET=utf8mb4;\nDELETE FROM map_rebuilt;\n")
    vals = ",".join("(%d,%d,'%s')" % (c[0], c[1], k) for k, c in M.items())
    fp.write("INSERT INTO map_rebuilt VALUES %s;\n" % vals)
    fp.write("update npc_def set color='' where id in (select npc_id from map_npc n join map_rebuilt r on r.dtx=n.dtx and r.dty=n.dty) and id not in (select * from (select npc_id from map_npc n left join map_rebuilt r on r.dtx=n.dtx and r.dty=n.dty where r.dtx is null) t);\n")

<?php
/**
 * 国家系统统一页面（dtx=97 国家领地 / 玄武大街国家大使 / 国家领地入口）
 * 路由：cmd=32000
 */
include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");
require_once __DIR__ . '/../../lib/CountrySystem.php';

if (!function_exists('cs_h')) {
    function cs_h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}

if (page_lock()) {
    $pageCmd = isset($_GET['cmd']) ? (int)$_GET['cmd'] : (int)$cmid;
    $npcc = isset($npcc) ? (int)$npcc : 1332;
    $act = isset($_GET['nact']) ? trim((string)$_GET['nact']) : '';
    $msg = '';
    $ok = true;

    $mk = function ($text, $action = '') use (&$cmid, &$cdid, &$clj, &$npc, $wjid, $a1, $npcc) {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = 32000;
        $npc[] = $npcc;
        $url = "xy.php?uid={$wjid}&cmd={$cmid}&sid={$a1}";
        if ($action !== '') $url .= "&nact=" . urlencode($action);
        return "<a href=\"" . cs_h($url) . "\"><font color=blue>" . cs_h($text) . "</font></a>";
    };

    $back = function ($text = '返回游戏') use (&$cmid, &$cdid, &$clj, &$npc, $wjid, $a1) {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        return "<a href=\"xy.php?uid={$wjid}&cmd={$cmid}&sid={$a1}\"><font color=blue>" . cs_h($text) . "</font></a>";
    };

    $crystalData = null;
    if ($act === 'crystal') {
        $need = '200000000';
        if (CountrySystem::cmpDigits(CurrencyDb::balance($wjid, 'bag'), $need) < 0) {
            $msg = '水晶珠每次需要2亿两银两。';
            $ok = false;
        } elseif (CurrencyDb::adjust($wjid, '-' . $need, 'bag') === false) {
            $msg = '银两扣除失败。';
            $ok = false;
        } else {
            $crystalData = CountrySystem::usedPills($wjid);
            $msg = '水晶珠查看完成，消耗2亿两。';
        }
    } elseif ($act !== '') {
        $res = CountrySystem::handleAction($wjid, $act);
        if (is_array($res)) {
            $ok = (bool)$res[0];
            $msg = $res[1];
        }
    }

    $me = CountrySystem::myCountry($wjid);
    $info = CountrySystem::npcInfo($npcc);
    if ($npcc === 1332) $info = array('国家大使（国家领地开通）', '申请建立国家、加入已有国家，或进入本国领地。');

    echo "<div style=\"line-height:24px;padding:6px 2px;\">";
    echo "<div style=\"font-size:18px;font-weight:bold;color:#7a3b00;\">" . cs_h($info[0]) . "</div>";
    if ($info[1] !== '') echo "<div style=\"color:#555;\">" . cs_h($info[1]) . "</div>";
    if ($msg !== '') {
        echo "<div style=\"margin:8px 0;padding:6px 8px;border:1px solid " . ($ok ? '#7bbf5a' : '#d98a8a') . ";background:" . ($ok ? '#f1fbeb' : '#fff2f2') . ";color:" . ($ok ? '#2d6b18' : '#a40000') . ";\">" . cs_h($msg) . "</div>";
    }

    if ($act === 'wanshou' && $ok) {
        echo "<div>" . $back('继续前往万寿山') . "</div>";
        echo "</div>";
        page_unlock();
        return;
    }

    if (!$me && $npcc !== 1332) {
        echo "<div style=\"margin-top:10px;color:#a40000;\">你尚未加入国家，请先到玄武大街【国家大使（国家领地开通）】建立或加入国家。</div>";
        echo "<div style=\"margin-top:8px;\">" . $mk('前往国家大使', '') . "</div>";
        echo "</div>";
        page_unlock();
        return;
    }

    if ($npcc === 1332) {
        if (!$me) {
            $tokens = ItemDb::qty($wjid, CountrySystem::TOKEN_ID, 'bag');
            echo "<div style=\"margin-top:10px;\"><b>建立国家</b></div>";
            echo "<div>建国任务：向国家大使递交 <b>50 个玄铁令</b>，即可建立自己的国家。</div>";
            echo "<div>玄铁令来源：兵马俑坑(4,4)【兵马大元帅】10%概率掉落。</div>";
            echo "<div>你当前持有玄铁令：<b>" . (int)$tokens . "</b> / 50</div>";
            if ($tokens >= 50) {
                echo "<div style=\"margin:10px 0;padding:8px;border:1px dashed #bbb;\">";
                $foundLink = $mk('建立国家', 'found');
                preg_match('/cmd=([0-9]+)/', $foundLink, $foundMatch);
                $foundCmd = isset($foundMatch[1]) ? (int)$foundMatch[1] : (int)$pageCmd;
                echo "<form method=\"get\" action=\"xy.php\" style=\"margin:0;\">";
                echo "<input type=\"hidden\" name=\"uid\" value=\"" . (int)$wjid . "\"/>";
                echo "<input type=\"hidden\" name=\"cmd\" value=\"" . (int)$foundCmd . "\"/>";
                echo "<input type=\"hidden\" name=\"sid\" value=\"" . cs_h($a1) . "\"/>";
                echo "<input type=\"hidden\" name=\"nact\" value=\"found\"/>";
                echo "国名：<input type=\"text\" name=\"cname\" maxlength=\"12\" placeholder=\"可留空，默认角色名+国\" style=\"width:180px;\"/> ";
                echo "<input type=\"submit\" value=\"递交50个玄铁令，建立国家\"/>";
                echo "</form></div>";
                echo "<div style=\"color:#888;font-size:12px;\">国名支持中文、字母、数字，最多12个汉字。</div>";
            } else {
                echo "<div style=\"margin:8px 0;color:#a40000;\">玄铁令不足，先去兵马俑坑击杀【兵马大元帅】收集。</div>";
            }
            $list = CountrySystem::countries();
            if ($list) {
                echo "<div style=\"margin-top:14px;\"><b>加入已有国家</b></div>";
                foreach ($list as $c) {
                    echo "<div style=\"margin:4px 0;\">【" . cs_h($c['name']) . "】 Lv." . (int)$c['level'] . "　国民 " . CountrySystem::memberCount((int)$c['id']) . " 人　" . $mk('申请加入', 'join:' . (int)$c['id']) . "</div>";
                }
            }
        } else {
            echo "<div style=\"margin-top:10px;\">你当前属于【<b>" . cs_h($me['name']) . "</b>】，职位：<b>" . CountrySystem::roleName($me['role']) . "</b>。</div>";
            echo "<div>" . CountrySystem::countryResourceLine($me) . "</div>";
            echo "<div style=\"margin-top:10px;\">" . $mk('进入国家领地', 'enter') . "　" . $back() . "</div>";
        }
        echo "</div>";
        page_unlock();
        return;
    }

    // 国家信息条
    echo "<div style=\"margin:8px 0;padding:6px 8px;background:#fff8e8;border:1px solid #e8d3a0;\">";
    echo "【<b>" . cs_h($me['name']) . "</b>】　君主：" . cs_h(CountrySystem::playerName((int)$me['monarch_id'])) . "　你的职位：" . CountrySystem::roleName($me['role']);
    echo "<br/>" . CountrySystem::countryResourceLine($me);
    echo "<br/>战旗 Lv." . (int)$me['flag_lv'] . "　霸下雕像 Lv." . (int)$me['statue_lv'] . "　星钻盾 Lv." . (int)$me['shield_lv'] . "　喷泉 " . ((int)$me['fountain'] ? '已建' : '未建');
    echo "</div>";

    $isMonarch = ($me['role'] === 'monarch');

    switch ($npcc) {
        case 32001: // 大地战旗
            $lv = (int)$me['flag_lv'];
            echo "<div><b>当前等级：</b>Lv." . $lv . " / 5</div>";
            echo "<div><b>当前效果：</b>" . cs_h(CountrySystem::facilityEffect('flag', $lv)) . "</div>";
            if ($lv < 5) {
                $cost = CountrySystem::facilityCost('flag', $lv + 1);
                echo "<div><b>升级消耗：</b>" . cs_h(CountrySystem::costText($cost)) . "</div>";
                if ($isMonarch) echo "<div style=\"margin:6px 0;\">" . $mk('升级大地战旗至 Lv.' . ($lv + 1), 'upgrade:flag') . "</div>";
                else echo "<div style=\"color:#888;\">只有君主可以升级国家设施。</div>";
            } else {
                echo "<div style=\"color:#2d6b18;\">大地战旗已满级。</div>";
            }
            if ($lv > 0) echo "<div style=\"margin-top:10px;\">" . $mk('领取今日战旗祝福', 'claimflag') . " <span style=\"color:#888;\">（每日一次，持续60分钟）</span></div>";
            break;

        case 32002: // 霸下雕像
            $lv = (int)$me['statue_lv'];
            echo "<div><b>当前等级：</b>Lv." . $lv . " / 5</div>";
            echo "<div><b>当前效果：</b>" . cs_h(CountrySystem::facilityEffect('statue', $lv)) . "</div>";
            if ($lv < 5) {
                $cost = CountrySystem::facilityCost('statue', $lv + 1);
                echo "<div><b>升级消耗：</b>" . cs_h(CountrySystem::costText($cost)) . "</div>";
                if ($isMonarch) echo "<div style=\"margin:6px 0;\">" . $mk('升级霸下雕像至 Lv.' . ($lv + 1), 'upgrade:statue') . "</div>";
                else echo "<div style=\"color:#888;\">只有君主可以升级国家设施。</div>";
            } else echo "<div style=\"color:#2d6b18;\">霸下雕像已满级。</div>";
            break;

        case 32003: // 星钻盾雕像
            $lv = (int)$me['shield_lv'];
            echo "<div><b>当前等级：</b>Lv." . $lv . " / 5</div>";
            echo "<div><b>当前效果：</b>" . cs_h(CountrySystem::facilityEffect('shield', $lv)) . "</div>";
            if ($lv < 5) {
                $cost = CountrySystem::facilityCost('shield', $lv + 1);
                echo "<div><b>升级消耗：</b>" . cs_h(CountrySystem::costText($cost)) . "</div>";
                if ($isMonarch) echo "<div style=\"margin:6px 0;\">" . $mk('升级星钻盾雕像至 Lv.' . ($lv + 1), 'upgrade:shield') . "</div>";
                else echo "<div style=\"color:#888;\">只有君主可以升级国家设施。</div>";
            } else echo "<div style=\"color:#2d6b18;\">星钻盾雕像已满级。</div>";
            break;

        case 32004:
        case 32005:
            echo "<div style=\"margin-top:10px;color:#666;\">该设施页面已在国家大厅中保留入口，精炼配方待补充后开放。</div>";
            break;

        case 32006: // 占领情况
            $cities = CountrySystem::warCities();
            $apps = CountrySystem::warApplies();
            echo "<div style=\"margin-top:8px;\"><b>五国城池占领情况</b></div>";
            foreach ($cities as $city) {
                $owner = $city['owner_name'] ? $city['owner_name'] : '尚未被占领';
                $st = CountrySystem::warStatus($city);
                echo "<div style=\"margin:6px 0;padding:8px;border-bottom:1px dashed #ddd;background:" . ($st === 'battle' ? '#fff6e8' : ($st === 'apply' ? '#f3fbef' : '#fafafa')) . ";\">";
                echo "<b>" . cs_h($city['name']) . "</b>（" . CountrySystem::weekdayName((int)$city['weekday']) . "）　占领国：" . cs_h($owner);
                echo "<br/><span style=\"color:" . ($st === 'battle' ? '#c04a00' : ($st === 'apply' ? '#2d6b18' : '#888')) . ";\">" . cs_h(CountrySystem::warStatusText($city)) . "</span>";
                if ($st === 'battle') {
                    foreach (CountrySystem::warSummary($city) as $__wline) echo "<br/><span style=\"color:#555;font-size:12px;\">" . cs_h($__wline) . "</span>";
                }
                if ($st === 'apply') {
                    if ($me['role'] === 'monarch' || $me['role'] === 'vice') {
                        if ((int)$city['owner_country_id'] !== (int)$me['id']) {
                            echo "<div style=\"margin-top:6px;\">" . $mk('申请攻城（5玄铁令）', 'war:attack:' . (int)$city['id']);
                            if ((int)$city['owner_country_id'] > 0) echo "　" . $mk('申请协助守城（5玄铁令）', 'war:defend:' . (int)$city['id']);
                            echo "</div>";
                        } else {
                            echo "<div style=\"margin-top:6px;color:#2d6b18;\">本国为守城方，无需申请。</div>";
                        }
                    } else {
                        echo "<div style=\"margin-top:6px;color:#888;\">只有君主或副君主可以提交申请。</div>";
                    }
                } elseif ($st === 'battle') {
                    if (CountrySystem::warCanEnter($wjid, $city)) {
                        echo "<div style=\"margin-top:6px;\">" . $mk('进入攻城战场', 'warenter:' . (int)$city['id']) . "</div>";
                    } elseif ((int)$city['owner_country_id'] === (int)$me['id']) {
                        echo "<div style=\"margin-top:6px;color:#2d6b18;\">本国守城方，全体国民可进入战场。</div>";
                    } else {
                        echo "<div style=\"margin-top:6px;color:#888;\">本国未提交本周该城申请，无法进入战场。</div>";
                    }
                }
                echo "</div>";
            }
            echo "<div style=\"margin-top:10px;\"><b>本周已提交申请</b></div>";
            if (!$apps) echo "<div style=\"color:#888;\">本周暂无申请。</div>";
            foreach ($apps as $a) {
                echo "<div>【" . cs_h($a['city_name']) . "】" . cs_h($a['country_name']) . "　" . ($a['side'] === 'attack' ? '攻城' : '协助守城') . "</div>";
            }
            echo "<div style=\"margin-top:8px;color:#888;\">申请时间：攻城当日 20:25 前；战场开放：20:25-21:00；每次申请消耗玄铁令5个。</div>";
            echo "<div style=\"color:#888;\">攻城顺序：先破【中门】，再破【大门】；两门皆破后才能击杀密室【守城神兽】。神兽掉落【国家权杖】，拾取者所属国暂为守方，持杖期间每秒城战积分+10，击杀敌对玩家每名+10。21:00 以积分最高国定城镇归属，胜利国君主可领取：城镇资源礼包x20、财气防具宝石召唤箱x20、金豆x2000。</div>";
            if (CountrySystem::warRewardAvailable($wjid)) {
                echo "<div style=\"margin-top:8px;\">" . $mk('领取本周城战胜利奖励', 'warreward') . "</div>";
            }
            break;

        case 32007: // 土娃
            $task = CountrySystem::taskInfo($wjid);
            echo "<div><b>攻城/守城任务</b></div>";
            if (!$task) {
                echo "<div>任务内容：击杀5次国家神兽，奖励300金豆。</div>";
                echo "<div style=\"margin:6px 0;\">" . $mk('领取今日任务', 'claimtask') . "</div>";
            } else {
                echo "<div>进度：<b>" . (int)$task['progress'] . " / " . (int)$task['target'] . "</b>　" . ((int)$task['claimed'] ? '已领取奖励' : '进行中') . "</div>";
                if ((int)$task['progress'] >= (int)$task['target'] && !(int)$task['claimed']) {
                    echo "<div style=\"margin:6px 0;\">" . $mk('领取任务奖励（300金豆）', 'claimreward') . "</div>";
                }
            }
            echo "<div style=\"margin-top:12px;\"><b>国家专员兑换</b></div>";
            echo "<div>【黑龙珠】需要300国家声望。 " . $mk('兑换黑龙珠', 'buydragon') . "</div>";
            echo "<div style=\"margin-top:10px;color:#888;\">限时城战特级悬赏令、城战特级收集：等待后续活动配置。</div>";
            break;

        case 32008: // 人事
            $members = CountrySystem::members((int)$me['id']);
            echo "<div><b>国家成员</b>（" . count($members) . " / " . CountrySystem::maxMembers((int)$me['id']) . "）</div>";
            foreach ($members as $m) {
                echo "<div style=\"margin:5px 0;padding:4px 0;border-bottom:1px dashed #eee;\">";
                echo cs_h($m['name']) . "　Lv." . (int)$m['level'] . "　<b>" . CountrySystem::roleName($m['role']) . "</b>";
                if ($isMonarch && (int)$m['player_id'] !== (int)$me['monarch_id']) {
                    if ($m['role'] !== 'vice') echo "　" . $mk('任命副君主', 'appoint:vice:' . (int)$m['player_id']);
                    if ($m['role'] !== 'legion') echo "　" . $mk('任命军团长', 'appoint:legion:' . (int)$m['player_id']);
                }
                echo "</div>";
            }
            break;

        case 32009: // 资源查看 / 国家议会捐献
            echo "<div><b>现有国家资源</b></div>";
            echo "<div>银两：<b>" . cs_h(CountrySystem::fmtSilver($me['silver'])) . "</b></div>";
            echo "<div>宝石：" . (int)$me['gem'] . "　水晶：" . (int)$me['crystal'] . "　木头：" . (int)$me['wood'] . "　石头：" . (int)$me['stone'] . "　琉璃：" . (int)$me['glaze'] . "</div>";
            echo "<div>国家声望：" . (int)$me['reputation'] . "</div>";
            echo "<div style=\"margin-top:8px;color:#888;\">设施升级和国家升级会消耗这些资源，请国民积极捐献。</div>";
            echo "<div style=\"margin-top:12px;\"><b>捐献国家资源</b>（宝石/水晶/琉璃每个35声望，木头/石头每个15声望）</div>";
            echo "<script>function bulkDonate(k){var n=parseInt(document.getElementById('q_'+k).value||'0',10);if(!(n>0)){alert('请输入大于0的数量');return false;}var a=document.getElementById('bulk_'+k);var h=a.getAttribute('href').replace(/([?&])nact=[^&]*/, '$1nact='+encodeURIComponent('donate:'+k+':'+n));window.location.href=h;return false;}function bulkSilver(){var n=parseInt(document.getElementById('q_silver').value||'0',10);if(!(n>0)){alert('请输入大于0的次数');return false;}var a=document.getElementById('bulk_silver');var h=a.getAttribute('href').replace(/([?&])nact=[^&]*/, '$1nact='+encodeURIComponent('donatesilver:'+n));window.location.href=h;return false;}</script>";
            $mats = array(
                'gem' => array('宝石', 535420, 35),
                'crystal' => array('水晶', 11130, 35),
                'glaze' => array('琉璃', 11375, 35),
                'wood' => array('木头', 11194, 15),
                'stone' => array('石头', 11193, 15),
            );
            foreach ($mats as $mkey => $mv) {
                $have = ItemDb::qty($wjid, $mv[1], 'bag');
                echo "<div style=\"margin:6px 0;padding:4px 0;border-bottom:1px dashed #eee;\">";
                echo cs_h($mv[0]) . "（" . (int)$mv[2] . "声望/个）　持有 <b>" . (int)$have . "</b> 个　";
                $bulkLink = $mk('批量捐献', 'donate:' . $mkey . ':1');
                $bulkLink = str_replace('<a href=', '<a id="bulk_' . $mkey . '" onclick="return bulkDonate(\'' . $mkey . '\');" href=', $bulkLink);
                echo "<input type=\"number\" id=\"q_" . $mkey . "\" min=\"1\" max=\"" . ((int)$have > 0 ? (int)$have : 999999999) . "\" value=\"1\" style=\"width:72px;\"/> ";
                echo $bulkLink;
                if ($have > 0) echo " " . $mk('全捐', 'donate:' . $mkey . ':' . (int)$have);
                echo "</div>";
            }
            echo "<div style=\"margin-top:10px;\"><b>捐献银两</b>（每150亿银两获得1点国家声望）</div>";
            echo "<div>背包银两：<b>" . cs_h(CountrySystem::fmtSilver(CurrencyDb::balance($wjid, 'bag'))) . "</b></div>";
            echo "<div style=\"margin:4px 0;\">" . $mk('捐献150亿（1次）', 'donatesilver:1') . "　" . $mk('捐献750亿（5次）', 'donatesilver:5') . "</div>";
            $silverLink = $mk('批量捐献', 'donatesilver:1');
            $silverLink = str_replace('<a href=', '<a id="bulk_silver" onclick="return bulkSilver();" href=', $silverLink);
            echo "<div style=\"margin:4px 0;\">每批150亿，批量次数：<input type=\"number\" id=\"q_silver\" min=\"1\" value=\"1\" style=\"width:72px;\"/> " . $silverLink . "</div>";
            break;

        case 32010: // 水晶珠
            echo "<div>查看你已经使用过的有效丹药及数量。每次查看消耗2亿两。</div>";
            echo "<div style=\"margin:8px 0;\">" . $mk('使用水晶珠（2亿两）', 'crystal') . "</div>";
            if (is_array($crystalData)) {
                if (!$crystalData) {
                    echo "<div style=\"color:#888;\">暂未查到已使用的有效丹药记录。</div>";
                } else {
                    echo "<div><b>已使用丹药</b></div>";
                    foreach ($crystalData as $row) {
                        echo "<div>" . cs_h($row['name']) . " x" . (int)$row['count'] . "</div>";
                    }
                }
            }
            break;

        case 32011: // 要塞总览
            $fortKeys = array('fort_red','fort_orange','fort_yellow','fort_green','fort_blue');
            $fortNames = array('fort_red' => '红色广场', 'fort_orange' => '橙色广场', 'fort_yellow' => '黄色广场', 'fort_green' => '绿色广场', 'fort_blue' => '蓝色广场');
            $tier = CountrySystem::fortTier($me);
            $nextKey = CountrySystem::fortNextKey($me);
            echo "<div><b>国家要塞操场</b></div><div>操场按红→橙→黄→绿→蓝逐级建设，升级后只保留当前最高阶段的HP加成，不叠加。</div>";
            if ($tier > 0) {
                $curKey = $fortKeys[$tier - 1];
                echo "<div style=\"margin:6px 0;\">当前阶段：<b>" . cs_h($fortNames[$curKey]) . "</b>　效果：" . cs_h(CountrySystem::facilityEffect($curKey, 1)) . "</div>";
            } else {
                echo "<div style=\"margin:6px 0;\">当前阶段：<b>尚未建设</b></div>";
            }
            if ($nextKey !== '') {
                $f = CountrySystem::facilityCost($nextKey, 1);
                echo "<div style=\"margin:6px 0;\">下一阶段：<b>" . cs_h($fortNames[$nextKey]) . "</b>　效果：" . cs_h(CountrySystem::facilityEffect($nextKey, 1)) . "</div>";
                echo "<div>升级消耗：" . cs_h(CountrySystem::costText($f)) . "</div>";
                if ($isMonarch) echo "<div style=\"margin:6px 0;\">" . $mk('升级到' . $fortNames[$nextKey], 'upgrade:' . $nextKey) . "</div>";
                else echo "<div style=\"color:#888;\">只有君主可以升级国家设施。</div>";
            } else {
                echo "<div style=\"margin:6px 0;color:green;\">操场已全部建成，当前为最高阶段蓝色广场。</div>";
            }
            break;

        case 32012:
        case 32013:
        case 32014:
        case 32015:
        case 32016:
            $map = array(32012=>'fort_red',32013=>'fort_orange',32014=>'fort_yellow',32015=>'fort_green',32016=>'fort_blue');
            $k = $map[$npcc];
            $built = (int)$me[$k];
            $nextKey = CountrySystem::fortNextKey($me);
            $isNext = ($k === $nextKey);
            echo "<div><b>状态：</b>" . ($built ? '已建成' : ($isNext ? '下一阶段，可建设' : '未解锁')) . "</div>";
            echo "<div><b>效果：</b>" . cs_h(CountrySystem::facilityEffect($k, $built ? 1 : 1)) . "</div>";
            if (!$built) {
                if ($isNext) {
                    echo "<div><b>建设消耗：</b>" . cs_h(CountrySystem::costText(CountrySystem::facilityCost($k, 1))) . "</div>";
                    if ($isMonarch) echo "<div style=\"margin:6px 0;\">" . $mk('建设该广场', 'upgrade:' . $k) . "</div>";
                    else echo "<div style=\"color:#888;\">只有君主可以建设国家设施。</div>";
                } else {
                    echo "<div style=\"color:#888;\">操场必须逐级建设，请先完成前面的阶段。</div>";
                }
            }
            break;

        case 32017:
        case 32018:
        case 32019:
            $role = $npcc === 32017 ? 'monarch' : ($npcc === 32018 ? 'vice' : 'legion');
            $field = $role === 'monarch' ? 'monarch_id' : ($role === 'vice' ? 'vice_id' : 'legion_id');
            $name = (int)$me[$field] > 0 ? CountrySystem::playerName((int)$me[$field]) : '虚位以待';
            echo "<div><b>雕像：</b>" . cs_h($name) . "</div>";
            echo "<div><b>膜拜效果：</b>" . cs_h(CountrySystem::npcInfo($npcc)[1]) . "</div>";
            if ((int)$me[$field] > 0) {
                echo "<div style=\"margin:8px 0;\">" . $mk('膜拜（每日一次）', 'worship:' . $role) . "</div>";
            }
            break;

        case 32020: // 荣耀石兑换
            $iron = 10212; $copper = 10209; $silver = 10211; $gold = 535422; $diamond = 10210;
            $courage = 535423; $warrior = 535424; $brave = 535425; $master = 10208; $royal = 535426; $emperor = 9572;
            $daily = CountrySystem::yaoshiDailyInfo($wjid);
            echo "<div style=\"color:#888;\">银两兑换：每个铁耀石150亿两，每日上限为VIP等级平方+1（当前VIP" . (int)$daily['vip'] . "，上限" . (int)$daily['limit'] . "个）。金豆兑换无每日上限。</div>";
            echo "<div style=\"margin-top:4px;\">今日银两兑换：已兑换 <b>" . (int)$daily['used'] . "</b> / 上限 <b>" . (int)$daily['limit'] . "</b>，剩余 <b>" . (int)$daily['remain'] . "</b> 个。</div>";
            echo "<div style=\"margin-top:8px;\">银两兑换数量 <input id=\"q_yaoshi_silver\" type=\"number\" min=\"1\" value=\"1\" style=\"width:70px;\" /> 个 ";
            $silverLink = $mk('批量兑换（银两）', 'yaoshi:buy:silver:1');
            echo str_replace('<a href=', '<a id="yaoshi_silver" onclick="return yaoshiBuy(\'silver\');" href=', $silverLink);
            echo "</div>";
            echo "<div style=\"margin-top:4px;\">金豆兑换数量 <input id=\"q_yaoshi_bean\" type=\"number\" min=\"1\" value=\"1\" style=\"width:70px;\" /> 个 ";
            $beanLink = $mk('批量兑换（金豆）', 'yaoshi:buy:bean:1');
            echo str_replace('<a href=', '<a id="yaoshi_bean" onclick="return yaoshiBuy(\'bean\');" href=', $beanLink);
            echo "</div>";
            echo "<script>function yaoshiBuy(m){var i=document.getElementById('q_yaoshi_'+m);var n=parseInt(i?i.value:'0',10);if(!(n>0)){alert('请输入大于0的兑换数量');return false;}var a=document.getElementById('yaoshi_'+m);if(!a)return false;var h=a.getAttribute('href');h=h.replace(/nact=[^&]*/,'nact='+encodeURIComponent('yaoshi:buy:'+m+':'+n));location.href=h;return false;}function yaoshiUp(t){var i=document.getElementById('q_yaoshi_up_'+t);var n=parseInt(i?i.value:'0',10);if(!(n>0)){alert('请输入大于0的升级数量');return false;}var a=document.getElementById('yaoshi_up_'+t);if(!a)return false;var h=a.getAttribute('href');h=h.replace(/nact=[^&]*/,'nact='+encodeURIComponent('yaoshi:up:'+t+':'+n));location.href=h;return false;}</script>";
            echo "<div style=\"margin-top:10px;\"><b>耀石升级链</b></div>";
            $chain = array(
                array('copper', '铁耀石x3 + 5亿', '铜耀石'),
                array('silver', '铜耀石x3 + 10亿', '银耀石'),
                array('gold', '银耀石x3 + 20亿', '金耀石'),
                array('diamond', '金耀石x3 + 40亿', '钻耀石'),
                array('courage', '钻耀石x3 + 80亿', '勇气耀石'),
                array('warrior', '勇气耀石x3 + 160亿', '勇士耀石'),
                array('brave', '勇士耀石x3 + 320亿', '勇者耀石'),
                array('master', '勇者耀石x3 + 640亿', '宗师耀石'),
                array('royal', '宗师耀石x3 + 1280亿', '王族耀石'),
                array('emperor', '王族耀石x3 + 2560亿', '皇族耀石'),
            );
            foreach ($chain as $row) {
                $upLink = $mk('升级', 'yaoshi:up:' . $row[0] . ':1');
                $upLink = str_replace('<a href=', '<a id="yaoshi_up_' . $row[0] . '" onclick="return yaoshiUp(\'' . $row[0] . '\');" href=', $upLink);
                $upInput = '<input id="q_yaoshi_up_' . $row[0] . '" type="number" min="1" value="1" style="width:60px;" /> ';
                echo "<div style=\"margin:3px 0;\">" . cs_h($row[1]) . " → " . cs_h($row[2]) . "　数量 " . $upInput . $upLink . "</div>";
            }
            echo "<div style=\"margin-top:10px;\"><b>回收</b></div>";
            $rec = array(
                array('gold', '金耀石', '270亿'), array('diamond', '钻耀石', '810亿'),
                array('courage', '勇气耀石', '2430亿'), array('warrior', '勇士耀石', '7290亿'),
                array('brave', '勇者耀石', '21870亿'), array('master', '宗师耀石', '65610亿'),
                array('royal', '王族耀石', '196830亿'), array('emperor', '皇族耀石', '590490亿'),
            );
            foreach ($rec as $row) {
                echo "<div style=\"margin:3px 0;\">" . cs_h($row[1]) . " → " . cs_h($row[2]) . "　" . $mk('回收', 'yaoshi:recycle:' . $row[0]) . "</div>";
            }
            break;

        case 32021: // 喷泉
            echo "<div><b>国家喷泉</b>：固定设施，全体国民永久HP +1000万。</div>";
            echo "<div>当前：<b>" . ((int)$me['fountain'] ? '已建成，效果生效中' : '未建成') . "</b></div>";
            break;

        case 32022: // 赐福修炼
            $t = CountrySystem::trainInfo($wjid);
            $bonus = CountrySystem::trainCost($t);
            $total = CountrySystem::trainTotal($wjid);
            $heart = CountrySystem::trainHeartInfo($wjid);
            $cost1 = CountrySystem::trainSpent($total + 1) - CountrySystem::trainSpent($total);
            $cost10 = CountrySystem::trainSpent(min(500, $total + 10)) - CountrySystem::trainSpent($total);
            echo "<div><b>国家赐福修炼台</b></div>";
            echo "<div>国家声望：<b>" . (int)$me['reputation'] . "</b>　已分配：<b>" . $total . "</b> / 500 点</div>";
            echo "<div>当前第 " . ($total + 1) . " 点需要国家声望：<b>" . ($total < 500 ? $cost1 : 0) . "</b> 点；之后每点递增1点。+10点合计需要 <b>" . ($total < 500 ? $cost10 : 0) . "</b> 点国家声望。</div>";
            echo "<div style=\"margin-top:8px;\">血之赐福 " . (int)$t['hp_pts'] . " 点（HP +" . (int)$bonus['hp'] . "，每点+60）　" . ($total < 500 ? $mk('+1', 'train:hp:1') . "　" . $mk('+10', 'train:hp:10') : '已满500点') . "</div>";
            echo "<div>防之赐福 " . (int)$t['def_pts'] . " 点（防御 +" . (int)$bonus['def'] . "，每点+1530）　" . ($total < 500 ? $mk('+1', 'train:def:1') . "　" . $mk('+10', 'train:def:10') : '已满500点') . "</div>";
            echo "<div>攻之赐福 " . (int)$t['atk_pts'] . " 点（攻击 +" . (int)$bonus['atk'] . "，每点+18）　" . ($total < 500 ? $mk('+1', 'train:atk:1') . "　" . $mk('+10', 'train:atk:10') : '已满500点') . "</div>";
            echo "<div>魔之赐福 " . (int)$t['matk_pts'] . " 点（魔攻 +" . (int)$bonus['matk'] . "，每点+12）　" . ($total < 500 ? $mk('+1', 'train:matk:1') . "　" . $mk('+10', 'train:matk:10') : '已满500点') . "</div>";
            echo "<div>当前总加成：HP +" . (int)$bonus['hp'] . "　防御 +" . (int)$bonus['def'] . "　攻击 +" . (int)$bonus['atk'] . "　魔攻 +" . (int)$bonus['matk'] . "</div>";
            echo "<div style=\"margin-top:8px;\"><b>之心/之福/之魂</b></div>";
            if ($heart['stage'] > 0) {
                echo "<div>当前已选：<b>" . cs_h($heart['name']) . "</b>　额外属性 +" . (int)$heart['bonus'] . "</div>";
                if ($heart['stage'] < 3 && $heart['allowed'] > $heart['stage']) {
                    echo "<div style=\"margin-top:4px;\">" . $mk('升级为' . ($heart['stage'] + 1 === 2 ? '之福' : '之魂'), 'heartup') . "</div>";
                }
            } elseif ($total >= 100) {
                echo "<div>已达到100点，可选择一种之心（只能选一种）：</div>";
                echo "<div style=\"margin-top:4px;\">" . $mk('攻之心（攻击+20万）', 'heart:atk') . "　" . $mk('魔之心（魔攻+17万）', 'heart:matk') . "　" . $mk('血之心（HP+100万）', 'heart:hp') . "　" . $mk('防之心（防御+25万）', 'heart:def') . "</div>";
            } else {
                echo "<div style=\"color:#888;\">点满100点后，可选择攻/魔/血/防之心；300点升级为之福，500点升级为之魂。</div>";
            }
            echo "<div style=\"margin-top:8px;\">" . $mk('重置修炼（金龙之息x1）', 'resettrain') . "</div>";
            break;

        case 32023: // 万寿山
            echo "<div>花费100万两，可从此处进入万寿山。</div>";
            echo "<div style=\"margin:8px 0;\">" . $mk('进入万寿山（100万两）', 'wanshou') . "</div>";
            break;

        case 32024: // 国家领地守卫
            echo "<div>负责看守国家领地入口，维护国家广场秩序。</div>";
            echo "<div style=\"color:#888;margin-top:6px;\">国家入口位于玄武大街【如意传送门】下方；进入国家广场后，向上可到国家大厅。</div>";
            break;

        default:
            echo "<div style=\"color:#888;\">该国家设施暂未开放。</div>";
            break;
    }

    echo "<div style=\"margin-top:14px;\">" . $back() . "</div>";
    echo "</div>";
    page_unlock();
} else {
    $__uid = isset($wjid) ? (int)$wjid : 0;
    $__sid = isset($a1) ? (string)$a1 : '';
    echo "<div style=\"margin:20px;padding:16px;border:1px solid #ccc;background:#fff;color:#333;\">";
    echo "<div style=\"font-size:16px;font-weight:bold;\">国家页面校验失败或已过期</div>";
    echo "<div style=\"margin-top:8px;\">请返回游戏重新打开，或重新登录后再进入。</div>";
    if ($__uid > 0 && $__sid !== '') {
        echo "<div style=\"margin-top:12px;\"><a href=\"xy.php?uid={$__uid}&cmd=2&sid=" . htmlspecialchars($__sid, ENT_QUOTES, 'UTF-8') . "\"><font color=blue>返回游戏</font></a></div>";
    }
    echo "</div>";
}

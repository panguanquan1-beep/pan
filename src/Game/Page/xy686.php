<?php
include_once("./Front/helpers.php");
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");

if($zsspd==1){

    // 获取当前动作类型（list列表 / detail详情）和活动ID
    $act_type = isset($_GET['type']) ? $_GET['type'] : 'latest';
    $aid = isset($_GET['aid']) ? intval($_GET['aid']) : 0;

    // ==========================================
    // 模式一：展示详情页（当你点击具体活动后）
    // ==========================================
if ($act_type == 'detail' && $aid > 0) {
    
    // 根据 $aid 输出不同的文字
    if ($aid == 1) {
        echo "你以为只有这些奖励就够了吗？不！<br>";
        echo "新区独享优惠！<br>";
        echo "机会只有一次！<br>";
        echo "前往不要错过！<br>";
        echo "活动截止查看新区打榜！<br>";
        
    } elseif ($aid == 2) {
        echo "新区打榜胜者为王，谁与争锋！<br>";
        echo "<font color=#FF00FF>新区高手打榜一较高下</font><br>";
        echo "新区的高手怎么耐得住寂寞呢？<br>";
        echo "西游新区，开服打榜开启！<br>";
        echo "攻击榜榜首 绝版称号<br>";
        echo "【暴怒战神】 暴击+5%hp+150000 再送【冠军兵器宝石箱】x2<br>";
        echo "魔攻榜榜首 绝版称号<br>";
        echo "【嗜血魔神】 吸血+5%hp+150000 再送【冠军兵器宝石箱】x2<br>";
        echo "生命榜榜首 绝版称号<br>";
        echo "【影流之主】 闪避+5%hp+150000 再送【冠军兵器宝石箱】x2<br>";
        echo "防御榜榜首 绝版称号<br>";
        echo "【金刚霸主】 抗暴+15%hp+150000 再送【冠军防具宝石箱】x2<br>";
        echo "独立榜榜首 绝版称号<br>";
        echo "【战皇】 暴击+5%吸血+5%命中+5% 再送【冠军兵器宝石箱】x2<br>";
        echo "ps：所有数据截至到2026年7月8日中午12点排行榜数据为准！<br>";
        echo "=================<br>";
        
    } elseif ($aid == 3) {
        echo "发现游戏BUG请及时联系客服反馈！<br>";
        echo "一旦核实，奖励大量【金豆】！<br>";
        
    } elseif ($aid == 4) {
        echo "西游新区区冲级奖励一览<br>";
        echo "最先达到119级的玩家可以再英雄大厅领取奖励<br>";
        echo "1-5名(按领取顺序排名)<br>";
        echo "【新区领跑者】x1<br>";
        echo "【冠军武器宝石召唤箱】x1<br>";
        echo "【金豆】x888<br>";
        echo "【加持的防具宝石箱】x10<br>";
        echo "【100万法宝经验卷轴】x100<br>";
        echo "【财气宝石（防II）】x5<br>";
        echo "【财气宝石（攻）】x5<br>";
        echo "6-30名<br>";
        echo "【如意毫毛】x3<br>";
        echo "【新区领跑者】x1<br>";
        echo "【金豆】x88<br>";
        echo "【加持的防具宝石箱】x10<br>";
        echo "【财气宝石（防）】x5<br>";
        echo "【财气宝石（攻）】x5<br>";
        echo "西游新区活动不停，更多活动豪礼查看游戏内【活动】<br>";
        echo "=================<br>";
        
    } elseif ($aid == 5) {
        echo "每日冲刺赞助再送豪礼，充值即送！<br>";
        
    } elseif ($aid == 6) {
        echo "冲刺消费VIP全年好礼等你拿！<br>";
        
    } elseif ($aid == 7) {
        echo "<font color=#FF00FF>你知道吗？</font><br>";
        echo "听说在玄武大街来个金银山山神，带着大量传说中的宝物来到了长安，金银山可是上古仙家的圣地，如果能到里面寻宝，那可就得发财了<br>";
        echo "海量法宝经验，银两，拿到手软，更有绝版专属道具【元素之王（传说）】、【五级师门装备材料宝箱】、【至尊仙丹(抗爆)】、【至尊仙丹(命中)】、【至尊仙丹(暴击)】、【至尊仙丹(闪避)】等等宝物~~<br>";
        echo "快去玄武大街找到金银山山神寻宝吧！<br>";
        
    } elseif ($aid == 8) {
        echo "共贺新区开放！<br>";
        echo "全服打怪双倍经验奖励！<br>";
        echo "助力升级！<br>";
        
    } elseif ($aid == 9) {
        echo "城战活动来袭！<br>";
        echo "参与城战免费得金豆！<br>";
        echo "鉴于新的城战系统已经经过多次优化，目前来看还是非常不错的！<br>";
        echo "为了激励鼓舞大家参与到城战中来，在活动期间只要参与城战（在城战区域内杀1人以上，或者对城门造成50万血以上伤害）即可免费获得【万能仙果】x5，【二级防御强化之源】x1，【城战先锋（限定称号）】x1奖励。<br>";
        echo "希望大家多多参与城战系统！有什么BUG请立即提交，有奖励！<br>";
        
    } elseif ($aid == 10) {
        echo "活动【轩辕密境】开放啦！大量疯狂的妖魔出现在了【轩辕庙】（轩辕坟内）的【轩辕密境】内！海量法宝经验来袭，快去【轩辕密境探险吧】~~~<br>";
        echo "活动时间：每周(3/5/7)每天7点-7点20 19点-19点20<br>";
        
    } elseif ($aid == 11) {
        echo "在长安城的青龙街，有个【轮回石】你发现了吗？<br>";
        echo "现在活动期间每天可以免费进入挑战一次，随机获得大量材料<br>";
        echo "但是它更重要的是高级宠物被动技能书的掉落哟~<br>";
        
    } elseif ($aid == 12) {
        echo "<font color=#FF00FF>出谋划策西游由你主宰</font><br>";
        echo "对游戏有什么内容啊，玩法啊，活动啊，发展啊等等的建议都可以直接告诉我们咯~<br>";
        echo "说出你的想法，西游就是你的西游~<br>";
        
    } else {
        echo "<font color=red>该活动详情正在整理中，敬请期待！</font><br>";
    }
    
    echo "<font color=black>====================</font><br>";
        
        // 详情页的返回按钮
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=latest&&sid=$a1' style='color:blue; text-decoration:underline;'>返回最新活动列表</a><br>";
        
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>返回游戏</a><br>";

    } 
    // ==========================================
    // 模式二：展示所有列表页
    // ==========================================
    else {
        // ======== 顶部导航栏 ========
        
        // 1. 最新活动
        if($act_type == 'latest'){
            echo "<font color=black>最新活动</font>"; 
        } else {
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0; 
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=latest&&sid=$a1' style='color:blue; text-decoration:underline;'>最新活动</a>";
        }
        echo "<font color=black>|</font>";
        
        // 2. 每日活动
        if($act_type == 'daily'){
            echo "<font color=black>每日活动</font>";
        } else {
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0; 
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=daily&&sid=$a1' style='color:blue; text-decoration:underline;'>每日活动</a>";
        }
        echo "<font color=black>|</font>";
        
        // 3. 福利中心
        if($act_type == 'welfare'){
            echo "<font color=black>福利中心</font>";
        } else {
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=welfare&&sid=$a1' style='color:blue; text-decoration:underline;'>福利中心</a>";
        }
        echo "<font color=black>|</font>";
        
        // 4. 每日首冲
        if($act_type == 'first'){
            echo "<font color=black>每日首冲</font>";
        } else {
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=first&&sid=$a1' style='color:blue; text-decoration:underline;'>每日首冲</a>";
        }
        echo "<br>";


        // ======== 内容展示区 ========
        if ($act_type == 'latest') {
            // 【最新活动】列表：一字不差，完全还原截图颜色
            
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=1&&sid=$a1' style='color:red; text-decoration:underline;'>【新区独享】抢绝版帝王皇宫</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=2&&sid=$a1' style='color:red; text-decoration:underline;'>新区打榜胜者为王</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=3&&sid=$a1' style='color:red; text-decoration:underline;'>举报BUG【金豆】拿到手软</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=4&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>西游新区冲级大赛</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=687; $npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:red; text-decoration:underline;'>每日冲刺赞助再送豪礼</a><br>";

            echo cmd_a("冲刺消费V&nbsp;I&nbsp;P全年好礼",689,0,"#ff00ff")."<br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=7&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>金银山疯狂寻宝不能停</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=8&&sid=$a1' style='color:blue; text-decoration:underline;'>新区共贺全服双倍经验</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=9&&sid=$a1' style='color:blue; text-decoration:underline;'>激情城战更有豪礼相送</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=10&&sid=$a1' style='color:blue; text-decoration:underline;'>轩辕密境限时开放</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=11&&sid=$a1' style='color:blue; text-decoration:underline;'>轮回幻境免费挑战</a><br>";

            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=686; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&type=detail&aid=12&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>出谋划策西游由你主宰</a><br>";

        } elseif ($act_type == 'daily') {
            // 【每日活动】列表
            echo "<font color=#FF00FF>【每日长期活动/挑战列表】</font><br>";
            echo "凶兽BOSS活动：(00:00~24:00)<br>";
            echo "轮回幻境活动：(00:00~24:00)<br>";
            echo "全服双倍经验：(00:00~24:00)<br>";
            echo "洞天福地活动：(00:00~24:00)<br>";
            echo "地府抓鬼活动：(00:00~24:00)<br>";
            echo "噩梦深渊活动：(00:00~24:00)<br>";
            echo "幻想大剧场活动：(00:00~24:00)<br>";
            echo "金银山寻宝活动：(00:00~24:00)<br>";
            echo "偷取【凤凰蛋】：(上午8:00~8:59，晚上(20:00-20:59))<br>";
            echo "恶魔广场活动：(上午10:00~10:36，下午14:00~14:36，晚上20:00~20:36，凌时00:00~00:36)<br>";
            echo "升级送豪礼活动：(00:00~24:00)<br>";
            echo "邀请玩家送豪礼活动：(00:00~24:00)<br>";
            echo "活跃得绝版道具活动：(00:00~24:00)<br>";
            echo "女神的思恋活动：(每月14日00:00~24:00)<br>";
            echo "【国家攻城战】：(每周六20:25~21:00)<br>";
            echo "挑战兵马俑阵：(00:00~24:00)<br>";
            
        } elseif ($act_type == 'welfare') {
            echo "<font color=red>【福利中心】内容区</font><br>";
        } elseif ($act_type == 'first') {
            echo "<font color=red>【每日首冲】内容区</font><br>";
        }

        // 列表页底部
        echo "<font color=black>====================</font><br>";
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>返回游戏</a><br>";
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1; $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>返回场景</a><br>";
    }

} else {
    // 锁未释放
}

//解锁当前使用的ini
include("./State/jsini.php");
?>
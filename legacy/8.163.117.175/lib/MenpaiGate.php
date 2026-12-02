<?php
/**
 * 长安城：坐船(交船票)进长安 + 首次入长安选门派 + 头衔查找
 *
 * 头衔 = 门派名 + 称谓。称谓随等级段 / 转职阶段变化，不是永久写死的「方寸山道士」。
 * 初始称谓：方寸山=道士（实录）；龙宫=虾兵（入派礼包文案）；将军府=兵勇（官方 39 转职前头衔）。
 */
class MenpaiGate
{
    const CHANGAN_DTX = 1;
    const MIN_LEVEL = 10;   // 首次进长安弹「拜师」的等级（xy.php / mapid.php 用），不是进城门槛
    const ENTER_LEVEL = 9;  // yucun-chuanpiao：官方 9 级即可去长安；未满 9 级、无门派、也没交船票才拦
    const SAIL_QUEST = 1008;
    /** 门派编号沿用老代码 all_zt.mpp：1将军府 2龙宫 3月宫 4方寸山 5普陀山（3/5 仅老玩家保留） */
    public static $NAMES = array(1 => '将军府', 2 => '龙宫', 3 => '月宫', 4 => '方寸山', 5 => '普陀山');
    /**
     * 初始称谓（拜师后 / 最低等级段）。方寸山=道士（实录）；龙宫=虾兵；将军府=参将（用户指定）。
     * 显示时用 touxian($mp, $level [, $zhuanzhi])，不要把 门派+称谓 拼成固定字符串到处写。
     */
    public static $INIT_CHENGWEI = array(
        1 => '兵勇',   // 官方转职前头衔（将军府兵勇）
        2 => '虾兵',   // 入派礼包文案（龙宫）
        3 => '仙子',   // 占位：月宫（老玩家）
        4 => '道士',   // 参考服实录（方寸山拜师后）
        5 => '和尚',   // 占位：普陀山（老玩家）
    );
    /**
     * 等级段 / 转职覆盖：array(门派 => array( array('min'=>N,'max'=>M,'zhuanzhi'=>0,'cw'=>'称谓'), ... ))
     * 命中第一条匹配的覆盖；未命中则回落到 $INIT_CHENGWEI。
     * 已知：方寸山 39级转职=1 → 小天师。其它门派/阶段未知（见 docs/39级转职.md）。
     */
    public static $RANK_OVERRIDES = array(
        // 将军府：兵勇 → 参将（39，官方实录）→ 小将军（79，此前配置，本段未走）
        1 => array(
            array('min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '参将'),
            array('min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '小将军'),
        ),
        // 龙宫：虾兵 → 提督（39，实录）→ 小龙神（79，实录）
        2 => array(
            array('min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '提督'),
            array('min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '小龙神'),
        ),
        // 方寸山：道士 → 小天师（39，实录）→ 真人（79，自己起名）
        4 => array(
            array('min' => 1, 'max' => 9999, 'zhuanzhi' => 1, 'cw' => '小天师'),
            array('min' => 1, 'max' => 9999, 'zhuanzhi' => 2, 'cw' => '真人'),
        ),
    );
    /** 新手入派礼包。方寸山为实录；龙宫/将军府为同结构占位。文案里的「道士/虾兵/参将」只描述拜师瞬间，不锁定终生头衔 */
    public static $KIT = array(
        4 => array('text' => '你已经成功拜入菩提方寸山门下！成为了一名方寸山道士！灵台方寸，斜月三星，这是师门给你的一点礼物，希望你为了方寸山的壮大多多努力！',
                   'items' => '9414:1,9415:1,9416:1,9417:1,9418:1,9419:1,9420:1', 'skills' => array(105 => '谈笑', 106 => '勇斗')),
        2 => array('text' => '你已经成功拜入东海龙宫门下！成为了一名龙宫虾兵！这是师门给你的一点礼物，希望你为了龙宫的壮大多多努力！',
                   'items' => '9421:1,9416:1,9417:1,9418:1,9419:1,9420:1', 'skills' => array(103 => '风波', 104 => '风叉')),
        1 => array('text' => '你已经成功拜入大唐将军府门下！成为了一名将军府兵勇！这是师门给你的一点礼物，希望你为了将军府的壮大多多努力！',
                   'items' => '9422:1,9416:1,9417:1,9418:1,9419:1,9420:1', 'skills' => array(101 => '灵蛇', 102 => '拔草')),
    );

    public static function isChangan($dtx) { return (int)$dtx === self::CHANGAN_DTX; }
    public static function hasMenpai($mp) { return isset(self::$NAMES[(int)$mp]); }

    /** 当前称谓（不含门派名）；按 (门派, 等级段, 转职) 查表 */
    public static function chengwei($mp, $level = 1, $zhuanzhi = 0)
    {
        $mp = (int)$mp; $level = (int)$level; $zhuanzhi = (int)$zhuanzhi;
        if (!self::hasMenpai($mp)) return '';
        if (!empty(self::$RANK_OVERRIDES[$mp])) {
            foreach (self::$RANK_OVERRIDES[$mp] as $r) {
                if ($level >= (int)$r['min'] && $level <= (int)$r['max']
                    && (int)(isset($r['zhuanzhi']) ? $r['zhuanzhi'] : 0) === $zhuanzhi) {
                    return $r['cw'];
                }
            }
        }
        return self::$INIT_CHENGWEI[$mp];
    }

    /** 状态页头衔 = 门派名 + 当前称谓；无门派 → 普通百姓。$level/$zhuanzhi 省略时按初始称谓 */
    public static function touxian($mp, $level = 1, $zhuanzhi = 0)
    {
        if (!self::hasMenpai($mp)) return '普通百姓';
        return self::$NAMES[(int)$mp] . self::chengwei($mp, $level, $zhuanzhi);
    }

    /** 从玩家数据取头衔（推荐调用点） */
    public static function touxianOf($pidOrInfo)
    {
        if (is_array($pidOrInfo)) {
            $mp = isset($pidOrInfo['门派']) ? $pidOrInfo['门派'] : 0;
            $lv = isset($pidOrInfo['等级']) ? $pidOrInfo['等级'] : 1;
            $zz = isset($pidOrInfo['转职']) ? $pidOrInfo['转职'] : 0;
        } else {
            require_once __DIR__ . '/../fqxy/wp/player_view.php';
            $i = pv_info($pidOrInfo);
            $mp = $i['门派']; $lv = $i['等级']; $zz = isset($i['转职']) ? $i['转职'] : 0;
            if (!$zz) { require_once __DIR__ . '/PlayerDb.php'; $zz = (int)PlayerDb::get($pidOrInfo, 'zhuanzhi', '0'); }
        }
        return self::touxian($mp, $lv, $zz);
    }

    public static function canSail($pid)
    {
        require_once __DIR__ . '/QuestDb.php';
        $s = QuestDb::state($pid, self::SAIL_QUEST);
        return $s && $s['state'] === 'done';
    }

    public static function join($pid, $mp)
    {
        require_once __DIR__ . '/QuestDb.php';
        if (!isset(self::$KIT[$mp])) return array();
        $k = self::$KIT[$mp];
        $o = array($k['text']);
        $o = array_merge($o, QuestDb::giveExp($pid, 13250));
        require_once __DIR__ . '/PlayerDb.php'; PlayerDb::addSilver($pid, 3255); $o[] = '银两+3255';
        $o = array_merge($o, QuestDb::giveList($pid, $k['items'], 'menpai:' . $mp));
        foreach ($k['skills'] as $id => $n) if (QuestDb::learnSkill($pid, $id)) $o[] = '学会了' . $n;
        return $o;
    }
}

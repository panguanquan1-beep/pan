<?php
// 玩家快捷键 1–7。顶上分技能、药品、装备、其它，默认只列出技能。

use Hxxy\Module\Skill\SkillService;

include_once "./Front/page_bootstrap.php";
include_once "./Front/helpers.php";
include_once "./Battle/battle_return.php";

if (!page_lock()) {
    page_unlock();
    return;
}

try {
    $raw = (string) ($npcc ?? '');
    $from = '';
    if (preg_match('/_(b|s)$/D', $raw, $origin)) {
        $from = $origin[1];
        $raw = substr($raw, 0, -2);
    }
    if (!preg_match('/^([1-7])(?:_([a-z]+)(?:_([0-9]{1,9}))?)?$/D', $raw, $pick)) {
        echo '这个快捷位不存在。<br/>' . cmd_a('返回快捷键设置', 14) . '<br/>';
        br_echo_link();
        return;
    }

    $slot = (int) $pick[1];
    $action = $pick[2] ?? '';
    $picked = isset($pick[3]) ? (int) $pick[3] : null;
    $tabs = ['skill' => '技能', 'drug' => '药品', 'equip' => '装备', 'other' => '其它'];
    if ($action === '') {
        $action = 'skill';
    }
    if (!isset($tabs[$action]) && !in_array($action, ['clear', 'view'], true)) {
        echo '这个快捷位不存在。<br/>' . cmd_a('返回快捷键设置', 14) . '<br/>';
        br_echo_link();
        return;
    }
    $tab = isset($tabs[$action]) ? $action : 'skill';
    if ($from !== 'b' && $from !== 's') {
        include "./State/user_ini.php";
        $from = (int) $iniFile->getItem('最后页面id', '页面id') === 14 ? 's' : 'b';
    }
    $mark = '_' . $from;

    $skills = [];
    if ($tab === 'skill' || $action === 'skill') {
        $service = SkillService::kai();
        foreach ($service->lieBiao((int) $wjid) as $skill) {
            $id = (int) $skill['id'];
            if ($id === 3 || $service->beiLv($id, $skill['level']) !== null) {
                $skills[$id] = ['name' => $skill['name'], 'kind' => $id === 3 ? 3 : 1];
            }
        }
        if (!isset($skills[15])) {
            $skills[15] = ['name' => '查看', 'kind' => 4];
        }
        ksort($skills, SORT_NUMERIC);
    }
    $healIds = [];
    $healFile = __DIR__ . '/../Item/data/heal.php';
    if (is_file($healFile)) {
        $healMap = include $healFile;
        if (is_array($healMap)) {
            $healIds = $healMap;
        }
    }
    $drugs = [];
    if ($tab === 'drug' || $action === 'drug') {
        class_exists('ItemDb');
        foreach (ItemDb::bagList((int) $wjid, 0, 'bag') as $row) {
            $itemId = (int) ($row['item_id'] ?? 0);
            $isHeal = isset($healIds[$itemId]) || (($row['effect_type'] ?? '') === 'heal');
            if ($itemId <= 0 || (int) ($row['qty'] ?? 0) <= 0 || !$isHeal || isset($drugs[$itemId])) {
                continue;
            }
            $name = (string) ($row['name'] ?? '');
            if ($name === '' && isset($healIds[$itemId]['name'])) {
                $name = (string) $healIds[$itemId]['name'];
            }
            $drugs[$itemId] = ['name' => $name, 'kind' => 2];
        }
    }
    $bag = [];
    if ($tab === 'equip' || $tab === 'other' || $action === 'equip' || $action === 'other') {
        class_exists('ItemDb');
        if ($tab === 'equip' || $action === 'equip') {
            try {
                foreach (ItemDb::equipped((int) $wjid) as $row) {
                    $id = (int) ($row['id'] ?? 0);
                    if ($id > 0) {
                        $bag[$id] = ['name' => (string) $row['name'], 'kind' => 6];
                    }
                }
            } catch (Throwable $e) {
                $bag = [];
            }
            foreach ([ItemDb::bagList((int) $wjid, 1, 'equip'), ItemDb::bagList((int) $wjid, 1, 'bag')] as $rows) {
                foreach ($rows as $row) {
                    $id = (int) ($row['id'] ?? 0);
                    if ($id > 0 && (int) ($row['qty'] ?? 0) > 0 && !isset($bag[$id])) {
                        $bag[$id] = ['name' => (string) $row['name'], 'kind' => 6];
                    }
                }
            }
        } else {
            foreach (ItemDb::bagList((int) $wjid, 5, 'bag') as $row) {
                $itemId = (int) ($row['item_id'] ?? 0);
                $id = (int) ($row['id'] ?? 0);
                if ($id <= 0 || (int) ($row['qty'] ?? 0) <= 0 || isset($healIds[$itemId])) {
                    continue;
                }
                $bag[$id] = ['name' => (string) $row['name'], 'kind' => 7];
            }
        }
    }

    if ($picked !== null) {
        $choice = match ($action) {
            'skill' => $skills[$picked] ?? null,
            'drug' => $drugs[$picked] ?? null,
            'equip', 'other' => $bag[$picked] ?? null,
            'clear' => $picked === 0 ? ['name' => '0', 'kind' => 0] : null,
            'view' => $picked === 1 ? ['name' => '查看', 'kind' => 4] : null,
            default => null,
        };
        if ($choice === null) {
            echo '此技能或药品已不可用，请重新选择。<br/>';
        } else {
            include "./State/zd_ini.php";
            $key = '快捷' . $slot;
            $categories = [];
            foreach (['快捷技能id' => $picked, '快捷分类' => $choice['kind'], '快捷名字' => $choice['name']] as $category => $value) {
                $categories[$category] = $iniFile->getCategory($category);
                $categories[$category][$key] = $value;
            }
            if ($iniFile->replaceCategories($categories)) {
                if ($slot === 1) {
                    PlayerDb::del($wjid, 'jn_default');
                }
                if (!empty($GLOBALS['__shortcutReturnProbe'])) {
                    echo $from === 's' ? '回到设置页' : '回到战斗页';
                    return;
                }
                if ($from === 's') {
                    $npcc = 0;
                    include "./Page/xy014.php";
                    return;
                }
                page_unlock();
                include "./State/user_ini.php";
                $iniFile->updItem('最后页面id', ['页面id' => 15]);
                $back = br_target();
                if ((int) $back['page'] === 130) {
                    include "./Page/xy130.php";
                } elseif ((int) $back['page'] === 389) {
                    $npcc = $back['npc'];
                    include "./Page/xy389.php";
                } else {
                    include "./Page/xy010.php";
                }
                return;
            } else {
                echo '快捷设置未保存，请重试。<br/>';
            }
        }
    }

    echo "快捷键{$slot}设置<br/>";
    $tabHtml = [];
    foreach ($tabs as $key => $label) {
        $tabHtml[] = $key === $tab ? $label : cmd_a($label, 15, "{$slot}_{$key}{$mark}");
    }
    echo implode('|', $tabHtml) . '<br/>';

    $list = match ($tab) {
        'drug' => $drugs,
        'equip', 'other' => $bag,
        default => $skills,
    };
    if (!$list) {
        echo match ($tab) {
            'drug' => '没有可用药品。<br/>',
            'equip' => '没有可用装备。<br/>',
            'other' => '没有其它物品。<br/>',
            default => '没有已学技能。<br/>',
        };
    }
    foreach ($list as $id => $choice) {
        echo cmd_a(htmlspecialchars($choice['name'], ENT_QUOTES, 'UTF-8'), 15, "{$slot}_{$tab}_{$id}{$mark}") . '<br/>';
    }
    echo cmd_a('清除快捷设置', 15, "{$slot}_clear_0{$mark}") . '<br/>';
    echo cmd_a('返回快捷键设置', 14) . '<br/>';
    br_echo_link();
} finally {
    page_unlock();
}

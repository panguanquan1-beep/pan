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
    if (!preg_match('/^([1-7])(?:_([a-z]+)(?:_([0-9]{1,9}))?)?$/D', (string) ($npcc ?? ''), $pick)) {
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

    $skills = [];
    if ($tab === 'skill' || $action === 'skill') {
        $service = SkillService::kai();
        foreach ($service->lieBiao((int) $wjid) as $skill) {
            $id = (int) $skill['id'];
            if ($id === 3 || $service->beiLv($id, $skill['level']) !== null) {
                $skills[$id] = ['name' => $skill['name'], 'kind' => $id === 3 ? 3 : 1];
            }
        }
        ksort($skills, SORT_NUMERIC);
    }
    $drugs = [];
    if ($tab === 'drug' || $action === 'drug') {
        include "./State/dy_ini.php";
        foreach ($iniFile->getCategory('丹药名字') as $id => $name) {
            if ((int) $id > 0 && (int) $iniFile->getItem('丹药数量', $id) > 0) {
                $drugs[(int) $id] = ['name' => $name, 'kind' => 2];
            }
        }
    }
    $bag = [];
    if ($tab === 'equip' || $tab === 'other' || $action === 'equip' || $action === 'other') {
        $cat = ($tab === 'equip' || $action === 'equip') ? 1 : 5;
        $kind = $cat === 1 ? 6 : 7;
        if (class_exists('ItemDb', false)) {
            foreach (ItemDb::bagList((int) $wjid, $cat, 'bag') as $row) {
                $id = (int) ($row['id'] ?? 0);
                if ($id > 0 && (int) ($row['qty'] ?? 0) > 0) {
                    $bag[$id] = ['name' => (string) $row['name'], 'kind' => $kind];
                }
            }
        }
    }

    echo "快捷键{$slot}设置<br/>";
    $tabHtml = [];
    foreach ($tabs as $key => $label) {
        $tabHtml[] = $key === $tab ? $label : cmd_a($label, 15, "{$slot}_{$key}");
    }
    echo implode('|', $tabHtml) . '<br/>';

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
                echo $picked === 0 ? '已清除快捷设置。<br/>' : '已设为：' . htmlspecialchars($choice['name'], ENT_QUOTES, 'UTF-8') . '<br/>';
            } else {
                echo '快捷设置未保存，请重试。<br/>';
            }
        }
    }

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
        echo cmd_a(htmlspecialchars($choice['name'], ENT_QUOTES, 'UTF-8'), 15, "{$slot}_{$tab}_{$id}") . '<br/>';
    }
    if ($tab === 'other') {
        echo cmd_a('查看', 15, "{$slot}_view_1") . '<br/>';
    }
    echo cmd_a('清除快捷设置', 15, "{$slot}_clear_0") . '<br/>';
    echo cmd_a('返回快捷键设置', 14) . '<br/>';
    br_echo_link();
} finally {
    page_unlock();
}

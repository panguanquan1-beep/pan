<?php
// 玩家快捷键 1–7：通过已登记的页面参数选择技能或药品，不改变当前战斗。

use Hxxy\Module\Skill\SkillService;

include_once "./Front/page_bootstrap.php";
include_once "./Front/helpers.php";
include_once "./Battle/battle_return.php";

if (!page_lock()) {
    page_unlock();
    return;
}

try {
    if (!preg_match('/^([1-7])(?:_(skill|drug|clear|view)_([0-9]{1,9}))?$/D', (string) ($npcc ?? ''), $pick)) {
        echo '这个快捷位不存在。<br/>' . cmd_a('返回快捷键设置', 14) . '<br/>';
        br_echo_link();
        return;
    }

    $slot = (int) $pick[1];
    $skills = [];
    $service = SkillService::kai();
    foreach ($service->lieBiao((int) $wjid) as $skill) {
        $id = $skill['id'];
        if ($id === 3 || $service->beiLv($id, $skill['level']) !== null) {
            $skills[$id] = ['name' => $skill['name'], 'kind' => $id === 3 ? 3 : 1];
        }
    }
    include "./State/dy_ini.php";
    $drugs = [];
    foreach ($iniFile->getCategory('丹药名字') as $id => $name) {
        if ((int) $id > 0 && (int) $iniFile->getItem('丹药数量', $id) > 0) {
            $drugs[$id] = ['name' => $name, 'kind' => 2];
        }
    }

    echo "快捷键{$slot}设置<br/>";
    if (isset($pick[2])) {
        $id = (int) $pick[3];
        $choice = match ($pick[2]) {
            'skill' => $skills[$id] ?? null,
            'drug' => $drugs[$id] ?? null,
            'clear' => $id === 0 ? ['name' => '0', 'kind' => 0] : null,
            'view' => $id === 1 ? ['name' => '查看', 'kind' => 4] : null,
        };
        if ($choice === null) {
            echo '此技能或药品已不可用，请重新选择。<br/>';
        } else {
            include "./State/zd_ini.php";
            $key = '快捷' . $slot;
            $categories = [];
            foreach (['快捷技能id' => $id, '快捷分类' => $choice['kind'], '快捷名字' => $choice['name']] as $category => $value) {
                $categories[$category] = $iniFile->getCategory($category);
                $categories[$category][$key] = $value;
            }
            if ($iniFile->replaceCategories($categories)) {
                // 第1格原先会被默认技能覆盖；手动设置这一格后用新值。
                if ($slot === 1) PlayerDb::del($wjid, 'jn_default');
                echo $id === 0 ? '已清除快捷设置。<br/>' : '已设为：' . htmlspecialchars($choice['name'], ENT_QUOTES, 'UTF-8') . '<br/>';
            } else {
                echo '快捷设置未保存，请重试。<br/>';
            }
        }
    }

    foreach (['skill' => ['战斗技能', $skills], 'drug' => ['战斗药品', $drugs]] as $type => [$title, $choices]) {
        echo $title . '：<br/>';
        if (!$choices) echo '暂无可用选项。<br/>';
        foreach ($choices as $id => $choice) {
            echo cmd_a(htmlspecialchars($choice['name'], ENT_QUOTES, 'UTF-8'), 15, "{$slot}_{$type}_{$id}") . '<br/>';
        }
    }
    echo cmd_a('查看', 15, "{$slot}_view_1") . '<br/>';
    echo cmd_a('清除快捷设置', 15, "{$slot}_clear_0") . '<br/>';
    echo cmd_a('返回快捷键设置', 14) . '<br/>';
    br_echo_link();
} finally {
    page_unlock();
}

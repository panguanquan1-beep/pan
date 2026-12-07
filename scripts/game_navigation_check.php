<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Http\GameNavigation;
use Hxxy\Http\LinkBook;

function check(bool $ok, string $test): void
{
    if (!$ok) throw new RuntimeException($test);
    echo "通过：$test\n";
}

$ini = new class {
    private array $sections = [];
    public function replaceCategories(array $sections): void { $this->sections = $sections; }
    public function getItem(string $section, string $key): mixed { return $this->sections[$section][$key] ?? null; }
};

$_SESSION = [];
$sid = 'test-session';
GameNavigation::entering($sid);
check(GameNavigation::isEntry('1', $sid, 39), '选区进入游戏可以使用入口命令');
GameNavigation::remember($sid, 39, '最近一次正常游戏页');
check(!GameNavigation::isEntry('1', $sid, 39), '刷新旧的进入游戏地址不再重新进入游戏');

LinkBook::write($ini, 37, 39, [37, '', 38, 39], [2, '', 348, 703], [0, '', 1, 200]);
check(GameNavigation::linkedPage($ini, '38', 37, 39) === 348
    && GameNavigation::linkedPage($ini, '39', 37, 39) === 703, '本页已登记的战斗和物品命令仍可执行');
LinkBook::write($ini, 40, 42, [40, '', 42], [2, '', 11], [0, '', 0]);
check(GameNavigation::linkedPage($ini, '38', 40, 42) === 0 && GameNavigation::linkedPage($ini, '41', 40, 42) === 0
    && GameNavigation::linkedPage($ini, '42suffix', 40, 42) === 0, '旧命令、编号空缺和无效编号都不执行页面');
check(GameNavigation::restore($sid, 39) === '最近一次正常游戏页'
    && GameNavigation::restore($sid, 42) === null && GameNavigation::restore('other', 39) === null,
    '只恢复与当前会话和命令单一致的页面副本');

$until = GameNavigation::waitUntil($sid, 20.05, 20.0, false);
check(abs($until - 22.05) < 0.00001 && GameNavigation::waitUntil($sid, 21.00, 20.0, true) === $until
    && GameNavigation::waitUntil($sid, 22.049, 20.0, false) === $until, '触发后等待两秒，提前点继续不会跳过或延长等待');
$resume = GameNavigation::resumeUrl(10001, $sid);
$wait = GameNavigation::waitPage($resume, 2.0);
check(str_contains($wait, '点击太快了，请稍等…') && str_contains($wait, '>继续</a>')
    && str_contains($wait, 'location.replace(next.href)') && str_contains($wait, '}, 2000);')
    && !str_contains($resume, 'cmd='), '等待页自动回到已保存的页面，不携带原操作命令');
check(GameNavigation::waitUntil($sid, 22.05, 20.0, true) === 0.0 && GameNavigation::restore($sid, 39) !== null,
    '等待结束后恢复旧内容，等待过程不会覆盖它');
$script = GameNavigation::historyScript($sid, 3, $resume);
check(str_contains($script, "includes('返回游戏')") && str_contains($script, "searchParams.set('backgame', '1')")
    && str_contains($script, 'location.assign(next.href)'),
    '后退页上的返回游戏会重新进入当前场景');

$actions = 0;
$forms = GameNavigation::bindSelfPosts(
    '<form action="" method="post"></form><form METHOD=POST></form><form method="get" action=""></form>'
        . '<form method="POST" action="xy.php?cmd=42"></form>',
    static function () use (&$actions): string { return 'xy.php?uid=10001&cmd=' . ++$actions; },
);
check($actions === 2 && str_contains($forms, 'action="xy.php?uid=10001&amp;cmd=1"')
    && str_contains($forms, 'action="xy.php?uid=10001&amp;cmd=2"') && str_contains($forms, '<form method="get" action="">')
    && str_contains($forms, 'action="xy.php?cmd=42"'), '旧式自提交表单使用新命令，其他表单不改');

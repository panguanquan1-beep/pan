<?php
// Phase D/E：npc/data/combat_stats.php、dialogue.php → monster_def、npc_info
if (php_sapi_name() !== 'cli') exit;
$dir = __DIR__;
for ($i = 0; $i < 6; $i++) {
    if (is_file($dir . '/src/autoload.php')) {
        require_once $dir . '/src/autoload.php';
        break;
    }
    $parent = dirname($dir);
    if ($parent === $dir) {
        break;
    }
    $dir = $parent;
}
$c = include dirname(__DIR__, 2) . '/src/Game/Dialogue/data/combat_stats.php'; NpcStore::replaceCombat($c);
$d = include dirname(__DIR__, 2) . '/src/Game/Dialogue/data/dialogue.php'; NpcStore::replaceDialogue($d);
echo "monster_def=" . count($c) . " npc_info=" . count($d) . "\n";

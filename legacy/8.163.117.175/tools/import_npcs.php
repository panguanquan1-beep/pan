<?php
// Phase D/E：npc/data/combat_stats.php、dialogue.php → monster_def、npc_info
if (php_sapi_name() !== 'cli') exit;
require_once __DIR__ . '/../lib/NpcStore.php';
$c = include __DIR__ . '/../fqxy/npc/data/combat_stats.php'; NpcStore::replaceCombat($c);
$d = include __DIR__ . '/../fqxy/npc/data/dialogue.php'; NpcStore::replaceDialogue($d);
echo "monster_def=" . count($c) . " npc_info=" . count($d) . "\n";

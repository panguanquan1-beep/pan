<?php
// Phase D：data/*.php → DB（可重复执行，整体重建）
if (php_sapi_name() !== 'cli') exit;
require_once dirname(__DIR__, 2) . '/src/Legacy/MapImport.php';
echo json_encode(map_import_all()), "\n";

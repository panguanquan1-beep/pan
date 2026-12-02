<?php
// Phase D：data/*.php → DB（可重复执行，整体重建）
if (php_sapi_name() !== 'cli') exit;
require_once __DIR__ . '/../lib/MapImport.php';
echo json_encode(map_import_all()), "\n";

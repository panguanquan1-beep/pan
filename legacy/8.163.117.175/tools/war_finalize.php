<?php
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../lib/CountrySystem.php";
$city = CountrySystem::warTodayCity();
if (!$city) { echo "no_war_city\n"; exit(0); }
$status = CountrySystem::warStatus($city);
echo "city=" . $city["id"] . " status=" . $status . " summary=" . implode(" | ", CountrySystem::warSummary($city)) . "\n";

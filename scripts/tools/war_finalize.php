<?php
require_once dirname(__DIR__, 2) . '/config/app.php';
if (!class_exists('CountrySystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CountrySystem');
}
$city = CountrySystem::warTodayCity();
if (!$city) { echo "no_war_city\n"; exit(0); }
$status = CountrySystem::warStatus($city);
echo "city=" . $city["id"] . " status=" . $status . " summary=" . implode(" | ", CountrySystem::warSummary($city)) . "\n";

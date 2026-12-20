<?php
chdir(__DIR__);
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make("Illuminate\Contracts\Console\Kernel")->bootstrap();

$tables = [
    'users','site_settings','services','doctors','facilities',
    'testimonials','appointments','contacts','departments',
    'job_vacancies','job_applications','page_visits','news',
    'cache','sessions'
];

$sql = "-- Semere Primary Hospital - Data Export\n";
$sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
$sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
$sql .= "SET NAMES utf8mb4;\n\n";

foreach($tables as $table) {
    try {
        $rows = DB::table($table)->get();
        if($rows->isEmpty()) {
            $sql .= "-- Table `$table` is empty\n\n";
            continue;
        }

        $sql .= "-- Data for `$table` (" . $rows->count() . " rows)\n";
        $sql .= "TRUNCATE TABLE `$table`;\n";

        foreach($rows as $row) {
            $row = (array)$row;
            $cols = '`' . implode('`, `', array_keys($row)) . '`';
            $vals = array_map(function($v) {
                if($v === null) return 'NULL';
                return "'" . addslashes($v) . "'";
            }, array_values($row));
            $vals = implode(', ', $vals);
            $sql .= "INSERT INTO `$table` ($cols) VALUES ($vals);\n";
        }
        $sql .= "\n";
        echo "Exported $table: " . $rows->count() . " rows\n";
    } catch(Exception $e) {
        echo "Skip $table: " . $e->getMessage() . "\n";
    }
}

$sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

file_put_contents(__DIR__ . '/hospital_data.sql', $sql);
echo "\nDone! File saved: hospital_data.sql\n";
echo "Size: " . round(filesize(__DIR__ . '/hospital_data.sql') / 1024, 2) . " KB\n";

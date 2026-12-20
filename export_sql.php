<?php
chdir(__DIR__);
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make("Illuminate\Contracts\Console\Kernel")->bootstrap();

$tables = [
    'users','site_settings','services','doctors','facilities',
    'testimonials','appointments','contacts','departments',
    'job_vacancies','job_applications','news',
];

$sql  = "-- Semere Primary Hospital - MySQL Data Export\n";
$sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
$sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
$sql .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
$sql .= "SET NAMES utf8mb4;\n";
$sql .= "SET CHARACTER SET utf8mb4;\n\n";

foreach($tables as $table) {
    try {
        $rows = DB::table($table)->get()->map(fn($r) => (array)$r)->toArray();

        if(empty($rows)) {
            echo "Skip $table: empty\n";
            continue;
        }

        $sql .= "-- --------------------------------------------------------\n";
        $sql .= "-- Data for `$table` (" . count($rows) . " rows)\n";
        $sql .= "-- --------------------------------------------------------\n";
        $sql .= "TRUNCATE TABLE `$table`;\n";

        // Get column names from first row
        $cols = array_keys($rows[0]);
        $colStr = implode(', ', array_map(fn($c) => "`$c`", $cols));

        foreach($rows as $row) {
            $vals = array_map(function($v) {
                if($v === null) return 'NULL';
                // Convert to utf8mb4 safe string
                $v = mb_convert_encoding((string)$v, 'UTF-8', 'UTF-8');
                return "'" . str_replace(
                    ["\\", "'", "\n", "\r", "\x1a"],
                    ["\\\\", "\\'", "\\n", "\\r", "\\Z"],
                    $v
                ) . "'";
            }, array_values($row));

            $sql .= "INSERT INTO `$table` ($colStr) VALUES (" . implode(', ', $vals) . ");\n";
        }

        $sql .= "\n";
        echo "Exported $table: " . count($rows) . " rows\n";

    } catch(Exception $e) {
        echo "Skip $table: " . $e->getMessage() . "\n";
    }
}

$sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

file_put_contents(__DIR__ . '/hospital_data.sql', $sql);
echo "\nDone! Saved: hospital_data.sql (" . round(filesize(__DIR__.'/hospital_data.sql')/1024,2) . " KB)\n";

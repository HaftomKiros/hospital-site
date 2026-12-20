<?php
chdir(__DIR__);
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make("Illuminate\Contracts\Console\Kernel")->bootstrap();

// Get all tables from SQLite
$tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
$tableNames = array_map(fn($t) => $t->name, $tables);

echo "Tables found: " . implode(', ', $tableNames) . "\n\n";

$skip = ['migrations', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'sessions', 'password_reset_tokens'];

$sql  = "-- Semere Primary Hospital - Full MySQL Export\n";
$sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$sql .= "-- SQLite -> MySQL\n\n";
$sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
$sql .= "SET NAMES utf8mb4;\n";
$sql .= "SET CHARACTER SET utf8mb4;\n\n";

foreach($tableNames as $table) {
    if(in_array($table, $skip)) {
        echo "Skip: $table\n";
        continue;
    }

    try {
        $rows = DB::select("SELECT * FROM `$table`");

        if(empty($rows)) {
            echo "Empty: $table\n";
            continue;
        }

        $rows = array_map(fn($r) => (array)$r, $rows);
        $count = count($rows);

        $sql .= "-- Table: `$table` ($count rows)\n";
        $sql .= "TRUNCATE TABLE `$table`;\n";

        $cols = array_keys($rows[0]);
        $colStr = implode(', ', array_map(fn($c) => "`$c`", $cols));

        foreach($rows as $row) {
            $vals = array_map(function($v) {
                if($v === null) return 'NULL';
                $v = (string)$v;
                $v = str_replace(
                    ["\\",   "'",    "\n",   "\r",   "\x1a"],
                    ["\\\\", "\\'",  "\\n",  "\\r",  "\\Z"],
                    $v
                );
                return "'" . $v . "'";
            }, array_values($row));

            $sql .= "INSERT INTO `$table` ($colStr) VALUES (" . implode(', ', $vals) . ");\n";
        }

        $sql .= "\n";
        echo "Exported: $table ($count rows) | Cols: " . implode(', ', $cols) . "\n";

    } catch(Exception $e) {
        echo "ERROR $table: " . $e->getMessage() . "\n";
    }
}

$sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

$file = __DIR__ . '/hospital_data.sql';
file_put_contents($file, $sql);
$size = round(filesize($file)/1024, 2);
echo "\n✓ Saved: hospital_data.sql ($size KB)\n";

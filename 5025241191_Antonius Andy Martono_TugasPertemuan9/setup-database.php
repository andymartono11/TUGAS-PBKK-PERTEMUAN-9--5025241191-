<?php

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$database = new PDO('sqlite:' . __DIR__ . '/data/siakad.sqlite');
$database->exec('PRAGMA busy_timeout = 5000');
$database->exec('PRAGMA foreign_keys = ON');
$database->exec('BEGIN IMMEDIATE');
try {
    if ((int) $database->query('PRAGMA user_version')->fetchColumn() === 0) {
        $database->exec(file_get_contents(__DIR__ . '/data/schema.sql'));
        $database->exec(file_get_contents(__DIR__ . '/data/seed.sql'));
    }
    $database->exec('COMMIT');
    echo "Database SIAKAD siap.\n";
} catch (Throwable $error) {
    $database->exec('ROLLBACK');
    throw $error;
}
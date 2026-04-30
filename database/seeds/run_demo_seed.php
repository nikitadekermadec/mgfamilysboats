#!/usr/bin/env php
<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__, 2));

require_once BASE_PATH . '/bootstrap/helpers.php';

load_env(BASE_PATH . '/.env');

$config = require BASE_PATH . '/config/database.php';
$seedFile = BASE_PATH . '/database/seeds/demo_seed_reset.sql';

if (!is_file($seedFile)) {
    fwrite(STDERR, "Seed file not found: {$seedFile}\n");
    exit(1);
}

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
    $config['host'],
    $config['port'],
    $config['database'],
    $config['charset']
);

$sql = file_get_contents($seedFile);
if ($sql === false) {
    fwrite(STDERR, "Unable to read seed file: {$seedFile}\n");
    exit(1);
}

$statements = [];
$buffer = '';

foreach (preg_split("/\R/", $sql) as $line) {
    $trimmed = trim($line);

    if ($trimmed === '' || str_starts_with($trimmed, '--')) {
        continue;
    }

    $buffer .= $line . PHP_EOL;

    if (str_ends_with(rtrim($line), ';')) {
        $statement = trim($buffer);

        if ($statement !== '') {
            $statements[] = $statement;
        }

        $buffer = '';
    }
}

if (trim($buffer) !== '') {
    $statements[] = trim($buffer);
}

try {
    $pdo = new PDO(
        $dsn,
        (string) $config['username'],
        (string) $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $pdo->beginTransaction();

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }

    $pdo->commit();

    $counts = [
        'boats' => (int) $pdo->query("SELECT COUNT(*) FROM boats WHERE slug LIKE 'demo-%'")->fetchColumn(),
        'availabilities' => (int) $pdo->query("
            SELECT COUNT(*)
            FROM availabilities
            WHERE boat_id IN (SELECT id FROM boats WHERE slug LIKE 'demo-%')
        ")->fetchColumn(),
        'clients' => (int) $pdo->query("SELECT COUNT(*) FROM clients WHERE email LIKE '%@demo.local'")->fetchColumn(),
        'reservations' => (int) $pdo->query("SELECT COUNT(*) FROM reservations WHERE reference LIKE 'DEMO-%'")->fetchColumn(),
        'history' => (int) $pdo->query("
            SELECT COUNT(*)
            FROM reservation_status_history
            WHERE reservation_id IN (SELECT id FROM reservations WHERE reference LIKE 'DEMO-%')
        ")->fetchColumn(),
    ];

    echo "Demo seed applied successfully.\n";
    echo sprintf(
        "Inserted %d boats, %d availabilities, %d clients, %d reservations, %d history rows.\n",
        $counts['boats'],
        $counts['availabilities'],
        $counts['clients'],
        $counts['reservations'],
        $counts['history']
    );
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(STDERR, "Demo seed failed: {$e->getMessage()}\n");
    exit(1);
}

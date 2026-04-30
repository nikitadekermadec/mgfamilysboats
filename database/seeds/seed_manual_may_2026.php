<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap/helpers.php';

load_env(dirname(__DIR__, 2) . '/.env');

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
    env('DB_HOST', '127.0.0.1'),
    (int) env('DB_PORT', 3306),
    env('DB_DATABASE', 'mg_family_boats'),
    env('DB_CHARSET', 'utf8mb4')
);

$pdo = new PDO(
    $dsn,
    (string) env('DB_USERNAME', 'root'),
    (string) env('DB_PASSWORD', ''),
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

$boats = $pdo->query("SELECT id, name, slug FROM boats WHERE status = 'active' ORDER BY id ASC")->fetchAll();
$adminId = (int) ($pdo->query("SELECT id FROM admins WHERE is_active = 1 ORDER BY id ASC LIMIT 1")->fetchColumn() ?: 0);

$blockedDaysBySlug = [
    'demo-lagoon-star' => [
        '2026-05-05' => 'Maintenance batteries',
        '2026-05-19' => 'Sortie privee interne',
    ],
    'demo-mangrove-sun' => [
        '2026-05-08' => 'Controle technique',
        '2026-05-22' => 'Meteo defavorable',
    ],
    'demo-reef-breeze' => [
        '2026-05-12' => 'Nettoyage pont et sellerie',
        '2026-05-26' => 'Maintenance moteur electrique',
    ],
    'demo-harbor-shadow' => [
        '2026-05-15' => 'Bateau reserve pour shooting',
    ],
];

$insert = $pdo->prepare(
    'INSERT INTO availabilities (
        boat_id,
        date,
        start_time,
        end_time,
        slot_type,
        status,
        block_reason,
        created_by_admin_id,
        created_at,
        updated_at
    ) VALUES (
        :boat_id,
        :date,
        :start_time,
        :end_time,
        :slot_type,
        :status,
        :block_reason,
        :created_by_admin_id,
        :created_at,
        :updated_at
    )'
);

$exists = $pdo->prepare('SELECT 1 FROM availabilities WHERE boat_id = :boat_id AND date = :date LIMIT 1');

$start = new DateTimeImmutable('2026-05-01');
$end = new DateTimeImmutable('2026-05-31');
$current = $start;
$inserted = 0;
$skipped = 0;
$insertedByBoat = [];

while ($current <= $end) {
    $date = $current->format('Y-m-d');

    foreach ($boats as $boat) {
        $boatId = (int) $boat['id'];
        $slug = (string) $boat['slug'];

        $exists->execute([
            'boat_id' => $boatId,
            'date' => $date,
        ]);

        if ($exists->fetchColumn() !== false) {
            $skipped++;
            continue;
        }

        $blockReason = $blockedDaysBySlug[$slug][$date] ?? null;
        $status = $blockReason !== null ? 'blocked' : 'available';
        $timestamp = date('Y-m-d H:i:s');

        $insert->execute([
            'boat_id' => $boatId,
            'date' => $date,
            'start_time' => '09:00:00',
            'end_time' => '16:00:00',
            'slot_type' => 'full_day',
            'status' => $status,
            'block_reason' => $blockReason,
            'created_by_admin_id' => $adminId > 0 ? $adminId : null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        $inserted++;
        $insertedByBoat[$boatId] = ($insertedByBoat[$boatId] ?? 0) + 1;
    }

    $current = $current->modify('+1 day');
}

echo "Manual May 2026 availabilities seeded.\n";
echo "Inserted: {$inserted}\n";
echo "Skipped existing: {$skipped}\n";

foreach ($boats as $boat) {
    $boatId = (int) $boat['id'];
    $count = $insertedByBoat[$boatId] ?? 0;
    echo sprintf("- #%d %s: %d inserted\n", $boatId, (string) $boat['name'], $count);
}

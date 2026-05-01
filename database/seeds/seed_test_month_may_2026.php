<?php

declare(strict_types=1);

use App\Core\Database;

require dirname(__DIR__, 2) . '/bootstrap/app.php';

$pdo = Database::connection();
$now = '2026-04-30 10:00:00';

$insert = static function (PDO $pdo, string $table, array $data): int {
    $columns = array_keys($data);
    $sql = sprintf(
        'INSERT INTO %s (%s) VALUES (%s)',
        $table,
        implode(', ', $columns),
        implode(', ', array_map(static fn (string $column): string => ':' . $column, $columns))
    );

    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);

    return (int) $pdo->lastInsertId();
};

$pdo->beginTransaction();

try {
    foreach ([
        'reservation_status_history',
        'email_logs',
        'reservations',
        'availabilities',
        'boat_images',
        'contact_messages',
        'clients',
        'boats',
    ] as $table) {
        $pdo->exec('DELETE FROM ' . $table);
    }

    $pdo->commit();

    foreach ([
        'reservation_status_history',
        'email_logs',
        'reservations',
        'availabilities',
        'boat_images',
        'contact_messages',
        'clients',
        'boats',
    ] as $table) {
        $pdo->exec('ALTER TABLE ' . $table . ' AUTO_INCREMENT = 1');
    }

    $pdo->beginTransaction();

    $adminId = (int) $pdo->query('SELECT id FROM admins ORDER BY id ASC LIMIT 1')->fetchColumn();
    $adminId = $adminId > 0 ? $adminId : null;

    $boats = [];
    $boatRows = [
        'lagoon' => [
            'name' => 'Test Lagoon Family',
            'slug' => 'test-lagoon-family',
            'capacity' => 8,
            'short_description' => 'Bateau actif complet pour tester le parcours standard.',
            'description' => 'Jeu de test principal avec prix, puissance, image de couverture et disponibilités variées sur tout le mois.',
            'engine_power' => '115 ch',
            'price_half_day' => 260.00,
            'price_full_day' => 420.00,
            'status' => 'active',
            'is_featured' => 1,
            'sort_order' => 1,
        ],
        'mangrove' => [
            'name' => 'Test Mangrove Empty Fields',
            'slug' => 'test-mangrove-empty-fields',
            'capacity' => 10,
            'short_description' => null,
            'description' => null,
            'engine_power' => null,
            'price_half_day' => null,
            'price_full_day' => 0.00,
            'status' => 'active',
            'is_featured' => 0,
            'sort_order' => 2,
        ],
        'reef' => [
            'name' => 'Test Reef Maintenance',
            'slug' => 'test-reef-maintenance',
            'capacity' => 6,
            'short_description' => 'Bateau en maintenance pour vérifier les garde-fous.',
            'description' => '',
            'engine_power' => '90 ch',
            'price_half_day' => 180.00,
            'price_full_day' => 350.00,
            'status' => 'maintenance',
            'is_featured' => 0,
            'sort_order' => 3,
        ],
        'inactive' => [
            'name' => 'Test Archive Invisible',
            'slug' => 'test-archive-invisible',
            'capacity' => 4,
            'short_description' => 'Bateau inactif pour vérifier les listes admin.',
            'description' => 'Ne doit pas être proposé comme bateau actif côté réservation.',
            'engine_power' => '',
            'price_half_day' => null,
            'price_full_day' => null,
            'status' => 'inactive',
            'is_featured' => 0,
            'sort_order' => 4,
        ],
    ];

    foreach ($boatRows as $key => $boat) {
        $boats[$key] = $insert($pdo, 'boats', $boat + [
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    $insert($pdo, 'boat_images', [
        'boat_id' => $boats['lagoon'],
        'file_path' => 'assets/images/site/pontoon-beach.jpg',
        'alt_text' => 'Bateau test Lagoon en mer',
        'is_cover' => 1,
        'sort_order' => 1,
        'created_at' => $now,
    ]);

    $insert($pdo, 'boat_images', [
        'boat_id' => $boats['mangrove'],
        'file_path' => 'assets/images/site/coracle-front.png',
        'alt_text' => null,
        'is_cover' => 1,
        'sort_order' => 1,
        'created_at' => $now,
    ]);

    $clients = [];
    $clientRows = [
        'alice' => ['Alice', 'Test-Pending', 'alice.pending@test.local', '+590690000001', 'Guadeloupe', 'fr', 'Client complet avec demandes spéciales.', 1],
        'bruno' => ['Bruno', 'Confirmé', 'bruno.confirme@test.local', '+590690000002', 'France', 'fr', null, 0],
        'chloe' => ['Chloé', 'Annulée', 'chloe.annulee@test.local', '+590690000003', '', 'fr', '', 1],
        'david' => ['David', 'Rejected', 'david.rejected@test.local', '+1 514 000 0004', 'Canada', 'en', 'Client anglophone pour refus.', 0],
        'eva' => ['Eva', 'Completed', 'eva.completed@test.local', '+590690000005', null, 'fr', 'Sortie clôturée.', 1],
        'no_phone_note' => ['Nina', 'Vide', 'nina.vide@test.local', '+590', null, 'fr', null, 0],
    ];

    foreach ($clientRows as $key => [$firstName, $lastName, $email, $phone, $country, $language, $notes, $marketing]) {
        $clients[$key] = $insert($pdo, 'clients', [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'country' => $country,
            'language' => $language,
            'notes' => $notes,
            'marketing_opt_in' => $marketing,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    $availabilityByBoatDate = [];
    $reservedDates = [
        'lagoon' => ['2026-05-03', '2026-05-08'],
        'mangrove' => ['2026-05-05'],
    ];
    $blockedDates = [
        'lagoon' => ['2026-05-02', '2026-05-10', '2026-05-24'],
        'mangrove' => ['2026-05-07', '2026-05-18', '2026-05-28'],
        'reef' => ['2026-05-01', '2026-05-02', '2026-05-03', '2026-05-04', '2026-05-05'],
    ];

    foreach (['lagoon', 'mangrove'] as $boatKey) {
        for ($day = 1; $day <= 31; $day++) {
            $date = sprintf('2026-05-%02d', $day);
            $status = 'available';
            $reason = null;

            if (in_array($date, $reservedDates[$boatKey], true)) {
                $status = 'reserved';
            } elseif (in_array($date, $blockedDates[$boatKey], true)) {
                $status = 'blocked';
                $reason = $day % 2 === 0 ? 'Blocage test avec raison météo.' : '';
            }

            $availabilityByBoatDate[$boatKey][$date] = $insert($pdo, 'availabilities', [
                'boat_id' => $boats[$boatKey],
                'date' => $date,
                'start_time' => '09:00:00',
                'end_time' => '16:00:00',
                'slot_type' => 'full_day',
                'status' => $status,
                'block_reason' => $reason,
                'created_by_admin_id' => $adminId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    foreach (['reef', 'inactive'] as $boatKey) {
        for ($day = 1; $day <= 6; $day++) {
            $date = sprintf('2026-05-%02d', $day);
            $availabilityByBoatDate[$boatKey][$date] = $insert($pdo, 'availabilities', [
                'boat_id' => $boats[$boatKey],
                'date' => $date,
                'start_time' => '09:00:00',
                'end_time' => '16:00:00',
                'slot_type' => 'full_day',
                'status' => $boatKey === 'reef' ? 'blocked' : 'available',
                'block_reason' => $boatKey === 'reef' ? 'Maintenance programmée.' : null,
                'created_by_admin_id' => $adminId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    $reservations = [];
    $reservationRows = [
        'pending' => [
            'TEST-PENDING-001', 'alice', 'lagoon', '2026-05-03', 4, 'pending', 'web', 420.00, 'Demande avec glacière, masque enfant et commentaire long pour tester l’affichage.', null, null, '2026-04-30 09:00:00', null, null,
        ],
        'confirmed' => [
            'TEST-CONF-001', 'bruno', 'mangrove', '2026-05-05', 8, 'confirmed', 'phone', 520.00, null, 'Acompte confirmé par téléphone.', null, '2026-04-29 16:00:00', '2026-04-30 08:00:00', null,
        ],
        'completed' => [
            'TEST-COMP-001', 'eva', 'lagoon', '2026-05-08', 2, 'completed', 'admin', 420.00, '', 'Sortie clôturée dans le jeu de test.', null, '2026-04-25 10:00:00', '2026-04-26 09:00:00', null,
        ],
        'cancelled' => [
            'TEST-CANC-001', 'chloe', 'mangrove', '2026-05-09', 5, 'cancelled', 'whatsapp', null, 'Annulation demandée pour indisponibilité client.', '', 'Client indisponible.', '2026-04-28 11:00:00', null, '2026-04-29 12:00:00',
        ],
        'rejected' => [
            'TEST-REJ-001', 'david', 'lagoon', '2026-05-11', 9, 'rejected', 'web', 420.00, 'Over capacity request kept as admin test data.', null, 'Capacité dépassée pour ce bateau.', '2026-04-27 14:00:00', null, null,
        ],
    ];

    foreach ($reservationRows as $key => [$reference, $clientKey, $boatKey, $date, $participants, $status, $source, $amount, $special, $internal, $decision, $requestedAt, $confirmedAt, $cancelledAt]) {
        $availabilityId = $availabilityByBoatDate[$boatKey][$date];

        if (in_array($status, ['cancelled', 'rejected'], true)) {
            $pdo->prepare('UPDATE availabilities SET status = :status, updated_at = :updated_at WHERE id = :id')->execute([
                'status' => 'available',
                'updated_at' => $now,
                'id' => $availabilityId,
            ]);
        }

        $reservations[$key] = $insert($pdo, 'reservations', [
            'reference' => $reference,
            'client_id' => $clients[$clientKey],
            'boat_id' => $boats[$boatKey],
            'availability_id' => $availabilityId,
            'slot_date' => $date,
            'start_time' => '09:00:00',
            'end_time' => '16:00:00',
            'participants_count' => $participants,
            'status' => $status,
            'source' => $source,
            'total_amount' => $amount,
            'currency' => 'EUR',
            'special_requests' => $special,
            'internal_note' => $internal,
            'decision_reason' => $decision,
            'requested_at' => $requestedAt,
            'confirmed_at' => $confirmedAt,
            'cancelled_at' => $cancelledAt,
            'created_at' => $requestedAt,
            'updated_at' => $cancelledAt ?? $confirmedAt ?? $requestedAt,
        ]);
    }

    $historyRows = [
        ['pending', null, 'pending', null, 'Demande front-office créée.', '2026-04-30 09:00:00'],
        ['confirmed', null, 'pending', null, 'Demande initiale par téléphone.', '2026-04-29 16:00:00'],
        ['confirmed', 'pending', 'confirmed', $adminId, 'Confirmation admin.', '2026-04-30 08:00:00'],
        ['completed', null, 'pending', null, 'Demande créée par admin.', '2026-04-25 10:00:00'],
        ['completed', 'pending', 'confirmed', $adminId, 'Validation avant départ.', '2026-04-26 09:00:00'],
        ['completed', 'confirmed', 'completed', $adminId, 'Clôture test.', '2026-04-30 09:30:00'],
        ['cancelled', null, 'pending', null, 'Demande WhatsApp.', '2026-04-28 11:00:00'],
        ['cancelled', 'pending', 'cancelled', $adminId, 'Annulation client.', '2026-04-29 12:00:00'],
        ['rejected', null, 'pending', null, 'Demande web reçue.', '2026-04-27 14:00:00'],
        ['rejected', 'pending', 'rejected', $adminId, 'Refus pour capacité.', '2026-04-28 15:00:00'],
    ];

    foreach ($historyRows as [$reservationKey, $oldStatus, $newStatus, $changedBy, $note, $createdAt]) {
        $insert($pdo, 'reservation_status_history', [
            'reservation_id' => $reservations[$reservationKey],
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by_admin_id' => $changedBy,
            'change_note' => $note,
            'created_at' => $createdAt,
        ]);
    }

    $emailRows = [
        ['reservation_request_client', 'alice.pending@test.local', 'Votre demande de reservation a bien ete recue', 'pending', null, $reservations['pending'], null, null, '2026-04-30 09:01:00'],
        ['reservation_request_admin', 'contact@mgfamilysboats.fr', 'Nouvelle demande de reservation en attente', 'failed', 'SMTP Error: jeu de test volontaire.', $reservations['pending'], null, null, '2026-04-30 09:01:30'],
        ['reservation_request_client', 'bruno.confirme@test.local', 'Votre demande de reservation a bien ete recue', 'sent', null, $reservations['confirmed'], 'test-msg-001', '2026-04-29 16:01:00', '2026-04-29 16:00:30'],
        ['reservation_confirmed', 'bruno.confirme@test.local', 'Mise à jour de votre réservation', 'sent', null, $reservations['confirmed'], 'test-msg-002', '2026-04-30 08:01:00', '2026-04-30 08:00:30'],
        ['reservation_cancelled', 'chloe.annulee@test.local', 'Mise à jour de votre réservation', 'failed', 'Mailbox unavailable - test.', $reservations['cancelled'], null, null, '2026-04-29 12:01:00'],
        ['reservation_rejected', 'david.rejected@test.local', 'Mise à jour de votre réservation', 'pending', null, $reservations['rejected'], null, null, '2026-04-28 15:01:00'],
        ['reservation_request_client', 'eva.completed@test.local', 'Votre demande de reservation a bien ete recue', 'sent', null, $reservations['completed'], 'test-msg-003', '2026-04-25 10:01:00', '2026-04-25 10:00:30'],
    ];

    foreach ($emailRows as [$event, $recipient, $subject, $status, $error, $reservationId, $messageId, $sentAt, $createdAt]) {
        $insert($pdo, 'email_logs', [
            'event_type' => $event,
            'recipient_email' => $recipient,
            'subject' => $subject,
            'status' => $status,
            'provider_message_id' => $messageId,
            'error_message' => $error,
            'related_reservation_id' => $reservationId,
            'related_contact_id' => null,
            'sent_at' => $sentAt,
            'created_at' => $createdAt,
            'updated_at' => $sentAt ?? $createdAt,
        ]);
    }

    $contactId = $insert($pdo, 'contact_messages', [
        'full_name' => 'Contact Test Minimal',
        'email' => 'contact.minimal@test.local',
        'phone' => null,
        'subject' => null,
        'message' => 'Message contact avec téléphone et sujet vides.',
        'status' => 'new',
        'source_page' => '/contact',
        'processed_by_admin_id' => null,
        'processed_at' => null,
        'created_at' => '2026-04-30 09:45:00',
        'updated_at' => '2026-04-30 09:45:00',
    ]);

    $insert($pdo, 'email_logs', [
        'event_type' => 'contact_notification',
        'recipient_email' => 'contact@mgfamilysboats.fr',
        'subject' => 'Nouveau message de contact',
        'status' => 'failed',
        'provider_message_id' => null,
        'error_message' => 'Contact notification failed - test.',
        'related_reservation_id' => null,
        'related_contact_id' => $contactId,
        'sent_at' => null,
        'created_at' => '2026-04-30 09:45:10',
        'updated_at' => '2026-04-30 09:45:10',
    ]);

    $pdo->commit();

    echo "Test month seed applied successfully.\n";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(STDERR, 'Test month seed failed: ' . $e->getMessage() . "\n");
    exit(1);
}

-- Demo seed for local development.
-- Safe to rerun: only rows marked with demo slugs, demo emails, or DEMO references are reset.
-- This file intentionally includes one overlapping availability pair to exercise future overlap checks.

SET @now = NOW();
SET @admin_id = (SELECT id FROM admins ORDER BY id ASC LIMIT 1);
SET @d2 = DATE_ADD(CURDATE(), INTERVAL 2 DAY);
SET @d3 = DATE_ADD(CURDATE(), INTERVAL 3 DAY);
SET @d4 = DATE_ADD(CURDATE(), INTERVAL 4 DAY);
SET @d5 = DATE_ADD(CURDATE(), INTERVAL 5 DAY);
SET @d6 = DATE_ADD(CURDATE(), INTERVAL 6 DAY);
SET @d7 = DATE_ADD(CURDATE(), INTERVAL 7 DAY);
SET @d8 = DATE_ADD(CURDATE(), INTERVAL 8 DAY);
SET @d9 = DATE_ADD(CURDATE(), INTERVAL 9 DAY);
SET @d10 = DATE_ADD(CURDATE(), INTERVAL 10 DAY);
SET @d11 = DATE_ADD(CURDATE(), INTERVAL 11 DAY);
SET @d12 = DATE_ADD(CURDATE(), INTERVAL 12 DAY);

DELETE e
FROM email_logs e
LEFT JOIN reservations r ON r.id = e.related_reservation_id
WHERE e.recipient_email LIKE '%@demo.local'
   OR r.reference LIKE 'DEMO-%';

DELETE r
FROM reservations r
LEFT JOIN boats b ON b.id = r.boat_id
LEFT JOIN clients c ON c.id = r.client_id
WHERE r.reference LIKE 'DEMO-%'
   OR b.slug LIKE 'demo-%'
   OR c.email LIKE '%@demo.local';

DELETE FROM clients
WHERE email LIKE '%@demo.local';

DELETE bi
FROM boat_images bi
INNER JOIN boats b ON b.id = bi.boat_id
WHERE b.slug LIKE 'demo-%';

DELETE a
FROM availabilities a
INNER JOIN boats b ON b.id = a.boat_id
WHERE b.slug LIKE 'demo-%';

DELETE FROM boats
WHERE slug LIKE 'demo-%';

INSERT INTO boats (
    name,
    slug,
    capacity,
    short_description,
    description,
    engine_power,
    price_half_day,
    price_full_day,
    status,
    is_featured,
    sort_order,
    created_at,
    updated_at
) VALUES
(
    'Coraline',
    'demo-coraline',
    5,
    'Le petit bateau électrique parfait pour une demi-journée très simple à Marie-Galante.',
    'Coraline est pensée pour les couples, jeunes familles et sorties tranquilles. Elle reste facile à prendre en main et idéale pour tester le parcours de réservation côté public.',
    'Moteur électrique 6 kW',
    95.00,
    160.00,
    'active',
    1,
    1,
    @now,
    @now
),
(
    'Ponton Alizé',
    'demo-ponton-alize',
    8,
    'Un ponton plus spacieux pour les groupes qui veulent une navigation douce et confortable.',
    'Ponton Alizé sert de bateau de démonstration pour les créneaux bloqués, les créneaux disponibles et les scénarios de chevauchement à vérifier côté admin.',
    'Motorisation électrique 10 kW',
    145.00,
    245.00,
    'active',
    1,
    2,
    @now,
    @now
),
(
    'Mangrove Escape',
    'demo-mangrove-escape',
    6,
    'Le bateau de test principal pour le cycle de vie des réservations en back-office.',
    'Mangrove Escape concentre les statuts pending, confirmed, completed, cancelled et rejected pour permettre de valider rapidement le moteur de réservation depuis l admin.',
    'Moteur électrique 8 kW',
    120.00,
    210.00,
    'active',
    0,
    3,
    @now,
    @now
),
(
    'Atelier Port',
    'demo-atelier-port',
    4,
    'Bateau volontairement inactif pour tester les cas de validation autour de la flotte.',
    'Atelier Port ne doit pas apparaître côté public tout en restant visible en base et dans l administration locale.',
    'Moteur électrique 4 kW',
    80.00,
    130.00,
    'inactive',
    0,
    4,
    @now,
    @now
);

SET @boat_coraline = (SELECT id FROM boats WHERE slug = 'demo-coraline' LIMIT 1);
SET @boat_ponton = (SELECT id FROM boats WHERE slug = 'demo-ponton-alize' LIMIT 1);
SET @boat_mangrove = (SELECT id FROM boats WHERE slug = 'demo-mangrove-escape' LIMIT 1);
SET @boat_inactive = (SELECT id FROM boats WHERE slug = 'demo-atelier-port' LIMIT 1);

INSERT INTO boat_images (
    boat_id,
    file_path,
    alt_text,
    is_cover,
    sort_order,
    created_at
) VALUES
(@boat_coraline, 'assets/images/site/coracle-front.png', 'Coraline au mouillage', 1, 1, @now),
(@boat_ponton, 'assets/images/site/pontoon-beach.jpg', 'Ponton Alizé au bord de la plage', 1, 1, @now),
(@boat_mangrove, 'assets/images/site/mangrove-shore.jpeg', 'Mangrove Escape près du rivage', 1, 1, @now),
(@boat_inactive, 'assets/images/site/pontoon-interior-front.jpg', 'Atelier Port à quai', 1, 1, @now);

INSERT INTO clients (
    first_name,
    last_name,
    email,
    phone,
    country,
    language,
    notes,
    marketing_opt_in,
    created_at,
    updated_at
) VALUES
('Lea', 'Martin', 'lea.martin@demo.local', '+590690100101', 'Guadeloupe', 'fr', 'Client de démonstration pour une demande en attente', 1, @now, @now),
('Jules', 'Bernard', 'jules.bernard@demo.local', '+590690100102', 'France', 'fr', 'Client de démonstration pour une réservation confirmée', 0, @now, @now),
('Claire', 'Rousseau', 'claire.rousseau@demo.local', '+590690100103', 'Canada', 'fr', 'Client de démonstration pour une sortie complétée', 1, @now, @now),
('Marc', 'Petit', 'marc.petit@demo.local', '+590690100104', 'Belgique', 'fr', 'Client de démonstration pour une réservation annulée', 0, @now, @now),
('Emma', 'Noel', 'emma.noel@demo.local', '+590690100105', 'Martinique', 'fr', 'Client de démonstration pour une réservation rejetée', 1, @now, @now);

SET @client_lea = (SELECT id FROM clients WHERE email = 'lea.martin@demo.local' LIMIT 1);
SET @client_jules = (SELECT id FROM clients WHERE email = 'jules.bernard@demo.local' LIMIT 1);
SET @client_claire = (SELECT id FROM clients WHERE email = 'claire.rousseau@demo.local' LIMIT 1);
SET @client_marc = (SELECT id FROM clients WHERE email = 'marc.petit@demo.local' LIMIT 1);
SET @client_emma = (SELECT id FROM clients WHERE email = 'emma.noel@demo.local' LIMIT 1);

INSERT INTO availabilities (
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
) VALUES
(@boat_coraline, @d2, '09:00:00', '12:00:00', 'morning', 'available', NULL, @admin_id, @now, @now),
(@boat_coraline, @d2, '14:00:00', '17:30:00', 'afternoon', 'available', NULL, @admin_id, @now, @now),
(@boat_coraline, @d3, '09:00:00', '12:00:00', 'morning', 'available', NULL, @admin_id, @now, @now),
(@boat_coraline, @d3, '14:00:00', '17:30:00', 'afternoon', 'available', NULL, @admin_id, @now, @now),
(@boat_coraline, @d6, '09:30:00', '16:30:00', 'full_day', 'available', NULL, @admin_id, @now, @now),
(@boat_coraline, @d9, '09:00:00', '12:00:00', 'morning', 'available', NULL, @admin_id, @now, @now),
(@boat_ponton, @d4, '09:00:00', '12:00:00', 'morning', 'blocked', 'Maintenance ponton et contrôle batteries', @admin_id, @now, @now),
(@boat_ponton, @d4, '14:00:00', '18:00:00', 'afternoon', 'available', NULL, @admin_id, @now, @now),
(@boat_ponton, @d10, '09:00:00', '12:00:00', 'morning', 'available', NULL, @admin_id, @now, @now),
(@boat_ponton, @d10, '11:00:00', '13:30:00', 'custom', 'available', NULL, @admin_id, @now, @now),
(@boat_ponton, @d11, '09:00:00', '12:00:00', 'morning', 'unavailable', 'Ancien statut conservé pour compatibilité locale', @admin_id, @now, @now),
(@boat_mangrove, @d5, '08:30:00', '12:00:00', 'morning', 'reserved', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d6, '13:30:00', '17:30:00', 'afternoon', 'reserved', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d7, '09:30:00', '16:30:00', 'full_day', 'reserved', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d8, '09:00:00', '12:00:00', 'morning', 'available', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d8, '14:00:00', '17:00:00', 'afternoon', 'available', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d12, '09:00:00', '12:00:00', 'morning', 'available', NULL, @admin_id, @now, @now),
(@boat_inactive, @d6, '09:00:00', '12:00:00', 'morning', 'available', NULL, @admin_id, @now, @now);

SET @slot_pending = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_mangrove AND date = @d5 AND start_time = '08:30:00' AND end_time = '12:00:00'
    LIMIT 1
);
SET @slot_confirmed = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_mangrove AND date = @d6 AND start_time = '13:30:00' AND end_time = '17:30:00'
    LIMIT 1
);
SET @slot_completed = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_mangrove AND date = @d7 AND start_time = '09:30:00' AND end_time = '16:30:00'
    LIMIT 1
);
SET @slot_cancelled = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_mangrove AND date = @d8 AND start_time = '09:00:00' AND end_time = '12:00:00'
    LIMIT 1
);
SET @slot_rejected = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_mangrove AND date = @d8 AND start_time = '14:00:00' AND end_time = '17:00:00'
    LIMIT 1
);

INSERT INTO reservations (
    reference,
    client_id,
    boat_id,
    availability_id,
    slot_date,
    start_time,
    end_time,
    participants_count,
    status,
    source,
    total_amount,
    currency,
    special_requests,
    internal_note,
    decision_reason,
    requested_at,
    confirmed_at,
    cancelled_at,
    created_at,
    updated_at
) VALUES
(
    'DEMO-PEND-001',
    @client_lea,
    @boat_mangrove,
    @slot_pending,
    @d5,
    '08:30:00',
    '12:00:00',
    4,
    'pending',
    'web',
    120.00,
    'EUR',
    'Prévoir deux gilets enfant',
    'Lead généré pour tester le back-office',
    NULL,
    DATE_SUB(@now, INTERVAL 3 HOUR),
    NULL,
    NULL,
    DATE_SUB(@now, INTERVAL 3 HOUR),
    DATE_SUB(@now, INTERVAL 3 HOUR)
),
(
    'DEMO-CONF-001',
    @client_jules,
    @boat_mangrove,
    @slot_confirmed,
    @d6,
    '13:30:00',
    '17:30:00',
    5,
    'confirmed',
    'phone',
    210.00,
    'EUR',
    'Client souhaite un départ ponctuel',
    'Validation faite après échange téléphonique',
    'Réservation confirmée après appel client',
    DATE_SUB(@now, INTERVAL 30 HOUR),
    DATE_SUB(@now, INTERVAL 24 HOUR),
    NULL,
    DATE_SUB(@now, INTERVAL 30 HOUR),
    DATE_SUB(@now, INTERVAL 24 HOUR)
),
(
    'DEMO-COMP-001',
    @client_claire,
    @boat_mangrove,
    @slot_completed,
    @d7,
    '09:30:00',
    '16:30:00',
    2,
    'completed',
    'admin',
    210.00,
    'EUR',
    'Sortie journée complète',
    'Sortie clôturée pour la démo locale',
    'Sortie réalisée sans incident',
    DATE_SUB(@now, INTERVAL 6 DAY),
    DATE_SUB(@now, INTERVAL 5 DAY),
    NULL,
    DATE_SUB(@now, INTERVAL 6 DAY),
    DATE_SUB(@now, INTERVAL 1 DAY)
),
(
    'DEMO-CANC-001',
    @client_marc,
    @boat_mangrove,
    @slot_cancelled,
    @d8,
    '09:00:00',
    '12:00:00',
    3,
    'cancelled',
    'whatsapp',
    120.00,
    'EUR',
    'Client hésite selon la météo',
    'Annulation utile pour tester la remise en disponibilité',
    'Client indisponible sur ce créneau',
    DATE_SUB(@now, INTERVAL 48 HOUR),
    NULL,
    DATE_SUB(@now, INTERVAL 18 HOUR),
    DATE_SUB(@now, INTERVAL 48 HOUR),
    DATE_SUB(@now, INTERVAL 18 HOUR)
),
(
    'DEMO-REJ-001',
    @client_emma,
    @boat_mangrove,
    @slot_rejected,
    @d8,
    '14:00:00',
    '17:00:00',
    6,
    'rejected',
    'web',
    120.00,
    'EUR',
    'Demande de dernière minute',
    'Refus de démonstration pour le cycle complet',
    'Créneau refusé pour contrainte opérationnelle',
    DATE_SUB(@now, INTERVAL 36 HOUR),
    NULL,
    NULL,
    DATE_SUB(@now, INTERVAL 36 HOUR),
    DATE_SUB(@now, INTERVAL 12 HOUR)
);

SET @reservation_pending = (SELECT id FROM reservations WHERE reference = 'DEMO-PEND-001' LIMIT 1);
SET @reservation_confirmed = (SELECT id FROM reservations WHERE reference = 'DEMO-CONF-001' LIMIT 1);
SET @reservation_completed = (SELECT id FROM reservations WHERE reference = 'DEMO-COMP-001' LIMIT 1);
SET @reservation_cancelled = (SELECT id FROM reservations WHERE reference = 'DEMO-CANC-001' LIMIT 1);
SET @reservation_rejected = (SELECT id FROM reservations WHERE reference = 'DEMO-REJ-001' LIMIT 1);

INSERT INTO reservation_status_history (
    reservation_id,
    old_status,
    new_status,
    changed_by_admin_id,
    change_note,
    created_at
) VALUES
(@reservation_pending, NULL, 'pending', NULL, 'Demande envoyée via le front-office', DATE_SUB(@now, INTERVAL 3 HOUR)),
(@reservation_confirmed, NULL, 'pending', NULL, 'Demande initiale enregistrée', DATE_SUB(@now, INTERVAL 30 HOUR)),
(@reservation_confirmed, 'pending', 'confirmed', @admin_id, 'Confirmation manuelle après appel client', DATE_SUB(@now, INTERVAL 24 HOUR)),
(@reservation_completed, NULL, 'pending', NULL, 'Demande initiale enregistrée', DATE_SUB(@now, INTERVAL 6 DAY)),
(@reservation_completed, 'pending', 'confirmed', @admin_id, 'Validation de la sortie', DATE_SUB(@now, INTERVAL 5 DAY)),
(@reservation_completed, 'confirmed', 'completed', @admin_id, 'Sortie clôturée côté administration', DATE_SUB(@now, INTERVAL 1 DAY)),
(@reservation_cancelled, NULL, 'pending', NULL, 'Demande enregistrée depuis WhatsApp', DATE_SUB(@now, INTERVAL 48 HOUR)),
(@reservation_cancelled, 'pending', 'cancelled', @admin_id, 'Client indisponible sur le créneau retenu', DATE_SUB(@now, INTERVAL 18 HOUR)),
(@reservation_rejected, NULL, 'pending', NULL, 'Demande enregistrée depuis le site', DATE_SUB(@now, INTERVAL 36 HOUR)),
(@reservation_rejected, 'pending', 'rejected', @admin_id, 'Refus pour contrainte opérationnelle locale', DATE_SUB(@now, INTERVAL 12 HOUR));

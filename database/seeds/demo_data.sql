-- Clean local demo dataset aligned with the simplified booking model.
--
-- Booking model covered here:
-- - one availability row per boat and per day
-- - full-day only (09:00 -> 16:00)
-- - reserved rows only when backed by pending / confirmed / completed reservations
-- - rejected / cancelled reservations release the availability back to available
--
-- Note:
-- - One historical completed reservation is kept on a past day so the completed
--   lifecycle remains coherent in admin screens. All open inventory remains future-dated.

USE mg_family_boats;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

START TRANSACTION;

SET @now = NOW();
SET @today = CURDATE();

SET @d_completed = DATE_SUB(@today, INTERVAL 2 DAY);
SET @d1 = DATE_ADD(@today, INTERVAL 1 DAY);
SET @d2 = DATE_ADD(@today, INTERVAL 2 DAY);
SET @d3 = DATE_ADD(@today, INTERVAL 3 DAY);
SET @d4 = DATE_ADD(@today, INTERVAL 4 DAY);
SET @d5 = DATE_ADD(@today, INTERVAL 5 DAY);
SET @d6 = DATE_ADD(@today, INTERVAL 6 DAY);
SET @d7 = DATE_ADD(@today, INTERVAL 7 DAY);
SET @d8 = DATE_ADD(@today, INTERVAL 8 DAY);
SET @d9 = DATE_ADD(@today, INTERVAL 9 DAY);
SET @d10 = DATE_ADD(@today, INTERVAL 10 DAY);

SET @admin_id = (
    SELECT id
    FROM admins
    WHERE email = 'admin@admin.fr'
    LIMIT 1
);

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
    'Lagoon Star',
    'demo-lagoon-star',
    8,
    'Bateau familial confortable pour une journée complète en mer.',
    'Lagoon Star est pensé pour les sorties calmes en famille, avec une circulation facile à bord et une prise en main rassurante au départ du port.',
    '115 ch',
    260.00,
    420.00,
    'active',
    1,
    1,
    @now,
    @now
),
(
    'Mangrove Sun',
    'demo-mangrove-sun',
    10,
    'Un bateau spacieux pour les groupes qui veulent profiter de la côte.',
    'Mangrove Sun permet de tester les cas de réservation active, d annulation et de validation admin avec une capacité plus large.',
    '140 ch',
    320.00,
    520.00,
    'active',
    1,
    2,
    @now,
    @now
),
(
    'Reef Breeze',
    'demo-reef-breeze',
    6,
    'Format plus intime pour des sorties couple, amis ou petite famille.',
    'Reef Breeze sert de support aux scénarios de réservation rejetée, journée disponible et historique complété sans bruit lié aux anciens sous-créneaux.',
    '90 ch',
    210.00,
    360.00,
    'active',
    0,
    3,
    @now,
    @now
),
(
    'Harbor Shadow',
    'demo-harbor-shadow',
    5,
    'Bateau actuellement retiré de la vente pour contrôle interne.',
    'Harbor Shadow reste visible côté administration comme bateau inactif afin de valider les garde-fous sur les disponibilités et la publication.',
    '80 ch',
    190.00,
    310.00,
    'inactive',
    0,
    4,
    @now,
    @now
);

SET @boat_lagoon = (SELECT id FROM boats WHERE slug = 'demo-lagoon-star' LIMIT 1);
SET @boat_mangrove = (SELECT id FROM boats WHERE slug = 'demo-mangrove-sun' LIMIT 1);
SET @boat_reef = (SELECT id FROM boats WHERE slug = 'demo-reef-breeze' LIMIT 1);
SET @boat_harbor = (SELECT id FROM boats WHERE slug = 'demo-harbor-shadow' LIMIT 1);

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
('Lea', 'Martin', 'lea.martin@demo.local', '+590690100101', 'France', 'fr', 'Cliente démo pour la demande en attente.', 1, @now, @now),
('Hugo', 'Bernard', 'hugo.bernard@demo.local', '+590690100102', 'Canada', 'fr', 'Client démo pour la réservation confirmée.', 0, @now, @now),
('Sarah', 'Dubois', 'sarah.dubois@demo.local', '+590690100103', 'Belgique', 'fr', 'Historique démo pour une sortie déjà effectuée.', 1, @now, @now),
('Emma', 'Lewis', 'emma.lewis@demo.local', '+590690100104', 'United Kingdom', 'en', 'Demande rejetée côté administration.', 0, @now, @now),
('Noah', 'Petit', 'noah.petit@demo.local', '+590690100105', 'Guadeloupe', 'fr', 'Réservation annulée puis créneau relibéré.', 1, @now, @now);

SET @client_lea = (SELECT id FROM clients WHERE email = 'lea.martin@demo.local' LIMIT 1);
SET @client_hugo = (SELECT id FROM clients WHERE email = 'hugo.bernard@demo.local' LIMIT 1);
SET @client_sarah = (SELECT id FROM clients WHERE email = 'sarah.dubois@demo.local' LIMIT 1);
SET @client_emma = (SELECT id FROM clients WHERE email = 'emma.lewis@demo.local' LIMIT 1);
SET @client_noah = (SELECT id FROM clients WHERE email = 'noah.petit@demo.local' LIMIT 1);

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
(@boat_lagoon, @d1, '09:00:00', '16:00:00', 'full_day', 'available', NULL, @admin_id, @now, @now),
(@boat_lagoon, @d2, '09:00:00', '16:00:00', 'full_day', 'blocked', 'Météo défavorable et mer formée', @admin_id, @now, @now),
(@boat_lagoon, @d3, '09:00:00', '16:00:00', 'full_day', 'reserved', NULL, @admin_id, @now, @now),
(@boat_lagoon, @d8, '09:00:00', '16:00:00', 'full_day', 'available', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d4, '09:00:00', '16:00:00', 'full_day', 'reserved', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d5, '09:00:00', '16:00:00', 'full_day', 'available', NULL, @admin_id, @now, @now),
(@boat_mangrove, @d9, '09:00:00', '16:00:00', 'full_day', 'available', NULL, @admin_id, @now, @now),
(@boat_reef, @d6, '09:00:00', '16:00:00', 'full_day', 'available', NULL, @admin_id, @now, @now),
(@boat_reef, @d7, '09:00:00', '16:00:00', 'full_day', 'available', NULL, @admin_id, @now, @now),
(@boat_reef, @d_completed, '09:00:00', '16:00:00', 'full_day', 'reserved', NULL, @admin_id, @now, @now),
(@boat_harbor, @d10, '09:00:00', '16:00:00', 'full_day', 'available', NULL, @admin_id, @now, @now);

SET @availability_pending = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_lagoon AND date = @d3
    LIMIT 1
);
SET @availability_confirmed = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_mangrove AND date = @d4
    LIMIT 1
);
SET @availability_cancelled = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_mangrove AND date = @d5
    LIMIT 1
);
SET @availability_rejected = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_reef AND date = @d6
    LIMIT 1
);
SET @availability_completed = (
    SELECT id FROM availabilities
    WHERE boat_id = @boat_reef AND date = @d_completed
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
    @boat_lagoon,
    @availability_pending,
    @d3,
    '09:00:00',
    '16:00:00',
    4,
    'pending',
    'web',
    420.00,
    'EUR',
    'Souhaite une glacière et des conseils de mouillage.',
    'Demande front-office en attente de validation.',
    NULL,
    DATE_SUB(@now, INTERVAL 2 HOUR),
    NULL,
    NULL,
    DATE_SUB(@now, INTERVAL 2 HOUR),
    DATE_SUB(@now, INTERVAL 2 HOUR)
),
(
    'DEMO-CONF-001',
    @client_hugo,
    @boat_mangrove,
    @availability_confirmed,
    @d4,
    '09:00:00',
    '16:00:00',
    6,
    'confirmed',
    'phone',
    520.00,
    'EUR',
    'Départ souhaité à l heure avec briefing rapide.',
    'Client rappelé et acompte validé.',
    NULL,
    DATE_SUB(@now, INTERVAL 28 HOUR),
    DATE_SUB(@now, INTERVAL 22 HOUR),
    NULL,
    DATE_SUB(@now, INTERVAL 28 HOUR),
    DATE_SUB(@now, INTERVAL 22 HOUR)
),
(
    'DEMO-COMP-001',
    @client_sarah,
    @boat_reef,
    @availability_completed,
    @d_completed,
    '09:00:00',
    '16:00:00',
    4,
    'completed',
    'admin',
    360.00,
    'EUR',
    'Retour prévu avant le coucher du soleil.',
    'Sortie terminée sans incident.',
    NULL,
    DATE_SUB(@now, INTERVAL 7 DAY),
    DATE_SUB(@now, INTERVAL 6 DAY),
    NULL,
    DATE_SUB(@now, INTERVAL 7 DAY),
    DATE_SUB(@now, INTERVAL 1 DAY)
),
(
    'DEMO-REJ-001',
    @client_emma,
    @boat_reef,
    @availability_rejected,
    @d6,
    '09:00:00',
    '16:00:00',
    2,
    'rejected',
    'web',
    360.00,
    'EUR',
    'Request in English, prefers a quiet lagoon route.',
    'Créneau relâché après refus manuel.',
    'Le bateau a été priorisé pour une contrainte opérationnelle locale.',
    DATE_SUB(@now, INTERVAL 36 HOUR),
    NULL,
    NULL,
    DATE_SUB(@now, INTERVAL 36 HOUR),
    DATE_SUB(@now, INTERVAL 30 HOUR)
),
(
    'DEMO-CANC-001',
    @client_noah,
    @boat_mangrove,
    @availability_cancelled,
    @d5,
    '09:00:00',
    '16:00:00',
    5,
    'cancelled',
    'whatsapp',
    520.00,
    'EUR',
    'Le client hésitait encore sur la météo de la semaine.',
    'Créneau rendu disponible après annulation.',
    'Annulation demandée par le client.',
    DATE_SUB(@now, INTERVAL 20 HOUR),
    NULL,
    DATE_SUB(@now, INTERVAL 8 HOUR),
    DATE_SUB(@now, INTERVAL 20 HOUR),
    DATE_SUB(@now, INTERVAL 8 HOUR)
);

SET @reservation_pending = (SELECT id FROM reservations WHERE reference = 'DEMO-PEND-001' LIMIT 1);
SET @reservation_confirmed = (SELECT id FROM reservations WHERE reference = 'DEMO-CONF-001' LIMIT 1);
SET @reservation_completed = (SELECT id FROM reservations WHERE reference = 'DEMO-COMP-001' LIMIT 1);
SET @reservation_rejected = (SELECT id FROM reservations WHERE reference = 'DEMO-REJ-001' LIMIT 1);
SET @reservation_cancelled = (SELECT id FROM reservations WHERE reference = 'DEMO-CANC-001' LIMIT 1);

INSERT INTO reservation_status_history (
    reservation_id,
    old_status,
    new_status,
    changed_by_admin_id,
    change_note,
    created_at
) VALUES
(@reservation_pending, NULL, 'pending', NULL, 'Demande créée depuis le front-office.', DATE_SUB(@now, INTERVAL 2 HOUR)),
(@reservation_confirmed, NULL, 'pending', NULL, 'Demande initiale enregistrée par téléphone.', DATE_SUB(@now, INTERVAL 28 HOUR)),
(@reservation_confirmed, 'pending', 'confirmed', @admin_id, 'Validation manuelle après rappel du client.', DATE_SUB(@now, INTERVAL 22 HOUR)),
(@reservation_completed, NULL, 'pending', NULL, 'Demande créée depuis l administration.', DATE_SUB(@now, INTERVAL 7 DAY)),
(@reservation_completed, 'pending', 'confirmed', @admin_id, 'Validation administrative avant départ.', DATE_SUB(@now, INTERVAL 6 DAY)),
(@reservation_completed, 'confirmed', 'completed', @admin_id, 'Sortie clôturée au retour du bateau.', DATE_SUB(@now, INTERVAL 1 DAY)),
(@reservation_rejected, NULL, 'pending', NULL, 'Demande reçue via le site.', DATE_SUB(@now, INTERVAL 36 HOUR)),
(@reservation_rejected, 'pending', 'rejected', @admin_id, 'Refus administratif, créneau réouvert.', DATE_SUB(@now, INTERVAL 30 HOUR)),
(@reservation_cancelled, NULL, 'pending', NULL, 'Demande reçue via WhatsApp.', DATE_SUB(@now, INTERVAL 20 HOUR)),
(@reservation_cancelled, 'pending', 'cancelled', NULL, 'Annulation client confirmée, créneau relibéré.', DATE_SUB(@now, INTERVAL 8 HOUR));

COMMIT;

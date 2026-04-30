-- Booking safety hardening
-- Compatible MySQL 8+
--
-- Important:
-- - This migration assumes duplicate boat/date availabilities have been cleaned first.
-- - This migration assumes no availability is owned by more than one active reservation.

USE mg_family_boats;

UPDATE availabilities
SET status = 'blocked',
    updated_at = CURRENT_TIMESTAMP
WHERE status = 'unavailable';

ALTER TABLE availabilities
    MODIFY slot_type ENUM('morning', 'afternoon', 'full_day', 'custom') NOT NULL DEFAULT 'full_day',
    DROP INDEX uq_availability_unique_slot,
    ADD UNIQUE KEY uq_availability_boat_date (boat_id, date),
    ADD KEY idx_availability_date (date);

ALTER TABLE reservations
    ADD COLUMN active_availability_id BIGINT UNSIGNED
        GENERATED ALWAYS AS (
            CASE
                WHEN status IN ('pending', 'confirmed', 'completed') THEN availability_id
                ELSE NULL
            END
        ) STORED AFTER status,
    ADD UNIQUE KEY uq_reservations_active_availability_owner (active_availability_id);

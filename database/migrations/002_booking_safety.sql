-- Booking safety hardening
-- Compatible MySQL 8+
--
-- Run this migration after selecting the target database.
-- It is intentionally guarded so it can be relaunched safely.
--
-- Important:
-- - If duplicate boat/date availabilities exist, the migration stops before adding
--   the unique index. Clean duplicates manually after backup.
-- - If one availability has more than one active reservation, the migration stops
--   before adding the active-reservation unique index.

DELIMITER $$

DROP PROCEDURE IF EXISTS ensure_booking_safety_hardening$$

CREATE PROCEDURE ensure_booking_safety_hardening()
BEGIN
    IF EXISTS (
        SELECT 1
        FROM (
            SELECT boat_id, date, COUNT(*) AS duplicate_count
            FROM availabilities
            GROUP BY boat_id, date
            HAVING duplicate_count > 1
        ) duplicates
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Duplicate availabilities found for boat/date. Clean them before applying booking safety migration.';
    END IF;

    IF EXISTS (
        SELECT 1
        FROM (
            SELECT availability_id, COUNT(*) AS active_count
            FROM reservations
            WHERE status IN ('pending', 'confirmed', 'completed')
            GROUP BY availability_id
            HAVING active_count > 1
        ) duplicates
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Multiple active reservations found for one availability. Clean them before applying booking safety migration.';
    END IF;

    UPDATE availabilities
    SET status = 'blocked',
        updated_at = CURRENT_TIMESTAMP
    WHERE status = 'unavailable';

    ALTER TABLE availabilities
        MODIFY slot_type ENUM('morning', 'afternoon', 'full_day', 'custom') NOT NULL DEFAULT 'full_day';

    IF EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'availabilities'
          AND INDEX_NAME = 'uq_availability_unique_slot'
    ) THEN
        ALTER TABLE availabilities DROP INDEX uq_availability_unique_slot;
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'availabilities'
          AND INDEX_NAME = 'uq_availability_boat_date'
    ) THEN
        ALTER TABLE availabilities
            ADD UNIQUE KEY uq_availability_boat_date (boat_id, date);
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'availabilities'
          AND INDEX_NAME = 'idx_availability_date'
    ) THEN
        ALTER TABLE availabilities
            ADD KEY idx_availability_date (date);
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'reservations'
          AND COLUMN_NAME = 'active_availability_id'
    ) THEN
        IF EXISTS (
            SELECT 1
            FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
            WHERE CONSTRAINT_SCHEMA = DATABASE()
              AND TABLE_NAME = 'reservations'
              AND CONSTRAINT_NAME = 'fk_reservations_availability'
              AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ) THEN
            ALTER TABLE reservations DROP FOREIGN KEY fk_reservations_availability;
        END IF;

        ALTER TABLE reservations
            ADD COLUMN active_availability_id BIGINT UNSIGNED
                GENERATED ALWAYS AS (
                    CASE
                        WHEN status IN ('pending', 'confirmed', 'completed') THEN availability_id
                        ELSE NULL
                    END
                ) STORED AFTER status;
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'reservations'
          AND INDEX_NAME = 'uq_reservations_active_availability_owner'
    ) THEN
        ALTER TABLE reservations
            ADD UNIQUE KEY uq_reservations_active_availability_owner (active_availability_id);
    END IF;

    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE()
          AND TABLE_NAME = 'reservations'
          AND CONSTRAINT_NAME = 'fk_reservations_availability'
          AND CONSTRAINT_TYPE = 'FOREIGN KEY'
    ) THEN
        ALTER TABLE reservations
            ADD CONSTRAINT fk_reservations_availability
            FOREIGN KEY (availability_id) REFERENCES availabilities(id)
            ON DELETE RESTRICT ON UPDATE RESTRICT;
    END IF;
END$$

DELIMITER ;

CALL ensure_booking_safety_hardening();

DROP PROCEDURE IF EXISTS ensure_booking_safety_hardening;

-- Local demo reset for the simplified boat booking model.
-- This file preserves the schema, admin accounts, and settings.

USE mg_family_boats;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

START TRANSACTION;

DELETE FROM reservation_status_history;
DELETE FROM email_logs;
DELETE FROM reservations;
DELETE FROM availabilities;
DELETE FROM boat_images;
DELETE FROM contact_messages;
DELETE FROM clients;
DELETE FROM boats;

COMMIT;

ALTER TABLE reservation_status_history AUTO_INCREMENT = 1;
ALTER TABLE email_logs AUTO_INCREMENT = 1;
ALTER TABLE reservations AUTO_INCREMENT = 1;
ALTER TABLE availabilities AUTO_INCREMENT = 1;
ALTER TABLE boat_images AUTO_INCREMENT = 1;
ALTER TABLE contact_messages AUTO_INCREMENT = 1;
ALTER TABLE clients AUTO_INCREMENT = 1;
ALTER TABLE boats AUTO_INCREMENT = 1;

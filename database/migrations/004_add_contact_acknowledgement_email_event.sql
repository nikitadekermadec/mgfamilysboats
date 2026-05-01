-- Add client acknowledgement event for contact emails
-- Compatible MySQL 8+

USE mg_family_boats;

ALTER TABLE email_logs
    MODIFY event_type ENUM(
        'reservation_request_client',
        'reservation_request_admin',
        'reservation_confirmed',
        'reservation_rejected',
        'reservation_cancelled',
        'contact_notification',
        'contact_acknowledgement',
        'manual'
    ) NOT NULL;

-- Split reservation request email events between client and admin
-- Compatible MySQL 8+

USE mg_family_boats;

ALTER TABLE email_logs
    MODIFY event_type ENUM(
        'reservation_request',
        'reservation_request_client',
        'reservation_request_admin',
        'reservation_confirmed',
        'reservation_rejected',
        'reservation_cancelled',
        'contact_notification',
        'manual'
    ) NOT NULL;

UPDATE email_logs el
LEFT JOIN reservations r ON r.id = el.related_reservation_id
LEFT JOIN clients c ON c.id = r.client_id
SET el.event_type = CASE
    WHEN LOWER(TRIM(el.recipient_email)) = LOWER(TRIM(COALESCE(c.email, ''))) THEN 'reservation_request_client'
    ELSE 'reservation_request_admin'
END
WHERE el.event_type = 'reservation_request';

ALTER TABLE email_logs
    MODIFY event_type ENUM(
        'reservation_request_client',
        'reservation_request_admin',
        'reservation_confirmed',
        'reservation_rejected',
        'reservation_cancelled',
        'contact_notification',
        'manual'
    ) NOT NULL;

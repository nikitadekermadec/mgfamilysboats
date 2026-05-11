-- MG FAMILY'S BOATS - Workflow paiement V1 manuel
-- Valeurs attendues :
-- requested_payment_method: bank_transfer, sumup_link
-- payment_status: pending, request_sent, paid, refunded

DELIMITER $$

DROP PROCEDURE IF EXISTS add_reservation_payment_column_if_missing$$

CREATE PROCEDURE add_reservation_payment_column_if_missing(
    IN p_column_name VARCHAR(64),
    IN p_column_definition TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'reservations'
          AND COLUMN_NAME = p_column_name
    ) THEN
        SET @ddl = CONCAT('ALTER TABLE reservations ADD COLUMN ', p_column_definition);
        PREPARE stmt FROM @ddl;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END$$

DELIMITER ;

CALL add_reservation_payment_column_if_missing('requested_payment_method', 'requested_payment_method VARCHAR(50) NULL AFTER participants_count');
CALL add_reservation_payment_column_if_missing('payment_status', 'payment_status VARCHAR(50) NOT NULL DEFAULT ''pending'' AFTER requested_payment_method');
CALL add_reservation_payment_column_if_missing('payment_request_sent_at', 'payment_request_sent_at DATETIME NULL AFTER payment_status');
CALL add_reservation_payment_column_if_missing('payment_received_at', 'payment_received_at DATETIME NULL AFTER payment_request_sent_at');

DROP PROCEDURE IF EXISTS add_reservation_payment_column_if_missing;

UPDATE reservations
SET payment_status = 'pending'
WHERE payment_status IS NULL
   OR payment_status = '';

INSERT INTO settings (setting_key, setting_value, type, group_name, is_public)
VALUES
('payment_bank_iban', '', 'string', 'payment', 0),
('payment_bank_bic', '', 'string', 'payment', 0),
('payment_bank_account_holder', '', 'string', 'payment', 0),
('payment_bank_instructions', 'Merci d’indiquer votre référence de réservation dans le libellé du virement.', 'text', 'payment', 0),
('payment_sumup_300_amount', '300', 'string', 'payment', 0),
('payment_sumup_300_label', '300 € journée classique', 'string', 'payment', 0),
('payment_sumup_300_url', '', 'string', 'payment', 0),
('payment_sumup_300_active', '1', 'bool', 'payment', 0),
('payment_sumup_420_amount', '420', 'string', 'payment', 0),
('payment_sumup_420_label', '420 € autre tarif', 'string', 'payment', 0),
('payment_sumup_420_url', '', 'string', 'payment', 0),
('payment_sumup_420_active', '1', 'bool', 'payment', 0)
ON DUPLICATE KEY UPDATE
setting_key = setting_key;

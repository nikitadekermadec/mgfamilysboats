CREATE TABLE IF NOT EXISTS sumup_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(150) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    url VARCHAR(500) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL,
    KEY idx_sumup_links_amount (amount),
    KEY idx_sumup_links_active (is_active),
    KEY idx_sumup_links_amount_active (amount, is_active)
) ENGINE=InnoDB;

DELIMITER $$

DROP PROCEDURE IF EXISTS add_sumup_link_index_if_missing$$

CREATE PROCEDURE add_sumup_link_index_if_missing(
    IN p_index_name VARCHAR(64),
    IN p_index_definition TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM INFORMATION_SCHEMA.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'sumup_links'
          AND INDEX_NAME = p_index_name
    ) THEN
        SET @ddl = CONCAT('ALTER TABLE sumup_links ADD ', p_index_definition);
        PREPARE stmt FROM @ddl;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END$$

DELIMITER ;

CALL add_sumup_link_index_if_missing('idx_sumup_links_amount', 'KEY idx_sumup_links_amount (amount)');
CALL add_sumup_link_index_if_missing('idx_sumup_links_active', 'KEY idx_sumup_links_active (is_active)');
CALL add_sumup_link_index_if_missing('idx_sumup_links_amount_active', 'KEY idx_sumup_links_amount_active (amount, is_active)');

DROP PROCEDURE IF EXISTS add_sumup_link_index_if_missing;

INSERT INTO sumup_links (label, amount, url, is_active, created_at, updated_at)
SELECT
    COALESCE(NULLIF(label_setting.setting_value, ''), '300 € journée classique'),
    CAST(COALESCE(NULLIF(amount_setting.setting_value, ''), '300') AS DECIMAL(10,2)),
    url_setting.setting_value,
    IF(active_setting.setting_value = '0', 0, 1),
    NOW(),
    NOW()
FROM settings url_setting
LEFT JOIN settings amount_setting ON amount_setting.setting_key = 'payment_sumup_300_amount'
LEFT JOIN settings label_setting ON label_setting.setting_key = 'payment_sumup_300_label'
LEFT JOIN settings active_setting ON active_setting.setting_key = 'payment_sumup_300_active'
WHERE url_setting.setting_key = 'payment_sumup_300_url'
  AND url_setting.setting_value IS NOT NULL
  AND url_setting.setting_value <> ''
  AND NOT EXISTS (
      SELECT 1
      FROM sumup_links existing
      WHERE existing.amount = CAST(COALESCE(NULLIF(amount_setting.setting_value, ''), '300') AS DECIMAL(10,2))
        AND existing.url = url_setting.setting_value
  );

INSERT INTO sumup_links (label, amount, url, is_active, created_at, updated_at)
SELECT
    COALESCE(NULLIF(label_setting.setting_value, ''), '420 € autre tarif'),
    CAST(COALESCE(NULLIF(amount_setting.setting_value, ''), '420') AS DECIMAL(10,2)),
    url_setting.setting_value,
    IF(active_setting.setting_value = '0', 0, 1),
    NOW(),
    NOW()
FROM settings url_setting
LEFT JOIN settings amount_setting ON amount_setting.setting_key = 'payment_sumup_420_amount'
LEFT JOIN settings label_setting ON label_setting.setting_key = 'payment_sumup_420_label'
LEFT JOIN settings active_setting ON active_setting.setting_key = 'payment_sumup_420_active'
WHERE url_setting.setting_key = 'payment_sumup_420_url'
  AND url_setting.setting_value IS NOT NULL
  AND url_setting.setting_value <> ''
  AND NOT EXISTS (
      SELECT 1
      FROM sumup_links existing
      WHERE existing.amount = CAST(COALESCE(NULLIF(amount_setting.setting_value, ''), '420') AS DECIMAL(10,2))
        AND existing.url = url_setting.setting_value
  );

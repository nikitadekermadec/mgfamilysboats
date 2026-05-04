-- MG FAMILY'S BOATS - Schema initial V1
-- Compatible MySQL 8+

CREATE DATABASE IF NOT EXISTS mg_family_boats
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mg_family_boats;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS admins (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_admins_email (email),
    KEY idx_admins_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS boats (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    capacity TINYINT UNSIGNED NOT NULL,
    short_description VARCHAR(255) NULL,
    description TEXT NULL,
    engine_power VARCHAR(50) NULL,
    price_half_day DECIMAL(10,2) NULL,
    price_full_day DECIMAL(10,2) NULL,
    status ENUM('active', 'inactive', 'maintenance') NOT NULL DEFAULT 'active',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_boats_slug (slug),
    KEY idx_boats_status (status),
    KEY idx_boats_featured_sort (is_featured, sort_order)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS boat_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    boat_id BIGINT UNSIGNED NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(150) NULL,
    is_cover TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_boat_images_boat (boat_id),
    KEY idx_boat_images_cover (boat_id, is_cover),
    CONSTRAINT fk_boat_images_boat
        FOREIGN KEY (boat_id) REFERENCES boats(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS clients (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    country VARCHAR(100) NULL,
    language VARCHAR(10) NOT NULL DEFAULT 'fr',
    notes TEXT NULL,
    marketing_opt_in TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_clients_email (email),
    KEY idx_clients_phone (phone),
    KEY idx_clients_created_at (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS availabilities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    boat_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    slot_type ENUM('morning', 'afternoon', 'full_day', 'custom') NOT NULL DEFAULT 'full_day',
    status ENUM('available', 'blocked', 'reserved', 'unavailable') NOT NULL DEFAULT 'available',
    block_reason VARCHAR(255) NULL,
    created_by_admin_id BIGINT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_availabilities_time CHECK (start_time < end_time),
    UNIQUE KEY uq_availability_boat_date (boat_id, date),
    KEY idx_availability_boat_date_status (boat_id, date, status),
    KEY idx_availability_date (date),
    KEY idx_availability_status_date (status, date),
    CONSTRAINT fk_availabilities_boat
        FOREIGN KEY (boat_id) REFERENCES boats(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_availabilities_created_by_admin
        FOREIGN KEY (created_by_admin_id) REFERENCES admins(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(30) NOT NULL,
    client_id BIGINT UNSIGNED NOT NULL,
    boat_id BIGINT UNSIGNED NOT NULL,
    availability_id BIGINT UNSIGNED NOT NULL,
    slot_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    participants_count TINYINT UNSIGNED NOT NULL,
    requested_payment_method VARCHAR(50) NULL,
    payment_status VARCHAR(50) NOT NULL DEFAULT 'pending',
    payment_request_sent_at DATETIME NULL,
    payment_received_at DATETIME NULL,
    status ENUM('pending', 'confirmed', 'rejected', 'cancelled', 'completed') NOT NULL DEFAULT 'pending',
    active_availability_id BIGINT UNSIGNED
        GENERATED ALWAYS AS (
            CASE
                WHEN status IN ('pending', 'confirmed', 'completed') THEN availability_id
                ELSE NULL
            END
        ) STORED,
    source ENUM('web', 'admin', 'phone', 'whatsapp') NOT NULL DEFAULT 'web',
    total_amount DECIMAL(10,2) NULL,
    currency CHAR(3) NOT NULL DEFAULT 'EUR',
    special_requests TEXT NULL,
    internal_note TEXT NULL,
    decision_reason VARCHAR(255) NULL,
    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    confirmed_at DATETIME NULL,
    cancelled_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reservations_reference (reference),
    KEY idx_reservations_status (status),
    KEY idx_reservations_slot_date (slot_date),
    KEY idx_reservations_boat (boat_id),
    KEY idx_reservations_client (client_id),
    KEY idx_reservations_availability (availability_id),
    KEY idx_reservations_requested_at (requested_at),
    UNIQUE KEY uq_reservations_active_availability_owner (active_availability_id),
    CONSTRAINT chk_reservations_time CHECK (start_time < end_time),
    CONSTRAINT fk_reservations_client
        FOREIGN KEY (client_id) REFERENCES clients(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_reservations_boat
        FOREIGN KEY (boat_id) REFERENCES boats(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_reservations_availability
        FOREIGN KEY (availability_id) REFERENCES availabilities(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NULL,
    subject VARCHAR(190) NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'processed', 'archived') NOT NULL DEFAULT 'new',
    source_page VARCHAR(120) NULL,
    processed_by_admin_id BIGINT UNSIGNED NULL,
    processed_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_contact_status (status),
    KEY idx_contact_created_at (created_at),
    CONSTRAINT fk_contact_processed_by
        FOREIGN KEY (processed_by_admin_id) REFERENCES admins(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NULL,
    type ENUM('string', 'int', 'bool', 'json', 'text') NOT NULL DEFAULT 'string',
    group_name VARCHAR(50) NOT NULL DEFAULT 'general',
    is_public TINYINT(1) NOT NULL DEFAULT 0,
    updated_by_admin_id BIGINT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_settings_group (group_name),
    KEY idx_settings_public (is_public),
    CONSTRAINT fk_settings_updated_by
        FOREIGN KEY (updated_by_admin_id) REFERENCES admins(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS email_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_type ENUM(
        'reservation_request_client',
        'reservation_request_admin',
        'reservation_confirmed',
        'reservation_rejected',
        'reservation_cancelled',
        'contact_notification',
        'contact_acknowledgement',
        'manual'
    ) NOT NULL,
    recipient_email VARCHAR(190) NOT NULL,
    subject VARCHAR(190) NOT NULL,
    status ENUM('pending', 'sent', 'failed') NOT NULL DEFAULT 'pending',
    provider_message_id VARCHAR(190) NULL,
    error_message TEXT NULL,
    related_reservation_id BIGINT UNSIGNED NULL,
    related_contact_id BIGINT UNSIGNED NULL,
    sent_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_email_logs_status (status),
    KEY idx_email_logs_event (event_type),
    KEY idx_email_logs_reservation (related_reservation_id),
    KEY idx_email_logs_contact (related_contact_id),
    CONSTRAINT fk_email_logs_reservation
        FOREIGN KEY (related_reservation_id) REFERENCES reservations(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_email_logs_contact
        FOREIGN KEY (related_contact_id) REFERENCES contact_messages(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservation_status_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservation_id BIGINT UNSIGNED NOT NULL,
    old_status ENUM('pending', 'confirmed', 'rejected', 'cancelled', 'completed') NULL,
    new_status ENUM('pending', 'confirmed', 'rejected', 'cancelled', 'completed') NOT NULL,
    changed_by_admin_id BIGINT UNSIGNED NULL,
    change_note VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_reservation_history_reservation (reservation_id),
    KEY idx_reservation_history_created_at (created_at),
    CONSTRAINT fk_reservation_history_reservation
        FOREIGN KEY (reservation_id) REFERENCES reservations(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reservation_history_admin
        FOREIGN KEY (changed_by_admin_id) REFERENCES admins(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Paramètres initiaux
INSERT INTO settings (setting_key, setting_value, type, group_name, is_public)
VALUES
('company_name', 'MG FAMILY''S BOATS', 'string', 'company', 1),
('departure_port', 'Port de Saint-Louis', 'string', 'company', 1),
('company_email', 'contact@mgfamilyboats.com', 'string', 'company', 1),
('company_phone', '+590000000000', 'string', 'company', 1),
('company_whatsapp', '+590000000000', 'string', 'company', 1),
('business_hours', '8h00 - 18h00', 'string', 'operations', 1),
('reservation_rules', 'Réservation soumise à validation manuelle.', 'text', 'operations', 0),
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
setting_value = VALUES(setting_value),
updated_at = CURRENT_TIMESTAMP;

-- Compte admin initial
INSERT INTO admins (full_name, email, password_hash, role, is_active)
VALUES ('Admin MG Family Boats', 'admin@admin.fr', '$2y$12$Pyg/qekd1Wzk4PWvWy.0lep8CEkDEy.p8SyZsn2ZiNn14gLg9G4RC', 'super_admin', 1)
ON DUPLICATE KEY UPDATE
updated_at = CURRENT_TIMESTAMP;
